 
<footer class="optifit-footer">

    <div class="footer-container">

        <!-- Brand -->
        <div class="footer-brand">
            <a href="{{ route('dashboard') }}" class="footer-logo">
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

            <a href="{{ route('dashboard') }}">الرئيسية</a>
            <a href="{{ route('gyms.index') }}">استكشف النوادي</a>
            <a href="#about">عن OptiFit</a>
            <a href="#contact">تواصل معنا</a>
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
/* =================================
   OPTIFIT RESPONSIVE DYNAMIC FOOTER
================================= */
.optifit-footer {
    width: 100%;
    margin: 0 !important;
    padding: 20px 5% 15px !important;
    background: var(--surface) !important;
    color: var(--text) !important;
    border-top: 1px solid var(--border) !important;
    direction: rtl;
    box-sizing: border-box;
}

.optifit-footer * {
    box-sizing: border-box;
}

.footer-container {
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

.footer-brand {
    min-width: 0;
}

.footer-logo {
    display: inline-block;
    color: var(--apx-text);
    font-size: 29px;
    font-weight: 900;
    letter-spacing: 1px;
}

.footer-logo span {
    color: var(--apx-a);
}

.footer-tagline {
    color: var(--apx-muted);
    font-size: 14px;
    line-height: 1.9;
    margin: 12px 0 18px;
}

.footer-made {
    color: var(--apx-muted);
    font-size: 13px;
}

.footer-made span {
    color: var(--apx-a);
}

/* COLUMNS */

.footer-column,
.footer-about {
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 13px;
}

.footer-column h3,
.footer-about h3 {
    color: var(--apx-a);
    font-size: 16px;
    font-weight: 900;
    margin: 3px 0 8px;
}

.footer-column a {
    color: var(--apx-muted);
    font-size: 13px;
    transition: color .2s, transform .2s;
}

.footer-column a:hover {
    color: var(--apx-a);
    transform: translateX(-3px);
}

/* ABOUT */

.footer-about p {
    color: var(--apx-muted);
    font-size: 13px;
    line-height: 2;
    margin: 0 0 5px;
    max-width: 330px;
}

.footer-about span {
    color: var(--apx-muted);
    font-size: 12px;
}

/* BOTTOM */

.footer-bottom {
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

.footer-bottom p,
.footer-bottom span {
    color: var(--apx-muted);
    font-size: 12px;
    line-height: 1.8;
    margin: 0;
}

.footer-bottom span {
    color: var(--apx-a);
}

/* TABLET */

@media (max-width: 950px) {
    .optifit-footer {
        padding-inline: 28px;
    }

    .footer-container {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 32px 40px;
    }
}

/* MOBILE */

@media (max-width: 600px) {
    .optifit-footer {
        padding: 30px 20px 18px;
    }

    .footer-container {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 28px 16px;
        padding-bottom: 25px;
    }

    .footer-brand {
        grid-column: 1 / -1;
        text-align: center;
    }

    .footer-column,
    .footer-about {
        align-items: center;
        text-align: center;
    }

    .footer-about {
        grid-column: 1 / -1;
    }

    .footer-about p {
        max-width: 100%;
    }

    .footer-bottom {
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

    .footer-container {
        gap: 25px 10px;
    }

    .footer-column h3,
    .footer-about h3 {
        font-size: 14px;
    }

    .footer-column a {
        font-size: 12px;
    }
}
</style>
