# 📋 Contoh Input untuk CRUD Operations

Dokumentasi ini berisi contoh input untuk semua operasi CRUD (Create, Read, Update, Delete) di aplikasi Sistem Penjadwalan Kuliah.

---

## 1. 📚 Mata Kuliah (Matakuliah)

### **CREATE** - Tambah Mata Kuliah Baru
**Route:** `POST /matakuliah`  
**Method:** `MatakuliahController@store`

#### Contoh Input (Form Data):
```json
{
  "kode_matakuliah": "IF101",
  "nama_matakuliah": "Algoritma dan Struktur Data",
  "type_matakuliah": "Teori",
  "semester": "3",
  "sks": 3
}
```

#### Contoh Input Lainnya:
```json
// Mata kuliah Praktikum
{
  "kode_matakuliah": "IF102",
  "nama_matakuliah": "Praktikum Pemrograman Web",
  "type_matakuliah": "Praktikum",
  "semester": "4",
  "sks": 2
}

// Mata kuliah Teori dan Praktikum
{
  "kode_matakuliah": "IF103",
  "nama_matakuliah": "Basis Data",
  "type_matakuliah": "Teori dan Praktikum",
  "semester": "5",
  "sks": 4
}
```

#### Validasi:
- `kode_matakuliah`: required, unique
- `nama_matakuliah`: required
- `type_matakuliah`: required (Teori | Praktikum | Teori dan Praktikum)
- `semester`: required
- `sks`: required, integer

---

### **UPDATE** - Update Mata Kuliah
**Route:** `PUT /matakuliah/{id}`  
**Method:** `MatakuliahController@update`

#### Contoh Input:
```json
{
  "kode_matakuliah": "IF101",
  "nama_matakuliah": "Algoritma dan Struktur Data (Updated)",
  "type_matakuliah": "Teori",
  "semester": "3",
  "sks": 4
}
```

---

### **DELETE** - Hapus Mata Kuliah
**Route:** `DELETE /matakuliah/{id}`  
**Method:** `MatakuliahController@destroy`

Tidak memerlukan input, hanya ID dari URL.

---

## 2. 🏢 Ruangan (Ruangan)

### **CREATE** - Tambah Ruangan Baru
**Route:** `POST /ruangan`  
**Method:** `RuanganController@store`

#### Contoh Input:
```json
{
  "kode_ruangan": "LAB-01",
  "nama_ruangan": "Laboratorium Komputer 1",
  "kapasitas_ruangan": "40",
  "type_ruangan": "Laboratorium"
}
```

#### Contoh Input Lainnya:
```json
// Ruangan Kelas
{
  "kode_ruangan": "A-101",
  "nama_ruangan": "Ruang Kelas A-101",
  "kapasitas_ruangan": "50",
  "type_ruangan": "Kelas"
}

// Ruangan Seminar
{
  "kode_ruangan": "SEM-01",
  "nama_ruangan": "Ruang Seminar",
  "kapasitas_ruangan": "100",
  "type_ruangan": "Seminar"
}
```

#### Validasi:
- `kode_ruangan`: required
- `nama_ruangan`: required
- `kapasitas_ruangan`: required
- `type_ruangan`: optional (dapat berupa: Kelas, Laboratorium, Seminar, dll)

---

### **UPDATE** - Update Ruangan
**Route:** `PUT /ruangan/{id}`  
**Method:** `RuanganController@update`

#### Contoh Input:
```json
{
  "kode_ruangan": "LAB-01",
  "nama_ruangan": "Laboratorium Komputer 1 (Updated)",
  "kapasitas_ruangan": "45",
  "type_ruangan": "Laboratorium"
}
```

---

## 3. 👨‍🏫 Dosen

### **CREATE** - Tambah Dosen Baru
**Route:** `POST /dosen`  
**Method:** `DosenController@store`

#### Contoh Input:
```json
{
  "nip": "198001012003121001",
  "nama": "Dr. Ahmad Wijaya, S.T., M.T.",
  "matakuliahnya": "Algoritma dan Struktur Data"
}
```

