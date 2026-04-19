@extends('admin.layout.app')

@section('page-title', 'Edit Galeri')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">Edit Galeri</h1>
            <p class="text-muted mb-0">Perbarui: {{ $gallery->title }}</p>
        </div>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card futuristic-card" style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(59, 130, 246, 0.1);">
        <div class="card-body p-4">
            <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-4">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label text-white">Judul <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="Masukkan judul galeri" required value="{{ old('title', $gallery->title) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Deskripsi <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="10" placeholder="Ceritakan detail pekerjaan..." required>{{ old('description', $gallery->description) }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-dark bg-opacity-50 border-0 mb-4">
                            <div class="card-body">
                                <h6 class="card-title text-info mb-3">Opsi Publikasi</h6>
                                
                                <div class="mb-3">
                                    <label class="form-label text-white-50">Kategori</label>
                                    <select name="category" class="form-select bg-dark text-white border-secondary">
                                        <option value="">-- Pilih Kategori --</option>
                                        @php
                                            $categories = ['Pemasangan WiFi', 'Instalasi Jaringan', 'Maintenance', 'Upgrade Jaringan', 'Lainnya'];
                                        @endphp
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat }}" {{ old('category', $gallery->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" {{ $gallery->is_featured ? 'checked' : '' }}>
                                    <label class="form-check-label text-white" for="is_featured">Tampilkan di Halaman Depan</label>
                                </div>

                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ $gallery->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label text-white" for="is_active">Aktif</label>
                                </div>
                            </div>
                        </div>

                        <div class="card bg-dark bg-opacity-50 border-0">
                            <div class="card-body">
                                <h6 class="card-title text-info mb-3">Foto Dokumentasi</h6>
                                <div class="mb-3">
                                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this)">
                                </div>
                                <div class="img-preview-container bg-black rounded d-flex align-items-center justify-content-center position-relative" style="height: 200px; overflow: hidden;">
                                    @if($gallery->image)
                                        <img id="imagePreview" src="{{ asset('storage/' . $gallery->image) }}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                                        <span class="text-muted small position-absolute" id="imagePlaceholder" style="display: none;">Belum ada gambar</span>
                                    @else
                                        <img id="imagePreview" src="#" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                                        <span class="text-muted small" id="imagePlaceholder">Belum ada gambar</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-primary px-4 py-2">
                            <i class="bi bi-check-lg me-2"></i>Perbarui Galeri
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
