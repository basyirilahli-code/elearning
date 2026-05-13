# 🎨 Preview Aplikasi - E-Learning Upload Materi

## 📱 Tampilan Aplikasi

### 1. Dashboard Admin
```
┌─────────────────────────────────────────────────────────────────┐
│  E-Learning Admin                                    Admin User A│
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐       │
│  │  📚      │  │  🎥      │  │  📄      │  │  👥      │       │
│  │   25     │  │   25     │  │   20     │  │    0     │       │
│  │Total     │  │Video     │  │PDF       │  │Total     │       │
│  │Materi    │  │Uploaded  │  │Uploaded  │  │Users     │       │
│  └──────────┘  └──────────┘  └──────────┘  └──────────┘       │
│                                                                   │
│  Quick Actions                                                    │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐       │
│  │ 📤       │  │ 📚       │  │ 👥       │  │ ⚙️       │       │
│  │Upload    │  │Lihat     │  │Kelola    │  │Pengaturan│       │
│  │Materi    │  │Materi    │  │User      │  │          │       │
│  └──────────┘  └──────────┘  └──────────┘  └──────────┘       │
│                                                                   │
│  Materi Terbaru                                                   │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │ Judul          │ Deskripsi      │ Tanggal    │ Aksi    │   │
│  ├─────────────────────────────────────────────────────────┤   │
│  │ Pengenalan     │ Belajar...     │ 11 Mei 2026│ [Lihat] │   │
│  │ Grammar Basic  │ Dasar-dasar... │ 10 Mei 2026│ [Lihat] │   │
│  └─────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────┘
```

### 2. Form Upload Materi
```
┌─────────────────────────────────────────────────────────────────┐
│  Upload Materi Speaking                          Admin User A    │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Form Upload Materi                                               │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │                                                           │   │
│  │  Judul Materi *                                          │   │
│  │  ┌─────────────────────────────────────────────────┐   │   │
│  │  │ Masukkan judul materi                           │   │   │
│  │  └─────────────────────────────────────────────────┘   │   │
│  │                                                           │   │
│  │  Deskripsi                                               │   │
│  │  ┌─────────────────────────────────────────────────┐   │   │
│  │  │ Masukkan deskripsi materi                       │   │   │
│  │  │                                                  │   │   │
│  │  └─────────────────────────────────────────────────┘   │   │
│  │                                                           │   │
│  │  Video Materi * (MP4, MOV, AVI)                         │   │
│  │  ┌─────────────────────────────────────────────────┐   │   │
│  │  │ [Choose File] No file chosen                    │   │   │
│  │  └─────────────────────────────────────────────────┘   │   │
│  │  Format yang didukung: MP4, MOV, AVI                    │   │
│  │                                                           │   │
│  │  File PDF (Opsional)                                     │   │
│  │  ┌─────────────────────────────────────────────────┐   │   │
│  │  │ [Choose File] No file chosen                    │   │   │
│  │  └─────────────────────────────────────────────────┘   │   │
│  │  Upload file PDF sebagai materi pendukung               │   │
│  │                                                           │   │
│  │  ┌──────────────────┐  ┌──────────────────┐           │   │
│  │  │ 📤 Upload Materi │  │ 📚 Lihat Daftar  │           │   │
│  │  └──────────────────┘  └──────────────────┘           │   │
│  │                                                           │   │
│  └─────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────┘
```

