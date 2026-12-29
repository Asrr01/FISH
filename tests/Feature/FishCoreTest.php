<?php

use App\Events\TicketEscalated;
use App\Events\TicketUpdated;
use App\Models\Device;
use App\Models\SparePart;
use App\Models\Ticket;
use App\Models\User;
use App\Services\GeminiService;
use Illuminate\Broadcasting\PrivateChannel;

test('home page renders F.I.S.H. landing links', function () {
    config(['app.demo_portal' => false]);

    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('F.I.S.H.')
        ->assertSee('/admin')
        ->assertDontSee('Open NFC Demo Portal');
});

test('demo portal is not reachable when disabled (default)', function () {
    $this->get('/demo')->assertNotFound();
});

test('TicketEscalated broadcasts on tickets with expected payload', function () {
    $device = new Device([
        'id' => '11111111-1111-1111-1111-111111111111',
        'asset_tag' => 'PC-01',
        'location' => 'Row A',
    ]);

    $ticket = new Ticket([
        'id' => '22222222-2222-2222-2222-222222222222',
        'tracking_code' => 'TKT-000142',
        'device_id' => $device->id,
        'priority' => 'critical',
        'reported_issue' => 'No display on monitor',
    ]);
    $ticket->id = '22222222-2222-2222-2222-222222222222';
    $ticket->setRelation('device', $device);

    $event = new TicketEscalated($ticket);

    $channels = $event->broadcastOn();
    expect($channels)->toHaveCount(1)
        ->and($channels[0])->toBeInstanceOf(PrivateChannel::class)
        ->and($channels[0]->name)->toBe('private-tickets');

    expect($event->broadcastWith())->toBe([
        'id' => '22222222-2222-2222-2222-222222222222',
        'tracking_code' => 'TKT-000142',
        'asset_tag' => 'PC-01',
        'location' => 'Row A',
        'priority' => 'critical',
        'reported_issue' => 'No display on monitor',
    ]);
});

test('SparePart computes stock_status accurately', function () {
    $out = new SparePart(['quantity' => 0, 'low_stock_threshold' => 3]);
    $low = new SparePart(['quantity' => 3, 'low_stock_threshold' => 3]);
    $ok = new SparePart(['quantity' => 8, 'low_stock_threshold' => 3]);

    expect($out->stock_status)->toBe('out_of_stock')
        ->and($low->stock_status)->toBe('low_stock')
        ->and($ok->stock_status)->toBe('in_stock');
});

test('User helpers compute role and initials accurately', function () {
    $admin = new User(['full_name' => 'Joshua Jemino', 'role' => 'admin']);
    $tech = new User(['full_name' => 'Alex Rivera', 'role' => 'technician']);

    expect($admin->isAdmin())->toBeTrue()
        ->and($tech->isAdmin())->toBeFalse()
        ->and($admin->initials)->toBe('JJ')
        ->and($tech->initials)->toBe('AR');
});

test('GeminiService returns a safe fallback when API key is missing', function () {
    config(['services.gemini.key' => '']);

    $device = new Device([
        'asset_tag' => 'PC-01',
        'device_type' => 'Desktop',
        'location' => 'Row A',
    ]);

    $result = app(GeminiService::class)->diagnose($device, [
        ['sender' => 'customer', 'message' => 'PC will not turn on'],
    ]);

    expect($result)->toBeArray()
        ->toHaveKeys(['priority', 'category', 'summary', 'symptoms', 'fixes_tried', 'suspected_cause']);
});

test('danger keywords are detected as critical symptoms', function () {
    expect(GeminiService::hasCriticalSymptoms('I smell smoke from the back'))
        ->toBeTrue()
        ->and(GeminiService::hasCriticalSymptoms('There is a burning smell'))
        ->toBeTrue()
        ->and(GeminiService::hasCriticalSymptoms('My monitor says no signal'))
        ->toBeFalse();
});

test('TicketUpdated broadcasts on a private ticket channel', function () {
    $ticket = new Ticket(['tracking_code' => 'TKT-000142-7F3A']);
    $ticket->id = '33333333-3333-3333-3333-333333333333';

    $channels = (new TicketUpdated($ticket))->broadcastOn();

    expect($channels)->toHaveCount(1)
        ->and($channels[0])->toBeInstanceOf(PrivateChannel::class)
        ->and($channels[0]->name)->toBe('private-ticket.TKT-000142-7F3A');
});
