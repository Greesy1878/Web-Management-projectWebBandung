<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Destinasi - Glamping Lakeside Rancabali</title>
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap">

</head>

<body>
    <div class="detail">
        <header class="header">
            <div class="list-5">
                <div>
                    <div class="item-6">
                        <a href="{{ url('/') }}" class="text-wrapper-36">Home</a>
                    </div>
                    <div class="item-6">
                        <a href="{{ url('/pariwisata') }}" class="text-wrapper-36">Pariwisata</a>
                    </div>
                    <div class="item-8">
                        <a href="{{ url('/umkm') }}" class="text-wrapper-36">UMKM</a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="hero">
            <h1>Detail Destinasi</h1>
        </section>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Left Column -->
            <div class="left-column">
                <!-- Image Gallery -->
                <div class="image-gallery">
                    <div class="main-image">
                        <img src="{{ $umkmdestination->image }}" alt="{{ $umkmdestination->title }}" />
                    </div>
                    <div class="thumbnail-images">
                        <div class="thumbnail">
                            <img src="{{ $umkmdestination->image }}" alt="{{ $umkmdestination->title }}" />
                        </div>
                        <div class="thumbnail">
                            <img src="{{ $umkmdestination->image }}" alt="{{ $umkmdestination->title }}" />
                        </div>
                    </div>
                </div>

                <!-- Rating -->
                <div class="rating-section">
                    <div class="rating-stars">
                        <i class="fas fa-star active"></i>
                        <i class="fas fa-star active"></i>
                        <i class="fas fa-star active"></i>
                        <i class="fas fa-star active"></i>
                        <i class="fas fa-star-half-alt active"></i>
                    </div>
                    <span class="rating-text">Rating: 4.5/5</span>
                </div>

                <!-- Title -->
                <h2 class="destination-title">{{ $umkmdestination->title }}</h2>

                <!-- Description -->
                <div class="description">
                    <h3>Deskripsi</h3>
                    <p>{{ $umkmdestination->content }}</p>
                </div>

                <!-- Facilities and Services -->
                <div class="facilities-services">
                    <div class="facilities">
                        <h3>Fasilitas</h3>
                        <ul>
                            <li><i class="fas fa-check"></i> Sistem Pembayaran Digital</li>
                            <li><i class="fas fa-check"></i> Toilet</li>
                            <li><i class="fas fa-check"></i> Area Parkir</li>
                            <li><i class="fas fa-check"></i> Spot Foto</li>
                            <li><i class="fas fa-check"></i> Sewa Direkam</li>
                        </ul>
                    </div>
                    <div class="services">
                        <h3>Layanan</h3>
                        <ul>
                            <li><i class="fas fa-check"></i> Area Camping & Penginapan</li>
                            <li><i class="fas fa-check"></i> Lokasi Sejarah</li>
                            <li><i class="fas fa-check"></i> Penyewaan Alat Camping</li>
                            <li><i class="fas fa-check"></i> Penawaran Wisata Gunung</li>
                            <li><i class="fas fa-check"></i> Jalur Tracking & Hiking</li>
                        </ul>
                    </div>
                </div>

                <!-- Rating Display -->
                <div class="rating-display">
                    <div class="rating-score">
                        <span class="score">4.5</span>
                        <div class="rating-stars">
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="total-reviews">(127 Reviews)</span>
                    </div>
                </div>

                <!-- Visit Buttons -->
                <button class="visit-btn">Kunjungi</button>

            </div>

            <!-- Right Column -->
            <div class="right-column">
                <!-- Contact Info -->
                <div class="contact-infoo">
                    <h3>Kontak Informasi</h3>
                    <div class="contactt-item">
                        <i class="fas fa-user"></i>
                        {{-- <span>@gunungpuntang</span> --}}
                    </div>
                    <div class="contactt-item">
                        <i class="fab fa-instagram"></i>
                        {{-- <span>@gunungpuntang_id</span> --}}
                    </div>
                    <div class="contactt-item">
                        <i class="fas fa-phone"></i>
                        <span>098-890-503</span>
                    </div>
                    <div class="contactt-item">
                        <i class="fas fa-map-marker-alt"></i>
                        {{-- <span>Majalengka Wol, Bandung, Kabupaten Bandung, Jawa Barat</span> --}}
                    </div>
                </div>

                <!-- Map -->
                <div class="lokasi-section">
                    <h3 class="map-title">Peta Lokasi</h3>
                    @php
                        $mapValue = trim((string) $umkmdestination->map);
                        $mapEmbedUrl = null;

                        if ($mapValue !== '') {
                            if (preg_match('/<iframe[^>]+src=["\']([^"\']+)/i', $mapValue, $iframeMatch)) {
                                $mapEmbedUrl = $iframeMatch[1];
                            } elseif (
                                preg_match(
                                    '/(-?\d+(?:\.\d+)?)\s*[,;]\s*(-?\d+(?:\.\d+)?)/',
                                    $mapValue,
                                    $coordinateMatch,
                                )
                            ) {
                                $mapEmbedUrl =
                                    'https://www.google.com/maps?q=' .
                                    rawurlencode($coordinateMatch[1] . ',' . $coordinateMatch[2]) .
                                    '&output=embed';
                            } elseif (filter_var($mapValue, FILTER_VALIDATE_URL)) {
                                $resolvedMapUrl = $mapValue;
                                if (
                                    str_contains($mapValue, 'maps.app.goo.gl') ||
                                    str_contains($mapValue, 'goo.gl/maps')
                                ) {
                                    $ch = curl_init($mapValue);
                                    if ($ch) {
                                        curl_setopt_array($ch, [
                                            CURLOPT_NOBODY => true,
                                            CURLOPT_FOLLOWLOCATION => true,
                                            CURLOPT_RETURNTRANSFER => true,
                                            CURLOPT_TIMEOUT => 5,
                                        ]);
                                        curl_exec($ch);
                                        $resolvedMapUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL) ?: $mapValue;
                                        curl_close($ch);
                                    }
                                }

                                if (
                                    preg_match(
                                        '/search\/(-?\d+(?:\.\d+)*)[,+]+(-?\d+(?:\.\d+)*)/',
                                        $resolvedMapUrl,
                                        $coordinateMatch,
                                    ) ||
                                    preg_match(
                                        '/@(-?\d+(?:\.\d+)*)[,+]+(-?\d+(?:\.\d+)*)/',
                                        $resolvedMapUrl,
                                        $coordinateMatch,
                                    ) ||
                                    preg_match(
                                        '/[?!]3d(-?\d+(?:\.\d+)*)[!&]4d(-?\d+(?:\.\d+)*)/',
                                        $resolvedMapUrl,
                                        $coordinateMatch,
                                    ) ||
                                    preg_match(
                                        '/[q=](-?\d+(?:\.\d+)*)[,+]+(-?\d+(?:\.\d+)*)/',
                                        $resolvedMapUrl,
                                        $coordinateMatch,
                                    )
                                ) {
                                    $mapEmbedUrl =
                                        'https://www.google.com/maps?q=' .
                                        rawurlencode($coordinateMatch[1] . ',' . $coordinateMatch[2]) .
                                        '&z=15&output=embed';
                                } elseif (str_contains($resolvedMapUrl, 'google.com/maps')) {
                                    $mapEmbedUrl =
                                        $resolvedMapUrl .
                                        (str_contains($resolvedMapUrl, '?') ? '&' : '?') .
                                        'output=embed';
                                }
                            }
                        }
                    @endphp

                    <div class="map-container">
                        @if ($mapEmbedUrl)
                            <iframe src="{{ $mapEmbedUrl }}" width="100%" height="350" style="border:0"
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen
                                title="Peta Lokasi {{ $umkmdestination->title }}"></iframe>
                        @elseif ($mapValue)
                            <a href="{{ filter_var($mapValue, FILTER_VALIDATE_URL) ? $mapValue : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($mapValue) }}"
                                target="_blank" rel="noopener noreferrer">
                                Buka lokasi di Google Maps
                            </a>
                        @else
                            <p>Peta lokasi belum tersedia.</p>
                        @endif
                    </div>
                </div>

            </div>
    </div>
    </div>
    </main>

    <!-- Review Form -->
    <div class="review-form">
        <div class="container">
            <h3>Beri Ulasan</h3>

            <form action="{{ route('umkm.review.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="umkmdestination_id" value="{{ $umkmdestination->id }}" />
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" required maxlength="100" />
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required maxlength="150" />
                </div>

                <div class="form-group">
                    <label for="rating">Rating</label>
                    <select id="rating" name="rating" required>
                        <option value="">-- Pilih Rating --</option>
                        <option value="5">⭐⭐⭐⭐⭐ - Luar Biasa</option>
                        <option value="4">⭐⭐⭐⭐ - Sangat Bagus</option>
                        <option value="3">⭐⭐⭐ - Bagus</option>
                        <option value="2">⭐⭐ - Cukup</option>
                        <option value="1">⭐ - Kurang</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="comment">Ulasan</label>
                    <textarea id="comment" name="comment" rows="4" required placeholder="Bagikan pengalaman Anda..."></textarea>
                </div>

                <div class="form-group">
                    <label for="media">Upload Foto/Video (Opsional)</label>
                    <input type="file" id="media" name="media"
                        accept="image/jpeg,image/jpg,image/png,image/gif,video/mp4,video/avi" />
                    <small class="form-text">Format yang didukung: JPG, PNG, GIF, MP4, AVI (Max 10MB)</small>
                </div>

                <button type="submit" name="submit_review" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Kirim Ulasan
                </button>
            </form>
        </div>
    </div>

    <!-- Review List -->
    <div class="review-list">
        <div class="container">
            <h3>Ulasan Pengunjung ({{ $umkmdestination->umkm_reviews->count() }} Ulasan)</h3>
            <div class="reviews-container">
                @foreach ($umkmdestination->umkm_reviews as $umkmreview)
                    <div class="review-item">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <strong class="reviewer-name">{{ $umkmreview->name }}</strong>
                                <span class="review-date">{{ $umkmreview->created_at }}</span>
                            </div>
                            <div class="review-rating">
                                @for ($i = 1; $i < $umkmreview->rating; $i++)
                                    <i class="fas fa-star active"></i>
                                @endfor
                                <i class="fas fa-star active"></i>

                                <span class="rating-value">({{ $umkmreview->rating }}/5)</span>
                            </div>
                        </div>

                        <div class="review-content">
                            @if ($umkmreview->media_path)
                                <img src="{{ \App\Services\BlobStorageService::mediaUrl($umkmreview->media_path) }}" alt="">
                            @endif
                            <p>{{ $umkmreview->comment }}</p>
                            </p>
                        </div>

                        <div class="review-actions">
                            <button class="like-btn" onclick="likeReview(1)">
                                <i class="fas fa-thumbs-up"></i> Suka
                            </button>
                            <button class="reply-btn" onclick="replyToReview(1)">
                                <i class="fas fa-reply"></i> Balas
                            </button>
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
    </div>

    <!-- Media Modal -->
    <div id="mediaModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeMediaModal()">&times;</span>
            <div id="modalMediaContainer"></div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pagination">
        <div class="container">
            <div class="pagination-wrapper">
                <span class="page-number active">1</span>
                <span class="page-number">2</span>
            </div>
        </div>
    </div>

    @yield('content')
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h3 class="footer-heading">Sagala bandung</h3>
                <p class="footer-text">
                    Hello, we are Lift Media. Our goal is to translate the positive effects from revolutionizing
                </p>
                <div class="social-icons">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-pinterest-p"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <div class="footer-column">
                <h3 class="footer-heading">Tentang</h3>
                <div class="footer-links">
                    <a href="#" class="footer-link">About Us</a>
                    <a href="#" class="footer-link">Our Services</a>
                    <a href="#" class="footer-link">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms & Conditions</a>
                </div>
            </div>

            <div class="footer-column">
                <h3 class="footer-heading">Kontak</h3>
                <div class="contact-list">
                    <div class="contact-item">
                        <span class="contact-icon"><i class="fas fa-phone-alt"></i></span>
                        {{-- <a href="tel:+6282121090209" class="contact-text">+62 821 2109 0209</a> --}}
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon"><i class="fas fa-envelope"></i></span>
                        {{-- <a href="mailto:sagalabandung@gmail.com" class="contact-text">sagalabandung@gmail.com</a> --}}
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon"><i class="fas fa-map-marker-alt"></i></span>
                        {{-- <span class="contact-text">PBB I49, BANDUNG, INDONESIA</span> --}}
                    </div>
                </div>
            </div>


        </div>

        <div class="copyright">
            © 2024 SagalaBandung. All rights reserved
        </div>
    </footer>

    <script src="{{ asset('js/index.js') }}"></script>
</body>

</html>
