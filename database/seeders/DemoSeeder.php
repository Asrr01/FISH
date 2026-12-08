<?php

namespace Database\Seeders;

use App\Models\{ChatMessage, Device, MaintenanceLog, Ticket, User};
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        /**$admin = User::firstOrCreate(['email' => 'admin@fish.test'], [
            'full_name' => 'Admin User', 'password' => 'password', 'role' => 'admin',
        ]);
        $tech = User::firstOrCreate(['email' => 'tech@fish.test'], [
            'full_name' => 'Tech One', 'password' => 'password', 'role' => 'technician',
            'contact_number' => '09170000000',
        ]);**/

        $specs = fn (string $cpu, string $ram) => [
            'cpu' => $cpu, 'ram' => $ram, 'gpu' => 'GTX 1650',
            'os' => 'Windows 11', 'ports' => ['HDMI', 'DisplayPort', 'USB-A'],
        ];

        $devices = collect(range(1, 5))->map(fn ($i) => Device::firstOrCreate(
            ['asset_tag' => 'PC-' . str_pad($i, 2, '0', STR_PAD_LEFT)],
            [
                'nfc_tag_uid'    => strtoupper(bin2hex(random_bytes(7))), // 7-byte UID like NTAG213
                'device_type'    => 'Desktop',
                'location'       => 'Floor 1, Row ' . ceil($i / 2),
                'specifications' => $specs('Ryzen 5 5600G', $i % 2 ? '16GB' : '8GB'),
                'status'         => 'operational',
            ],
        ))->values();

        // 1. Open, critical, unclaimed
        $this->ticket($devices[0], 'open', 'critical', null,
            "1. Symptom: no display, monitor LED blue.\n2. Tried: reseating HDMI, power cycle.\n3. Suspected: GPU or monitor failure.");

        // 2. Claimed by the technician
        $this->ticket($devices[1], 'claimed', 'medium', $tech,
            "1. Symptom: random freezing.\n2. Tried: restart.\n3. Suspected: failing RAM or SSD.");

        // 3. Under repair
        $this->ticket($devices[2], 'under_repair', 'high', $tech,
            "1. Symptom: PC will not boot.\n2. Tried: power cycle, other outlet.\n3. Suspected: PSU.");

        // 4. Resolved, with ledger entry
        $resolved = $this->ticket($devices[3], 'resolved', 'low', $tech,
            "1. Symptom: keyboard unresponsive.\n2. Tried: replug.\n3. Suspected: dead keyboard.");
        $resolved->update(['resolution_notes' => 'Replaced keyboard.', 'resolved_at' => now()]);
        MaintenanceLog::create([
            'device_id' => $devices[3]->id, 'technician_id' => $tech->id,
            'ticket_id' => $resolved->id, 'action_taken' => 'Replaced faulty keyboard.',
            'parts_replaced' => 'USB keyboard',
        ]);

        // Device 5 stays operational with no tickets
    }

    private function ticket(Device $device, string $status, string $priority, ?User $tech, string $summary): Ticket
    {
        if ($status !== 'resolved') {
            $device->update(['status' => 'under_maintenance']);
        }

        $ticket = Ticket::create([
            'tracking_code'          => 'TKT-' . strtoupper(str()->random(6)),
            'device_id'              => $device->id,
            'assigned_technician_id' => $tech?->id,
            'reported_by_name'       => 'Juan Dela Cruz',
            'reported_by_contact'    => '09171234567',
            'status'                 => $status,
            'priority'               => $priority,
            'ai_summary'             => $summary,
        ]);

        $token = (string) str()->uuid();
        foreach ([['user', 'My monitor has a blue light but no display.'],
                  ['ai', 'Please check that the HDMI cable is firmly seated, then try another input.'],
                  ['user', 'Still nothing after that.']] as [$sender, $msg]) {
            ChatMessage::create([
                'device_id' => $device->id, 'ticket_id' => $ticket->id,
                'session_token' => $token, 'sender' => $sender, 'message' => $msg,
            ]);
        }

        return $ticket;
    }
}