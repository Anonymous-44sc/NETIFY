@extends('layouts.app')

@section('title', 'Hubungi Kami - Netify')

@section('content')
<div class="pub-contact">

    <!-- ══════════ HERO ══════════ -->
    <section class="pc-hero">
        <div class="pc-hero-bg">
            <div class="pc-blob pc-blob-1"></div>
            <div class="pc-blob pc-blob-2"></div>
            <div class="pc-blob pc-blob-3"></div>
            <div class="pc-hero-mesh"></div>
        </div>
        <div class="container position-relative" style="z-index:2;">
            <div class="pc-hero-inner">
                <div class="pc-hero-badge"><i class="bi bi-envelope-heart-fill"></i> Tetap Terhubung</div>
                <h1 class="pc-hero-title">Kami Ingin<br><span class="pc-accent-text">Mendengar dari Anda</span></h1>
                <p class="pc-hero-sub">Ada pertanyaan, masukan, atau sekadar ingin menyapa? Tim kami siap membantu Anda. Hubungi kami melalui saluran di bawah ini.</p>
            </div>
        </div>
    </section>

    <!-- ══════════ CONTACT CHANNELS ══════════ -->
    <section class="pc-channels">
        <div class="container">
            <div class="pc-channels-grid">
                <!-- WhatsApp -->
                <a href="https://wa.me/6287746010778" target="_blank" class="pc-channel-card pc-card-wa">
                    <div class="pc-channel-glow"></div>
                    <div class="pc-channel-icon">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <h3>WhatsApp</h3>
                    <p>Chat langsung dengan tim kami. Respon cepat dalam hitungan menit.</p>
                    <span class="pc-channel-action">Chat Sekarang <i class="bi bi-arrow-right"></i></span>
                </a>

                <!-- Email -->
                <a href="mailto:support@netify.id" class="pc-channel-card pc-card-email">
                    <div class="pc-channel-glow"></div>
                    <div class="pc-channel-icon">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <h3>Email</h3>
                    <p>Kirimkan pertanyaan Anda via email. Kami akan balas dalam waktu 24 jam.</p>
                    <span class="pc-channel-action">Kirim Email <i class="bi bi-arrow-right"></i></span>
                </a>

                <!-- Nomor Telepon -->
                <a href="tel:+6287746010778" class="pc-channel-card pc-card-phone">
                    <div class="pc-channel-glow"></div>
                    <div class="pc-channel-icon">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <h3>Nomor Telepon</h3>
                    <p>Hubungi kami secara langsung selama jam operasional (08:00 - 22:00 WIB).</p>
                    <span class="pc-channel-action">Hubungi Kami <i class="bi bi-arrow-right"></i></span>
                </a>

                <!-- Instagram -->
                <a href="https://instagram.com/netifyofficial" target="_blank" class="pc-channel-card pc-card-ig">
                    <div class="pc-channel-glow"></div>
                    <div class="pc-channel-icon">
                        <i class="bi bi-instagram"></i>
                    </div>
                    <h3>Instagram</h3>
                    <p>Ikuti kami untuk update terbaru, promo, dan tips internet.</p>
                    <span class="pc-channel-action">Ikuti Kami <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- ══════════ CONTACT FORM + INFO ══════════ -->
    <section class="pc-form-section">
        <div class="container">
            <div class="pc-form-grid">

                <!-- LEFT: Form -->
                <div class="pc-form-card">
                    <div class="pc-form-header">
                        <div class="pc-form-icon"><i class="bi bi-chat-square-text-fill"></i></div>
                        <div>
                            <h2>Kirim Pesan</h2>
                            <p>Isi formulir berikut dan kami akan menghubungi Anda sebisa mungkin.</p>
                        </div>
                    </div>

                    <form action="{{ route('contact.submit') }}" method="POST" id="publicContactForm">
                        @csrf

                        <div class="pc-form-row">
                            <div class="pc-field">
                                <label><i class="bi bi-person-fill"></i> Nama Anda <span class="pc-req">*</span></label>
                                <input type="text" name="name" class="pc-input" placeholder="Maukkan nama lengkap Anda" value="{{ old('name') }}" required>
                            </div>
                            <div class="pc-field">
                                <label><i class="bi bi-envelope-fill"></i> Alamat Email <span class="pc-req">*</span></label>
                                <input type="email" name="email" class="pc-input" placeholder="you@example.com" value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="pc-form-row">
                            <div class="pc-field">
                                <label><i class="bi bi-phone-fill"></i> Nomor Telepon</label>
                                <input type="text" name="phone" class="pc-input" placeholder="+62 xxx xxxx xxxx" value="{{ old('phone') }}">
                            </div>
                            <div class="pc-field">
                                <label><i class="bi bi-tag-fill"></i> Subjek <span class="pc-req">*</span></label>
                                <select name="subject" class="pc-input" required>
                                    <option value="" disabled selected>Pilih subjek pesan</option>
                                    <option value="general" {{ old('subject') == 'general' ? 'selected' : '' }}>Pertanyaan Umum</option>
                                    <option value="sales" {{ old('subject') == 'sales' ? 'selected' : '' }}>Layanan & Paket</option>
                                    <option value="technical" {{ old('subject') == 'technical' ? 'selected' : '' }}>Dukungan Teknis</option>
                                    <option value="billing" {{ old('subject') == 'billing' ? 'selected' : '' }}>Pertanyaan Tagihan</option>
                                    <option value="partnership" {{ old('subject') == 'partnership' ? 'selected' : '' }}>Kerja Sama / Mitra</option>
                                    <option value="feedback" {{ old('subject') == 'feedback' ? 'selected' : '' }}>Masukan / Umpan Balik</option>
                                </select>
                            </div>
                        </div>

                        <div class="pc-field">
                            <label><i class="bi bi-chat-text-fill"></i> Pesan Anda <span class="pc-req">*</span></label>
                            <textarea name="message" class="pc-input pc-textarea" rows="5" placeholder="Ketikkan apa yang bisa kami bantu.." required>{{ old('message') }}</textarea>
                        </div>

                        <div class="pc-form-footer">
                            <button type="submit" class="pc-btn-submit" id="contactSubmitBtn">
                                <i class="bi bi-send-fill"></i> Kirim Pesan
                            </button>
                            <p class="pc-form-note"><i class="bi bi-shield-lock-fill"></i> Informasi Anda aman dari dan tidak akan disebarkan kemanapun.</p>
                        </div>
                    </form>
                </div>

                <!-- RIGHT: Info -->
                <div class="pc-info-side">
                    <!-- Office Card -->
                    <div class="pc-info-card">
                        <div class="pc-info-icon"><i class="bi bi-building"></i></div>
                        <h4>Kantor Kami</h4>
                        <p>Pondok Mandala 1<br>Depok, Indonesia</p>
                        <div class="pc-info-divider"></div>
                        <div class="pc-info-row">
                            <i class="bi bi-clock-fill"></i>
                            <div>
                                <strong>Jam Operasional</strong>
                                <span>Sen - Min: 08:00 - 22:00 WIB</span>
                            </div>
                        </div>
                        <div class="pc-info-row">
                            <i class="bi bi-telephone-fill"></i>
                            <div>
                                <strong>Nomor Telepon</strong>
                                <span><a href="tel:+6287746010778">+62 877-4601-0778</a></span>
                            </div>
                        </div>
                        <div class="pc-info-row">
                            <i class="bi bi-envelope-fill"></i>
                            <div>
                                <strong>Email</strong>
                                <span><a href="mailto:support@netify.id">support@netify.id</a></span>
                            </div>
                        </div>
                    </div>

                    <!-- CTA for existing users -->
                    <div class="pc-user-cta-card">
                        <div class="pc-cta-particles">
                            <span></span><span></span><span></span>
                        </div>
                        <i class="bi bi-person-badge-fill pc-cta-icon-big"></i>
                        <h4>Sudah Jadi Pelanggan?</h4>
                        <p>Gunakan layanan tiket dukungan pelanggan untuk respon yang lebih cepat dengan melacak tiketnya.</p>
                        @auth
                            <a href="{{ route('customer.support') }}" class="pc-cta-btn">
                                <i class="bi bi-headset"></i> Pusat Bantuan & Dukungan
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="pc-cta-btn">
                                <i class="bi bi-box-arrow-in-right"></i> Login ke Pusat Bantuan
                            </a>
                        @endauth
                    </div>
                </div>

            </div>

            <!-- Response Time — Full Width Below -->
            <!-- <div class="pc-response-card pc-response-full">
                <h4><i class="bi bi-lightning-charge-fill"></i> Waktu Balas Rata-rata</h4>
                <div class="pc-response-grid pc-response-grid-wide">
                    <div class="pc-response-item">
                        <div class="pc-response-val">< 5 min</div>
                        <div class="pc-response-label">WhatsApp</div>
                    </div>
                    <div class="pc-response-item">
                        <div class="pc-response-val">< 2 hrs</div>
                        <div class="pc-response-label">Email</div>
                    </div>
                    <div class="pc-response-item">
                        <div class="pc-response-val">Instant</div>
                        <div class="pc-response-label">Nomor Telepon</div>
                    </div>
                    <div class="pc-response-item">
                        <div class="pc-response-val">< 24 hrs</div>
                        <div class="pc-response-label">Form Kontak</div>
                    </div>
                </div>
            </div> -->

        </div>
    </section>

    <!-- ══════════ FAQ SECTION ══════════ -->
    <section class="pc-faq-section">
        <div class="container">
            <div class="text-center mb-5">
                <div class="pc-faq-badge"><i class="bi bi-patch-question-fill"></i> FAQ</div>
                <h2 class="pc-faq-title">FAQ (Pertanyaan yang Sering Diajukan)</h2>
                <p class="pc-faq-sub">Temukan jawaban atas pertanyaan paling umum sebelum menghubungi kami.</p>
            </div>

            <div class="pc-faq-grid">
                @php $publicFaqs = [
                    ['q' => 'Bagaimana cara berlangganan Netify?', 'a' => 'Klik tombol "Berlangganan Sekarang" di dasbor aplikasi, buat akun Anda di sistem, pilih paket internet, proses pembayaran. Tim kami akan segera melakukan pemasangan untuk Anda.', 'icon' => 'bi-cart-check'],
                    ['q' => 'Area cakupan mana saja yang tercakup Netify?', 'a' => 'Saat ini kami secara proaktif melayani area Depok dan Jabodetabek. Namun, ke depannya kami akan dengan cepat memperluas cakupan area kami. Konsultasikan dengan kami lebih lanjut.', 'icon' => 'bi-geo-alt'],
                    ['q' => 'Apa saja metode pembayaran yang disediakan?', 'a' => 'Kami menerima pembayaran virtual / non-tunai melalui transfer bank (BCA, BRI, Mandiri, BNI), e-wallet (GoPay, OVO, Dana, ShopeePay) untuk kelancaran transaksi.', 'icon' => 'bi-credit-card'],
                    ['q' => 'Berapa lama instalasi / pemasangan selesai?', 'a' => 'Setelah pembayaran berhasil diverifikasi dan dikonfirmasi, staf / ahli instalasi kami akan merencanakan waktu dan menyelesaikan pemasangan koneksi fiber Anda paling lambat antara 1 - 3 hari.', 'icon' => 'bi-tools'],
                    ['q' => 'Apakah ada batasan / FUP pada semua paket?', 'a' => 'Netify menghilangkan sepenuhnya batasan yang kami berikan. Nikmati penggunaan tanpa batas kecepatan selama masa periode tanpa khawatir batas penggunaan normal!', 'icon' => 'bi-infinity'],
                    ['q' => 'Bolehkah jika ingin upgrade / downgrade paket?', 'a' => 'Tentu Saja ! Anda dapat leluasa ingin mengubah paket apapun via dasbor Anda kapan saja dan biayanya akan ditambahkan ke tagihan selanjutnya.', 'icon' => 'bi-arrow-up-down'],
                ]; @endphp

                @foreach($publicFaqs as $i => $faq)
                <div class="pc-faq-item" id="pcFaq{{ $i }}">
                    <button class="pc-faq-q" onclick="togglePcFaq({{ $i }})">
                        <div class="pc-faq-q-left">
                            <div class="pc-faq-q-icon"><i class="bi {{ $faq['icon'] }}"></i></div>
                            <span>{{ $faq['q'] }}</span>
                        </div>
                        <div class="pc-faq-chevron"><i class="bi bi-chevron-down"></i></div>
                    </button>
                    <div class="pc-faq-a" id="pcFaqA{{ $i }}">
                        <p>{{ $faq['a'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

</div>

<script>
function togglePcFaq(i) {
    const item = document.getElementById('pcFaq' + i);
    const answer = document.getElementById('pcFaqA' + i);
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.pc-faq-item').forEach(it => {
        it.classList.remove('open');
        it.querySelector('.pc-faq-a').style.maxHeight = null;
    });
    if (!isOpen) {
        item.classList.add('open');
        answer.style.maxHeight = answer.scrollHeight + 'px';
    }
}
</script>

<style>
/* =========================================================
   PUBLIC CONTACT PAGE — Unique Design (Teal/Cyan Theme)
   Completely different look from the Customer Support page
   ========================================================= */

.pub-contact {
    padding-bottom: 60px;
}

/* ══════ HERO ══════ */
.pc-hero {
    position: relative;
    padding: 80px 0 100px;
    overflow: hidden;
    text-align: center;
}
.pc-hero-bg {
    position: absolute;
    inset: 0;
    pointer-events: none;
}
.pc-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
}
.pc-blob-1 {
    width: 500px; height: 500px;
    background: rgba(6, 182, 212, 0.18);
    top: -150px; left: -100px;
    animation: pcFloat 15s ease-in-out infinite alternate;
}
.pc-blob-2 {
    width: 400px; height: 400px;
    background: rgba(20, 184, 166, 0.12);
    bottom: -100px; right: -50px;
    animation: pcFloat 12s ease-in-out infinite alternate-reverse;
}
.pc-blob-3 {
    width: 300px; height: 300px;
    background: rgba(249, 115, 22, 0.1);
    top: 50%; left: 60%;
    animation: pcFloat 18s ease-in-out infinite alternate;
}
.pc-hero-mesh {
    position: absolute;
    inset: 0;
    background-image:
        radial-gradient(circle at 1px 1px, rgba(6, 182, 212, 0.06) 1px, transparent 0);
    background-size: 40px 40px;
}
@keyframes pcFloat {
    from { transform: translate(0, 0) scale(1); }
    to   { transform: translate(30px, -20px) scale(1.08); }
}

