@php($editing = $gym->exists)

@extends('layouts.optifit-apex')

@section('title', ($editing ? 'تعديل '.$gym->gym_name : 'اضافه نادي').' | OptiFit')

@section('eyebrow', '')

@section('page-heading', $editing ? $gym->gym_name : 'أضافة نادي')

@section('actions')
    <a class="apx-secondary" href="{{ route('owner.gyms.index') }}">
        كل النوادي
    </a>
@endsection

@section('content')

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
    .gym-location-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        align-items: start;
        width: 100%;
    }

    #gym-edit-map {
        width: 100%;
        height: 320px;
        min-height: 320px;
        border-radius: 12px;
        z-index: 1;
    }

    .gym-location-grid textarea,
#gym-edit-map {
    height: 320px;
    min-height: 320px;
    width: 100%;
    border-radius: 12px;
}
    @media (max-width: 768px) {
        .gym-location-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="apx-page-hero">
    <div>
        <h1>{{ $editing ? 'تعديل بيانات النادي' : 'إضافة نادي جديد' }}</h1>
    </div>

    @if($editing)
        <span class="apx-status-chip {{ $gym->verification_status }}">
            {{ [
                'pending' => 'قيد المراجعة',
                'approved' => 'معتمد',
                'rejected' => 'مرفوض'
            ][$gym->verification_status] ?? $gym->verification_status }}
        </span>
    @endif
</section>

@if($editing)
    <a class="apx-secondary apx-owner-return-link" href="{{ route('owner.gyms.index') }}">
        <svg aria-hidden="true"><use href="#apx-arrow" /></svg>
        العودة إلى قائمة النوادي
    </a>
@endif

<section class="apx-panel">
    <header class="apx-panel-head">
        <div>
            <h2>البيانات الأساسية</h2>
        </div>
    </header>

    <form class="apx-panel-body"
        method="POST"
        action="{{ $editing ? route('owner.gyms.update', $gym) : route('owner.gyms.store') }}"
        enctype="multipart/form-data"
        data-apx-submit>

        @csrf

        @if($editing)
            @method('PUT')
        @endif

        <div class="apx-grid-2">
            <div class="apx-field apx-span-all @error('gym_name') has-error @enderror">
                <label for="gym_name">اسم النادي</label>
                <input
                    id="gym_name"
                    name="gym_name"
                    required
                    maxlength="255"
                    value="{{ old('gym_name', $gym->gym_name) }}">
                @error('gym_name')
                    <p class="apx-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="apx-field">
                <label for="city">المدينة</label>
                <input
                    id="city"
                    name="city"
                    required
                    maxlength="100"
                    value="{{ old('city', $gym->city) }}">
                @error('city')
                    <p class="apx-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="apx-field">
                <label for="area">المنطقة</label>
                <input
                    id="area"
                    name="area"
                    maxlength="100"
                    value="{{ old('area', $gym->area) }}">
                @error('area')
                    <p class="apx-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="apx-field apx-span-all">
                <label for="address">العنوان التفصيلي</label>
                <input
                    id="address"
                    name="address"
                    required
                    maxlength="255"
                    value="{{ old('address', $gym->address) }}">
                @error('address')
                    <p class="apx-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="apx-field">
                <label for="phone">الهاتف</label>
                <input
                    id="phone"
                    name="phone"
                    type="tel"
                    maxlength="30"
                    dir="ltr"
                    value="{{ old('phone', $gym->phone) }}">
                @error('phone')
                    <p class="apx-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="apx-field">
                <label for="website_url">الموقع الإلكتروني</label>
                <input
                    id="website_url"
                    name="website_url"
                    type="url"
                    dir="ltr"
                    value="{{ old('website_url', $gym->website_url) }}">
                @error('website_url')
                    <p class="apx-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- الإحداثيات مخفية ويتم تعبئتها من الخريطة --}}
        <input
            type="hidden"
            id="latitude"
            name="latitude"
            value="{{ old('latitude', $gym->latitude) }}">

        <input
            type="hidden"
            id="longitude"
            name="longitude"
            value="{{ old('longitude', $gym->longitude) }}">

        {{-- الوصف والخريطة بجانب بعض --}}
        <div class="gym-location-grid" style="margin-top: 20px;">

            <div class="apx-field">
                <label for="description">وصف النادي</label>
                <textarea
                    id="description"
                    name="description"
                    maxlength="2000">{{ old('description', $gym->description) }}</textarea>
                @error('description')
                    <p class="apx-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="apx-field">
                <label for="gym-edit-map">حدد موقع النادي على الخريطة</label>

                <div id="gym-edit-map"></div>

                <button
                    type="button"
                    id="gym-edit-use-location"
                    class="apx-secondary"
                    style="margin-top: 12px;">
                    استخدام موقعي الحالي
                </button>

                <p class="apx-help" id="gym-edit-coordinates">
                    اضغط على الخريطة لتحديد موقع النادي.
                </p>

                <p class="apx-error" id="gym-edit-map-error"></p>
                @error('latitude')
                    <p class="apx-error">{{ $message }}</p>
                @enderror
                @error('longitude')
                    <p class="apx-error">{{ $message }}</p>
                @enderror
            </div>

        </div>

        @if(!$editing)
            <div class="apx-field" style="margin-top: 24px">
                <h3>الوثائق الرسمية للتحقق من النادي</h3>
                <p class="apx-help">
                    يرجى رفع الوثائق الرسمية الثلاثة لإثبات تسجيل النادي.
                    الملفات خاصة وتُستخدم للمراجعة من قِبل الإدارة فقط.
                    الصيغ المقبولة: PDF أو JPG أو PNG، والحد الأقصى 5MB لكل ملف.
                </p>
            </div>

            <div class="apx-grid-2">
                <div class="apx-field @error('profession_license') has-error @enderror">
                    <label for="profession_license">رخصة المهن *</label>
                    <input
                        id="profession_license"
                        name="profession_license"
                        type="file"
                        accept=".pdf,.jpg,.jpeg,.png"
                        required>
                    @error('profession_license')
                        <p class="apx-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="apx-field @error('establishment_certificate') has-error @enderror">
                    <label for="establishment_certificate">شهادة تسجيل المنشأة *</label>
                    <input
                        id="establishment_certificate"
                        name="establishment_certificate"
                        type="file"
                        accept=".pdf,.jpg,.jpeg,.png"
                        required>
                    @error('establishment_certificate')
                        <p class="apx-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="apx-field @error('commercial_registration') has-error @enderror">
                    <label for="commercial_registration">السجل التجاري *</label>
                    <input
                        id="commercial_registration"
                        name="commercial_registration"
                        type="file"
                        accept=".pdf,.jpg,.jpeg,.png"
                        required>
                    @error('commercial_registration')
                        <p class="apx-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        @endif

        <div class="apx-form-actions">
            <button class="apx-primary" type="submit">
                <span data-submit-label>
                    {{ $editing ? 'حفظ التعديلات' : 'إنشاء النادي' }}
                </span>
                <svg>
                    <use href="#apx-check" />
                </svg>
            </button>
        </div>
    </form>
</section>

@if($editing)

<div class="apx-grid-2" style="margin-top: 18px">

    {{-- المرافق --}}
    <section class="apx-panel">
        <header class="apx-panel-head">
            <div>
                <h2>المرافق</h2>
                <p>اختر كل المرافق المتاحة فعليًا.</p>
            </div>
        </header>

        <form class="apx-panel-body"
            method="POST"
            action="{{ route('owner.gyms.facilities.update', $gym) }}">
            @csrf
            @method('PUT')

            <div class="apx-check-grid">
                @foreach($facilities as $facility)
                    <div class="apx-check-option">
                        <input
                            id="facility-{{ $facility->facility_id }}"
                            name="facilities[]"
                            type="checkbox"
                            value="{{ $facility->facility_id }}"
                            @checked($gym->facilities->contains('facility_id', $facility->facility_id))>

                        <label for="facility-{{ $facility->facility_id }}">
                            <svg>
                                <use href="#apx-check" />
                            </svg>
                            {{ $facility->facility_name }}
                        </label>
                    </div>
                @endforeach
            </div>

            <div class="apx-form-actions">
                <button class="apx-primary" type="submit">حفظ المرافق</button>
            </div>
        </form>
    </section>

    {{-- الأنشطة --}}
    <section class="apx-panel">
        <header class="apx-panel-head">
            <div>
                <h2>الأنشطة</h2>
                <p>الأنشطة التي يقدمها النادي.</p>
            </div>
        </header>

        <form class="apx-panel-body"
            method="POST"
            action="{{ route('owner.gyms.activities.update', $gym) }}">
            @csrf
            @method('PUT')

            <div class="apx-check-grid">
                @foreach($activities as $activity)
                    <div class="apx-check-option">
                        <input
                            id="activity-{{ $activity->activity_id }}"
                            name="activities[]"
                            type="checkbox"
                            value="{{ $activity->activity_id }}"
                            @checked($gym->activities->contains('activity_id', $activity->activity_id))>

                        <label for="activity-{{ $activity->activity_id }}">
                            <svg>
                                <use href="#apx-dumbbell" />
                            </svg>
                            {{ $activity->activity_name }}
                        </label>
                    </div>
                @endforeach
            </div>

            <div class="apx-form-actions">
                <button class="apx-primary" type="submit">حفظ الأنشطة</button>
            </div>
        </form>
    </section>

</div>

{{-- الاشتراكات والأسعار --}}
<section class="apx-panel">
    <header class="apx-panel-head">
        <div>
            <h2>الاشتراكات والأسعار</h2>
            <p>إضافة نفس المدة مرة أخرى يحدّث سعرها.</p>
        </div>
    </header>

    <div class="apx-panel-body">
        <form method="POST" action="{{ route('owner.gyms.memberships.store', $gym) }}">
            @csrf

            <div class="apx-grid-2">
                <div class="apx-field">
                    <label for="duration_months">المدة بالأشهر</label>
                    <input
                        id="duration_months"
                        name="duration_months"
                        type="number"
                        min="1"
                        max="36"
                        required>
                </div>

                <div class="apx-field">
                    <label for="price_jod">السعر بالدينار</label>
                    <input
                        id="price_jod"
                        name="price_jod"
                        type="number"
                        min="0"
                        max="999999.99"
                        step="0.01"
                        required>
                </div>
            </div>

            <div class="apx-form-actions">
                <button class="apx-primary" type="submit">
                    <svg>
                        <use href="#apx-plus" />
                    </svg>
                    حفظ الاشتراك
                </button>
            </div>
        </form>

        @if($gym->memberships->isNotEmpty())
            <div class="apx-table-wrap">
                <table class="apx-table">
                    <thead>
                        <tr>
                            <th>المدة</th>
                            <th>السعر</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($gym->memberships->sortBy('duration_months') as $membership)
                            <tr>
                                <td>{{ $membership->duration_months }} شهر</td>
                                <td>{{ number_format($membership->price_jod, 2) }} د.أ</td>
                                <td>
                                    <form
                                        method="POST"
                                        action="{{ route('owner.gyms.memberships.destroy', [$gym, $membership]) }}"
                                        data-confirm="حذف هذا الاشتراك؟">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="apx-icon-danger"
                                            type="submit"
                                            aria-label="حذف اشتراك {{ $membership->duration_months }} أشهر">
                                            <svg>
                                                <use href="#apx-trash" />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>

{{-- ساعات العمل --}}
<section class="apx-panel">
    <header class="apx-panel-head">
        <div>
            <h2>ساعات العمل</h2>
            <p>أضف فترة مستقلة لكل يوم.</p>
        </div>
    </header>

    <div class="apx-panel-body">
        <form method="POST" action="{{ route('owner.gyms.hours.store', $gym) }}">
            @csrf

            <div class="apx-grid-3">
                <div class="apx-field">
                    <label for="day_of_week">اليوم</label>
                    <select id="day_of_week" name="day_of_week">
                        @foreach([
                            'Sunday' => 'الأحد',
                            'Monday' => 'الاثنين',
                            'Tuesday' => 'الثلاثاء',
                            'Wednesday' => 'الأربعاء',
                            'Thursday' => 'الخميس',
                            'Friday' => 'الجمعة',
                            'Saturday' => 'السبت'
                        ] as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="apx-field">
                    <label for="open_time">الفتح</label>
                    <input id="open_time" name="open_time" type="time" required>
                </div>

                <div class="apx-field">
                    <label for="close_time">الإغلاق</label>
                    <input id="close_time" name="close_time" type="time" required>
                </div>
            </div>

            <div class="apx-form-actions">
                <button class="apx-primary" type="submit">إضافة الفترة</button>
            </div>
        </form>

        @if($gym->workingHours->isNotEmpty())
            <div class="apx-table-wrap">
                <table class="apx-table">
                    <thead>
                        <tr>
                            <th>اليوم</th>
                            <th>من</th>
                            <th>إلى</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($gym->workingHours as $hour)
                            <tr>
                                <td>
                                    {{
                                        [
                                            'Sunday' => 'الأحد',
                                            'Monday' => 'الاثنين',
                                            'Tuesday' => 'الثلاثاء',
                                            'Wednesday' => 'الأربعاء',
                                            'Thursday' => 'الخميس',
                                            'Friday' => 'الجمعة',
                                            'Saturday' => 'السبت'
                                        ][$hour->day_of_week] ?? $hour->day_of_week
                                    }}
                                </td>
                                <td dir="ltr">{{ substr($hour->open_time, 0, 5) }}</td>
                                <td dir="ltr">{{ substr($hour->close_time, 0, 5) }}</td>
                                <td>
                                    <form
                                        method="POST"
                                        action="{{ route('owner.gyms.hours.destroy', [$gym, $hour]) }}"
                                        data-confirm="حذف فترة العمل؟">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="apx-icon-danger"
                                            type="submit"
                                            aria-label="حذف فترة العمل">
                                            <svg>
                                                <use href="#apx-trash" />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>

{{-- صور النادي --}}
<section class="apx-panel">
    <header class="apx-panel-head">
        <div>
            <h2>صور النادي</h2>
            <p>JPG أو PNG أو WebP، بحد أقصى 4MB للصورة.</p>
        </div>
    </header>

    <div class="apx-panel-body">
        <form
            method="POST"
            action="{{ route('owner.gyms.images.store', $gym) }}"
            enctype="multipart/form-data">
            @csrf

            <div class="apx-field">
                <label for="image">اختر صورة</label>
                <input
                    id="image"
                    name="image"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    required>
            </div>

            <div class="apx-form-actions">
                <button class="apx-primary" type="submit">
                    <svg>
                        <use href="#apx-upload" />
                    </svg>
                    رفع الصورة
                </button>
            </div>
        </form>

        @if($gym->images->isNotEmpty())
            <div class="apx-image-grid">
                @foreach($gym->images as $image)
                    <article class="apx-image-card">
                        <img
                            src="{{ $image->url }}"
                            alt="صورة {{ $gym->gym_name }}"
                            onerror="this.onerror=null;this.src='{{ asset('assets/gym-card.webp') }}'"
                            loading="lazy">

                        <form
                            method="POST"
                            action="{{ route('owner.gyms.images.destroy', [$gym, $image]) }}"
                            data-confirm="حذف هذه الصورة؟">
                            @csrf
                            @method('DELETE')

                            <button type="submit" aria-label="حذف الصورة">
                                <svg>
                                    <use href="#apx-trash" />
                                </svg>
                            </button>
                        </form>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- حذف النادي --}}
