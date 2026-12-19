<?php
/**
 * Check the remaining OTP SMS balance on your DV Connect API key.
 *
 * Usage (CLI):  DV_OTP_API_KEY=your-key php otp_balance.php
 * Tip: run it from cron and alert yourself when the balance is low.
 */

function dv_otp_balance(string $apiKey): array
{
    $url = 'https://dvhosting.in/otp_count_api.php?' . http_build_query(['api_key' => $apiKey]);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);
    $body = curl_exec($ch);
    curl_close($ch);

    $data = json_decode((string) $body, true);
    return is_array($data) ? $data : ['return' => false, 'message' => 'Unexpected response'];
}

if (PHP_SAPI === 'cli' && realpath($argv[0]) === __FILE__) {
    $apiKey = getenv('DV_OTP_API_KEY') ?: exit("Set DV_OTP_API_KEY first\n");
    $data   = dv_otp_balance($apiKey);

    if (!empty($data['return'])) {
        echo "OTP SMS left: {$data['sms_count']}\n";
        if ($data['sms_count'] < 100) {
            echo "Balance is low - top up at https://dvconnect.in/otp-sms.php\n";
        }
    } else {
        echo 'Error: ' . ($data['message'] ?? 'unknown') . "\n";
    }
}
