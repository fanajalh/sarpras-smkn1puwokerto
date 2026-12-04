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
            width: 46%;
            border: 1px solid #D1D5DB;
            border-radius: 8px;
            padding: 8px 10px;
            margin: 0 2% 10px 0;
            vertical-align: top;
        }
        .sticker-tbl { width: 100%; border-collapse: collapse; }
        .sticker-tbl td { vertical-align: middle; }
        .logo-cell { width: 56px; text-align: center; padding-right: 6px; }
        .info-cell { padding: 0 6px; }
        .qr-cell { width: 62px; text-align: right; }
        .brand { font-size: 7.5px; font-weight: bold; color: #F05A28; text-transform: uppercase; }
        .code { font-size: 10.5px; font-weight: bold; margin: 2px 0; }
        .name { font-size: 9.5px; color: #374151; }
        .room { font-size: 8.5px; color: #6B7280; margin-top: 2px; }
    </style>
</head>
<body>
    @php
        $logoFile = public_path('images/logo-smkn1pwt.png');
        $logoDataUri = file_exists($logoFile) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logoFile)) : '';
    @endphp
    <h2 style="margin-bottom: 12px;">Stiker QR Inventaris — {{ $schoolName }}</h2>
    <div class="grid">
        @foreach ($assets as $asset)
            <div class="card">
                <table class="sticker-tbl">
                    <tr>
                        <td class="logo-cell">
                            @if ($logoDataUri !== '')
                                <img src="{{ $logoDataUri }}" width="52" alt="SMKN 1 Purwokerto">
                            @endif
                        </td>
                        <td class="info-cell">
                            <div class="brand">E-Sarpras • SMKN 1 PWT</div>
                            <div class="code">{{ $asset->inventory_code }}</div>
                            <div class="name">{{ $asset->name }}</div>
                            <div class="room">{{ $asset->room?->name ?? '-' }}</div>
                        </td>
                        <td class="qr-cell">
                            <img src="data:image/svg+xml;base64,{{ base64_encode($asset->qr_svg) }}" width="58" height="58" alt="QR">
                        </td>
                    </tr>
                </table>
            </div>
        @endforeach
    </div>
</body>
</html>
