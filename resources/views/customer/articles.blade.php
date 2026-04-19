@extends('layouts.app')

@section('title', 'Berita & Promo - Netify')

@section('content')
<div class="cust-articles-page">
    <!-- HEADER -->
    <div class="cust-page-header">
        <div class="cust-page-header-accent"></div>
        <div class="cust-page-header-icon"><i class="bi bi-newspaper"></i></div>
        <div class="cust-page-header-text">
            <h1 class="cust-page-header-title">Berita & Promo</h1>
            <p class="cust-page-header-sub">Temukan informasi terbaru dan kode promo eksklusif dari Netify</p>
        </div>
    </div>

    <!-- ARTICLES GRID -->
    <div class="ca-grid">
        @forelse($articles as $article)
            @php
                $isComingSoon = $article->status === 'coming_soon';
                $isAccessible = $article->isAccessible();
            @endphp
            <a href="{{ $isAccessible ? route('article.show', $article->slug) : '#' }}"
               class="ca-card {{ $isComingSoon ? 'coming-soon' : '' }} {{ !$isAccessible ? 'locked' : '' }}">

                <!-- Image -->
                <div class="ca-card-img">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}">
                    @else
                        <div class="ca-card-img-placeholder">
                            <i class="bi bi-image"></i>
                        </div>
                    @endif
                    <div class="ca-card-img-overlay"></div>

                    <!-- Badges -->
                    <div class="ca-card-badges">
                        @if($isComingSoon)
                            <span class="ca-badge soon"><i class="bi bi-clock-fill"></i> Segera Hadir</span>
                        @endif
                        @if($article->is_featured)
                            <span class="ca-badge featured"><i class="bi bi-star-fill"></i> Featured</span>
                        @endif
                        @if($article->promo_code && $isAccessible)
                            <span class="ca-badge promo"><i class="bi bi-ticket-perforated-fill"></i> {{ $article->promo_discount_percent }}% OFF</span>
                        @endif
                    </div>

                    <!-- Coming Soon Overlay -->
                    @if(!$isAccessible)
                        <div class="ca-locked-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Coming Soon</span>
                        </div>
                    @endif
                </div>

                <!-- Content -->
                <div class="ca-card-body">
                    <div class="ca-card-date">
                        <i class="bi bi-calendar3"></i>
                        {{ $article->created_at->format('d M Y') }}
                    </div>
                    <h3 class="ca-card-title">{{ $article->title }}</h3>
                    <p class="ca-card-excerpt">{{ Str::limit(strip_tags($article->content), 100) }}</p>

                    @if($isAccessible)
                        <div class="ca-card-cta">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </div>
                    @endif
                </div>
            </a>
        @empty
            <div class="ca-empty">
                <i class="bi bi-newspaper"></i>
                <h3>Belum Ada Berita</h3>
                <p>Nantikan update terbaru dari Netify!</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    .cust-articles-page {
        width: 100%;
        padding: 0 0 40px 50px;
        position: relative;
    }

    .ca-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 24px;
        padding: 30px 20px;
    }

    .ca-card {
        background: rgba(20, 20, 35, 0.9);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 20px;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        display: flex;
        flex-direction: column;
        position: relative;
        animation: cardFadeIn 0.5s ease-out backwards;
    }
    .ca-card:nth-child(1) { animation-delay: 0.1s; }
    .ca-card:nth-child(2) { animation-delay: 0.15s; }
    .ca-card:nth-child(3) { animation-delay: 0.2s; }
    .ca-card:nth-child(4) { animation-delay: 0.25s; }
    .ca-card:nth-child(5) { animation-delay: 0.3s; }
    .ca-card:nth-child(6) { animation-delay: 0.35s; }

    @keyframes cardFadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .ca-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(88, 40, 220, 0.2), 0 0 30px rgba(88, 40, 220, 0.08);
        border-color: rgba(139, 92, 246, 0.3);
    }
    .ca-card.locked { pointer-events: none; }
    .ca-card.locked:hover { transform: none; box-shadow: none; }

    /* Image area */
    .ca-card-img {
        position: relative;
        height: 180px;
        overflow: hidden;
        background: rgba(15,23,42,0.5);
    }
    .ca-card-img img {
        width: 100%; height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .ca-card:hover .ca-card-img img {
        transform: scale(1.05);
    }
    .ca-card-img-placeholder {
        width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center;
        font-size: 40px; color: rgba(255,255,255,0.1);
    }
    .ca-card-img-overlay {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 60%;
        background: linear-gradient(to top, rgba(20,20,35,0.95), transparent);
        pointer-events: none;
    }

    /* Badges */
    .ca-card-badges {
        position: absolute;
        top: 12px; left: 12px;
        display: flex; gap: 6px; flex-wrap: wrap;
        z-index: 3;
    }
    .ca-badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 4px 10px; border-radius: 8px;
        font-size: 11px; font-weight: 700;
        backdrop-filter: blur(10px);
    }
    .ca-badge.soon {
        background: rgba(245,158,11,0.2); color: #fbbf24;
        border: 1px solid rgba(245,158,11,0.3);
    }
    .ca-badge.featured {
        background: rgba(16,185,129,0.2); color: #34d399;
        border: 1px solid rgba(16,185,129,0.3);
    }
    .ca-badge.promo {
        background: rgba(139,92,246,0.2); color: #a78bfa;
        border: 1px solid rgba(139,92,246,0.3);
        animation: promoPulse 2s ease-in-out infinite;
    }
    @keyframes promoPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(139,92,246,0.3); }
        50% { box-shadow: 0 0 12px 2px rgba(139,92,246,0.2); }
    }

    /* Locked overlay */
    .ca-locked-overlay {
        position: absolute;
        inset: 0; z-index: 4;
        background: rgba(7,11,20,0.7);
        backdrop-filter: blur(4px);
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        gap: 8px; color: rgba(255,255,255,0.5);
        font-size: 14px; font-weight: 600;
    }
    .ca-locked-overlay i { font-size: 28px; }

    /* Card body */
    .ca-card-body {
        padding: 20px 22px 24px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .ca-card-date {
        display: flex; align-items: center; gap: 6px;
        color: #64748b; font-size: 12px; margin-bottom: 10px;
    }
    .ca-card-title {
        font-size: 18px; font-weight: 700;
        color: #f1f5f9; margin: 0 0 10px;
        line-height: 1.35;
        display: -webkit-box; -webkit-line-clamp: 2;
        -webkit-box-orient: vertical; overflow: hidden;
        transition: color 0.3s;
    }
    .ca-card:hover .ca-card-title { color: #c7d2fe; }
    .ca-card-excerpt {
        font-size: 13px; color: #94a3b8;
        line-height: 1.6; margin: 0;
        flex: 1;
        display: -webkit-box; -webkit-line-clamp: 3;
        -webkit-box-orient: vertical; overflow: hidden;
    }
    .ca-card-cta {
        display: flex; align-items: center; gap: 6px;
        color: #818cf8; font-size: 13px; font-weight: 600;
        margin-top: 16px;
        transition: gap 0.3s;
    }
    .ca-card:hover .ca-card-cta { gap: 10px; color: #a5b4fc; }

    /* Empty State */
    .ca-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 80px 20px;
        color: #475569;
    }
    .ca-empty i { font-size: 48px; margin-bottom: 16px; display: block; }
    .ca-empty h3 { font-size: 20px; font-weight: 700; color: #64748b; margin: 0 0 8px; }
    .ca-empty p { font-size: 14px; margin: 0; }

    @media (max-width: 768px) {
        .cust-articles-page { padding: 0 0 30px 0; }
        .ca-grid { grid-template-columns: 1fr; padding: 20px 16px; }
    }
</style>
@endsection
