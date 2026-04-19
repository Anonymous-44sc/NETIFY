@extends('layouts.app')

@section('title', $gallery->title . ' - Galeri Netify')

@section('content')
<div class="gallery-page">
    <!-- Hero Section -->
    <div class="article-hero position-relative">
        <div class="bg-glow bg-glow-1"></div>
        <div class="container py-5 mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <a href="{{ route('dashboard.public') }}#gallery" class="btn btn-outline-light btn-sm mb-4 rounded-pill px-4">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Galeri
                    </a>
                    <h1 class="display-4 fw-bold text-white mb-4">{{ $gallery->title }}</h1>
                    <div class="d-flex justify-content-center align-items-center gap-4 text-white-50 mb-5">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-calendar3 text-primary"></i>
                            <span>{{ $gallery->created_at->format('F d, Y') }}</span>
                        </div>
                        @if($gallery->category)
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-tag text-primary"></i>
                                <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2">
                                    {{ $gallery->category }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card futuristic-card border-0" style="background: rgba(30, 41, 59, 0.6); backdrop-filter: blur(10px);">
                    <div class="card-body p-0">
                        @if($gallery->image)
                            <div class="gallery-image-container mb-5">
                                <img src="{{ asset('storage/' . $gallery->image) }}" class="img-fluid w-100 rounded-top" alt="{{ $gallery->title }}" style="max-height: 500px; object-fit: cover;">
                            </div>
                        @endif
                        
                        <div class="px-4 px-lg-5 pb-5">
                            <div class="gallery-body text-white">
                                {!! nl2br(e($gallery->description)) !!}
                            </div>

                            <!-- CTA Box -->
                            <div class="mt-5 p-4 rounded-3" style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.2);">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h4 class="text-white mb-2">Tertarik dengan layanan ini?</h4>
                                        <p class="text-white-50 mb-md-0">Hubungi kami untuk mendapatkan layanan pemasangan dan instalasi jaringan terbaik.</p>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <a href="{{ route('register') }}" class="btn btn-primary px-4">
                                            Hubungi Kami <i class="bi bi-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.gallery-page {
    min-height: 100vh;
    padding-top: 20px;
}
.gallery-body {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #e2e8f0;
}
</style>
@endsection
