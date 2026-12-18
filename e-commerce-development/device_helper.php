<?php
/**
 * Detects Device Type (Mobile / Tablet / Desktop) and Browser from User-Agent.
 * Include this in send_otp.php, verify_otp.php and submit.php
 */
function getDeviceAndBrowser() {
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

    // ---- Device Type ----
    $device = 'Desktop';
    if (preg_match('/tablet|ipad|playbook|silk/i', $ua) ||
        (preg_match('/android/i', $ua) && !preg_match('/mobile/i', $ua))) {
        $device = 'Tablet';
    } elseif (preg_match('/mobile|iphone|ipod|android|blackberry|opera mini|iemobile|windows phone/i', $ua)) {
        $device = 'Mobile';
    }

    // ---- Browser ----
    $browser = 'Unknown';
    if (preg_match('/edg\//i', $ua)) {
        $browser = 'Edge';
    } elseif (preg_match('/opr\//i', $ua) || preg_match('/opera/i', $ua)) {
        $browser = 'Opera';
    } elseif (preg_match('/chrome\//i', $ua) && !preg_match('/chromium/i', $ua)) {
        $browser = 'Chrome';
    } elseif (preg_match('/firefox\//i', $ua)) {
        $browser = 'Firefox';
    } elseif (preg_match('/safari\//i', $ua) && !preg_match('/chrome/i', $ua)) {
        $browser = 'Safari';
    } elseif (preg_match('/msie|trident/i', $ua)) {
        $browser = 'Internet Explorer';
    }

    return [
        'device'     => $device,
        'browser'    => $browser,
        'user_agent' => substr($ua, 0, 255), // safety trim for VARCHAR(255)
    ];
}