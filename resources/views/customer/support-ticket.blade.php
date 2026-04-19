@extends('layouts.app')

@section('title', 'Ticket #' . str_pad($ticket->id, 5, '0', STR_PAD_LEFT) . ' - Support')

@section('content')
<div class="cust-dash py-5" style="padding-left: 30px;">
<div class="container" style="max-width: 1660px;">
    <!-- AMBIENT GLOW -->
    <div class="cust-glow cust-glow-2"></div>

    <div class="mb-4">
        <a href="{{ route('customer.support') }}" class="text-decoration-none text-secondary d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Support Center
        </a>
    </div>

    <div class="row g-4">
        <!-- Ticket Information Sidebar (Desktop: Right, Mobile: Bottom) -->
        <div class="col-lg-3 order-lg-last">
            <div class="cust-card p-4 sticky-top" style="top: 90px; z-index: 1;">
                <h5 class="text-white mb-4">Ticket Information</h5>
                
                <div class="d-flex justify-content-between mb-3 border-bottom border-secondary pb-2" style="border-color: rgba(255,255,255,0.1) !important;">
                    <span class="text-secondary">Ticket ID</span>
                    <span class="text-white fw-mono">#{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
                
                <div class="d-flex justify-content-between mb-3 border-bottom border-secondary pb-2" style="border-color: rgba(255,255,255,0.1) !important;">
                    <span class="text-secondary">Status</span>
                    @if($ticket->status == 'open')
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill">Open</span>
                    @elseif($ticket->status == 'answered')
                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill">Answered</span>
                    @else
                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill">Closed</span>
                    @endif
                </div>
                
                <div class="d-flex justify-content-between mb-3 border-bottom border-secondary pb-2" style="border-color: rgba(255,255,255,0.1) !important;">
                    <span class="text-secondary">Category</span>
                    <span class="text-white text-capitalize">{{ $ticket->category }}</span>
                </div>
                
                <div class="d-flex justify-content-between mb-3 border-bottom border-secondary pb-2" style="border-color: rgba(255,255,255,0.1) !important;">
                    <span class="text-secondary">Priority</span>
                    <span class="text-white text-capitalize">{{ $ticket->priority }}</span>
                </div>

                <div class="d-flex justify-content-between mb-0">
                    <span class="text-secondary">Last Updated</span>
                    <span class="text-white small">{{ $ticket->updated_at->format('d M Y, H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Conversation Area -->
        <div class="col-lg-9">
            <div class="cust-card p-4">
                <h4 class="text-white mb-4 border-bottom border-secondary pb-3" style="border-color: rgba(255,255,255,0.1) !important;">
                    {{ $ticket->subject }}
                </h4>

                <!-- Initial Ticket Description -->
                <div class="d-flex gap-3 mb-5">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" 
                         style="width: 48px; height: 48px; font-size: 1.2rem;">
                         {{ strtoupper(substr($ticket->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="text-white fw-bold">{{ $ticket->user->name }}</span>
                            <span class="text-secondary small">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="text-white-50 p-3 rounded" style="background: rgba(255,255,255,0.05);">
                            No initial message content stored for ticket itself (only subject), see messages below.
                        </div>
                    </div>
                </div>

                <!-- Messages -->
                @forelse($messages as $message)
                    <div class="d-flex gap-3 mb-4 {{ $message->user_id == auth()->id() ? 'flex-row-reverse' : '' }}">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" 
                             style="width: 40px; height: 40px; font-size: 1rem; background: {{ $message->user_id == auth()->id() ? '#6366f1' : '#334155' }};">
                            {{ $message->user_id == auth()->id() ? strtoupper(substr($message->user->name, 0, 1)) : 'A' }}
                        </div>
                        
                        <div class="p-3 rounded-4" 
                             style="max-width: 80%; background: {{ $message->user_id == auth()->id() ? 'rgba(99, 102, 241, 0.2)' : 'rgba(255,255,255,0.05)' }}; border: 1px solid {{ $message->user_id == auth()->id() ? 'rgba(99, 102, 241, 0.3)' : 'rgba(255,255,255,0.1)' }};">
                            <div class="d-flex align-items-center gap-2 mb-1 {{ $message->user_id == auth()->id() ? 'justify-content-end' : '' }}">
                                @if($message->user_id == auth()->id())
                                <div class="dropdown me-2">
                                    <button class="btn btn-link text-white-50 p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-dark">
                                        <li><a class="dropdown-item" href="#" onclick="openEditModal({{ $message->id }}, {{ json_encode($message->message) }})">Edit</a></li>
                                        <li>
                                            <form action="{{ route('customer.support.message.delete', $message) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="confirmDelete(event)">Delete</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                                @endif
                                <span class="fw-bold small text-white">{{ $message->user_id == auth()->id() ? $message->user->name : 'Admin' }}</span>
                                <small class="text-secondary" style="font-size: 0.75rem;">{{ $message->created_at->format('d M H:i') }}</small>
                            </div>
                            <div class="text-white-50">{{ $message->message }}</div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">No messages found.</div>
                @endforelse

                <!-- Reply Form -->
                @if($ticket->status != 'closed')
                <div class="mt-5 pt-4 border-top border-secondary" style="border-color: rgba(255,255,255,0.1) !important;">
                    <h5 class="text-white mb-3">Reply</h5>
                    <form action="{{ route('customer.support.ticket.reply', $ticket) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="message" class="form-control cust-input" rows="4" placeholder="Type your reply here..." required></textarea>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary rounded-pill px-5">Send Reply</button>
                        </div>
                    </form>
                </div>
                @else
                <div class="mt-5 p-3 rounded text-center" style="background: rgba(255,255,255,0.05); border: 1px dashed rgba(255,255,255,0.1);">
                    <p class="text-secondary mb-0">This ticket is closed. If you need further assistance, please create a new ticket.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
</div>

<style>
    .cust-card {
        background: rgba(20, 20, 25, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        backdrop-filter: blur(10px);
    }
    .cust-input {
        background: rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
    }
    .cust-input:focus {
        background: rgba(0, 0, 0, 0.5);
        border-color: #6366f1;
        color: white;
        box-shadow: none;
    }
    .text-secondary {
        color: #a0a0b0 !important;
    }
    .fw-mono {
        font-family: 'Courier New', Courier, monospace;
    }
</style>
@endsection

<!-- Edit Message Modal -->
<div class="modal fade" id="editMessageModal" tabindex="-1" aria-hidden="true" data-bs-theme="dark">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content cust-card">
            <div class="modal-header border-bottom border-secondary" style="border-color: rgba(255,255,255,0.1) !important;">
                <h5 class="modal-title text-white">Edit Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editMessageForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <textarea name="message" id="editMessageInput" class="form-control cust-input text-white" rows="4" required></textarea>
                </div>
                <div class="modal-footer border-top border-secondary" style="border-color: rgba(255,255,255,0.1) !important;">
                    <button type="button" class="btn btn-ghost-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openEditModal(id, content) {
        document.getElementById('editMessageInput').value = content;
        // Construct the URL dynamically based on the current usage of named routes
        // Assuming the base URL structure; ideally use a named route generator in JS if available, but simple concatenation works for rigid routes
        // Or use a data attribute on the button, but updating action is fine.
        // Current route: /customer/support/message/{message}
        let form = document.getElementById('editMessageForm');
        form.action = "{{ url('/customer/support/message') }}/" + id;
        
        new bootstrap.Modal(document.getElementById('editMessageModal')).show();
    }
</script>
