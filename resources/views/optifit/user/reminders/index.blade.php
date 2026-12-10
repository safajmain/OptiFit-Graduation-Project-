
@extends('layouts.optifit-user')

@section('title', 'التذكيرات | OptiFit')
@section('eyebrow', 'USER / REMINDERS')
@section('page-heading', 'التذكيرات')

@section('content')

<section class="apx-page-hero">
    <div>
        <span class="apx-eyebrow">TRAINING ROUTINE</span>
        <h1>لا تفوّت <em>تمرينك.</em></h1>
    </div>
</section>

{{-- Web Push Notifications --}}
<section
    class="apx-panel"
    id="optifit-push-settings"
    data-vapid-public-key="{{ config('webpush.vapid.public_key') }}"
    data-csrf-token="{{ csrf_token() }}"
>
    <header class="apx-panel-head">
        <div>
            <h2>إشعارات التذكيرات</h2>
            <p>استقبل تنبيهات مواعيدك حتى عندما تغلق الموقع.</p>
        </div>
    </header>

    <div class="apx-panel-body">
        <p id="optifit-push-status" role="status" aria-live="polite">
            جارٍ التحقق من حالة الإشعارات...
        </p>

        <div class="apx-inline-actions">
            <button
                type="button"
                class="apx-primary"
                id="optifit-push-enable">
                تفعيل الإشعارات
            </button>

            <button
                type="button"
                class="apx-secondary"
                id="optifit-push-disable"
                hidden>
                إيقاف الإشعارات
            </button>
        </div>
    </div>
</section>

{{-- Create Reminder --}}
<section class="apx-panel">
    <header class="apx-panel-head">
        <div>
            <h2>تذكير جديد</h2>
            <p>يمكنك إنشاء تذكير لمرة واحدة أو يوميًا أو أسبوعيًا.</p>
        </div>
    </header>

    <form
        class="apx-panel-body"
        method="POST"
        action="{{ route('reminders.store') }}"
    >
        @csrf

        <div class="apx-grid-2">

            <div class="apx-field">
                <label for="title">العنوان</label>
                <input
                    id="title"
                    name="title"
                    required
                    maxlength="150"
                    value="{{ old('title') }}"
                >
            </div>

            <div class="apx-field">
                <label for="reminder_time">الوقت</label>
                <input
                    id="reminder_time"
                    name="reminder_time"
                    type="time"
                    required
                    value="{{ old('reminder_time') }}"
                >
            </div>

            <div class="apx-field">
                <label for="start_date">تاريخ البداية</label>
                <input
                    id="start_date"
                    name="start_date"
                    type="date"
                    required
                    value="{{ old('start_date', now()->toDateString()) }}"
                >
            </div>

            <div class="apx-field">
                <label for="end_date">تاريخ النهاية</label>
                <input
                    id="end_date"
                    name="end_date"
                    type="date"
                    value="{{ old('end_date') }}"
                >
            </div>

            <div class="apx-field">
                <label for="repeat_type">التكرار</label>
                <select id="repeat_type" name="repeat_type">
                    <option value="once">مرة واحدة</option>
                    <option value="daily">يومي</option>
                    <option value="weekly">أسبوعي</option>
                </select>
            </div>

            <div class="apx-field">
                <label for="day_of_week">اليوم الأسبوعي</label>
                <select id="day_of_week" name="day_of_week">
                    <option value="">غير مطلوب</option>

                    @foreach([
                        'Sunday' => 'الأحد',
                        'Monday' => 'الاثنين',
                        'Tuesday' => 'الثلاثاء',
                        'Wednesday' => 'الأربعاء',
                        'Thursday' => 'الخميس',
                        'Friday' => 'الجمعة',
                        'Saturday' => 'السبت'
                    ] as $value => $label)
                        <option
                            value="{{ $value }}"
                            @selected(old('day_of_week') === $value)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="apx-field apx-span-all">
                <label for="message">الرسالة</label>
                <textarea
                    id="message"
                    name="message"
                    required
                    maxlength="2000"
                >{{ old('message') }}</textarea>
            </div>

        </div>

        <div class="apx-form-actions">
            <button class="apx-primary" type="submit">
                <svg><use href="#apx-plus"/></svg>
                حفظ التذكير
            </button>
        </div>
    </form>
</section>

