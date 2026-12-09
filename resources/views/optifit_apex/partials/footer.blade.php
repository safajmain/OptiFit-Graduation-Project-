```blade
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
.optifit-footer {
    width: 100%;
    background: #101812;
    color: #fff;
    padding: 55px 6% 20px;
    direction: rtl;
    font-family: 'Tajawal', sans-serif;
    border-top: 1px solid rgba(183, 243, 107, .12);
}

.footer-container {
    max-width: 1450px;
    margin: auto;
    display: grid;
    grid-template-columns: 1.3fr 1fr 1fr 1.5fr;
    gap: 45px;
    padding-bottom: 42px;
}

.footer-logo {
    display: inline-block;
    color: #fff;
    font-size: 30px;
    font-weight: 900;
    letter-spacing: 1px;
    text-decoration: none;
}

.footer-logo span {
    color: #b7f36b;
}

.footer-tagline {
    color: #aab6a8;
    font-size: 14px;
    margin: 10px 0 22px;
}

.footer-made {
    color: #dce5d8;
    font-size: 13px;
}

.footer-made span {
    color: #b7f36b;
}

.footer-column,
.footer-about {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 13px;
}

.footer-column h3,
.footer-about h3 {
    color: #b7f36b;
    font-size: 16px;
    font-weight: 800;
    margin: 4px 0 8px;
}

.footer-column a {
    color: #aab6a8;
    font-size: 13px;
    text-decoration: none;
    transition: .2s ease;
}

.footer-column a:hover {
    color: #b7f36b;
    transform: translateX(-3px);
}

.footer-about p {
    color: #aab6a8;
    font-size: 13px;
    line-height: 2;
    margin: 0;
    max-width: 330px;
}

.footer-about span {
    color: #829080;
    font-size: 12px;
}

.footer-bottom {
    max-width: 1450px;
    margin: auto;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,.09);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.footer-bottom p,
.footer-bottom span {
    color: #829080;
    font-size: 12px;
    margin: 0;
}

.footer-bottom span {
    color: #b7f36b;
}

@media (max-width: 950px) {
    .footer-container {
        grid-template-columns: repeat(2, 1fr);
        gap: 35px;
    }
}

@media (max-width: 550px) {
    .optifit-footer {
        padding: 38px 22px 20px;
    }

    .footer-container {
        grid-template-columns: 1fr 1fr;
        gap: 30px 20px;
    }

    .footer-brand,
    .footer-about {
        grid-column: 1 / -1;
    }

    .footer-bottom {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }
}
</style>
