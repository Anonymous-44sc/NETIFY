@extends('layouts.app')

@section('title', 'Tentang Kami - Netify')

@section('content')
<div class="dgen-landing">
    <!-- SHOOTING STARS -->
    <canvas id="shootingStarsCanvas" class="dgen-shooting-stars"></canvas>

    <!-- HEADER SECTION -->
    <section class="about-hero reveal">
        <div class="container text-center">
            <h1 class="dgen-section-title mt-5">Tentang <span class="dgen-gradient-text">Netify</span></h1>
            <p class="dgen-section-sub">Network Simplify — Mengubah kerumitan teknologi menjadi koneksi yang sempurna.</p>
        </div>
    </section>

    <!-- MAIN STORY SECTION -->
    <section class="dgen-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <!-- Left: Profile Image / Visual -->
                <div class="col-lg-5 reveal-scale">
                    <div class="about-image-wrapper">
                        <img src="{{ asset('img/netify-about-hero.png') }}" alt="Netify Infrastructure" class="about-main-img">
                    </div>
                </div>

                <!-- Right: Content -->
                <div class="col-lg-7">
                    <div class="about-content ps-lg-4 d-block" style="display: block !important;">
                        <!-- Description Section -->
                        <div class="about-description mb-5 reveal">
                            <p class="text-white-50 mb-3" style="line-height: 1.7; font-size: 1.05rem;">
                                Nama Netify lahir dari filosofi "Network Simplify" — sebuah dedikasi kami dalam menyederhanakan kerumitan infrastruktur digital untuk menghadirkan pengalaman internet yang lebih baik bagi semua orang.
                            </p>
                            <p class="text-white-50 mb-3" style="line-height: 1.7; font-size: 1.05rem;">
                                Kami adalah tim visioner yang percaya bahwa di era digital yang bergerak sangat cepat, tetap terhubung ke dunia seharusnya tidak menjadi beban teknis yang melelahkan. Kami hadir untuk mengeliminasi batasan teknis dan memberikan kendali penuh ke tangan Anda.
                            </p>
                            <p class="text-white-50 mb-0" style="line-height: 1.7; font-size: 1.05rem;">
                                Kami percaya bahwa teknologi yang baik adalah hasil dari pemahaman mendalam terhadap kebutuhan pengguna dan eksekusi infrastruktur yang cermat. Pendekatan kami selalu berfokus pada solusi yang tidak hanya memenuhi standar.
                            </p>
                        </div>
                        
                        <!-- Stats Section (Below Text) -->
                        <div class="about-stats-row w-100 reveal" style="transition-delay: 0.2s; display: block !important; clear: both;">
                            <div class="d-flex gap-5 mt-4">
                                <div class="stat-clean-item">
                                    <div class="stat-value fw-bold fs-3 text-white">5000+</div>
                                    <div class="stat-tag text-white-50" style="font-size: 11px; letter-spacing: 0.5px; text-transform: uppercase;">Happy Clients</div>
                                </div>
                                <div class="stat-clean-item">
                                    <div class="stat-value fw-bold fs-3 text-white">99.9%</div>
                                    <div class="stat-tag text-white-50" style="font-size: 11px; letter-spacing: 0.5px; text-transform: uppercase;">Uptime Service</div>
                                </div>
                                <div class="stat-clean-item">
                                    <div class="stat-value fw-bold fs-3 text-white">10+</div>
                                    <div class="stat-tag text-white-50" style="font-size: 11px; letter-spacing: 0.5px; text-transform: uppercase;">Years Experience</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TECHNOLOGY & EXPERTISE SECTION -->
    <section class="dgen-section" style="background: rgba(255,255,255,0.01);">
        <div class="container text-center mb-5">
            <h2 class="dgen-section-title">Teknologi & Keahlian Kami</h2>
            <p class="dgen-section-sub">Menguasai infrastruktur digital tingkat lanjut untuk hasil terbaik.</p>
        </div>
        <div class="container">
            <div class="row g-4 reveal-stagger">
                <div class="col-md-6 col-lg-3">
                    <div class="expertise-card">
                        <div class="exp-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                            <i class="bi bi-cpu"></i>
                        </div>
                        <h4>Fiber Backbone</h4>
                        <p>Infrastruktur fiber optik murni dengan latensi terendah untuk performa maksimal.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="expertise-card">
                        <div class="exp-icon" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h4>Smart Routing</h4>
                        <p>Algoritma routing cerdas yang otomatis memilih jalur tercepat untuk data Anda.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="expertise-card">
                        <div class="exp-icon" style="background: rgba(6, 182, 212, 0.1); color: #06b6d4;">
                            <i class="bi bi-activity"></i>
                        </div>
                        <h4>Advanced Security</h4>
                        <p>Perlindungan Anti-DDoS dan firewall tingkat enterprise di setiap titik koneksi.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="expertise-card">
                        <div class="exp-icon" style="background: rgba(249, 115, 22, 0.1); color: #f97316;">
                            <i class="bi bi-headset"></i>
                        </div>
                        <h4>24/7 Monitoring</h4>
                        <p>Pemantauan jaringan real-time oleh teknisi ahli untuk menjamin kestabilan tanpa henti.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PHILOSOPHY SECTION -->
    <section class="dgen-section pb-5">
        <div class="container">
            <div class="philosophy-card reveal-scale">
                <div class="philosophy-header">
                    <i class="bi bi-quote"></i>
                    <h3>Filosofi Kami</h3>
                </div>
                <p>
                    "Kami percaya bahwa teknologi yang baik adalah teknologi yang transparan. Netify bekerja di balik layar, memastikan konektivitas Anda tetap sempurna tanpa perlu Anda memikirkan kerumitannya. Di setiap paket data yang mengalir, di setiap kabel yang kami pasang, tujuan kami hanya satu: Mendemokratisasikan kecepatan internet terbaik untuk semua."
                </p>
                <div class="philosophy-footer">
                    <strong>Netify Team</strong>
                    <span>Pioneering Simple Connectivity</span>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="dgen-section">
        <div class="container">
            <div class="dgen-cta reveal">
                <h2>Siap Merasakan Perbedaannya?</h2>
                <p>Mulai perjalanan digital Anda dengan Netify sekarang juga.</p>
                <div class="dgen-cta-btns">
                    <a href="{{ route('dashboard.public') }}#packages" class="dgen-btn-primary">Lihat Paket Kami</a>
                    <a href="{{ route('contact') }}" class="dgen-btn-outline">Hubungi Tim Ahli</a>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
