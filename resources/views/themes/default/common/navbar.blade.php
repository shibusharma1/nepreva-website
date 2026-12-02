<header class="hdr">
    <div class="wrap hdr-in">
        <a class="logo" href="{{ url('/') }}" aria-label="Nepreva home">
            <img class="ll" src="{{ asset('themes-assets/img/logo-colour.webp') }}" alt="Nepreva" width="640"
                height="140">
            <img class="ld" src="{{ asset('themes-assets/img/logo-white.webp') }}" alt="" width="640"
                height="140">
        </a>
        <ul class="nav" aria-label="Primary">
            @foreach ($navigations as $row)
                @if (in_array($row->id, [2, 3]))
                <li class="{{ $row->id == 3 ? 'sm' : '' }}">
                    <button class="nl" data-drop="{{ $row->id == 2 ? "svcDrop" : "whyDrop" }}" aria-expanded="false"
                        aria-controls="{{ $row->id == 2 ? "svcDrop" : "whyDrop" }}">{{ $row->post_type }}
                        <svg class="ico">
                            <use href="#i-chev" />
                        </svg>
                    </button>
                    @if ($row->id == 2)
                        <div class="mega" id="svcDrop">
                            <div class="wrap mm">
                                <div class="mm-left">
                                    <p class="mm-h">Start with your situation</p>
                                    @foreach ($services->take(2) as $service)
                                        <a class="mm-card" href="{{ route('page.pagedetail', ['parent' => 'services', 'uri' => $service->uri]) }}">
                                            <span class="mm-ic"><svg class="ico">
                                                    <use href="#i-building" />
                                                </svg>
                                            </span>
                                            <span>
                                                <b>{{ $service->post_title }}</b>
                                                <small>{{ $service->icon }}</small>
                                            </span>
                                        </a>
                                    @endforeach
                                    <a class="mm-all" href="{{ url(posttype_url('services')) }}">View all services
                                        <svg class="ico">
                                            <use href="#i-arrow" />
                                        </svg>
                                    </a>
                                </div>
                                <div>
                                    <p class="mm-h">Service lines</p>
                                    <div class="mm-list">
                                        @foreach ($services->skip(2) as $service)
                                            <a class="mm-item" href="{{ route('page.pagedetail', ['parent' => 'services', 'uri' => $service->uri]) }}">
                                                <span class="mm-ic">
                                                    <svg class="ico">
                                                        <use href="#i-calc" />
                                                    </svg>
                                                </span>
                                                <span>
                                                    <b>{{ $service->post_title }}</b>
                                                    <small>{{ $service->icon }}</small>
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="mm-foot">
                                <div class="wrap">
                                    <span>
                                        <b>Not sure where to start?</b>
                                        Tell us what you need and we’ll shape the right team.
                                    </span>
                                    <a class="btn btn-sm" href="{{ url(posttype_url('build-your-delivery-team')) }}">Build your delivery team</a>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="mega sm" id="whyDrop">
                            <div class="mm-list">
                                @foreach ($whynepreva as $item)
                                    <a class="mm-item"
                                        href="{{ $loop->iteration <= 6 ? url('why-nepreva.html#wn-' . $item->uri) :  route('page.pagedetail', ['parent' => 'why-nepreva', 'uri' => $item->uri]) }}">
                                        <span class="mm-ic">
                                            <svg class="ico">
                                                <use href="#i-layers" />
                                            </svg>
                                        </span>
                                        <span>
                                            <b>{{ $item->post_title }}</b>
                                            <small>{{ $item->external_link }}</small>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    </li>
                @else
                    <li>
                        <a class="nl" href="{{ url(posttype_url($row->uri)) }}">{{ $row->post_type }}</a>
                    </li>
                @endif
            @endforeach
        </ul>
        <div class="hdr-cta"><a class="tl" href="{{ url(posttype_url('contact')) }}">Request a
                proposal</a><a class="btn btn-primary btn-sm"
                href="{{ url(posttype_url('build-your-delivery-team')) }}">Build
                your
                delivery team</a>
            <button class="burger" id="burger" aria-label="Open menu" aria-expanded="false"
                aria-controls="mnav"><svg class="ico">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg></button>
        </div>
    </div>
    <nav class="mnav" id="mnav" aria-label="Mobile">
        <div class="wrap">
            @foreach ($navigations as $navmenu)
                <a href="{{ url(posttype_url($navmenu->uri)) }}">{{ $navmenu->post_type }}</a>
            @endforeach

            <a href="{{ route('page.pagedetail', ['parent' => 'why-nepreva', 'uri' => 'how-we-work']) }}">How we work</a>
            <a href="{{ url(posttype_url('career')) }}">Careers</a>
            <a href="{{ url(posttype_url('contact')) }}">Contact</a>
            <a class="btn btn-primary" href="{{ url(posttype_url('build-your-delivery-team')) }}"
                style="color:#fff;border:0">Build your delivery team</a>
        </div>
    </nav>
</header>
