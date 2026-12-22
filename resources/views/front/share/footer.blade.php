<footer class="luxe-footer">
    <div class="container">
        <div class="row g-5 mb-5">
            <!-- Brand & Atelier Story -->
            <div class="col-lg-4 col-md-6">
                <a class="navbar-brand-luxe mb-3" href="{{ route('home') }}">
                    <span class="brand-title">AURA</span>
                    <span class="brand-tagline">Haute Parfumerie Paris</span>
                </a>
                <p class="text-white-50 pe-lg-4 mb-4" style="line-height: 1.8; font-size: 0.88rem;">
                    Distilling the world’s rarest botanicals, ancient amber resins, and noble woods. Handcrafted in Grasse with unmatched concentration and unwavering French artisanal heritage.
                </p>
                <div class="d-flex align-items-center gap-2 mb-3">
                    <a href="#" class="social-icon-btn" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-icon-btn" title="Pinterest"><i class="bi bi-pinterest"></i></a>
                    <a href="#" class="social-icon-btn" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon-btn" title="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
                <div class="text-gold small">
                    <i class="bi bi-geo-alt-fill me-1"></i> Flagship: 18 Place Vendôme, 75001 Paris
                </div>
            </div>

            <!-- Fragrance Collections -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5>Collections</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('collections') }}"><i class="bi bi-chevron-right text-gold" style="font-size:0.7rem;"></i> All Collections</a></li>
                    @php
                        $footerCollections = \App\Models\Collection::published()->latest()->take(5)->get();
                    @endphp
                    @foreach($footerCollections as $fCol)
                        <li><a href="{{ route('collection.show', $fCol->slug) }}"><i class="bi bi-chevron-right text-gold" style="font-size:0.7rem;"></i> {{ $fCol->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Client Concierge -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5>Concierge</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('cart.index') }}"><i class="bi bi-chevron-right text-gold" style="font-size:0.7rem;"></i> View Shopping Bag</a></li>
                    <li><a href="{{ route('checkout.index') }}"><i class="bi bi-chevron-right text-gold" style="font-size:0.7rem;"></i> Express Checkout</a></li>
                    <li><a href="{{ route('about') }}"><i class="bi bi-chevron-right text-gold" style="font-size:0.7rem;"></i> About Our Maison</a></li>
                    <li><a href="{{ route('contact') }}"><i class="bi bi-chevron-right text-gold" style="font-size:0.7rem;"></i> Contact & Flagships</a></li>
                    <li><a href="{{ route('login') }}"><i class="bi bi-chevron-right text-gold" style="font-size:0.7rem;"></i> Privé Member Portal</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right text-gold" style="font-size:0.7rem;"></i> Bottle Engraving Service</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right text-gold" style="font-size:0.7rem;"></i> Authenticity Guarantee</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right text-gold" style="font-size:0.7rem;"></i> Shipping & Returns</a></li>
                </ul>
            </div>

            <!-- Privé VIP Newsletter -->
            <div class="col-lg-4 col-md-6">
                <h5>Join the Privé Salon</h5>
                <p class="text-white-50 small mb-3">
                    Subscribers receive private previews of vintage harvests, complimentary luxury samples, and 15% off their inaugural purchase.
                </p>
                <form id="newsletterForm" class="mb-4">
                    <div class="input-group">
                        <input type="email" class="form-control footer-newsletter-input" placeholder="Your email address..." required>
                        <button class="btn btn-luxe-gold" type="submit">Join</button>
                    </div>
                </form>
                <div class="d-flex align-items-center gap-3 text-white-50 small">
                    <div><i class="bi bi-shield-lock text-gold me-1"></i> Data Protected</div>
                    <div><i class="bi bi-truck text-gold me-1"></i> Global Express</div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="pt-4 border-top border-dark-subtle d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <p class="mb-0 text-white-50 small">
                &copy; {{ date('Y') }} <strong>AURA HAUTE PARFUMERIE PARIS</strong>. All rights reserved. Handcrafted with reverence for nature.
            </p>
            <div class="d-flex align-items-center gap-3 text-white-50 fs-5">
                <i class="bi bi-credit-card-2-front" title="Credit Card"></i>
                <i class="bi bi-paypal" title="PayPal"></i>
                <i class="bi bi-apple" title="Apple Pay"></i>
                <i class="bi bi-google" title="Google Pay"></i>
                <i class="bi bi-lock-fill" title="SSL Encrypted"></i>
            </div>
        </div>
    </div>
</footer>

