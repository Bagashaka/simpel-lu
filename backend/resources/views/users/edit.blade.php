@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')

<div class="mb-4">

    <h4 class="fw-bold mb-1">Edit Pengguna</h4>

    <p class="text-muted mb-0">
        Perbarui informasi akun dan hak akses pengguna.
    </p>

</div>

<div class="row">

    <div class="col-12 col-xl-9">

        <div class="card border-0 shadow-sm">

            <div class="card-body p-3 p-md-4">

                @if($user->id === auth()->id())

                    <div class="alert alert-warning small">

                        <i class="bi bi-exclamation-triangle me-1"></i>

                        Anda sedang mengedit akun sendiri.
                        Peran akun sendiri tidak dapat diturunkan.

                    </div>

                @endif

                <form action="{{ route('users.update', $user) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    @include('users._form')

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
