@extends('admin.layout.app')

@section('page-title', 'Create Article')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">Create New Article</h1>
            <p class="text-muted mb-0">Publish news, events, or promotions</p>
        </div>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <div class="card futuristic-card" style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(59, 130, 246, 0.1);">
        <div class="card-body p-4">
            <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label text-white">Article Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="Enter article title" required value="{{ old('title') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Content <span class="text-danger">*</span></label>
                            <textarea name="content" class="form-control" rows="10" placeholder="Write your content here..." required>{{ old('content') }}</textarea>
                            <div class="form-text text-muted">Supports basic text formatting.</div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-dark bg-opacity-50 border-0 mb-4">
                            <div class="card-body">
                                <h6 class="card-title text-info mb-3">Publishing Options</h6>
                                
                                <div class="mb-3">
                                    <label class="form-label text-white-50">Status</label>
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                                        <label class="form-check-label text-white" for="is_active">Active (Published)</label>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured">
                                        <label class="form-check-label text-white" for="is_featured">Show on Public Home</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white-50">Link to Package</label>
                                    <select name="package_id" class="form-select">
                                        <option value="">-- None --</option>
                                        @foreach($packages as $package)
                                            <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                                {{ $package->package_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text text-muted small">Helper: Link this article to a package for easy purchase.</div>
                                </div>
                            </div>
                        </div>

                        <div class="card bg-dark bg-opacity-50 border-0">
                            <div class="card-body">
                                <h6 class="card-title text-info mb-3">Featured Image</h6>
                                <div class="mb-3">
                                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this)">
                                </div>
                                <div class="img-preview-container bg-black rounded d-flex align-items-center justify-content-center" style="height: 200px; overflow: hidden;">
                                    <img id="imagePreview" src="#" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                                    <span class="text-muted small" id="imagePlaceholder">No image selected</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-primary px-4 py-2">
                            <i class="bi bi-check-lg me-2"></i>Publish Article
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
            document.getElementById('imagePlaceholder').style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
