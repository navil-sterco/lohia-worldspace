@include('includes.header')

@if($relatedPages->isNotEmpty())

<section class="inner_menu">
    <div class="container max-content-md">
        <div class="dropdown_menu">
            @php
                $activePage = $relatedPages->firstWhere('slug', $page->slug);
                $toggleLabel = $activePage->title ?? $page->title;
            @endphp

            <button class="dropdown_toggle" type="button">
                {{ $toggleLabel }}
            </button>

            <ul class="dropdown_item">
                @foreach($relatedPages as $relatedPage)
                    @php
                        $isActive = $relatedPage->slug === $page->slug;
                    @endphp

                    <li class="{{ $isActive ? 'active' : '' }}">
                        <a href="{{ url($relatedPage->slug) }}"
                           target="{{ $relatedPage->target_blank ? '_blank' : '_self' }}"
                           @if($isActive) aria-current="page" @endif>
                            {{ $relatedPage->title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

@endif

{!! $renderedHtml !!}

@include('includes.footer')