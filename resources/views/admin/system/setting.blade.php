@extends('admin.layout.master')

@section('title', 'Atelier System Settings')
@section('page_title', 'Configuration & Store Settings')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Maison System Configuration</h3>
            <p class="text-white-50 small mb-0">Store branding, shipping thresholds, and concierge contact routing.</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <div class="row g-4">
            <!-- Left: General Configuration -->
            <div class="col-lg-8">
                <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle mb-4">
                    <h5 class="font-serif text-white mb-3">1. Maison Identity & Branding</h5>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Store Brand Name</label>
                        <input type="text" name="store_name" class="form-control" value="{{ $settings['store_name'] }}" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Concierge Email</label>
                            <input type="email" name="support_email" class="form-control" value="{{ $settings['support_email'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Telephone Hotline</label>
                            <input type="tel" name="phone" class="form-control" value="{{ $settings['phone'] }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Flagship Atelier Address</label>
                        <input type="text" name="flagship_address" class="form-control" value="{{ $settings['flagship_address'] }}" required>
                    </div>
                </div>

                <!-- Shipping & Samples Rules -->
                <div class="p-4 rounded-3 bg-dark-card border border-gold-subtle mb-4">
                    <h5 class="font-serif text-gold mb-3">2. Shipping & Perks Policy</h5>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Free Worldwide Express Threshold ($ USD)</label>
                            <input type="number" step="0.01" name="free_shipping_threshold" class="form-control" value="{{ $settings['free_shipping_threshold'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Complimentary Samples Per Order (vials)</label>
                            <input type="number" name="complimentary_samples_count" class="form-control" value="{{ $settings['complimentary_samples_count'] }}" required>
                        </div>
                    </div>

                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="reviewSwitch" checked>
                        <label class="form-check-label text-white small" for="reviewSwitch">
                            Enable verified customer scent reviews & rating submissions
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-gold py-2 px-5">
                    <i class="bi bi-save2-fill me-1"></i> Save Configuration
                </button>
            </div>

            <!-- Right: System Info & Diagnostics -->
            <div class="col-lg-4">
                <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle mb-4">
                    <h5 class="font-serif text-white mb-3">System Diagnostics</h5>

                    <div class="d-flex justify-content-between text-white-50 small mb-2">
                        <span>Environment</span>
                        <strong class="text-success">Local / Operational</strong>
                    </div>
                    <div class="d-flex justify-content-between text-white-50 small mb-2">
                        <span>Framework</span>
                        <strong class="text-white">Laravel 13.39</strong>
                    </div>
                    <div class="d-flex justify-content-between text-white-50 small mb-2">
                        <span>PHP Runtime</span>
                        <strong class="text-white">PHP 8.5</strong>
                    </div>
                    <div class="d-flex justify-content-between text-white-50 small mb-2">
                        <span>Base Currency</span>
                        <strong class="text-gold">USD ($)</strong>
                    </div>
                    <div class="d-flex justify-content-between text-white-50 small mb-3">
                        <span>Cache & Session Driver</span>
                        <strong class="text-white">File Cache</strong>
                    </div>

                    <hr class="border-dark-subtle my-3">

                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-gold w-100 py-2 small">
                        <i class="bi bi-speedometer2 me-1"></i> Return to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </form>

@endsection