/* ABOUT PAGE SPECIFIC STYLES */
.about-hero {
    padding: 60px 0 20px;
}

.about-image-wrapper {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    transition: all 0.5s ease;
}

.about-main-img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
    transition: transform 1.8s cubic-bezier(0.16, 1, 0.3, 1);
}

.about-image-wrapper:hover .about-main-img {
    transform: scale(1.1);
}

.stat-num-clean {
    letter-spacing: -0.5px;
    margin-bottom: 2px;
}

.stat-label-clean {
    color: #64748b !important;
    white-space: nowrap;
}

.expertise-card {
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    padding: 35px 25px;
    height: 100%;
    transition: all 0.3s ease;
}

.expertise-card:hover {
    background: rgba(255, 255, 255, 0.04);
    transform: translateY(-5px);
    border-color: rgba(255, 255, 255, 0.1);
}

.exp-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    margin-bottom: 25px;
}

.expertise-card h4 {
    color: #fff;
    font-weight: 700;
    margin-bottom: 15px;
    font-size: 1.25rem;
}

.expertise-card p {
    color: #64748b;
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 0;
}

.philosophy-card {
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.5), rgba(15, 23, 42, 0.5));
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 24px;
    padding: 60px 40px;
    text-align: center;
    backdrop-filter: blur(10px);
    position: relative;
    max-width: 900px;
    margin: 40px auto;
}

.philosophy-header {
    margin-bottom: 30px;
}

.philosophy-header i {
    font-size: 3rem;
    color: rgba(249, 115, 22, 0.2);
    margin-bottom: -10px;
    display: block;
}

.philosophy-header h3 {
    color: #fff;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.philosophy-card p {
    font-size: 1.25rem;
    color: #cbd5e1;
    line-height: 1.8;
    font-style: italic;
    margin-bottom: 40px;
}

.philosophy-footer {
    display: flex;
    flex-direction: column;
}

.philosophy-footer strong {
    color: #fff;
    font-size: 1.1rem;
}

.philosophy-footer span {
    color: #64748b;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .philosophy-card {
        padding: 40px 20px;
    }
    .philosophy-card p {
        font-size: 1.1rem;
    }
}
</style>

<link rel="stylesheet" href="{{ asset('css/dashboard-dgen.css') }}">

<script>
// Reuse existing animation logic from dashboard
document.addEventListener('DOMContentLoaded', function() {
    // Shooting Stars Logic
    const canvas = document.getElementById('shootingStarsCanvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let stars = [];
        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resize();
        window.addEventListener('resize', resize);
        function createStar() {
            const startX = -200 + Math.random() * (canvas.width + 200);
            const startY = -100 + Math.random() * canvas.height;
            const angle = (Math.PI / 4) + (Math.random() - 0.5) * 0.08;
            const speed = 5 + Math.random() * 5;
            const length = 40 + Math.random() * 100;
            const size = 0.5 + Math.random() * 1.2;
            stars.push({
                x: startX, y: startY, angle: angle, speed: speed, length: length, size: size,
                opacity: 0.08 + Math.random() * 0.15, life: 0, maxLife: 40 + Math.random() * 60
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
                ctx.beginPath(); ctx.moveTo(tailX, tailY); ctx.lineTo(s.x, s.y); ctx.strokeStyle = grad; ctx.lineWidth = s.size; ctx.stroke();
                if (s.life >= s.maxLife || s.x > canvas.width + 50 || s.y > canvas.height + 50) stars.splice(i, 1);
            }
            requestAnimationFrame(animate);
        }
        setInterval(createStar, 200);
        animate();
    }
});
</script>
@endsection
