<nav class="navbar navbar-expand-xl py-2" data-bs-theme="dark" aria-label="{{ __('admin.menu') }}">
    <div class="container-xxl">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('frontend/assets/logo.png') }}" alt="{{ config('prophetic.name') }}">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#admin-menu"
                aria-expanded="false" aria-controls="admin-menu" aria-label="{{ __('admin.menu') }}">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="admin-menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>{{ __('admin.dashboard') }}</a>
                </li>
                @foreach ([
                    'seo' => [],
                    'website' => ['services'],
                    'content' => ['categories', 'faqs', 'testimonials', 'practitioners', 'branches'],
                    'survey' => [],
                    'media' => [],
                    'settings' => ['integrations'],
                ] as $group => $items)
                    <li class="nav-item dropdown">
                        @if ($items || $group === 'seo')
                            <button @class(['nav-link dropdown-toggle', 'active' => request()->routeIs('admin.'.$group.'.*') || ($group === 'seo' && request()->routeIs('admin.search.*')) || ($group === 'website' && request()->routeIs('admin.cms.*', 'admin.layout.*')) || ($group === 'content' && request()->routeIs('admin.supplements.*', 'admin.blog.*')) || ($group === 'settings' && request()->routeIs('admin.welcome-audio.*', 'admin.ruqyah-audio.*', 'admin.users.*', 'admin.password.*'))]) data-bs-toggle="dropdown" aria-expanded="false">{{ __('admin.'.$group) }}</button>
                            <ul class="dropdown-menu shadow-sm" data-bs-theme="light">
                                @if ($group === 'seo')
                                    <li><a class="dropdown-item" href="{{ route('admin.seo.index') }}">{{ __('admin.overview') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.seo.index') }}#pages">{{ __('seo.pages') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.search.edit') }}">{{ __('admin.global_seo') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.search.edit') }}#redirects">{{ __('admin.redirects') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('search.sitemap') }}" target="_blank" rel="noopener">{{ __('admin.sitemap') }} ↗</a></li>
                                @endif
                                @if ($group === 'website')
                                    <li><a class="dropdown-item" href="{{ route('admin.cms.index') }}">{{ __('admin.pages') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.layout.edit') }}">{{ __('site-layout.title') }}</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                @if ($group === 'content')
                                    <li><a class="dropdown-item" href="{{ route('admin.blog.index') }}">{{ __('admin.blog') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.supplements.index') }}">{{ __('supplement_admin.title') }}</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                @if ($group === 'settings')
                                    @foreach (['general', 'contact', 'social'] as $settingsSection)
                                        <li><a class="dropdown-item" href="{{ route('admin.settings.edit', $settingsSection) }}">{{ __('admin.'.$settingsSection) }}</a></li>
                                    @endforeach
                                    <li><a class="dropdown-item" href="{{ route('admin.welcome-audio.edit') }}">{{ __('welcome-audio.title') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.ruqyah-audio.edit') }}">{{ __('nav.ruqyah-audio') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">{{ __('admin.users') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.password.edit') }}">{{ __('admin-users.change_password') }}</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                @if ($items)<li><span class="dropdown-header">{{ __('admin.pending') }}</span></li>@endif
                                @foreach ($items as $item)
                                    <li><span class="dropdown-item disabled" aria-disabled="true">{{ __('admin.'.$item) }}</span></li>
                                @endforeach
                            </ul>
                        @elseif ($group === 'survey')
                            <a @class(['nav-link', 'active' => request()->routeIs('admin.survey.*')]) href="{{ route('admin.survey.index') }}"><i class="bi bi-ui-checks me-1" aria-hidden="true"></i>{{ __('survey-editor.title') }}</a>
                        @elseif ($group === 'media')
                            <a @class(['nav-link', 'active' => request()->routeIs('admin.media.*')]) href="{{ route('admin.media.index') }}">{{ __('admin.media') }}</a>
                        @else
                            <span class="nav-link disabled" aria-disabled="true" title="{{ __('admin.pending') }}">{{ __('admin.'.$group) }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
            <div class="d-flex align-items-center gap-4 text-white py-2">
                @include('admin.language')
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-light"><i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>{{ __('admin.logout') }}</button>
                </form>
            </div>
        </div>
    </div>
</nav>
