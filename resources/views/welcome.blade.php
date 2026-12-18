
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#C6FF45">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="description" content="مع OptiFit اختار مكان التمرين اللي بناسب وقتك وميزانيتك واهتماماتك.">

    <title>OptiFit | اختار المكان اللي بناسبك</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('optifit-apex-assets/css/apex-shared.css') }}">
<link rel="stylesheet" href="{{ asset('optifit-apex-assets/css/welcome.css') }}"></head>

<body>
    <svg class="icon-sprite" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
        <symbol id="welcome-dumbbell" viewBox="0 0 24 24">
            <path d="M7 10 10 7l7 7-3 3-7-7M4 7l3-3 3 3-3 3-3-3m10 10 3-3 3 3-3 3-3-3M2 9l7-7M15 22l7-7"/>
        </symbol>
        <symbol id="welcome-arrow" viewBox="0 0 24 24">
            <path d="M20 12H5m6-6-6 6 6 6"/>
        </symbol>
        <symbol id="welcome-user" viewBox="0 0 24 24">
            <circle cx="12" cy="7" r="4"/>
            <path d="M4 22v-2a8 8 0 0 1 16 0v2"/>
        </symbol>
        <symbol id="welcome-login" viewBox="0 0 24 24">
            <path d="M10 4H4v16h6m5-16 6 8-6 8M8 12h13"/>
        </symbol>
        <symbol id="welcome-building" viewBox="0 0 24 24">
            <path d="M4 21V4h16v17M8 8h2m4 0h2M8 12h2m4 0h2M9 21v-5h6v5"/>
        </symbol>
        <symbol id="welcome-target" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"/>
            <circle cx="12" cy="12" r="4"/>
            <path d="m15 9 6-6m-1 0h1v1"/>
        </symbol>
        <symbol id="welcome-clock" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 7v5l4 2"/>
        </symbol>
        <symbol id="welcome-check" viewBox="0 0 24 24">
            <path d="m4 12 5 5L20 6"/>
        </symbol>
        <symbol id="welcome-compass" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"/>
            <path d="m9 15 2-6 5-2-2 6z"/>
        </symbol>
        <symbol id="welcome-menu" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16"/>
        </symbol>
    </svg>

    <a class="skip-link" href="#main-content">
        تجاوز القائمة والانتقال إلى المحتوى
    </a>

    {{-- Header --}}
    <header class="welcome-header">
        <div class="welcome-container header-inner">

            <a class="brand" href="{{ url('/') }}" aria-label="OptiFit - الصفحة الرئيسية">
                <span class="brand-mark" aria-hidden="true">
                    <svg><use href="#welcome-dumbbell"></use></svg>
                </span>
                <span class="brand-word">OPTI<span>FIT</span></span>
            </a>

            <nav class="desktop-nav" aria-label="القائمة الرئيسية">
                <a href="{{ url('/') }}" aria-current="page">الرئيسية</a>
                <a href="#journey">كيف بتشتغل؟</a>
                <a href="#gym-owners">لأصحاب النوادي</a>
            </nav>

            <div class="header-actions">
                @auth
                    <a class="button button-primary" href="{{ route('dashboard') }}">
                        <svg aria-hidden="true"><use href="#welcome-user"></use></svg>
                        حسابي
                    </a>
                @else
                    <a class="button button-ghost" href="{{ route('login') }}">
                        تسجيل الدخول
                    </a>
                    <a class="button button-primary" href="{{ route('register') }}">
                        ابدأ الآن
                    </a>
                @endauth
            </div>

            <details class="mobile-menu">
                <summary aria-label="فتح القائمة">
                    <svg aria-hidden="true"><use href="#welcome-menu"></use></svg>
                </summary>
                <nav aria-label="قائمة الهاتف">
                    <a href="{{ url('/') }}" aria-current="page">الرئيسية</a>
                    <a href="#journey">كيف بتشتغل؟</a>
                    <a href="#gym-owners">لأصحاب النوادي</a>
                    @auth
                        <a href="{{ route('dashboard') }}">حسابي</a>
                    @else
                        <a href="{{ route('login') }}">تسجيل الدخول</a>
                        <a href="{{ route('register') }}">إنشاء حساب</a>
                    @endauth
                    <a href="{{ route('gym-owner.register') }}">سجّل مكانك الرياضي</a>
                </nav>
            </details>

        </div>
    </header>

    <main id="main-content">

        {{-- Hero --}}
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-glow" aria-hidden="true"></div>

            <div class="welcome-container hero-grid">

                <div class="hero-copy">
                    <p class="eyebrow">YOUR SPACE. YOUR PACE.</p>

                    <h1 id="hero-title">
                        مكان تمرينك،<br>
                        <span>على طريقتك.</span>
                    </h1>

                    <p class="hero-description">
                        بتدور على مكان تتمرّن فيه؟
                        اختار شو بهمّك، من الميزانية للأنشطة والأوقات،
                        وشوف الخيارات اللي بتناسبك.
                    </p>

                    <div class="hero-actions">
                        @auth
                            <a class="button button-primary button-large" href="{{ route('dashboard') }}">
                                انتقل إلى حسابك
                                <svg aria-hidden="true"><use href="#welcome-arrow"></use></svg>
                            </a>
                        @else
                            <a class="button button-primary button-large" href="{{ route('register') }}">
                                ابدأ الآن
                                <svg aria-hidden="true"><use href="#welcome-arrow"></use></svg>
                            </a>

                            <a class="button button-ghost button-large" href="{{ route('login') }}">
                                تسجيل الدخول
                                <svg aria-hidden="true"><use href="#welcome-login"></use></svg>
                            </a>
                        @endauth

                        <a class="button button-ghost button-large" href="{{ route('gym-owner.register') }}">
                            سجّل مكانك الرياضي
                            <svg aria-hidden="true"><use href="#welcome-building"></use></svg>
                        </a>
                    </div>

                    <p class="hero-note">
                        بدون بحث طويل، خلّينا نقرّبك من الاختيار المناسب.
                    </p>
                </div>

                {{-- Profile Card --}}
                <aside class="journey-card" aria-labelledby="journey-card-title">

                    <div class="journey-card-heading">
                        <div>
                            <p>MADE FOR YOUR ROUTINE</p>
                            <h2 id="journey-card-title">
                                كل شي بيبدأ من تفضيلاتك
                            </h2>
                        </div>

                        <span class="journey-card-icon" aria-hidden="true">
                            <svg><use href="#welcome-target"></use></svg>
                        </span>
                    </div>

                    <ol class="profile-steps">
                        <li>
                            <span>01</span>
                            <div>
                                <strong>شو هدفك؟</strong>
                                <small>حدّد منطقتك وميزانيتك وهدفك.</small>
                            </div>
                        </li>
                        <li>
                            <span>02</span>
                            <div>
                                <strong>شو بتحب تتمرّن؟</strong>
                                <small>اختار الأنشطة اللي بتستمتع فيها.</small>
                            </div>
                        </li>
                        <li>
                            <span>03</span>
                            <div>
                                <strong>شو لازم يكون موجود؟</strong>
                                <small>حدّد المرافق اللي بتهمّك.</small>
                            </div>
                        </li>
                        <li>
                            <span>04</span>
                            <div>
                                <strong>إمتى وقتك مناسب؟</strong>
                                <small>اختار الأيام والأوقات اللي بتناسبك.</small>
                            </div>
                        </li>
                    </ol>

                </aside>
            </div>
        </section>

        {{-- Brand Band --}}
        <div class="energy-band" aria-hidden="true">
            <i></i>
            <span>OPTIFIT</span>
            <i></i>
        </div>

        {{-- How It Works --}}
        <section class="journey-section" id="journey" aria-labelledby="journey-title">
            <div class="welcome-container">

                <div class="section-heading">
                    <p class="eyebrow">THREE SIMPLE STEPS</p>
                    <h2 id="journey-title">
                        من أول خطوة، <span>للاختيار المناسب.</span>
                    </h2>
                </div>

                <div class="feature-grid" aria-label="خطوات استخدام OptiFit">

                    <article class="feature-card">
                        <div class="feature-topline">
                            <span class="feature-number">01</span>
                            <span class="feature-tag">START HERE</span>
                        </div>

                        <div class="feature-symbol" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="24" cy="16" r="6"/>
                                <path d="M11 37c1-8 6-12 13-12s12 4 13 12"/>
                                <path d="M34 10l4 4 7-8"/>
                            </svg>
                        </div>

                        <h3>احكيلنا شو بتدور عليه</h3>
                        <p>
                            حدّد هدفك، منطقتك والميزانية اللي بتناسبك.
                        </p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-topline">
                            <span class="feature-number">02</span>
                            <span class="feature-tag">MAKE IT YOURS</span>
                        </div>

                        <div class="feature-symbol" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 15h28M10 24h28M10 33h28"/>
                                <circle cx="19" cy="15" r="4" fill="#0d120f"/>
                                <circle cx="31" cy="24" r="4" fill="#0d120f"/>
                                <circle cx="22" cy="33" r="4" fill="#0d120f"/>
                            </svg>
                        </div>

                        <h3>اختار اللي بهمّك</h3>
                        <p>
                            أنشطة بتحبها، مرافق بتحتاجها،
                            وأوقات بتناسب يومك.
                        </p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-topline">
                            <span class="feature-number">03</span>
                            <span class="feature-tag">EXPLORE</span>
                        </div>

                        <div class="feature-symbol" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="23" cy="23" r="14"/>
                                <path d="m19 27 4-12 6 6-10 6Z"/>
                                <path d="M35 35l8 8"/>
                            </svg>
                        </div>

                        <h3>شوف الخيارات المناسبة إلك</h3>
                        <p>
                            استكشف الأماكن المتاحة وقارن بينها
                            قبل ما تختار.
                        </p>
                    </article>

                </div>

                @guest
                    <div class="section-action">
                        <a class="button button-primary button-large" href="{{ route('register') }}">
                            ابدأ الآن
                            <svg aria-hidden="true"><use href="#welcome-arrow"></use></svg>
                        </a>
                    </div>
                @endguest

            </div>
        </section>

        {{-- Gym Owners --}}
        <section class="owner-section" id="gym-owners" aria-labelledby="owner-title">
            <div class="welcome-container owner-panel">

                <div class="owner-copy">
                    <p class="eyebrow">FOR GYM OWNERS</p>

                    <h2 id="owner-title">
                        عندك مكان للتمرين؟
                        <span>خلّي الناس تلاقيه.</span>
                    </h2>

                    <p>
                        سجّل المكان على OptiFit، وخلّي الناس
                        اللي بتدور على تجربة رياضية مناسبة
                        تتعرّف عليه بسهولة.
                    </p>
                </div>

                <a class="button button-primary button-large" href="{{ route('gym-owner.register') }}">
                    سجّل مكانك الرياضي
                    <svg aria-hidden="true"><use href="#welcome-building"></use></svg>
                </a>

            </div>
        </section>

