@extends('layouts.admin')

@section('title', 'Upload Materi')
@section('page-title', 'Upload Materi Speaking')
<!DOCTYPE html>
<html>
<head>
    <title>Upload Speaking</title>

    <link rel="stylesheet" 
        href="{{ asset('css/upload-speaking.css') }}">

</head>
<body>

@section('content')
    <div class="container">
        <h2>Upload Materi Speaking</h2>
        @if(session('success'))
            <p class="success">
                {{ session('success') }}
            </p>
        @endif
        <form method="POST" 
            action="/admin/upload-speaking" 
            enctype="multipart/form-data">
            @csrf
            <label>Judul</label>
            <input type="text" name="title">
            <label>Deskripsi</label>
            <textarea name="description"></textarea>
            <label>Video</label>
            <input type="file" name="video">
            <label>PDF</label>
            <input type="file" name="pdf">
            <button type="submit">Upload</button>
        </form>
    </div>
</body>
</html>
@endsection