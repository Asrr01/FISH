<?php

namespace App\Livewire\Mobile;

use App\Models\Device;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.mobile')]
class ScanLanding extends Component
{
    public string $nfcUid;

    public ?Device $device = null;

    public function mount(string $nfc_uid): void
    {
        $this->nfcUid = $nfc_uid;
        $this->device = Device::with('activeTicket')
            ->where('nfc_tag_uid', $nfc_uid)
            ->first();
    }

    public function render()
    {
        return view('livewire.mobile.scan-landing')
            ->title($this->device ? "F.I.S.H. — {$this->device->asset_tag}" : 'F.I.S.H. — Device Not Found');
    }
}
