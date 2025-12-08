# 📋 DEMO: CRUD Nilai Menggunakan API

## 🎯 Tujuan
Mendemonstrasikan CRUD (Create, Read, Update, Delete) pada tabel Nilai menggunakan pola **Web Controller → HTTP Request → REST API → Database**

---

## 📦 Persiapan

### 1. Pastikan Server Berjalan
```powershell
# Jalankan Laravel development server
php artisan serve
```
Server akan berjalan di: `http://localhost:8000`

### 2. Pastikan Database Sudah Terisi
```powershell
# Jika belum ada data, jalankan seeder
php artisan db:seed
```

### 3. Login sebagai Admin
- Buka browser: `http://localhost:8000/login`
- Gunakan kredensial admin (dari AdminUserSeeder):
  - **Email**: admin@example.com
  - **Password**: password

---

## 🧪 LANGKAH DEMO

### **STEP 1: Menampilkan Daftar Nilai (READ)**

#### A. Via Web Interface
1. Setelah login, klik menu **"Nilai (API)"** di sidebar
2. URL yang dibuka: `http://localhost:8000/nilai-api`
3. **Yang terjadi di belakang layar:**
   ```
   Browser → NilaiWebController::index() 
           → HTTP GET http://localhost:8000/api/nilai
           → NilaiController::index() 
           → Database Query: Nilai::with(['mahasiswa', 'mataKuliah'])->get()
           → Return JSON
           → Display di View
   ```
4. **Yang terlihat:**
   - Tabel dengan kolom: No, NIM, Nama Mahasiswa, Mata Kuliah, Nilai, Berkas, Aksi
   - Badge warna nilai (hijau ≥80, kuning ≥60, merah <60)
   - Tombol "Tambah Data", "Edit", "Hapus"

#### B. Test API Langsung (Optional)
```powershell
# Test API endpoint langsung menggunakan browser atau curl
# Buka di browser:
```
URL: `http://localhost:8000/api/nilai`

Atau via PowerShell:
```powershell
Invoke-RestMethod -Uri "http://localhost:8000/api/nilai" -Method Get | ConvertTo-Json
```

**Response yang diharapkan:**
```json
[
  {
    "id_nilai": 1,
    "NIM": "123456",
    "id_mk": 1,
    "nilai": 85,
    "berkas": null,
    "mahasiswa": {
      "NIM": "123456",
      "nama": "John Doe",
      ...
    },
    "mata_kuliah": {
      "id_mk": 1,
      "nama_mk": "Pemrograman Web",
      ...
    }
  }
]
```

---

### **STEP 2: Menambah Data Nilai (CREATE)**

#### A. Buka Form Input
1. Di halaman `/nilai-api`, klik tombol **"+ Tambah Data"**
2. URL yang dibuka: `http://localhost:8000/nilai-api/input`
3. **Yang terjadi di belakang layar:**
   ```
   Browser → NilaiWebController::create()
           → HTTP GET http://localhost:8000/api/mahasiswa (untuk dropdown)
           → HTTP GET http://localhost:8000/api/matakuliah (untuk dropdown)
           → Return data ke view
   ```

#### B. Isi Form
1. **Mahasiswa**: Pilih salah satu dari dropdown (contoh: "123456 - John Doe")
2. **Mata Kuliah**: Pilih salah satu dari dropdown (contoh: "Pemrograman Web (3 SKS)")
3. **Nilai**: Masukkan nilai (contoh: 88)
4. **Berkas**: (Optional) Upload file PDF/DOC/DOCX
5. Klik tombol **"Simpan"**

#### C. Proses Penyimpanan
**Yang terjadi di belakang layar:**
```
Browser Submit Form → NilaiWebController::store()
                    → Validasi data
                    → Upload file (jika ada)
                    → HTTP POST http://localhost:8000/api/nilai
                    → NilaiController::store()
                    → Database Insert: Nilai::create([...])
                    → Return JSON response
                    → Redirect ke /nilai-api dengan pesan sukses
```

#### D. Verifikasi
- Setelah submit, akan redirect ke halaman index
- Muncul alert hijau: "Data nilai berhasil ditambahkan"
- Data baru muncul di tabel

#### E. Test API Langsung (Optional)
```powershell
# Test create via API langsung
$body = @{
    NIM = "123456"
    id_mk = 1
    nilai = 88
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://localhost:8000/api/nilai" -Method Post -Body $body -ContentType "application/json"
```

