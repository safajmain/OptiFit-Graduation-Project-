
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-apx-theme="volt">

<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#C6FF45">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

    <script src="{{ asset('optifit-apex-assets/js/apex-theme.js') }}"></script>

    <title>إنشاء حساب | OptiFit</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    <link
        href="{{ asset('optifit-apex-assets/css/apex-shared.css') }}"
        rel="stylesheet"
    >


<link
    href="{{ asset('optifit-apex-assets/css/apex-register.css') }}"
    rel="stylesheet"
>

<style>
    /* Register page layout direction */
    .apx-auth-page .apx-auth-layout {
        direction: rtl;
    }
</style>

</head>


<body class="apx-auth-page">

@include('optifit_apex.partials.icons')

<a class="apx-skip" href="#register-form">
    انتقل إلى نموذج التسجيل
</a>


{{-- =====================================
    HEADER
===================================== --}}

<header class="apx-auth-top">

    <a class="apx-brand" href="{{ url('/') }}">

        <span class="apx-brand-mark">
            <svg aria-hidden="true">
                <use href="#apx-dumbbell"></use>
            </svg>
        </span>

        <span>
            OPTI<span>FIT</span>
        </span>

    </a>


    <div class="apx-auth-actions">

        <button
            class="apx-icon-button"
            type="button"
            data-apx-theme-open
            aria-label="تغيير مظهر الصفحة"
        >
            <svg aria-hidden="true">
                <use href="#apx-palette"></use>
            </svg>
        </button>


        <a
            class="apx-secondary"
            href="{{ route('gym-owner.register') }}"
        >
            سجّل ناديك
        </a>


        <a
            class="apx-primary"
            href="{{ route('login') }}"
        >
            تسجيل الدخول
        </a>

    </div>

</header>


{{-- =====================================
    MAIN REGISTER LAYOUT
===================================== --}}

<main class="apx-auth-layout">

<div class="register-scene" aria-hidden="true">

    <div class="register-gym-lights">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <div class="register-floor"></div>

    <svg class="register-dumbbell"
         viewBox="0 0 560 360"
         xmlns="http://www.w3.org/2000/svg">

        <defs>
            <linearGradient id="db-metal" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#737d78"/>
                <stop offset="35%" stop-color="#222b26"/>
                <stop offset="65%" stop-color="#a0aaa3"/>
                <stop offset="100%" stop-color="#101713"/>
            </linearGradient>

            <linearGradient id="db-plate" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#414c44"/>
                <stop offset="45%" stop-color="#111914"/>
                <stop offset="100%" stop-color="#030705"/>
            </linearGradient>

            <filter id="db-glow">
                <feGaussianBlur stdDeviation="5" result="blur"/>
                <feMerge>
                    <feMergeNode in="blur"/>
                    <feMergeNode in="SourceGraphic"/>
                </feMerge>
            </filter>
        </defs>

        <ellipse cx="300" cy="320" rx="210" ry="23"
                 fill="var(--apx-a)" opacity=".15"/>

        <g transform="rotate(-13 280 190)">

            <rect x="170" y="154" width="220" height="70"
                  rx="20" fill="url(#db-metal)"/>

            <ellipse cx="165" cy="189" rx="74" ry="112"
                     fill="url(#db-plate)"
                     stroke="#68736a" stroke-width="5"/>

            <ellipse cx="185" cy="189" rx="64" ry="104"
                     fill="url(#db-plate)"
                     stroke="#303b32" stroke-width="7"/>

            <ellipse cx="390" cy="189" rx="78" ry="120"
                     fill="url(#db-plate)"
                     stroke="#6d776f" stroke-width="6"/>

            <ellipse cx="412" cy="189" rx="72" ry="112"
                     fill="url(#db-plate)"
                     stroke="#26332a" stroke-width="8"/>

            <ellipse cx="430" cy="189" rx="54" ry="86"
                     fill="#080e0a"
                     stroke="var(--apx-a)"
                     stroke-width="4"
                     filter="url(#db-glow)"/>

            <g stroke="var(--apx-a)"
               stroke-width="8"
               stroke-linecap="round"
               filter="url(#db-glow)">

                <path d="M407 189 H453"/>
                <path d="M407 174 V204"/>
                <path d="M453 174 V204"/>
                <path d="M397 180 V198"/>
                <path d="M463 180 V198"/>

            </g>

        </g>
    </svg>

