@extends('layouts.admin')

@section('title', 'Daftar Materi Speaking')
@section('page-title', 'Daftar Materi Speaking')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/materials.css') }}">
@endpush

@section('content')


@foreach($materials as $item)

<div class="card">
    <h2>
        {{ $item->title }}
    </h2>

    <p>
        {{ $item->description }}
    </p>

    {{-- VIDEO --}}
    <video controls width="100%">
        <source
            src="{{ asset('storage/' . $item->video) }}"
            type="video/mp4">
    </video>

    <br><br>

    {{-- PDF --}}
    @if($item->pdf)
        <a target="_blank"
           href="{{ asset('storage/' . $item->pdf) }}"
           class="btn-pdf">
            Lihat PDF
        </a>
    @endif
</div>

@endforeach

@endsection