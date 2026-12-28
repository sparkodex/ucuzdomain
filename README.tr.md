# UcuzDomain — Canlı Domain Fiyat Karşılaştırma API, Remote MCP & Araçlar

[![Web Sitesi](https://img.shields.io/badge/Web%20Sitesi-ucuzdomain.com.tr-f97316?style=flat-square)](https://ucuzdomain.com.tr)
[![REST API](https://img.shields.io/badge/REST%20API-v1-2563eb?style=flat-square)](https://ucuzdomain.com.tr/developers/api)
[![MCP](https://img.shields.io/badge/Remote%20MCP-2025--11--25-7c3aed?style=flat-square)](https://ucuzdomain.com.tr/developers/mcp)
[![Lisans: MIT](https://img.shields.io/badge/Lisans-MIT-16a34a?style=flat-square)](LICENSE)

> **🇬🇧 English documentation:** [README.md](README.md)

**[UcuzDomain](https://ucuzdomain.com.tr)**, Türkiye'deki (TRABİS) ve dünyadaki (ICANN) akredite kayıt firmalarının **1.780+ domain uzantısı (TLD)** için güncel **kayıt**, **yenileme**, **transfer** (**ücretsiz transfer** dahil) ve **3 yıllık toplam** fiyatlarını canlı TCMB kurlarıyla (`TRY`, `USD`, `EUR`) karşılaştıran bağımsız bir platformdur.

Bu public repo; geliştiriciler ve yapay zeka ajanları için **entegrasyon rehberlerini**, **Remote MCP yapılandırmasını** ve **bağımlılıksız REST API örneklerini** içerir.

---

## Canlı Platform & Ücretsiz Araçlar

| Araç / Sayfa | Açıklama |
| :--- | :--- |
| [Tüm Uzantılar](https://ucuzdomain.com.tr/tlds) | 1.780+ uzantıda en ucuz kayıt, yenileme ve transfer fiyatları |
| [Popüler Uzantılar](https://ucuzdomain.com.tr/popular-tlds) | `.com`, `.net`, `.org`, `.xyz`, `.io`, `.ai` fiyat karşılaştırmaları |
| [Yerel `.TR` Uzantılar](https://ucuzdomain.com.tr/local-tlds) | Resmi TRABİS `.com.tr`, `.tr`, `.net.tr`, `.org.tr` fiyatları |
| [Kayıt Firmaları](https://ucuzdomain.com.tr/registrars) | Akredite firmalar ve güncel tam fiyat listeleri |
| [Firma Karşılaştırma](https://ucuzdomain.com.tr/compare) | İki kayıt firmasını yan yana kıyaslama aracı |
| [Toplu Domain Maliyet Hesaplayıcı](https://ucuzdomain.com.tr/calculator) | Paylaşılabilir URL destekli (`?items=com:5,com.tr:3`) portföy hesaplayıcı |
| [WHOIS & Müsaitlik Sorgulama](https://ucuzdomain.com.tr/whois) | Ücretsiz RDAP/WHOIS ve toplu sorgulama (en fazla 5 domain) |
| [Piyasa İstatistikleri](https://ucuzdomain.com.tr/stats) | Uzantı ve firma bazlı güncel fiyat analizleri |
| [Ücretsiz Domainler](https://ucuzdomain.com.tr/free-domains) | Bağımsız ücretsiz domain servisleri rehberi |
| [`/llms.txt`](https://ucuzdomain.com.tr/llms.txt) | Yapay zeka ajanları için makine tarafından okunabilir indeks |

---

## Remote MCP Sunucusu (Yapay Zeka Bağlantısı)

**Claude Desktop**, **ChatGPT**, **Cursor**, **Windsurf**, **VS Code** veya **Antigravity** asistanınızı **API anahtarı gerekmeden** doğrudan UcuzDomain canlı fiyat veritabanına bağlayın.

- **Endpoint:** `https://ucuzdomain.com.tr/api/mcp`
- **Protokol:** Streamable HTTP (`JSON-RPC 2.0`, MCP `2025-11-25`)
- **Kimlik Doğrulama:** Gerekmez (şifresiz, salt-okunur)
- **Limit:** `120` istek / dakika (IP bazlı)
- **Dokümantasyon:** [ucuzdomain.com.tr/developers/mcp](https://ucuzdomain.com.tr/developers/mcp)

```json
{
  "mcpServers": {
    "ucuzdomain": {
      "url": "https://ucuzdomain.com.tr/api/mcp"
    }
  }
}
```

### Mevcut MCP Araçları

- `search_tlds` — Anahtar kelime, kategori, filtre (`all`/`popular`/`local`) veya toplu `ids` ile uzantı arama.
- `get_tld_prices` — Tek bir uzantının tüm firmalardaki kayıt, yenileme, transfer, 3 yıllık toplam fiyatları, uyarılar ve kampanyalar.
- `list_registrars` — Aktif kayıt firmaları ve uzantı sayıları.
- `get_registrar_prices` — Belirli bir firmanın fiyat listesi, uyarıları ve aktif kampanyaları.
- `get_active_campaigns` — Güncel indirim kampanyaları ve kupon kodları.

Ayrıntılı kurulum ve örnek istemler için: [mcp/README.md](mcp/README.md) ve [mcp/mcp_config.json](mcp/mcp_config.json).

---

## Public REST API (`v1`)

- **Base URL:** `https://ucuzdomain.com.tr/api/v1`
- **Zorunlu Kimlik:** `/api/v1/*` uç noktalarında `X-Client-Name` başlığı **veya** `?client=` parametresi (örn. `uygulama-adim`).
- **Para Birimleri:** `USD` (varsayılan), `TRY`, `EUR` (canlı TCMB kuru).
- **Ücretsiz Transfer:** JSON çıktısında sayısal `0` olarak döner (transfer fiyatı olmayanlar `null`/atlanır).
- **Dokümantasyon:** [ucuzdomain.com.tr/developers/api](https://ucuzdomain.com.tr/developers/api)

```bash
curl -H "X-Client-Name: demo-app" \
  "https://ucuzdomain.com.tr/api/v1/tld?tld=com.tr&currency=TRY&sort=transfer"
```

Hazır kod örnekleri [`examples/`](examples/) klasöründedir: [`curl.sh`](examples/curl.sh) · [`javascript.js`](examples/javascript.js) · [`python.py`](examples/python.py) · [`php.php`](examples/php.php).

---

## Tarayıcı Eklentisi

**Chrome, Edge, Firefox, Brave ve Opera** için geliştirilen hafif eklentiyle bulunduğunuz kayıt firmasının veya aradığınız uzantının en ucuz fiyatlarını tarayıcı çubuğundan anında görün.

- **Bilgi & Kurulum:** [ucuzdomain.com.tr/developers/extension](https://ucuzdomain.com.tr/developers/extension)

---

## Lisans

Bu depo [MIT Lisansı](LICENSE) ile lisanslanmıştır. Canlı fiyatları kendi projelerinizde gösterirken [UcuzDomain](https://ucuzdomain.com.tr) kaynağını ve yanıttaki `source_url` bağlantısını belirtmeniz beklenir.

