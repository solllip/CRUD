@props([
    'images' => null,
    'title' => 'Principales empresas operando en el estado',
])

@php
    $defaultImages = [
        'assets/img/aeroespacial/logo 1.png',
        'assets/img/aeroespacial/logo 2.png',
        'assets/img/aeroespacial/logo 3.png',
        'assets/img/aeroespacial/logo 4.png',
        'assets/img/aeroespacial/logo 5.png',
    ];

    $normalizedImages = collect($images ?? $defaultImages)
        ->map(function ($path) {
            if (!is_string($path) || $path === '') {
                return null;
            }

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            if (str_starts_with($path, 'assets/')) {
                return asset($path);
            }

            return asset('storage/' . ltrim($path, '/'));
        })
        ->filter()
        ->values();
@endphp

@if($normalizedImages->isNotEmpty())
    <section class="companies" data-companies-carousel>
        <div class="container">
            <h2 class="companies__title">
                {{ $title }}
            </h2>

            <div class="companies__carousel">
                <div class="companies__track" data-companies-track>
                    @foreach($normalizedImages as $image)
                        <div class="companies__item">
                            <img src="{{ $image }}" alt="">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @once
        <script>
            (() => {
                const carousels = document.querySelectorAll('[data-companies-carousel]');

                carousels.forEach((carousel) => {
                    if (carousel.dataset.ready === 'true') {
                        return;
                    }

                    const track = carousel.querySelector('[data-companies-track]');

                    if (!track || track.children.length === 0) {
                        return;
                    }

                    carousel.dataset.ready = 'true';
                    track.innerHTML += track.innerHTML;

                    let scrollAmount = 0;

                    const autoScroll = () => {
                        scrollAmount += 0.6;

                        if (scrollAmount >= track.scrollWidth / 2) {
                            scrollAmount = 0;
                        }

                        track.style.transform = `translateX(-${scrollAmount}px)`;
                        window.requestAnimationFrame(autoScroll);
                    };

                    window.requestAnimationFrame(autoScroll);
                });
            })();
        </script>
    @endonce
@endif
