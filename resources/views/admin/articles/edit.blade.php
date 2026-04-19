@extends('admin.layout.app')

@section('page-title', 'Edit Article')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">Edit Article</h1>
            <p class="text-muted mb-0">Update content for: {{ $article->title }}</p>
        </div>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <div class="card futuristic-card" style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(59, 130, 246, 0.1);">
        <div class="card-body p-4">
            <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-4">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label text-white">Article Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="Enter article title" required value="{{ old('title', $article->title) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Content <span class="text-danger">*</span></label>
                            <textarea name="content" class="form-control" rows="10" placeholder="Write your content here..." required>{{ old('content', $article->content) }}</textarea>
                            <div class="form-text text-muted">Supports basic text formatting.</div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-dark bg-opacity-50 border-0 mb-4">
                            <div class="card-body">
                                <h6 class="card-title text-info mb-3">Publishing Options</h6>
                                
                                    <div class="mb-3">
                                        <label class="form-label text-white-50">Publish From <span class="text-danger">*</span></label>
                                        <input type="date" name="publish_from" class="form-control bg-dark text-white border-secondary" required value="{{ old('publish_from', $article->publish_from ? $article->publish_from->format('Y-m-d') : now()->format('Y-m-d')) }}">
                                        <div class="form-text text-muted small">Artikel mulai ditampilkan</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-white-50">Publish To <span class="text-danger">*</span></label>
                                        <input type="date" name="publish_to" class="form-control bg-dark text-white border-secondary" required value="{{ old('publish_to', $article->publish_to ? $article->publish_to->format('Y-m-d') : now()->addMonth()->format('Y-m-d')) }}">
                                        <div class="form-text text-muted small">Artikel berakhir & menjadi privat</div>
                                    </div>
                                    @php
                                        $computedStatus = $article->computed_status;
                                        $statusBadge = match($computedStatus) {
                                            'published' => '<span class="badge bg-success">Released</span>',
                                            'coming_soon' => '<span class="badge bg-warning text-dark">Coming Soon</span>',
                                            default => '<span class="badge bg-secondary">Expired</span>',
                                        };
                                    @endphp
                                    <div class="mb-3">
                                        <label class="form-label text-white-50">Current Status</label>
                                        <div>{!! $statusBadge !!}</div>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" {{ $article->is_featured ? 'checked' : '' }}>
                                        <label class="form-check-label text-white" for="is_featured">Show on Public Home</label>
                                    </div>

                                <div class="mb-3">
                                    <label class="form-label text-white-50">Kode Promo (Opsional)</label>
                                    <input type="text" name="promo_code" class="form-control" placeholder="Cth: MERDEKA50" value="{{ old('promo_code', $article->promo_code) }}" style="text-transform: uppercase;">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-white-50">Diskon (%)</label>
                                    <input type="number" name="promo_discount_percent" class="form-control" placeholder="Cth: 50" min="1" max="100" value="{{ old('promo_discount_percent', $article->promo_discount_percent) }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-white-50">Limit Kuota</label>
                                    <input type="number" name="promo_max_uses" class="form-control" placeholder="Kosongkan = Tanpa limit" min="1" value="{{ old('promo_max_uses', $article->promo_max_uses) }}">
                                </div>
                            </div>
                        </div>

                        <div class="card bg-dark bg-opacity-50 border-0">
                            <div class="card-body">
                                <h6 class="card-title text-info mb-3">Featured Image</h6>
                                <div class="mb-3">
                                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this)">
                                </div>
                                <div class="img-preview-container bg-black rounded d-flex align-items-center justify-content-center position-relative" style="height: 200px; overflow: hidden;">
                                    @if($article->image)
                                        <img id="imagePreview" src="{{ asset('storage/' . $article->image) }}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                                        <span class="text-muted small position-absolute" id="imagePlaceholder" style="display: none;">No image selected</span>
                                    @else
                                        <img id="imagePreview" src="#" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                                        <span class="text-muted small" id="imagePlaceholder">No image selected</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-primary px-4 py-2">
                            <i class="bi bi-check-lg me-2"></i>Update Article
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
            var placeholder = document.getElementById('imagePlaceholder');
            if(placeholder) placeholder.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
