# 🚀 Quick Start Guide - Demo CRUD Nilai API

## 📝 Persiapan Cepat (5 Menit)

### 1️⃣ Start Server
```powershell
php artisan serve
```
✅ Server running di: http://localhost:8000

### 2️⃣ Login Admin
- Buka: http://localhost:8000/login
- Email: `admin@example.com`
- Password: `password`

### 3️⃣ Akses Menu Nilai (API)
- Klik menu **"Nilai (API)"** di sidebar kiri
- Atau langsung: http://localhost:8000/nilai-api

---

## ⚡ Demo 4 Operasi CRUD (10 Menit)

### 1. READ (Lihat Data) ✅
**Aksi:** Buka halaman nilai-api  
**Hasil:** Tampil tabel dengan data nilai (NIM, Nama, Mata Kuliah, Nilai, Aksi)

**Behind the Scene:**
```
Web → GET http://localhost:8000/api/nilai → Database
```

---

### 2. CREATE (Tambah Data) ➕
**Aksi:**
1. Klik tombol **"+ Tambah Data"**
2. Pilih Mahasiswa dari dropdown
3. Pilih Mata Kuliah dari dropdown
4. Masukkan Nilai (0-100)
5. Upload Berkas (optional)
6. Klik **"Simpan"**

**Hasil:** Data baru muncul di tabel + alert sukses

**Behind the Scene:**
```
Web → POST http://localhost:8000/api/nilai + data → Database INSERT
```

**Test Manual API:**
```powershell
$body = @{NIM="123456"; id_mk=1; nilai=88} | ConvertTo-Json
Invoke-RestMethod -Uri "http://localhost:8000/api/nilai" -Method Post -Body $body -ContentType "application/json"
```

---

### 3. UPDATE (Edit Data) ✏️
**Aksi:**
1. Klik tombol **"Edit"** (kuning) pada salah satu baris
2. Form muncul dengan data terisi
3. Ubah nilai (contoh: 88 → 95)
4. Klik **"Update"**

**Hasil:** Data berubah di tabel + alert sukses

**Behind the Scene:**
```
Web → PUT http://localhost:8000/api/nilai/1 + data → Database UPDATE
```

**Test Manual API:**
```powershell
$body = @{NIM="123456"; id_mk=1; nilai=95} | ConvertTo-Json
Invoke-RestMethod -Uri "http://localhost:8000/api/nilai/1" -Method Put -Body $body -ContentType "application/json"
```

---

### 4. DELETE (Hapus Data) 🗑️
**Aksi:**
1. Klik tombol **"Hapus"** (merah) pada salah satu baris
2. Konfirmasi dialog: Klik **OK**

**Hasil:** Data hilang dari tabel + alert sukses

**Behind the Scene:**
```
Web → DELETE http://localhost:8000/api/nilai/1 → Database DELETE
```

**Test Manual API:**
```powershell
Invoke-RestMethod -Uri "http://localhost:8000/api/nilai/1" -Method Delete
```

---

## 🎯 Test Semua API Endpoint

### Test di Browser
Buka URL ini langsung di browser:

1. **GET All:** http://localhost:8000/api/nilai
2. **GET One:** http://localhost:8000/api/nilai/1
3. **GET Mahasiswa:** http://localhost:8000/api/mahasiswa
4. **GET Matakuliah:** http://localhost:8000/api/matakuliah

### Test via PowerShell
```powershell
# GET all nilai
Invoke-RestMethod -Uri "http://localhost:8000/api/nilai" | ConvertTo-Json

# GET single nilai
Invoke-RestMethod -Uri "http://localhost:8000/api/nilai/1" | ConvertTo-Json

# POST new nilai
$body = @{
    NIM = "123456"
    id_mk = 1
    nilai = 88
} | ConvertTo-Json
Invoke-RestMethod -Uri "http://localhost:8000/api/nilai" -Method Post -Body $body -ContentType "application/json"

# PUT update nilai
$body = @{
    NIM = "123456"
    id_mk = 1
    nilai = 95
} | ConvertTo-Json
Invoke-RestMethod -Uri "http://localhost:8000/api/nilai/1" -Method Put -Body $body -ContentType "application/json"

# DELETE nilai
Invoke-RestMethod -Uri "http://localhost:8000/api/nilai/1" -Method Delete
```

---

## 📋 Checklist Demo

### Persiapan
- [ ] Server running (`php artisan serve`)
- [ ] Login sebagai admin
- [ ] Menu "Nilai (API)" tersedia di sidebar

### Test Web Interface
- [ ] **READ:** Tampil tabel nilai dengan data
- [ ] **CREATE:** Tambah data baru via form → Data masuk tabel
- [ ] **UPDATE:** Edit data → Data berubah di tabel
- [ ] **DELETE:** Hapus data → Data hilang dari tabel

### Test API Langsung
- [ ] `GET /api/nilai` → Return JSON array
- [ ] `GET /api/nilai/1` → Return JSON object
- [ ] `POST /api/nilai` → Data tersimpan
- [ ] `PUT /api/nilai/1` → Data terupdate
- [ ] `DELETE /api/nilai/1` → Data terhapus

---

## 🎓 Poin Penting untuk Presentasi

### Konsep yang Harus Dijelaskan:
1. **Pola Arsitektur:** Web Controller → HTTP → API → Database
2. **Keuntungan:**
   - API bisa digunakan berbagai client (web, mobile, desktop)
   - Separation of concerns
   - Reusable endpoints
3. **Teknologi:**
   - Laravel 11
   - RESTful API (Resource routes)
   - Http facade (HTTP client)
   - Eloquent ORM with relations
4. **HTTP Methods:**
   - GET = Read
   - POST = Create
   - PUT = Update
   - DELETE = Delete

---

## 🐛 Troubleshooting

### Dropdown kosong?
```powershell
# Cek API mahasiswa
Invoke-RestMethod -Uri "http://localhost:8000/api/mahasiswa"
# Cek API matakuliah
Invoke-RestMethod -Uri "http://localhost:8000/api/matakuliah"
```

### Data tidak muncul?
```powershell
# Jalankan seeder
php artisan db:seed
```

### 403 Forbidden?
→ Pastikan login sebagai **admin** (role: admin)

---

## 📊 Visualisasi Alur

```
┌──────────┐
│ BROWSER  │ /nilai-api
└────┬─────┘
     │
     ▼
┌─────────────────────┐
│ NilaiWebController  │
│  - Http::get()      │
│  - Http::post()     │
│  - Http::put()      │
│  - Http::delete()   │
└────┬────────────────┘
     │ HTTP Request
     ▼
┌─────────────────────┐
│  API /api/nilai     │
│ NilaiController     │
└────┬────────────────┘
     │
     ▼
┌─────────────────────┐
│   DATABASE          │
│   nilai table       │
└─────────────────────┘
```

---

## ✅ Selesai!

Dengan mengikuti guide ini, Anda dapat mendemonstrasikan:
- ✅ CRUD lengkap via Web Interface
- ✅ CRUD langsung via API
- ✅ Pola Web Controller → API → Database
- ✅ RESTful API dengan HTTP methods

**Good luck with your presentation! 🎉**