.pc-hero-inner {
    max-width: 680px;
    margin: 0 auto;
}
.pc-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 18px;
    border-radius: 30px;
    background: rgba(6, 182, 212, 0.1);
    border: 1px solid rgba(6, 182, 212, 0.25);
    font-size: 12px;
    font-weight: 700;
    color: #22d3ee;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 24px;
}
.pc-hero-badge i { font-size: 14px; }
.pc-hero-title {
    font-size: 3rem;
    font-weight: 800;
    color: white;
    line-height: 1.2;
    margin-bottom: 20px;
}
.pc-accent-text {
    background: linear-gradient(135deg, #06b6d4, #14b8a6, #34d399);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.pc-hero-sub {
    color: #94a3b8;
    font-size: 1.05rem;
    line-height: 1.7;
    max-width: 520px;
    margin: 0 auto;
}

/* ══════ CHANNELS ══════ */
.pc-channels {
    margin-top: -50px;
    position: relative;
    z-index: 3;
    padding-bottom: 60px;
}
.pc-channels-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}
.pc-channel-card {
    position: relative;
    background: rgba(15, 23, 42, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 28px 22px;
    text-decoration: none;
    text-align: center;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    overflow: hidden;
    backdrop-filter: blur(10px);
}
.pc-channel-card:hover {
    transform: translateY(-6px);
    border-color: rgba(6, 182, 212, 0.3);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}
.pc-channel-glow {
    position: absolute;
    top: -40px;
    left: 50%;
    transform: translateX(-50%);
    width: 120px;
    height: 120px;
    border-radius: 50%;
    filter: blur(40px);
    opacity: 0;
    transition: opacity 0.4s;
}
.pc-channel-card:hover .pc-channel-glow { opacity: 1; }

.pc-card-wa .pc-channel-glow { background: rgba(37, 211, 102, 0.3); }
.pc-card-email .pc-channel-glow { background: rgba(6, 182, 212, 0.3); }
.pc-card-phone .pc-channel-glow { background: rgba(249, 115, 22, 0.3); }
.pc-card-ig .pc-channel-glow { background: rgba(225, 48, 108, 0.3); }

.pc-channel-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin: 0 auto 16px;
    transition: transform 0.4s;
}
.pc-channel-card:hover .pc-channel-icon { transform: scale(1.1) rotate(-3deg); }

