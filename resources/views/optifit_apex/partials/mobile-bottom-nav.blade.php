@php
    $mobileNavItems = (int) auth()->user()->role_id === 2
        ? [
            ['dashboard', 'dashboard', 'apx-home', 'لوحة التحكم'],
            ['owner.gyms.index', 'owner.gyms.*', 'apx-building', 'النوادي'],
            ['owner.gyms.create', 'owner.gyms.create', 'apx-plus', 'إضافة نادي'],
            ['owner.profile.edit', 'owner.profile.*', 'apx-user', 'حسابي'],
        ]
        : [
            ['dashboard', 'dashboard', 'apx-home', 'لوحة الإدارة'],
            ['admin.gyms.index', 'admin.gyms.*', 'apx-shield', 'مراجعة النوادي'],
        ];
@endphp

<nav class="apx-mobile-bottom-nav {{ count($mobileNavItems) === 2 ? 'is-admin' : 'is-owner' }}" aria-label="التنقل على الهاتف">
    @foreach ($mobileNavItems as [$routeName, $activeRoute, $icon, $label])
        @php
            $isActive = $routeName === 'owner.gyms.index'
                ? request()->routeIs('owner.gyms.index', 'owner.gyms.show', 'owner.gyms.edit')
                : request()->routeIs($activeRoute);
        @endphp
        <a href="{{ route($routeName) }}" class="{{ $isActive ? 'is-active' : '' }}" @if ($isActive) aria-current="page" @endif>
            <svg aria-hidden="true"><use href="#{{ $icon }}" /></svg>
            <span>{{ $label }}</span>
        </a>
    @endforeach
</nav>
