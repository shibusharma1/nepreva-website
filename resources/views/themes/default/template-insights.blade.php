@extends('themes.default.common.master')
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('content')

    <main id="main">
        <div class="pg on" data-page="manage-audit-peak-season-workloads"
            data-title="How audit firms can manage peak-season workloads | Nepreva">
            <section class="art-head">
                <div class="wrap">
                    <div class="in"><a class="crumb" href="{{ posttype_url('insights') }}">
                            <svg class="ico">
                                <use href="#i-chev" />
                            </svg>All insights</a>
                        <h1>{{ $data->post_title }}</h1>
                        <p class="lead">{{ $data->post_excerpt }}</p>
                        <div class="chips">
                            <span>{{ $data->parent->post_title ?? 'Insights' }}</span><span>{{ $data->post_tags ?? '2 min read' }}</span><span>{{ $data->sub_title ?? 'By Nepreva' }}</span>
                        </div>
                    </div>
                </div>
            </section>
            <section class="sec" style="padding-top:20px">
                <div class="wrap">
                    <article class="prose">
                        {!! $data->post_content !!}
                        {{-- <p>{{ ($data->post_content) }}</p> --}}
                        @foreach ($data->associatePosts as $item)
                            <h2>{{ $item->title }}</h2>
                            {!! $item->brief !!}
                            @if (!empty($item->information))
                                <p class="callout">
                                    <svg class="ico">
                                        <use href="#i-shield" />
                                    </svg>
                                    <span>{{ strip_tags($item->information) }}
                                    </span>
                                </p>
                            @endif
                        @endforeach
                    </article>
                </div>
            </section>

            <section class="band sec">
                <div class="wrap">
                    <h2 style="margin-bottom:26px">Keep reading</h2>
                    <div class="acards" style="grid-template-columns:1fr 1fr">
                        @foreach ($insights as $insight)
                            <a class="acard" href="{{ route('page.pagedetail', ['parent' => $data->uri, 'uri' => $insight->uri]) }}">
                                <span class="cat">{{ $insight->parent->post_title }}</span>
                                <h3>{{ $insight->post_title }}</h3>
                                <p>{{ strip_tags($insight->brief) }}</p>
                                <span class="tlink">Read article
                                    <svg class="ico">
                                        <use href="#i-arrow" />
                                    </svg>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
        @include('themes.default.common.cta-build-your-delivery-team')
    </main>
@endsection
