@extends('admin.layout.app')

@section('title', 'Broadcast Messages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0 text-white">Broadcast Messages</h2>
</div>

<div class="row">
    <div class="col-12">
        <div class="stats-card">
            <h5 class="text-white mb-4">Create New Broadcast</h5>
            <p class="text-muted mb-4">Send mass notifications or emails to all registered customers.</p>
            
            <form>
                <div class="mb-3">
                    <label class="form-label text-white">Subject</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" placeholder="Enter broadcast subject...">
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Message</label>
                    <textarea class="form-control bg-dark text-white border-secondary" rows="5" placeholder="Type your message here..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Target Audience</label>
                    <select class="form-select bg-dark text-white border-secondary">
                        <option>All Users</option>
                        <option>Active Customers</option>
                        <option>Suspended Customers</option>
                    </select>
                </div>
                <button type="button" class="btn btn-primary mt-2">
                    <i class="bi bi-send me-2"></i> Send Broadcast
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
