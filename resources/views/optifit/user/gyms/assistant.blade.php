
@extends('layouts.optifit-user')

@section('title', 'توصيات OptiFit الذكية')
@section('eyebrow', 'USER / SMART MATCH')
 
@section('content')

<style>
 
<style>
   
.smart-recommendation {
    padding: 26px;
    margin: 22px 0;
    border: 2px solid var(--apx-a) !important;
    border-radius: 20px;
    background: linear-gradient(
        135deg,
        var(--apx-surface),
        var(--apx-alt)
    );
    color: var(--apx-text);
    box-shadow: 0 0 0 2px color-mix(
        in srgb, var(--apx-a) 12%, transparent
    );border: 1px solid var(--apx-border);

      border-radius: 16px;
              border: 1px solid var(--apx-border);

}


    /* بوكسات أفضل بديلين */
    .smart-alternative-card {
        padding: 20px;
        border-radius: 16px;
        background: linear-gradient(
            135deg,
            var(--apx-surface),
            var(--apx-alt)
        );
        border: 1px solid var(--apx-border);
        color: var(--apx-text);
        transition: background .35s, border-color .35s;
    }

    /* العناوين والنصوص */
    .smart-recommendation h2,
    .smart-recommendation h3,
    .smart-recommendation p,
    .smart-recommendation li,
    .smart-alternative-card h3,
    .smart-alternative-card p,
    .smart-alternative-card li {
        color: var(--apx-text);
    }

    .smart-recommendation h2 {
        margin: 12px 0;
        font-size: clamp(1.5rem, 3vw, 2.2rem);
    }

    .smart-alternative-card h3 {
        margin: 8px 0;
    }

    .smart-recommendation p {
        line-height: 1.9;
    }

    /* أسباب التوصية */
    .smart-reasons {
        margin: 16px 0;
        padding-inline-start: 24px;
        line-height: 2;
    }

    .smart-alternative-card ul {
        padding-inline-start: 22px;
        line-height: 1.9;
    }
/* توحيد إطار النادي الأنسب مع بوكسات البدائل */
section.smart-recommendation {
    border: 1px solid var(--apx-border) !important;
    outline: none !important;
    box-shadow: none !important;
    border-radius: 16px !important;
}
    /* السعر */
    .smart-price {
        font-weight: bold;
        color: var(--apx-a);
        margin: 12px 0;
    }

    /* عنوان التوصية */
    .smart-recommendation .apx-eyebrow,
    .smart-alternative-card .apx-eyebrow {
        color: var(--apx-a);
    }

    /* قسم البدائل */
    .smart-alternatives {
        margin-top: 28px;
    }

    .smart-alternatives h2 {
        margin-bottom: 16px;
    }

    /* الأزرار */
    .smart-alternative-card .apx-primary,
    .smart-recommendation .apx-primary {
        display: inline-flex;
        margin-top: 14px;
    }

    .smart-recommendation {
    direction: rtl !important;
    text-align: right !important;
    padding: 26px 32px !important;
    box-sizing: border-box !important;
}

.smart-recommendation h2,
.smart-recommendation h3,
.smart-recommendation p,
.smart-recommendation ul {
    text-align: right !important;
    margin-right: 0 !important;
}

.smart-recommendation .smart-reasons {
    padding-right: 24px !important;
    padding-left: 0 !important;
}

@media (max-width: 600px) {
    .smart-recommendation {
        padding: 18px !important;
    }
}
</style>

</style>

<section class="apx-page-hero">
    <div>
        <span class="apx-eyebrow">
            SMART MATCH / PERSONALIZED FOR YOU
        </span>

        <h1>اكتشف النادي <em>الأنسب إلك.</em></h1>

 
    </div>

    <a class="apx-secondary"
        href="{{ route('user.personal') }}">
        تحديث تفضيلاتي
    </a>
</section>

<div class="apx-stat-strip">
    <article class="apx-mini-stat">
        <strong>{{ $activityNames->count() }}</strong>
        <span>أنشطة مفضلة</span>
    </article>

    <article class="apx-mini-stat">
        <strong>{{ $facilityNames->count() }}</strong>
        <span>مرافق مفضلة</span>
    </article>

    <article class="apx-mini-stat">
        <strong>
            {{ $preference?->max_budget !== null
                ? number_format($preference->max_budget, 0) . ' د.أ'
                : '—' }}
        </strong>
        <span>ميزانيتك</span>
    </article>

    <article class="apx-mini-stat">
        <strong>{{ $comparisonGyms->count() }}</strong>
        <span>نوادي تم تقييمها </span>
    </article>
</div>

@if (!$hasPreferences)

<section class="apx-panel apx-empty">
    <h2>خلينا نتعرف على تفضيلاتك أولًا</h2>

    <p>
        حددي أنشطتك ومرافقك المفضلة وميزانيتك
        حتى نقدر نرشحلك النادي الأنسب.
    </p>

    <a class="apx-primary"
        href="{{ route('user.personal') }}">
        تحديد تفضيلاتي
    </a>
</section>

@elseif ($comparisonGyms->isEmpty())

