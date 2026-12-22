@extends('admin.layout.master')

@section('title', 'Deactivate Client: ' . $user['name'])
@section('page_title', 'Deactivate Profile')

@section('content')

    <div class="row justify-content-center py-4">
        <div class="col-md-7 col-lg-5">
            <div class="p-5 rounded-4 bg-dark-card border border-danger shadow-lg text-center">
                <div class="d-inline-flex p-3 rounded-circle bg-danger bg-opacity-10 text-danger fs-1 mb-3">
                    <i class="bi bi-person-x-fill"></i>
                </div>

                <h3 class="font-serif text-white mb-2">Deactivate Account?</h3>
                <p class="text-white-50 small mb-4">
                    Are you sure you want to suspend client privileges for <strong>"{{ $user['name'] }}"</strong> ({{ $user['email'] }})?
                </p>

                <form action="{{ route('admin.users.destroy', $user['id']) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex gap-3">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary w-50 py-2">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-danger w-50 py-2">
                            Deactivate Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

