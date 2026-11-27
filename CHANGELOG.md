# Changelog

## 2.0.0 (2026-11-27)

The Poggit plugin version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) 5.x is kept on the
[`legacy/pmmp-5.44`](https://github.com/presentkim-pm/chatthin/tree/legacy/pmmp-5.44) branch.

### ⚠️ Breaking changes
- Targets [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` (BedrockProtocol 64,
  Bedrock `1.26.60`) and **PHP 8.4+**.
- Distributed as a phar from GitHub Releases instead of Poggit.
- `Main::toThin()` is `static` now (calling it on an instance still works).

### 🔄 Changes
- Bundles [presentkim/remove-plugin-data-folder](https://packagist.org/packages/presentkim/remove-plugin-data-folder) `^2.0` through Composer instead of the Poggit virion.
- The packet handling is split into the public static `Main::thinTextPacket()` so it can be unit tested; `Main` is `final`, and `onEnable()` is `protected`.
- Verified against BedrockProtocol 64: `TextPacket` types and `AvailableCommandsPacket::$commandData` / `CommandData::$description` are unchanged for this plugin's use.
- `composer.json` added (Composer is only used for development, testing and bundling libraries); `plugin.yml` has
  `src-namespace-prefix`, and the source files moved from `src/kim/present/chatthin/` to `src/`.

### 🐛 Fixes
- The thin tag was appended to the new `TextPacket` JSON types (`TYPE_JSON`, `TYPE_JSON_WHISPER`, `TYPE_JSON_ANNOUNCEMENT`), which broke the JSON payload. They are left untouched.
- `toThin()` no longer returns only the tag when `preg_replace()` fails.
