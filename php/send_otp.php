<?php
/**
 * Send an OTP SMS with the DV Connect OTP SMS API.
 * https://dvconnect.in/otp-sms.php
 *
 * Usage (CLI):  DV_OTP_API_KEY=your-key php send_otp.php 9876543210
 */

function dv_send_otp(string $mobile, string $otp, string $apiKey): array
{
    $url = 'https://dvhosting.in/api-sms-v3.php?' . http_build_query([
        'api_key' => $apiKey,
        'number'  => $mobile,
        'otp'     => $otp,
    ]);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_SSL_VERIFYPEER => true,   // keep certificate checks on
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);
    $body  = curl_exec($ch);
    $error = curl_error($ch);
    $code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($body === false) {
        return ['ok' => false, 'error' => $error];
    }
    return ['ok' => $code === 200, 'http_code' => $code, 'response' => $body];
}

// Generate a secure 6-digit code
function dv_generate_otp(int $digits = 6): string
{
    return str_pad((string) random_int(0, 10 ** $digits - 1), $digits, '0', STR_PAD_LEFT);
}

if (PHP_SAPI === 'cli' && realpath($argv[0]) === __FILE__) {
    $apiKey = getenv('DV_OTP_API_KEY') ?: exit("Set DV_OTP_API_KEY first\n");
    $mobile = $argv[1] ?? exit("Usage: php send_otp.php <10-digit mobile>\n");
    if (!preg_match('/^[6-9]\d{9}$/', $mobile)) {
        exit("Enter a valid 10-digit Indian mobile number\n");
    }

    $otp    = dv_generate_otp();
    $result = dv_send_otp($mobile, $otp, $apiKey);
    print_r($result);

    // In your app: save password_hash($otp, PASSWORD_DEFAULT) with an expiry time,
    // then check the user's input with password_verify().
}
