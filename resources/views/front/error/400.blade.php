@extends('front.master')

@section('title', '400 Bad Request | AURA Haute Parfumerie Paris')

@section('content')
<section class="py-5 d-flex align-items-center min-vh-75" style="background: radial-gradient(circle at 50% 30%, rgba(197, 168, 128, 0.08) 0%, rgba(10, 11, 15, 0.98) 70%);">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9 text-center">
                <!-- Security Shield Icon -->
                <div class="mb-4 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 90px; height: 90px; background: rgba(197, 168, 128, 0.1); border: 2px solid rgba(197, 168, 128, 0.35); box-shadow: 0 0 35px rgba(197, 168, 128, 0.2);">
                    <i class="bi bi-shield-exclamation text-gold display-5"></i>
                </div>

                <!-- Error Badge -->
                <div class="mb-3">
                    <span class="badge border border-gold-subtle px-3 py-2 text-uppercase fw-semibold" style="letter-spacing: 0.18em; font-size: 0.75rem; background: rgba(197, 168, 128, 0.12); color: #e4d1b5;">
                        HTTP 400 &bull; Security &amp; Rate Limit Filter
                    </span>
                </div>

                <!-- Headline -->
                <h1 class="font-serif text-white display-5 fw-bold mb-3">Atelier Perimeter Notice</h1>

                <!-- Body Text -->
                <p class="text-white-50 lead fs-6 mb-4 px-md-4" style="line-height: 1.8;">
                    {{ $message ?? 'You have refreshed this page 10 or more times within a short duration. To protect the boutique reservation system and maintain formulation stability, your session has been temporarily paused.' }}
                </p>

                <!-- Live Countdown Timer (If actively banned) -->
                @php
                    $secondsLeft = (int) ($remainingSeconds ?? 0);
                    $currentOffense = (int) ($offenses ?? 1);
                @endphp
                @if ($secondsLeft > 0)
                    <div class="p-3 mb-4 rounded-3 border border-warning shadow-sm d-inline-block px-4" style="background: rgba(255, 193, 7, 0.08);">
                        <div class="small text-uppercase fw-bold text-warning mb-1" style="letter-spacing: 0.12em;">
                            <i class="bi bi-hourglass-split me-1"></i> Site-Wide Access Restricted
                        </div>
                        <div class="display-6 font-monospace fw-bold text-white my-1" id="lockoutTimer">
                            {{ sprintf('%02d:%02d', floor($secondsLeft / 60), $secondsLeft % 60) }}
                        </div>
                        <div class="text-white-50 small mt-1">
                            <i class="bi bi-lock-fill text-gold me-1"></i> You cannot navigate to other pages until this timer reaches 00:00.
                        </div>
                    </div>
                @endif

                <!-- Technical Diagnostic Box -->
                <div class="p-4 rounded-3 text-start mb-5 border border-dark-subtle shadow-sm" style="background: #141720;">
                    <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom border-dark-subtle">
                        <span class="text-gold small text-uppercase fw-bold" style="letter-spacing: 0.1em;">
                            <i class="bi bi-cpu me-1"></i> Diagnostic Telemetry
                        </span>
                        <span class="badge bg-warning bg-opacity-25 text-warning small px-2 py-1">
                            Offense #{{ $currentOffense }} &bull; Rate Exceeded
                        </span>
                    </div>

                    <div class="row g-2 small text-white-50">
                        <div class="col-sm-6">
                            <span class="text-white">Trigger:</span> Rapid Refresh Flood (&ge;10 Refreshes)
                        </div>
                        <div class="col-sm-6">
                            <span class="text-white">Lockout Rule:</span> 1st: 1 min &bull; 2nd: x2 (2 min) &bull; 3rd: x2 (4 min)
                        </div>
                        <div class="col-sm-6">
                            <span class="text-white">Scope:</span> Entire Website (All Pages Restricted)
                        </div>
                        <div class="col-sm-6">
                            <span class="text-white">Client IP:</span> {{ request()->ip() }}
                        </div>
                        <div class="col-sm-6">
                            <span class="text-white">Current Status:</span> <span class="text-warning fw-semibold">Locked until timer expires</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-white">Timestamp:</span> {{ now()->format('Y-m-d H:i:s T') }}
                        </div>
                    </div>
                </div>

                <!-- Action Navigation Buttons -->
                <div class="d-flex flex-wrap justify-content-center gap-3" id="actionButtonsContainer">
                    @if ($secondsLeft > 0)
                        <button type="button" class="btn btn-secondary px-4 py-2 text-uppercase fw-semibold disabled" style="font-size: 0.85rem; letter-spacing: 0.08em; opacity: 0.65;" title="Navigation paused during active restriction">
                            <i class="bi bi-lock-fill me-1"></i> Pages Locked (Please Wait)
                        </button>
                    @else
                        <a href="{{ route('home') }}" class="btn btn-luxe-gold px-4 py-2 text-uppercase fw-semibold d-inline-flex align-items-center gap-2" style="font-size: 0.85rem; letter-spacing: 0.08em;">
                            <i class="bi bi-house-door"></i> Return to Atelier
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-gold px-4 py-2 text-uppercase fw-semibold d-inline-flex align-items-center gap-2" style="font-size: 0.85rem; letter-spacing: 0.08em;">
                            <i class="bi bi-compass"></i> Discover Fragrances
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@if ($secondsLeft > 0)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let remaining = {{ $secondsLeft }};
        const timerElem = document.getElementById('lockoutTimer');

        const interval = setInterval(function () {
            remaining--;
            if (remaining <= 0) {
                clearInterval(interval);
                if (timerElem) {
                    timerElem.innerText = '00:00';
                    timerElem.className = 'display-6 font-monospace fw-bold text-success my-1';
                }
                const container = document.getElementById('actionButtonsContainer');
                if (container) {
                    container.innerHTML = `
                        <a href="{{ route('home') }}" class="btn btn-luxe-gold px-4 py-2 text-uppercase fw-semibold d-inline-flex align-items-center gap-2 shadow" style="font-size: 0.85rem; letter-spacing: 0.08em;">
                            <i class="bi bi-unlock-fill"></i> Limit Ended — Return to Atelier
                        </a>
                    `;
                }
                setTimeout(function () {
                    window.location.href = "{{ route('home') }}";
                }, 1500);
            } else {
                const mins = Math.floor(remaining / 60);
                const secs = remaining % 60;
                if (timerElem) {
                    timerElem.innerText = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
                }
            }
        }, 1000);
    });
</script>
@endif
@endsection
