<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#C6FF45">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <title>توصيات الجيمات | OptiFit</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #0d1410;
            color: #fff;
            font-family: 'Tajawal', Arial, sans-serif;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 45px 20px;
        }

        .back {
            color: #c8ff45;
            text-decoration: none;
        }

        h1 {
            margin-bottom: 10px;
        }

        .subtitle {
            color: #a8b2aa;
            margin-bottom: 35px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .gym-card {
            background: #18221b;
            border: 1px solid #334336;
            border-radius: 18px;
            padding: 24px;
        }

        .gym-card img {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 14px;
        }

        .score {
            display: inline-block;
            background: #c8ff45;
            color: #101810;
            border-radius: 30px;
            padding: 8px 14px;
            font-weight: bold;
        }

        .gym-name {
            font-size: 21px;
            margin: 20px 0 12px;
        }

        .reason {
            color: #c3cdc4;
            line-height: 1.8;
        }

        .details {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background: #c8ff45;
            color: #101810;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        .empty {
            color: #c3cdc4;
            padding: 30px;
            background: #18221b;
            border-radius: 14px;
        }
    </style>
</head>

<body>
    <main class="container">
        <a class="back" href="{{ route('dashboard') }}">
            ← العودة للوحة التحكم
        </a>

        <h1>الجيمات المناسبة إلك 💚</h1>
        <p class="subtitle">
            هاي التوصيات مبنية على تفضيلاتك المحفوظة في OptiFit.
        </p>

        @if(count($recommendations) > 0)
        <div class="grid">
            @foreach($recommendations as $recommendation)
            <div class="gym-card">
                <img src="{{ $recommendation['image_url'] ?? asset('assets/gym-card.webp') }}" alt="صورة {{ $recommendation['name'] ?? 'جيم' }}" onerror="this.onerror=null;this.src='{{ asset('assets/gym-card.webp') }}'" loading="lazy">

                <span class="score">
                    درجة التوافق:
                    {{ number_format((float) ($recommendation['final_score'] ?? 0), 1) }}
                </span>

                <h2 class="gym-name">
                    {{ $recommendation['name'] ?? 'جيم' }}
                </h2>

                <div class="reason">
                    @if(!empty($recommendation['reasons']))
                    @foreach($recommendation['reasons'] as $reason)
                    <p>✓ {{ $reason }}</p>
                    @endforeach
                    @else
                    <p>تم تقييم الجيم بناءً على تفضيلاتك.</p>
                    @endif
                </div>

                @if(isset($recommendation['id']))
                <a class="details"
                    href="{{ route('gyms.show', $recommendation['id']) }}">
                    عرض تفاصيل الجيم
                </a>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="empty">
            ما في توصيات متاحة حالياً.
        </div>
        @endif
    </main>
</body>

</html>
