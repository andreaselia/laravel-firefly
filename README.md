[![Latest Stable Version](https://img.shields.io/packagist/v/AndreasElia/laravel-firefly.svg)](https://packagist.org/packages/AndreasElia/laravel-firefly)
[![PHP version](https://img.shields.io/packagist/php-v/AndreasElia/laravel-firefly.svg)](https://packagist.org/packages/AndreasElia/laravel-firefly)
[![License](https://img.shields.io/packagist/l/AndreasElia/laravel-firefly.svg)](https://packagist.org/packages/AndreasElia/laravel-firefly)
[![Tests](https://github.com/andreaselia/laravel-firefly/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/andreaselia/laravel-firefly/actions/workflows/tests.yml)

![Laravel Firefly Logo](/logo.png?raw=true "Laravel Firefly Logo")

# Laravel Firefly

Firefly is a simple forum package for Laravel, created for ease of use and expansion.

The package ships with a frontend included, but by publishing the packages assets you have the flexibility to customize the available templates and make them match your current applications templates, should you so desire.

## Installation

The package supports Laravel 12 and 13 on PHP 8.3 or newer.

Install the package:

```bash
composer require andreaselia/laravel-firefly
```

Publish package files (config, migrations, assets and views):

```bash
php artisan vendor:publish --provider="Firefly\FireflyServiceProvider"
```

When you update the package, publish the assets again so the compiled CSS and JavaScript match the views:

```bash
php artisan vendor:publish --tag=firefly-assets --force
```

Applications created on Laravel 8.6 or later do this on their own: their `composer.json` runs `vendor:publish --tag=laravel-assets --force` after every `composer update`, and the package tags its assets with `laravel-assets`.

Run the migrations:

```bash
php artisan migrate
```

Add the FireflyUser trait to your User model:

```php
<?php

namespace App\Models;

use Firefly\Traits\FireflyUser;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, FireflyUser;
}
```

## Optional Features

### Watchers

You can enable users to "watch" discussions by adding / updating the flag in the config:

```php
'features' => [
    'watchers' => true,
    // ...
],
```

This will allow watchers to be notified when new posts are made in the discussion

### WYSIWYG Editor

The WYSIWYG Editor uses the Quill library, and the docs can be found [here](https://quilljs.com/docs).

You can enable a WYSIWYG editor by adding/updating the flag in the config like so:

```php
'features' => [
    // ...
    'wysiwyg' => [
        'enabled' => true,
        'theme' => 'snow', // More about themes at https://quilljs.com/docs/themes/
        'toolbar_options' => [ // Docs at https://quilljs.com/docs/modules/toolbar/
            ['bold', 'italic', 'underline', 'strike'],
            [['list' => 'ordered'], ['list'=> 'bullet']],
            ['clean'],
        ],
    ],
    // ...
],
```

The snow theme and basic editing controls are provided out of the box in the config, but these can be modified to fit your needs.

Rich text posts are sanitized with [HTML Purifier](http://htmlpurifier.org), which only keeps the markup produced by the default toolbar (bold, italic, underline, strike, lists and links). Any other formatting is removed when a post is saved or displayed. If you add toolbar options, extend the `allowed_html` option of the `wysiwyg` feature to match (e.g. `'p,br,strong,em,h1,h2,ol,ul,li[class],a[href|target]'`).

### Correct Posts

You can enable the ability to mark a post as "correct" indicating that it answers the question or is a promoted post. Correct posts are promoted to the top, directly under the initial post.

**Note:** If you are enabling this on an existing install, you should make sure to run database migrations and then run the `posts:set-initial-flag` command, to bring your database up to date. This also introduces two new policies, `mark` and `unmark`.

```php
'features' => [
    'correct_posts' => true,
    // ...
],
```

### Reactions

Enabling reactions allows users to react to posts with emojis. This work similarly to Discord, Slack and other popluar messaging systems. Clicking a reaction will add it to the post. Clicking the same one again will remove it.

If you are running an older version or older charset in mySQL or using another database that does not handle native emojis correctly, enabling the `convert` flag will convert the emojis to and from html entities so they are stored correctly on the back-end. If you are using`utf8mb4` charsets or newer, this is not needed.

**Note:** If you are enabling this on an existing install, you should make sure to run database migrations. This also introduces a new policy `react`.

```php
'features' => [
    'reactions' => [
        'enabled' => true,
        'convert' => true
     ]
    // ...
],
```

## Policies

By default, Firefly policies are very permissive. In order to customize the permissions for your own application, please use your `AuthServiceProvider` file to overwrite the policies by following the steps below.

1. Create your policy files via `php artisan make:policy MyGroupPolicy`
2. In the generated class, extend the base Firefly policy:

```php
<?php

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Firefly\Policies\GroupPolicy;

class MyGroupPolicy extends GroupPolicy
{
    // ...
```

3. Implement whatever policy you wish (use the policies in `vendor/andreaselia/laravel-firefly/src/Policies` for reference)
4. Update the policies array in the `app/Providers/AuthServiceProvider.php` file like so:

```php
<?php

use Firefly\Models\Group;

// ...

protected $policies = [
    Group::class => 'App\Policies\MyGroupPolicy',
];
```

Learn more about Laravel policies [here](https://laravel.com/docs/8.x/authorization#registering-policies).

## Upgrading

### 5.0

Firefly's Blade components are now namespaced, so the package no longer claims `<x-button>`, `<x-card>`, `<x-icon>` and friends inside your application. Nothing changes unless you published the views. If you did, rename the tags in your copies:

```bash
perl -pi -e 's/<(\/?)x-(button|card|discussion-item|discussion-options|group-item|group-options|header|icon|input|label|no-results|post-item|quill-js|rich-textarea|search|tag|textarea|validation-errors)(?![a-z0-9-])/<$1x-firefly::$2/g' $(find resources/views/vendor/firefly -name '*.blade.php')
```

## Contributing

You're more than welcome to submit a pull request, or if you're not feeling up to it - create an issue so someone else can pick it up.
