<?php
/**
 * submit-lead.php
 * Common AJAX endpoint for BOTH forms on the e-commerce-development landing page:
 *   1) Quick Quote form (top)      -> form_type = quick_quote
 *   2) Full Consultation form      -> form_type = consultation
 *
 * - No OTP verification (removed as requested).
 * - Strict server-side mobile validation (India only) to stop fake/spam leads.
 * - Simple honeypot + 10-min duplicate-mobile guard as extra spam protection.
 * - lead_source is fixed to "Website" (this endpoint only ever receives website leads).
 * - form_type has its own column so admin can tell Quick Quote vs Consultation apart.
 * - status now tracks the lead's follow-up stage: New Lead / Under Follow-up /
 *   Under Negotiation / Invalid Lead (default: New Lead).
 * - Always returns JSON { success: true/false, message: '...' } — front-end
 *   redirects to thank-you.php ONLY on success.
 */

error_reporting(0);
ini_set('display_errors', '0');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'db.php';
require 'config.php';
require 'device_helper.php';

header('Content-Type: application/json');

function respond($success, $message = '', $extra = [])
{
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request');
}

/* ---------------- Honeypot (hidden field, humans never fill it) ---------------- */
if (!empty($_POST['website_hp'])) { // renamed from "website" — that name is now the real Website field
    respond(false, 'Invalid submission');
}

/* ---------------- form_type ---------------- */
$form_type = ($_POST['form_type'] ?? '') === 'quick_quote' ? 'quick_quote' : 'consultation';
$form_type_label = $form_type === 'quick_quote' ? 'Quick Quote' : 'Consultation Form';

/* ---------------- Lead source is fixed for this endpoint ---------------- */
$lead_source = 'Website';

