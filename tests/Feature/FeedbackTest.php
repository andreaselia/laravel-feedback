<?php

namespace AndreasElia\Feedback\Tests\Feature;

use AndreasElia\Feedback\Models\Feedback;
use AndreasElia\Feedback\Tests\TestCase;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class FeedbackTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function feedback_can_be_submitted()
    {
        $testData = [
            'type' => 'feedback',
            'text' => 'This is a feedback test',
        ];

        $this->post('/feedback', $testData)
            ->assertSuccessful();

        $this->assertCount(1, Feedback::all());
        $this->assertDatabaseHas('feedback', [
            'text' => $testData['text'],
        ]);
    }

    #[Test]
    public function feedback_must_have_a_known_type_and_some_text()
    {
        $this->postJson('/feedback', ['type' => 'complaint', 'text' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['type', 'text']);

        $this->assertCount(0, Feedback::all());
    }

    #[Test]
    public function the_dashboard_shows_todays_feedback_by_default()
    {
        $today = $this->feedbackFrom(now());
        $this->feedbackFrom(now()->subDays(2));

        $this->get('/feedback')
            ->assertOk()
            ->assertViewIs('feedback::dashboard')
            ->assertViewHas('period', 'today')
            ->assertViewHas('items', fn (Collection $items) => $items->pluck('id')->all() === [$today->id]);
    }

    public static function periods(): array
    {
        return [
            '1_week' => ['1_week', 'week', 1],
            '30_days' => ['30_days', 'days', 30],
            '6_months' => ['6_months', 'months', 6],
            '12_months' => ['12_months', 'months', 12],
        ];
    }

    #[Test]
    #[DataProvider('periods')]
    public function the_dashboard_filters_feedback_by_period(string $period, string $unit, int $amount)
    {
        $start = now()->sub($unit, $amount);
        $inside = $this->feedbackFrom($start->copy()->addDay());
        $outside = $this->feedbackFrom($start->copy()->subDay());

        $this->get("/feedback?period={$period}")
            ->assertOk()
            ->assertViewHas('period', $period)
            ->assertViewHas('items', function (Collection $items) use ($inside, $outside) {
                return $items->contains($inside) && ! $items->contains($outside);
            });
    }

    protected function feedbackFrom(CarbonInterface $createdAt): Feedback
    {
        $feedback = Feedback::create(['type' => 'idea', 'text' => 'Feedback from '.$createdAt->toDateString()]);
        $feedback->created_at = $createdAt;
        $feedback->save();

        return $feedback;
    }
}
