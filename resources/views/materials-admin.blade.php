@extends('layouts.admin')

@section('title', 'Daftar Materi Speaking')
@section('page-title', 'Daftar Materi Speaking')

@push('styles')
<style>
.materials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
}

.material-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.material-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
}

.material-header {
    padding: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.material-header h3 {
    margin: 0 0 10px 0;
    font-size: 18px;
}

.material-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
}

.material-body {
    padding: 20px;
}

.video-container {
    margin-bottom: 15px;
    border-radius: 8px;
    overflow: hidden;
}

.video-container video {
    width: 100%;
    display: block;
}

.material-actions {
    display: flex;
    gap: 10px;
}

.btn-link {
    flex: 1;
    text-align: center;
    padding: 10px;
    background: #3498db;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
    transition: background 0.3s;
}

.btn-link:hover {
    background: #2980b9;
}

.btn-link.disabled {
    background: #95a5a6;
    cursor: not-allowed;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #7f8c8d;
}

.empty-state .icon {
    font-size: 64px;
    margin-bottom: 20px;
}

.empty-state h3 {
    margin-bottom: 10px;
    color: #2c3e50;
}
</style>
@endpush

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Semua Materi Speaking</h2>
        <a href="/admin/upload-speaking" class="btn btn-primary">
            ➕ Upload Materi Baru
        </a>
    </div>

    @if($materials->count() > 0)
        <div class="materials-grid">
            @foreach($materials as $item)
            <div class="material-card">
                <div class="material-header">
                    <h3>{{ $item->title }}</h3>
                    <p>{{ Str::limit($item->description, 100) }}</p>
                </div>
                <div class="material-body">
                    <div class="video-container">
                        <video controls>
                            <source src="{{ asset('storage/' . $item->video) }}" type="video/mp4">
                            Browser Anda tidak mendukung video.
                        </video>
                    </div>
                    <div class="material-actions">
                        @if($item->pdf)
                            <a href="{{ asset('storage/' . $item->pdf) }}" 
                               target="_blank" 
                               class="btn-link">
                                📄 Lihat PDF
                            </a>
                        @else
                            <span class="btn-link disabled">
                                📄 Tidak ada PDF
                            </span>
                        @endif
                    </div>
                    <div style="margin-top: 10px; font-size: 12px; color: #7f8c8d;">
                        Diupload: {{ $item->created_at->format('d M Y, H:i') }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="icon">📚</div>
            <h3>Belum Ada Materi</h3>
            <p>Silakan upload materi speaking pertama Anda</p>
            <a href="/admin/upload-speaking" class="btn btn-primary" style="margin-top: 20px;">
                Upload Materi
            </a>
        </div>
    @endif
</div>
@endsection
