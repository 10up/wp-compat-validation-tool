# WordPress Compatibility Tool

> Perform PHP and WP version compatibility checks in your plugin.

[![Support Level](https://img.shields.io/badge/support-beta-blueviolet.svg)](#support-level) [![MIT License](https://img.shields.io/github/license/10up/wp-compat-validation-tool.svg)](https://github.com/10up/wp-compat-validation-tool/blob/trunk/LICENSE.md)

## Overview

This library provides API methods to perform version validation checks in WordPress plugins.
Most helpful in situation where the plugin should gracefully exit on activation when system requirements aren't met.

## Setup

How you set the library up depends on how your plugin reaches a site:

- **Bundled in your plugin's release**, for plugins installed from a zip file or from WordPress.org. A copy of the library ships inside your plugin, under a namespace of its own.
- **Installed by the site's Composer**, for sites that require your plugin as a Composer package. The site has one copy of the library, shared by every plugin that requires it.

A plugin distributed both ways needs both. The [usage example](#usage) handles both.

### Bundled in your plugin's release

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

### Installed by the site's Composer

When a site requires your plugin with Composer, Composer does not run your plugin's `scripts` or apply its `installer-paths`. Both only take effect in the project Composer is run from, so no copy of the library is placed in your plugin's `10up-lib/` directory and its namespace is not replaced.

Instead, Composer installs the library once for the whole site, and the site's autoloader provides it as `\WP_Compat_Validation_Tool\Validator`. This relies on the site loading Composer's autoloader before its plugins, as Composer-managed WordPress sites normally do.

Composer installs a single version of the library that meets the requirement of every plugin on the site. Require a version range (such as `^0.4`) rather than a branch (such as `dev-trunk`): a site using Composer's default `minimum-stability` cannot install a plugin that requires a branch.

This needs no setup beyond the `require` entry, but your plugin has to use the shared class when the bundled copy is not there, as shown below.

## Usage

```php
if ( is_readable( __DIR__ . '/10up-lib/wp-compat-validation-tool/src/Validator.php' ) ) {
    // Bundled copy, with the replaced namespace.
    require_once __DIR__ . '/10up-lib/wp-compat-validation-tool/src/Validator.php';

    $compat_checker = new \New_Name_Space\Validator();
} elseif ( class_exists( 'WP_Compat_Validation_Tool\Validator' ) ) {
    // Shared copy, provided by the site's Composer autoloader.
    $compat_checker = new \WP_Compat_Validation_Tool\Validator();
} else {
    return;
}

$compat_checker
    ->set_plugin_name( '<Your plugin name>' )
    ->set_php_min_required_version( '7.4' )
    ->set_wordpress_min_required_version( '6.8' );

if ( ! $compat_checker->is_plugin_compatible() ) {
    return;
}
```

A plugin that is only ever distributed one way can keep just the branch it needs.

The `Validator` class should be instantiated before loading your plugin's `vendor/autoload.php` file, and the validation checks should be done before loading or instantiating any other composer dependency.

Messages from the shared copy use the `wp-compat-validation-tool` translation domain, so your plugin's translations do not cover them.

## Support Level

**Beta:** This project is quite new and we're not sure what our ongoing support level for this will be. Bug reports, feature requests, questions, and pull requests are welcome. If you like this project please let us know, but be cautious using this in a Production environment!

## Changelog

A complete listing of all notable changes to 10up Sitemaps is documented in [CHANGELOG.md](https://github.com/10up/wp-compat-validation-tool/blob/develop/CHANGELOG.md).

## Contributing

Please read [CODE_OF_CONDUCT.md](https://github.com/10up/wp-compat-validation-tool/blob/develop/CODE_OF_CONDUCT.md) for details on our code of conduct, [CONTRIBUTING.md](https://github.com/10up/wp-compat-validation-tool/blob/develop/CONTRIBUTING.md) for details on the process for submitting pull requests to us, and [CREDITS.md](https://github.com/10up/wp-compat-validation-tool/blob/develop/CREDITS.md) for a listing of maintainers of, contributors to, and libraries used by 10up Sitemaps.

## Like what you see?

<a href="http://10up.com/contact/"><img src="https://10up.com/uploads/2016/10/10up-Github-Banner.png" width="850" alt="Work with us at 10up"></a>