</main>

@include('optifit_apex.partials.footer')

<style>
/* WELCOME FOOTER ONLY */

body > .optifit-footer {
    display: block !important;
    position: relative !important;
    width: calc(100% - 40px) !important;
    max-width: 1400px !important;
    margin: 30px auto 0 !important;
    padding: 40px 45px 22px !important;
    background: #182019 !important;
    color: #f5f7f5 !important;
    border: 1px solid rgba(255,255,255,.12) !important;
    border-radius: 26px 26px 0 0 !important;
    box-sizing: border-box !important;
    direction: rtl !important;
}

body > .optifit-footer .footer-container {
    display: grid !important;
    grid-template-columns: 1.15fr 1fr 1fr 1.2fr !important;
    align-items: start !important;
    gap: 35px !important;
    width: 100% !important;
    max-width: none !important;
    padding-bottom: 32px !important;
}

body > .optifit-footer .footer-brand,
body > .optifit-footer .footer-column,
body > .optifit-footer .footer-about {
    min-width: 0 !important;
}

body > .optifit-footer .footer-column,
body > .optifit-footer .footer-about {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 12px !important;
    text-align: right !important;
}

body > .optifit-footer .footer-logo {
    color: #f5f7f5 !important;
}

body > .optifit-footer .footer-logo span,
body > .optifit-footer .footer-column h3,
body > .optifit-footer .footer-about h3,
body > .optifit-footer .footer-bottom span {
    color: #c8ff46 !important;
}

