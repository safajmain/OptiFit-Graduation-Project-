
<footer class="optifit-footer">

    <div class="footer-container">

        <!-- Brand -->
        <div class="footer-brand">
            <a href="{{ url('/') }}" class="footer-logo">
                OPTI<span>FIT</span>
            </a>

            <p class="footer-tagline">
                خطوتك الأولى لاختيارك الأفضل.
            </p>

            <div class="footer-made">
                صُنع بكل حب وشغف <span>💚</span>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="footer-column">
            <h3>روابط سريعة</h3>

            <a href="{{ url('/') }}">الرئيسية</a>
            <a href="{{ Route::has('gyms.index') ? route('gyms.index') : url('/') }}">استكشف النوادي</a>
            <a href="{{ url('/#about') }}">عن OptiFit</a>
            <a href="{{ url('/#contact') }}">تواصل معنا</a>
        </div>

        <!-- Owners -->
        <div class="footer-column">
            <h3>لأصحاب النوادي</h3>

            <a href="{{ route('owner.gyms.create') }}">إضافة نادي</a>
            <a href="{{ route('login') }}">تسجيل الدخول</a>
        </div>

        <!-- About -->
        <div class="footer-about" id="about">
            <h3>وراء OptiFit</h3>

            <p>
                بدأت OptiFit بفكرة، وكبرت بجهد فريق آمن
                إن الاختيار الأفضل يبدأ بخطوة بسيطة.
            </p>

            <span>تأسست على يد فريق OptiFit</span>
            <span>تأسست عام 2026</span>
        </div>

    </div>

    <!-- Bottom -->
    <div class="footer-bottom">
        <p>© 2026 OptiFit — جميع الحقوق محفوظة</p>
        <span>صُنع لنكون جزءاً من رحلتك 💚</span>
    </div>

</footer>

<style>
/* =========================================
   OPTIFIT FOOTER - COMPLETE RESPONSIVE CSS
========================================= */

.optifit-footer {
    --apx-a: var(--accent, #22c55e);
    --apx-text: var(--text);
    --apx-muted: var(--text-muted);
    --apx-a: var(--accent);

    width: 94%;
    max-width: 1250px;
    margin: 25px auto 0;
    padding: 25px 4% 15px;
    border-radius: 24px;

    background: var(--surface, #111827);
    color: var(--text, #f1f5f9);

    border: 1px solid var(--apx-border);
    border-radius: 24px 24px 0 0;

    direction: rtl;
    box-sizing: border-box;
    overflow: hidden;
}

.optifit-footer *,
.optifit-footer *::before,
.optifit-footer *::after {
    box-sizing: border-box;
}

/* CONTAINER */

.optifit-footer .footer-container {
    width: 100%;
    max-width: 1250px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.15fr 1fr 1fr 1.2fr;
    gap: 35px;
    padding-bottom: 32px;
    align-items: start;
}

/* BRAND */

.optifit-footer .footer-brand {
    min-width: 0;
}

.optifit-footer .footer-logo {
    display: inline-block;
    color: var(--apx-text);
    font-size: 29px;
    font-weight: 900;
    letter-spacing: 1px;
    text-decoration: none;
}

.optifit-footer .footer-logo span {
    color: var(--apx-a);
}

.optifit-footer .footer-tagline {
    color: var(--apx-muted);
    font-size: 14px;
    line-height: 1.9;
    margin: 12px 0 18px;
}

.optifit-footer .footer-made {
    color: var(--apx-muted);
    font-size: 13px;
}

.optifit-footer .footer-made span {
    color: var(--apx-a);
}

/* COLUMNS */

.optifit-footer .footer-column,
.optifit-footer .footer-about {
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 13px;
}

.optifit-footer .footer-column h3,
.optifit-footer .footer-about h3 {
    color: var(--apx-a);
    font-size: 16px;
    font-weight: 900;
    margin: 3px 0 8px;
}

.optifit-footer .footer-column a {
    color: var(--apx-muted);
    font-size: 13px;
    text-decoration: none;
    transition: color .2s, transform .2s;
}

.optifit-footer .footer-column a:hover {
    color: var(--apx-a);
    transform: translateX(-3px);
}

/* ABOUT */

.optifit-footer .footer-about p {
    color: var(--apx-muted);
    font-size: 13px;
    line-height: 2;
    margin: 0 0 5px;
    max-width: 330px;
}

.optifit-footer .footer-about span {
    color: var(--apx-muted);
    font-size: 12px;
}

/* BOTTOM */

.optifit-footer .footer-bottom {
    width: 100%;
    max-width: 1250px;
    margin: 0 auto;
    padding-top: 18px;
    border-top: 1px solid var(--apx-border);

    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.optifit-footer .footer-bottom p,
.optifit-footer .footer-bottom span {
    color: var(--apx-muted);
    font-size: 12px;
    line-height: 1.8;
    margin: 0;
}

.optifit-footer .footer-bottom span {
    color: var(--apx-a);
}

/* TABLET */

@media (max-width: 950px) {
    .optifit-footer {
        padding-inline: 28px;
    }

    .optifit-footer .footer-container {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 32px 40px;
    }
}

/* MOBILE */

@media (max-width: 600px) {
    .optifit-footer {
        margin-top: 25px;
        padding: 30px 20px 18px;
        border-radius: 20px 20px 0 0;
    }

    .optifit-footer .footer-container {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 28px 16px;
        padding-bottom: 25px;
    }

    .optifit-footer .footer-brand {
        grid-column: 1 / -1;
        text-align: center;
    }

    .optifit-footer .footer-column,
    .optifit-footer .footer-about {
        align-items: center;
        text-align: center;
    }

    .optifit-footer .footer-about {
        grid-column: 1 / -1;
    }

    .optifit-footer .footer-about p {
        max-width: 100%;
    }

    .optifit-footer .footer-bottom {
        flex-direction: column;
        text-align: center;
        gap: 8px;
        padding-top: 15px;
    }
}

/* VERY SMALL SCREENS */

@media (max-width: 360px) {
    .optifit-footer {
        padding-inline: 14px;
    }

    .optifit-footer .footer-container {
        gap: 25px 10px;
    }

    .optifit-footer .footer-column h3,
    .optifit-footer .footer-about h3 {
        font-size: 14px;
    }

    .optifit-footer .footer-column a {
        font-size: 12px;
    }
}
</style>
