// Send an OTP SMS with the DV Connect OTP SMS API (Node.js 18+, no packages needed).
// https://dvconnect.in/otp-sms.php
//
// Usage:  DV_OTP_API_KEY=your-key node send-otp.js 9876543210

const crypto = require('node:crypto');

function generateOtp(digits = 6) {
  return crypto.randomInt(0, 10 ** digits).toString().padStart(digits, '0');
}

async function sendOtp(mobile, otp, apiKey) {
  const params = new URLSearchParams({ api_key: apiKey, number: mobile, otp });
  const res = await fetch(`https://dvhosting.in/api-sms-v3.php?${params}`, {
    signal: AbortSignal.timeout(15000),
  });
  return { ok: res.ok, status: res.status, response: await res.text() };
}

module.exports = { generateOtp, sendOtp };

if (require.main === module) {
  const apiKey = process.env.DV_OTP_API_KEY;
  const mobile = process.argv[2];
  if (!apiKey) throw new Error('Set DV_OTP_API_KEY first');
  if (!/^[6-9]\d{9}$/.test(mobile || '')) throw new Error('Usage: node send-otp.js <10-digit mobile>');

  const otp = generateOtp();
  sendOtp(mobile, otp, apiKey)
    .then((r) => console.log(r))
    .catch((e) => console.error('Request failed:', e.message));

  // In your app: store a hash of the OTP with an expiry time and compare the
  // user's input with crypto.timingSafeEqual().
}
