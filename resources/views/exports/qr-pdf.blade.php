<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Stiker QR Aset — E-Sarpras</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111827; }
        .grid { width: 100%; }
        .card {
            display: inline-block;
            width: 45%;
            border: 1px solid #D1D5DB;
            border-radius: 8px;
            padding: 8px 10px;
            margin: 0 2% 10px 0;
            vertical-align: top;
        }
        .qr { display: inline-block; width: 68px; vertical-align: middle; }
        .info { display: inline-block; width: 65%; vertical-align: middle; padding-left: 8px; }
        .brand { font-size: 8px; font-weight: bold; color: #F05A28; text-transform: uppercase; }
        .code { font-size: 11px; font-weight: bold; margin: 2px 0; }
        .name { font-size: 10px; color: #374151; }
        .room { font-size: 9px; color: #6B7280; margin-top: 2px; }
    </style>
</head>
<body>
    <h2 style="margin-bottom: 12px;">Stiker QR Inventaris — {{ $schoolName }}</h2>
    <div class="grid">
        @foreach ($assets as $asset)
            <div class="card">
                <div class="qr">
                    <img src="data:image/svg+xml;base64,{{ base64_encode($asset->qr_svg) }}" width="64" height="64" alt="QR">
                </div>
                <div class="info">
                    <div class="brand">E-Sarpras • SMKN 1 PWT</div>
                    <div class="code">{{ $asset->inventory_code }}</div>
                    <div class="name">{{ $asset->name }}</div>
                    <div class="room">{{ $asset->room?->name ?? '-' }}</div>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>
