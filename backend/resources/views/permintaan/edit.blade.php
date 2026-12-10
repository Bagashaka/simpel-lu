
@extends('layouts.app')

@section('title', 'Edit Permintaan')

@section('content')

<div class="mb-4">

    <div class="text-muted small mb-2">

        <a href="{{ route('dashboard') }}"
           class="text-decoration-none text-muted">
            Beranda
        </a>

        /

        <a href="{{ route('permintaan.index') }}"
           class="text-decoration-none text-muted">
            Permintaan
        </a>

        / Edit

    </div>

    <h1 class="h3 fw-bold mb-1"
        style="color: #12365b;">

        Edit Permintaan

    </h1>

    <p class="text-muted small mb-0">
        Perbarui informasi permintaan
        {{ $permintaan->nomor }}.
    </p>

</div>

<div class="row">

    <div class="col-12 col-xl-9">

        <form id="formPermintaan"
              action="{{ route('permintaan.update', $permintaan) }}"
              method="POST">

            @csrf
            @method('PUT')

            @include('permintaan._form')

        </form>

    </div>

</div>

@endsection
