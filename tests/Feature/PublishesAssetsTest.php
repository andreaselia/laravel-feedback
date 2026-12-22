<?php

namespace AndreasElia\Feedback\Tests\Feature;

use AndreasElia\Feedback\FeedbackServiceProvider;
use AndreasElia\Feedback\Tests\TestCase;
use Illuminate\Support\ServiceProvider;
use PHPUnit\Framework\Attributes\Test;

class PublishesAssetsTest extends TestCase
{
    #[Test]
    public function assets_are_republished_automatically_on_composer_update(): void
    {
        $assets = ServiceProvider::pathsToPublish(FeedbackServiceProvider::class, 'feedback-assets');

        $this->assertSame([public_path('vendor/feedback')], array_values($assets));
        $this->assertSame($assets, ServiceProvider::pathsToPublish(FeedbackServiceProvider::class, 'laravel-assets'));
    }

    #[Test]
    public function views_are_published_separately_and_never_automatically(): void
    {
        $views = ServiceProvider::pathsToPublish(FeedbackServiceProvider::class, 'feedback-views');

        $this->assertSame([resource_path('views/vendor/feedback')], array_values($views));
        $this->assertNotContains(resource_path('views/vendor/feedback'), ServiceProvider::pathsToPublish(FeedbackServiceProvider::class, 'laravel-assets'));
    }
}
