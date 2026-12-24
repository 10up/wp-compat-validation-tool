# WordPress Compatibility Tool

> Perform PHP and WP version compatibility checks in your plugin.

[![Support Level](https://img.shields.io/badge/support-beta-blueviolet.svg)](#support-level) [![MIT License](https://img.shields.io/github/license/10up/wp-compat-validation-tool.svg)](https://github.com/10up/wp-compat-validation-tool/blob/trunk/LICENSE.md)

## Overview

This library provides API methods to perform version validation checks in WordPress plugins.
Most helpful in situation where the plugin should gracefully exit on activation when system requirements aren't met.

## Setup

In your plugin's `composer.json`, add the following:

```json
{
    "require": {
        "10up/wp-compat-validation-tool": "^0.4"
    },
    "scripts": {
        "post-install-cmd": [
            "./10up-lib/wp-compat-validation-tool/replace-namespace.sh <New_Name_Space> <Translation-Domain>"
        ],
        "post-update-cmd": [
            "./10up-lib/wp-compat-validation-tool/replace-namespace.sh <New_Name_Space> <Translation-Domain>"
        ]
    },
    "extra": {
        "installer-paths": {
            "./{$name}/": ["10up/wp-compat-validation-tool"]
        }
    }
}
```

Running `composer install` in your plugin then places the library in `10up-lib/wp-compat-validation-tool/` and runs `replace-namespace.sh`.

Replace `<New_Name_Space>` with a unique namespace specific to your project.
The `WP_Compat_Validation_Tool` namespace will be replaced by `<New_Name_Space>`, so your plugin always runs the version of the library it was released with, whatever other plugins on the site bundle.

Replace `<Translation-Domain>` with a unique translation domain specific to your project.
This is usually the slug for your theme or plugin. The `wp-compat-validation-tool` translation domain will be replaced by `<Translation-Domain>`.

Always replace the namespace of a bundled copy. Copies that keep the `WP_Compat_Validation_Tool` namespace share one class: loading a second copy does not cause an error, but the first copy loaded is the one every plugin uses, whatever its version.

### Sites that install your plugin with Composer

Composer runs `scripts` and applies `installer-paths` only in the project it is run from. When a site requires your plugin as a Composer package, no copy of the library is placed in your plugin's `10up-lib/` directory, and the check in the usage example returns before your plugin loads. See [#14](https://github.com/10up/wp-compat-validation-tool/issues/14).

Do not fall back to `\WP_Compat_Validation_Tool\Validator` from the site's autoloader. A plugin that bundles a renamed copy can ship an autoloader that still maps the `WP_Compat_Validation_Tool` namespace to that copy. Looking the class up then includes the renamed file a second time, which is a fatal error with copies from before the `class_exists()` guard was added.

Require a version range (such as `^0.4`) rather than a branch (such as `dev-trunk`): a site using Composer's default `minimum-stability` cannot install a plugin that requires a branch.

## Usage

```php
if ( ! is_readable( __DIR__ . '/10up-lib/wp-compat-validation-tool/src/Validator.php' ) ) {
    return;
}

require_once '10up-lib/wp-compat-validation-tool/src/Validator.php';

$compat_checker = new \New_Name_Space\Validator();
$compat_checker
    ->set_plugin_name( '<Your plugin name>' )
    ->set_php_min_required_version( '7.4' )
    ->set_wordpress_min_required_version( '6.8' );

if ( ! $compat_checker->is_plugin_compatible() ) {
    return;
}
```

The `Validator` class should be instantiated before loading your plugin's `vendor/autoload.php` file, and the validation checks should be done before loading or instantiating any other composer dependency.

## Support Level

**Beta:** This project is quite new and we're not sure what our ongoing support level for this will be. Bug reports, feature requests, questions, and pull requests are welcome. If you like this project please let us know, but be cautious using this in a Production environment!

## Changelog

A complete listing of all notable changes to 10up Sitemaps is documented in [CHANGELOG.md](https://github.com/10up/wp-compat-validation-tool/blob/develop/CHANGELOG.md).

## Contributing

Please read [CODE_OF_CONDUCT.md](https://github.com/10up/wp-compat-validation-tool/blob/develop/CODE_OF_CONDUCT.md) for details on our code of conduct, [CONTRIBUTING.md](https://github.com/10up/wp-compat-validation-tool/blob/develop/CONTRIBUTING.md) for details on the process for submitting pull requests to us, and [CREDITS.md](https://github.com/10up/wp-compat-validation-tool/blob/develop/CREDITS.md) for a listing of maintainers of, contributors to, and libraries used by 10up Sitemaps.

## Like what you see?

<a href="http://10up.com/contact/"><img src="https://10up.com/uploads/2016/10/10up-Github-Banner.png" width="850" alt="Work with us at 10up"></a>
