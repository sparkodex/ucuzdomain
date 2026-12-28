"""
UcuzDomain Public REST API v1 — Python (zero-dependency) Example
Docs: https://ucuzdomain.com.tr/developers/api
"""

import json
import urllib.parse
import urllib.request

BASE_URL = "https://ucuzdomain.com.tr/api/v1"
CLIENT_NAME = "github-python-example"


def api_get(endpoint: str, **params) -> dict:
    query = urllib.parse.urlencode(params)
    url = f"{BASE_URL}/{endpoint}?{query}" if query else f"{BASE_URL}/{endpoint}"
    req = urllib.request.Request(url, headers={"X-Client-Name": CLIENT_NAME})
    with urllib.request.urlopen(req, timeout=15) as resp:
        return json.loads(resp.read().decode("utf-8"))


if __name__ == "__main__":
    payload = api_get("tld", tld="com.tr", currency="TRY", sort="transfer", limit=10)
    data = payload.get("data", {})
    print(f"Source: {data.get('source_url')}")
    for row in data.get("prices", []):
        tra = row.get("transfer")
        tra_text = "Free" if tra == 0 else (f"{tra} TRY" if tra is not None else "—")
        print(f"{row['registrar']['name']:18s} | Register: {row.get('register')} TRY | Transfer: {tra_text}")

