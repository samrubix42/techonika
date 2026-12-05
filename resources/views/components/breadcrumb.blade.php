{{--
    Visible breadcrumb + BreadcrumbList schema.
    Expects: $items = [['label' => 'Home', 'url' => route('home')], ..., ['label' => 'Current page', 'url' => url()->current()]]
    The last item is the current page (not a link).
--}}
@props(['items' => []])

@if (count($items) > 1)
    <nav aria-label="Breadcrumb" class="relative z-30 bg-black pt-[4.75rem] pb-1">
        <ol class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-wrap items-center gap-x-1.5 gap-y-1 text-xs sm:text-sm text-white/50">
            @foreach ($items as $i => $item)
                @if (! $loop->last)
                    <li class="inline-flex items-center gap-1.5">
                        <a href="{{ $item['url'] }}" class="inline-flex items-center gap-1 hover:text-primary transition-colors">
                            @if ($loop->first)<i class="ri-home-4-line" aria-hidden="true"></i>@endif
                            {{ $item['label'] }}
                        </a>
                        <i class="ri-arrow-right-s-line text-white/30" aria-hidden="true"></i>
                    </li>
                @else
                    <li aria-current="page" class="text-white/80 font-medium truncate max-w-[70vw] sm:max-w-md">{{ $item['label'] }}</li>
                @endif
            @endforeach
        </ol>
    </nav>

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($item, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['label'],
                'item' => $item['url'],
            ])->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
@endif