#### Contoh Input Lainnya:
```json
{
  "nip": "198502152010121002",
  "nama": "Prof. Dr. Siti Nurhaliza, S.Kom., M.Kom.",
  "matakuliahnya": "Basis Data"
}

{
  "nip": "199003202015031003",
  "nama": "Budi Santoso, S.T., M.Eng.",
  "matakuliahnya": "Pemrograman Web"
}
```

#### Validasi:
- `nip`: required, unique, numeric
- `nama`: required

**Catatan:** Field `matakuliahnya` sepertinya tidak digunakan di controller, tapi ada di model.

---

### **UPDATE** - Update Dosen
**Route:** `PUT /dosen/{id}`  
**Method:** `DosenController@update`

#### Contoh Input:
```json
{
  "nip": "198001012003121001",
  "nama": "Dr. Ahmad Wijaya, S.T., M.T., Ph.D."
}
```

---

## 4. 📅 Jadwal

### **CREATE** - Tambah Jadwal Baru
**Route:** `POST /jadwal`  
**Method:** `JadwalController@store`

#### Contoh Input:
```json
{
  "matakuliah_id": 1,
  "dosen_id": 1,
  "periode_id": 1,
  "jumlah_mhs": 35
}
```

#### Contoh Input Lainnya:
```json
{
  "matakuliah_id": 2,
  "dosen_id": 2,
  "periode_id": 1,
  "jumlah_mhs": 40
}

{
  "matakuliah_id": 3,
  "dosen_id": 1,
  "periode_id": 1,
  "jumlah_mhs": 25
}
```

#### Validasi:
- `matakuliah_id`: required, exists di tabel `matakuliahs`
- `dosen_id`: required, exists di tabel `dosens`
- `periode_id`: required, exists di tabel `periodes`
- `jumlah_mhs`: required, integer, min: 1

**Catatan:** Pastikan ID yang digunakan sudah ada di database.

---

### **UPDATE** - Update Jadwal
**Route:** `PUT /jadwal/{id}`  
**Method:** `JadwalController@update`

#### Contoh Input:
```json
{
  "matakuliah_id": 1,
  "dosen_id": 2,
  "periode_id": 1,
  "jumlah_mhs": 38
}
```

---

## 5. 📆 Hari

### **CREATE** - Tambah Hari Baru
**Route:** `POST /hari`  
**Method:** `HariController@store`

#### Contoh Input:
```json
{
  "kode_hari": "SEN",
  "hari": "Senin"
}
```

#### Contoh Input Lainnya:
```json
{
  "kode_hari": "SEL",
  "hari": "Selasa"
}

{
  "kode_hari": "RAB",
  "hari": "Rabu"
}

{
  "kode_hari": "KAM",
  "hari": "Kamis"
}

{
  "kode_hari": "JUM",
  "hari": "Jumat"
}
```

#### Validasi:
- `kode_hari`: required, unique, max: 10
- `hari`: required, max: 50

---

### **UPDATE** - Update Hari
**Route:** `PUT /hari/{id}`  
**Method:** `HariController@update`

#### Contoh Input:
```json
{
  "kode_hari": "SEN",
  "hari": "Senin"
}
```

---

## 6. ⏰ Jam

### **CREATE** - Tambah Jam Baru
**Route:** `POST /jam/store`  
**Method:** `JamController@store`

#### Contoh Input:
```json
{
  "kode_jam": "J01",
  "jamnya": "08:00 - 09:00"
}
```

#### Contoh Input Lainnya:
```json
{
  "kode_jam": "J02",
  "jamnya": "09:00 - 10:00"
}

{
  "kode_jam": "J03",
  "jamnya": "10:00 - 11:00"
}

{
  "kode_jam": "J04",
  "jamnya": "13:00 - 14:00"
}

{
  "kode_jam": "J05",
  "jamnya": "14:00 - 15:00"
}
```

#### Validasi:
- `kode_jam`: required
- `jamnya`: required

---

### **UPDATE** - Update Jam
**Route:** `PUT /jam/{id}`  
**Method:** `JamController@update`

#### Contoh Input:
```json
{
  "kode_jam": "J01",
  "jamnya": "08:00 - 09:30"
}
```

---

## 7. 📅 Periode

### **CREATE** - Tambah Periode Baru
**Route:** `POST /periode`  
**Method:** `PeriodeController@store`

#### Contoh Input:
```json
{
  "name": "Semester Ganjil 2024/2025"
}
```

