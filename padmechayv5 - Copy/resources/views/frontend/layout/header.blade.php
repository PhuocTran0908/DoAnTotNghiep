<header>
    <div style="display:flex;">
        <label for="menu-toggle" class="menu-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-menu">
                <line x1="4" x2="20" y1="12" y2="12"></line>
                <line x1="4" x2="20" y1="6" y2="6"></line>
                <line x1="4" x2="20" y1="18" y2="18"></line>
            </svg>
        </label>

        <a title="Padmechay" href="{{ route('homepage') }}" class="logo-group">

            <img style="width: 50px;height: 54px;" loading="lazy" src="{{ $config['logo_header'] ?? '' }}"
                alt="Logo Padmechay" title="Logo Padmechay">

            <div class="brand">

                <span>{{ $config['name_website'] ?? '' }}</span>

                <span>{{ $config['slogan_website'] ?? '' }}</span>

            </div>

        </a>
    </div>

    @include('frontend.layout.menu')

</header>