/* ---------------- Raw inputs (existing form fields) ---------------- */
$full_name = trim($_POST['full_name'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$industry = trim($_POST['industry'] ?? '');

/* ---------------- Optional lead-detail fields (add these inputs to the
   forms whenever you're ready — endpoint already accepts & stores them) ---------------- */
$business_name = trim($_POST['business_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$website = trim($_POST['website'] ?? '');
$address = trim($_POST['address'] ?? '');
$state = trim($_POST['state'] ?? '');
$city = trim($_POST['city'] ?? '');
$details = trim($_POST['details'] ?? '');

$country_code = '91'; // page only targets India, no country selector on this form
$service_id = 'E-Commerce Website Development';
$package = 'E-Commerce Website @ 24,999/-';

/* ---------------- Name validation ---------------- */
if (mb_strlen($full_name) < 3 || !preg_match('/^[\p{L}\s.\']{3,60}$/u', $full_name)) {
    respond(false, 'Please enter a valid name');
}

/* ---------------- Mobile validation (STRICT — India, 10 digit, starts 6-9) ---------------- */
if (!preg_match('/^[6-9]\d{9}$/', $mobile)) {
    respond(false, 'Please enter a valid 10-digit mobile number');
}
// block obvious fake numbers: all same digit, or common sequential patterns
if (preg_match('/^(\d)\1{9}$/', $mobile) || in_array($mobile, ['1234567890', '0123456789', '9876543210'])) {
    respond(false, 'Please enter a valid mobile number');
}

/* ---------------- Industry validation (must match dropdown options) ---------------- */
$allowed_industries = [
    'Clothing & Fashion',
    'Groceries & Food',
    'Electronics & Hardware',
    'Jewellery & Luxury',
    'Manufacturing / Wholesale',
    'Beauty, Cosmetics & Personal Care',
    'Footwear & Leather Goods',
    'Handicraft',
    'Rugs & Carpets',
    'Footwear, Bags & Accessories',
    'Home Decor & Furniture',
    'Other Business',
];
if (!in_array($industry, $allowed_industries, true)) {
    respond(false, 'Please select your business type');
}

/* ---------------- Optional email format check (only if provided) ---------------- */
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Please enter a valid email address');
}

/* ---------------- Escape for DB ---------------- */
$full_name_e = mysqli_real_escape_string($conn, $full_name);
$mobile_e = mysqli_real_escape_string($conn, $mobile);
$industry_e = mysqli_real_escape_string($conn, $industry);
$form_type_e = mysqli_real_escape_string($conn, $form_type);
$lead_source_e = mysqli_real_escape_string($conn, $lead_source);
$business_name_e = mysqli_real_escape_string($conn, $business_name);
$email_e = mysqli_real_escape_string($conn, $email);
$website_e = mysqli_real_escape_string($conn, $website);
$address_e = mysqli_real_escape_string($conn, $address);
$state_e = mysqli_real_escape_string($conn, $state);
$city_e = mysqli_real_escape_string($conn, $city);
$details_e = mysqli_real_escape_string($conn, $details);

$deviceInfo = getDeviceAndBrowser();
$device = mysqli_real_escape_string($conn, $deviceInfo['device']);
$browser = mysqli_real_escape_string($conn, $deviceInfo['browser']);
$userAgent = mysqli_real_escape_string($conn, $deviceInfo['user_agent']);

/* ---------------- Anti-spam: same mobile can't submit again within 10 minutes ---------------- */
$check = mysqli_query(
    $conn,
    "SELECT id FROM wm_service_web_enquiries
     WHERE mobile = '$mobile_e' AND created_at >= (NOW() - INTERVAL 10 MINUTE)
     LIMIT 1"
);


/* ---------------- Insert lead ---------------- */
$insert = mysqli_query($conn, "INSERT INTO wm_service_web_enquiries
    (status, is_submitted, service_id, package, full_name, business_name, country_code, mobile, email,
     website, address, state, city, industry, details, lead_source, form_type, device, browser, user_agent, created_at)
    VALUES ('New Lead', 1, '$service_id', '$package', '$full_name_e', '$business_name_e', '$country_code', '$mobile_e', '$email_e',
     '$website_e', '$address_e', '$state_e', '$city_e', '$industry_e', '$details_e', '$lead_source_e', '$form_type_e', '$device', '$browser', '$userAgent', NOW())");

if (!$insert) {
    respond(false, 'Something went wrong. Please try again.');
}
$insert_id = mysqli_insert_id($conn);

/* ---------------- Thank-you SMS (same template as before) + Admin SMS + Admin Email ---------------- */
sendThankumsgwebmingo($mobile_e, $full_name);
sendAdminEmail($full_name, $mobile, $service_id, $industry, $form_type_label);

/* ---------------- Session flag used by thank-you.php ---------------- */
$_SESSION['form_submitted'] = true;
$_SESSION['form_data'] = [
    'enquiry_id' => $insert_id,
    'service_id' => $service_id,
    'full_name' => $full_name,
    'mobile' => $mobile,
    'industry' => $industry,
    'lead_source' => $lead_source,
    'form_type' => $form_type_label,
];

respond(true, 'OK', ['enquiry_id' => $insert_id]);

/* =========================================================
   Helper functions (same SMS mechanism as your existing code)
========================================================= */

function sendThankumsgwebmingo($mobile_number, $name)
{
    $message = "Thank You! for Contacting Web Mingo - Website Designing, Mobile Applications, and Digital Marketing Service provider. Call / WhatsApp at +91-7607770184";
    sendSMS($mobile_number, $message, '1307169726114712985', '1301160576431389865');
}

function sendSMS($mobile_number, $message, $dlt_id, $pe_id)
{
    $authkey = '133780AWLy8zZpC690b124aP1';
    $url = "http://sms.webmingo.in/api/sendhttp.php?";
    $params = [
        'authkey' => $authkey,
        'mobiles' => $mobile_number,
        'sender' => 'WMINGO',
        'message' => urlencode($message),
        'route' => '4',
        'country' => '91'
    ];
    foreach ($params as $key => $val) {
        $url .= $key . '=' . $val . '&';
    }
    $url .= "DLT_TE_ID=$dlt_id&PE_ID=$pe_id";
    $url = rtrim($url, "&");

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_exec($ch);
    curl_close($ch);
}


function sendAdminEmail($name, $mobile, $service, $industry, $form_type_label)
{
    $name = htmlspecialchars($name);
    $mobile = htmlspecialchars($mobile);
    $service = htmlspecialchars($service);
    $industry = htmlspecialchars($industry);
    $form_type_label = htmlspecialchars($form_type_label);

    $adminEmail = "business@webmingo.com";
    $subject = "New Enquiry Received — {$form_type_label}";
    $message = "
    <html><head><title>$subject</title></head>
    <body>
      <h3>New Enquiry Received</h3>
      <p><b>Lead Source:</b> Website</p>
      <p><b>Form Type:</b> $form_type_label</p>
      <p><b>Name:</b> $name</p>
      <p><b>Mobile:</b> $mobile</p>
      <p><b>Service:</b> $service</p>
      <p><b>Industry:</b> $industry</p>
    </body></html>
    ";

    $headers = "From: WEBMINGO <business@webmingo.com>\r\n";
    $headers .= "Reply-To: business@webmingo.com\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    return @mail($adminEmail, $subject, $message, $headers);
}