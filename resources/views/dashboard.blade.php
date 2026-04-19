@extends('layouts.app')

@section('title', 'Netify - Fast & Reliable Internet')

@section('content')
<div class="dgen-landing">



    <!-- SHOOTING STARS -->
    <canvas id="shootingStarsCanvas" class="dgen-shooting-stars"></canvas>

    <!-- HERO SECTION REDESIGN -->
    <section class="dgen-hero">
        <!-- Abstract light effects -->
        <div class="dgen-hero-lights">
            <div class="dgen-light dgen-light-1"></div>
            <div class="dgen-light dgen-light-2"></div>
            <div class="dgen-light dgen-light-3"></div>
        </div>

        <div class="container position-relative z-2">
            <div class="dgen-hero-grid">
                <!-- Left Column: Copy & CTAs -->
                <div class="dgen-hero-left reveal">
                    <!-- Badge pill -->
                    <div class="dgen-badge">
                        <i class="bi bi-stars"></i>
                        <span>#1 Fiber Internet Platform in Indonesia</span>
                    </div>

                    <!-- Title with Rotator -->
                    <h1 class="dgen-hero-title">
                        Buat Pekerjaan Anda Lebih 
                        <span class="dgen-text-rotator">
                            <span class="active">Sempurna</span>
                            <span>Produktif</span>
                            <span>Efisien</span>
                            <!-- <span>Fun</span> -->
                        </span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="dgen-hero-sub">
                        Ubah pengalaman digital Anda dengan koneksi fiber optik tanpa batas. Streaming 4K, gaming tanpa lag, dan kerja jarak jauh yang lancar.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="dgen-hero-cta">
                        @auth
                            @if(Auth::user()->role == 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="dgen-btn-primary">Dashboard Admin <i class="bi bi-arrow-right"></i></a>
                            @else
                                <a href="{{ route('customer.home') }}" class="dgen-btn-primary">Ke Dashboard <i class="bi bi-arrow-right"></i></a>
                            @endif
                        @else
                            <a href="{{ route('register') }}" class="dgen-btn-primary">Berlangganan Sekarang <i class="bi bi-arrow-right"></i></a>
                            {{-- <a href="#packages" class="dgen-btn-outline"><i class="bi bi-play-fill me-1"></i> Browse Without Login</a> --}}
                        @endauth
                    </div>

                    <!-- Benefits list -->
                    <div class="dgen-hero-benefits">
                        <span><i class="bi bi-check-circle"></i> Tanpa FUP</span>
                        <span><i class="bi bi-check-circle"></i> Pemasangan Gratis</span>
                        <span><i class="bi bi-check-circle"></i> Dukungan 24/7</span>
                    </div>
                </div>

                <!-- Right Column: Showcase Card -->
                <div class="dgen-hero-right reveal-scale">
                    <div class="dgen-showcase-wrapper">
                        <div class="dgen-showcase-card">
                            <!-- Visual Flow -->
                            <div class="dgen-sc-flow" id="showcaseFlow">
                                <div class="dgen-sc-line"></div>
                                <div class="dgen-sc-line-active" id="showcaseLine"></div>
                                
                                <div class="dgen-sc-step loading" data-step="0">
                                    <div class="dgen-sc-icon"><i class="bi bi-cart"></i></div>
                                    <div class="dgen-sc-label">Pesan</div>
                                </div>
                                <div class="dgen-sc-step" data-step="1">
                                    <div class="dgen-sc-icon"><i class="bi bi-tools"></i></div>
                                    <div class="dgen-sc-label">Instalasi</div>
                                </div>
                                <div class="dgen-sc-step" data-step="2">
                                    <div class="dgen-sc-icon"><i class="bi bi-wifi"></i></div>
                                    <div class="dgen-sc-label">Aktif</div>
                                </div>
                            </div>
                            
                            <!-- Showcase States Content Area -->
                            <div class="dgen-sc-content-area">
                                <!-- State 0: Pesan -->
                                <div class="dgen-sc-state active" id="sc-state-0">
                                    <div class="dgen-sc-box-dashed">
                                        <i class="bi bi-geo-alt"></i>
                                        <h4>Mengecek Ketersediaan Lokasi...</h4>
                                        <div class="dgen-sc-progress-container">
                                            <div class="dgen-sc-progress-bar" id="scProgressBar"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- State 1: Instalasi -->
                                <div class="dgen-sc-state" id="sc-state-1">
                                    <div class="dgen-sc-pulse-area">
                                        <div class="dgen-sc-pulse-icon">
                                            <i class="bi bi-router"></i>
                                        </div>
                                        <h4>Teknisi sedang memproses instalasi...</h4>
                                        <div class="dgen-loading-dots">
                                            <span></span><span></span><span></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- State 2: Aktif -->
                                <div class="dgen-sc-state" id="sc-state-2">
                                    <div class="dgen-sc-list">
                                        <div class="dgen-sc-item">
                                            <div class="dgen-sc-item-left">
                                                <div class="dgen-sc-item-icon"><i class="bi bi-speedometer2"></i></div>
                                                <div class="dgen-sc-item-text">
                                                    <h4>Kecepatan Ultra</h4>
                                                    <p>Bandwidth stabil hingga 1000 Mbps</p>
                                                </div>
                                            </div>
                                            <i class="bi bi-check-circle dgen-sc-check"></i>
                                        </div>
                                        
                                        <div class="dgen-sc-item">
                                            <div class="dgen-sc-item-left">
                                                <div class="dgen-sc-item-icon"><i class="bi bi-shield-lock"></i></div>
                                                <div class="dgen-sc-item-text">
                                                    <h4>Keamanan Premium</h4>
                                                    <p>Perlindungan Anti-DDoS & Malware</p>
                                                </div>
                                            </div>
                                            <i class="bi bi-check-circle dgen-sc-check"></i>
                                        </div>

                                        <div class="dgen-sc-item">
                                            <div class="dgen-sc-item-left">
                                                <div class="dgen-sc-item-icon"><i class="bi bi-headset"></i></div>
                                                <div class="dgen-sc-item-text">
                                                    <h4>Dukungan Prioritas</h4>
                                                    <p>Respon teknisi dalam hitungan menit</p>
                                                </div>
                                            </div>
                                            <i class="bi bi-check-circle dgen-sc-check"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Admin Hero Image Modal -->
    <div class="modal fade" id="updateHeroModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-white" style="background: #1e293b; border: 1px solid rgba(255,255,255,0.1);">
                <div class="modal-header border-secondary border-opacity-25">
                    <h5 class="modal-title">Perbarui Gambar Hero</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="{{ route('admin.hero.image.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label text-white-50">Unggah Gambar Baru</label>
                            <input type="file" name="hero_image" class="form-control bg-dark text-white border-secondary" accept="image/*" required>
                            <div class="form-text text-white-50">Ukuran yang disarankan: 1920x800px. Maks 5MB.</div>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary border-opacity-25">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- WHAT IS NETIFY - BENTO GRID -->
    <!-- WHAT IS NETIFY -->
    <section class="dgen-section">
        <div class="container">
            <div class="row align-items-center mb-5 mt-4">
                <!-- Left side: Title and Explanation -->
                <div class="col-lg-6 mb-4 mb-lg-0 reveal-scale reveal">
                    <h2 class="dgen-section-title text-start mb-4">Apa itu <span class="dgen-gradient-text">Netify</span>?</h2>
                    <p class="text-white-50 fs-5 mb-4" style="line-height: 1.8;">
                        Nama <strong>Netify</strong> lahir dari kombinasi dua konsep kuat: <span class="text-white fw-bold">Jaringan</span> (Jaringan) dan <span class="text-white fw-bold">Kenyamanan</span> (Kenyamanan). Visi utama kami adalah menyederhanakan kerumitan telekomunikasi modern dan menghadirkan pengalaman internet yang lebih baik.
                    </p>
                    <p class="text-white-50" style="line-height: 1.8; font-size: 1.1rem;">
                        Kami percaya bahwa tetap terhubung ke dunia seharusnya tidak merepotkan. Dengan menggabungkan teknologi terkini dan desain yang berpusat pada pengguna, Netify bertujuan untuk mendefinisikan ulang ekspektasi Anda terhadap penyedia internet.
                    </p>
                </div>
                
                <!-- Right side: Accordion / Dropdown Features -->
                <div class="col-lg-6 reveal">
                    <div class="accordion" id="netifyAccordion">
                        
                        <!-- NETWORK ACCORDION ITEM -->
                        <div class="accordion-item mb-4" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 20px; overflow: hidden;">
                            <h2 class="accordion-header" id="headingJaringan">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseJaringan" aria-expanded="false" aria-controls="collapseJaringan" style="background: transparent; color: white; box-shadow: none; padding: 2rem;">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="dgen-pf-icon me-3" style="font-size: 2rem; color: #4f9cff; background: rgba(79,156,255,0.1); width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 12px;"><i class="bi bi-globe2"></i></div>
                                        <div>
                                            <h4 class="mb-0 text-white" style="letter-spacing: 0.5px;">Jaringan</h4>
                                            <p class="text-white-50 mb-0 fs-6 fw-normal mt-1" style="line-height: 1.4;">Infrastruktur fiber berkinerja tinggi dan tangguh.</p>
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapseJaringan" class="accordion-collapse collapse" aria-labelledby="headingJaringan" data-bs-parent="#netifyAccordion">
                                <div class="accordion-body" style="padding: 0 2rem 2rem 2rem; border-top: 1px solid rgba(255,255,255,0.05);">
                                    <p class="text-white-50 mb-4 pt-4" style="line-height: 1.8;">Kami membangun dan memelihara infrastruktur fiber berkinerja tinggi yang menghubungkan orang, komunitas, dan bisnis ke berbagai kemungkinan tanpa batas di dunia digital.</p>
                                    
                                    <!-- Mapped Features -->
                                    <div class="d-flex align-items-start mb-4">
                                        <i class="bi bi-diagram-3 fs-3 me-3" style="color: #4f9cff;"></i>
                                        <div>
                                            <h5 class="text-white mb-1">Smart Jaringan</h5>
                                            <p class="text-white-50 mb-0 small" style="line-height: 1.6;">Wawasan berbasis AI tentang pola penggunaan Anda dengan saran optimalisasi koneksi otomatis.</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-shield-check fs-3 me-3" style="color: #4f9cff;"></i>
                                        <div>
                                            <h5 class="text-white mb-1">Keamanan Terjamin</h5>
                                            <p class="text-white-50 mb-0 small" style="line-height: 1.6;">Perlindungan jaringan tingkat lanjut dengan firewall dan enkripsi data premium.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SIMPLIFY ACCORDION ITEM -->
                        <div class="accordion-item" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 20px; overflow: hidden;">
                            <h2 class="accordion-header" id="headingKenyamanan">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseKenyamanan" aria-expanded="false" aria-controls="collapseKenyamanan" style="background: transparent; color: white; box-shadow: none; padding: 2rem;">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="dgen-pf-icon me-3" style="font-size: 2rem; color: #8b5cf6; background: rgba(139,92,246,0.1); width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 12px;"><i class="bi bi-magic"></i></div>
                                        <div>
                                            <h4 class="mb-0 text-white" style="letter-spacing: 0.5px;">Kenyamanan</h4>
                                            <p class="text-white-50 mb-0 fs-6 fw-normal mt-1" style="line-height: 1.4;">Teknologi yang mudah diakses dan digunakan.</p>
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapseKenyamanan" class="accordion-collapse collapse" aria-labelledby="headingKenyamanan" data-bs-parent="#netifyAccordion">
                                <div class="accordion-body" style="padding: 0 2rem 2rem 2rem; border-top: 1px solid rgba(255,255,255,0.05);">
                                    <p class="text-white-50 mb-4 pt-4" style="line-height: 1.8;">Kami percaya teknologi harus mudah diakses dan ringan. Kami menghilangkan istilah rumit, biaya tersembunyi, dan gangguan koneksi yang tak stabil untuk menciptakan pengalaman pengguna yang mulus.</p>
                                    
                                    <!-- Mapped Features -->
                                    <div class="d-flex align-items-start mb-4">
                                        <i class="bi bi-speedometer2 fs-3 me-3" style="color: #8b5cf6;"></i>
                                        <div>
                                            <h5 class="text-white mb-1">Pemantauan Kecepatan</h5>
                                            <p class="text-white-50 mb-0 small" style="line-height: 1.6;">Dashboard analitik real-time untuk memantau kecepatan koneksi dan metrik performa Anda non-stop 24/7.</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-bar-chart-line fs-3 me-3" style="color: #8b5cf6;"></i>
                                        <div>
                                            <h5 class="text-white mb-1">Analitik Pintar</h5>
                                            <p class="text-white-50 mb-0 small" style="line-height: 1.6;">Analisis mendalam mengenai pola penggunaan data dan performa jaringan real-time.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    
                    <!-- Include a tiny inline style to fix bootstrap accordion arrows for dark mode -->
                    <style>
                        #netifyAccordion .accordion-button::after {
                            filter: invert(1) grayscale(100%) brightness(200%);
                        }
                    </style>

                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="dgen-section">
        <div class="container">
            <div class="dgen-how-top reveal">
                <div class="dgen-how-icon-big">
                    <i class="bi bi-rocket-takeoff-fill"></i>
                </div>
            </div>
            <h2 class="dgen-section-title reveal">Cara Kerjanya</h2>
            <p class="dgen-section-sub reveal">Mulai gunakan internet super cepat dalam beberapa langkah mudah. Pilih paket, bayar, dan hubungkan.</p>

            <div class="dgen-how-grid reveal-stagger reveal">
                <div class="dgen-how-card">
                    <div class="dgen-how-num">1</div>
                    <h4>Pilih Paket Anda</h4>
                    <p>Pilih paket internet kami yang paling sesuai dengan kebutuhan dan anggaran Anda.</p>
                </div>
                <div class="dgen-how-card">
                    <div class="dgen-how-num">2</div>
                    <h4>Buat Akun Baru</h4>
                    <p>Buat akun Netify Anda dengan mudah. Isi detail Anda dan verifikasi email Anda.</p>
                </div>
                <div class="dgen-how-card">
                    <div class="dgen-how-num">3</div>
                    <h4>Proses Pembayaran</h4>
                    <p>Bayar dengan metode pilihan Anda — transfer bank, e-wallet, atau kartu kredit.</p>
                </div>
                <div class="dgen-how-card">
                    <div class="dgen-how-num">4</div>
                    <h4>Quick Instalasiation</h4>
                    <p>Tim teknisi profesional kami akan datang dan memasang koneksi fiber Anda di rumah.</p>
                </div>
                <div class="dgen-how-card">
                    <div class="dgen-how-num">5</div>
                    <h4>Pantau Performa</h4>
                    <p>Gunakan dashboard untuk memantau kecepatan internet, penggunaan data, dan status.</p>
                </div>
                <div class="dgen-how-card">
                    <div class="dgen-how-num">6</div>
                    <h4>Dukungan 24/7</h4>
                    <p>Hubungi tim dukungan kami kapan pun via tiket dukungan, chat langsung, atau telepon.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PACKAGES SECTION -->
    <section class="dgen-section" id="packages">
        <div class="container">
            <h2 class="dgen-section-title reveal">Pilih Paket Paling Sesuai</h2>
            <p class="dgen-section-sub reveal">Paket fleksibel yang dirancang untuk semua kebutuhan</p>

            <div class="cl-packages-grid reveal-stagger reveal">
                @foreach ($packages as $package)
                    @php
                        $isStandard = $package->type === 'standard';
                        $tierClass = 'cl-tier-' . ($package->type ?? 'standard');
                    @endphp
                    <div class="cl-pkg-card {{ $tierClass }}">
                        <!-- Gradient Header Art -->
                        <div class="cl-pkg-header">
                            <div class="cl-pkg-art">
                                <div class="cl-art-shape cl-art-1"></div>
                                <div class="cl-art-shape cl-art-2"></div>
                                <div class="cl-art-shape cl-art-3"></div>
                            </div>
                            <div class="cl-pkg-icon">
                                <i class="bi bi-wifi"></i>
                            </div>
                            @if ($isStandard)
                                <div class="cl-pkg-badge">Paling Populer</div>
                            @endif
                        </div>

                        <!-- Body -->
                        <div class="cl-pkg-body">
                            <h3 class="cl-pkg-name">{{ $package->package_name }}</h3>
                            <p class="cl-pkg-desc">{{ $package->speed_mbps }} Kecepatan Mbps. Internet fiber unlimited untuk kebutuhan Anda.</p>

                            <div class="cl-pkg-price">
                                <span class="cl-price-amount">Rp{{ number_format($package->price, 0, ',', '.') }}</span>
                                <span class="cl-price-period">/bulan</span>
                            </div>

                            @auth
                                <a href="{{ route('customer.package.order', $package->id) }}" class="cl-pkg-btn cl-btn-tier">Pilih Paket</a>
                            @else
                                <a href="{{ route('register') }}" class="cl-pkg-btn cl-btn-tier">Pilih Paket</a>
                            @endauth

                            @if ($package->features)
                                <div class="cl-pkg-features">
                                    @foreach (collect($package->features)->take(3) as $feature)
                                        <div class="cl-pkg-feat">
                                            <i class="bi bi-check2-circle"></i>
                                            <span>{{ $feature }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- POWER OF NETIFY -->
    <!-- <section class="dgen-section">
        <div class="container">
            <div class="dgen-power reveal">
                <div class="dgen-power-left">
                    <h2 class="dgen-power-title">The Power of <span class="dgen-gradient-text">Netify</span></h2>
                    <p class="dgen-power-sub">Netify delivers fiber optic connectivity with speeds up to 1 Gbps, 99.9% uptime guarantee, and full support from our experienced technical team.</p>

                    <div class="dgen-power-stats">
                        <div>
                            <div class="dgen-power-num" data-count-to="2500" data-count-suffix="+">0</div>
                            <div class="dgen-power-label">Coverage Points</div>
                        </div>
                        <div>
                            <div class="dgen-power-num" data-count-to="50000" data-count-suffix="+">0</div>
                            <div class="dgen-power-label">Connected Homes</div>
                        </div>
                    </div>
                    <a href="#packages" class="dgen-btn-primary" style="width:fit-content">Lihat Paket Kami</a>
                </div>
                <div class="dgen-power-right">
                    <div class="dgen-power-feature">
                        <div class="dgen-pf-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                        <div>
                            <h4>Premium Speed</h4>
                            <p>Enjoy fiber optic connection up to 1 Gbps with ultra-low latency for streaming, gaming, and working.</p>
                        </div>
                    </div>
                    <div class="dgen-power-feature">
                        <div class="dgen-pf-icon"><i class="bi bi-shield-lock-fill"></i></div>
                        <div>
                            <h4>Secure Jaringan</h4>
                            <p>Enterprise-grade network protection with advanced firewall and end-to-end data encryption.</p>
                        </div>
                    </div>
                    <div class="dgen-power-feature">
                        <div class="dgen-pf-icon"><i class="bi bi-arrow-repeat"></i></div>
                        <div>
                            <h4>Unlimited Data</h4>
                            <p>All plans come with unlimited quota — use as much as you want without worrying about running out.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <!-- ARTICLES SECTION -->
    <section class="dgen-section" id="articles">
        <div class="container position-relative">
            <h2 class="dgen-section-title reveal">Berita & Acara Terbaru</h2>
            <p class="dgen-section-sub reveal">Dapatkan update tentang pengumuman dan promo terbaru kami</p>

            <div class="dgen-article-carousel-wrapper reveal">
                <div class="dgen-article-carousel-track" id="articleCarousel">
                    @foreach($articles as $article)
                        <div class="dgen-article-carousel-item">
                            <div class="dgen-article-card">
                                <div class="dgen-article-img">
                                    @if($article->image)
                                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}">
                                    @else
                                        <div class="no-img-placeholder d-flex align-items-center justify-content-center bg-dark" style="height: 200px;">
                                            <i class="bi bi-image fs-1 text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="dgen-article-date">
                                        <span class="d-block fw-bold fs-4">{{ $article->created_at->format('d') }}</span>
                                        <small class="text-uppercase">{{ $article->created_at->format('M') }}</small>
                                    </div>
                                </div>
                                <div class="dgen-article-body">
                                    <h3>{{ $article->title }}</h3>
                                    @if($article->status == 'coming_soon')
                                        <p class="fst-italic text-muted" style="font-size: 0.85rem;"><i class="bi bi-lock-fill me-1" style="color: #64748b;"></i> Konten rahasia, nantikan terus ya!</p>
                                    @else
                                        <p>{{ Str::limit(strip_tags($article->content), 100) }}</p>
                                    @endif
                                    @if($article->status == 'coming_soon')
                                        <button class="btn btn-sm btn-secondary disabled rounded-pill" disabled><i class="bi bi-clock me-2"></i>Segera Hadir</button>
                                    @else
                                        <a href="{{ route('article.show', $article->slug) }}" class="dgen-read-more">Baca Selengkapnya <i class="bi bi-arrow-right"></i></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Navigation Controls -->
                <button class="dgen-carousel-btn dgen-carousel-prev" onclick="scrollArticleCarousel('left')">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button class="dgen-carousel-btn dgen-carousel-next" onclick="scrollArticleCarousel('right')">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>

    <script>
        function scrollArticleCarousel(direction) {
            const track = document.getElementById('articleCarousel');
            const scrollAmount = 350; // Approximated card width + gap
            if (direction === 'left') {
                track.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            } else {
                track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }
    </script>

    <!-- GALLERY SECTION -->
    <section class="dgen-section" id="gallery">
        <div class="container">
            <h2 class="dgen-section-title reveal">Galeri Layanan Kami</h2>
            <p class="dgen-section-sub reveal">Berikut adalah portofolio kami dalam pemasangan & instalasi jaringan</p>

            <div class="row g-4 justify-content-center reveal-stagger reveal">
                @foreach($galleries as $gallery)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('gallery.show', $gallery->slug) }}" class="text-decoration-none">
                            <div class="dgen-gallery-card">
                                <div class="dgen-gallery-img">
                                    @if($gallery->image)
                                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}">
                                    @else
                                        <div class="no-img-placeholder d-flex align-items-center justify-content-center bg-dark" style="height: 220px;">
                                            <i class="bi bi-images fs-1 text-muted"></i>
                                        </div>
                                    @endif
                                    @if($gallery->category)
                                        <div class="dgen-gallery-cat"><i class="bi bi-tag-fill me-1"></i>{{ $gallery->category }}</div>
                                    @endif
                                    <div class="dgen-gallery-overlay"><span><i class="bi bi-eye-fill me-2"></i>Lihat Detail</span></div>
                                </div>
                                <div class="dgen-gallery-body">
                                    <h3>{{ $gallery->title }}</h3>
                                    <p>{{ Str::limit(strip_tags($gallery->description), 80) }}</p>
                                    <div class="d-flex align-items-center gap-2 text-white-50 small">
                                        <i class="bi bi-calendar3"></i>
                                        <span>{{ $gallery->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>



    <!-- CTA SECTION -->
    <section class="dgen-section">
        <div class="container">
            <div class="dgen-cta reveal-scale reveal">
                <h2>Siap untuk Internet yang Lebih Baik?</h2>
                <p>Bergabunglah dengan pelanggan lain yang lebih dulu terhubung dengan koneksi berkecepatan tinggi andal.</p>
                <div class="dgen-cta-btns">
                    @auth
                        <a href="{{ route('customer.home') }}" class="dgen-btn-primary"><i class="bi bi-house-door"></i> Ke Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="dgen-btn-primary"><i class="bi bi-lightning-charge"></i> Mulai Berlangganan</a>
                        <a href="#packages" class="dgen-btn-outline"><i class="bi bi-eye"></i> Lihat Paket Kami</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</div>

<link rel="stylesheet" href="{{ asset('css/dashboard-dgen.css') }}">

<script>
// Text Rotator
document.addEventListener('DOMContentLoaded', function() {
    const rotators = document.querySelectorAll('.dgen-text-rotator');
    
    rotators.forEach(rotator => {
        const words = rotator.querySelectorAll('span');
        let currentIndex = 0;
        
        setInterval(() => {
            const currentWord = words[currentIndex];
            const nextIndex = (currentIndex + 1) % words.length;
            const nextWord = words[nextIndex];
            
            currentWord.classList.remove('active');
            currentWord.classList.add('exit');
            
            nextWord.classList.add('active');
            nextWord.classList.remove('exit');
            
            currentIndex = nextIndex;
        }, 2500);
    });

    // Showcase Card Animation
    const steps = document.querySelectorAll('.dgen-sc-step');
    const lineActive = document.getElementById('showcaseLine');
    const scStates = [
        document.getElementById('sc-state-0'),
        document.getElementById('sc-state-1'),
        document.getElementById('sc-state-2')
    ];
    const progressBar = document.getElementById('scProgressBar');
    let isAnimating = false;

    function resetShowcase() {
        steps.forEach(step => step.classList.remove('loading', 'completed'));
        if(scStates[0]) {
            scStates.forEach(state => state.classList.remove('active'));
        }
        if(lineActive) lineActive.style.width = '0%';
        if(progressBar) {
            progressBar.style.transition = 'none';
            progressBar.style.width = '0%';
            // force reflow
            void progressBar.offsetWidth;
            progressBar.style.transition = 'width 2s ease-in-out';
        }
    }

    function runShowcaseAnimation() {
        if(isAnimating) return;
        isAnimating = true;
        resetShowcase();
        
        // Step 0: Pesan active
        scStates[0].classList.add('active');
        steps[0].classList.add('loading');
        
        // Animate progress bar in state 0
        setTimeout(() => { if(progressBar) progressBar.style.width = '100%'; }, 500);

        // Move to Step 1 (Instalasi)
        setTimeout(() => {
            steps[0].classList.remove('loading');
            steps[0].classList.add('completed');
            if(lineActive) lineActive.style.width = 'calc(50% - 40px)';
            
            scStates[0].classList.remove('active');
            scStates[1].classList.add('active');
            steps[1].classList.add('loading');
        }, 2500); // Slightly slower than before

        // Move to Step 2 (Aktif)
        setTimeout(() => {
            steps[1].classList.remove('loading');
            steps[1].classList.add('completed');
            if(lineActive) lineActive.style.width = 'calc(100% - 80px)';
            
            scStates[1].classList.remove('active');
            scStates[2].classList.add('active');
            
            // Wait 800ms for the CSS line transition to finish, THEN spark the Aktif icon
            setTimeout(() => {
                steps[2].classList.add('completed');
            }, 800);
            
        }, 5500); // Slightly slower than before

        // Restart loop
        setTimeout(() => {
            isAnimating = false;
            runShowcaseAnimation();
        }, 11000); // Adjusted reset loop
    }

    // Initialize showcase animation
    if(steps.length > 0 && scStates[0]) {
        setTimeout(runShowcaseAnimation, 500);
    }
});

(function() {
    const canvas = document.getElementById('shootingStarsCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let stars = [];

    function resize() {
        canvas.width = canvas.offsetWidth;
        canvas.height = canvas.offsetHeight;
    }
    resize();
    window.addEventListener('resize', resize);

    function createStar() {
        // Spawn across full width and full height of the page
        const startX = -200 + Math.random() * (canvas.width + 200);
        const startY = -100 + Math.random() * canvas.height;
        // Consistent diagonal angle (~45°) with very slight variation for natural feel
        const angle = (Math.PI / 4) + (Math.random() - 0.5) * 0.08;
        const speed = 5 + Math.random() * 5;
        const length = 40 + Math.random() * 100;
        const size = 0.5 + Math.random() * 1.2;
        stars.push({
            x: startX,
            y: startY,
            angle: angle,
            speed: speed,
            length: length,
            size: size,
            opacity: 0.08 + Math.random() * 0.15,
            life: 0,
            maxLife: 40 + Math.random() * 60
        });
    }

    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        for (let i = stars.length - 1; i >= 0; i--) {
            const s = stars[i];
            s.x += Math.cos(s.angle) * s.speed;
            s.y += Math.sin(s.angle) * s.speed;
            s.life++;
            const fade = Math.max(0, 1 - (s.life / s.maxLife));
            const alpha = s.opacity * fade;

            const tailX = s.x - Math.cos(s.angle) * s.length;
            const tailY = s.y - Math.sin(s.angle) * s.length;
            const grad = ctx.createLinearGradient(tailX, tailY, s.x, s.y);
            grad.addColorStop(0, 'rgba(255,255,255,0)');
            grad.addColorStop(0.6, 'rgba(180,200,255,' + (alpha * 0.3) + ')');
            grad.addColorStop(1, 'rgba(255,255,255,' + (alpha * 0.85) + ')');

            ctx.beginPath();
            ctx.moveTo(tailX, tailY);
            ctx.lineTo(s.x, s.y);
            ctx.strokeStyle = grad;
            ctx.lineWidth = s.size;
            ctx.stroke();

            ctx.beginPath();
            ctx.arc(s.x, s.y, s.size + 0.5, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(255,255,255,' + (alpha * 0.7) + ')';
            ctx.fill();

            if (s.life >= s.maxLife || s.x > canvas.width + 50 || s.y > canvas.height + 50) {
                stars.splice(i, 1);
            }
        }
        requestAnimationFrame(animate);
    }
    animate();

    // Initial burst — fill the sky immediately
    for (let i = 0; i < 80; i++) createStar();

    // Continuously spawn 5-8 stars every 100ms to keep hundreds on screen
    setInterval(function() {
        const batch = 5 + Math.floor(Math.random() * 4);
        for (let i = 0; i < batch; i++) createStar();
    }, 100);
})();
</script>
@endsection
