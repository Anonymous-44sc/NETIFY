<footer class="footer-new" id="contact">
    <div class="container">
        <div class="footer-main">
            <!-- Column 1: Brand -->
            <div class="footer-col footer-brand-col">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ asset('img/Netify-logo-white.png') }}" alt="Netify" style="width: 32px;">
                    <span class="text-white fw-bold fs-5">Netify</span>
                </div>
                <p class="footer-desc">A fast and reliable fiber optic internet platform for homes and businesses in Indonesia.</p>
                <div class="footer-socials">
                    <a href="https://instagram.com/netifyofficial" target="_blank" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://wa.me/6287746010778" target="_blank" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <!-- Column 2: Layanan -->
            <div class="footer-col">
                <h6 class="footer-heading">SERVICES</h6>
                <ul class="footer-links">
                    <li><a href="#packages">Internet Plans</a></li>
                    <li><a href="#articles">News</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                </ul>
            </div>

            <!-- Column 3: Legal -->
            <div class="footer-col">
                <h6 class="footer-heading">LEGAL</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('customer.legal') }}#syarat">Terms & Conditions</a></li>
                    <li><a href="{{ route('customer.legal') }}#privasi">Privacy Policy</a></li>
                    <li><a href="{{ route('customer.legal') }}#refund">Refund</a></li>
                </ul>
            </div>

            <!-- Column 4: Contact -->
            <div class="footer-col">
                <p class="footer-address">Pondok Mandala 1<br>Depok, Indonesia</p>
                <p class="footer-contact-item">Phone: <a href="tel:+6287746010778">+62 877-4601-0778</a></p>
                <p class="footer-contact-item">Email: <a href="mailto:support@netify.id">support@netify.id</a></p>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Netify. All rights reserved.</p>
        </div>
    </div>
</footer>

<style>
/* Override auth footer styles to ensure main footer links stack vertically */
.footer-new .footer-links {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
    margin-top: 0;
}
.footer-new .footer-links li {
    margin-bottom: 0;
}
</style>