#### Contoh Input Lainnya:
```json
{
  "name": "Semester Genap 2024/2025"
}

{
  "name": "Semester Ganjil 2023/2024"
}

{
  "name": "Semester Pendek 2024"
}
```

#### Validasi:
- `name`: required, string, max: 255

---

### **UPDATE** - Update Periode
**Route:** `PUT /periode/{id}`  
**Method:** `PeriodeController@update`

#### Contoh Input:
```json
{
  "name": "Semester Ganjil 2024/2025 (Updated)"
}
```

---

## 8. 👤 User (Basic)

### **CREATE** - Tambah User Baru
**Route:** `POST /basic`  
**Method:** `BasicController@store`

#### Contoh Input:
```json
{
  "name": "John",
  "last_name": "Doe",
  "email": "john.doe@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

#### Contoh Input Lainnya:
```json
{
  "name": "Jane",
  "last_name": "Smith",
  "email": "jane.smith@example.com",
  "password": "securePass456",
  "password_confirmation": "securePass456"
}
```

#### Validasi:
- `name`: required
- `last_name`: optional
- `email`: required, unique, email format
- `password`: required, min: 8 (biasanya)

**Catatan:** Password akan di-hash sebelum disimpan.

---

### **UPDATE** - Update User
**Route:** `PUT /basic/{id}`  
**Method:** `BasicController@update`

#### Contoh Input:
```json
{
  "name": "John",
  "last_name": "Doe Updated",
  "email": "john.doe.updated@example.com"
}
```

---

## 📝 Catatan Penting

### 1. **Format Request**
- Untuk form HTML: gunakan `application/x-www-form-urlencoded`
- Untuk API/JSON: gunakan `application/json` dengan header `Content-Type: application/json`

### 2. **Authentication**
- Beberapa route memerlukan middleware `auth`
- Pastikan user sudah login sebelum mengakses route yang dilindungi

### 3. **ID Requirements**
- Untuk UPDATE dan DELETE, pastikan ID yang digunakan sudah ada di database
- Untuk CREATE dengan foreign key (seperti `matakuliah_id`, `dosen_id`), pastikan ID tersebut sudah ada

### 4. **Unique Constraints**
- `kode_matakuliah`: harus unique
- `kode_ruangan`: sebaiknya unique (tidak ada validasi di controller)
- `nip`: harus unique
- `kode_hari`: harus unique
- `email`: harus unique

### 5. **Foreign Key Relationships**
- `Jadwal` memerlukan:
  - `matakuliah_id` yang valid
  - `dosen_id` yang valid
  - `periode_id` yang valid

---

## 🧪 Contoh Testing dengan cURL

### CREATE Mata Kuliah:
```bash
curl -X POST http://localhost:8000/matakuliah \
  -H "Content-Type: application/json" \
  -d '{
    "kode_matakuliah": "IF101",
    "nama_matakuliah": "Algoritma dan Struktur Data",
    "type_matakuliah": "Teori",
    "semester": "3",
    "sks": 3
  }'
```

### UPDATE Ruangan:
```bash
curl -X PUT http://localhost:8000/ruangan/1 \
  -H "Content-Type: application/json" \
  -d '{
    "kode_ruangan": "LAB-01",
    "nama_ruangan": "Laboratorium Komputer 1 (Updated)",
    "kapasitas_ruangan": "45",
    "type_ruangan": "Laboratorium"
  }'
```

### CREATE Jadwal:
```bash
curl -X POST http://localhost:8000/jadwal \
  -H "Content-Type: application/json" \
  -d '{
    "matakuliah_id": 1,
    "dosen_id": 1,
    "periode_id": 1,
    "jumlah_mhs": 35
  }'
```

---

## 📌 Tips

1. **Selalu validasi input** sebelum mengirim ke server
2. **Gunakan ID yang valid** untuk foreign key
3. **Periksa unique constraints** sebelum create
4. **Gunakan format yang konsisten** untuk kode (huruf besar, angka, dll)
5. **Test dengan data kecil dulu** sebelum menggunakan data besar

---

**Dokumentasi ini dibuat untuk membantu pengembangan dan testing aplikasi Sistem Penjadwalan Kuliah.**


