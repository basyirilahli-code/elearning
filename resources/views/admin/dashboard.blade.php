@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@push('styles')
<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 20px;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.stat-icon.blue {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.stat-icon.green {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.stat-icon.orange {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.stat-icon.purple {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
}

.stat-info h3 {
    margin: 0 0 5px 0;
    font-size: 32px;
    color: #2c3e50;
}

.stat-info p {
    margin: 0;
    color: #7f8c8d;
    font-size: 14px;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.action-btn {
    padding: 20px;
    background: white;
    border-radius: 10px;
    text-decoration: none;
    color: #2c3e50;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: all 0.3s;
    text-align: center;
}

.action-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
}

.action-btn .icon {
    font-size: 32px;
    margin-bottom: 10px;
}

.action-btn .title {
    font-weight: 600;
    margin-bottom: 5px;
}

.action-btn .desc {
    font-size: 12px;
    color: #7f8c8d;
}
</style>
@endpush

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">📚</div>
        <div class="stat-info">
            <h3>{{ $totalMaterials }}</h3>
            <p>Total Materi</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">🎥</div>
        <div class="stat-info">
            <h3>{{ $totalVideos }}</h3>
            <p>Video Uploaded</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange">📄</div>
        <div class="stat-info">
            <h3>{{ $totalPdfs }}</h3>
            <p>PDF Uploaded</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple">👥</div>
        <div class="stat-info">
            <h3>0</h3>
            <p>Total Users</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Quick Actions</h2>
    </div>
    <div class="quick-actions">
        <a href="/admin/upload-speaking" class="action-btn">
            <div class="icon">📤</div>
            <div class="title">Upload Materi</div>
            <div class="desc">Upload video dan PDF baru</div>
        </a>
        <a href="/materials" class="action-btn">
            <div class="icon">📚</div>
            <div class="title">Lihat Materi</div>
            <div class="desc">Daftar semua materi</div>
        </a>
        <a href="/admin/users" class="action-btn">
            <div class="icon">👥</div>
            <div class="title">Kelola User</div>
            <div class="desc">Manajemen pengguna</div>
        </a>
        <a href="/admin/settings" class="action-btn">
            <div class="icon">⚙️</div>
            <div class="title">Pengaturan</div>
            <div class="desc">Konfigurasi sistem</div>
        </a>
    </div>
</div>

@if($recentMaterials->count() > 0)
<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2>Materi Terbaru</h2>
    </div>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid #ecf0f1;">
                <th style="padding: 12px; text-align: left;">Judul</th>
                <th style="padding: 12px; text-align: left;">Deskripsi</th>
                <th style="padding: 12px; text-align: left;">Tanggal Upload</th>
                <th style="padding: 12px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentMaterials as $material)
            <tr style="border-bottom: 1px solid #ecf0f1;">
                <td style="padding: 12px;">{{ $material->title }}</td>
                <td style="padding: 12px;">{{ Str::limit($material->description, 50) }}</td>
                <td style="padding: 12px;">{{ $material->created_at->format('d M Y') }}</td>
                <td style="padding: 12px; text-align: center;">
                    <a href="{{ asset('storage/' . $material->video) }}" 
                       target="_blank" 
                       class="btn btn-primary" 
                       style="padding: 6px 12px; font-size: 12px;">
                        Lihat
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
