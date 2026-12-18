<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
header('Content-Type: application/json');
session_start();
require 'db.php';
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $mobile_number = isset($_POST['mobile']) ? trim($_POST['mobile']) : '';

    // Validate mobile number
    if (!preg_match('/^[6-9]\d{9}$/', $mobile_number)) {
        echo json_encode([
            'success' => false,
            'error' => 'Invalid Mobile number'
        ]);
        exit;
    }

    // Generate OTP
    $otp = rand(100000, 999999);

    // Delete old OTP for this number
    $delete = mysqli_query($conn, "DELETE FROM wm_user_otp WHERE mobile='$mobile_number'");

    // Insert new OTP
    $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    $insert = mysqli_query($conn, "INSERT INTO wm_user_otp (mobile, otp, expiry) VALUES ('$mobile_number', '$otp', '$expiry')");

    if (!$insert) {
        echo json_encode([
            'success' => false,
            'error' => 'Database error: '.mysqli_error($conn)
        ]);
        exit;
    }

    // Prepare SMS
    $message = "{$otp} is the One Time Password(OTP) to verify your MOB number at Web Mingo, This OTP is Usable only once and is valid for 10 min,PLS DO NOT SHARE THE OTP WITH ANYONE";
    $dlt_id = '1307161465983326774';
    $pe_id  = '1301160576431389865';
    $authkey = '133780AWLy8zZpC690b124aP1';

    $params = [
        'authkey' => $authkey,
        'mobiles' => $mobile_number,
        'sender'  => 'WMINGO',
        'message' => urlencode($message),
        'route'   => '4',
        'country' => '91',
        'DLT_TE_ID' => $dlt_id,
        'PE_ID' => $pe_id
    ];

    $url = "http://sms.webmingo.in/api/sendhttp.php?" . http_build_query($params);

    // Send SMS using cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $output = curl_exec($ch);
    $curl_error = curl_error($ch);
    curl_close($ch);

    if ($output === false) {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to send OTP: ' . $curl_error
        ]);
        exit;
    }

    // Success
    echo json_encode([
        'success' => true,
        'message' => 'OTP Sent Successfully'
    ]);
    exit;

} else {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid request method'
    ]);
    exit;
}
?>