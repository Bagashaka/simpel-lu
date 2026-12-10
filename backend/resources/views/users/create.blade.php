@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')

<div class="mb-4">

    <h4 class="fw-bold mb-1">Tambah Pengguna</h4>

    <p class="text-muted mb-0">
        Buat akun pengguna dan tentukan hak aksesnya.
    </p>

</div>

<div class="row">

    <div class="col-12 col-xl-9">

        <div class="card border-0 shadow-sm">

            <div class="card-body p-3 p-md-4">

                <form action="{{ route('users.store') }}"
                      method="POST">

                    @csrf

                    @include('users._form')

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
