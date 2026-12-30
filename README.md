# Schema.org - WebSite (`plg_system_schemawebsite`) per Joomla! 6

[![CI Watch](https://img.shields.io/github/actions/workflow/status/RoscioZ/plg_system_schemawebsite/compatibility-watch.yml?branch=main&label=CI%20Watch&logo=github)](https://github.com/RoscioZ/plg_system_schemawebsite/actions)
[![Release](https://img.shields.io/github/v/release/RoscioZ/plg_system_schemawebsite?label=releases&color=blue)](https://github.com/RoscioZ/plg_system_schemawebsite/releases)
![Joomla! 6](https://img.shields.io/badge/Joomla!-6.x-5091CD?logo=joomla&logoColor=white)
![PHP 8.1 - 8.5](https://img.shields.io/badge/PHP-8.1%20--%208.5-777BB4?logo=php&logoColor=white)
![License GPL-2.0](https://img.shields.io/badge/License-GPL--2.0-green)

## 🇮🇹 Italiano

Plugin di sistema nativo per **Joomla! 6** che aggiunge i dati strutturati globali **Schema.org `WebSite`** in formato JSON-LD esclusivamente sulle voci di menu impostate come Home page predefinita.

### Caratteristiche principali
- **Solo sulle Home page predefinite (`home === 1`):** La scheda di configurazione **Schema WebSite** nel backend e lo script JSON-LD sul frontend vengono attivati unicamente sulle Home page (perfetto sia per siti monolingua sia per siti multilingua con una Home dedicata per ogni lingua).
- **Iniezione moderna tramite Web Asset Manager:** Utilizza `$doc->getWebAssetManager()->addInlineScript()` con flag di escaping JSON sicuri (`JSON_HEX_TAG`, `JSON_HEX_AMP`, `JSON_HEX_APOS`, `JSON_HEX_QUOT`) e URL canonico normalizzato.
- **Aggiornamenti nativi Joomla! 6:** Integrato con il server di aggiornamento su GitHub e verifica crittografica **SHA256**.

### Requisiti
- **Joomla! CMS:** `6.0` o superiore
- **PHP:** `8.1` – `8.5` (testato su PHP 8.4 e PHP 8.5)

---

## 🇬🇧 English

Native **Joomla! 6** system plugin that outputs global **Schema.org `WebSite`** JSON-LD structured data exclusively on default Home page menu items.

### Key Features
- **Default Home pages only (`home === 1`):** Both the **Schema WebSite** configuration tab in the backend and the frontend JSON-LD output are enabled strictly on default Home menu items (supporting both single-language and multilingual Joomla! sites).
- **Modern Web Asset Manager injection:** Uses `$doc->getWebAssetManager()->addInlineScript()` with safe JSON escaping flags (`JSON_HEX_TAG`, `JSON_HEX_AMP`, `JSON_HEX_APOS`, `JSON_HEX_QUOT`) and normalized canonical URLs.
- **Native Joomla! 6 updates:** Powered by GitHub update servers with **SHA256** checksum verification.

### Requirements
- **Joomla! CMS:** `6.0` or higher
- **PHP:** `8.1` – `8.5` (tested on PHP 8.4 and PHP 8.5)

### License
Released under **GNU General Public License v2.0 or later** (`GPL-2.0`).