{{-- Saved Reminders --}}
<section class="apx-panel">

    <header class="apx-panel-head">
        <div>
            <h2>تذكيراتك</h2>
            <p>{{ $reminders->count() }} تذكير محفوظ.</p>
        </div>
    </header>

    <div class="apx-panel-body">

        @forelse($reminders as $reminder)

            @php($schedule = $reminder->schedules->first())

            <article class="apx-review">

                <div class="apx-review-head">
                    <div>
                        <strong>{{ $reminder->title }}</strong>

                        <small>
                            {{ $reminder->start_date?->format('Y-m-d') }}
                            ·
                            {{ $schedule ? substr($schedule->reminder_time, 0, 5) : '—' }}
                        </small>
                    </div>

                    <span class="apx-status-chip {{ $reminder->is_active ? 'approved' : 'rejected' }}">
                        {{ $reminder->is_active ? 'مفعّل' : 'متوقف' }}
                    </span>
                </div>

                <p>{{ $reminder->message }}</p>

                <div class="apx-inline-actions">

                    <form
                        method="POST"
                        action="{{ route('reminders.toggle', $reminder) }}"
                    >
                        @csrf
                        @method('PATCH')

                        <button class="apx-secondary" type="submit">
                            {{ $reminder->is_active ? 'إيقاف' : 'تفعيل' }}
                        </button>
                    </form>

                    <form
                        method="POST"
                        action="{{ route('reminders.destroy', $reminder) }}"
                        data-confirm="حذف هذا التذكير؟"
                    >
                        @csrf
                        @method('DELETE')

                        <button class="apx-danger" type="submit">
                            حذف
                        </button>
                    </form>

                </div>

            </article>

        @empty

            <div class="apx-empty">
                <svg><use href="#apx-bell"/></svg>
                لا توجد تذكيرات محفوظة.
            </div>

        @endforelse

    </div>
</section>

@endsection

{{-- Web Push JavaScript --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {

    const panel = document.getElementById('optifit-push-settings');

    if (!panel) return;

    const enableButton = document.getElementById('optifit-push-enable');
    const disableButton = document.getElementById('optifit-push-disable');
    const status = document.getElementById('optifit-push-status');

    const publicKey = panel.dataset.vapidPublicKey;
    const csrfToken = panel.dataset.csrfToken;

    function showStatus(message) {
        status.textContent = message;
    }

    function setSubscribed(subscribed) {
        enableButton.hidden = subscribed;
        disableButton.hidden = !subscribed;
    }

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);

        const base64 = (base64String + padding)
            .replace(/-/g, '+')
            .replace(/_/g, '/');

        const rawData = window.atob(base64);

        return Uint8Array.from(
            [...rawData].map(char => char.charCodeAt(0))
        );
    }

    async function getRegistration() {

        if (!('serviceWorker' in navigator)) {
            throw new Error('متصفحك لا يدعم Service Worker.');
        }

        return await navigator.serviceWorker.ready;
    }

    async function saveSubscription(subscription) {

        const response = await fetch('/push/subscribe', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(subscription.toJSON())
        });

        if (!response.ok) {
            throw new Error('تعذر حفظ اشتراك الإشعارات.');
        }

        return await response.json();
    }

    // Check existing subscription
    try {

        const registration = await getRegistration();

        const existingSubscription =
            await registration.pushManager.getSubscription();

        setSubscribed(!!existingSubscription);

        showStatus(
            existingSubscription
                ? 'إشعارات التذكيرات مفعّلة على هذا المتصفح.'
                : 'إشعارات التذكيرات غير مفعّلة.'
        );

    } catch (error) {

        showStatus(error.message);

    }

    // Enable Push Notifications
    enableButton.addEventListener('click', async function () {

        try {

            enableButton.disabled = true;

            showStatus('جارٍ تفعيل الإشعارات...');

            if (!('Notification' in window)) {
                throw new Error('متصفحك لا يدعم الإشعارات.');
            }

            if (!('PushManager' in window)) {
                throw new Error('متصفحك لا يدعم Push Notifications.');
            }

            if (!publicKey) {
                throw new Error('مفتاح VAPID العام غير مضبوط.');
            }

            const permission = await Notification.requestPermission();

            if (permission !== 'granted') {
                throw new Error('لم يتم السماح بإرسال الإشعارات.');
            }

            const registration = await getRegistration();

            let subscription =
                await registration.pushManager.getSubscription();

            if (!subscription) {

                subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey:
                        urlBase64ToUint8Array(publicKey)
                });

            }

            await saveSubscription(subscription);

            setSubscribed(true);

            showStatus('تم تفعيل إشعارات OptiFit بنجاح.');

        } catch (error) {

            console.error('Push subscription error:', error);

            showStatus(
                error.message || 'حدث خطأ أثناء تفعيل الإشعارات.'
            );

        } finally {

            enableButton.disabled = false;

        }

    });

    // Disable Push Notifications
    disableButton.addEventListener('click', async function () {

        try {

            disableButton.disabled = true;

            showStatus('جارٍ إيقاف الإشعارات...');

            const registration = await getRegistration();

            const subscription =
                await registration.pushManager.getSubscription();

            if (subscription) {

                const response = await fetch('/push/unsubscribe', {
                    method: 'DELETE',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        endpoint: subscription.endpoint
                    })
                });

                if (!response.ok) {
                    throw new Error('تعذر إلغاء الاشتراك من الخادم.');
                }

                await subscription.unsubscribe();

            }

            setSubscribed(false);

            showStatus('تم إيقاف إشعارات OptiFit.');

        } catch (error) {

            console.error('Push unsubscribe error:', error);

            showStatus(
                error.message || 'حدث خطأ أثناء إيقاف الإشعارات.'
            );

        } finally {

            disableButton.disabled = false;

        }

    });

});
</script>
@endpush
