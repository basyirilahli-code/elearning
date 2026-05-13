# API Documentation - Speaking Materials E-Learning

## 🚀 Fitur yang Sudah Dibuat

### ✅ Backend (Laravel)
1. Migration untuk tabel `speaking_materials`
2. Model `SpeakingMaterial` dengan fillable fields
3. Controller `SpeakingController` dengan method:
   - API: index, store, saveProgress
   - Web: dashboard, create, storeWeb, materials
4. Routes untuk API dan Web
5. File upload handling (video & PDF)

### ✅ Frontend (Blade Templates)
1. Admin Layout dengan sidebar navigation
2. Dashboard dengan statistik
3. Form upload materi yang responsive
4. Halaman daftar materi dengan grid layout
5. CSS styling yang modern dan clean

## 📁 Struktur File yang Dibuat

```
├── app/
│   ├── Http/Controllers/
│   │   └── SpeakingController.php
│   └── Models/
│       └── SpeakingMaterial.php
├── database/migrations/
│   └── 2026_05_11_081607_create_speaking_materials_table.php
├── resources/views/
│   ├── layouts/
│   │   └── admin.blade.php
│   ├── admin/
│   │   └── dashboard.blade.php
│   ├── materials.blade.php
│   └── upload-speaking.blade.php
├── public/css/
│   ├── admin-layout.css
│   ├── materials.css
│   └── upload-speaking.css
├── routes/
│   ├── api.php (updated)
│   └── web.php (updated)
├── SPEAKING_MATERIALS_API.md
└── E-Learning_Speaking_Materials.postman_collection.json
```

## 🌐 Web Routes

### 1. Dashboard Admin
**URL:** `http://127.0.0.1:8000/admin/dashboard`
- Menampilkan statistik total materi, video, PDF
- Quick actions untuk navigasi cepat
- Tabel materi terbaru

### 2. Halaman Upload (Web)
**URL:** `http://127.0.0.1:8000/admin/upload-speaking`
- Form untuk upload materi speaking
- Bisa upload video dan PDF
- Validasi file type
- Success message setelah upload

### 3. Halaman Daftar Materi (Web)
**URL:** `http://127.0.0.1:8000/materials`
- Grid layout untuk menampilkan materi
- Video player terintegrasi
- Link download PDF
- Responsive design

## 🔌 API Endpoints

### 1. Upload Materi (API)
**Endpoint:** `POST /api/speaking-materials`

**Headers:**
- Content-Type: multipart/form-data

**Body (form-data):**
- `title` (required): Judul materi
- `description` (optional): Deskripsi materi
- `video` (required): File video (mp4, mov, avi)
- `pdf` (optional): File PDF

**Response Success:**
```json
{
    "message": "Materi berhasil upload",
    "data": {
        "id": 1,
        "title": "Pengenalan",
        "description": "Belajar bahasa Ingris memperkenalkan diri",
        "video": "videos/xxx.mp4",
        "pdf": "pdfs/xxx.pdf",
        "created_at": "2026-05-11T08:54:00.000000Z",
        "updated_at": "2026-05-11T08:54:00.000000Z"
    }
}
```

### 2. List Semua Materi (API)
**Endpoint:** `GET /api/speaking-materials`

**Response Success:**
```json
[
    {
        "id": 1,
        "title": "Pengenalan",
        "description": "Belajar bahasa Ingris memperkenalkan diri",
        "video": "videos/xxx.mp4",
        "pdf": "pdfs/xxx.pdf",
        "video_url": "http://127.0.0.1:8000/storage/videos/xxx.mp4",
        "pdf_url": "http://127.0.0.1:8000/storage/pdfs/xxx.pdf",
        "created_at": "2026-05-11T08:54:00.000000Z",
        "updated_at": "2026-05-11T08:54:00.000000Z"
    }
]
```

### 3. Save Progress (API)
**Endpoint:** `POST /api/speaking-materials/progress`

**Response Success:**
```json
{
    "message": "Progress berhasil disimpan"
}
```

## Web Routes

### 1. Halaman Upload (Web)
**URL:** `http://127.0.0.1:8000/admin/upload-speaking`
- Form untuk upload materi speaking
- Bisa upload video dan PDF

### 2. Halaman Daftar Materi (Web)
**URL:** `http://127.0.0.1:8000/materials`
- Menampilkan semua materi yang sudah diupload
- Video bisa diputar langsung
- PDF bisa dilihat dengan klik link

## Testing dengan Postman

### Upload Materi via Postman:
1. Buka Postman
2. Buat request baru dengan method `POST`
3. URL: `http://127.0.0.1:8000/api/speaking-materials`
4. Pilih tab "Body"
5. Pilih "form-data"
6. Tambahkan field:
   - `title` (Text): "Pengenalan"
   - `description` (Text): "Belajar bahasa Ingris memperkenalkan diri"
   - `video` (File): Pilih file video (.mp4, .mov, atau .avi)
   - `pdf` (File): Pilih file PDF (optional)
7. Klik "Send"

### Get List Materi via Postman:
1. Buat request baru dengan method `GET`
2. URL: `http://127.0.0.1:8000/api/speaking-materials`
3. Klik "Send"

## Struktur Database

Tabel: `speaking_materials`

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| title | varchar | Judul materi |
| description | text | Deskripsi materi (nullable) |
| video | varchar | Path file video |
| pdf | varchar | Path file PDF (nullable) |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diupdate |

## File yang Dibuat

1. **Migration:** `database/migrations/2026_05_11_081607_create_speaking_materials_table.php`
2. **Model:** `app/Models/SpeakingMaterial.php`
3. **Controller:** `app/Http/Controllers/SpeakingController.php`
4. **Views:**
   - `resources/views/upload-speaking.blade.php`
   - `resources/views/materials.blade.php`
5. **CSS:**
   - `public/css/upload-speaking.css`
   - `public/css/materials.css`
6. **Routes:**
   - API routes di `routes/api.php`
   - Web routes di `routes/web.php`

## Catatan Penting

- Pastikan sudah menjalankan `php artisan storage:link`
- Pastikan folder `storage/app/public` memiliki permission yang benar
- File video dan PDF akan disimpan di `storage/app/public/videos` dan `storage/app/public/pdfs`
- File dapat diakses melalui URL `http://127.0.0.1:8000/storage/videos/xxx.mp4`
