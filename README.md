# BoldGrid Inspirations #

[![License](https://img.shields.io/badge/license-GPL--2.0%2B-orange.svg)](https://raw.githubusercontent.com/BoldGrid/boldgrid-inspirations/master/LICENSE)
[![CI](https://github.com/BoldGrid/boldgrid-inspirations/actions/workflows/ci.yml/badge.svg?branch=master)](https://github.com/BoldGrid/boldgrid-inspirations/actions/workflows/ci.yml)
[![PHP Version](https://img.shields.io/badge/PHP-5.4%2B-blue.svg)](https://php.net) 

> **End of life:** Thank you for using BoldGrid Inspirations. We are glad we could help you get WordPress sites online over the last few years. We are discontinuing this product. It will no longer receive updates, security patches, or new development. New site designs and catalog content from our servers are no longer available. Sites you already built may continue to function, but compatibility with newer versions of WordPress may degrade over time. Support for active customers remains available through Friday, February 12, 2027. After that date, this product and related services will be shut down, and product support will end. Please plan to manage those sites without Inspirations going forward.

BoldGrid Inspirations is an inspiration-driven plugin to assist with creating a fresh new website, or to customize an existing website.

## Description ##

BoldGrid Inspirations is an inspiration-driven plugin to assist with creating a fresh new website, or to customize an existing website.

The first phase is Inspiration; the guided tool creates your base website.  If you already have a website, then you can skip this step.

The second phase is Customization; tools to transform your website into your vision.

## Installation ##

### Minimum Requirements ###

* PHP 5.4 or higher.  PHP 7.3 or higher is recommended.
* PHP cURL.
* PHP setting "opcache.save_comments = 1"
* PHP setting "opcache.load_comments = 1"

### Manually ###
1. Upload the entire boldgrid-inspirations folder to the /wp-content/plugins/ directory.
1. Run the development build commands to install the dependencies.
1. Activate the plugin through the Plugins menu in WordPress.

## Development ##

Before you can use the development version of this plugin you must install the dependencies.

```
yarn
composer install -o
```

### Tests ###

Install the WordPress test suite once, then run PHPUnit:

```
bash bin/install-wp-tests.sh wordpress_test root '' localhost latest
vendor/bin/phpunit
```

### Releases ###

`bin/build-release.sh` builds `build/boldgrid-inspirations.zip` from the current commit. Build with Composer 2.2 LTS; later versions generate an autoloader that does not support PHP 5.4.

Pushing a version tag, such as `2.9.5`, runs CI and publishes a GitHub Release with that ZIP. The tag must match the version in `boldgrid-inspirations.php`, `package.json` and `readme.txt`, and the changelog in `readme.txt` must have an entry for it.
