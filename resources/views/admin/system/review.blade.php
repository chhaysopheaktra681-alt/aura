@extends('admin.layout.master')

@section('title', 'Client Scent Reviews')
@section('page_title', 'Reviews & Olfactory Feedback')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Customer Reviews & Appraisals</h3>
            <p class="text-white-50 small mb-0">Client feedback moderation, verified purchases, and fragrance testimonials.</p>
        </div>
    </div>

    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle">
        <div class="table-responsive">
            <table class="table table-dark-custom">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Fragrance Reviewed</th>
                        <th>Rating</th>
                        <th>Review Headline & Content</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-end">Moderation</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $rev)
                        <tr>
                            <td>
                                <div class="font-serif text-white fw-bold">{{ $rev['customer'] }}</div>
                                <span class="badge bg-dark-surface border border-gold-subtle text-gold small">Verified Buyer</span>
                            </td>
                            <td>
                                <span class="text-white small fw-semibold">{{ $rev['product'] }}</span>
                            </td>
                            <td>
                                <div class="text-warning small text-nowrap">
                                    @for ($i = 0; $i < $rev['rating']; $i++)
                                        <i class="bi bi-star-fill"></i>
                                    @endfor
                                </div>
                            </td>
                            <td>
                                <div class="text-white small fw-bold">{{ $rev['headline'] }}</div>
                                <span class="text-white-50 small">{{ $rev['comment'] }}</span>
                            </td>
                            <td>
                                <span class="text-white-50 small">{{ $rev['date'] }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $rev['status'] === 'Approved' ? 'bg-success' : 'bg-warning text-dark' }} bg-opacity-25 text-{{ $rev['status'] === 'Approved' ? 'success' : 'warning' }} badge-status">
                                    {{ $rev['status'] }}
                                </span>
                            </td>
                            <td class="text-end">
                                <form action="{{ route('admin.reviews.toggle', $rev['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    @if ($rev['status'] === 'Approved')
                                        <button type="submit" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Hide Review">
                                            <i class="bi bi-eye-slash me-1"></i> Hide
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-gold py-1 px-2" title="Approve Review">
                                            <i class="bi bi-check2 me-1"></i> Approve
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-white-50">
                                <i class="bi bi-chat-quote fs-2 d-block mb-2 text-gold"></i>
                                No client reviews or impressions submitted yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