---

### **STEP 3: Mengedit Data Nilai (UPDATE)**

#### A. Buka Form Edit
1. Di halaman `/nilai-api`, pada baris data yang ingin diedit, klik tombol **"Edit"** (kuning)
2. URL yang dibuka: `http://localhost:8000/nilai-api/{id}/edit` (contoh: `/nilai-api/1/edit`)
3. **Yang terjadi di belakang layar:**
   ```
   Browser → NilaiWebController::edit($id)
           → HTTP GET http://localhost:8000/api/nilai/1
           → HTTP GET http://localhost:8000/api/mahasiswa
           → HTTP GET http://localhost:8000/api/matakuliah
           → NilaiController::show($id)
           → Database Query: Nilai::find($id)
           → Return JSON
           → Populate form dengan data existing
   ```

#### B. Ubah Data
1. Form akan terisi otomatis dengan data yang ada
2. Ubah nilai yang diinginkan (contoh: ubah nilai dari 88 menjadi 92)
3. Bisa juga ganti mahasiswa atau mata kuliah
4. Klik tombol **"Update"**

#### C. Proses Update
**Yang terjadi di belakang layar:**
```
Browser Submit Form → NilaiWebController::update($id)
                    → Validasi data
                    → HTTP PUT http://localhost:8000/api/nilai/1
                    → NilaiController::update($request, $id)
                    → Database Update: $nilai->update([...])
                    → Return JSON response
                    → Redirect ke /nilai-api dengan pesan sukses
```

#### D. Verifikasi
- Alert hijau: "Data nilai berhasil diupdate"
- Data di tabel berubah sesuai yang diedit

#### E. Test API Langsung (Optional)
```powershell
# Test update via API
$body = @{
    NIM = "123456"
    id_mk = 1
    nilai = 92
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://localhost:8000/api/nilai/1" -Method Put -Body $body -ContentType "application/json"
```

---

### **STEP 4: Menghapus Data Nilai (DELETE)**

#### A. Hapus Data
1. Di halaman `/nilai-api`, pada baris yang ingin dihapus, klik tombol **"Hapus"** (merah)
2. Akan muncul dialog konfirmasi: **"Yakin ingin menghapus data ini?"**
3. Klik **"OK"** untuk konfirmasi

#### B. Proses Penghapusan
**Yang terjadi di belakang layar:**
```
Browser → Form submit DELETE method
        → NilaiWebController::destroy($id)
        → HTTP DELETE http://localhost:8000/api/nilai/1
        → NilaiController::destroy($id)
        → Database Delete: $nilai->delete()
        → Return JSON response
        → Redirect ke /nilai-api dengan pesan sukses
```

#### C. Verifikasi
- Alert hijau: "Data nilai berhasil dihapus"
- Data hilang dari tabel

#### D. Test API Langsung (Optional)
```powershell
# Test delete via API
Invoke-RestMethod -Uri "http://localhost:8000/api/nilai/1" -Method Delete
```

---

## 🔍 MONITORING & DEBUGGING

### 1. Cek Log Laravel
```powershell
# Monitor log real-time
Get-Content storage/logs/laravel.log -Wait -Tail 50
```

### 2. Cek Database Langsung
```powershell
# Akses tinker untuk query manual
php artisan tinker

# Di tinker:
>>> \App\Models\Nilai::with(['mahasiswa', 'mataKuliah'])->get();
>>> \App\Models\Nilai::count();
```

### 3. Test Semua API Endpoint
```powershell
# GET all nilai
Invoke-RestMethod -Uri "http://localhost:8000/api/nilai"

# GET single nilai
Invoke-RestMethod -Uri "http://localhost:8000/api/nilai/1"

# GET mahasiswa (untuk dropdown)
Invoke-RestMethod -Uri "http://localhost:8000/api/mahasiswa"

# GET matakuliah (untuk dropdown)
Invoke-RestMethod -Uri "http://localhost:8000/api/matakuliah"
```

---

## 📊 ALUR DATA LENGKAP

