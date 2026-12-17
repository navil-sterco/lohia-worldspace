@include('includes.header')

{!! $cms['home_banner_0'] ?? '' !!}
{!! $cms['home_about_1'] ?? '' !!}

<section class="landcreat_sec">
    <div class="landcrea_grid">
        {!! $cms['home_third_section_2'] ?? '' !!}
        <div class="ldcrslide_wrapper">
            <div class="landcr_swiper swiper">
                <div class="swiper-wrapper">
                    @php
                        $projects = collect($modular['projects'] ?? [])
                            ->map(function ($item) {
                                $item['url'] = 'projects/' . ($item['slug'] ?? '');
                                return $item;
                            });

                        $collective = collect($modular['collective'] ?? [])
                            ->map(function ($item) {
                                $item['url'] = 'collective/' . ($item['slug'] ?? '');
                                return $item;
                            });

                        $slides = $projects->merge($collective);
                    @endphp

                    @foreach ($slides as $item)
                        <div class="swiper-slide">
                            <div class="landcr_slide reveal-left">
                                <figure>
                                    <img src="{{ $item['home_image'] ?? '' }}" class="img-fluid w-100"
                                        alt="{{ $item['name'] ?? 'Landmark Creations' }}">
                                </figure>

                                <div class="landcr_caption">
                                    <h6 data-aos="fade-up" data-aos-delay="300" data-aos-duration="1200">
                                        {!! $item['name'] ?? '' !!}
                                    </h6>

                                    <h6 data-aos="fade-up" data-aos-delay="300" data-aos-duration="1200">
                                        {{ $item['location'] ?? '' }}
                                    </h6>
                                </div>

                                <a href="{{ url($item['url']) }}" class="overlap_btn">
                                    View
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="swiper-button-prev landcr-prev"></div>
            <div class="swiper-button-next landcr-next"></div>
        </div>
    </div>
</section>

{!! $cms['home_fourth_section_3'] ?? '' !!}
{!! $cms['home_fifth_section_4'] ?? '' !!}
{!! $cms['home_sixth_section_5'] ?? '' !!}
{!! $cms['home_seventh_section_6'] ?? '' !!}

