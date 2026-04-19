@extends('layouts.app')

@section('title', 'Support - Netify')

@section('content')
<div class="supp-page">

    <!-- ══════════════════ HERO HEADER ══════════════════ -->
    <div class="supp-hero">
        <div class="supp-hero-bg">
            <div class="supp-orb supp-orb-1"></div>
            <div class="supp-orb supp-orb-2"></div>
            <div class="supp-hero-grid"></div>
        </div>
        <div class="supp-hero-content">
            <div class="supp-hero-badge"><span class="supp-live-dot"></span> Support Center</div>
            <h1 class="supp-hero-title">Bagaimana kami bisa<br><span class="supp-gradient-text">membantu Anda?</span></h1>
            <p class="supp-hero-sub">Tim kami siap membantu 24/7. Buat tiket dan kami akan segera merespons.</p>

            <!-- Quick Stats -->
            <div class="supp-hero-stats">
                <div class="supp-hstat">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <span><strong>< 2 jam</strong> Respons Urgent</span>
                </div>
                <div class="supp-hstat-div"></div>
                <div class="supp-hstat">
                    <i class="bi bi-clock-fill"></i>
                    <span><strong>24 jam</strong> Respons Normal</span>
                </div>
                <div class="supp-hstat-div"></div>
                <div class="supp-hstat">
                    <i class="bi bi-headset"></i>
                    <span><strong>24/7</strong> Tim Siap</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ══════════════════ MAIN BODY ══════════════════ -->
    <div class="supp-body">

        <!-- ─── LEFT: CREATE TICKET ─── -->
        <div class="supp-left">
            <div class="supp-create-card">
                <div class="supp-create-header">
                    <div class="supp-create-icon"><i class="bi bi-plus-circle-fill"></i></div>
                    <div>
                        <h2 class="supp-create-title">Buat Tiket Baru</h2>
                        <p class="supp-create-sub">Isi detail masalah Anda di bawah ini</p>
                    </div>
                </div>

                <form action="{{ route('customer.support.ticket.create') }}" method="POST" id="ticketForm">
                    @csrf

                    <!-- Category Cards -->
                    <div class="supp-field-label"><i class="bi bi-tag-fill"></i> Tipe Permintaan <span class="req">*</span></div>
                    <div class="supp-category-grid">
                        <label class="supp-cat-card" data-cat="technical">
                            <input type="radio" name="category" value="technical" required>
                            <div class="supp-cat-inner">
                                <div class="supp-cat-icon" style="background:rgba(239,68,68,0.15);color:#ef4444;"><i class="bi bi-tools"></i></div>
                                <div class="supp-cat-name">Technical</div>
                            </div>
                        </label>
                        <label class="supp-cat-card" data-cat="billing">
                            <input type="radio" name="category" value="billing">
                            <div class="supp-cat-inner">
                                <div class="supp-cat-icon" style="background:rgba(16,185,129,0.15);color:#10b981;"><i class="bi bi-credit-card-fill"></i></div>
                                <div class="supp-cat-name">Billing</div>
                            </div>
                        </label>
                        <label class="supp-cat-card" data-cat="service">
                            <input type="radio" name="category" value="service">
                            <div class="supp-cat-inner">
                                <div class="supp-cat-icon" style="background:rgba(99,102,241,0.15);color:#6366f1;"><i class="bi bi-wifi"></i></div>
                                <div class="supp-cat-name">Layanan</div>
                            </div>
                        </label>
                        <label class="supp-cat-card" data-cat="general">
                            <input type="radio" name="category" value="general">
                            <div class="supp-cat-inner">
                                <div class="supp-cat-icon" style="background:rgba(245,158,11,0.15);color:#f59e0b;"><i class="bi bi-chat-dots-fill"></i></div>
                                <div class="supp-cat-name">Umum</div>
                            </div>
                        </label>
                    </div>

                    <!-- Priority -->
                    <div class="supp-field-label" style="margin-top:20px;"><i class="bi bi-flag-fill"></i> Prioritas <span class="req">*</span></div>
                    <div class="supp-priority-row">
                        <label class="supp-prio-btn" data-prio="low">
                            <input type="radio" name="priority" value="low">
                            <span><i class="bi bi-circle-fill" style="color:#10b981; font-size:8px;"></i> Low</span>
                        </label>
                        <label class="supp-prio-btn" data-prio="medium">
                            <input type="radio" name="priority" value="medium" checked>
                            <span><i class="bi bi-circle-fill" style="color:#f59e0b; font-size:8px;"></i> Medium</span>
                        </label>
                        <label class="supp-prio-btn" data-prio="high">
                            <input type="radio" name="priority" value="high">
                            <span><i class="bi bi-circle-fill" style="color:#ef4444; font-size:8px;"></i> High</span>
                        </label>
                    </div>

                    <!-- Subject -->
                    <div class="supp-field-label" style="margin-top:20px;"><i class="bi bi-pencil-fill"></i> Subjek <span class="req">*</span></div>
                    <input type="text" name="subject" class="supp-input" placeholder="Deskripsikan masalah Anda secara singkat..." required>

                    <!-- Message -->
                    <div class="supp-field-label" style="margin-top:16px;"><i class="bi bi-chat-text-fill"></i> Pesan</div>
                    <textarea name="message" class="supp-input supp-textarea" rows="4" placeholder="Berikan detail lebih lengkap tentang masalah Anda..." required></textarea>

                    <!-- Actions -->
                    <div class="supp-form-actions">
                        <button type="submit" class="supp-btn-submit">
                            <i class="bi bi-send-fill"></i> Kirim Tiket
                        </button>
                        <a href="{{ route('customer.home') }}" class="supp-btn-back">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>

            <!-- SLA Card -->
            <div class="supp-sla-card">
                <div class="supp-sla-title"><i class="bi bi-shield-check-fill"></i> SLA Commitment</div>
                <div class="supp-sla-item">
                    <span class="supp-sla-prio supp-prio-high">🔴 High</span>
                    <div class="supp-sla-bar-wrap">
                        <div class="supp-sla-bar" style="width:95%; background:linear-gradient(90deg,#ef4444,#f97316);"></div>
                    </div>
                    <span class="supp-sla-time">< 2 jam</span>
                </div>
                <div class="supp-sla-item">
                    <span class="supp-sla-prio supp-prio-med">🟡 Medium</span>
                    <div class="supp-sla-bar-wrap">
                        <div class="supp-sla-bar" style="width:60%; background:linear-gradient(90deg,#f59e0b,#fbbf24);"></div>
                    </div>
                    <span class="supp-sla-time">< 8 jam</span>
                </div>
                <div class="supp-sla-item">
                    <span class="supp-sla-prio supp-prio-low">🟢 Low</span>
                    <div class="supp-sla-bar-wrap">
                        <div class="supp-sla-bar" style="width:30%; background:linear-gradient(90deg,#10b981,#34d399);"></div>
                    </div>
                    <span class="supp-sla-time">< 24 jam</span>
                </div>
            </div>
        </div>

        <!-- ─── RIGHT: HISTORY + FAQ ─── -->
        <div class="supp-right">

            <!-- History -->
            <div class="supp-history-card">
                <div class="supp-history-header">
                    <div>
                        <h3 class="supp-section-title"><i class="bi bi-clock-history"></i> Riwayat Support</h3>
                        <p class="supp-section-sub">Tiket support terbaru Anda</p>
                    </div>
                    <div class="supp-ticket-count">{{ $tickets->count() }} Tiket</div>
                </div>

                @forelse($tickets as $ticket)
                <a href="{{ route('customer.support.ticket.show', $ticket) }}" class="supp-ticket-row">
                    <div class="supp-ticket-left">
                        <div class="supp-ticket-icon
                            @if($ticket->status=='open') tick-open
                            @elseif($ticket->status=='answered') tick-answered
                            @else tick-closed @endif">
                            @if($ticket->status=='open')<i class="bi bi-circle-fill"></i>
                            @elseif($ticket->status=='answered')<i class="bi bi-check-circle-fill"></i>
                            @else<i class="bi bi-x-circle-fill"></i>@endif
                        </div>
                        <div>
                            <div class="supp-ticket-subject">{{ $ticket->subject }}</div>
                            <div class="supp-ticket-meta">
                                <span class="supp-ticket-no">#{{ str_pad($ticket->id, 8, '0', STR_PAD_LEFT) }}</span>
                                <span>·</span>
                                <span class="supp-cat-pill supp-cat-{{ $ticket->category }}">{{ ucfirst($ticket->category) }}</span>
                                <span>·</span>
                                <span>{{ $ticket->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="supp-ticket-right">
                        <div class="supp-status-badge
                            @if($ticket->status=='open') sb-open
                            @elseif($ticket->status=='answered') sb-answered
                            @else sb-closed @endif">
                            @if($ticket->status=='open')In Process
                            @elseif($ticket->status=='answered')Answered
                            @else Closed @endif
                        </div>
                        @if($ticket->priority=='high')
                            <div class="supp-prio-tag prio-high"><i class="bi bi-exclamation-triangle-fill"></i> High</div>
                        @elseif($ticket->priority=='medium')
                            <div class="supp-prio-tag prio-med"><i class="bi bi-dash-circle-fill"></i> Medium</div>
                        @else
                            <div class="supp-prio-tag prio-low"><i class="bi bi-info-circle-fill"></i> Low</div>
                        @endif
                        <i class="bi bi-chevron-right supp-tick-arrow"></i>
                    </div>
                </a>
                @empty
                <div class="supp-empty">
                    <div class="supp-empty-icon"><i class="bi bi-inbox"></i></div>
                    <div class="supp-empty-title">Belum ada tiket</div>
                    <div class="supp-empty-sub">Buat tiket pertama Anda jika mengalami masalah</div>
                </div>
                @endforelse
            </div>

            <!-- FAQ -->
            <div class="supp-faq-card">
                <h3 class="supp-section-title"><i class="bi bi-patch-question-fill"></i> Pertanyaan Umum</h3>
                <p class="supp-section-sub" style="margin-bottom:20px;">Jawaban untuk pertanyaan yang sering ditanyakan</p>

                @php $faqs = [
                    ['q'=>'Bagaimana tiket diproses?', 'a'=>'Isi formulir dengan detail masalah Anda. Tim support kami akan meninjau dan memberikan respons sesuai tingkat prioritas tiket Anda.'],
                    ['q'=>'Berapa lama waktu respons?', 'a'=>'Tiket High Priority direspons dalam 2 jam. Tiket Medium dalam 8 jam. Tiket Low dalam 24 jam. Tim kami beroperasi 24/7.'],
                    ['q'=>'Apakah bisa mengubah prioritas tiket?', 'a'=>'Setelah tiket dikirim, prioritas tidak dapat diubah sendiri. Namun Anda bisa meminta perubahan prioritas dengan membalas tiket yang ada.'],
                    ['q'=>'Bagaimana cara melacak status tiket?', 'a'=>'Anda dapat melihat status tiket di riwayat support di halaman ini. Klik tiket untuk melihat detail percakapan dan pembaruan status.'],
                ]; @endphp

                <div class="supp-faq-list" id="faqList">
                    @foreach($faqs as $i => $faq)
                    <div class="supp-faq-item" id="faq{{ $i }}">
                        <button class="supp-faq-q" onclick="toggleFaq({{ $i }})">
                            <span>{{ $faq['q'] }}</span>
                            <div class="supp-faq-icon"><i class="bi bi-plus-lg"></i></div>
                        </button>
                        <div class="supp-faq-a" id="faqA{{ $i }}">
                            <p>{{ $faq['a'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>

<script>
// Category cards
document.querySelectorAll('.supp-cat-card').forEach(card => {
    card.addEventListener('click', () => {
        document.querySelectorAll('.supp-cat-card').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
    });
});

// Priority buttons
document.querySelectorAll('.supp-prio-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.supp-prio-btn').forEach(b => b.classList.remove('selected'));
        btn.classList.add('selected');
    });
});
// Init medium selected
document.querySelector('.supp-prio-btn[data-prio="medium"]').classList.add('selected');

// FAQ toggle
function toggleFaq(i) {
    const item = document.getElementById('faq' + i);
    const answer = document.getElementById('faqA' + i);
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.supp-faq-item').forEach(it => {
        it.classList.remove('open');
        it.querySelector('.supp-faq-a').style.maxHeight = null;
    });
    if (!isOpen) {
        item.classList.add('open');
        answer.style.maxHeight = answer.scrollHeight + 'px';
    }
}
</script>

