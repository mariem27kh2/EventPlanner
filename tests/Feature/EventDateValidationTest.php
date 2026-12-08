<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventDateValidationTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->category = Category::create(['name' => 'Concert']);
    }

    public function test_it_rejects_a_past_date_when_creating_an_event(): void
    {
        $data = $this->eventData(now()->subDay()->format('Y-m-d\TH:i'));

        $this->post(route('events.store'), $data)
            ->assertSessionHasErrors('date');

        $this->assertDatabaseMissing('gg_events', ['title' => $data['title']]);
    }

    public function test_it_rejects_a_past_time_today_when_creating_an_event(): void
    {
        $data = $this->eventData(now()->startOfDay()->format('Y-m-d\TH:i'));

        $this->post(route('events.store'), $data)
            ->assertSessionHasErrors('date');

        $this->assertDatabaseMissing('gg_events', ['title' => $data['title']]);
    }

    public function test_it_accepts_a_future_date_when_creating_an_event(): void
    {
        $data = $this->eventData(now()->addDay()->format('Y-m-d\TH:i'));

        $this->post(route('events.store'), $data)
            ->assertRedirect(route('events.index'));

        $this->assertDatabaseHas('gg_events', ['title' => $data['title']]);
    }

    public function test_it_rejects_a_past_date_when_updating_an_event(): void
    {
        $event = $this->createEvent();
        $originalDate = $event->date->format('Y-m-d H:i:s');
        $data = $this->eventData(now()->subDay()->format('Y-m-d\TH:i'));

        $this->put(route('events.update', $event), $data)
            ->assertSessionHasErrors('date');

        $this->assertSame($originalDate, $event->refresh()->date->format('Y-m-d H:i:s'));
    }

    public function test_it_accepts_a_future_date_when_updating_an_event(): void
    {
        $event = $this->createEvent();
        $futureDate = now()->addDay();
        $data = $this->eventData($futureDate->format('Y-m-d\TH:i'));

        $this->put(route('events.update', $event), $data)
            ->assertRedirect(route('events.index'));

        $this->assertSame(
            $futureDate->format('Y-m-d H:i'),
            $event->refresh()->date->format('Y-m-d H:i')
        );
    }

    private function eventData(string $date): array
    {
        return [
            'title' => 'Community Concert',
            'category_id' => $this->category->id,
            'date' => $date,
            'price' => 25,
            'max_participants' => 100,
            'location' => 'Town Hall',
            'pricing' => 'PAID',
            'description' => 'A community event.',
        ];
    }

    private function createEvent(): Event
    {
        return Event::create([
            'title' => 'Existing Concert',
            'description' => 'An existing event.',
            'date' => now()->addDay(),
            'location' => 'Town Hall',
            'max_participants' => 100,
            'category_id' => $this->category->id,
        ]);
    }
}