<section class="speak_sec">
    {!! $cms['home_testimonial_8'] ?? '' !!}

    @php
        $testimonials = collect($modular['testimonials'] ?? [])
            ->sortBy('display_order')
            ->values();
    @endphp

    @if($testimonials->isNotEmpty())
        <div class="speak_container">
            <div class="speak_wrapper">
                <div class="speak_swiper swiper">
                    <div class="swiper-wrapper">

                        @foreach($testimonials as $item)
                            <div class="swiper-slide">
                                <div class="speak_video commonvideo_wraper">
                                    <div class="speak_vdobx">

                                        <video
                                            class="desktop_video"
                                            muted
                                            autoplay
                                            playsinline
                                            loop
                                            poster="{{ $item['thumbnail_image'] ?? '' }}">

                                            <source src="{{ $item['video'] ?? '' }}"
                                                type="video/mp4">
                                        </video>

                                        <button type="button" class="play_btn">
                                            <img src="{{ asset('frontend-assets/images/pause.svg') }}"
                                                alt="play" class="img-fluid">

                                            <img src="{{ asset('frontend-assets/images/videoplay-icon.svg') }}"
                                                alt="pause" class="img-fluid">
                                        </button>
                                    </div>

                                    <div class="speak_content">
                                        <div class="speak_msgbx">
                                            <h3 class="title60">
                                                {{ $item['heading'] ?? '' }}
                                            </h3>

                                            <p>
                                                {{ $item['description'] ?? '' }}
                                            </p>
                                        </div>

                                        <div class="speck_info">
                                            <div class="speck_name">
                                                {{ strtoupper($item['name'] ?? '') }}
                                            </div>
                                            <div class="speck_address">{{ $item['designation'] ?? '' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="swiper-button-prev speak-prev"></div>
                <div class="swiper-button-next speak-next"></div>
            </div>
        </div>
    @endif
</section>

<!-- <section class="speak_sec">
    {!! $cms['home_testimonial_8'] ?? '' !!}
    <div class="container">
        <div class="speak_wrapper">
            @if(!empty($modular['testimonials']))
                <div class="speak_swiper swiper">
                    <div class="swiper-wrapper">
                        @foreach ($modular['testimonials'] as $index => $testimonial)
                            @php
                                $video = $testimonial['video'] ?? '';
                                $slug = $testimonial['slug'] ?? '';
                            @endphp
                            <div class="swiper-slide">
                                <div class="speak_video commonvideo_wraper single_video_play">                                    
                                    <video class="desktop_video" autoplay playsinline
                                                data-slug="{{ $slug }}" @if(!empty($testimonial['thumbnail_image']))
                                                    poster="{{ $testimonial['thumbnail_image'] }}"
                                                @endif>
                                                @if(!empty($testimonial['video']))
                                                    <source src="{{ $testimonial['video'] }}" type="video/mp4">
                                                @endif
                                            </video>
                                    <button type="button" class="play_btn">
                                        <img src="{{ asset('/frontend-assets/images/pause.svg') }}" alt="pause"
                                            class="img-fluid">
                                        <img src="{{ asset('frontend-assets/images/videoplay-icon.svg') }}" alt="play"
                                            class="img-fluid">
                                    </button>

                                    {{-- <video class="desktop_video" autoplay playsinline data-slug="{{ $slug }}">
                                        @if($video)
                                            <source src="{{ $video }}" type="video/mp4">
                                        @endif
                                    </video> --}}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @if(count($modular['testimonials']) > 1)
                    <div class="swiper-button-prev speak-prev"></div>
                    <div class="swiper-button-next speak-next"></div>
                @endif
            @endif
        </div>
    </div>
</section> -->

<section class="whatson_sec">
    <div class="container">
        <div class="sec_title">
            <h5 class="title18" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1200">What's on</h5>
            <h3 class="title48" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1200">
                KEEP UP WITH OUR NEWEST DEVELOPMENTS AND CHECK OUT THE LATEST INDUSTRY TRENDS
            </h3>
        </div>
        <div class="whatson_grid">
            @foreach (array_slice($modular['blogs'] ?? [], 0, 3) as $index => $blog)

                @php
                    $date = !empty($blog['date'])
                        ? \Carbon\Carbon::parse($blog['date'])
                        : null;

                    $name = $blog['name'] ?? '';
                    $category = $blog['category'] ?? '';
                    $description = $blog['description'] ?? '';
                    $image = $blog['home_image'] ?? '';
                    $slug = $blog['slug'] ?? '';

                    $victor = in_array($index, [0, 2, 3])
                        ? 'victor-dash07.svg'
                        : null;

                    if ($index === 0) {
                        $victor = 'victor-dash06.svg';
                    }
                @endphp

                <div class="whatson_item reveal-left">

                    @if ($image)
                        <figure>
                            <img src="{{ $image }}" alt="{{ $name }}" class="img-fluid w-100">
                        </figure>
                    @endif
                    <div class="whatson_caption">
                        {{-- @if ($victor)
                        <div class="whatson_victor">
                            <img src="{{ asset('frontend-assets/images/' . $victor) }}" alt="victor"
                                class="img-fluid w-100">
                        </div>
                        @endif --}}
                        <div class="whatson_date">
                            @if ($date)
                                <div class="date_item">
                                    <h3>{{ $date->format('d') }}</h3>
                                    <p>
                                        <strong>{{ strtoupper($date->format('M')) }}</strong>
                                        {{ $date->format('Y') }}
                                    </p>
                                </div>
                            @endif
                            @if ($category)
                                <div class="whatson_write">
                                    {{ $category }}
                                </div>
                            @endif
                        </div>
                        <p>{{ $name }}</p>
                    </div>
                    @if ($slug)
                        <a href="{{ url('blog/' . $slug) }}" class="overlap_btn">
                            <img src="{{ asset('frontend-assets/images/arrow-red-thin.svg') }}" alt="arrow" class="img-fluid">
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

</section>

{!! $cms['home_social_wall_8'] ?? '' !!}

@include('includes.footer')