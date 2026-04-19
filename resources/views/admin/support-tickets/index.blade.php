@extends('admin.layout.app')

@section('page-title', 'Support Tickets')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">Support Inbox</h1>
            <p class="text-muted mb-0">Manage customer support inquiries</p>
        </div>
        <div class="d-flex gap-2">
            <!-- Filter Dropdown -->
            <div class="dropdown">
                <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-filter me-2"></i>Filter
                </button>
                <div class="dropdown-menu dropdown-menu-end p-3" style="width: 300px;">
                    <form action="{{ route('admin.support.tickets') }}" method="GET">
                        <h6 class="dropdown-header px-0 text-uppercase small fw-bold mb-2">Filter Options</h6>
                        
                        <div class="mb-3">
                            <label class="form-label small text-muted">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">All Statuses</option>
                                <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                                <option value="answered" {{ request('status') == 'answered' ? 'selected' : '' }}>Answered</option>
                                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted">Priority</label>
                            <select name="priority" class="form-select form-select-sm">
                                <option value="">All Priorities</option>
                                <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                                <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted">Category</label>
                            <select name="category" class="form-select form-select-sm">
                                <option value="">All Categories</option>
                                <option value="technical" {{ request('category') == 'technical' ? 'selected' : '' }}>Technical</option>
                                <option value="billing" {{ request('category') == 'billing' ? 'selected' : '' }}>Billing</option>
                                <option value="general" {{ request('category') == 'general' ? 'selected' : '' }}>General</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="{{ route('admin.support.tickets') }}" class="text-muted small text-decoration-none">Reset</a>
                            <button type="submit" class="btn btn-primary btn-sm px-3">Apply</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <a href="{{ route('admin.support.tickets') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-clockwise me-2"></i>Refresh</a>
        </div>
    </div>
    
    <!-- Active Filters -->
    @if(request('status') || request('priority') || request('category'))
    <div class="mb-3 d-flex gap-2">
        @if(request('status'))
            <span class="badge bg-secondary d-flex align-items-center gap-2">
                Status: {{ ucfirst(request('status')) }} 
                <a href="{{ route('admin.support.tickets', request()->except('status')) }}" class="text-white"><i class="bi bi-x"></i></a>
            </span>
        @endif
        @if(request('priority'))
            <span class="badge bg-secondary d-flex align-items-center gap-2">
                Priority: {{ ucfirst(request('priority')) }} 
                <a href="{{ route('admin.support.tickets', request()->except('priority')) }}" class="text-white"><i class="bi bi-x"></i></a>
            </span>
        @endif
        @if(request('category'))
            <span class="badge bg-secondary d-flex align-items-center gap-2">
                Category: {{ ucfirst(request('category')) }} 
                <a href="{{ route('admin.support.tickets', request()->except('category')) }}" class="text-white"><i class="bi bi-x"></i></a>
            </span>
        @endif
        <a href="{{ route('admin.support.tickets') }}" class="small text-muted text-decoration-none align-self-center ms-1">Clear All</a>
    </div>
    @endif

    <!-- Roblox-style Inbox List -->
    <div class="admin-table" style="min-height: 600px;">
        <div class="p-3 px-4" style="border-bottom: 1px solid rgba(80, 140, 255, 0.08);">
            <div class="d-flex align-items-center small fw-bold" style="color: var(--text-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px;">
                <div style="width: 40px;"></div>
                <div style="flex: 1;">SENDER</div>
                <div style="width: 150px;" class="text-end">DATE</div>
                <div style="width: 50px;"></div>
            </div>
        </div>
        <div class="list-group list-group-flush">
            @forelse($tickets as $ticket)
                <div class="list-group-item bg-transparent p-0 action-item position-relative" style="border-bottom: 1px solid rgba(80, 140, 255, 0.05);">
                    <a href="{{ route('admin.support.tickets.show', $ticket) }}" class="text-decoration-none d-block px-4 py-3 h-100 w-100">
                        <div class="d-flex align-items-center gap-3">
                            <!-- Avatar -->
                            <div class="position-relative">
                                @if($ticket->user->profile_picture)
                                    <img src="{{ asset('storage/' . $ticket->user->profile_picture) }}" 
                                         alt="{{ $ticket->user->name }}" 
                                         class="rounded-circle object-fit-cover"
                                         style="width: 48px; height: 48px; border: 2px solid rgba(255,255,255,0.1);">
                                @else
                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold" 
                                         style="width: 48px; height: 48px; font-size: 18px; border: 2px solid rgba(255,255,255,0.1);">
                                        {{ strtoupper(substr($ticket->user->name, 0, 1)) }}
                                    </div>
                                @endif
                                
                                @if($ticket->status == 'open')
                                    <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-dark rounded-circle"></span>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex justify-content-between align-items-baseline mb-1">
                                    <h6 class="mb-0 text-white fw-bold text-truncate" style="max-width: 200px;">
                                        {{ $ticket->user->name }}
                                        <span class="text-muted fw-normal ms-2 small">#{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    </h6>
                                    <small class="text-muted ms-auto d-none d-md-block">{{ $ticket->created_at->diffForHumans() }}</small>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted text-truncate small pe-4" style="max-width: 600px;">
                                        <span class="text-white-50 fw-medium me-2">[{{ ucfirst($ticket->category) }}]</span>
                                        {{ $ticket->subject }} - 
                                        <span class="opacity-75">{{ $ticket->messages->first()->message ?? 'No message content' }}</span>
                                    </div>
                                    
                                    <!-- Status Badge for Mobile -->
                                    <div class="d-md-none">
                                        @if($ticket->status == 'open')
                                            <span class="badge bg-success small">Open</span>
                                        @elseif($ticket->status == 'answered')
                                            <span class="badge bg-info small">Answered</span>
                                        @else
                                            <span class="badge bg-secondary small">Closed</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>

                    <!-- Action Menu (Three Dots) -->
                    <div class="position-absolute top-50 end-0 translate-middle-y me-3 z-2">
                        <div class="dropdown">
                            <button class="btn btn-icon btn-ghost-light btn-sm rounded-circle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end futuristic-dropdown">
                                <li><a class="dropdown-item" href="{{ route('admin.support.tickets.show', $ticket) }}"><i class="bi bi-eye me-2"></i>View Details</a></li>
                                <li>
                                    <form action="{{ route('admin.support.tickets.close', $ticket) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-x-circle me-2"></i>Close Ticket</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <div class="mb-3 text-muted opacity-25" style="font-size: 4rem;"><i class="bi bi-inbox"></i></div>
                    <h5 class="text-white">No tickets found</h5>
                    <p class="text-muted">Your support inbox is empty.</p>
                </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @if($tickets->hasPages())
        <div class="py-3 px-4" style="border-top: 1px solid rgba(80, 140, 255, 0.08);">
            {{ $tickets->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    .list-group-item {
        transition: background-color 0.25s ease;
        border-color: transparent !important;
    }
    .list-group-item:hover {
        background-color: rgba(80, 140, 255, 0.04) !important;
    }
    .action-item:hover .btn-ghost-light {
        background: rgba(80, 140, 255, 0.1);
        color: #93b8ff;
    }
</style>
@endsection
