@php
    $scanUrl = route('mobile.scan', $record->nfc_tag_uid);
    $options = new \chillerlan\QRCode\QROptions([
        'outputType'   => \chillerlan\QRCode\Output\QROutputInterface::MARKUP_SVG,
        'addQuietzone' => true,
        'svgViewBoxSize' => 220,
    ]);
    $qrSvg = (new \chillerlan\QRCode\QRCode($options))->render($scanUrl);
@endphp

<div class="flex flex-col items-center gap-4 py-2 text-center">
    <div id="fish-qr-sticker" class="flex flex-col items-center rounded-2xl border border-gray-200 bg-white p-6 shadow-xs dark:border-gray-700 dark:bg-gray-900">
        <p class="text-xs font-semibold uppercase tracking-wider text-primary-600">F.I.S.H. Station Scan</p>
        <h3 class="mt-1 text-xl font-bold text-gray-900 dark:text-white">{{ $record->asset_tag }}</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $record->location }}</p>

        <div class="my-4 rounded-xl bg-white p-3 shadow-xs">
            <img src="{{ $qrSvg }}" alt="QR Code for {{ $record->asset_tag }}" class="size-48" />
        </div>

        <p class="font-mono text-[11px] text-gray-500 dark:text-gray-400">NFC UID: {{ $record->nfc_tag_uid }}</p>
        <p class="mt-1 max-w-xs break-all text-[11px] text-gray-400">{{ $scanUrl }}</p>
    </div>

    <button type="button"
            onclick="const w = window.open('', '_blank', 'width=420,height=520'); w.document.write('<html><body style=\'font-family:sans-serif;text-align:center;padding:24px\'>' + document.getElementById('fish-qr-sticker').innerHTML + '</body></html>'); w.document.close(); w.focus(); w.print();"
            class="inline-flex items-center gap-2 rounded-full bg-primary-600 px-5 py-2 text-xs font-semibold text-white transition hover:bg-primary-700">
        Print QR Sticker
    </button>
</div>
