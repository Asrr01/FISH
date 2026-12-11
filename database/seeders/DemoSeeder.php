<?php

namespace Database\Seeders;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Device;
use App\Models\SparePart;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo data matching the Figma screens.
 * File name, class name and `--class=` value must all be "FishDemoSeeder"
 * (delete the old DemoSeeder.php).
 *
 *   php artisan migrate:fresh --seed --seeder=FishDemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- users ----------
        $admin = $this->user('admin@fish.test', 'admin', 'Esse Lemon Arcibal', 'admin');
        $john  = $this->user('tech@fish.test', 'jdoe', 'Zack Rafael', 'technician', '09170000000');
        $jane  = $this->user('jane@fish.test', 'jprentis', 'Jane Prentis', 'technician');
        $gwen  = $this->user('gwen@fish.test', 'gbouchard', 'Gwen Bouchard', 'technician');
        $this->user('johnathan@fish.test', 'jsimms', 'Johnathan Simms', 'technician');
        $this->user('martin@fish.test', 'mblackwood', 'Martin Blackwood', 'technician');

        // ---------- inventory ----------
        $parts = collect([
            ['HDMI cable', 'Cables', 14], ['Power cable', 'Cables', 11], ['8 GB RAM', 'Memory', 2],
            ['Keyboard', 'Peripherals', 3], ['Mouse', 'Peripherals', 9], ['SSD 256 GB', 'Storage', 0],
            ['3.5mm Front-Panel Audio Harness', 'Cables', 5],
        ])->mapWithKeys(fn ($p) => [$p[0] => SparePart::firstOrCreate(
            ['name' => $p[0]],
            ['category' => $p[1], 'quantity' => $p[2], 'low_stock_threshold' => 3],
        )]);

        // ---------- devices ----------
        $specs = fn () => [
            'cpu' => 'Intel Core i5-10400', 'ram' => '16 GB DDR4', 'gpu' => 'GTX 1650 Super',
            'os' => 'Windows 11 Pro', 'ports' => ['HDMI', 'DisplayPort', 'USB-A'],
        ];

        $devices = collect([
            ['PC-14', 'Desktop', 'Row C', 'locked'], ['PC-08', 'Desktop', 'Row A', 'locked'],
            ['PC-22', 'Desktop', 'Row D', 'unwritten'], ['PC-05', 'Desktop', 'Row B', 'locked'],
            ['PC-19', 'Desktop', 'Row C', 'locked'], ['PC-07', 'Desktop', 'Row A', 'locked'],
            ['PC-11', 'Desktop', 'Row B', 'locked'], ['PC-03', 'Desktop', 'Row A', 'locked'],
            ['PRT-03', 'Network Printer', 'Lab 2', 'locked'], ['SW-01', 'Network Switch', 'Server Rack A', 'unwritten'],
        ])->mapWithKeys(fn ($d) => [$d[0] => Device::firstOrCreate(
            ['asset_tag' => $d[0]],
            [
                'nfc_tag_uid'    => strtoupper(bin2hex(random_bytes(7))),
                'device_type'    => $d[1],
                'location'       => $d[2],
                'nfc_status'     => $d[3],
                'specifications' => $specs(),
                'status'         => 'operational',
            ],
        )]);

        if (Ticket::exists()) {
            $this->command?->info('Tickets already seeded - skipping ticket data.');
            return;
        }

        // ---------- tickets: priority critical = "Urgent", high = "High", medium/low = "Normal" ----------
        // Available (open)
        $this->ticket($devices['PC-19'], 'open', 'critical', null, 'No power', 'Unit fails to post', 12);
        $this->ticket($devices['PC-08'], 'open', 'high', null, 'Audio issue', 'Front 3.5mm jack outputs no sound', 18);
        $this->ticket($devices['PC-22'], 'open', 'medium', null, 'Keyboard not responding', 'USB keyboard loses power', 34);
        $this->ticket($devices['PC-05'], 'open', 'low', null, 'Slow performance', 'Disk usage spikes to 100%', 60);

        // Mine (John): one under repair with a draft log, one only claimed
        $current = $this->ticket($devices['PC-14'], 'under_repair', 'critical', $john, 'Audio issue', 'Speaker not working', 25);
        $current->openDraftLog($john)->update([
            'action_taken' => 'Replaced damaged front-panel HD Audio harness and cleaned header pins.',
            'resolution_notes' => 'Tested front 3.5mm jack and rear line-out; audio normal.',
        ]);
        $this->ticket($devices['PC-07'], 'claimed', 'high', $john, 'Slow performance', 'Machine slows down after boot', 120);

        // Resolved ones (closed via the real workflow, so stock is deducted)
        foreach ([
            ['PC-11', 'No display', 'Replaced HDMI cable', 'HDMI cable', $gwen],
            ['PC-03', 'Keyboard not responding', 'Replaced keyboard', 'Keyboard', $jane],
        ] as [$tag, $category, $action, $part, $tech]) {
            $ticket = $this->ticket($devices[$tag], 'under_repair', 'medium', $tech, $category, $category, 1440);
            $log = $ticket->openDraftLog($tech);
            $log->update(['action_taken' => $action, 'resolution_notes' => $action . '; verified working.']);
            $log->partUsages()->create(['spare_part_id' => $parts[$part]->id, 'quantity' => 1]);
            $log->closeAndResolve($tech);
        }

        // A chat the AI solved without a technician
        $session = ChatSession::create([
            'session_token' => (string) str()->uuid(), 'device_id' => $devices['PC-22']->id,
            'outcome' => 'resolved_by_ai', 'ended_at' => now(),
        ]);
        foreach ([['user', 'My monitor shows no signal.'], ['ai', 'Press the input button and select HDMI.'], ['user', 'That worked, thanks!']] as [$s, $m]) {
            ChatMessage::create(['device_id' => $devices['PC-22']->id, 'session_token' => $session->session_token, 'sender' => $s, 'message' => $m]);
        }

        $this->command?->info('Demo logins (password: "password"): admin / jdoe / jprentis / gbouchard');
    }

    private function user(string $email, string $username, string $name, string $role, ?string $contact = null): User
    {
        return User::firstOrCreate(['email' => $email], [
            'username' => $username, 'full_name' => $name, 'password' => 'password',
            'role' => $role, 'contact_number' => $contact, 'last_seen_at' => now(),
        ]);
    }

    private function ticket(Device $device, string $status, string $priority, ?User $tech, string $category, string $issue, int $minutesAgo): Ticket
    {
        $device->update(['status' => 'under_maintenance']);

        $ticket = Ticket::create([
            'device_id'              => $device->id,
            'assigned_technician_id' => $tech?->id,
            'reported_by_name'       => 'Juan Dela Cruz',
            'reported_by_contact'    => '09171234567',
            'category'               => $category,
            'reported_issue'         => $issue,
            'status'                 => $status,
            'priority'               => $priority,
            'claimed_at'             => $tech ? now()->subMinutes(max($minutesAgo - 5, 1)) : null,
            'ai_summary'             => "User on {$device->asset_tag} reported: {$issue}. Basic checks did not restore normal operation; escalated for hardware inspection.",
            'ai_diagnosis'           => [
                'symptoms'        => $issue,
                'fixes_tried'     => 'Restarted the unit and re-checked cables and settings.',
                'suspected_cause' => 'Possible failing hardware component; physical inspection needed.',
            ],
        ]);
        $ticket->forceFill(['created_at' => now()->subMinutes($minutesAgo)])->saveQuietly();
        $ticket->refresh(); // database-generated tracking_code

        $session = ChatSession::create([
            'session_token' => (string) str()->uuid(), 'device_id' => $device->id,
            'ticket_id' => $ticket->id, 'outcome' => 'escalated', 'ended_at' => now(),
        ]);
        foreach ([['user', $issue], ['ai', 'Please try these safe checks: reseat cables, confirm power and settings.'],
                  ['user', 'Still nothing.'], ['ai', "I'll send this to a technician."]] as [$sender, $text]) {
            ChatMessage::create([
                'device_id' => $device->id, 'ticket_id' => $ticket->id,
                'session_token' => $session->session_token, 'sender' => $sender, 'message' => $text,
            ]);
        }

        return $ticket;
    }
}