<header>
    <div class="wrap nav">
        <a href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}" alt="{{ config('klyvanta.company') }}">
        </a>

        <button
            class="menu"
            aria-label="Toggle menu"
            aria-controls="links"
            aria-expanded="false"
            type="button"
        >
            &#9776;
        </button>

        <nav aria-label="Main navigation">
            <ul id="links">
                @foreach ([
                    'home' => 'Home',
                    'about' => 'About',
                    'services' => 'Services',
                    'strength' => 'Our Strength',
                    'projects' => 'Projects',
                    'careers' => 'Careers',
                    'csr' => 'CSR',
                    'contact' => 'Contact',
                ] as $name => $label)
                    <li>
                        <a
                            href="{{ route($name) }}"
                            @if ($name === 'csr')
                                aria-label="Corporate Social Responsibility"
                                title="Corporate Social Responsibility"
                            @endif
                            @if (request()->routeIs($name))
                                class="active"
                                aria-current="page"
                            @endif
                        >
                            {{ $label }}
                        </a>
                    </li>
                @endforeach

                <li>
                    <a class="btn" href="{{ route('contact') }}" style="color:#fff;padding:9px 20px">
                        Get a quote
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>
