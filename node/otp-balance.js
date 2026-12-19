// Check the remaining OTP SMS balance on your DV Connect API key (Node.js 18+).
//
// Usage:  DV_OTP_API_KEY=your-key node otp-balance.js

async function otpBalance(apiKey) {
  const params = new URLSearchParams({ api_key: apiKey });
  const res = await fetch(`https://dvhosting.in/otp_count_api.php?${params}`, {
    signal: AbortSignal.timeout(15000),
  });
  return res.json();
}

module.exports = { otpBalance };

if (require.main === module) {
  const apiKey = process.env.DV_OTP_API_KEY;
  if (!apiKey) throw new Error('Set DV_OTP_API_KEY first');

  otpBalance(apiKey)
    .then((data) => {
      if (data.return) {
        console.log(`OTP SMS left: ${data.sms_count}`);
        if (data.sms_count < 100) console.log('Balance is low - top up at https://dvconnect.in/otp-sms.php');
      } else {
        console.log(`Error: ${data.message}`);
      }
    })
    .catch((e) => console.error('Request failed:', e.message));
}