<section class="apx-panel apx-danger-zone">
    <header class="apx-panel-head">
        <div>
            <h2>حذف النادي</h2>
            <p>يحذف النادي وملحقاته نهائيًا. يتطلب كلمة المرور واسم النادي.</p>
        </div>
    </header>

    <form
        class="apx-panel-body"
        method="POST"
        action="{{ route('owner.gyms.destroy', $gym) }}"
        data-confirm="هذا الحذف نهائي. هل تريد المتابعة؟">
        @csrf
        @method('DELETE')

        <div class="apx-grid-2">
            <div class="apx-field">
                <label for="delete_password">كلمة المرور الحالية</label>
                <input
                    id="delete_password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required>
            </div>

            <div class="apx-field">
                <label for="confirmation_name">اكتب: {{ $gym->gym_name }}</label>
                <input
                    id="confirmation_name"
                    name="confirmation_name"
                    required
                    autocomplete="off">
            </div>
        </div>

        <div class="apx-form-actions">
            <button class="apx-danger" type="submit">
                <svg>
                    <use href="#apx-trash" />
                </svg>
                حذف النادي نهائيًا
            </button>
        </div>
    </form>
</section>

@endif

{{-- تشغيل خريطة Leaflet --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mapElement = document.getElementById('gym-edit-map');

    if (!mapElement) {
        return;
    }

    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const coordinatesText = document.getElementById('gym-edit-coordinates');
    const errorText = document.getElementById('gym-edit-map-error');
    const locationButton = document.getElementById('gym-edit-use-location');

    if (typeof L === 'undefined') {
        errorText.textContent = 'تعذر تحميل الخريطة. تأكدي من اتصال الإنترنت.';
        return;
    }

    const savedLat = parseFloat(latitudeInput.value);
    const savedLng = parseFloat(longitudeInput.value);

    const hasSavedLocation =
        latitudeInput.value.trim() !== '' &&
        longitudeInput.value.trim() !== '' &&
        Number.isFinite(savedLat) &&
        Number.isFinite(savedLng);

    const defaultLocation = [31.9539, 35.9106];

    const initialLocation = hasSavedLocation
        ? [savedLat, savedLng]
        : defaultLocation;

    const map = L.map('gym-edit-map').setView(
        initialLocation,
        hasSavedLocation ? 16 : 11
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    let marker = null;

    function setLocation(lat, lng) {
        latitudeInput.value = Number(lat).toFixed(8);
        longitudeInput.value = Number(lng).toFixed(8);

        coordinatesText.textContent =
            'خط العرض: ' + Number(lat).toFixed(6) +
            ' | خط الطول: ' + Number(lng).toFixed(6);

        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng], {
                draggable: true
            }).addTo(map);

            marker.on('dragend', function () {
                const position = marker.getLatLng();
                setLocation(position.lat, position.lng);
            });
        }
    }

    if (hasSavedLocation) {
        setLocation(savedLat, savedLng);
    }

    map.on('click', function (event) {
        setLocation(event.latlng.lat, event.latlng.lng);
        errorText.textContent = '';
    });

    locationButton.addEventListener('click', function () {
        if (!navigator.geolocation) {
            errorText.textContent = 'المتصفح لا يدعم تحديد الموقع.';
            return;
        }

        errorText.textContent = 'جاري تحديد موقعك...';

        navigator.geolocation.getCurrentPosition(
            function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                map.setView([lat, lng], 16);
                setLocation(lat, lng);
                errorText.textContent = '';
            },
            function () {
                errorText.textContent =
                    'تعذر تحديد موقعك. اسمحي للمتصفح باستخدام الموقع.';
            },
            {
                enableHighAccuracy: true,
                timeout: 10000
            }
        );
    });

    setTimeout(function () {
        map.invalidateSize();
    }, 300);
});
</script>

@endsection
