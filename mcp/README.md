# UcuzDomain Remote MCP Server

Connect your AI assistant directly to live domain prices, registrar comparisons, warnings, and active campaigns from **[UcuzDomain](https://ucuzdomain.com.tr)**.

- **Endpoint URL:** `https://ucuzdomain.com.tr/api/mcp`
- **Transport:** Streamable HTTP (`JSON-RPC 2.0`, MCP `2025-11-25`)
- **Authentication:** None required (read-only)
- **Rate Limit:** `120` requests / minute (IP-based)
- **Official Docs:** [ucuzdomain.com.tr/developers/mcp](https://ucuzdomain.com.tr/developers/mcp)

## Client Setup

### Cursor / Windsurf / Antigravity / Claude Desktop

Add [`mcp_config.json`](mcp_config.json) to your client's MCP configuration:

```json
{
  "mcpServers": {
    "ucuzdomain": {
      "url": "https://ucuzdomain.com.tr/api/mcp"
    }
  }
}
```

### Claude / ChatGPT (Custom Connector)

Open **Settings → Connectors / Integrations**, add a new custom MCP connector, and paste:

```text
https://ucuzdomain.com.tr/api/mcp
```

## Available Tools

1. **`search_tlds`** — Search or list domain extensions with lowest prices (`q`, `filter`, `category`, `ids`, `sort`, `limit`, `currency`).
2. **`get_tld_prices`** — Full registrar comparison for a single TLD including 3-year totals, free transfers (`0`), warnings & campaigns (`tld`, `sort`, `limit`, `currency`).
3. **`list_registrars`** — List active Turkish & global registrars with IDs, accreditation, and TLD counts (`q`, `limit`).
4. **`get_registrar_prices`** — Get a single registrar's TLD price list, warnings & campaigns (`registrar`, `q`, `limit`, `currency`).
5. **`get_active_campaigns`** — List active discount campaigns and coupon codes (`tld`, `registrar`, `limit`, `currency`).

## Example Prompts

- *"Compare `.com.tr` transfer prices in TRY and show which registrars offer free transfer."*
- *"What is the cheapest 3-year total for a `.com` domain right now?"*
- *"List active domain promo codes for `.net` and `.io`."*
- *"Compare `.ai` and `.dev` registration and renewal prices across registrars."*

