<?php

use App\Livewire\Mobile\RepairHistory;
use App\Livewire\Mobile\ScanLanding;
use App\Livewire\Mobile\TrackTicket;
use App\Livewire\Mobile\TriageChat;
use App\Models\Device;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// Mobile NFC User Portal
if (app()->isLocal() || config('app.demo_portal')) {
    Route::get('/demo', function () {
        return view('mobile.demo-launcher', [
            'devices' => Device::orderBy('asset_tag')->get(),
        ]);
    })->name('mobile.demo');
}

Route::get('/scan/{nfc_uid}', ScanLanding::class)->middleware('throttle:60,1')->name('mobile.scan');
Route::get('/chat/{nfc_uid}', TriageChat::class)->middleware('throttle:60,1')->name('mobile.chat');
Route::get('/history/{nfc_uid}', RepairHistory::class)->middleware('throttle:60,1')->name('mobile.history');
Route::get('/track/{tracking_code}', TrackTicket::class)->middleware('throttle:60,1')->name('mobile.track');
