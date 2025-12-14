# 🚀 Panduan Kolaborasi Project 

Project ini menggunakan **Laravel 10 + SB Admin 2**
---

> ❗ **JANGAN coding langsung di branch `main`**

### Workflow Standar

```bash
# 1. Ambil update terbaru
git pull origin main

# 2. Buat branch fitur masing-masing
git checkout -b fitur-nama-fitur

# 3. Lakukan coding (Laravel / UI / dll)

# 4. Simpan perubahan
git add .
git commit -m "Tambah fitur xxx"

# 5. Kirim ke GitHub
git push origin fitur-nama-fitur
```

### Setelah Push

1. Buka GitHub repository
2. Klik **Compare & Pull Request**
3. Pastikan target ke branch **`main`**
4. Klik **Merge Pull Request**

---

## 👥 Aturan Branch

| Branch            | Fungsi                    |
| ----------------- | ------------------------- |
| `main`            | Kode stabil (hasil merge) |
| `fitur-login`     | Fitur login               |
| `fitur-dashboard` | Fitur dashboard           |
| `fitur-crud-user` | CRUD user                 |

📌 **1 orang = 1 branch fitur**

---

## 📦 Tech Stack

* **Framework**: Laravel 10
* **Template Admin**: SB Admin 2
* **PHP**: >= 8.1
* **Database**: MySQL / MariaDB

---

## ⚙️ Requirements

Pastikan environment kamu memenuhi:

* PHP >= 8.1.0
* BCMath
* Ctype
* JSON
* Mbstring
* OpenSSL
* PDO
* Tokenizer
* XML

Cek PHP:

```bash
php -v
```

---

## 🧩 Cara Clone & Setup Project (UNTUK ANGGOTA TIM)

### 1️⃣ Clone Repository

```bash
git clone https://github.com/SyaifulAsfort23/kp-laravel.git
cd kp-laravel
```

---

### 2️⃣ Install Dependency

```bash
composer install
npm install
```

---

### 3️⃣ Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan:

```env
DB_DATABASE=nama_db
DB_USERNAME=root
DB_PASSWORD=
```

---

### 4️⃣ Migrasi Database

```bash
php artisan migrate
```

---

### 5️⃣ Jalankan Project

```bash
php artisan serve
```

Buka di browser:
👉 [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## ⚠️ Catatan Penting

* File `.env` **TIDAK ikut GitHub**
* Jangan push folder berikut:

  * `/vendor`
  * `/node_modules`
* Selalu lakukan `git pull origin main` sebelum mulai kerja

---

## 🎨 SB Admin 2 Preview

**Login**

![Login](https://imgur.com/YjGp6Sbl.png)

**Register**

![Register](https://imgur.com/Wj09cu4l.png)

**Dashboard**

![Dashboard](https://imgur.com/CrmOfT5l.png)

**Profile**

![Profile](https://imgur.com/5t4eS1rl.png)

**Logout**

![Logout](https://imgur.com/d9JclOYl.png)

---

## 📜 License

Project ini menggunakan lisensi **MIT** dan dibuat untuk keperluan **Kerja Praktik (KP)**.

---

## 🤝 Credits

* Laravel Framework
* SB Admin 2 (Start Bootstrap)
* LaravelEasyNav

---