<section class="apx-panel apx-empty">
    <h2>ما فينوادي معتمدة  للمقارنة حاليًا</h2>

    <p>
        ما فينوادي معتمدة  متاحة لمقارنتها مع تفضيلاتك الآن.
    </p>

    <a class="apx-primary"
        href="{{ route('user.personal') }}">
        تعديل التفضيلات
    </a>
</section>

@else

@php
$bestGym = $recommendations->first();
$alternatives = $recommendations->skip(1)->take(2);
@endphp

@if ($bestGym)
<section class="smart-recommendation">

    <span class="apx-eyebrow">
        🏆 #1 OPTIFIT TOP RECOMMENDATION
    </span>

    <h2>النادي الأنسب إلك</h2>

    <img src="{{ $bestGym->primaryImageUrl() }}" alt="صورة {{ $bestGym->gym_name }}" onerror="this.onerror=null;this.src='{{ asset('assets/gym-card.webp') }}'" loading="lazy" style="width:100%;max-height:320px;aspect-ratio:16/9;object-fit:cover;border-radius:16px;margin-bottom:18px">

    <h2>{{ $bestGym->gym_name }}</h2>

    <p>
        {{ $bestGym->city }}
        @if ($bestGym->area)
        · {{ $bestGym->area }}
        @endif
    </p>

    <p>
        هذا النادي حصل على أعلى نقاط توافق بين
        النوادي التي استوفت شروطك الإلزامية.
    </p>

    <div class="smart-price">
        {{ $bestGym->memberships_min_price_jod !== null
                ? number_format($bestGym->memberships_min_price_jod, 2) . ' د.أ'
                : 'السعر غير محدد' }}
    </div>

    <p>
        نقاط التوافق:
        <strong>
            {{ $bestGym->match_score !== null
                ? number_format($bestGym->match_score, 2) . ' / 100'
                : 'غير متاح' }}
        </strong>
        @if ($bestGym->match_coverage !== null)
        <span>· تغطية البيانات {{ number_format($bestGym->match_coverage, 0) }}%</span>
        @endif
    </p>

    <h3>✨ ليش اخترنالك هذا النادي؟</h3>

    @if (!empty($bestGym->match_reasons))
    <ul class="smart-reasons">
        @foreach ($bestGym->match_reasons as $reason)
        <li>{{ $reason }}</li>
        @endforeach
    </ul>
    @else
    <p>هذا النادي حقق أعلى نتيجة في التقييم الحالي.</p>
    @endif

    <a class="apx-primary"
        href="{{ route('gyms.show', $bestGym) }}">
        اكتشف تفاصيل النادي
    </a>

</section>
@else
<section class="apx-panel apx-empty">
    <h2>ما في نادي استوفى شروطك الإلزامية</h2>
    <p>تم تقييم كل النوادي المعتمدة، لكن ما في نتيجة مؤهلة حالياً. عدّل تفضيلاتك وحاول مرة ثانية.</p>
    <a class="apx-primary"
        href="{{ route('user.personal') }}">
        تعديل التفضيلات
    </a>
</section>
@endif

@if ($alternatives->isNotEmpty())

<section class="smart-alternatives">

    <h2>✨ أفضل بديلين إلك</h2>

    <p>
        تمت مقارنة كل النوادي المعتمدة؛ هاي أفضل نتيجتين مؤهلتين بعد النادي الأنسب، ومرتبتين حسب نقاط التوافق.
    </p>

    <div class="apx-cards">

        @foreach ($alternatives as $gym)

        <article class="smart-alternative-card">

            <img src="{{ $gym->primaryImageUrl() }}" alt="صورة {{ $gym->gym_name }}" onerror="this.onerror=null;this.src='{{ asset('assets/gym-card.webp') }}'" loading="lazy" style="width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:12px;margin-bottom:12px">

            <span class="apx-eyebrow">
                الترتيب #{{ $loop->iteration + 1 }}
            </span>

            <h3>{{ $gym->gym_name }}</h3>

            <p>
                {{ $gym->city }}
                @if ($gym->area)
                · {{ $gym->area }}
                @endif
            </p>

            <p class="smart-price">
                {{ $gym->memberships_min_price_jod !== null
                    ? number_format($gym->memberships_min_price_jod, 2) . ' د.أ'
                    : 'السعر غير محدد' }}
            </p>

            <p>
                نقاط التوافق:
                <strong>
                    {{ $gym->match_score !== null
                        ? number_format($gym->match_score, 2) . ' / 100'
                        : 'غير متاح' }}
                </strong>
                @if ($gym->match_coverage !== null)
                <span>· تغطية البيانات {{ number_format($gym->match_coverage, 0) }}%</span>
                @endif
            </p>

            @if (!empty($gym->match_reasons))
            <ul>
                @foreach ($gym->match_reasons as $reason)
                <li>{{ $reason }}</li>
                @endforeach
            </ul>
            @endif

            <a class="apx-primary"
                href="{{ route('gyms.show', $gym) }}">
                عرض تفاصيل النادي
            </a>

        </article>

        @endforeach

    </div>

</section>

@endif

@endif

@endsection
