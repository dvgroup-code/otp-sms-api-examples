"""Send an OTP SMS with the DV Connect OTP SMS API (Python 3, standard library only).

https://dvconnect.in/otp-sms.php

Usage:  DV_OTP_API_KEY=your-key python3 send_otp.py 9876543210
"""
import os
import re
import secrets
import sys
import urllib.parse
import urllib.request


def generate_otp(digits: int = 6) -> str:
    return str(secrets.randbelow(10 ** digits)).zfill(digits)


def send_otp(mobile: str, otp: str, api_key: str) -> dict:
    query = urllib.parse.urlencode({"api_key": api_key, "number": mobile, "otp": otp})
    url = f"https://dvhosting.in/api-sms-v3.php?{query}"
    with urllib.request.urlopen(url, timeout=15) as res:  # certificate checks stay on
        return {"status": res.status, "response": res.read().decode()}


if __name__ == "__main__":
    api_key = os.environ.get("DV_OTP_API_KEY") or sys.exit("Set DV_OTP_API_KEY first")
    if len(sys.argv) < 2 or not re.fullmatch(r"[6-9]\d{9}", sys.argv[1]):
        sys.exit("Usage: python3 send_otp.py <10-digit mobile>")

    code = generate_otp()
    print(send_otp(sys.argv[1], code, api_key))

    # In your app: store a hash of the code with an expiry time and compare the
    # user's input with hmac.compare_digest().