### 3. Daftar Materi (Grid Layout)
```
┌─────────────────────────────────────────────────────────────────┐
│  Daftar Materi Speaking                          Admin User A    │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Semua Materi Speaking              [➕ Upload Materi Baru]     │
│                                                                   │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐         │
│  │ Pengenalan   │  │ Grammar      │  │ Vocabulary   │         │
│  │ Belajar...   │  │ Dasar-dasar..│  │ Kosakata...  │         │
│  ├──────────────┤  ├──────────────┤  ├──────────────┤         │
│  │ ▶️ [VIDEO]   │  │ ▶️ [VIDEO]   │  │ ▶️ [VIDEO]   │         │
│  │              │  │              │  │              │         │
│  │ [📄 Lihat PDF]│  │ [📄 Lihat PDF]│  │ [📄 Tidak ada]│         │
│  │ 11 Mei 2026  │  │ 10 Mei 2026  │  │ 09 Mei 2026  │         │
│  └──────────────┘  └──────────────┘  └──────────────┘         │
│                                                                   │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐         │
│  │ Pronunciation│  │ Conversation │  │ Listening    │         │
│  │ Cara...      │  │ Percakapan...│  │ Mendengar... │         │
│  ├──────────────┤  ├──────────────┤  ├──────────────┤         │
│  │ ▶️ [VIDEO]   │  │ ▶️ [VIDEO]   │  │ ▶️ [VIDEO]   │         │
│  │              │  │              │  │              │         │
│  │ [📄 Lihat PDF]│  │ [📄 Lihat PDF]│  │ [📄 Lihat PDF]│         │
│  │ 08 Mei 2026  │  │ 07 Mei 2026  │  │ 06 Mei 2026  │         │
│  └──────────────┘  └──────────────┘  └──────────────┘         │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🎨 Color Scheme

### Primary Colors
- **Sidebar**: #2c3e50 (Dark Blue-Gray)
- **Accent**: #3498db (Blue)
- **Success**: #27ae60 (Green)
- **Background**: #f5f7fa (Light Gray)

### Gradient Colors
- **Purple Gradient**: #667eea → #764ba2
- **Pink Gradient**: #f093fb → #f5576c
- **Blue Gradient**: #4facfe → #00f2fe
- **Green Gradient**: #43e97b → #38f9d7

---

## 📐 Layout Structure

### Sidebar (260px width)
```
┌─────────────────┐
│ E-Learning Admin│
├─────────────────┤
│ 📊 Dashboard    │
│ 📤 Upload       │ ← Active
│ 📚 Materi       │
│ 👥 Users        │
│ ⚙️ Settings     │
├─────────────────┤
│ 🚪 Logout       │
└─────────────────┘
```

### Main Content Area
```
┌─────────────────────────────────────┐
│ Header (Page Title + User Info)    │
├─────────────────────────────────────┤
│                                     │
│  Content Body                       │
│  - Alerts (if any)                  │
│  - Main content                     │
│  - Cards/Forms/Tables               │
│                                     │
└─────────────────────────────────────┘
```

---

## 🎬 User Flow

### Upload Materi Flow
```
Start
  ↓
[Dashboard] → Click "Upload Materi"
  ↓
[Form Upload]
  ↓
Fill Form:
  - Judul ✓
  - Deskripsi ✓
  - Video File ✓
  - PDF File (optional) ✓
  ↓
Click "Upload Materi"
  ↓
[Processing...]
  ↓
Success! → Redirect to Form
  ↓
Show Success Message
  ↓
Click "Lihat Daftar Materi"
  ↓
[Daftar Materi] → See uploaded material
  ↓
End
```

### View Materi Flow
```
Start
  ↓
[Dashboard] → Click "Lihat Materi"
  ↓
[Daftar Materi]
  ↓
Browse materials in grid
  ↓
Click video to play
  ↓
[Video Player] → Watch video
  ↓
Click "Lihat PDF" (if available)
  ↓
[PDF Viewer] → Read PDF
  ↓
End
```

---

## 📱 Responsive Design

### Desktop (> 768px)
- Sidebar: 260px width, fixed position
- Main content: Full width minus sidebar
- Grid: 3 columns for material cards

### Tablet (768px)
- Sidebar: 70px width (icons only)
- Main content: Adjusted width
- Grid: 2 columns for material cards

### Mobile (< 768px)
- Sidebar: Collapsible/hidden
- Main content: Full width
- Grid: 1 column for material cards

---

## 🎯 Interactive Elements

### Buttons
```
┌──────────────────┐
│ 📤 Upload Materi │  ← Primary Button (Blue)
└──────────────────┘

┌──────────────────┐
│ 📚 Lihat Materi  │  ← Success Button (Green)
└──────────────────┘
```

### Cards (Hover Effect)
```
Normal State:
┌──────────────┐
│ Material Card│
│              │
└──────────────┘