body > .optifit-footer .footer-tagline,
body > .optifit-footer .footer-made,
body > .optifit-footer .footer-column a,
body > .optifit-footer .footer-about p,
body > .optifit-footer .footer-about span,
body > .optifit-footer .footer-bottom p {
    color: #a6b1a8 !important;
}

body > .optifit-footer .footer-bottom {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    width: 100% !important;
    max-width: none !important;
    gap: 15px !important;
    padding-top: 18px !important;
    border-top: 1px solid rgba(255,255,255,.12) !important;
}

@media (max-width: 950px) {
    body > .optifit-footer {
        width: calc(100% - 32px) !important;
        padding: 32px 28px 20px !important;
    }

    body > .optifit-footer .footer-container {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 30px !important;
    }
}

@media (max-width: 600px) {
    body > .optifit-footer {
        width: calc(100% - 28px) !important;
        padding: 28px 20px 18px !important;
        border-radius: 22px 22px 0 0 !important;
    }

    body > .optifit-footer .footer-container {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 26px 15px !important;
    }

    body > .optifit-footer .footer-brand,
    body > .optifit-footer .footer-about {
        grid-column: 1 / -1 !important;
        text-align: center !important;
    }

    body > .optifit-footer .footer-column,
    body > .optifit-footer .footer-about {
        align-items: center !important;
        text-align: center !important;
    }

    body > .optifit-footer .footer-bottom {
        flex-direction: column !important;
        text-align: center !important;
        gap: 8px !important;
    }
}
</style>

</body>
</html>
