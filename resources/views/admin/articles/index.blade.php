@extends('admin.layout.app')

@section('page-title', 'Articles & Events')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">Articles & Events</h1>
            <p class="text-muted mb-0">Manage news, promotions, and events</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createArticleModal">
            <i class="bi bi-plus-lg me-2"></i>New Article
        </button>
    </div>

    <div class="w-100" style="max-width: 100%; overflow: hidden;">
        <div class="d-flex overflow-auto article-scroll-container pb-4 gap-3" style="flex-wrap: nowrap; padding-bottom: 20px;">
        @forelse($articles as $article)
            <div class="flex-shrink-0" style="width: calc(25% - 12px); min-width: 250px; scroll-snap-align: start;">
                <div class="card h-100 article-card border-0 rounded-4 overflow-hidden position-relative" style="min-height: 420px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                    
                    <!-- Full Background Image -->
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" class="card-img w-100 h-100 object-fit-cover position-absolute top-0 start-0" alt="{{ $article->title }}">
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
                             @php
                                $computedStatus = $article->computed_status;
                                $statusClass = match($computedStatus) {
                                    'published' => 'bg-success text-white',
                                    'coming_soon' => 'bg-warning text-dark',
                                    default => 'bg-secondary text-white'
                                };
                                $statusLabel = match($computedStatus) {
                                    'published' => 'Released',
                                    'coming_soon' => 'Coming Soon',
                                    default => 'Expired'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }} rounded-pill px-3 py-2 shadow-sm backdrop-blur" style="backdrop-filter: blur(4px); background-opacity: 0.8 !important;">
                                {{ $statusLabel }}
                            </span>

                            <div class="dropdown">
                                <button class="btn btn-dark bg-opacity-50 text-white rounded-circle p-0 d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; backdrop-filter: blur(4px);" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end futuristic-dropdown">
                                    <li><a class="dropdown-item" href="{{ route('admin.articles.edit', $article) }}"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                    <li>
                                        <form action="{{ route('admin.articles.toggle-featured', $article) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                @if($article->is_featured)
                                                    <i class="bi bi-eye-slash me-2"></i>Hide from Public
                                                @else
                                                    <i class="bi bi-eye me-2"></i>Show on Public
                                                @endif
                                            </button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" 
                                              onsubmit="return confirmAction(event)"
                                              data-confirm-title="Delete Article?"
                                              data-confirm-text="This article will be permanently deleted."
                                              data-confirm-button="Yes, Delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Bottom Content -->
                        <div class="mt-auto">
                            <!-- Promo Badge if exists -->
                            @if($article->promo_code)
                                <div class="mb-2">
                                    <span class="badge" style="background: rgba(139, 92, 246, 0.2); color: #c4b5fd; border: 1px solid rgba(139, 92, 246, 0.3);">
                                       <i class="bi bi-ticket-perforated"></i> Voucher: {{ $article->promo_code }} ({{ $article->promo_discount_percent }}%)
                                    </span>
                                </div>
                            @endif

                            <h4 class="card-title text-white fw-bold mb-2 lh-sm">{{ $article->title }}</h4>
                            <p class="card-text text-white-50 small mb-3">
                                {{ Str::limit(strip_tags($article->content), 80) }}
                            </p>
                            
                            <div class="d-flex align-items-center text-white-50 small">
                                <i class="bi bi-calendar3 me-2"></i>
                                @if($article->publish_from && $article->publish_to)
                                    <span>{{ $article->publish_from->format('M d') }} — {{ $article->publish_to->format('M d, Y') }}</span>
                                @else
                                    <span>{{ $article->created_at->format('M d, Y') }}</span>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="display-1 text-muted opacity-25 mb-3"><i class="bi bi-journal-x"></i></div>
                    <h4 class="text-muted">No articles found</h4>
                    <p class="text-secondary mb-4">Create your first article to display news or events.</p>

                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#createArticleModal">
                        <i class="bi bi-plus-lg me-2"></i>Create New Article
                    </button>
                </div>
            </div>
        @endforelse
    </div>
    </div>

    <!-- Article & Events Detail Table -->
    <div class="card border-0 rounded-4 mt-4 mb-5" style="background: linear-gradient(145deg, rgba(30, 41, 59, 0.4) 0%, rgba(15, 23, 42, 0.6) 100%); border: 1px solid rgba(59, 130, 246, 0.1) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
        <div class="card-header border-bottom bg-transparent p-4" style="border-color: rgba(255,255,255,0.05) !important;">
            <h5 class="text-white m-0 fw-semibold" style="font-size: 16px;"><i class="bi bi-list-nested me-2 text-primary"></i>Detail & Deskripsi Berita</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
            <table class="table flat-table mb-0">
                <thead>
                    <tr>
                        <th>ARTICLE TITLE</th>
                        <th>STATUS</th>
                        <th>PUBLISH DATE</th>
                        <th>PROMO/VOUCHER</th>
                        <th class="text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $article)
                    <tr>
                        <td>
                            <div class="fw-bold text-white mb-1" style="font-size: 14px;">{{ $article->title }}</div>
                            <div class="text-muted" style="font-size: 12px; max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ strip_tags($article->content) }}
                            </div>
                        </td>
                        <td>
                            @php
                                $computedStatus = $article->computed_status;
                            @endphp
                            @if($computedStatus == 'published')
                                <span class="flat-badge active">Released</span>
                            @elseif($computedStatus == 'coming_soon')
                                <span class="flat-badge pending" style="border: 1px solid #eab308; color: #eab308; background: rgba(234, 179, 8, 0.1);">Coming Soon</span>
                            @else
                                <span class="flat-badge inactive">Expired</span>
                            @endif
                        </td>
                        <td style="color: #94a3b8; font-size: 13px;">
                            @if($article->publish_from)
                                {{ $article->publish_from->format('d M Y') }} - {{ $article->publish_to->format('d M Y') }}
                            @else
                                {{ $article->created_at->format('d M Y') }}
                            @endif
                        </td>
                        <td style="color: #94a3b8; font-size: 13px;">
                            @if($article->promo_code)
                                <span class="badge" style="background: rgba(139, 92, 246, 0.15); color: #c4b5fd; border: 1px solid rgba(139, 92, 246, 0.3);">
                                    {{ $article->promo_code }} ({{ $article->promo_discount_percent }}%)
                                </span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn-flat action-edit">
                                    <i class="bi bi-pencil-fill" style="font-size: 12px;"></i>
                                </a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline"
                                      onsubmit="return confirmAction(event)"
                                      data-confirm-title="Hapus Berita?"
                                      data-confirm-text="Berita ini akan dihapus permanen.">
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
                        <td colspan="5" class="text-center text-muted py-4">Tidak ada data berita.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $articles->links() }}
    </div>

    <!-- Create Article Modal -->
    <div class="modal fade" id="createArticleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-custom-width">
            <div class="modal-content futuristic-modal" style="background: rgba(30, 41, 59, 0.95); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1);">
                <div class="modal-header border-bottom border-secondary">
                    <h5 class="modal-title text-white">Create New Article</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label text-white">Article Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control bg-dark text-white border-secondary" placeholder="Enter article title" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Content <span class="text-danger">*</span></label>
                            <textarea name="content" class="form-control bg-dark text-white border-secondary" rows="5" placeholder="Write your content here..." required></textarea>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-white-50">Publish From <span class="text-danger">*</span></label>
                                <input type="date" name="publish_from" class="form-control bg-dark text-white border-secondary" required value="{{ old('publish_from', now()->format('Y-m-d')) }}">
                                <div class="form-text text-muted small">Artikel mulai ditampilkan</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-white-50">Publish To <span class="text-danger">*</span></label>
                                <input type="date" name="publish_to" class="form-control bg-dark text-white border-secondary" required value="{{ old('publish_to', now()->addMonth()->format('Y-m-d')) }}">
                                <div class="form-text text-muted small">Artikel berakhir & menjadi privat</div>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-5">
                                <label class="form-label text-white-50">Kode Promo (Opsional)</label>
                                <input type="text" name="promo_code" class="form-control bg-dark text-white border-secondary" placeholder="Cth: MERDEKA50" value="{{ old('promo_code') }}" style="text-transform: uppercase;">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-white-50">Diskon (%)</label>
                                <input type="number" name="promo_discount_percent" class="form-control bg-dark text-white border-secondary" placeholder="Cth: 50" min="1" max="100" value="{{ old('promo_discount_percent') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-white-50">Limit Kuota</label>
                                <input type="number" name="promo_max_uses" class="form-control bg-dark text-white border-secondary" placeholder="Kosongkan = Tanpa limit" min="1" value="{{ old('promo_max_uses') }}">
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label text-white-50">Featured Image</label>
                            <input type="file" name="image" class="form-control bg-dark text-white border-secondary" accept="image/*">
                        </div>

                        <div class="form-check form-switch mt-3">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="modal_is_featured" value="1">
                            <label class="form-check-label text-white small" for="modal_is_featured">Show on Public Home</label>
                        </div>
                    </div>
                    <div class="modal-footer border-top border-secondary">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Publish Article</button>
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
    function updateFileName(input) {
        // Since we are using standard file input now, we don't need to manually update text
        // But if we revert to custom box, we need it. 
        // The current implementation uses standard file input, so this might be redundant EXCEPT 
        // if I changed it back to custom in previous turn. 
        // Let's check the current state of file input.
        // It is: <input type="file" ... class="form-control ...">
        // So standard input does not need JS to update text. 
        // However, I will keep the function just in case we switch back or for safety if onchange is still there.
    }

    @if($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            var myModal = new bootstrap.Modal(document.getElementById('createArticleModal'));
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
.article-scroll-container::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 6px;
}
.article-scroll-container::-webkit-scrollbar-thumb {
    background: rgba(59, 130, 246, 0.3);
    border-radius: 6px;
    border: 2px solid #0f172a;
}
.article-scroll-container::-webkit-scrollbar-thumb:hover {
    background: rgba(59, 130, 246, 0.6);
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
