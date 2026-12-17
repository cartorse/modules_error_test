# Modules Error Test

A test PrestaShop module that deliberately throws an exception when you click
**Configure**, so you can reproduce and verify PrestaShop's back-office error
screen.

| | |
|---|---|
| **Author** | cartorse |
| **Version** | 1.0.0 |
| **PrestaShop compatibility** | 8.0.0 – 9.99.99 |
| **Tab** | Administration |

> ⚠️ **Test module only.** Its sole purpose is to trigger the error screen on
> demand. Do not install it on a production shop unless you specifically want
> to test error handling there.

## What it does

- Installs and uninstalls cleanly, like any normal module.
- Its configuration page (`getContent()`) does nothing but throw a
  `RuntimeException` with a static message.
- Result: clicking **Configure** in the back office immediately displays
  PrestaShop's error screen, with the exception recorded in PrestaShop's
  error handling/logging flow.

Useful for checking that your error screen, exception logging, monitoring or
alerting react as expected — without having to break a real module.

## How it works

There is deliberately nothing else to it:

- `install()` simply calls `parent::install()`.
- `uninstall()` simply calls `parent::uninstall()`.
- `getContent()` throws
  `new \RuntimeException('Modules Error Test: ...')` before rendering
  anything, so no configuration form is ever shown.

The module stores no configuration, creates no database tables, makes no
network requests and reads no user input.

## Requirements

- PrestaShop 8.0.0 or higher (up to 9.99.99), per
  `$this->ps_versions_compliancy` in `modules_error_test.php`.
- No additional dependencies.

## Installation

1. Download this repository (or clone it) and zip its **contents** — not the
   folder — keeping `modules_error_test.php`, `config.xml`, `config_es.xml`
   and `logo.png` at the root of the zip.
2. In the back office, go to **Module Manager → Upload a module** and upload
   the zip. Alternatively, copy the files to
   `/modules/modules_error_test/` on the server.
3. Click **Install**.

## Usage

1. Go to **Module Manager** and find **Modules Error Test**.
2. Click **Configure**.
3. PrestaShop shows its error screen with the deliberately thrown exception.

To verify your setup, check that the error screen is displayed correctly and
that the exception appears in your shop's logs
(`var/logs/` / back-office *Advanced Parameters → Logs*, depending on your
PrestaShop version and configuration).

## Uninstallation

Click **Uninstall** in the Module Manager. There is no data to clean up: the
module never stored any configuration or created any table.

## File structure

```
modules_error_test/
├── config.xml               # Module metadata (default language)
├── config_es.xml            # Module metadata (Spanish)
├── logo.png                 # Module logo shown in the Module Manager
└── modules_error_test.php   # Module class (install / uninstall / getContent)
```

## Security notes

- The exception message is a fixed string. No user input, database data or
  configuration values are included in it.
- The module exposes no front-office pages, hooks, web services or AJAX
  endpoints, and performs no file or network operations.
- Because it intentionally breaks its own configuration page, treat it as a
  diagnostic tool: install it, run your error-handling check, and uninstall
  it again.

## License

No license file is included in this repository. All rights reserved by the
author unless stated otherwise.
