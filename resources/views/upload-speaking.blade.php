@extends('layouts.admin')

@section('title', 'Upload Materi Speaking')
@section('page-title', 'Upload Materi Speaking')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Form Upload Materi</h2>
    </div>

    <form method="POST" action="/admin/upload-speaking" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label for="title">Judul Materi *</label>
            <input type="text" 
                   id="title" 
                   name="title" 
                   class="form-control" 
                   placeholder="Masukkan judul materi"
                   value="{{ old('title') }}"
                   required>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" 
                      name="description" 
                      class="form-control" 
                      placeholder="Masukkan deskripsi materi">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="video">Video Materi * (MP4, MOV, AVI)</label>
            <input type="file" 
                   id="video" 
                   name="video" 
                   class="form-control" 
                   accept=".mp4,.mov,.avi"
                   required>
            <small style="color: #7f8c8d; display: block; margin-top: 5px;">
                Format yang didukung: MP4, MOV, AVI
            </small>
        </div>

        <div class="form-group">
            <label for="pdf">File PDF (Opsional)</label>
            <input type="file" 
                   id="pdf" 
                   name="pdf" 
                   class="form-control" 
                   accept=".pdf">
            <small style="color: #7f8c8d; display: block; margin-top: 5px;">
                Upload file PDF sebagai materi pendukung
            </small>
        </div>

        <button type="submit" class="btn btn-primary">
            📤 Upload Materi
        </button>
        <a href="/materials" class="btn btn-success">
            📚 Lihat Daftar Materi
        </a>
    </form>
</div>
@endsection