Hover State:
┌──────────────┐
│ Material Card│  ← Lifted up
│              │  ← Shadow increased
└──────────────┘
```

### Alerts
```
Success:
┌─────────────────────────────────┐
│ ✓ Materi berhasil upload        │  ← Green background
└─────────────────────────────────┘

Error:
┌─────────────────────────────────┐
│ ✗ Gagal upload materi           │  ← Red background
└─────────────────────────────────┘
```

---

## 🎨 Typography

### Headings
- H1: 24px, Bold (Page titles)
- H2: 20px, Semi-bold (Section titles)
- H3: 18px, Semi-bold (Card titles)

### Body Text
- Regular: 14px (Form labels, descriptions)
- Small: 12px (Helper text, timestamps)

### Font Family
- Primary: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif

---

## 📊 Dashboard Statistics

### Stat Cards Layout
```
┌─────────────────────────────────────────────────────┐
│  📚        🎥        📄        👥                   │
│  25        25       20         0                    │
│  Total     Video    PDF        Total                │
│  Materi    Upload   Upload     Users                │
└─────────────────────────────────────────────────────┘
```

Each card features:
- Icon with gradient background
- Large number (32px)
- Descriptive label (14px)
- Hover effect (lift + shadow)

---

## 🎥 Video Player

### Embedded Video
```
┌─────────────────────────────────┐
│                                 │
│         ▶️ VIDEO PLAYER         │
│                                 │
│  ━━━━━━━━━━━━━━━━━━━━━━━━━━━  │
│  0:00 / 0:19                    │
│                                 │
└─────────────────────────────────┘
```

Features:
- HTML5 video player
- Controls: play, pause, volume, fullscreen
- Responsive width (max 500px)
- Rounded corners (10px)

---

## 📄 PDF Viewer

### PDF Link Button
```
┌──────────────┐
│ 📄 Lihat PDF │  ← Opens in new tab
└──────────────┘
```

When no PDF:
```
┌──────────────────┐
│ 📄 Tidak ada PDF │  ← Disabled state (gray)
└──────────────────┘
```

---

## ✨ Animation & Transitions

### Hover Effects
- Buttons: `transform: translateY(-2px)` + shadow
- Cards: `transform: translateY(-5px)` + shadow
- Links: `text-decoration: underline`

### Transition Duration
- All transitions: `0.3s ease`

### Loading States
- Form submission: Button disabled + loading text
- File upload: Progress indicator (if large file)

---

## 🎨 Empty States

### No Materials Yet
```
┌─────────────────────────────────┐
│                                 │
│           📚                    │
│                                 │
│    Belum Ada Materi             │
│    Silakan upload materi        │
│    speaking pertama Anda        │
│                                 │
│    [Upload Materi]              │
│                                 │
└─────────────────────────────────┘
```

---

## 🎯 Call-to-Action Buttons

### Primary CTA
```
┌──────────────────────┐
│  📤 Upload Materi    │  ← Blue, prominent
└──────────────────────┘
```

### Secondary CTA
```
┌──────────────────────┐
│  📚 Lihat Daftar     │  ← Green, less prominent
└──────────────────────┘
```

---

## 📱 Mobile Preview

```
┌─────────────────┐
│ ☰  E-Learning  │  ← Hamburger menu
├─────────────────┤
│                 │
│  Dashboard      │
│                 │
│  ┌───────────┐ │
│  │ 📚  25    │ │  ← Stacked stats
│  │ Total     │ │
│  └───────────┘ │
│                 │
│  ┌───────────┐ │
│  │ Material  │ │  ← Single column
│  │ Card      │ │
│  └───────────┘ │
│                 │
└─────────────────┘
```

---

## 🎨 Design Principles

1. **Clean & Modern**: Minimalist design with focus on content
2. **User-Friendly**: Intuitive navigation and clear CTAs
3. **Responsive**: Works on all devices
4. **Accessible**: Good contrast ratios and readable fonts
5. **Professional**: Suitable for educational platform

---

**Preview ini menggambarkan tampilan visual dari aplikasi yang telah dibuat.**
**Untuk melihat tampilan sebenarnya, jalankan aplikasi di browser.**
