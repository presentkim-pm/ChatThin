<!-- PROJECT BADGES -->
<div align="center">

![Version][version-badge]
[![Stars][stars-badge]][stars-url]
[![License][license-badge]][license-url]

</div>


<!-- PROJECT LOGO -->
<br />
<div align="center">
  <img src="https://raw.githubusercontent.com/presentkim-pm/chatthin/main/assets/icon.png" alt="Logo" width="80" height="80">
  <h3>ChatThin</h3>
  <p align="center">
    A plugin that makes all messages have the same font! (axolotl-pm/PocketMine-MP 5.x)

[Contact to me][author-discord] · [Report a bug][issues-url] · [Request a feature][issues-url]

  </p>
</div>


<!-- ABOUT THE PROJECT -->

### Overview

![Project Preview][project-preview]

- Makes all messages have the same font (always appear to contain Unicode).
- Applies to command descriptions and all messages, whether from players, plugins or the server.
- Popups and tips, and JSON messages (`TYPE_JSON*`), are left untouched.
- No commands, permissions or configuration.

---

### Installation & Requirements

- **Server**
  - [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` or higher (`plugin.yml` `api: [5.51.0]`),
    which uses BedrockProtocol 64 (Bedrock `1.26.60`).
  - PHP `8.4` or higher.
- **Installation**
  - Download `ChatThin.phar` from [GitHub Releases][releases-url] and place it into your server's `plugins` directory.
  - Restart the server; the plugin will load automatically according to `plugin.yml`.
- **Old versions**
  - The version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) `5.x` (up to `5.44`,
    Poggit releases) is kept on the [`legacy/pmmp-5.44`](https://github.com/presentkim-pm/chatthin/tree/legacy/pmmp-5.44) branch.
- **Development**
  - `composer install` then `composer test` runs the PHPUnit tests.

---

### License

Distributed under the **LGPL 3.0**. See [LICENSE][license-url] for more information

-----

[author-discord]: https://discordapp.com/users/345772340279508993

[version-badge]: https://img.shields.io/github/v/release/presentkim-pm/chatthin?display_name=tag&style=for-the-badge&label=VERSION

[release-badge]: https://img.shields.io/github/downloads/presentkim-pm/chatthin/total?style=for-the-badge&label=GITHUB%20

[stars-badge]: https://img.shields.io/github/stars/presentkim-pm/chatthin.svg?style=for-the-badge

[license-badge]: https://img.shields.io/github/license/presentkim-pm/chatthin.svg?style=for-the-badge

[stars-url]: https://github.com/presentkim-pm/chatthin/stargazers

[releases-url]: https://github.com/presentkim-pm/chatthin/releases

[issues-url]: https://github.com/presentkim-pm/chatthin/issues

[license-url]: https://github.com/presentkim-pm/chatthin/blob/main/LICENSE

[project-icon]: https://raw.githubusercontent.com/presentkim-pm/chatthin/main/assets/icon.png

[project-preview]: https://raw.githubusercontent.com/presentkim-pm/chatthin/main/assets/preview.gif
