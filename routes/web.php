<?php

use App\Livewire\Mobile\RepairHistory;
use App\Livewire\Mobile\ScanLanding;
use App\Livewire\Mobile\TriageChat;
use App\Models\Device;
use Illuminate\Support\Facades\Route;
use App\Livewire\Mobile\TrackTicket;

Route::view('/', 'welcome')->name('home');

// Mobile NFC User Portal
if (app()->isLocal() || config('app.demo_portal')) {
    Route::get('/demo', function () {
        return view('mobile.demo-launcher', [
            'devices' => Device::orderBy('asset_tag')->get(),
        ]);
    })->name('mobile.demo');
}

Route::get('/scan/{nfc_uid}', ScanLanding::class)->name('mobile.scan');
Route::get('/chat/{nfc_uid}', TriageChat::class)->name('mobile.chat');
Route::get('/history/{nfc_uid}', RepairHistory::class)->name('mobile.history');
Route::get('/track/{tracking_code}', TrackTicket::class)->name('mobile.track');