.pc-card-wa .pc-channel-icon  { background: rgba(37, 211, 102, 0.12); color: #25d366; }
.pc-card-email .pc-channel-icon { background: rgba(6, 182, 212, 0.12); color: #06b6d4; }
.pc-card-phone .pc-channel-icon { background: rgba(249, 115, 22, 0.12); color: #f97316; }
.pc-card-ig .pc-channel-icon    { background: rgba(225, 48, 108, 0.12); color: #e1306c; }

.pc-channel-card h3 {
    color: #f1f5f9;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 8px;
}
.pc-channel-card p {
    color: #64748b;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 16px;
}
.pc-channel-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: #22d3ee;
    transition: gap 0.3s;
}
.pc-channel-card:hover .pc-channel-action { gap: 10px; }

/* ══════ FORM SECTION ══════ */
.pc-form-section { padding: 20px 0 80px; }
.pc-form-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 28px;
    align-items: start;
}
.pc-form-card {
    background: rgba(15, 23, 42, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 24px;
    padding: 32px;
    backdrop-filter: blur(10px);
}
.pc-form-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 28px;
    padding-bottom: 22px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}
.pc-form-icon {
    width: 50px;
    height: 50px;
    border-radius: 14px;
    background: rgba(6, 182, 212, 0.12);
    color: #22d3ee;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}
.pc-form-header h2 {
    font-size: 20px;
    font-weight: 700;
    color: white;
    margin: 0 0 4px;
}
.pc-form-header p {
    color: #64748b;
    font-size: 13px;
    margin: 0;
}

.pc-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 16px;
}
.pc-field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 4px; }
.pc-field label {
    font-size: 12px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    display: flex;
    align-items: center;
    gap: 5px;
}
.pc-field label i { color: #06b6d4; font-size: 11px; }
.pc-req { color: #ef4444; }
.pc-input {
    width: 100%;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    color: white;
    padding: 12px 16px;
    font-size: 14px;
    font-family: inherit;
    outline: none;
    transition: all 0.3s;
}
.pc-input:focus {
    border-color: rgba(6, 182, 212, 0.5);
    background: rgba(6, 182, 212, 0.06);
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
}
.pc-input::placeholder { color: #334155; }
select.pc-input { cursor: pointer; }
select.pc-input option { background: #0f172a; color: #e2e8f0; }
.pc-textarea { resize: vertical; min-height: 120px; }

.pc-form-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-top: 20px;
    flex-wrap: wrap;
}
.pc-btn-submit {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 5rem;
    padding: 14px 32px;
    border: none;
    border-radius: 14px;
    background: linear-gradient(135deg, #06b6d4, #14b8a6);
    color: white;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 4px 20px rgba(6, 182, 212, 0.3);
}
.pc-btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(6, 182, 212, 0.5);
}
.pc-form-note {
    color: #475569;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 5px;
    margin-top: 6.75rem;
    /* margin: 0; */
}
.pc-form-note i { color: #14b8a6; }

/* ══════ INFO SIDEBAR ══════ */
.pc-info-side { display: flex; flex-direction: column; gap: 20px; }

.pc-info-card {
    background: rgba(15, 23, 42, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 26px;
    backdrop-filter: blur(10px);
}
.pc-info-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(6, 182, 212, 0.1);
    color: #22d3ee;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin-bottom: 14px;
}
.pc-info-card h4 {
    color: white;
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 6px;
}
.pc-info-card > p {
    color: #94a3b8;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 16px;
}
.pc-info-divider {
    height: 1px;
    background: rgba(255, 255, 255, 0.06);
    margin-bottom: 16px;
}
.pc-info-row {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 14px;
}
.pc-info-row:last-child { margin-bottom: 0; }
.pc-info-row > i {
    color: #06b6d4;
    font-size: 16px;
    margin-top: 2px;
    flex-shrink: 0;
}
.pc-info-row strong {
    display: block;
    color: #e2e8f0;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 2px;
}
.pc-info-row span {
    color: #64748b;
    font-size: 13px;
}
.pc-info-row a { color: #22d3ee; text-decoration: none; transition: color 0.2s; }
.pc-info-row a:hover { color: #67e8f9; }

/* CTA Card for existing customers */
.pc-user-cta-card {
    position: relative;
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.08), rgba(20, 184, 166, 0.08));
    border: 1px solid rgba(6, 182, 212, 0.2);
    border-radius: 20px;
    padding: 28px;
    text-align: center;
    overflow: hidden;
}
.pc-cta-particles {
    position: absolute;
    inset: 0;
    pointer-events: none;
}
.pc-cta-particles span {
    position: absolute;
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: rgba(6, 182, 212, 0.4);
    animation: pcParticle 6s ease-in-out infinite;
}
.pc-cta-particles span:nth-child(1) { top: 20%; left: 15%; animation-delay: 0s; }
.pc-cta-particles span:nth-child(2) { top: 60%; right: 20%; animation-delay: 2s; }
.pc-cta-particles span:nth-child(3) { bottom: 25%; left: 60%; animation-delay: 4s; }
@keyframes pcParticle {
    0%, 100% { opacity: 0; transform: translateY(0) scale(1); }
    50% { opacity: 1; transform: translateY(-10px) scale(1.5); }
}

.pc-cta-icon-big {
    font-size: 2.5rem;
    color: #22d3ee;
    display: block;
    margin-bottom: 12px;
}
.pc-user-cta-card h4 {
    color: white;
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 8px;
}
.pc-user-cta-card p {
    color: #64748b;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 18px;
}
.pc-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 12px;
    background: rgba(6, 182, 212, 0.15);
    border: 1px solid rgba(6, 182, 212, 0.3);
    color: #22d3ee;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s;
}
.pc-cta-btn:hover {
    background: rgba(6, 182, 212, 0.25);
    border-color: rgba(6, 182, 212, 0.5);
    color: #67e8f9;
    transform: translateY(-2px);
}

/* Response Card */
.pc-response-card {
    background: rgba(15, 23, 42, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 22px;
    backdrop-filter: blur(10px);
}
.pc-response-card h4 {
    color: white;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.pc-response-card h4 i { color: #f59e0b; }
.pc-response-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}
/* Full-width response card below the form grid */
.pc-response-full {
    margin-top: 24px;
}
.pc-response-grid-wide {
    grid-template-columns: repeat(4, 1fr);
}
.pc-response-item {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 12px;
    padding: 12px;
    text-align: center;
}
.pc-response-val {
    color: #22d3ee;
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 4px;
}
.pc-response-label {
    color: #475569;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ══════ FAQ ══════ */
.pc-faq-section {
    padding: 20px 0 60px;
}
.pc-faq-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 16px;
    border-radius: 20px;
    background: rgba(6, 182, 212, 0.1);
    border: 1px solid rgba(6, 182, 212, 0.2);
    font-size: 11px;
    font-weight: 700;
    color: #22d3ee;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 16px;
}
.pc-faq-title {
    font-size: 2rem;
    font-weight: 800;
    color: white;
    margin-bottom: 12px;
}
.pc-faq-sub {
    color: #64748b;
    font-size: 1rem;
    max-width: 500px;
    margin: 0 auto;
}

.pc-faq-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    max-width: 1000px;
    margin: 0 auto;
}
.pc-faq-item {
    background: rgba(15, 23, 42, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 16px;
    overflow: hidden;
    transition: border-color 0.3s;
    backdrop-filter: blur(10px);
}
.pc-faq-item.open { border-color: rgba(6, 182, 212, 0.3); }
.pc-faq-q {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    width: 100%;
    padding: 18px 20px;
    background: none;
    border: none;
    color: #e2e8f0;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-align: left;
    transition: color 0.2s;
}
.pc-faq-q-left {
    display: flex;
    align-items: center;
    gap: 12px;
}
.pc-faq-q-icon {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: rgba(6, 182, 212, 0.1);
    color: #22d3ee;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
    transition: background 0.3s;
}
.pc-faq-item.open .pc-faq-q-icon {
    background: rgba(6, 182, 212, 0.2);
}
.pc-faq-item.open .pc-faq-q { color: #22d3ee; }
.pc-faq-chevron {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.04);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: #475569;
    flex-shrink: 0;
    transition: all 0.3s;
}
.pc-faq-item.open .pc-faq-chevron {
    transform: rotate(180deg);
    background: rgba(6, 182, 212, 0.15);
    color: #22d3ee;
}
.pc-faq-a {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.35s ease;
}
.pc-faq-a p {
    padding: 0 20px 18px 64px;
    color: #64748b;
    font-size: 13px;
    line-height: 1.7;
    margin: 0;
}

/* ══════ RESPONSIVE ══════ */
@media (max-width: 1200px) {
    .pc-form-grid { grid-template-columns: 1fr 340px; }
}
@media (max-width: 991px) {
    .pc-channels-grid { grid-template-columns: 1fr 1fr; }
    .pc-form-grid { grid-template-columns: 1fr; }
    .pc-faq-grid { grid-template-columns: 1fr; }
    .pc-hero-title { font-size: 2.4rem; }
    .pc-response-grid-wide { grid-template-columns: repeat(4, 1fr); }
}
@media (max-width: 768px) {
    .pc-channels-grid { grid-template-columns: 1fr; }
    .pc-form-row { grid-template-columns: 1fr; }
    .pc-hero-title { font-size: 2rem; }
    .pc-hero { padding: 60px 0 80px; }
    .pc-form-footer { flex-direction: column; align-items: stretch; text-align: center; }
    .pc-btn-submit { justify-content: center; }
    .pc-faq-a p { padding-left: 20px; }
    .pc-response-grid-wide { grid-template-columns: 1fr 1fr; }
}
</style>
@endsection
