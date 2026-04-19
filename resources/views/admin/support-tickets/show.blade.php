@extends('admin.layout.app')

@section('page-title', 'Ticket #' . str_pad($ticket->id, 5, '0', STR_PAD_LEFT))

@section('content')
<div class="row g-4">
    <!-- Ticket Details & Conversation -->
    <div class="col-lg-8">
        <div class="mb-3">
            <a href="{{ route('admin.support.tickets') }}" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left me-1"></i> Back to Inbox</a>
        </div>
        
        <div class="card bg-dark border-secondary mb-4">
            <div class="card-header bg-transparent border-bottom border-secondary d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 text-white">{{ $ticket->subject }}</h5>
                @if($ticket->status == 'open')
                    <span class="badge bg-success">Open</span>
                @elseif($ticket->status == 'answered')
                    <span class="badge bg-info">Answered</span>
                @else
                    <span class="badge bg-secondary">Closed</span>
                @endif
            </div>
            <div class="card-body p-4">
                <div class="d-flex gap-3 mb-4 p-3 rounded" style="background: rgba(255, 255, 255, 0.05);">
                    @if($ticket->user->profile_picture)
                        <img src="{{ asset('storage/' . $ticket->user->profile_picture) }}" 
                             alt="{{ $ticket->user->name }}" 
                             class="rounded-circle object-fit-cover flex-shrink-0"
                             style="width: 48px; height: 48px; border: 2px solid rgba(255,255,255,0.1);">
                    @else
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" 
                             style="width: 48px; height: 48px; font-size: 18px;">
                            {{ strtoupper(substr($ticket->user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="fw-bold text-white">{{ $ticket->user->name }}</span>
                            <span class="text-muted small">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                            <span class="badge bg-outline-secondary small text-white-50 border border-secondary">Author</span>
                        </div>
                        <p class="text-white-50 mb-0">{{ $ticket->description ?? 'No description' }}</p>
                    </div>
                </div>

                <!-- Conversation Thread -->
                @foreach($messages as $message)
                    <div class="d-flex gap-3 mb-4 {{ $message->user_id == auth()->id() ? 'flex-row-reverse' : '' }}">
                        @if($message->user->profile_picture)
                            <img src="{{ asset('storage/' . $message->user->profile_picture) }}" 
                                 alt="{{ $message->user->name }}" 
                                 class="rounded-circle object-fit-cover flex-shrink-0"
                                 style="width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.2);">
                        @else
                            <div class="rounded-circle {{ $message->user_id == auth()->id() ? 'bg-primary' : 'bg-secondary' }} d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" 
                                 style="width: 40px; height: 40px; font-size: 16px;">
                                {{ strtoupper(substr($message->user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="p-3 rounded {{ $message->user_id == auth()->id() ? 'bg-primary text-white' : 'bg-dark border border-secondary text-white-50' }}" style="max-width: 80%;">
                            <div class="d-flex align-items-center gap-2 mb-1 {{ $message->user_id == auth()->id() ? 'justify-content-end' : '' }}">
                                @if($message->user_id == auth()->id())
                                <div class="dropdown">
                                    <button class="btn btn-link text-white-50 p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-dark">
                                        <li><a class="dropdown-item" href="#" onclick="openAdminEditModal({{ $message->id }}, {{ json_encode($message->message) }})">Edit</a></li>
                                        <li>
                                            <form action="{{ route('admin.support.messages.delete', $message) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirmAction(event)"
                                                  data-confirm-title="Hapus Pesan?"
                                                  data-confirm-text="Pesan ini akan dihapus secara permanen.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                                @endif
                                <span class="fw-bold small {{ $message->user_id == auth()->id() ? 'text-white' : 'text-white' }}">{{ $message->user->name }}</span>
                                <small class="{{ $message->user_id == auth()->id() ? 'text-white-50' : 'text-muted' }}" style="font-size: 10px;">{{ $message->created_at->format('d M H:i') }}</small>
                            </div>
                            <div class="small">{{ $message->message }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Reply Form -->
        @if($ticket->status != 'closed')
        <div class="card bg-dark border-secondary">
            <div class="card-body">
                <form action="{{ route('admin.support.tickets.reply', $ticket) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-white">Reply</label>
                        <textarea name="message" rows="4" class="form-control bg-dark text-white border-secondary" placeholder="Type your reply here..." required></textarea>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-send me-2"></i>Send Reply</button>
                    </div>
                </form>
            </div>
        </div>
        @else
        <div class="alert alert-secondary text-center">
            This ticket is closed. No further replies are allowed.
        </div>
        @endif
    </div>

    <!-- Sidebar Info -->
    <div class="col-lg-4">
        <div class="mb-3" style="visibility: hidden;">
             <a href="#" class="text-decoration-none small">&nbsp;</a>
        </div>
        <div class="card bg-dark border-secondary">
            <div class="card-header bg-transparent border-bottom border-secondary text-white">
                Ticket Info
            </div>
            <div class="card-body">
                <table class="table table-dark table-borderless small mb-0">
                    <tr>
                        <td class="text-muted">Ticket ID:</td>
                        <td class="text-end fw-mono">#{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Created:</td>
                        <td class="text-end">{{ $ticket->created_at->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Category:</td>
                        <td class="text-end"><span class="badge bg-secondary">{{ ucfirst($ticket->category) }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Priority:</td>
                        <td class="text-end">
                            @if($ticket->priority == 'high')
                                <span class="text-danger fw-bold">High</span>
                            @elseif($ticket->priority == 'medium')
                                <span class="text-warning fw-bold">Medium</span>
                            @else
                                <span class="text-success fw-bold">Low</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="mt-4">
             @if($ticket->status != 'closed')
            <form action="{{ route('admin.support.tickets.close', $ticket) }}" method="POST"
                  onsubmit="return confirmAction(event)"
                  data-confirm-title="Tutup Tiket?"
                  data-confirm-text="Apakah Anda yakin ingin menutup tiket ini? Pengguna tidak akan bisa membalas lagi."
                  data-confirm-button="Ya, Tutup Tiket"
                  data-confirm-color="#ef4444">
                @csrf
                <button class="btn btn-outline-danger w-100">
                    <i class="bi bi-x-circle me-2"></i>Close Ticket
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection

<!-- Edit Message Modal -->
<div class="modal fade" id="adminEditMessageModal" tabindex="-1" aria-hidden="true" data-bs-theme="dark">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title text-white">Edit Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="adminEditMessageForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <textarea name="message" id="adminEditMessageInput" class="form-control bg-dark text-white border-secondary" rows="4" required></textarea>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openAdminEditModal(id, content) {
        document.getElementById('adminEditMessageInput').value = content;
        let form = document.getElementById('adminEditMessageForm');
        form.action = "{{ url('/admin/support-messages') }}/" + id; // Construct URL for Admin route
        
        new bootstrap.Modal(document.getElementById('adminEditMessageModal')).show();
    }
</script>