</div>


    {{-- =====================================
        RIGHT SIDE - HERO
    ===================================== --}}

    <section
        class="apx-auth-art"
        aria-labelledby="register-heading"
    >

        <div class="apx-auth-hero-content">

            <span class="apx-eyebrow">
                WELCOME TO OPTIFIT
            </span>


            <h1 id="register-heading">

                ابدأ رحلتك الرياضية

                <em>
                    مع OptiFit
                </em>

            </h1>


            <p>
                منصة بتساعدك تكتشف النوادي والأنشطة
                الرياضية الأنسب لأهدافك، وقتك وميزانيتك.
                اختار المكان المناسب إلك وابدأ رحلتك.
            </p>

        </div>


        {{-- BENEFITS --}}

        <div class="apx-auth-facts">

            <div class="apx-auth-fact">

                <svg aria-hidden="true">
                    <use href="#apx-shield"></use>
                </svg>

                <span>
                    حساب آمن وخصوصية عالية
                </span>

            </div>


            <div class="apx-auth-fact">

                <svg aria-hidden="true">
                    <use href="#apx-target"></use>
                </svg>

                <span>
                    خيارات رياضية تناسب أهدافك
                </span>

            </div>

        </div>

    </section>



    {{-- =====================================
        LEFT SIDE - REGISTER FORM
    ===================================== --}}

    <section class="apx-auth-form-side">

        <div class="apx-card apx-auth-card">


            {{-- CARD HEADER --}}

            <header>

                <span class="apx-eyebrow">
                    JOIN OPTIFIT
                </span>


                <h2>
                    إنشاء حساب جديد
                </h2>


                <p>
                    أنشئ حسابك وابدأ رحلتك الرياضية مع OptiFit.
                </p>

            </header>



            {{-- =====================================
                VALIDATION ERRORS
            ===================================== --}}

            @if ($errors->any())

                <div
                    class="apx-error-summary"
                    role="alert"
                    tabindex="-1"
                    data-error-summary
                >

                    <h2>
                        راجع الحقول التالية:
                    </h2>

                    <ul>

                        @foreach ($errors->keys() as $field)

                            <li>
                                <a href="#{{ $field }}">
                                    {{ $errors->first($field) }}
                                </a>
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif



            {{-- =====================================
                REGISTER FORM
            ===================================== --}}

            <form
                id="register-form"
                method="POST"
                action="{{ route('register') }}"
                data-apx-submit
            >

                @csrf


                <div class="apx-form-grid">


                    {{-- FULL NAME --}}

                    <div
                        class="apx-field apx-span-2 @error('name') has-error @enderror"
                    >

                        <label for="name">
                            الاسم الكامل
                        </label>


                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            placeholder="اكتب اسمك الكامل"
                            required
                            autofocus

                            @error('name')
                                aria-invalid="true"
                                aria-describedby="name-error"
                            @enderror
                        >


                        @error('name')

                            <p
                                class="apx-error"
                                id="name-error"
                            >
                                {{ $message }}
                            </p>

                        @enderror

                    </div>



                    {{-- EMAIL --}}

                    <div
                        class="apx-field apx-span-2 @error('email') has-error @enderror"
                    >

                        <label for="email">
                            البريد الإلكتروني
                        </label>


                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            placeholder="example@email.com"
                            dir="ltr"
                            required

                            @error('email')
                                aria-invalid="true"
                                aria-describedby="email-error"
                            @enderror
                        >


                        @error('email')

                            <p
                                class="apx-error"
                                id="email-error"
                            >
                                {{ $message }}
                            </p>

                        @enderror

                    </div>



                    {{-- PASSWORD --}}

                    <div
                        class="apx-field @error('password') has-error @enderror"
                    >

                        <label for="password">
                            كلمة المرور
                        </label>


                        <div class="apx-password">

                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                placeholder="أدخل كلمة المرور"
                                required

                                @error('password')
                                    aria-invalid="true"
                                    aria-describedby="password-error"
                                @enderror
                            >


                            <button
                                class="apx-password-toggle"
                                type="button"
                                data-password-toggle="password"
                                aria-label="إظهار كلمة المرور"
                            >

                                <svg aria-hidden="true">
                                    <use href="#apx-eye"></use>
                                </svg>

                            </button>

                        </div>


                        @error('password')

                            <p
                                class="apx-error"
                                id="password-error"
                            >
                                {{ $message }}
                            </p>

                        @enderror

                    </div>



                    {{-- CONFIRM PASSWORD --}}

                    <div class="apx-field">

                        <label for="password_confirmation">
                            تأكيد كلمة المرور
                        </label>


                        <div class="apx-password">

                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                placeholder="أعد إدخال كلمة المرور"
                                required
                            >


                            <button
                                class="apx-password-toggle"
                                type="button"
                                data-password-toggle="password_confirmation"
                                aria-label="إظهار تأكيد كلمة المرور"
                            >

                                <svg aria-hidden="true">
                                    <use href="#apx-eye"></use>
                                </svg>

                            </button>

                        </div>

                    </div>


                </div>



                {{-- SUBMIT BUTTON --}}

                <button
                    class="apx-primary apx-submit"
                    type="submit"
                >

                    <span data-submit-label>
                        إنشاء حساب
                    </span>


                    <svg aria-hidden="true">
                        <use href="#apx-arrow"></use>
                    </svg>

                </button>


            </form>



            {{-- DIVIDER --}}

            <div class="apx-divider">
                أو
            </div>



            {{-- =====================================
                GOOGLE REGISTER
            ===================================== --}}

            <a
                class="apx-google"
                href="{{ route('google.redirect') }}"
            >

                <svg
                    viewBox="0 0 48 48"
                    aria-hidden="true"
                >

                    <path
                        fill="#EA4335"
                        stroke="none"
                        d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"
                    />

                    <path
                        fill="#4285F4"
                        stroke="none"
                        d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.17 7.09-10.32 7.09-17.65z"
                    />

                    <path
                        fill="#FBBC05"
                        stroke="none"
                        d="M10.53 28.59A14.5 14.5 0 0 1 9.78 24c0-1.57.27-3.13.74-4.59l-7.98-6.19A24 24 0 0 0 0 24c0 3.88.92 7.54 2.56 10.78z"
                    />

                    <path
                        fill="#34A853"
                        stroke="none"
                        d="M24 48c6.48 0 11.92-2.13 15.89-5.8l-7.73-6a14.5 14.5 0 0 1-8.16 2.3c-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"
                    />

                </svg>

                <span>
                    المتابعة باستخدام Google
                </span>

            </a>



            {{-- LOGIN LINK --}}

            <p class="apx-switch">

                عندك حساب بالفعل؟

                <a href="{{ route('login') }}">
                    سجّل دخولك
                </a>

                <span aria-hidden="true"> · </span>

                صاحب نادي؟

                <a href="{{ route('gym-owner.register') }}">
                    سجّل ناديك
                </a>

            </p>


        </div>

    </section>

</main>





{{-- =====================================
    THEME STUDIO
===================================== --}}

@include('optifit_apex.partials.theme-studio')



{{-- =====================================
    SHARED JAVASCRIPT
===================================== --}}

<script
    defer
    src="{{ asset('optifit-apex-assets/js/apex-shared.js') }}"
></script>

</body>
</html>
