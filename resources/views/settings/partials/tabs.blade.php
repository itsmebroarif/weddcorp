@php
    $active = $active ?? 'company';
    $onSettingsPage = $onSettingsPage ?? false;
    $tabs = [
        ['key' => 'company', 'label' => 'Perusahaan'],
        ['key' => 'api_connect', 'label' => 'API Connect'],
        ['key' => 'google_calendar', 'label' => 'Google Calendar'],
        ['key' => 'appearance', 'label' => 'Tampilan'],
        ['key' => 'accounts', 'label' => 'Pengelolaan Akun'],
    ];

    if (auth()->user()?->isSuperAdmin()) {
        $tabs[] = ['key' => 'reset', 'label' => 'Reset Data'];
    }
@endphp

<ul class="nav nav-tabs" role="tablist">
    @foreach ($tabs as $tab)
        <li class="nav-item">
            @if ($tab['key'] === 'accounts')
                <a class="nav-link {{ $active === 'accounts' ? 'active' : '' }}"
                   href="{{ route('settings.accounts.index') }}">{{ $tab['label'] }}</a>
            @elseif ($onSettingsPage)
                <a class="nav-link {{ $active === $tab['key'] ? 'active' : '' }}"
                   data-toggle="tab" href="#group-{{ $tab['key'] }}">{{ $tab['label'] }}</a>
            @else
                <a class="nav-link" href="{{ route('settings.index') }}#group-{{ $tab['key'] }}">{{ $tab['label'] }}</a>
            @endif
        </li>
    @endforeach
</ul>
