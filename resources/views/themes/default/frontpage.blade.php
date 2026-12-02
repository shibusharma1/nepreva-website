@extends('themes.default.common.master')
@section('content')
    <main id="main">
        <span id="top"></span>

        <!-- HERO -->
        <section class="hero">
            <svg class="hero-mark" aria-hidden="true" viewBox="0 0 321 295">
                <use href="#mark" />
            </svg>
            <div class="wrap hero-grid">
                <div>
                    <p class="status"><i></i>Delivering today in the {{ $setting->active_countries }}</p>
                    <h1>{{ $posts[0]->post_title }}</h1>
                    <p class="tag">{{ $posts[0]->sub_title }}</p>
                    <p class="lead">{{ strip_tags($posts[0]->post_excerpt) }}</p>
                    <div class="ctas">
                        <a class="btn btn-primary" href="#start">Build your delivery team</a>
                        <a class="btn btn-ghost" href="#services">Explore our solutions</a>
                    </div>
                    <ul class="creds">
                        @php
                            $content = $posts[0]->post_content ?? '';
                            preg_match_all('/<li\b[^>]*>(.*?)<\/li>/is', $content, $matches);
                            $listItems = $matches[1] ?? [];
                        @endphp
                        @foreach ($listItems as $item)
                            <li>
                                <svg class="ico">
                                    <use href="#i-check" />
                                </svg>
                                {!! strip_tags($item, '<strong><b><em><i><span><a>') !!}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="board" id="board" aria-label="Illustrative engagement view">
                    <div class="board-top"><b>{{ $posts[0]->info_section_title }}</b><span
                            class="ill">{{ $posts[0]->info_section_label_1 }}</span></div>
                    <div class="seg" role="tablist" aria-label="Choose a client type">
                        <button role="tab" aria-selected="true" data-k="firm">Accounting firm</button>
                        <button role="tab" aria-selected="false" data-k="biz">Finance team</button>
                    </div>
                    <div class="b-head">
                        <div>
                            <div class="b-title" id="bTitle"></div>
                            <div class="b-sub" id="bSub"></div>
                        </div>
                        <div class="b-count" aria-live="polite"><span id="bNum">0</span><small>of <span
                                    id="bTot">9</span> checks</small></div>
                    </div>
                    <div class="bar"><i id="bBar"></i></div>
                    <ol class="stages" id="stages"></ol>
                    <div class="b-foot"><span id="bFootTxt">{{ $posts[0]->info_section_value_1 }}</span>
                        <span class="chip" id="bChip">In
                            review chain</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- PROOF -->
        <section class="proof" aria-label="Nepreva at a glance">
            <!-- CONFIRM all four figures before launch -->
            <div class="wrap">
                <ul>
                    <li><strong>{{ $setting->professional_heritage }}</strong><span>years of professional heritage</span>
                    </li>
                    <li><strong>{{ $setting->group_professionals }}</strong><span>professionals across the group</span></li>
                    <li><strong>{{ $setting->chartered_accountants }}</strong><span>Chartered Accountants</span></li>
                    <li><strong>{{ $setting->active_markets }}</strong><span>active markets: {{ $setting->active_countries }}</span></li>
                </ul>
            </div>
        </section>

        <!-- SOLVE -->
        <section class="sec" id="solutions">
            <div class="wrap">
                <div class="head-split">
                    <h2>{{ $posts[1]->post_title }}</h2>
                    <p class="lead">{{ $posts[1]->post_excerpt }}</p>
                </div>
                <div class="paths">
                    @foreach ($posts[1]->associatePosts as $index => $child)
                        <article class="path {{ $index % 2 !== 0 ? 'alt' : '' }}"
                            id="{{ $index === 0 ? 'for-firms' : 'for-businesses' }}">
                            <h3 class="path-t">{{ $child->title }}</h3>
                            <p class="pp">{{ $child->sub_title }}</p>
                            @php
                                $content = $child->brief ?? '';
                                preg_match_all('/<li\b[^>]*>(.*?)<\/li>/is', $content, $matches);
                                $listItems = $matches[1] ?? [];
                            @endphp
                            <ul>
                                @foreach ($listItems as $item)
                                    <li>
                                        <svg class="ico">
                                            <use href="#i-check" />
                                        </svg>
                                        {!! strip_tags($item, '<strong><b><em><i><span><a>') !!}
                                    </li>
                                @endforeach
                            </ul>
                            {{-- correct it later --}}
                            <a class="tlink" href="{{ route('page.pagedetail', ['parent' => 'services', 'uri' => $child->uri]) }}">
                                {{-- Explore {{ $child->title }} --}}
                                Explore {{ $loop->index === 0 ? 'Firms Solutions' : 'Finance Solutions' }}

                                <svg class="ico">
                                    <use href="#i-arrow" />
                                </svg>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- CONSTRAINTS -->
        <section class="band sec">
            <div class="wrap">
                <div class="cons">
                    <div>
                        <h2>{{ $posts[2]->post_title }}</h2>
                        <p class="cons-quote" style="margin-top:34px">{{ $posts[2]->post_excerpt }}</p>
                    </div>
                    <div class="cons-grid">
                        @foreach ($posts[2]->associatePosts as $item)
                            <div>
                                <h3>{{ $item->title }}</h3>
                                <p>{{ Strip_tags($item->brief) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- EQUATION -->
        <section class="night sec">
            <div class="wrap">
                <div class="head-split" style="margin-bottom:0">
                    <h2>{{ $posts[3]->post_title }}</h2>
                    <p class="lead">{{ $posts[3]->post_excerpt }}</p>
                </div>

                <div class="eq">
                    @php
                        $items = $posts[2]->associatePosts->sortBy('ordering')->values();
                        $total = $items->count();
                    @endphp
                    @foreach ($items as $index => $child)
                        <div class="cell {{ $index === $total - 1 ? 'res' : '' }}">
                            @if ($index !== $total - 1)
                                @php
                                    $icons = [
                                        'People' => '#i-people',
                                        'Process' => '#i-doc',
                                        'Technology' => '#i-tech',
                                    ];
                                    $icon = $icons[$child->title] ?? '#i-check';
                                @endphp
                                <svg class="ico">
                                    <use href="{{ $icon }}" />
                                </svg>
                            @endif
                            <h3>{{ $child->title }}</h3>
                            @php
                                $content = $child->brief ?? '';
                            @endphp
                            {{ strip_tags($content) }}
                        </div>
                        @if ($index < $total - 1)
                            <div class="op" aria-hidden="true">
                                {{ $index === $total - 2 ? '=' : '×' }}
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SERVICES -->
        <section class="sec" id="services">
            <div class="wrap svc">
                <div class="svc-side">
                    <h2>{{ $posts[4]->post_title }}</h2>
                    <p class="lead">{{ $posts[4]->post_excerpt }}</p>
                    <a class="btn btn-primary" href="#start">Build your delivery team</a>
                </div>
                <div class="rows">
                    @foreach ($services->skip(2) as $service)
                        <a class="row" href="{{ route('page.pagedetail', ['parent' => 'services', 'uri' => $service->uri]) }}">
                            <div>
                                <h3>{{ $service->post_title }}</h3>
                                <p class="pr">{{ $service->icon }}</p>
                                <p class="inc">{{ $service->external_link }}</p>
                            </div>
                            <span class="go">
                                <svg class="ico">
                                    <use href="#i-arrow" />
                                </svg>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- MODELS -->
        <section class="band sec" id="delivery-models">
            <div class="wrap">
                <div class="head-split">
                    <h2>{{ $posts[5]->post_title }}</h2>
                    <p class="lead">{{ $posts[5]->post_excerpt }}</p>
                </div>
                <div class="models">
                    <div>
                        <div class="mtabs" role="tablist" aria-label="Engagement models" id="mtabs"></div>
                        <div class="mpanel" id="mpanel" role="tabpanel" aria-live="polite"></div>
                    </div>
                    <div class="grow">
                        <h3>{{ $posts[5]->sub_title ?? 'How the relationship typically grows' }}</h3>
                        <p class="small">{{ $posts[5]->associated_title }}</p>
                        <div class="steps">
                            @foreach ($posts[5]->associatePosts as $item)
                                <div class="step">
                                    <b>{{ $item->title }}</b>
                                    <span>{{ strip_tags($item->brief) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- QUALITY -->
        <section class="sec" id="quality">
            <div class="wrap">
                <div class="head-split" style="margin-bottom:0">
                    <h2>{{ $posts[6]->post_title }}</h2>
                    <p class="lead">{{ $posts[6]->post_excerpt }}</p>
                </div>
                <div class="pipe" role="tablist" aria-label="Quality chain" id="pipe"></div>
                <div class="pdetail" id="pdetail" aria-live="polite"></div>
                <p class="loop"><svg class="ico">
                        <use href="#i-loop" />
                    </svg>{{ $posts[6]->associated_title }}</p>
            </div>
        </section>

        <!-- NEPAL -->
        <section class="band sec" id="nepal">
            <div class="wrap nepal">
                <div>
                    <h2>{{ $whynepal->sub_title }}</h2>
                    <p class="lead" style="margin-top:20px">{{ $whynepal->post_excerpt }}</p>
                    <div class="pts">
                        @foreach ($whynepal->associatePosts as $item)
                            <div>
                                <h3>{{ $item->title }}</h3>
                                <p>{{ strip_tags($item->brief) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="tz">
                    <h3>Your working day, next to ours</h3>
                    <p class="small">Shown in Nepal time, using standard 09:00 to 17:30 office hours.</p>
                    <div class="ztabs" role="tablist" aria-label="Your region" id="ztabs"></div>
                    <div class="track" id="track"></div>
                    <div class="tz-out">
                        <span class="tz-big" id="tzBig"></span>
                        <span class="tz-txt" id="tzTxt"></span>
                    </div>
                    <p class="tz-note">Standard time. Daylight saving moves these by an hour, and Nepal does not observe
                        it.</p>
                </div>
            </div>
        </section>

        <!-- FOUNDATION -->
        <section class="found sec" id="foundation">
            <svg class="mk" aria-hidden="true" viewBox="0 0 321 295"
                style="--mk-frame:#fff;--mk-green:#fff;--mk-blue:#fff">
                <use href="#mark" />
            </svg>
            <div class="wrap in">
                <div>
                    <h2>{{ $professionalfoundation->sub_title }}</h2>
                    <p class="lead">{{ strip_tags($professionalfoundation->post_excerpt) }}.</p>
                    <a class="btn btn-light" href="{{ url(posttype_url('about')) }}">About our foundation</a>
                </div>
                <ul class="facts">
                    @php
                        $content = $professionalfoundation->post_content ?? '';
                        preg_match_all('/<li\b[^>]*>(.*?)<\/li>/is', $content, $matches);
                        $listItems = $matches[1] ?? [];
                    @endphp
                    @foreach ($listItems as $item)
                        <li><svg class="ico">
                                <use href="#i-check" />
                            </svg>{!! strip_tags($item, '<strong><b><em><i><span><a>') !!}</li>
                    @endforeach
                </ul>
            </div>
        </section>

        <!-- TRUST -->
        <section class="sec" id="security">
            <div class="wrap">
                <div class="head-split" style="margin-bottom:0">
                    <h2>{{ $trustandsecurity->sub_title }}</h2>
                    <p class="lead">{{ $trustandsecurity->post_excerpt }}</p>
                </div>
                <div class="tgrid">
                    @php
                        $icons = [
                            'Quality governance' => 'i-shield',
                            'Information security' => 'i-lock',
                            'Confidentiality' => 'i-eye',
                            'Access control' => 'i-key',
                            'Business continuity' => 'i-pulse',
                            'Professional oversight' => 'i-usercheck',
                            'Technology controls' => 'i-layers',
                            'Data protection' => 'i-db',
                        ];
                    @endphp
                    @foreach ($trustandsecurity->associatePosts->sortBy('ordering') as $child)
                        @if (!in_array($child->title, ['AI accelerates.', 'Professionals decide.']))
                            @php
                                $defaultIcon = $icons[$child->title] ?? 'i-shield';
                                $icon = !empty($child->icon) ? $child->icon : $defaultIcon;
                            @endphp
                            <div>
                                <svg class="ico">
                                    <use href="#{{ $icon }}" />
                                </svg>
                                <h3>{{ $child->title }}</h3>
                                {!! $child->brief !!}
                            </div>
                        @endif
                    @endforeach
                </div>
                <p class="cert">
                    <svg class="ico">
                        <use href="#i-shield" />
                    </svg>{{ $trustandsecurity->associated_title }}
                </p>
                @php
                    $ledgerColumns = [];
                    if (!empty($technologyAndAi->post_content)) {
                        $dom = new \DOMDocument();
                        libxml_use_internal_errors(true);
                        $dom->loadHTML(
                            '<?xml encoding="UTF-8">' . $technologyAndAi->post_content,
                            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD,
                        );
                        libxml_clear_errors();
                        $tables = $dom->getElementsByTagName('table');
                        if ($tables->length > 0) {
                            $table = $tables->item(0);
                            $rows = $table->getElementsByTagName('tr');
                            foreach ($rows as $index => $row) {
                                $cells = $row->getElementsByTagName('td');
                                foreach ($cells as $columnIndex => $cell) {
                                    if (!isset($ledgerColumns[$columnIndex])) {
                                        $ledgerColumns[$columnIndex] = [
                                            'title' => '',
                                            'subtitle' => '',
                                            'items' => [],
                                        ];
                                    }
                                    if ($index === 0) {
                                        $heading = $cell->getElementsByTagName('h3')->item(0);
                                        $subtitle = $cell->getElementsByTagName('p')->item(0);
                                        $ledgerColumns[$columnIndex]['title'] = $heading
                                            ? trim($heading->textContent)
                                            : '';
                                        $ledgerColumns[$columnIndex]['subtitle'] = $subtitle
                                            ? trim($subtitle->textContent)
                                            : '';
                                    } else {
                                        $value = trim($cell->textContent);
                                        if ($value !== '') {
                                            $ledgerColumns[$columnIndex]['items'][] = $value;
                                        }
                                    }
                                }
                            }
                        }
                    }
                @endphp
                @if (count($ledgerColumns) > 0)
                    <div class="ledger">
                        @foreach ($ledgerColumns as $column)
                            <div>
                                <h3>{{ $column['title'] }}</h3>
                                <p class="sub">{{ $column['subtitle'] }}</p>
                                <ul>
                                    @foreach ($column['items'] as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <!-- INSIGHTS -->
        <section class="band sec" id="insights">
            <div class="wrap ins">
                <div>
                    <h2>{{ $posts[7]->post_title }}</h2>
                    <p class="lead" style="margin-top:20px">{{ $posts[7]->post_excerpt }}</p>
                </div>
                <ul>
                    @foreach ($insights as $insight)
                        <li>
                            <a href="{{ route('page.pagedetail', ['parent' => 'insight', 'uri' => $insight->uri]) }}"
                                style="display:flex;justify-content:space-between;gap:20px;width:100%">
                                {{ $insight->post_title }}
                                <span>Read</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <!-- FAQ -->
        <section class="sec" id="faq">
            <div class="wrap faq">
                <div>
                    <h2>{{ $faqTitle->post_excerpt }}</h2>
                    <p class="lead" style="margin-top:20px">Don’t see yours? <a class="tlink"
                            href="{{ route('page.pagedetail', ['parent' => 'why-nepreva', 'uri' => 'faq']) }}">See all
                            questions</a> or send it with your proposal request.</p>
                </div>
                <div class="faq-list">
                    @foreach ($faqs as $faq)
                        <details>
                            <summary>{{ $faq->title }}<svg class="ico">
                                    <use href="#i-chev" />
                                </svg>
                            </summary>
                            <p>{{ strip_tags($faq->brief) }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- FINAL CTA -->
        @include('themes.default.common.cta-build-your-delivery-team')
    </main>
    {{-- Engagement Models Data --}}
    <script type="application/json" id="engagement-models-data">
    @json($engagementModels)
</script>

    {{-- Quality Chain Data --}}
    <script type="application/json" id="quality-chain-data">
    @json($deliveryModels)
</script>
@endsection
