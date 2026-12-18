<?php
error_reporting(0);
ini_set('display_errors', '0');
session_start();
require 'db.php';
require 'config.php';
require 'device_helper.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $service_id   = mysqli_real_escape_string($conn, $_POST['service_id'] ?? '');
    $full_name    = mysqli_real_escape_string($conn, $_POST['full_name'] ?? '');
    $email        = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $mobile       = mysqli_real_escape_string($conn, $_POST['mobile'] ?? '');
    $industry     = mysqli_real_escape_string($conn, $_POST['industry'] ?? '');
    $details      = mysqli_real_escape_string($conn, $_POST['details'] ?? '');
    $country_code = mysqli_real_escape_string($conn, $_POST['country_code'] ?? '');
    $recaptcha    = $_POST['g-recaptcha-response'] ?? '';

    if (!$service_id || !$full_name || !$email || !$mobile || !$recaptcha) {
        die("All fields required");
    }

    $package = !empty($_POST['package1']) ? $_POST['package1']
             : (!empty($_POST['package2']) ? $_POST['package2'] : '24999/-');
    $package = mysqli_real_escape_string($conn, $package);

    $deviceInfo = getDeviceAndBrowser();
    $device     = mysqli_real_escape_string($conn, $deviceInfo['device']);
    $browser    = mysqli_real_escape_string($conn, $deviceInfo['browser']);
    $userAgent  = mysqli_real_escape_string($conn, $deviceInfo['user_agent']);

    $secret = "6LcXv24sAAAAALxAOLs0nP4nTsFTWKiH7QWYSdoe";
    $verify = @file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$recaptcha");
    $captcha_success = json_decode($verify);

    if ($captcha_success && $captcha_success->success == true) {

        $existing = mysqli_query($conn, "SELECT id FROM wm_service_web_enquiries 
            WHERE mobile='$mobile' AND is_submitted=0 
            ORDER BY id DESC LIMIT 1");

        if ($existing && mysqli_num_rows($existing) > 0) {
            $row = mysqli_fetch_assoc($existing);
            $insert_id = $row['id'];
            mysqli_query($conn, "UPDATE wm_service_web_enquiries SET
                status='submitted', is_submitted=1,
                service_id='$service_id', package='$package', full_name='$full_name',
                country_code='$country_code', email='$email', industry='$industry', details='$details',
                device='$device', browser='$browser', user_agent='$userAgent'
                WHERE id=$insert_id");
        } else {
            mysqli_query($conn, "INSERT INTO wm_service_web_enquiries
                (status, is_submitted, service_id, package, full_name, country_code, email, mobile, industry, details, device, browser, user_agent)
                VALUES ('submitted', 1, '$service_id', '$package', '$full_name', '$country_code', '$email', '$mobile', '$industry', '$details', '$device', '$browser', '$userAgent')");
            $insert_id = mysqli_insert_id($conn);
        }

        if (!empty($mobile)) {
            if (!empty($country_code) && $country_code == '91') {
                sendThankumsgwebmingo($mobile, $full_name);
            }
            sendAdminmsgWebMingo('7607770184', $full_name, $email, $mobile, $service_id);
        }
        sendCustomerEmail($full_name, $email, $service_id, $industry, $details);
        sendAdminEmail($full_name, $email, $mobile, $service_id, $industry, $details);

        $_SESSION['form_submitted'] = true;
        $_SESSION['form_data'] = [
            'enquiry_id' => $insert_id,
            'service_id' => $_POST['service_id'],
            'full_name'  => $_POST['full_name'],
            'email'      => $_POST['email'],
            'mobile'     => $_POST['mobile'],
            'industry'   => $_POST['industry'] ?? '',
            'details'    => $_POST['details']
        ];
        header("Location: thank-you.php");
        exit;

    } else {
        echo "reCAPTCHA Failed!";
    }
}

function sendAdminmsgWebMingo($mobile_number, $name, $email, $mobile, $service) {
    $message = "Congratulations! \n you have received a business inquiry Name: {$name} Email Id: {$email} Mobile: {$mobile} Service: {$service} \n Regards \n Web Mingo";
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

function sendCustomerEmail($name, $email, $service, $industry, $details) {
    $name     = htmlspecialchars($name);
    $email    = htmlspecialchars($email);
    $service  = htmlspecialchars($service);
    $industry = htmlspecialchars($industry);
    $details  = nl2br(htmlspecialchars($details));

    $subject = "Thank you for your enquiry";
    $message = "
    <html><head><title>$subject</title></head>
    <body>
      <h3>Hi $name,</h3>
      <p>Thank you for contacting us regarding <b>$service</b>.</p>
      <p><b>Industry:</b> $industry</p>
      <p>Details:<br>$details</p>
      <p>We will get back to you shortly.</p>
      <br><p><b>WEBMINGO Team</b></p>
    </body></html>
    ";

    $headers  = "From: WEBMINGO <business@webmingo.com>\r\n";
    $headers .= "Reply-To: business@webmingo.com\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    return mail($email, $subject, $message, $headers);
}

function sendAdminEmail($name, $email, $mobile, $service, $industry, $details) {
    $name     = htmlspecialchars($name);
    $email    = htmlspecialchars($email);
    $mobile   = htmlspecialchars($mobile);
    $service  = htmlspecialchars($service);
    $industry = htmlspecialchars($industry);
    $details  = nl2br(htmlspecialchars($details));

    $adminEmail = "business@webmingo.com";
    $subject = "New Enquiry Received";
    $message = "
    <html><head><title>$subject</title></head>
    <body>
      <h3>New Enquiry Received</h3>
      <p><b>Name:</b> $name</p>
      <p><b>Email:</b> $email</p>
      <p><b>Mobile:</b> $mobile</p>
      <p><b>Service:</b> $service</p>
      <p><b>Industry:</b> $industry</p>
      <p><b>Details:</b><br>$details</p>
    </body></html>
    ";

    $headers  = "From: WEBMINGO <business@webmingo.com>\r\n";
    $headers .= "Reply-To: business@webmingo.com\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    return mail($adminEmail, $subject, $message, $headers);
}
?>