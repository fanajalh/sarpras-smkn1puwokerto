@php
    $homeUrl = '/';
    $loginUrl = '/login';
    $reloadUrl = '/';
    try {
        $homeUrl = url('/');
        $loginUrl = url('/login');
        $reloadUrl = request()?->fullUrl() ?: $homeUrl;
    } catch (\Throwable) {
    }

    $tone = trim($__env->yieldContent('tone', 'slate'));
    $accentColor = match ($tone) {
        'danger' => '#DC2626',
        'warning' => '#D97706',
        'brand' => '#F05A28',
        default => '#1A1A1A',
    };
    $badgeBg = match ($tone) {
        'danger' => '#FEF2F2',
        'warning' => '#FFFBEB',
        'brand' => '#FFF7ED',
        default => '#F3F4F6',
    };
    $badgeText = match ($tone) {
        'danger' => '#B91C1C',
        'warning' => '#B45309',
        'brand' => '#EA580C',
        default => '#111827',
    };
    $code = trim($__env->yieldContent('code', '500'));
    $title = trim($__env->yieldContent('title', 'Terjadi Gangguan'));
    $action = trim($__env->yieldContent('action', 'home'));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $code }} {{ $title }} — E-Sarpras</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #F6F7F9;
            color: #111827;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .card {
            width: 100%;
            max-width: 460px;
            background: #FFFFFF;
            border-radius: 22px;
            border: 1px solid rgba(17, 24, 39, 0.06);
            border-top: 4px solid {{ $accentColor }};
            box-shadow: 0 8px 30px rgba(17, 24, 39, 0.05);
            padding: 36px 32px 30px;
            text-align: center;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #6B7280;
            margin-bottom: 20px;
        }
        .brand-dot {
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            background: #F05A28;
        }
        .code-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 68px;
            height: 52px;
            padding: 0 18px;
            border-radius: 9999px;
            background: {{ $badgeBg }};
            color: {{ $badgeText }};
            font-size: 20px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            margin-bottom: 16px;
        }
        h1 {
            margin: 0;
            font-size: 22px;
            line-height: 1.3;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #111827;
        }
        p.desc {
            margin: 10px 0 0;
            font-size: 13.5px;
            line-height: 1.6;
            color: #6B7280;
        }
        .hint {
            margin: 18px 0 0;
            padding: 12px 14px;
            border-radius: 14px;
            background: #F8F9FB;
            border: 1px solid #F3F4F6;
            font-size: 12px;
            line-height: 1.5;
            color: #4B5563;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 24px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 22px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: opacity 150ms ease, background-color 150ms ease;
        }
        .btn-primary {
            background: #1A1A1A;
            color: #FFFFFF;
        }
        .btn-primary:hover {
            background: #000000;
        }
        .btn-secondary {
            background: #FFFFFF;
            color: #374151;
            border: 1px solid #E5E7EB;
        }
        .btn-secondary:hover {
            background: #F9FAFB;
        }
        .footer {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #F3F4F6;
            font-size: 11px;
            color: #9CA3AF;
        }
    </style>
</head>
<body>
    <main class="card" role="main">
        <div class="brand">
            <span class="brand-dot" aria-hidden="true"></span>
            <span>E-Sarpras • SMKN 1 Purwokerto</span>
        </div>

        <div>
            <span class="code-badge">{{ $code }}</span>
        </div>

        <h1>{{ $title }}</h1>
        <p class="desc">@yield('message')</p>

        @hasSection('hint')
            <div class="hint">@yield('hint')</div>
        @endif

        <div class="actions">
            @if ($action === 'login')
                <a href="{{ $loginUrl }}" class="btn btn-primary">Masuk ke Sistem</a>
                <a href="{{ $homeUrl }}" class="btn btn-secondary">Ke Beranda</a>
            @elseif ($action === 'reload')
                <a href="{{ $reloadUrl }}" class="btn btn-primary">Muat Ulang Halaman</a>
                <a href="{{ $homeUrl }}" class="btn btn-secondary">Ke Beranda</a>
            @else
                <a href="{{ $homeUrl }}" class="btn btn-primary">Kembali ke Beranda</a>
            @endif
        </div>

        <div class="footer">
            Kode HTTP {{ $code }} • Jika masalah berlanjut, hubungi admin Sarpras.
        </div>
    </main>
</body>
</html>