<style>
.supp-page { width:100%; padding: 0 0 80px 50px; }

/* ══════ HERO ══════ */
.supp-hero {
    position:relative; border-radius:24px; overflow:hidden;
    padding:44px 44px 36px; margin-bottom:28px;
    background:linear-gradient(135deg, #080f1f 0%, #0e1529 40%, #070e20 100%);
    border:1px solid rgba(99,102,241,0.2);
    box-shadow:0 20px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.04);
}
.supp-hero-bg { position:absolute; inset:0; pointer-events:none; }
.supp-orb { position:absolute; border-radius:50%; filter:blur(80px); }
.supp-orb-1 { width:400px; height:400px; background:rgba(99,102,241,0.12); top:-120px; right:-60px; animation:sOrbFloat 12s ease-in-out infinite alternate; }
.supp-orb-2 { width:250px; height:250px; background:rgba(16,185,129,0.08); bottom:-60px; left:200px; animation:sOrbFloat 9s ease-in-out infinite alternate-reverse; }
.supp-hero-grid {
    position:absolute; inset:0;
    background-image:linear-gradient(rgba(99,102,241,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(99,102,241,0.04) 1px,transparent 1px);
    background-size:50px 50px;
}
@keyframes sOrbFloat { from{transform:translate(0,0) scale(1);} to{transform:translate(-30px,20px) scale(1.1);} }

.supp-hero-content { position:relative; z-index:2; }
.supp-hero-badge {
    display:inline-flex; align-items:center; gap:7px; padding:5px 14px; border-radius:20px;
    background:rgba(99,102,241,0.12); border:1px solid rgba(99,102,241,0.3);
    font-size:11px; font-weight:700; color:#818cf8; text-transform:uppercase; letter-spacing:1px;
    margin-bottom:16px;
}
.supp-live-dot { width:7px; height:7px; background:#10b981; border-radius:50%; animation:livePulse 1.5s infinite; }
@keyframes livePulse { 0%,100%{opacity:1;box-shadow:0 0 0 0 rgba(16,185,129,0.4)} 50%{opacity:0.7;box-shadow:0 0 0 4px rgba(16,185,129,0)} }
.supp-hero-title { font-size:32px; font-weight:800; color:white; margin:0 0 10px; line-height:1.25; }
.supp-gradient-text { background:linear-gradient(135deg,#818cf8,#34d399); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
.supp-hero-sub { color:#64748b; font-size:15px; margin-bottom:28px; max-width:500px; }
.supp-hero-stats { display:flex; align-items:center; gap:20px; flex-wrap:wrap; }
.supp-hstat { display:flex; align-items:center; gap:8px; color:#94a3b8; font-size:13px; }
.supp-hstat i { color:#6366f1; font-size:16px; }
.supp-hstat strong { color:white; }
.supp-hstat-div { width:1px; height:24px; background:rgba(255,255,255,0.08); }

/* Alert */
.supp-alert-success {
    display:flex; align-items:center; gap:12px; padding:14px 18px;
    background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.25);
    border-radius:14px; color:#10b981; font-size:14px; margin-bottom:20px;
}
.supp-alert-success button { margin-left:auto; background:none; border:none; color:#10b981; cursor:pointer; }

/* ══════ BODY ══════ */
.supp-body { display:grid; grid-template-columns:380px 1fr; gap:24px; }

/* ── LEFT ── */
/* Create Card */
.supp-create-card {
    background:rgba(15,23,42,0.7); border:1px solid rgba(255,255,255,0.07);
    border-radius:20px; padding:26px; margin-bottom:20px;
    backdrop-filter:blur(10px);
}
.supp-create-header { display:flex; align-items:center; gap:14px; margin-bottom:24px; padding-bottom:18px; border-bottom:1px solid rgba(255,255,255,0.07); }
.supp-create-icon { width:44px; height:44px; border-radius:14px; background:rgba(99,102,241,0.15); color:#6366f1; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
.supp-create-title { font-size:18px; font-weight:700; color:white; margin:0 0 3px; }
.supp-create-sub { color:#64748b; font-size:13px; margin:0; }

/* Category grid */
.supp-field-label { font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:1px; margin-bottom:10px; display:flex; align-items:center; gap:6px; }
.supp-field-label i { color:#6366f1; }
.req { color:#ef4444; }
.supp-category-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:4px; }
.supp-cat-card { cursor:pointer; }
.supp-cat-card input { display:none; }
.supp-cat-inner { display:flex; align-items:center; gap:10px; padding:12px 14px; background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.08); border-radius:12px; transition:all 0.25s; }
.supp-cat-card:hover .supp-cat-inner, .supp-cat-card.selected .supp-cat-inner { border-color:rgba(99,102,241,0.4); background:rgba(99,102,241,0.08); }
.supp-cat-icon { width:32px; height:32px; border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:15px; flex-shrink:0; }
.supp-cat-name { color:#e2e8f0; font-size:13px; font-weight:600; }

/* Priority */
.supp-priority-row { display:flex; gap:8px; }
.supp-prio-btn { cursor:pointer; flex:1; }
.supp-prio-btn input { display:none; }
.supp-prio-btn span { display:flex; align-items:center; justify-content:center; gap:6px; padding:10px; background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08); border-radius:10px; color:#94a3b8; font-size:13px; font-weight:600; transition:all 0.25s; }
.supp-prio-btn:hover span, .supp-prio-btn.selected span { background:rgba(255,255,255,0.08); border-color:rgba(255,255,255,0.2); color:white; }

/* Input */
.supp-input { width:100%; background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08); border-radius:11px; color:white; padding:11px 14px; font-size:14px; outline:none; transition:all 0.25s; font-family:inherit; }
.supp-input:focus { border-color:rgba(99,102,241,0.5); background:rgba(99,102,241,0.06); box-shadow:0 0 0 3px rgba(99,102,241,0.1); }
.supp-input::placeholder { color:#334155; }
.supp-textarea { resize:vertical; min-height:100px; }
.supp-form-actions { display:flex; gap:10px; margin-top:20px; }
.supp-btn-submit {
    flex:1; display:flex; align-items:center; justify-content:center; gap:8px;
    padding:13px; border:none; border-radius:12px;
    background:linear-gradient(135deg,#6366f1,#8b5cf6); color:white;
    font-size:14px; font-weight:700; cursor:pointer; transition:all 0.3s;
    box-shadow:0 4px 16px rgba(99,102,241,0.3);
}
.supp-btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(99,102,241,0.5); }
.supp-btn-back { display:flex; align-items:center; gap:6px; padding:13px 18px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:12px; color:#94a3b8; font-size:14px; font-weight:600; text-decoration:none; transition:all 0.25s; white-space:nowrap; }
.supp-btn-back:hover { background:rgba(255,255,255,0.09); color:white; }

/* SLA Card */
.supp-sla-card { background:rgba(15,23,42,0.7); border:1px solid rgba(255,255,255,0.07); border-radius:20px; padding:20px; backdrop-filter:blur(10px); }
.supp-sla-title { font-size:13px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:1px; margin-bottom:16px; display:flex; align-items:center; gap:7px; }
.supp-sla-title i { color:#10b981; }
.supp-sla-item { display:flex; align-items:center; gap:12px; margin-bottom:12px; }
.supp-sla-item:last-child { margin-bottom:0; }
.supp-sla-prio { font-size:12px; font-weight:600; color:#e2e8f0; width:80px; flex-shrink:0; }
.supp-sla-bar-wrap { flex:1; height:5px; background:rgba(255,255,255,0.07); border-radius:3px; overflow:hidden; }
.supp-sla-bar { height:100%; border-radius:3px; animation:barGrow 1.5s ease-out forwards; transform-origin:left; }
@keyframes barGrow { from{transform:scaleX(0);} to{transform:scaleX(1);} }
.supp-sla-time { font-size:12px; color:#64748b; width:60px; text-align:right; flex-shrink:0; }

/* ── RIGHT ── */
.supp-history-card { background:rgba(15,23,42,0.7); border:1px solid rgba(255,255,255,0.07); border-radius:20px; padding:24px; margin-bottom:20px; backdrop-filter:blur(10px); }
.supp-history-header { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:20px; }
.supp-section-title { font-size:17px; font-weight:700; color:white; margin:0 0 5px; display:flex; align-items:center; gap:8px; }
.supp-section-title i { color:#6366f1; }
.supp-section-sub { color:#475569; font-size:13px; margin:0; }
.supp-ticket-count { background:rgba(99,102,241,0.15); border:1px solid rgba(99,102,241,0.2); color:#818cf8; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700; }

/* Ticket rows */
.supp-ticket-row {
    display:flex; align-items:center; justify-content:space-between; gap:12px;
    padding:14px 16px; background:rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.05);
    border-radius:14px; margin-bottom:8px; text-decoration:none;
    transition:all 0.25s; cursor:pointer;
}
.supp-ticket-row:hover { background:rgba(255,255,255,0.06); border-color:rgba(99,102,241,0.3); transform:translateX(3px); }
.supp-ticket-left { display:flex; align-items:center; gap:12px; min-width:0; flex:1; }
.supp-ticket-icon { width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0; }
.tick-open    { background:rgba(245,158,11,0.15); color:#f59e0b; }
.tick-answered{ background:rgba(16,185,129,0.15); color:#10b981; }
.tick-closed  { background:rgba(100,116,139,0.15); color:#64748b; }
.supp-ticket-subject { color:#e2e8f0; font-weight:600; font-size:14px; margin-bottom:5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:300px; }
.supp-ticket-meta { display:flex; align-items:center; gap:6px; color:#475569; font-size:11px; flex-wrap:wrap; }
.supp-ticket-no { color:#6366f1; font-family:monospace; font-weight:600; }
.supp-cat-pill { padding:2px 8px; border-radius:20px; font-weight:600; background:rgba(99,102,241,0.1); color:#818cf8; }
.supp-cat-pill.supp-cat-technical { background:rgba(239,68,68,0.1); color:#fca5a5; }
.supp-cat-pill.supp-cat-billing   { background:rgba(16,185,129,0.1); color:#6ee7b7; }
.supp-cat-pill.supp-cat-service   { background:rgba(99,102,241,0.1); color:#a5b4fc; }
.supp-cat-pill.supp-cat-general   { background:rgba(245,158,11,0.1); color:#fcd34d; }

.supp-ticket-right { display:flex; align-items:center; gap:8px; flex-shrink:0; }
.supp-status-badge { padding:4px 10px; border-radius:20px; font-size:10px; font-weight:700; text-transform:uppercase; white-space:nowrap; }
.sb-open     { background:rgba(245,158,11,0.15); color:#f59e0b; }
.sb-answered { background:rgba(16,185,129,0.15); color:#10b981; }
.sb-closed   { background:rgba(100,116,139,0.12); color:#64748b; }
.supp-prio-tag { display:flex; align-items:center; gap:4px; padding:3px 8px; border-radius:20px; font-size:10px; font-weight:700; }
.prio-high { background:rgba(239,68,68,0.1); color:#fca5a5; }
.prio-med  { background:rgba(245,158,11,0.1); color:#fcd34d; }
.prio-low  { background:rgba(16,185,129,0.1); color:#6ee7b7; }
.supp-tick-arrow { color:#334155; font-size:12px; }

/* Empty */
.supp-empty { text-align:center; padding:48px 20px; }
.supp-empty-icon { font-size:48px; color:#1e293b; margin-bottom:12px; }
.supp-empty-title { color:#e2e8f0; font-size:16px; font-weight:600; margin-bottom:6px; }
.supp-empty-sub { color:#475569; font-size:13px; }

/* ── FAQ ── */
.supp-faq-card { background:rgba(15,23,42,0.7); border:1px solid rgba(255,255,255,0.07); border-radius:20px; padding:24px; backdrop-filter:blur(10px); }
.supp-faq-list { display:flex; flex-direction:column; gap:8px; }
.supp-faq-item { background:rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.06); border-radius:14px; overflow:hidden; transition:border-color 0.25s; }
.supp-faq-item.open { border-color:rgba(99,102,241,0.3); }
.supp-faq-q { display:flex; justify-content:space-between; align-items:center; gap:12px; width:100%; padding:16px 18px; background:none; border:none; color:#e2e8f0; font-size:14px; font-weight:600; cursor:pointer; text-align:left; transition:color 0.2s; }
.supp-faq-item.open .supp-faq-q { color:#818cf8; }
.supp-faq-icon { width:26px; height:26px; border-radius:8px; background:rgba(99,102,241,0.1); color:#6366f1; display:flex; align-items:center; justify-content:center; font-size:13px; flex-shrink:0; transition:transform 0.3s, background 0.2s; }
.supp-faq-item.open .supp-faq-icon { transform:rotate(45deg); background:rgba(99,102,241,0.2); }
.supp-faq-a { max-height:0; overflow:hidden; transition:max-height 0.35s ease; }
.supp-faq-a p { padding:0 18px 16px; color:#64748b; font-size:13px; line-height:1.6; margin:0; }
</style>
@endsection
