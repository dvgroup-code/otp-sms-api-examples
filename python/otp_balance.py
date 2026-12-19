"""Check the remaining OTP SMS balance on your DV Connect API key.

Usage:  DV_OTP_API_KEY=your-key python3 otp_balance.py
"""
import json
import os
import sys
import urllib.parse
import urllib.request


def otp_balance(api_key: str) -> dict:
    query = urllib.parse.urlencode({"api_key": api_key})
    url = f"https://dvhosting.in/otp_count_api.php?{query}"
    with urllib.request.urlopen(url, timeout=15) as res:
        return json.loads(res.read().decode())


if __name__ == "__main__":
    api_key = os.environ.get("DV_OTP_API_KEY") or sys.exit("Set DV_OTP_API_KEY first")
    data = otp_balance(api_key)
    if data.get("return"):
        print(f"OTP SMS left: {data['sms_count']}")
        if data["sms_count"] < 100:
            print("Balance is low - top up at https://dvconnect.in/otp-sms.php")
    else:
        print(f"Error: {data.get('message')}")
