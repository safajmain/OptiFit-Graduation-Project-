 
<button class="theme-backdrop" type="button" data-theme-close aria-label="إغلاق إعدادات المظهر"></button>

<aside class="theme-studio" data-theme-studio role="dialog" aria-modal="true" aria-labelledby="theme-title" aria-hidden="true">

    <div class="studio-handle" aria-hidden="true"></div>

    <div class="studio-head">
        <div>
            <span class="eyebrow">CUSTOMIZE YOUR EXPERIENCE</span>
            <h2 id="theme-title">خصّص مظهر OptiFit.</h2>
            <p>14 لوناً لتختار الهوية التي تناسب ذوقك.</p>
        </div>

        <button class="dialog-close" type="button" data-theme-close aria-label="إغلاق إعدادات المظهر">
            <svg aria-hidden="true">
                <use href="#apx-close"/>
            </svg>
        </button>
    </div>

    <div class="studio-preview">
        <div>
            <span>الثيم الحالي</span>
            <strong data-theme-name>أخضر كهربائي</strong>
            <small>تغيير بصري لا يعدّل بيانات حسابك.</small>
        </div>
        <svg aria-hidden="true">
            <use href="#apx-dumbbell"/>
        </svg>
    </div>

    <div class="studio-content">

        <div class="studio-label">
            <strong>اختر لونك المفضل</strong>
            <span>14 COLORS</span>
        </div>

        <div class="theme-grid" role="group" aria-label="اختيار ثيم الواجهة">

            @foreach ([
                ['volt','أخضر ليموني','#c8ff46','ليموني'],
                ['glacier','أزرق سماوي','#66dfff','سماوي'],
                ['ultraviolet','بنفسجي','#d2a4ff','بنفسجي'],
                ['ember','برتقالي','#ffab82','برتقالي'],
                ['royal','ذهبي','#ffdd7b','ذهبي'],
                ['tidal','تركوازي','#63f4e0','تركوازي'],
                ['cobalt','أزرق ملكي','#8eadff','أزرق'],
                ['sakura','وردي','#ff9bce','وردي'],
                ['crimson','أحمر','#ff6d78','أحمر'],
                ['graphite','فضي','#e3eaf3','فضي'],
                ['copper','نحاسي','#f2b881','نحاسي'],
                ['solar','أصفر','#f8e869','أصفر'],
                ['mint','أخضر نعناعي','#95ffc2','نعناعي'],
                ['fuchsia','فوشيا','#ff91f5','فوشيا']
            ] as [$id,$label,$color,$short])

                <button
                    type="button"
                    class="theme-swatch {{ $id === 'volt' ? 'is-selected' : '' }}"
                    data-theme="{{ $id }}"
                    data-theme-label="{{ $label }}"
                    style="--swatch:{{ $color }}"
                    aria-pressed="{{ $id === 'volt' ? 'true' : 'false' }}"
                    aria-label="{{ $label }}">

                    <i></i>
                    <span>{{ $short }}</span>
                </button>

            @endforeach

        </div>
    </div>

    <div class="studio-footer">

        <button
            class="reset-theme"
            type="button"
            data-theme-reset
            title="استعادة الثيم الافتراضي"
            aria-label="استعادة الثيم الافتراضي">

            <svg viewBox="0 0 24 24"
                 width="21"
                 height="21"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                <path d="M3 3v5h5"/>
            </svg>

        </button>

        <button class="primary-button" type="button" data-theme-close>
            تم
        </button>

    </div>

</aside>
