
@extends('layouts.app')

@section('title', 'Tambah Permintaan')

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

        / Tambah

    </div>

    <h1 class="h3 fw-bold mb-1"
        style="color: #12365b;">

        Tambah Permintaan

    </h1>

    <p class="text-muted small mb-0">
        Ajukan kebutuhan pengembangan layanan
        perangkat daerah kepada Diskominfo.
    </p>

</div>

<div class="row">

    <div class="col-12 col-xl-9">

        <form id="formPermintaan"
              action="{{ route('permintaan.store') }}"
              method="POST">

            @csrf

            @include('permintaan._form')

        </form>

    </div>

</div>

@endsection
