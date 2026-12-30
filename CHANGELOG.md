# Changelog

Tutte le modifiche rilevanti al progetto **Schema.org - WebSite (`plg_system_schemawebsite`)** sono documentate in questo file.
All notable changes to the **Schema.org - WebSite (`plg_system_schemawebsite`)** project are documented in this file.

## - 2026-12-30

### 🇮🇹 Italiano
- **Limitazione alle sole Home page predefinite (`home === 1`):** La scheda **Schema WebSite** nel backend e l'emissione del blocco JSON-LD sul frontend ora vengono attivate esclusivamente sulle voci di menu impostate come Home page predefinita (compatibile sia con siti monolingua sia con siti multilingua con una Home dedicata per ogni lingua).
- **Web Asset Manager nativo:** Sostituito `addScriptDeclaration()` con `$doc->getWebAssetManager()->addInlineScript()` per piena compatibilità con Joomla! 6 e versioni future.
- **Sicurezza e normalizzazione JSON-LD:** Aggiunti i flag di escaping `JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT` in `json_encode()` e normalizzato l'URL canonico tra `'url'` e `'@id'`.

### 🇬🇧 English
- **Restricted to default Home pages only (`home === 1`):** Both the **Schema WebSite** backend configuration tab and frontend JSON-LD injection now run exclusively on default Home menu items (compatible with both single-language and multilingual Joomla! sites).
- **Native Web Asset Manager:** Replaced `addScriptDeclaration()` with `$doc->getWebAssetManager()->addInlineScript()` for full compatibility with Joomla! 6 and future releases.
- **JSON-LD security & URL normalization:** Added `JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT` escaping flags to `json_encode()` and normalized the canonical URL across `'url'` and `'@id'`.

## - 2026-12-27

### 🇮🇹 Italiano
- Collegato server di aggiornamento nativo Joomla! (`<updateservers>`) con verifica SHA256.
- Dichiarati i file lingua `it-IT` ed `en-GB` nel manifest XML.

### 🇬🇧 English
- Connected Joomla!'s native update server (`<updateservers>`) with SHA256 verification.
- Declared `it-IT` and `en-GB` language files in the XML manifest.

## - 2026-12-27

### 🇮🇹 Italiano
- Prima release pubblica di `plg_system_schemawebsite` per Joomla! 6.

### 🇬🇧 English
- Initial public release of `plg_system_schemawebsite` for Joomla! 6.
