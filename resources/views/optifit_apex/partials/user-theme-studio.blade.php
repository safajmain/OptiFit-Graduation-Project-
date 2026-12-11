
<button class="theme-backdrop" type="button" data-theme-close aria-label="إغلاق إعدادات المظهر"></button>

<aside class="theme-studio" data-theme-studio role="dialog" aria-modal="true" aria-labelledby="theme-title" aria-hidden="true">

    <div class="studio-handle" aria-hidden="true"></div>

    <div class="studio-head">
        <div>
            <span class="eyebrow">YOUR STYLE, YOUR SPACE</span>
            <h2 id="theme-title">خلّي OptiFit على ذوقك.</h2>
        </div>

        <button class="dialog-close" type="button" data-theme-close aria-label="إغلاق إعدادات المظهر">
            <svg aria-hidden="true">
                <use href="#apx-close"/>
            </svg>
        </button>
    </div>

    <div class="studio-preview">
        <div>
            <span>لونك الحالي</span>
            <strong data-theme-name>ليموني منعش</strong>
            <small>غيّر الأجواء وقت ما تحب، من غير ما يتغيّر أي شيء بحسابك.</small>
        </div>
        <svg aria-hidden="true">
            <use href="#apx-dumbbell"/>
        </svg>
    </div>

    <div class="studio-content">

        <div class="studio-label">
            <strong>أي لون بشبهك اليوم؟</strong>
            <span>14 لون على ذوقك</span>
        </div>

        <div class="theme-grid" role="group" aria-label="اختيار لون واجهة OptiFit">

            @foreach ([
                ['volt','ليموني منعش','#c8ff46','ليموني'],
                ['glacier','سماوي هادئ','#66dfff','سماوي'],
                ['ultraviolet','بنفسجي حالم','#d2a4ff','بنفسجي'],
                ['ember','برتقالي دافئ','#ffab82','برتقالي'],
                ['royal','ذهبي أنيق','#ffdd7b','ذهبي'],
                ['tidal','تركوازي منعش','#63f4e0','تركوازي'],
                ['cobalt','أزرق ملكي','#8eadff','أزرق'],
                ['sakura','وردي ناعم','#ff9bce','وردي'],
                ['crimson','أحمر جريء','#ff6d78','أحمر'],
                ['graphite','فضي كلاسيكي','#e3eaf3','فضي'],
                ['copper','نحاسي دافئ','#f2b881','نحاسي'],
                ['solar','أصفر مشرق','#f8e869','أصفر'],
                ['mint','نعناعي هادئ','#95ffc2','نعناعي'],
                ['fuchsia','فوشيا حيوي','#ff91f5','فوشيا']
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
            title="رجّع اللون الأصلي"
            aria-label="استعادة اللون الافتراضي">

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
            هيك أحلى!
        </button>

    </div>

</aside>
