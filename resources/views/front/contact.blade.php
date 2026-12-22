@extends('front.master')

@section('title', 'Contact & Atelier Concierge | AURA Haute Parfumerie Paris')
@section('meta_description', 'Connect with the AURA Haute Parfumerie concierge. Fragrance consultation, bespoke private orders, and boutique appointments in Paris, London, and New York.')

@section('content')

    <!-- Contact Page Header -->
    <section class="py-5 border-bottom border-dark-subtle position-relative overflow-hidden" style="background: radial-gradient(circle at 50% 20%, rgba(197, 168, 128, 0.15) 0%, rgba(12, 13, 16, 0.98) 75%);">
        <div class="container text-center py-5">
            <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.25em; font-size: 0.75rem;">Le Concierge Privé</span>
            <h1 class="font-serif text-white display-4 fw-bold mb-3">Connect With Our Atelier</h1>
            <p class="text-white-50 mx-auto mb-0" style="max-width: 620px; line-height: 1.8;">
                Our master perfume consultants are available to guide your scent selection, arrange private boutique consultations, or assist with bespoke decanter inquiries.
            </p>
        </div>
    </section>

    <!-- Contact Form & Atelier Directory -->
    <section class="py-5">
        <div class="container py-3">
            <div class="row g-5">
                <!-- Left: Inquiry Form -->
                <div class="col-lg-7">
                    <div class="p-4 p-md-5 rounded-4 bg-dark-surface border border-dark-subtle">
                        <div class="mb-4">
                            <h3 class="font-serif text-white mb-2">Send an Inquiry</h3>
                            <p class="text-white-50 small">We endeavor to reply to all client requests within 4 business hours.</p>
                        </div>

                        <form onsubmit="event.preventDefault(); showToast('Thank you. Your concierge request has been received.', 'bi-envelope-check-fill text-gold'); this.reset();">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small">First Name</label>
                                    <input type="text" class="form-control bg-dark-card border-dark-subtle text-white py-2" placeholder="e.g. Jean" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small">Last Name</label>
                                    <input type="text" class="form-control bg-dark-card border-dark-subtle text-white py-2" placeholder="e.g. Moreau" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small">Email Address</label>
                                    <input type="email" class="form-control bg-dark-card border-dark-subtle text-white py-2" placeholder="name@domain.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small">Telephone / WhatsApp</label>
                                    <input type="tel" class="form-control bg-dark-card border-dark-subtle text-white py-2" placeholder="+1 (555) 000-0000">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-white-50 small">Nature of Request</label>
                                <select class="form-select bg-dark-card border-dark-subtle text-white py-2">
                                    <option selected>Personal Olfactory Consultation</option>
                                    <option>Online Order & Shipment Inquiry</option>
                                    <option>Private Atelier Appointment (Paris / NY / London)</option>
                                    <option>Bespoke Custom Flacon Engraving</option>
                                    <option>Press & Corporate Gifting</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-white-50 small">Your Message</label>
                                <textarea class="form-control bg-dark-card border-dark-subtle text-white py-2" rows="5" placeholder="Describe the fragrance profile or assistance you are seeking..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-luxe-gold py-3 px-5">
                                <i class="bi bi-send-fill me-2"></i> Transmit Message
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right: Atelier Flagship Locations -->
                <div class="col-lg-5">
                    <div class="p-4 rounded-4 bg-dark-surface border border-gold-subtle mb-4">
                        <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.72rem;">Global Ateliers</span>
                        <h4 class="font-serif text-white mb-4">Flagship Salons</h4>

                        <!-- Location 1: Paris -->
                        <div class="mb-4 pb-3 border-bottom border-dark-subtle">
                            <h5 class="font-serif text-gold mb-1"><i class="bi bi-geo-alt me-1"></i> Paris (Maison Mère)</h5>
                            <p class="text-white-50 small mb-1">18 Place Vendôme, 75001 Paris, France</p>
                            <div class="d-flex justify-content-between small text-white-50">
                                <span><i class="bi bi-telephone text-gold me-1"></i> +33 1 42 68 00 00</span>
                                <span>Mon - Sat: 10:00 - 19:30 CET</span>
                            </div>
                        </div>

                        <!-- Location 2: New York -->
                        <div class="mb-4 pb-3 border-bottom border-dark-subtle">
                            <h5 class="font-serif text-gold mb-1"><i class="bi bi-geo-alt me-1"></i> New York Madison</h5>
                            <p class="text-white-50 small mb-1">740 Madison Avenue, New York, NY 10065, USA</p>
                            <div class="d-flex justify-content-between small text-white-50">
                                <span><i class="bi bi-telephone text-gold me-1"></i> +1 (212) 555-0199</span>
                                <span>Mon - Sat: 11:00 - 19:00 EST</span>
                            </div>
                        </div>

                        <!-- Location 3: London -->
                        <div class="mb-4 pb-3 border-bottom border-dark-subtle">
                            <h5 class="font-serif text-gold mb-1"><i class="bi bi-geo-alt me-1"></i> London Mayfair</h5>
                            <p class="text-white-50 small mb-1">42 New Bond Street, London W1S 2RY, UK</p>
                            <div class="d-flex justify-content-between small text-white-50">
                                <span><i class="bi bi-telephone text-gold me-1"></i> +44 20 7946 0912</span>
                                <span>Mon - Sat: 10:00 - 18:30 GMT</span>
                            </div>
                        </div>

                        <!-- Location 4: Tokyo -->
                        <div>
                            <h5 class="font-serif text-gold mb-1"><i class="bi bi-geo-alt me-1"></i> Tokyo Ginza</h5>
                            <p class="text-white-50 small mb-1">6-10-1 Ginza, Chuo-ku, Tokyo 104-0061, Japan</p>
                            <div class="d-flex justify-content-between small text-white-50">
                                <span><i class="bi bi-telephone text-gold me-1"></i> +81 3 5555 0142</span>
                                <span>Daily: 11:00 - 20:00 JST</span>
                            </div>
                        </div>
                    </div>

                    <!-- Instant Concierge Assistance Box -->
                    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 rounded-circle bg-dark-surface border border-gold-subtle text-gold">
                                <i class="bi bi-chat-dots fs-3"></i>
                            </div>
                            <div>
                                <h6 class="font-serif text-white mb-1">Immediate Assistance</h6>
                                <p class="text-white-50 small mb-0">Direct email: <a href="mailto:concierge@aura-parfum.com" class="text-gold text-decoration-none">concierge@aura-parfum.com</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Accordion -->
    <section class="py-5 border-top border-dark-subtle" style="background-color: #0c0d10;">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.75rem;">Client Knowledge</span>
                <h3 class="font-serif text-white display-6 mb-2">Frequently Asked Inquiries</h3>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion accordion-flush" id="contactFaq">
                        <div class="accordion-item bg-dark-surface border border-dark-subtle rounded-3 mb-3 p-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne">
                                    Can I sample a fragrance before committing to the full bottle?
                                </button>
                            </h2>
                            <div id="faqOne" class="accordion-collapse collapse" data-bs-parent="#contactFaq">
                                <div class="accordion-body text-white-50 small">
                                    Yes. Every full-sized bottle comes with a complimentary 2ml sample vial of the same scent. Test the vial on your skin first. If it does not resonate with you, simply return the unopened, sealed full-size box within 30 days for a full refund.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item bg-dark-surface border border-dark-subtle rounded-3 mb-3 p-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo">
                                    How long do AURA extraits de parfum last on skin and fabric?
                                </button>
                            </h2>
                            <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#contactFaq">
                                <div class="accordion-body text-white-50 small">
                                    Due to our high 22% - 34% pure essential oil concentration, our extraits typically radiate for 18 to 24+ hours on skin and up to multiple days on natural cashmere or wool fabrics.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item bg-dark-surface border border-dark-subtle rounded-3 p-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#faqThree">
                                    Do you offer private flacon custom calligraphy or engraving?
                                </button>
                            </h2>
                            <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#contactFaq">
                                <div class="accordion-body text-white-50 small">
                                    Yes. We provide complimentary bespoke gold monogramming or custom message engraving on all 100ml and 200ml crystal flacons upon request during checkout or via our concierge.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

