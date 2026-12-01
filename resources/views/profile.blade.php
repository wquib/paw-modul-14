@extends('layouts.app')

@section('content')
@section('profile-content')
    @if (Route::currentRouteName() == 'profile')
        @auth
            <div class="mt-4 p-4 border rounded-3">
                <h5 class="mb-3">
                    <i class="bi-person-circle me-2"></i>Profil Pengguna
                </h5>

                <hr>

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <small class="text-muted">Nama Pengguna</small>
                        <p class="mb-0 fw-semibold">{{ Auth::user()->name }}</p>
                    </div>

                    <div class="col-md-6 mb-2">
                        <small class="text-muted">Email</small>
                        <p class="mb-0 fw-semibold">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            </div>
        @endauth
    @endif
@endsection

@include('default')
@endsection
