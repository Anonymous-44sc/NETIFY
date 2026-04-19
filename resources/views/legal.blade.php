<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Bantuan & Legal - Netify</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0f172a;
            color: #f1f5f9;
        }
    </style>
</head>
<body>
<div class="legal-page">
    <div class="legal-container">
        
        <!-- SIDEBAR -->
        <div class="legal-sidebar">
            <div class="legal-brand mb-4">
                <i class="bi bi-shield-check text-primary fs-3 me-2"></i>
                <h4 class="mb-0 text-white fw-bold">Pusat Legal</h4>
            </div>

            <nav class="legal-nav">
                <button class="legal-nav-item active" onclick="showLegalContent('syarat')">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Syarat & Ketentuan</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </button>
                <button class="legal-nav-item" onclick="showLegalContent('privasi')">
                    <i class="bi bi-shield-lock"></i>
                    <span>Kebijakan Privasi</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </button>
                <button class="legal-nav-item" onclick="showLegalContent('refund')">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <span>Kebijakan Pengembalian (Refund)</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </button>
                <button class="legal-nav-item" onclick="showLegalContent('faq')">
                    <i class="bi bi-question-circle"></i>
                    <span>Pertanyaan Umum (FAQ)</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </button>
            </nav>
        </div>

        <!-- MAIN CONTENT AREA -->
        <div class="legal-main">
            <!-- Search Header -->
            <div class="legal-header text-center mb-5">
                <h1 class="text-white fw-bold mb-4">Bagaimana kami bisa membantu Anda?</h1>
                <div class="legal-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" placeholder="Cari artikel bantuan, syarat, atau kebijakan..." class="legal-search-input">
                </div>
            </div>

            <!-- DYNAMIC CONTENT SECTIONS -->
            <div class="legal-content-wrapper">
                
                <!-- 1. SYARAT & KETENTUAN -->
                <div id="content-syarat" class="legal-content-section active">
                    <h2 class="section-title">Syarat & Ketentuan Layanan</h2>
                    <p class="text-muted mb-4">Pembaruan Terakhir: 15 Oktober 2025</p>

                    <div class="legal-text-block">
                        <h4>1. Penerimaan Syarat</h4>
                        <p>Dengan mendaftar dan menggunakan layanan internet fiber optik dari Netify, Anda menyetujui untuk terikat secara hukum oleh Syarat & Ketentuan ini. Jika Anda tidak menyetujui sebagian atau seluruh syarat ini, Anda tidak diperkenankan menggunakan layanan kami.</p>

                        <h4>2. Penggunaan Layanan</h4>
                        <p>Layanan Netify disediakan untuk penggunaan pribadi dan komersil ringan sesuai dengan paket langganan yang dipilih. Penggunaan layanan untuk kegiatan ilegal, mendistribusikan malware, atau melakukan serangan siber (DDoS, Hacking) akan mengakibatkan pemutusan layanan sepihak tanpa pengembalian dana.</p>

                        <h4>3. Pembayaran dan Penagihan</h4>
                        <p>Penagihan dilakukan setiap awal siklus langganan (prabayar). Keterlambatan pembayaran lebih dari 7 hari dari batas waktu (jatuh tempo) akan mengakibatkan isolasi sementara (pemblokiran akses internet). Isolasi akan dibuka otomatis setelah pembayaran dilunasi ditambah biaya keterlambatan (jika ada).</p>

                        <h4>4. Fair Usage Policy (FUP)</h4>
                        <p>Meskipun Netify menawarkan paket "Unlimited", kami menerapkan kebijakan Penggunaan Wajar (FUP) untuk menjaga stabilitas jaringan bagi semua pelanggan. Jika penggunaan data Anda melampaui batas ekstrem yang mengganggu infrastruktur inti, kami berhak menurunkan kecepatan koneksi Anda untuk sementara waktu hingga siklus bulan berikutnya.</p>

                        <h4>5. Perangkat dan Instalasi</h4>
                        <p>Perangkat Router/Modem yang dipinjamkan oleh Netify selama masa berlangganan tetap menjadi hak milik Netify. Segala kerusakan akibat kelalaian pelanggan (terjatuh, tersiram air, lonjakan listrik) akan dibebankan kepada pelanggan.</p>
                    </div>
                </div>

                <!-- 2. KEBIJAKAN PRIVASI -->
                <div id="content-privasi" class="legal-content-section">
                    <h2 class="section-title">Kebijakan Privasi</h2>
                    <p class="text-muted mb-4">Pembaruan Terakhir: 02 Januari 2026</p>

                    <div class="legal-text-block">
                        <h4>1. Informasi yang Kami Kumpulkan</h4>
                        <p>Netify berkomitmen untuk melindungi privasi data pribadi Anda. Kami mengumpulkan informasi dasar saat pendaftaran seperti Nama Lengkap, Alamat Instalasi, Nomor Telepon/WhatsApp, dan Alamat Email. Kami tidak menyimpan detail kartu kredit secara penuh, semua pembayaran diproses dengan aman oleh gateway pembayaran pihak ketiga bersertifikasi PCI-DSS.</p>

                        <h4>2. Penggunaan Data</h4>
                        <p>Data pribadi Anda hanya digunakan untuk tujuan operasional layanan, termasuk namun tidak terbatas pada: verifikasi identitas, teknisi instalasi, pengiriman tagihan bulanan, dan memberikan informasi darurat terkait gangguan jaringan (maintenance darurat).</p>

                        <h4>3. Berbagi Informasi dengan Pihak Ketiga</h4>
                        <p>Kami **tidak akan pernah** menjual data pribadi Anda kepada pihak ketiga mana pun untuk tujuan pemasaran. Kepada pihak berwenang, kami hanya akan memberikan data jika diwajibkan oleh hukum formal yang berlaku di Negara Republik Indonesia.</p>

                        <h4>4. Keamanan Data</h4>
                        <p>Netify menggunakan standar enkripsi mutakhir (AES-256 dan TLS 1.3) untuk mengamankan komunikasi data antara dashboard pelanggan (website) dan database server kami. Namun, tidak ada transmisi data internet yang 100% aman; oleh karena itu kami terus memperbarui sistem keamanan kami secara berkala.</p>
                    </div>
                </div>

                <!-- 3. KEBIJAKAN REFUND -->
                <div id="content-refund" class="legal-content-section">
                    <h2 class="section-title">Kebijakan Pengembalian Dana (Refund)</h2>
                    <p class="text-muted mb-4">Demi kenyamanan dan transparansi layanan</p>

                    <div class="legal-text-block">
                        <div class="alert" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: #fca5a5; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                            <i class="bi bi-info-circle me-2"></i> Pengembalian dana penuh hanya berlaku dalam kondisi tertentu sesuai kebijakan perusahaan.
                        </div>

                        <h4>Syarat Pengajuan Refund</h4>
                        <ul>
                            <li><strong>Gagal Instalasi:</strong> Jika teknisi Netify menyatakan bahwa lokasi Anda tidak terjangkau struktur jaringan fisik kami (ODP penuh / kabel terputus ekstrem) dan proses instalasi harus dibatalkan. Pengembalian 100% dari biaya awal.</li>
                            <li><strong>Gangguan Masif:</strong> Jika terjadi gangguan total (blank spot) selama lebih dari 7x24 jam dalam satu siklus billing yang murni diakibatkan oleh sistem Netify pusat, bukan force majeure. Kompensasi prorata akan dikembalikan.</li>
                            <li><strong>Kesalahan Sistem Billing:</strong> Jika Anda tak sengaja tertagih dua kali (double charge) untuk bulan / tagihan yang sama.</li>
                        </ul>

                        <h4>Prosedur Pengajuan</h4>
                        <p>Pengajuan refund dapat dilakukan melalui menu Tiket Bantuan (Support Ticket) di Dashboard Pelanggan Anda. Mohon sertakan bukti transfer asli dan jelaskan kronologinya. Dana akan dikembalikan ke rekening pribadi Anda maksimal 14 hari kerja setelah permohonan disetujui.</p>
                        
                        <a href="{{ route('customer.support') }}" class="btn btn-primary mt-3 px-4 py-2" style="background: linear-gradient(135deg, #4f9cff, #8b5cf6); border: none; border-radius: 10px;">Ajukan Refund Sekarang</a>
                    </div>
                </div>

                <!-- 4. FAQ -->
                <div id="content-faq" class="legal-content-section">
                    <h2 class="section-title">Pertanyaan Umum (FAQ)</h2>
                    <p class="text-muted mb-4">Temukan jawaban instan di sini.</p>

                    <div class="legal-text-block">
                        <div class="legal-faq-item">
                            <h5>Apakah paket internet dibatasi kuota (FUP)?</h5>
                            <p>Mayoritas paket kami adalah **Unlimited Tanpa Batas Kuota**, Anda bebas mengunduh dan streaming. Namun, tindakan abuse jaringan secara sengaja tetap dilarang.</p>
                        </div>
                        <div class="legal-faq-item">
                            <h5>Bagaimana jika saya ingin pindah rumah?</h5>
                            <p>Anda bisa mengajukan proses Mutasi Alamat ke tim Customer Service kami maksimal 7 hari sebelum pindah. Biaya relokasi kabel akan dikenakan sesuai jarak instalasi baru.</p>
                        </div>
                        <div class="legal-faq-item">
                            <h5>Apakah kecepatan yang dijanjikan simetris (1:1)?</h5>
                            <p>Kecepatan untuk paket residensial didesain optimal (Asimetris dengan rasio dominan Download). Untuk Dedicated 1:1, Anda dapat memilih paket Netify Enterprise / Bisnis Premium.</p>
                        </div>
                    </div>
                </div>

            </div>
            
            <!-- HELP BOX (Always Visible at bottom) -->
            <div class="legal-help-box mt-5">
                <div class="d-flex align-items-center gap-3">
                    <div class="lh-icon"><i class="bi bi-headset"></i></div>
                    <div class="lh-text">
                        <h5 class="mb-1 text-white">Tidak menemukan apa yang Anda cari?</h5>
                        <p class="mb-0 text-white-50" style="font-size: 14px;">Tim support prioritas kami siap membantu masalah akun atau teknis Anda.</p>
                    </div>
                    <div class="ms-auto" style="min-width: fit-content;">
                        <a href="{{ route('customer.support') }}" class="btn btn-outline-light btn-sm rounded-pill px-4" style="padding: 10px 20px;">Hubungi Kami <i class="bi bi-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* LEGAL / HELP CENTER PAGE STYLES */
    .legal-page {
        min-height: 100vh;
        width: 100%;
        background-color: #0f172a; /* Main dark background */
        padding: 40px 20px;
    }

    .legal-container {
        max-width: 1100px;
        margin: 0 auto;
        display: flex;
        gap: 40px;
        background: rgba(30, 41, 59, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        backdrop-filter: blur(20px);
        overflow: hidden;
        min-height: 750px;
    }

    /* SIDEBAR */
    .legal-sidebar {
        width: 280px;
        background: rgba(15, 23, 42, 0.6);
        border-right: 1px solid rgba(255, 255, 255, 0.05);
        padding: 30px 0;
        flex-shrink: 0;
    }

    .legal-brand {
        padding: 0 30px;
        display: flex;
        align-items: center;
    }

    .legal-nav {
        display: flex;
        flex-direction: column;
        margin-top: 20px;
    }

    .legal-nav-item {
        background: transparent;
        border: none;
        color: #94a3b8;
        padding: 16px 30px;
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 14.5px;
        font-weight: 500;
        text-align: left;
        width: 100%;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .legal-nav-item i:first-child {
        font-size: 18px;
    }

    .legal-nav-item i.ms-auto {
        font-size: 12px;
        opacity: 0;
        transform: translateX(-10px);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .legal-nav-item:hover {
        background: rgba(255, 255, 255, 0.03);
        color: #e2e8f0;
    }
    
    .legal-nav-item:hover i.ms-auto {
        opacity: 0.5;
        transform: translateX(0);
    }

    .legal-nav-item.active {
        background: rgba(99, 102, 241, 0.1);
        color: #818cf8;
        border-left: 4px solid #6366f1;
    }
    .legal-nav-item.active i.ms-auto {
        opacity: 1;
        transform: translateX(0);
    }

    /* MAIN CONTENT */
    .legal-main {
        flex: 1;
        padding: 40px 50px 50px 20px;
        position: relative;
    }

    .legal-header {
        max-width: 600px;
        margin: 0 auto;
    }

    .legal-search-box {
        position: relative;
        width: 100%;
    }

    .legal-search-box i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 18px;
    }

    .legal-search-input {
        width: 100%;
        background: rgba(15, 23, 42, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 30px;
        padding: 16px 20px 16px 50px;
        color: white;
        font-size: 15px;
        transition: all 0.3s;
    }

    .legal-search-input:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        background: rgba(0, 0, 0, 0.3);
    }

    .legal-content-section {
        display: none;
        animation: fadeSlideUp 0.4s ease forwards;
        max-width: 750px;
    }

    .legal-content-section.active {
        display: block;
    }

    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .section-title {
        font-size: 28px;
        font-weight: 800;
        color: #f1f5f9;
        margin-bottom: 8px;
    }

    .legal-text-block h4 {
        color: #e2e8f0;
        font-size: 18px;
        font-weight: 600;
        margin-top: 30px;
        margin-bottom: 12px;
    }

    .legal-text-block p, .legal-text-block ul {
        color: #94a3b8;
        line-height: 1.7;
        font-size: 15px;
        margin-bottom: 16px;
    }

    .legal-text-block ul {
        padding-left: 20px;
    }
    
    .legal-text-block ul li {
        margin-bottom: 8px;
    }

    .legal-faq-item {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 15px;
    }
    .legal-faq-item h5 {
        color: #e2e8f0;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 8px;
    }
    .legal-faq-item p { margin-bottom: 0; color: #94a3b8; font-size: 14px; }

    /* Bottom Help Box */
    .legal-help-box {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9));
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        padding: 24px 30px;
        margin-top: 60px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    .lh-icon {
        width: 46px; height: 46px;
        border-radius: 12px;
        background: rgba(99, 102, 241, 0.15);
        color: #818cf8;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .legal-container { flex-direction: column; }
        .legal-sidebar { width: 100%; border-right: none; border-bottom: 1px solid rgba(255,255,255,0.05); padding: 20px 0; }
        .legal-nav { flex-direction: row; overflow-x: auto; padding-bottom: 10px; margin-top: 10px; }
        .legal-nav-item { min-width: 200px; padding: 12px 20px; border-left: none; border-bottom: 2px solid transparent; }
        .legal-nav-item.active { border-left: none; border-bottom: 2px solid #6366f1; background: rgba(99, 102, 241, 0.05); }
        .legal-nav-item i.ms-auto { display: none; }
        .legal-main { padding: 30px 20px; }
        .legal-help-box .d-flex { flex-direction: column; text-align: center; }
        .legal-help-box .ms-auto { margin: 15px auto 0 !important; }
    }
</style>

<script>
    function showLegalContent(topicId) {
        // Remove active class from buttons
        document.querySelectorAll('.legal-nav-item').forEach(btn => btn.classList.remove('active'));
        // Hide all content sections
        document.querySelectorAll('.legal-content-section').forEach(section => section.classList.remove('active'));
        
        // Add active to clicked button (using event.currentTarget to find the specific button click)
        const activeBtn = event.currentTarget;
        if(activeBtn) {
            activeBtn.classList.add('active');
        }

        // Show corresponding content
        const targetContent = document.getElementById('content-' + topicId);
        if(targetContent) {
            targetContent.classList.add('active');
            
            // On mobile, scroll up to the content slightly
            if(window.innerWidth <= 900) {
                targetContent.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    }

    // Optional: Support direct linking to tabs (e.g., /legal#refund)
    document.addEventListener('DOMContentLoaded', () => {
        const hash = window.location.hash.substring(1);
        if(hash) {
            const btnMap = {
                'syarat': 0,
                'privasi': 1,
                'refund': 2,
                'faq': 3
            };
            if(btnMap[hash] !== undefined) {
                const btns = document.querySelectorAll('.legal-nav-item');
                // Simulate click on the corresponding button to handle both active state and content swapping
                if(btns[btnMap[hash]]) {
                    btns[btnMap[hash]].click();
                }
            }
        }
    });
</script>
</script>
</body>
</html>
