<button class="apx-theme-backdrop"
    type="button"
    data-apx-theme-close
    aria-label="إغلاق إعدادات المظهر">
</button>

<aside class="apx-theme-studio"
    data-apx-theme-studio
    role="dialog"
    aria-modal="true"
    aria-labelledby="apx-theme-title"
    aria-hidden="true">

    <div class="apx-studio-handle" aria-hidden="true"></div>

    <div class="apx-studio-head">
        <div>
            <h2 id="apx-theme-title">اختر لون الواجهة</h2>
            <p>اختر اللون المفضل لديك.</p>
        </div>

        <button class="apx-icon-button"
            type="button"
            data-apx-theme-close
            aria-label="إغلاق إعدادات المظهر">

            <svg><use href="#apx-close"/></svg>

        </button>
    </div>

    <div class="apx-studio-preview">
        <div>
            <span>اللون الحالي</span>
            <strong data-apx-theme-name>أخضر</strong>
        </div>

        <svg><use href="#apx-dumbbell"/></svg>
    </div>

    <div class="apx-studio-content">

        <div class="apx-studio-label">
            <strong>الألوان المتاحة</strong>
        </div>

        <div class="apx-theme-grid"
            role="group"
            aria-label="اختيار لون الواجهة">
<style>
    .apx-theme-swatch[data-apx-theme="volt"] { --swatch: #c8ff46; }
    .apx-theme-swatch[data-apx-theme="glacier"] { --swatch: #66dfff; }
    .apx-theme-swatch[data-apx-theme="ultraviolet"] { --swatch: #d2a4ff; }
    .apx-theme-swatch[data-apx-theme="ember"] { --swatch: #ffab82; }
    .apx-theme-swatch[data-apx-theme="royal"] { --swatch: #ffdd7b; }
    .apx-theme-swatch[data-apx-theme="tidal"] { --swatch: #63f4e0; }
    .apx-theme-swatch[data-apx-theme="cobalt"] { --swatch: #8eadff; }
    .apx-theme-swatch[data-apx-theme="sakura"] { --swatch: #ff9bce; }
    .apx-theme-swatch[data-apx-theme="crimson"] { --swatch: #ff6d78; }
    .apx-theme-swatch[data-apx-theme="graphite"] { --swatch: #e3eaf3; }
    .apx-theme-swatch[data-apx-theme="copper"] { --swatch: #f2b881; }
    .apx-theme-swatch[data-apx-theme="solar"] { --swatch: #f8e869; }
    .apx-theme-swatch[data-apx-theme="mint"] { --swatch: #95ffc2; }
    .apx-theme-swatch[data-apx-theme="fuchsia"] { --swatch: #ff91f5; }
</style>
            @foreach ([
                ['volt','أخضر','#c8ff46'],
                ['glacier','سماوي','#66dfff'],
                ['ultraviolet','بنفسجي','#d2a4ff'],
                ['ember','برتقالي','#ffab82'],
                ['royal','ذهبي','#ffdd7b'],
                ['tidal','تركواز','#63f4e0'],
                ['cobalt','أزرق','#8eadff'],
                ['sakura','وردي','#ff9bce'],
                ['crimson','أحمر','#ff6d78'],
                ['graphite','فضي','#e3eaf3'],
                ['copper','نحاسي','#f2b881'],
                ['solar','أصفر','#f8e869'],
                ['mint','نعناعي','#95ffc2'],
                ['fuchsia','فوشي','#ff91f5']
            ] as [$id,$label,$color])

                <button type="button"
                    class="apx-theme-swatch @if($id === 'volt') is-selected @endif"
                    data-apx-theme="{{ $id }}"
                    data-apx-theme-label="{{ $label }}"
                     aria-pressed="{{ $id === 'volt' ? 'true' : 'false' }}">

                    <i></i>
                    <span>{{ $label }}</span>

                </button>

            @endforeach

        </div>
    </div>

    <div class="apx-studio-footer">

        <button class="apx-reset-theme"
            type="button"
            data-apx-theme-reset
            title="اللون الأساسي"
            aria-label="استعادة اللون الأساسي">

            <svg width="22" height="22"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round">

                <path d="M3 12a9 9 0 1 1 9 9"/>
                <path d="M3 4v8h8"/>

            </svg>

        </button>

        <button class="apx-primary"
            type="button"
            data-apx-theme-close>
            تم
        </button>

    </div>

</aside>