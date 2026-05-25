@props([
    'badge' => '',
    'title' => '',
    'highlight' => '',
    'description' => '',
])

<section class="page-hero">
    <div class="page-hero__bg" aria-hidden="true"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 relative z-10">
        <div class="max-w-3xl mx-auto text-center">
            @if($badge)
                <div class="page-hero__badge">
                    @isset($icon)
                        <span class="page-hero__badge-icon">{{ $icon }}</span>
                    @endisset
                    {{ $badge }}
                </div>
            @endif
            <h1 class="page-hero__title">
                {{ $title }}
                @if($highlight)
                    <span class="page-hero__highlight">{{ $highlight }}</span>
                @endif
            </h1>
            @if($description)
                <p class="page-hero__desc">{{ $description }}</p>
            @endif
            @if(isset($actions))
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    {{ $actions }}
                </div>
            @endif
        </div>
    </div>
</section>
