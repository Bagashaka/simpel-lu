
@extends('layouts.app')

@section('title', 'Edit Perangkat Daerah')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1">Edit Perangkat Daerah</h4>
    <p class="text-muted mb-0">
        Perbarui informasi perangkat daerah.
    </p>
</div>

<div class="row">
    <div class="col-12 col-lg-8">

        <div class="card border-0 shadow-sm">
            <div class="card-body p-3 p-md-4">

                <form action="{{ route('perangkat-daerah.update', $perangkatDaerah) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    @include('perangkat-daerah._form')

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
