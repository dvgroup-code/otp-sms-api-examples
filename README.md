# OTP SMS API examples (PHP, Node.js, Python, cURL)

Ready-to-use code for sending OTP SMS to Indian mobile numbers with the [DV Connect OTP SMS API](https://dvconnect.in/otp-sms.php), and for checking your remaining OTP balance.

Use it for login verification, sign-up confirmation, password reset or order confirmation on your website or app.

## Before you start

1. Buy an OTP SMS pack on [dvconnect.in/otp-sms.php](https://dvconnect.in/otp-sms.php). The order activates within about 2 minutes of payment.
2. Copy your **API key** from your client area.
3. Keep the key on your server (an environment variable is best). Never put it in browser JavaScript or a mobile app.

All examples read the key from the `DV_OTP_API_KEY` environment variable.

## The API in one minute

| Action | Request |
|---|---|
| Send an OTP | `GET https://dvhosting.in/api-sms-v3.php?api_key=API_KEY&number=MOBILE&otp=CODE` |
| Check balance | `GET https://dvhosting.in/otp_count_api.php?api_key=API_KEY` |

- `number` is the customer's 10-digit Indian mobile number.
- `otp` is the code **you** generate. Store it (hashed) with an expiry time, then compare it with what the user types.

Balance response:

```json
{ "return": true, "sms_count": 150, "message": "OTP SMS count fetched successfully." }
```

## Quick test with cURL

```bash
export DV_OTP_API_KEY="your-key"
curl "https://dvhosting.in/api-sms-v3.php?api_key=$DV_OTP_API_KEY&number=9876543210&otp=482913"
curl "https://dvhosting.in/otp_count_api.php?api_key=$DV_OTP_API_KEY"
```

## Examples

| Language | Send OTP | Check balance |
|---|---|---|
| PHP | [php/send_otp.php](php/send_otp.php) | [php/otp_balance.php](php/otp_balance.php) |
| Node.js (18+) | [node/send-otp.js](node/send-otp.js) | [node/otp-balance.js](node/otp-balance.js) |
| Python 3 | [python/send_otp.py](python/send_otp.py) | [python/otp_balance.py](python/otp_balance.py) |

Every example:

- generates a secure random 6-digit code
- keeps SSL certificate checks **on**
- URL-encodes the parameters
- sets a timeout, so a slow network can't hang your page

## Good practice for OTP verification

- Let a code live for 5 minutes, and let it be used only once.
- Allow 3–5 wrong attempts, then ask for a new code.
- Wait 30–60 seconds before allowing "resend".
- Compare codes with a constant-time function (`hash_equals` in PHP, `crypto.timingSafeEqual` in Node, `hmac.compare_digest` in Python).
- Check your balance from a cron job and alert yourself before it runs out.

## Related services

- [Transactional SMS](https://dvconnect.in/transactional-sms.php) for order and payment alerts
- [Voice OTP](https://dvconnect.in/voice-otp.php) for users who don't receive SMS
- [Official WhatsApp Business API chatbot](https://dvconnect.in/whatsapp-chatbot.php)

## Support

DV Group · [dvconnect.in](https://dvconnect.in) · support@dvhosting.in · +91-11-6965-3983 (call or WhatsApp)

## License

MIT. See [LICENSE](LICENSE).
