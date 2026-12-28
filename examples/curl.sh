#!/usr/bin/env bash
# UcuzDomain Public REST API v1 — cURL Examples
# Docs: https://ucuzdomain.com.tr/developers/api

BASE_URL="https://ucuzdomain.com.tr/api/v1"
CLIENT="github-curl-example"

echo "=== 1. Platform Meta & Live TCMB Exchange Rates ==="
curl -sS -H "X-Client-Name: ${CLIENT}" "${BASE_URL}/meta" | head -c 500
echo ""

echo "=== 2. Popular TLDs Sorted by Cheapest Registration (TRY) ==="
curl -sS -H "X-Client-Name: ${CLIENT}" "${BASE_URL}/tlds?filter=popular&sort=register&currency=TRY&limit=5" | head -c 500
echo ""

echo "=== 3. .com.tr Registrar Comparison Sorted by Transfer (0 = Free) ==="
curl -sS -H "X-Client-Name: ${CLIENT}" "${BASE_URL}/tld?tld=com.tr&sort=transfer&currency=TRY&limit=10" | head -c 500
echo ""

echo "=== 4. Active Registrars List ==="
curl -sS -H "X-Client-Name: ${CLIENT}" "${BASE_URL}/registrars?limit=10" | head -c 500
echo ""

echo "=== 5. Active Discount Campaigns ==="
curl -sS -H "X-Client-Name: ${CLIENT}" "${BASE_URL}/campaigns?currency=TRY&limit=5" | head -c 500
echo ""

