<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} - Netify</title>
    <meta name="description" content="{{ Str::limit(strip_tags($article->content), 160) }}">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="art-navbar">
    <div class="art-navbar-inner">
        <a href="{{ route('dashboard.public') }}" class="art-logo">
            <i class="bi bi-broadcast-pin"></i> NETIFY
        </a>
        <!-- <div class="art-nav-links">
            <a href="{{ route('dashboard.public') }}">Beranda</a>
            <a href="{{ route('dashboard.public') }}#packages">Paket</a>
            <a href="{{ route('dashboard.public') }}#articles">Berita</a>
            @auth
                <a href="{{ route('customer.home') }}" class="art-nav-btn">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="art-nav-btn">Login</a>
            @endauth
        </div> -->
    </div>
</nav>

<div class="art-page">
    <!-- Ambient Glows -->
    <div class="art-glow art-glow-1"></div>
    <div class="art-glow art-glow-2"></div>

    <!-- Back Button -->
    <div class="container" style="max-width: 900px;">
        <a href="{{ route('dashboard.public') }}#articles" class="art-back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Berita
        </a>
    </div>

    <!-- Hero Image -->
    @if($article->image)
    <div class="art-hero-image">
        <div class="container" style="max-width: 900px;">
            <div class="art-image-wrapper">
                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}">
                <div class="art-image-overlay"></div>
            </div>
        </div>
    </div>
    @endif

    <!-- Article Content -->
    <div class="container" style="max-width: 900px;">
        <article class="art-content-card">
            <!-- Meta Info -->
            <div class="art-meta">
                @if($article->status == 'coming_soon')
                    <span class="art-badge coming-soon"><i class="bi bi-clock-fill"></i> Segera Hadir</span>
                @else
                    <span class="art-badge published"><i class="bi bi-newspaper"></i> Artikel</span>
                @endif
                <span class="art-date">
                    <i class="bi bi-calendar3"></i>
                    {{ $article->created_at->format('d F Y') }}
                </span>
                @if($article->is_featured)
                    <span class="art-badge featured"><i class="bi bi-star-fill"></i> Featured</span>
                @endif
            </div>

            <!-- Title -->
            <h1 class="art-title">{{ $article->title }}</h1>

            <!-- Divider -->
            <div class="art-divider"></div>

            <!-- Body Content -->
            <div class="art-body">
                {!! nl2br(e($article->content)) !!}
            </div>

            <!-- Promo Voucher Box -->
            @if($article->promo_code)
            <div class="art-voucher-box">
                <div class="art-voucher-left">
                    <div class="art-voucher-icon">
                        <i class="bi bi-ticket-perforated-fill"></i>
                        <span class="art-voucher-percent">{{ $article->promo_discount_percent }}<small>%</small></span>
                    </div>
                    <div class="art-voucher-text">
                        <h4>Spesial Diskon {{ $article->promo_discount_percent }}%</h4>
                        <p>Gunakan kode voucher di bawah ini pada saat halaman pembayaran (Checkout) paket internet pilihan Anda!</p>
                    </div>
                </div>
                <div class="art-voucher-right">
                    <div class="art-voucher-code" id="promoCodeText">{{ $article->promo_code }}</div>
                    <button class="art-voucher-btn" onclick="copyPromoCode()">
                        <i class="bi bi-copy"></i> Salin Kode
                    </button>
                </div>
            </div>
            @endif

            <!-- Share Section -->
            <div class="art-share">
                <span class="art-share-label">Bagikan artikel:</span>
                <div class="art-share-btns">
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(route('article.show', $article->slug)) }}" target="_blank" class="art-share-btn twitter">
                        <i class="bi bi-twitter-x"></i>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('article.show', $article->slug)) }}" target="_blank" class="art-share-btn facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . route('article.show', $article->slug)) }}" target="_blank" class="art-share-btn whatsapp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <button class="art-share-btn copy" onclick="copyLink()" title="Salin Link">
                        <i class="bi bi-link-45deg"></i>
                    </button>
                </div>
            </div>
        </article>

        <!-- Footer -->
        <div class="art-footer">
            <p>&copy; {{ date('Y') }} Netify. All rights reserved.</p>
        </div>
    </div>
</div>

<script>
function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        const btn = document.querySelector('.art-share-btn.copy');
        btn.innerHTML = '<i class="bi bi-check-lg"></i>';
        btn.classList.add('copied');
        setTimeout(() => {
            btn.innerHTML = '<i class="bi bi-link-45deg"></i>';
            btn.classList.remove('copied');
        }, 2000);
    });
}

function copyPromoCode() {
    const code = document.getElementById('promoCodeText').innerText;
    navigator.clipboard.writeText(code).then(() => {
        const btn = document.querySelector('.art-voucher-btn');
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Tersalin!';
        btn.classList.add('copied');
        btn.style.background = '#10b981';
        btn.style.color = '#fff';
        setTimeout(() => {
            btn.innerHTML = '<i class="bi bi-copy"></i> Salin Kode';
            btn.classList.remove('copied');
            btn.style.background = '';
            btn.style.color = '';
        }, 2000);
    });
}
</script>

