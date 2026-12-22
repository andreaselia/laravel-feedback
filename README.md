# Laravel Feedback

[![Latest Stable Version](https://poser.pugx.org/andreaselia/feedback/v)](//packagist.org/packages/andreaselia/feedback)

Easily collect page view feedback with a beautifully simple to use dashboard.

The package supports Laravel 12 and 13 on PHP 8.3 or newer.

![Laravel Feedback Dashboard](/screenshot.png?raw=true "Laravel Feedback Dashboard")

## Installation

Install the package:

```bash
composer require andreaselia/feedback
```

Publish the config file, assets and views:

```bash
php artisan vendor:publish --provider="AndreasElia\Feedback\FeedbackServiceProvider"
```

Don't forget to run the migrations:

```bash
php artisan migrate
```

To publish only the compiled assets, or only the views:

```bash
php artisan vendor:publish --tag=feedback-assets
php artisan vendor:publish --tag=feedback-views
```

When you update the package, publish the assets again so the compiled CSS and JavaScript match the views:

```bash
php artisan vendor:publish --tag=feedback-assets --force
```

Applications created on Laravel 8.6 or later do this on their own: their `composer.json` runs `vendor:publish --tag=laravel-assets --force` after every `composer update`, and the package tags its assets with `laravel-assets`. Published views are never overwritten automatically.

Add the following blade directives to the `<head>` section of the template you'd like the feedback widget to show up on:

```php
@feedbackStyles
@feedbackScripts
```

## Contributing

You're more than welcome to submit a pull request, or if you're not feeling up to it - create an issue so someone else can pick it up.
