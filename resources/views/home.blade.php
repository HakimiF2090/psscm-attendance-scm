@extends('layouts.public')

@section('title', 'PSSCM UPSI PORTAL')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="hero-text">
        <h1>Silat Diraja,<br>Bangsa Berdaulat</h1>
        <p>
            Mulakan perjalanan silat anda sekarang dengan 
            <span>PSSCM UPSI</span>
        </p>
    </div>

    <div class="hero-image"></div>
</section>

<!-- Info Section -->
<section class="info-section">
    <div class="info-image">
        <img src="{{ asset('Image/Blok6.png') }}" alt="Blok 6, FSSKJ, KSAS, UPSI">
    </div>

    <div class="info-card">
        <span class="location-icon">
            <i class="fas fa-map-marker-alt"></i>
        </span>

        <h2>Blok 6, FSSKJ, KSAS, UPSI</h2>

        <p>
            Kami menjalani program Lensa Kelas Latihan di Perkarangan Blok 6, FSSKJ, 
            setiap Isnin dan Rabu, pukul 8:45 malam hingga 11 malam.
        </p>

        <p>
            Kami menunggu kehadiran anda semua dalam sesi latihan akan datang!
        </p>
    </div>
</section>

<!-- Committee Showcase -->
<main class="main-content">
    <h2 class="section-title">Lensa PSSCM UPSI</h2>

    <div class="committee-showcase">
        @php
            /*
                Main Committee Image logic:
                1. Kalau admin upload gambar baru, guna gambar dari database.
                2. Kalau database kosong selepas tekan Clear, guna gambar default dalam folder.
                3. Kalau semua gambar tiada, baru papar Unavailable dalam fixed box.
            */

            $mainGroupPath = $homepageImages['main_group'] ?? '';

            $defaultMainGroupPaths = [
                'Image/homepage_uploads/main-group-img.png',
                'Image/homepage_uploads/main-group-img.jpg',
                'Image/homepage_uploads/main_group.png',
                'Image/homepage_uploads/main_group.jpg',
                'Image/homepage_uploads/main-group.png',
                'Image/homepage_uploads/main-group.jpg',
                'Image/homepage_uploads/committee-showcase.png',
                'Image/homepage_uploads/committee-showcase.jpg',
            ];

            $finalMainGroupPath = '';

            if (!empty($mainGroupPath) && file_exists(public_path($mainGroupPath))) {
                $finalMainGroupPath = $mainGroupPath;
            } else {
                foreach ($defaultMainGroupPaths as $defaultPath) {
                    if (file_exists(public_path($defaultPath))) {
                        $finalMainGroupPath = $defaultPath;
                        break;
                    }
                }
            }
        @endphp

        <div class="main-group-fixed-box {{ !empty($finalMainGroupPath) ? 'has-image' : 'no-image' }}">
            @if (!empty($finalMainGroupPath))
                <img 
                    src="{{ asset($finalMainGroupPath) }}" 
                    alt="Ahli-Ahli PSSCM UPSI" 
                    class="main-group-img"
                >
            @else
                <div class="main-group-placeholder">
                    Unavailable
                </div>
            @endif
        </div>

        <div class="slider-container">
            <button class="slider-arrow" type="button" id="arrow-left">
                <i class="fas fa-caret-left"></i>
            </button>

            <div class="cards-window">
                <div class="cards-grid">
                    @for ($i = 1; $i <= 6; $i++)
                        @php
                            $imgKey = 'card' . $i;
                            $cardPath = $homepageImages[$imgKey] ?? '';
                            $cardExists = (!empty($cardPath) && file_exists(public_path($cardPath)));
                        @endphp

                        @if ($cardExists)
                            <div class="profile-card">
                                <img src="{{ asset($cardPath) }}" alt="Aktiviti {{ $i }}">
                            </div>
                        @else
                            <div class="profile-card profile-unavailable">
                                Unavailable
                            </div>
                        @endif
                    @endfor
                </div>
            </div>

            <button class="slider-arrow" type="button" id="arrow-right">
                <i class="fas fa-caret-right"></i>
            </button>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
    const cardsGrid = document.querySelector('.cards-grid');
    const arrowLeft = document.getElementById('arrow-left');
    const arrowRight = document.getElementById('arrow-right');

    if (cardsGrid && arrowLeft && arrowRight) {
        arrowLeft.addEventListener('click', function () {
            if (cardsGrid.firstElementChild) {
                cardsGrid.appendChild(cardsGrid.firstElementChild);
            }
        });

        arrowRight.addEventListener('click', function () {
            if (cardsGrid.lastElementChild) {
                cardsGrid.insertBefore(cardsGrid.lastElementChild, cardsGrid.firstElementChild);
            }
        });
    }
</script>
@endsection