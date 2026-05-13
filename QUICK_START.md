# 🚀 Quick Start Guide - E-Learning Upload Materi

## ⚡ Setup dalam 5 Menit

### 1. Pastikan Storage Link Sudah Dibuat
```bash
php artisan storage:link
```

### 2. Jalankan Server
```bash
php artisan serve
```

### 3. Akses Aplikasi
Buka browser dan akses:
- **Dashboard**: http://127.0.0.1:8000/admin/dashboard
- **Upload**: http://127.0.0.1:8000/admin/upload-speaking
- **Materi**: http://127.0.0.1:8000/materials

---

## 📤 Upload Materi via Web

1. Buka: http://127.0.0.1:8000/admin/upload-speaking
2. Isi form:
   - **Judul**: Masukkan judul materi
   - **Deskripsi**: Masukkan deskripsi (optional)
   - **Video**: Pilih file video (MP4/MOV/AVI)
   - **PDF**: Pilih file PDF (optional)
3. Klik tombol **Upload Materi**
4. Tunggu proses upload selesai
5. Lihat hasilnya di: http://127.0.0.1:8000/materials

---

## 🔌 Test API dengan Postman

### Setup Postman
1. Buka Postman
2. Import file: `E-Learning_Speaking_Materials.postman_collection.json`
3. Collection akan muncul dengan 3 requests

### Test Upload
1. Pilih request: **Upload Material**
2. Tab **Body** → **form-data**
3. Isi fields:
   - `title` (text): "Pengenalan"
   - `description` (text): "Belajar memperkenalkan diri"
   - `video` (file): Pilih file video
   - `pdf` (file): Pilih file PDF
4. Klik **Send**
5. Lihat response JSON

### Test Get Materials
1. Pilih request: **Get All Materials**
2. Klik **Send**
3. Lihat list semua materi dalam JSON

---

## 📋 Checklist Testing

### Web Interface
- [ ] Akses dashboard berhasil
- [ ] Upload video berhasil
- [ ] Upload video + PDF berhasil
- [ ] Video bisa diputar di halaman materials
- [ ] PDF bisa didownload
- [ ] Success message muncul setelah upload

### API Testing
- [ ] POST /api/speaking-materials berhasil
- [ ] GET /api/speaking-materials menampilkan data
- [ ] Response JSON sesuai format
- [ ] video_url dan pdf_url ter-generate dengan benar

---

## 🎯 URL Reference

### Web Routes
| URL | Fungsi |
|-----|--------|
| `/admin/dashboard` | Dashboard admin dengan statistik |
| `/admin/upload-speaking` | Form upload materi |
| `/materials` | Daftar semua materi |

### API Routes
| Method | URL | Fungsi |
|--------|-----|--------|
| GET | `/api/speaking-materials` | List semua materi |
| POST | `/api/speaking-materials` | Upload materi baru |
| POST | `/api/speaking-materials/progress` | Simpan progress |

---

## 🐛 Troubleshooting Cepat

### Video tidak bisa diupload?
```bash
# Cek permission folder storage
chmod -R 775 storage

# Pastikan symbolic link ada
php artisan storage:link
```

### File terlalu besar?
Edit `php.ini`:
```ini
upload_max_filesize = 100M
post_max_size = 100M
```
Restart server setelah edit.

### CSRF Token error?
Pastikan form punya `@csrf`:
```blade
<form method="POST">
    @csrf
    <!-- fields -->
</form>
```

---

## 📚 Dokumentasi Lengkap

Untuk panduan detail, baca:
- `TUTORIAL_LENGKAP.md` - Tutorial step-by-step
- `SPEAKING_MATERIALS_API.md` - API documentation
- `RINGKASAN_IMPLEMENTASI.md` - Summary implementasi

---

## ✅ Selesai!

Jika semua checklist di atas berhasil, maka implementasi sudah **SUKSES** ✨

Selamat mencoba! 🎉
