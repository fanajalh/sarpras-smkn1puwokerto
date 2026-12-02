<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; }
        .header { border-bottom: 2px solid #111827; padding-bottom: 10px; margin-bottom: 16px; }
        .school { font-size: 15px; font-weight: bold; }
        .meta { font-size: 10px; color: #4B5563; margin-top: 2px; }
        h1 { font-size: 14px; margin: 0 0 4px 0; }
        .subtitle { font-size: 10px; color: #6B7280; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #F3F4F6; text-align: left; padding: 7px 8px; border: 1px solid #D1D5DB; font-size: 10px; }
        td { padding: 6px 8px; border: 1px solid #E5E7EB; font-size: 10px; }
        .footer { margin-top: 18px; font-size: 10px; color: #6B7280; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="school">{{ $schoolName }}</div>
        <div class="meta">NPSN: {{ $schoolNpsn }} • {{ $schoolAddress }}</div>
    </div>

    <h1>{{ $title }}</h1>
    <div class="subtitle">{{ $subtitle }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                @foreach ($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) + 1 }}" style="text-align: center;">Tidak ada data untuk ditampilkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        SIMAS Sekolah • Dicetak {{ now()->format('d/m/Y H:i') }} WIB
    </div>
</body>
</html>
