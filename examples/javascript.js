/**
 * UcuzDomain Public REST API v1 — JavaScript (Node 18+ / Browser) Example
 * Docs: https://ucuzdomain.com.tr/developers/api
 */

const BASE_URL = 'https://ucuzdomain.com.tr/api/v1';
const CLIENT_NAME = 'github-js-example';

async function fetchJson(endpoint, params = {}) {
  const url = new URL(`${BASE_URL}/${endpoint}`);
  Object.entries(params).forEach(([key, val]) => url.searchParams.set(key, String(val)));

  const res = await fetch(url, {
    headers: { 'X-Client-Name': CLIENT_NAME },
  });
  if (!res.ok) {
    throw new Error(`HTTP ${res.status}: ${await res.text()}`);
  }
  return res.json();
}

async function main() {
  const result = await fetchJson('tld', {
    tld: 'com.tr',
    currency: 'TRY',
    sort: 'transfer',
    limit: 10,
  });

  console.log(`Source: ${result.data.source_url}`);
  for (const row of result.data.prices || []) {
    const transferLabel =
      row.transfer === 0 ? 'Free' : row.transfer != null ? `${row.transfer} TRY` : '—';
    console.log(
      `${row.registrar.name.padEnd(18)} | Register: ${row.register} TRY | Transfer: ${transferLabel}`
    );
  }
}

main().catch(console.error);

