@extends('admin.layout.master')

@section('title', 'Delete Maison: ' . $brand['name'])
@section('page_title', 'Delete Perfume House')

@section('content')

    <div class="row justify-content-center py-4">
        <div class="col-md-7 col-lg-5">
            <div class="p-5 rounded-4 bg-dark-card border border-danger shadow-lg text-center">
                <div class="d-inline-flex p-3 rounded-circle bg-danger bg-opacity-10 text-danger fs-1 mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>

                <h3 class="font-serif text-white mb-2">Decommission Maison?</h3>
                <p class="text-white-50 small mb-4">
                    Are you certain you wish to archive <strong>"{{ $brand['name'] }}"</strong>? Any perfumes catalogued under this maison will need to be reassigned.
                </p>

                <form action="{{ route('admin.brands.destroy', $brand['id']) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex gap-3">
                        <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary w-50 py-2">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-danger w-50 py-2">
                            Confirm Decommission
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

