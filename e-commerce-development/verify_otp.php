<?php
error_reporting(0);
ini_set('display_errors', '0');
header('Content-Type: application/json');
session_start();
require 'db.php';
require 'config.php';
require 'device_helper.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mobile       = isset($_POST['mobile']) ? mysqli_real_escape_string($conn, trim($_POST['mobile'])) : '';
    $otp          = isset($_POST['otp']) ? mysqli_real_escape_string($conn, trim($_POST['otp'])) : '';
    $full_name    = mysqli_real_escape_string($conn, trim($_POST['full_name'] ?? ''));
    $details      = mysqli_real_escape_string($conn, trim($_POST['details'] ?? ''));
    $country_code = mysqli_real_escape_string($conn, trim($_POST['country_code'] ?? '91'));
    $service_id   = mysqli_real_escape_string($conn, trim($_POST['service_id'] ?? 'E-Commerce Website Development'));
    $package      = mysqli_real_escape_string($conn, trim($_POST['package2'] ?? '24999/-'));

    $deviceInfo = getDeviceAndBrowser();
    $device     = mysqli_real_escape_string($conn, $deviceInfo['device']);
    $browser    = mysqli_real_escape_string($conn, $deviceInfo['browser']);
    $userAgent  = mysqli_real_escape_string($conn, $deviceInfo['user_agent']);

    if ($mobile === '' || $otp === '') {
        echo json_encode(['success' => false, 'isValid' => false, 'error' => 'Mobile and OTP required']);
        exit;
    }

    $query  = "SELECT * FROM wm_user_otp WHERE mobile='$mobile' AND otp='$otp' AND expiry > NOW()";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        mysqli_query($conn, "DELETE FROM wm_user_otp WHERE mobile='$mobile'");

        $existing = mysqli_query($conn, "SELECT id FROM wm_service_web_enquiries 
            WHERE mobile='$mobile' AND is_submitted=0 
            ORDER BY id DESC LIMIT 1");

        if ($existing && mysqli_num_rows($existing) > 0) {
            $row       = mysqli_fetch_assoc($existing);
            $insert_id = (int) $row['id'];
            mysqli_query($conn, "UPDATE wm_service_web_enquiries SET
                status='submitted', is_submitted=1,
                service_id='$service_id', package='$package', full_name='$full_name',
                country_code='$country_code', details='$details',
                device='$device', browser='$browser', user_agent='$userAgent'
                WHERE id=$insert_id");
        } else {
            mysqli_query($conn, "INSERT INTO wm_service_web_enquiries
                (status, is_submitted, service_id, package, full_name, country_code, mobile, details, device, browser, user_agent)
                VALUES ('submitted', 1, '$service_id', '$package', '$full_name', '$country_code', '$mobile', '$details', '$device', '$browser', '$userAgent')");
            $insert_id = mysqli_insert_id($conn);
        }

        if ($country_code == '91') {
            sendThankumsgwebmingo($mobile, $full_name);
        }
        sendAdminmsgWebMingo('7607770184', $full_name, $mobile, $service_id);
        sendAdminEmailOtp($full_name, $mobile, $service_id, $details);

        $_SESSION['form_submitted'] = true;
        $_SESSION['form_data'] = [
            'enquiry_id' => $insert_id,
            'service_id' => $service_id,
            'full_name'  => $full_name,
            'mobile'     => $mobile,
            'details'    => $details
        ];

        echo json_encode(['success' => true, 'isValid' => true]);
    } else {
        echo json_encode(['success' => false, 'isValid' => false]);
    }
    exit;
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

function sendAdminmsgWebMingo($mobile_number, $name, $mobile, $service) {
    $message = "Congratulations! \n you have received a business inquiry Name: {$name} Mobile: {$mobile} Service: {$service} \n Regards \n Web Mingo";
    sendSMS($mobile_number, $message, '1307168045673892869', '1301160576431389865');
}

function sendThankumsgwebmingo($mobile_number, $name) {
    $message = "Thank You! for Contacting Web Mingo - Website Designing, Mobile Applications, and Digital Marketing Service provider. Call / WhatsApp at +91-7607770184";
    sendSMS($mobile_number, $message, '1307169726114712985', '1301160576431389865');
}

function sendSMS($mobile_number, $message, $dlt_id, $pe_id) {
    $authkey = '133780AWLy8zZpC690b124aP1';
    $url = "http://sms.webmingo.in/api/sendhttp.php?";
    $params = [
        'authkey' => $authkey,
        'mobiles' => $mobile_number,
        'sender'  => 'WMINGO',
        'message' => urlencode($message),
        'route'   => '4',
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

function sendAdminEmailOtp($name, $mobile, $service, $details) {
    $name    = htmlspecialchars($name);
    $mobile  = htmlspecialchars($mobile);
    $service = htmlspecialchars($service);
    $details = nl2br(htmlspecialchars($details));

    $adminEmail = "business@webmingo.com";
    $subject = "New Enquiry Received";
    $message = "
    <html><head><title>$subject</title></head>
    <body>
      <h3>New Enquiry Received</h3>
      <p><b>Name:</b> $name</p>
      <p><b>Mobile:</b> $mobile</p>
      <p><b>Service:</b> $service</p>
      <p><b>Details:</b><br>$details</p>
    </body></html>
    ";

    $headers  = "From: WEBMINGO <business@webmingo.com>\r\n";
    $headers .= "Reply-To: business@webmingo.com\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    return mail($adminEmail, $subject, $message, $headers);
}