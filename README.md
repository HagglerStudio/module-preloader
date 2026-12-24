# Preloader for Magento 2

Shows a loading animation over the storefront until the page has finished loading.

- Three CSS animations: spinner, dots and progress bar
- Overlay and accent colors set per store view
- Show it on every page or on the home page only
- A maximum wait time, so a slow image or third-party script cannot keep the page covered
- Plain JavaScript, with no jQuery, RequireJS or Knockout
- Hidden from visitors who have JavaScript turned off
- Slower animation for visitors who prefer reduced motion

## Requirements

- Magento Open Source or Adobe Commerce with `magento/framework` 103.0.4 or later
- PHP 8.2 to 8.5

## Installation

```bash
composer config repositories.hagglerstudio-preloader vcs https://github.com/HagglerStudio/module-preloader
composer require hagglerstudio/module-preloader:dev-main
bin/magento module:enable HagglerStudio_Preloader
bin/magento setup:upgrade
bin/magento cache:flush
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## Configuration

Go to **Stores > Configuration > HagglerStudio > Preloader**. The preloader is disabled by default.

| Setting | Default | Notes |
|---|---|---|
| Enable Preloader | No | |
| Display On | All Pages | All Pages or Home Page Only |
| Maximum Wait (ms) | 5000 | 500 to 30000 |
| Animation | Spinner | Spinner, Dots or Progress Bar |
| Overlay Color | `#ffffff` | 3 or 6 digit hex value |
| Accent Color | `#1979c3` | 3 or 6 digit hex value |

Invalid colors and animations fall back to the defaults.

## Tests

The unit tests need PHPUnit 10 or later. From the Magento root, with the module in `app/code/HagglerStudio/Preloader`:

```bash
vendor/bin/phpunit -c dev/tests/unit/phpunit.xml.dist app/code/HagglerStudio/Preloader/Test/Unit
```

## License

[OSL-3.0](https://opensource.org/licenses/OSL-3.0)
