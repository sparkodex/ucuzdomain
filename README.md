# UcuzDomain — Live Domain Price Comparison API, Remote MCP & Tools

[![Website](https://img.shields.io/badge/Website-ucuzdomain.com.tr-f97316?style=flat-square)](https://ucuzdomain.com.tr)
[![REST API](https://img.shields.io/badge/REST%20API-v1-2563eb?style=flat-square)](https://ucuzdomain.com.tr/developers/api)
[![MCP](https://img.shields.io/badge/Remote%20MCP-2025--11--25-7c3aed?style=flat-square)](https://ucuzdomain.com.tr/developers/mcp)
[![License: MIT](https://img.shields.io/badge/License-MIT-16a34a?style=flat-square)](LICENSE)

> **🇹🇷 Türkçe dokümantasyon için:** [README.tr.md](README.tr.md)

**[UcuzDomain](https://ucuzdomain.com.tr)** is an independent domain price comparison platform tracking live **registration**, **renewal**, **transfer** (including **free transfers**), and **3-year total** prices across accredited Turkish (TRABİS) and global (ICANN) registrars for **1,780+ domain extensions (TLDs)** — normalized with live CBRT (TCMB) exchange rates (`TRY`, `USD`, `EUR`).

This public repository contains **integration guides**, **Remote MCP configuration**, and **zero-dependency REST API examples** for developers and AI agents.

---

## Live Platform & Free Tools

| Tool / Page | Description |
| :--- | :--- |
| [All Domain Extensions](https://ucuzdomain.com.tr/tlds) | Live cheapest registration, renewal & transfer prices for 1,780+ TLDs |
| [Popular Extensions](https://ucuzdomain.com.tr/popular-tlds) | `.com`, `.net`, `.org`, `.xyz`, `.io`, `.ai` price comparisons |
| [Local `.TR` Extensions](https://ucuzdomain.com.tr/local-tlds) | Official TRABİS `.com.tr`, `.tr`, `.net.tr`, `.org.tr` prices |
| [Accredited Registrars](https://ucuzdomain.com.tr/registrars) | Directory of tracked registrars and full TLD price lists |
| [Registrar Comparison](https://ucuzdomain.com.tr/compare) | Side-by-side comparison between any two registrars |
| [Bulk Domain Cost Calculator](https://ucuzdomain.com.tr/calculator) | Portfolio calculator with shareable URLs (`?items=com:5,com.tr:3`) |
| [WHOIS & Availability Lookup](https://ucuzdomain.com.tr/whois) | Free RDAP/WHOIS lookup (single or up to 5 domains) |
| [Market Statistics](https://ucuzdomain.com.tr/stats) | Aggregate TLD & registrar pricing analytics |
| [Free Domains Directory](https://ucuzdomain.com.tr/free-domains) | Curated list of independent free domain providers |
| [`/llms.txt`](https://ucuzdomain.com.tr/llms.txt) | Machine-readable discovery file for AI/LLM agents |

---

## Remote MCP Server (AI Agents)

Connect **Claude Desktop**, **ChatGPT**, **Cursor**, **Windsurf**, **VS Code**, or **Antigravity** directly to UcuzDomain's live domain price database — **no API key required**.

- **Endpoint:** `https://ucuzdomain.com.tr/api/mcp`
- **Protocol:** Streamable HTTP (`JSON-RPC 2.0`, MCP `2025-11-25`)
- **Authentication:** None (auth-free, read-only)
- **Rate Limit:** `120` requests / minute (IP-based)
- **Docs:** [ucuzdomain.com.tr/developers/mcp](https://ucuzdomain.com.tr/developers/mcp)

```json
{
  "mcpServers": {
    "ucuzdomain": {
      "url": "https://ucuzdomain.com.tr/api/mcp"
    }
  }
}
```

### Available MCP Tools

| Tool | Description |
| :--- | :--- |
| `search_tlds` | Search/list TLDs by keyword, category, filter (`all`/`popular`/`local`), or bulk `ids` |
| `get_tld_prices` | Compare all registrars for a single TLD (register, renewal, transfer, 3-year total, warnings, campaigns) |
| `list_registrars` | List active registrars with IDs, accreditation & TLD counts |
| `get_registrar_prices` | Get a specific registrar's price list, warnings & active campaigns |
| `get_active_campaigns` | List active promo prices & coupon codes across registrars |

See [mcp/README.md](mcp/README.md) and [mcp/mcp_config.json](mcp/mcp_config.json) for full setup details and example prompts.

---

## Public REST API (`v1`)

Read-only JSON API for live TLD prices, registrar catalogs, and campaigns.

- **Base URL:** `https://ucuzdomain.com.tr/api/v1`
- **Required on `/api/v1/*`:** `X-Client-Name` header **or** `?client=` query parameter identifying your app (e.g. `my-domain-app`)
- **Currencies:** `USD` (default), `TRY`, `EUR` (live TCMB rates)
- **Free Transfers:** Returned as numeric `0` (unavailable transfer prices are omitted/`null`)
- **Docs:** [ucuzdomain.com.tr/developers/api](https://ucuzdomain.com.tr/developers/api)

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api` | API discovery & metadata (no client header required) |
| `GET` | `/api/v1/meta` | Platform stats, active currencies & TCMB rates |
| `GET` | `/api/v1/tlds` | List/search TLDs with lowest prices (`q`, `filter`, `category`, `ids`, `sort`, `limit`, `currency`) |
| `GET` | `/api/v1/tld` | Detailed registrar price comparison for a single TLD (`tld`, `sort`, `limit`, `currency`) |
| `GET` | `/api/v1/registrars` | List tracked registrars (`q`, `limit`) |
| `GET` | `/api/v1/registrar` | Full price list & campaigns for a single registrar (`registrar`, `q`, `limit`, `currency`) |
| `GET` | `/api/v1/campaigns` | Active domain campaigns & coupon codes (`tld`, `registrar`, `limit`, `currency`) |

### Quick Example (`cURL`)

```bash
curl -H "X-Client-Name: demo-app" \
  "https://ucuzdomain.com.tr/api/v1/tld?tld=com.tr&currency=TRY&sort=transfer"
```

More ready-to-run examples in [`examples/`](examples/):
- [`examples/curl.sh`](examples/curl.sh)
- [`examples/javascript.js`](examples/javascript.js)
- [`examples/python.py`](examples/python.py)
- [`examples/php.php`](examples/php.php)

---

## Browser Extension

Check the cheapest domain prices directly from your browser toolbar (**Chrome, Edge, Firefox, Brave & Opera**) without opening the website. Automatically detects the registrar site you are visiting and supports live `TRY / USD / EUR` switching, favorites, dark mode, and free transfer highlighting.

- **Page:** [ucuzdomain.com.tr/developers/extension](https://ucuzdomain.com.tr/developers/extension)

---

## Contributing & License

Found a bug in an example or want to share a client snippet? Pull requests and issues are welcome.

Licensed under the [MIT License](LICENSE). Data is provided by [UcuzDomain](https://ucuzdomain.com.tr) — please include attribution and a link to `source_url` when displaying live prices.

