@extends('admin.layout.app')

@section('page-title', 'Riwayat Promo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h3 mb-0 text-white fw-bold">Riwayat Redeem Voucher</h2>
        <p class="text-muted mb-0">Melacak daftar pelanggan yang telah menggunakan kode voucher diskon.</p>
    </div>
</div>

<div class="admin-table mb-4">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th class="py-3 px-4">ID TRX</th>
                    <th class="py-3 px-4">Tanggal Redeem</th>
                    <th class="py-3 px-4">Pelanggan</th>
                    <th class="py-3 px-4">Kode Promo</th>
                    <th class="py-3 px-4">Event / Artikel</th>
                    <th class="py-3 px-4">Status</th>
                </tr>
            </thead>
            <tbody>
                    @forelse($transactions as $transaction)
                        @php
                            $article = \App\Models\Article::where('promo_code', $transaction->promo_code)->first();
                        @endphp
                        <tr>
                            <td class="py-3 px-4">
                                <span class="text-muted" style="font-family: monospace; font-size: 0.85rem;">{{ $transaction->transaction_code }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="text-white fw-medium">{{ $transaction->created_at->format('d M Y') }}</div>
                                <div class="text-muted small">{{ $transaction->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="text-white fw-medium">{{ $transaction->user->name ?? 'Unknown User' }}</div>
                                <div class="text-muted" style="font-size: 0.8rem;">{{ $transaction->user->email ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="badge" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); font-size: 0.85rem; padding: 6px 10px;">
                                    <i class="bi bi-ticket-perforated me-1"></i> {{ $transaction->promo_code }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="text-white text-truncate" style="max-width: 200px;">{{ $article->title ?? 'Event Tidak Ditemukan' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                @if($transaction->status == 'success')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25" style="padding: 6px 10px;">
                                        <i class="bi bi-check-circle me-1"></i> Dibayar
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25" style="padding: 6px 10px;">
                                        <i class="bi bi-clock me-1"></i> Diklaim (Pending)
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i>
                                Belum ada pelanggan yang menukarkan kode promo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
        </table>
    </div>
</div>

@if($transactions->hasPages())
    <div class="d-flex justify-content-end mt-3">
        {{ $transactions->links('pagination::bootstrap-5') }}
    </div>
@endif

@endsection
