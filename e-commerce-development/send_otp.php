<?php
error_reporting(0);
ini_set('display_errors', '0');
header('Content-Type: application/json');
session_start();
require 'db.php';
require 'config.php';
require 'device_helper.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mobile_number = isset($_POST['mobile']) ? trim($_POST['mobile']) : '';

    if (!preg_match('/^[6-9]\d{9}$/', $mobile_number)) {
        echo json_encode(['success' => false, 'error' => 'Invalid Mobile number']);
        exit;
    }

    $mobileEsc    = mysqli_real_escape_string($conn, $mobile_number);
    $full_name    = mysqli_real_escape_string($conn, trim($_POST['full_name'] ?? ''));
    $email        = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $industry     = mysqli_real_escape_string($conn, trim($_POST['industry'] ?? ''));
    $details      = mysqli_real_escape_string($conn, trim($_POST['details'] ?? ''));
    $country_code = mysqli_real_escape_string($conn, trim($_POST['country_code'] ?? '91'));

    $deviceInfo = getDeviceAndBrowser();
    $device     = mysqli_real_escape_string($conn, $deviceInfo['device']);
    $browser    = mysqli_real_escape_string($conn, $deviceInfo['browser']);
    $userAgent  = mysqli_real_escape_string($conn, $deviceInfo['user_agent']);

    $otp = rand(100000, 999999);
    mysqli_query($conn, "DELETE FROM wm_user_otp WHERE mobile='$mobileEsc'");
    $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    $insert = mysqli_query($conn, "INSERT INTO wm_user_otp (mobile, otp, expiry) VALUES ('$mobileEsc', '$otp', '$expiry')");

    if (!$insert) {
        echo json_encode(['success' => false, 'error' => 'Database error']);
        exit;
    }

    // Step-tracking: OTP just sent, not verified yet, form not submitted yet.
    // Save whatever was already filled in, so this lead exists even if the
    // person never enters/verifies the OTP. If a row already exists for this
    // mobile (not yet submitted), UPDATE it instead of creating a duplicate.
    $existing = mysqli_query($conn, "SELECT id FROM wm_service_web_enquiries 
        WHERE mobile='$mobileEsc' AND is_submitted=0 
        ORDER BY id DESC LIMIT 1");

    if ($existing && mysqli_num_rows($existing) > 0) {
        $row = mysqli_fetch_assoc($existing);
        $id  = (int) $row['id'];
        mysqli_query($conn, "UPDATE wm_service_web_enquiries SET
            status='otp_sent',
            full_name='$full_name', email='$email', industry='$industry',
            details='$details', country_code='$country_code', package='24999/-',
            device='$device', browser='$browser', user_agent='$userAgent'
            WHERE id=$id");
    } else {
        mysqli_query($conn, "INSERT INTO wm_service_web_enquiries
            (status, is_submitted, mobile, country_code, full_name, email, industry, details, package, device, browser, user_agent)
            VALUES ('otp_sent', 0, '$mobileEsc', '$country_code', '$full_name', '$email', '$industry', '$details', '24999/-', '$device', '$browser', '$userAgent')");
    }

    $message = "{$otp} is the One Time Password(OTP) to verify your MOB number at Web Mingo, This OTP is Usable only once and is valid for 10 min,PLS DO NOT SHARE THE OTP WITH ANYONE";
    $params = [
        'authkey'   => '133780AWLy8zZpC690b124aP1',
        'mobiles'   => $mobile_number,
        'sender'    => 'WMINGO',
        'message'   => urlencode($message),
        'route'     => '4',
        'country'   => '91',
        'DLT_TE_ID' => '1307161465983326774',
        'PE_ID'     => '1301160576431389865'
    ];
    $url = "http://sms.webmingo.in/api/sendhttp.php?" . http_build_query($params);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $output     = curl_exec($ch);
    $curl_error = curl_error($ch);
    curl_close($ch);

    if ($output === false) {
        echo json_encode(['success' => false, 'error' => 'Failed to send OTP: ' . $curl_error]);
        exit;
    }

    echo json_encode(['success' => true, 'message' => 'OTP Sent Successfully']);
    exit;
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}