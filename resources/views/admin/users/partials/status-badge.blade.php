@php
    $status = [
        'is_banned' => [
            'class' => 'bg-danger-subtle text-danger border-danger-subtle',
            'icon' => 'bi-x-octagon-fill',
            'label' => 'Banni'
        ],
        'restricted' => [
            'class' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
            'icon' => 'bi-clock-history',
            'label' => 'Restreint'
        ],
        'is_admin' => [
            'class' => 'bg-primary-subtle text-primary border-primary-subtle',
            'icon' => 'bi-shield-lock-fill',
            'label' => 'Admin'
        ],
        'active' => [
            'class' => 'bg-success-subtle text-success border-success-subtle',
            'icon' => 'bi-check-circle-fill',
            'label' => 'Actif'
        ]
    ];

    if ($user->is_banned) {
        $current = $status['is_banned'];
    } elseif ($user->restricted_until && now()->lessThan($user->restricted_until)) {
        $current = $status['restricted'];
    } elseif ($user->is_admin) {
        $current = $status['is_admin'];
    } else {
        $current = $status['active'];
    }
@endphp

<span class="badge {{ $current['class'] }} border d-inline-flex align-items-center px-2 py-1 rounded-pill">
    <i class="bi {{ $current['icon'] }} me-1"></i>
    <span class="{{ isset($mini) && $mini ? 'd-none d-sm-inline' : '' }}">
        {{ $current['label'] }}
    </span>
</span>