```
┌─────────────────────────────────────────────────────────────┐
│                         BROWSER                             │
│            (http://localhost:8000/nilai-api)                │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│              WEB CONTROLLER (NilaiWebController)            │
│  - index()    → HTTP GET  /api/nilai                        │
│  - create()   → HTTP GET  /api/mahasiswa & /api/matakuliah  │
│  - store()    → HTTP POST /api/nilai                        │
│  - edit($id)  → HTTP GET  /api/nilai/{id}                   │
│  - update()   → HTTP PUT  /api/nilai/{id}                   │
│  - destroy()  → HTTP DELETE /api/nilai/{id}                 │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       │ HTTP Request (using Http facade)
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│          API CONTROLLER (Api\NilaiController)               │
│  - index()    → Nilai::with(['mahasiswa', 'mataKuliah'])    │
│  - show($id)  → Nilai::with(['mahasiswa', 'mataKuliah'])    │
│  - store()    → Nilai::create([...])                        │
│  - update()   → $nilai->update([...])                       │
│  - destroy()  → $nilai->delete()                            │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│                   MODEL (Nilai.php)                         │
│  - Relations: belongsTo Mahasiswa, belongsTo MataKuliah     │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│                  DATABASE (nilai table)                     │
│  - id_nilai (PK), NIM (FK), id_mk (FK), nilai, berkas       │
└─────────────────────────────────────────────────────────────┘
```

---

## ✅ CHECKLIST DEMO

### Persiapan
- [ ] Server Laravel running (`php artisan serve`)
- [ ] Database terisi data (`php artisan db:seed`)
- [ ] Login sebagai admin

### Demo READ
- [ ] Buka menu "Nilai (API)"
- [ ] Tampil tabel dengan data nilai
- [ ] Test API endpoint: `GET /api/nilai`

### Demo CREATE
- [ ] Klik tombol "Tambah Data"
- [ ] Dropdown mahasiswa terisi
- [ ] Dropdown mata kuliah terisi
- [ ] Isi form dan submit
- [ ] Data baru muncul di tabel
- [ ] Test API endpoint: `POST /api/nilai`

### Demo UPDATE
- [ ] Klik tombol "Edit" pada salah satu data
- [ ] Form terisi dengan data existing
- [ ] Ubah nilai dan submit
- [ ] Data berubah di tabel
- [ ] Test API endpoint: `PUT /api/nilai/{id}`

### Demo DELETE
- [ ] Klik tombol "Hapus" pada salah satu data
- [ ] Konfirmasi dialog
- [ ] Data hilang dari tabel
- [ ] Test API endpoint: `DELETE /api/nilai/{id}`

---

## 🎓 PENJELASAN UNTUK PRESENTASI

### Poin-poin Penting yang Harus Dijelaskan:

1. **Perbedaan dengan CRUD Biasa:**
   - CRUD biasa: Controller langsung akses Model
   - CRUD API: Controller → HTTP Request → API → Model
   - Keuntungan: Separation of concerns, bisa diakses dari berbagai client

2. **Teknologi yang Digunakan:**
   - Laravel 11
   - RESTful API (apiResource routes)
   - Http facade untuk HTTP client
   - Eloquent ORM dengan relations
   - Blade templating

3. **Fitur yang Diimplementasikan:**
   - CRUD lengkap via API
   - Dropdown dinamis dari API
   - Validasi data
   - File upload (berkas)
   - Badge warna berdasarkan nilai
   - Konfirmasi delete

4. **Best Practices:**
   - Resource routes untuk API
   - Named routes untuk web
   - Middleware authentication
   - Error handling
   - Response JSON yang konsisten

---

## 🐛 TROUBLESHOOTING

### Problem: "Data tdk ditemukan" saat hit API
**Solusi:** Pastikan database sudah terisi data (jalankan seeder)

### Problem: Dropdown kosong di form
**Solusi:** Cek API mahasiswa dan matakuliah berjalan dengan baik

### Problem: 403 Forbidden
**Solusi:** Pastikan login sebagai admin, route memerlukan role admin

### Problem: File upload tidak berfungsi
**Solusi:** 
```powershell
# Pastikan direktori berkas_nilai exists dan writable
New-Item -ItemType Directory -Force -Path public/berkas_nilai
```

---

## 📝 KESIMPULAN

Demo ini menunjukkan implementasi lengkap CRUD menggunakan REST API dengan pola:
- **Separation of Concerns**: Web controller terpisah dari API controller
- **Reusability**: API bisa digunakan oleh berbagai client (web, mobile, dll)
- **RESTful**: Mengikuti standar HTTP methods (GET, POST, PUT, DELETE)
- **Modern Architecture**: Microservices-ready pattern

**Selamat mendemonstrasikan! 🎉**
