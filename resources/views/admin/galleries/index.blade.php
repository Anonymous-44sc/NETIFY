@extends('admin.layout.app')

@section('page-title', 'Galeri Jasa')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">Galeri Jasa</h1>
            <p class="text-muted mb-0">Kelola portofolio jasa pemasangan & instalasi</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createGalleryModal">
            <i class="bi bi-plus-lg me-2"></i>Tambah Galeri
        </button>
    </div>

    <div class="position-relative w-100" style="overflow: hidden;">
        <div class="d-flex overflow-auto article-scroll-container py-2 gap-3" style="flex-wrap: nowrap;">
        @forelse($galleries as $gallery)
            <div class="flex-shrink-0" style="width: calc(25% - 12px); min-width: 250px; scroll-snap-align: start;">
                <div class="card h-100 article-card border-0 rounded-4 overflow-hidden position-relative" style="min-height: 400px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                    
                    <!-- Full Background Image -->
                    @if($gallery->image)
                        <img src="{{ asset('storage/' . $gallery->image) }}" class="card-img w-100 h-100 object-fit-cover position-absolute top-0 start-0" alt="{{ $gallery->title }}">
                    @else
                        <div class="w-100 h-100 position-absolute top-0 start-0 bg-secondary d-flex align-items-center justify-content-center">
                            <i class="bi bi-image text-white-50 fs-1"></i>
                        </div>
                    @endif

                    <!-- Gradient Overlay -->
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to bottom, rgba(15, 23, 42, 0.1) 0%, rgba(15, 23, 42, 0.6) 50%, rgba(15, 23, 42, 0.95) 100%); pointer-events: none;"></div>

                    <!-- Card Content Wrapper -->
                    <div class="card-body p-4 position-relative d-flex flex-column justify-content-between h-100" style="z-index: 2;">
                        
                        <!-- Top Header -->
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex gap-2">
                                @if($gallery->is_featured)
                                    <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm" style="backdrop-filter: blur(4px);">
                                        <i class="bi bi-star-fill me-1"></i>Ditampilkan
                                    </span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-3 py-2 shadow-sm" style="backdrop-filter: blur(4px);">
                                        Tersembunyi
                                    </span>
                                @endif
                                @if($gallery->category)
                                    <span class="badge bg-info bg-opacity-75 rounded-pill px-3 py-2 shadow-sm" style="backdrop-filter: blur(4px);">
                                        {{ $gallery->category }}
                                    </span>
                                @endif
                            </div>

                            <div class="dropdown">
                                <button class="btn btn-dark bg-opacity-50 text-white rounded-circle p-0 d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; backdrop-filter: blur(4px);" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end futuristic-dropdown">
                                    <li><a class="dropdown-item" href="{{ route('admin.galleries.edit', $gallery) }}"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                    <li>
                                        <form action="{{ route('admin.galleries.toggle-featured', $gallery) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                @if($gallery->is_featured)
                                                    <i class="bi bi-eye-slash me-2"></i>Sembunyikan
                                                @else
                                                    <i class="bi bi-eye me-2"></i>Tampilkan di Publik
                                                @endif
                                            </button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" 
                                              onsubmit="return confirmAction(event)"
                                              data-confirm-title="Hapus Galeri?"
                                              data-confirm-text="Galeri ini akan dihapus secara permanen."
                                              data-confirm-button="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Hapus</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Bottom Content -->
                        <div class="mt-auto">
                            <h4 class="card-title text-white fw-bold mb-2 lh-sm">{{ $gallery->title }}</h4>
                            <p class="card-text text-white-50 small mb-3">
                                {{ Str::limit(strip_tags($gallery->description), 80) }}
                            </p>
                            
                            <div class="d-flex align-items-center text-white-50 small">
                                <i class="bi bi-calendar3 me-2"></i>
                                <span>{{ $gallery->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="display-1 text-muted opacity-25 mb-3"><i class="bi bi-images"></i></div>
                    <h4 class="text-muted">Belum ada galeri</h4>
                    <p class="text-secondary mb-4">Tambahkan portofolio jasa pertama Anda.</p>

                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#createGalleryModal">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Galeri Baru
                    </button>
                </div>
            </div>
        @endforelse
        </div>
    </div>

    <!-- Galleries Detail Table -->
    <div class="card border-0 rounded-4 mt-4 mb-5" style="background: linear-gradient(145deg, rgba(30, 41, 59, 0.4) 0%, rgba(15, 23, 42, 0.6) 100%); border: 1px solid rgba(59, 130, 246, 0.1) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
        <div class="card-header border-bottom bg-transparent p-4" style="border-color: rgba(255,255,255,0.05) !important;">
            <h5 class="text-white m-0 fw-semibold" style="font-size: 16px;"><i class="bi bi-list-nested me-2 text-primary"></i>Detail & Deskripsi Galeri</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table flat-table mb-0">
                    <thead>
                        <tr>
                            <th>TITLE</th>
                            <th>CATEGORY</th>
                            <th>VISIBILITY</th>
                            <th>DATE</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($galleries as $gallery)
                        <tr>
                            <td>
                                <div class="fw-bold text-white mb-1" style="font-size: 14px;">{{ $gallery->title }}</div>
                                <div class="text-muted" style="font-size: 12px; max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ strip_tags($gallery->description) }}
                                </div>
                            </td>
                            <td style="color: #94a3b8; font-size: 13px;">
                                {{ $gallery->category ?? '-' }}
                            </td>
                            <td>
                                @if($gallery->is_featured)
                                    <span class="flat-badge active">Ditampilkan</span>
                                @else
                                    <span class="flat-badge inactive" style="border: 1px solid rgba(255,255,255,0.2); color: #94a3b8; background: transparent;">Tersembunyi</span>
                                @endif
                            </td>
                            <td style="color: #94a3b8; font-size: 13px;">
                                {{ $gallery->created_at->format('d M Y') }}
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn-flat action-edit">
                                        <i class="bi bi-pencil-fill" style="font-size: 12px;"></i>
                                    </a>
                                    <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="d-inline"
                                          onsubmit="return confirmAction(event)"
                                          data-confirm-title="Hapus Galeri?"
                                          data-confirm-text="Galeri ini akan dihapus permanen.">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-flat action-delete">
                                            <i class="bi bi-trash-fill" style="font-size: 12px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada galeri.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $galleries->links() }}
    </div>

    <!-- Create Gallery Modal -->
    <div class="modal fade" id="createGalleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-custom-width">
            <div class="modal-content futuristic-modal" style="background: rgba(30, 41, 59, 0.95); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1);">
                <div class="modal-header border-bottom border-secondary">
                    <h5 class="modal-title text-white">Tambah Galeri Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label text-white">Judul <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control bg-dark text-white border-secondary" placeholder="Contoh: Pemasangan WiFi Rumah Pak Budi" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Deskripsi <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="5" placeholder="Ceritakan detail pekerjaan yang dilakukan..." required></textarea>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-white-50">Kategori</label>
                                <select name="category" class="form-select bg-dark text-white border-secondary">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Pemasangan WiFi">Pemasangan WiFi</option>
                                    <option value="Instalasi Jaringan">Instalasi Jaringan</option>
                                    <option value="Maintenance">Maintenance</option>
                                    <option value="Upgrade Jaringan">Upgrade Jaringan</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-white-50">Foto Dokumentasi</label>
                                <input type="file" name="image" class="form-control bg-dark text-white border-secondary" accept="image/*">
                            </div>
                        </div>

                        <div class="form-check form-switch mt-3">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="modal_is_featured" value="1">
                            <label class="form-check-label text-white small" for="modal_is_featured">Tampilkan di Halaman Depan</label>
                        </div>
                    </div>
                    <div class="modal-footer border-top border-secondary">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Galeri</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if($errors->any())
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
        <div class="toast show bg-dark border-danger text-white" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-danger text-white">
                <strong class="me-auto">Validation Errors</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

@endsection

@push('scripts')
<script>
    @if($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            var myModal = new bootstrap.Modal(document.getElementById('createGalleryModal'));
            myModal.show();
        });
    @endif

    // Mouse wheel horizontal scrolling
    document.addEventListener('DOMContentLoaded', function() {
        const slider = document.querySelector('.article-scroll-container');
        if(!slider) return;
        
        slider.addEventListener('wheel', (e) => {
            if(e.deltaY !== 0) {
                e.preventDefault();
                slider.scrollLeft += e.deltaY;
            }
        }, { passive: false });
    });
</script>
@endpush

@push('styles')
<style>
/* Horizontal Scroll Container */
.article-scroll-container {
    scroll-snap-type: x mandatory;
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE/Edge */
}
.article-scroll-container::-webkit-scrollbar {
    display: none; /* Chrome/Safari */
}

/* Flat Table Design */
.flat-table-container {
    background: #0d1627;
    border: 1px solid rgba(255, 255, 255, 0.03);
    border-radius: 8px;
    padding: 0;
    overflow: hidden;
}
.flat-table {
    width: 100%;
    margin: 0;
    border-collapse: collapse;
}
.flat-table th {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 16px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    background: transparent;
}
.flat-table td {
    padding: 16px 20px;
    vertical-align: middle;
    border-bottom: 1px solid rgba(255, 255, 255, 0.02);
    background: transparent;
}
.flat-table tbody tr {
    transition: background 0.2s;
}
.flat-table tbody tr:hover {
    background: rgba(255, 255, 255, 0.02);
}
.flat-badge {
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 500;
}
.flat-badge.active {
    border: 1px solid #059669;
    color: #10b981;
    background: rgba(5, 150, 105, 0.1);
}
.flat-badge.inactive {
    border: 1px solid rgba(239, 68, 68, 0.5);
    color: #ef4444;
    background: rgba(220, 38, 38, 0.1);
}
.btn-flat {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 4px;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
}
.action-edit {
    background: #eab308;
    color: #422006;
}
.action-edit:hover {
    background: #facc15;
    color: #422006;
}
.action-delete {
    background: transparent;
    border: 1px solid rgba(239, 68, 68, 0.4);
    color: #ef4444;
}
.action-delete:hover {
    background: rgba(239, 68, 68, 0.15);
    color: #ef4444;
}
</style>
@endpush
