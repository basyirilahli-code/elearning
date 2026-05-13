# 📚 Tutorial Lengkap - Upload Materi E-Learning di Laravel

## 🎯 Tujuan Pembelajaran
Membuat sistem upload materi e-learning dengan fitur:
- Upload video pembelajaran (MP4, MOV, AVI)
- Upload materi PDF pendukung
- API untuk mobile/frontend
- Web interface untuk admin
- Template admin yang rapi dan modern

## 📋 Daftar Isi
1. [Persiapan](#persiapan)
2. [Struktur Database](#struktur-database)
3. [Model & Migration](#model--migration)
4. [Controller](#controller)
5. [Routes](#routes)
6. [Views & Template](#views--template)
7. [Testing](#testing)
8. [Troubleshooting](#troubleshooting)

---

## 1. Persiapan

### Requirements
- PHP >= 8.1
- Laravel >= 10.x
- Composer
- MySQL/PostgreSQL
- Postman (untuk testing API)

### Setup Awal
```bash
# Clone atau buka project Laravel
cd /path/to/your/laravel/project

# Install dependencies
composer install

# Copy .env
cp .env.example .env

# Generate key
php artisan key:generate

# Setup database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=elearning
DB_USERNAME=root
DB_PASSWORD=

# Migrate database
php artisan migrate

# Buat symbolic link untuk storage
php artisan storage:link
```

---

## 2. Struktur Database

### Tabel: `speaking_materials`

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| id | bigint | NO | Primary key |
| title | varchar(255) | NO | Judul materi |
| description | text | YES | Deskripsi materi |
| video | varchar(255) | NO | Path file video |
| pdf | varchar(255) | YES | Path file PDF |
| created_at | timestamp | YES | Waktu dibuat |
| updated_at | timestamp | YES | Waktu diupdate |

---

## 3. Model & Migration

### Migration File
`database/migrations/2026_05_11_081607_create_speaking_materials_table.php`

```php
Schema::create('speaking_materials', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('description')->nullable();
    $table->string('video');
    $table->string('pdf')->nullable();
    $table->timestamps();
});
```

### Model File
`app/Models/SpeakingMaterial.php`

```php
class SpeakingMaterial extends Model
{
    protected $fillable = [
        'title',
        'description',
        'video',
        'pdf',
    ];
}
```

---

## 4. Controller

### SpeakingController
`app/Http/Controllers/SpeakingController.php`

#### Method yang Tersedia:

**API Methods:**
- `index()` - List semua materi (GET)
- `store()` - Upload materi baru (POST)
- `saveProgress()` - Simpan progress belajar (POST)

**Web Methods:**
- `dashboard()` - Halaman dashboard admin
- `create()` - Form upload materi
- `storeWeb()` - Proses upload dari web
- `materials()` - Daftar materi

#### Contoh Method Store:
```php
public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'video' => 'required|mimes:mp4,mov,avi',
        'pdf' => 'nullable|mimes:pdf'
    ]);

    // Upload video
    $video = $request->file('video')
        ->store('videos', 'public');

    // Upload PDF (optional)
    $pdf = null;
    if ($request->hasFile('pdf')) {
        $pdf = $request->file('pdf')
            ->store('pdfs', 'public');
    }

    // Simpan ke database
    $material = SpeakingMaterial::create([
        'title' => $request->title,
        'description' => $request->description,
        'video' => $video,
        'pdf' => $pdf,
    ]);

    return response()->json([
        'message' => 'Materi berhasil upload',
        'data' => $material
    ]);
}
```

---

## 5. Routes

### API Routes (`routes/api.php`)
```php
use App\Http\Controllers\SpeakingController;

Route::get('/speaking-materials', [SpeakingController::class, 'index']);
Route::post('/speaking-materials', [SpeakingController::class, 'store']);
Route::post('/speaking-materials/progress', [SpeakingController::class, 'saveProgress']);
```

### Web Routes (`routes/web.php`)
```php
use App\Http\Controllers\SpeakingController;

Route::get('/admin/dashboard', [SpeakingController::class, 'dashboard']);
Route::get('/admin/upload-speaking', [SpeakingController::class, 'create']);
Route::post('/admin/upload-speaking', [SpeakingController::class, 'storeWeb']);
Route::get('/materials', [SpeakingController::class, 'materials']);
```

---

## 6. Views & Template

### Layout Admin
`resources/views/layouts/admin.blade.php`

Fitur:
- Sidebar navigation
- Header dengan user info
- Alert notifications
- Responsive design

### Dashboard
`resources/views/admin/dashboard.blade.php`

Menampilkan:
- Statistik (total materi, video, PDF)
- Quick actions
- Tabel materi terbaru

### Form Upload
`resources/views/upload-speaking.blade.php`

Form fields:
- Judul (required)
- Deskripsi (optional)
- Video file (required)
- PDF file (optional)

### Daftar Materi
`resources/views/materials.blade.php`

Menampilkan:
- Grid layout materi
- Video player
- Link download PDF
- Tanggal upload

---

## 7. Testing

### A. Testing via Web Browser

#### 1. Akses Dashboard
```
http://127.0.0.1:8000/admin/dashboard
```

#### 2. Upload Materi
```
http://127.0.0.1:8000/admin/upload-speaking
```
- Isi form
- Pilih file video
- Pilih file PDF (optional)
- Klik Upload

#### 3. Lihat Daftar Materi
```
http://127.0.0.1:8000/materials
```

### B. Testing via Postman

#### 1. Import Collection
- Buka Postman
- Import file: `E-Learning_Speaking_Materials.postman_collection.json`

#### 2. Test Upload Material
**Request:**
- Method: POST
- URL: `http://127.0.0.1:8000/api/speaking-materials`
- Body: form-data
  - title: "Pengenalan"
  - description: "Belajar bahasa Ingris memperkenalkan diri"
  - video: [pilih file video]
  - pdf: [pilih file PDF]

**Expected Response:**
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

#### 3. Test Get All Materials
**Request:**
- Method: GET
- URL: `http://127.0.0.1:8000/api/speaking-materials`

**Expected Response:**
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

---

## 8. Troubleshooting

### Problem 1: File tidak bisa diupload
**Solusi:**
```bash
# Pastikan folder storage writable
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Pastikan symbolic link sudah dibuat
php artisan storage:link
```

### Problem 2: Video tidak bisa diputar
**Solusi:**
- Pastikan format video: MP4, MOV, atau AVI
- Cek file ada di `storage/app/public/videos/`
- Cek symbolic link: `public/storage` -> `storage/app/public`

### Problem 3: Error 413 (File too large)
**Solusi:**
Edit `php.ini`:
```ini
upload_max_filesize = 100M
post_max_size = 100M
max_execution_time = 300
```

Restart web server setelah edit.

### Problem 4: CSRF Token Mismatch
**Solusi:**
Pastikan form memiliki `@csrf`:
```blade
<form method="POST" action="/admin/upload-speaking">
    @csrf
    <!-- form fields -->
</form>
```

---

## 📝 Checklist Tugas

### Tugas 1: Test Entri Video dan PDF dari Postman ✅
- [x] Import Postman collection
- [x] Test upload dengan video
- [x] Test upload dengan video + PDF
- [x] Test get all materials
- [x] Verifikasi response JSON

### Tugas 2: Buat Template Admin Lebih Rapi ✅
- [x] Layout admin dengan sidebar
- [x] Dashboard dengan statistik
- [x] Form upload yang user-friendly
- [x] Daftar materi dengan grid layout
- [x] Responsive design
- [x] Modern CSS styling

---

## 🎨 Fitur Template Admin

### 1. Sidebar Navigation
- Dashboard
- Upload Materi
- Daftar Materi
- Kelola User
- Pengaturan
- Logout

### 2. Dashboard
- Card statistik (Total Materi, Video, PDF, Users)
- Quick actions buttons
- Tabel materi terbaru

### 3. Form Upload
- Input validation
- File type restriction
- Success/error alerts
- Responsive layout

### 4. Daftar Materi
- Grid card layout
- Embedded video player
- PDF download link
- Hover effects
- Empty state handling

---

## 🚀 Cara Menjalankan Project

```bash
# 1. Start Laravel server
php artisan serve

# 2. Akses aplikasi
# Dashboard: http://127.0.0.1:8000/admin/dashboard
# Upload: http://127.0.0.1:8000/admin/upload-speaking
# Materials: http://127.0.0.1:8000/materials

# 3. Test API dengan Postman
# Import collection: E-Learning_Speaking_Materials.postman_collection.json
# Base URL: http://127.0.0.1:8000/api
```

---

## 📚 Referensi

- [Laravel File Storage](https://laravel.com/docs/10.x/filesystem)
- [Laravel Validation](https://laravel.com/docs/10.x/validation)
- [Blade Templates](https://laravel.com/docs/10.x/blade)
- [Laravel Routing](https://laravel.com/docs/10.x/routing)

---

## 👨‍💻 Author
Isnardi, S.Kom, M.Kom

## 📅 Last Updated
11 Mei 2026
