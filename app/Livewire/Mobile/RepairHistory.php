<?php

namespace App\Livewire\Mobile;

use App\Models\Device;
use App\Models\MaintenanceLog;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.mobile')]
class RepairHistory extends Component
{
    public Device $device;
    public string $dateFilter = 'all'; // 'all' | 'week' | 'month' | 'year'
    public string $searchPart = '';

    public function mount(string $nfc_uid): void
    {
        $this->device = Device::where('nfc_tag_uid', $nfc_uid)->firstOrFail();
    }

    public function render()
    {
        $query = MaintenanceLog::with('technician')
            ->where('device_id', $this->device->id)
            ->closed()
            ->latest('closed_at');

        if ($this->dateFilter === 'week') {
            $query->where('closed_at', '>=', now()->subWeek());
        } elseif ($this->dateFilter === 'month') {
            $query->where('closed_at', '>=', now()->subMonth());
        } elseif ($this->dateFilter === 'year') {
            $query->where('closed_at', '>=', now()->subYear());
        }

        if (trim($this->searchPart) !== '') {
            $term = '%' . trim($this->searchPart) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('parts_replaced', 'ilike', $term)
                  ->orWhere('action_taken', 'ilike', $term);
            });
        }

        $logs = $query->get();

        return view('livewire.mobile.repair-history', [
            'logs' => $logs,
        ])->title("F.I.S.H. — Repair History ({$this->device->asset_tag})");
    }
}