<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: #070b14;
        color: #e2e8f0;
        min-height: 100vh;
    }

    /* NAVBAR */
    .art-navbar {
        position: fixed; top: 0; left: 0; right: 0; z-index: 100;
        background: rgba(7, 11, 20, 0.85);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .art-navbar-inner {
        max-width: 1200px; margin: 0 auto;
        padding: 16px 24px;
        display: flex; align-items: center; justify-content: space-between;
    }
    .art-logo {
        font-size: 1.3rem; font-weight: 800; color: #fff;
        text-decoration: none; display: flex; align-items: center; gap: 8px;
        letter-spacing: -0.5px;
    }
    .art-logo i { color: #818cf8; font-size: 1.4rem; }
    .art-nav-links { display: flex; align-items: center; gap: 28px; }
    .art-nav-links a {
        color: #94a3b8; text-decoration: none; font-size: 0.9rem;
        font-weight: 500; transition: color 0.2s;
    }
    .art-nav-links a:hover { color: #fff; }
    .art-nav-btn {
        background: linear-gradient(135deg, #6366f1, #8b5cf6) !important;
        color: #fff !important; padding: 8px 20px; border-radius: 10px;
        font-weight: 600 !important;
    }
    .art-nav-btn:hover { box-shadow: 0 4px 20px rgba(99,102,241,0.4); }

    /* PAGE */
    .art-page {
        padding-top: 90px; padding-bottom: 40px;
        position: relative; overflow: hidden;
    }

    /* AMBIENT GLOWS */
    .art-glow {
        position: fixed; border-radius: 50%; filter: blur(150px);
        pointer-events: none; z-index: 0;
    }
    .art-glow-1 {
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(99,102,241,0.12), transparent 70%);
        top: -100px; right: -100px;
    }
    .art-glow-2 {
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(139,92,246,0.1), transparent 70%);
        bottom: 100px; left: -100px;
    }

    /* BACK LINK */
    .art-back-link {
        display: inline-flex; align-items: center; gap: 8px;
        color: #818cf8; text-decoration: none; font-size: 0.9rem;
        font-weight: 500; margin-bottom: 24px; transition: all 0.2s;
        position: relative; z-index: 1;
    }
    .art-back-link:hover { color: #a5b4fc; gap: 12px; }

    /* HERO IMAGE */
    .art-hero-image { margin-bottom: 32px; position: relative; z-index: 1; }
    .art-image-wrapper {
        position: relative; border-radius: 20px; overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.5);
    }
    .art-image-wrapper img {
        width: 100%; height: auto; max-height: 480px;
        object-fit: cover; display: block;
    }
    .art-image-overlay {
        position: absolute; bottom: 0; left: 0; right: 0; height: 120px;
        background: linear-gradient(to top, #070b14, transparent);
    }

    /* CONTENT CARD */
    .art-content-card {
        position: relative; z-index: 1;
        background: rgba(15, 23, 42, 0.7);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 20px; padding: 40px 48px;
        backdrop-filter: blur(20px);
    }

    /* META */
    .art-meta {
        display: flex; align-items: center; gap: 12px;
        flex-wrap: wrap; margin-bottom: 20px;
    }
    .art-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 14px; border-radius: 20px;
        font-size: 0.75rem; font-weight: 600;
    }
    .art-badge.published {
        background: rgba(99,102,241,0.15); color: #818cf8;
        border: 1px solid rgba(99,102,241,0.25);
    }
    .art-badge.coming-soon {
        background: rgba(245,158,11,0.15); color: #fbbf24;
        border: 1px solid rgba(245,158,11,0.25);
    }
    .art-badge.featured {
        background: rgba(16,185,129,0.15); color: #34d399;
        border: 1px solid rgba(16,185,129,0.25);
    }
    .art-date {
        display: inline-flex; align-items: center; gap: 6px;
        color: #64748b; font-size: 0.85rem;
    }

    /* TITLE */
    .art-title {
        font-size: 2.4rem; font-weight: 800; color: #fff;
        line-height: 1.25; letter-spacing: -0.5px;
        margin-bottom: 24px;
    }

    /* DIVIDER */
    .art-divider {
        height: 3px; width: 60px; border-radius: 3px;
        background: linear-gradient(90deg, #6366f1, #8b5cf6);
        margin-bottom: 32px;
    }

    /* BODY */
    .art-body {
        font-size: 1.05rem; line-height: 1.9;
        color: #cbd5e1;
    }
    .art-body p { margin-bottom: 1.2em; }

    /* VOUCHER BOX */
    .art-voucher-box {
        margin-top: 40px; padding: 32px;
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.15), rgba(99, 102, 241, 0.05));
        border: 1px solid rgba(139, 92, 246, 0.3);
        border-radius: 20px;
        display: flex; align-items: center; justify-content: space-between;
        gap: 30px; flex-wrap: wrap; box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        position: relative; overflow: hidden;
    }
    .art-voucher-box::before {
        content: ''; position: absolute; left: -20px; top: 50%; transform: translateY(-50%);
        width: 40px; height: 40px; background: #070b14; border-radius: 50%; border-right: 1px solid rgba(139,92,246,0.3); z-index: 1;
    }
    .art-voucher-box::after {
        content: ''; position: absolute; right: -20px; top: 50%; transform: translateY(-50%);
        width: 40px; height: 40px; background: #070b14; border-radius: 50%; border-left: 1px solid rgba(139,92,246,0.3); z-index: 1;
    }
    .art-voucher-left { display: flex; align-items: center; gap: 20px; flex: 1; position: relative; z-index: 2; }
    .art-voucher-icon {
        width: 64px; height: 64px; border-radius: 16px;
        background: linear-gradient(135deg, #8b5cf6, #6366f1);
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        color: #fff; flex-shrink: 0; position: relative;
    }
    .art-voucher-icon i { font-size: 20px; margin-bottom: -4px; opacity: 0.8; }
    .art-voucher-percent { font-size: 22px; font-weight: 800; line-height: 1; }
    .art-voucher-percent small { font-size: 14px; font-weight: 600; margin-left: 1px; }
    
    .art-voucher-text h4 { font-size: 1.1rem; font-weight: 800; color: #f8fafc; margin: 0 0 6px; letter-spacing: -0.3px; }
    .art-voucher-text p { font-size: 0.9rem; color: #94a3b8; margin: 0; line-height: 1.6; }
    
    .art-voucher-right {
        display: flex; flex-direction: column; gap: 12px; align-items: center;
        background: rgba(15, 23, 42, 0.6); padding: 16px 24px; border-radius: 14px;
        border: 1px dashed rgba(139,92,246,0.4); position: relative; z-index: 2; min-width: 200px;
    }
    .art-voucher-code {
        font-family: monospace; font-size: 1.4rem; font-weight: 800; color: #a5b4fc;
        letter-spacing: 2px;
    }
    .art-voucher-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        width: 100%; padding: 10px 0; border-radius: 8px; border: none;
        background: rgba(139,92,246,0.2); color: #c4b5fd; font-weight: 700; font-size: 0.9rem;
        cursor: pointer; transition: all 0.3s;
    }
    .art-voucher-btn:hover {
        background: rgba(139,92,246,0.4); color: #fff;
    }

    /* SHARE */
    .art-share {
        margin-top: 40px; padding-top: 28px;
        border-top: 1px solid rgba(255,255,255,0.06);
        display: flex; align-items: center; gap: 16px; flex-wrap: wrap;
    }
    .art-share-label { color: #64748b; font-size: 0.85rem; font-weight: 500; }
    .art-share-btns { display: flex; gap: 10px; }
    .art-share-btn {
        width: 40px; height: 40px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem; border: 1px solid rgba(255,255,255,0.08);
        background: rgba(255,255,255,0.04); color: #94a3b8;
        text-decoration: none; cursor: pointer; transition: all 0.25s;
    }
    .art-share-btn:hover { transform: translateY(-2px); }
    .art-share-btn.twitter:hover { background: rgba(29,161,242,0.15); color: #1da1f2; border-color: rgba(29,161,242,0.3); }
    .art-share-btn.facebook:hover { background: rgba(24,119,242,0.15); color: #1877f2; border-color: rgba(24,119,242,0.3); }
    .art-share-btn.whatsapp:hover { background: rgba(37,211,102,0.15); color: #25d366; border-color: rgba(37,211,102,0.3); }
    .art-share-btn.copy:hover { background: rgba(99,102,241,0.15); color: #818cf8; border-color: rgba(99,102,241,0.3); }
    .art-share-btn.copied { background: rgba(16,185,129,0.15) !important; color: #10b981 !important; border-color: rgba(16,185,129,0.3) !important; }

    /* FOOTER */
    .art-footer {
        text-align: center; padding: 40px 0 20px;
        color: #475569; font-size: 0.8rem;
        position: relative; z-index: 1;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .art-content-card { padding: 28px 20px; }
        .art-title { font-size: 1.6rem; }
        .art-body { font-size: 0.95rem; }
        .art-voucher-box { flex-direction: column; text-align: center; padding: 24px 20px; gap: 20px; }
        .art-voucher-left { flex-direction: column; gap: 16px; }
        .art-voucher-right { width: 100%; }
        .art-nav-links a:not(.art-nav-btn) { display: none; }
        .art-image-wrapper img { max-height: 280px; }
    }
</style>

</body>
</html>
