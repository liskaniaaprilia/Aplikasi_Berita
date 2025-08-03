# Aplikasi_Berita


### 💡 **Nama Aplikasi Web**

**Portal Berita Sederhana dengan PHP & MySQL**

### 🎯 **Tujuan Aplikasi**

Aplikasi ini dibuat untuk mengelola dan menampilkan berita, termasuk fitur untuk menambahkan, mengedit, menghapus, dan membaca berita secara lengkap. Cocok digunakan untuk sistem CMS (Content Management System) sederhana.

---

## 🧩 Penjelasan Fitur Web Secara Detail

### 1. **Halaman Utama (`index.php`)**

* Berfungsi sebagai beranda dari web.
* Menyediakan navigasi ke:

  * **Halaman input berita**
  * **Arsip berita**
  * **Berita lengkap**

---

### 2. **Input Berita (`input_berita.php`)**

* Fitur ini memungkinkan **admin atau user** untuk:

  * Mengisi **judul** berita
  * Memilih **kategori** dari dropdown
  * Menulis **headline** dan **isi berita**
  * Menyertakan **nama pengirim**
* Data akan disimpan ke **tabel `berita`** di database.
* Validasi sederhana dilakukan dengan form input HTML.

---

### 3. **Arsip Berita (`arsip_berita.php`)**

* Menampilkan **daftar seluruh berita** yang sudah dimasukkan.
* Setiap berita ditampilkan dalam bentuk **list (ol)** lengkap dengan:

  * Judul (sebagai link menuju berita lengkap)
  * Nama pengirim
  * Tanggal
  * Kategori
  * Tombol **Edit**
  * Tombol **Delete** dengan konfirmasi JavaScript
* Diambil dari **relasi antara tabel `berita` dan `kategori`** menggunakan `JOIN`.

---

### 4. **Berita Lengkap (`berita_lengkap.php`)**

* Menampilkan isi lengkap dari berita yang dipilih.
* Parameter `id` berita dikirim melalui URL (GET).
* Informasi yang ditampilkan:

  * Judul
  * Tanggal dan pengirim
  * Kategori
  * Isi berita penuh dengan format `nl2br` (ganti newline jadi `<br>`).

---

### 5. **Edit Berita (`edit_berita.php`)**

* Digunakan untuk mengubah berita yang sudah ada.
* Fitur:

  * Ambil data berdasarkan `id_berita`
  * Tampilkan dalam form input
  * Setelah diedit, data di-*update* di database
* Termasuk fitur **dropdown kategori** dengan `selected` otomatis pada kategori lama.

---

### 6. **Delete Berita (`delete_berita.php`)**

* Menghapus berita berdasarkan `id_berita`.
* Menggunakan `GET` dan query `DELETE`.
* Ada fitur **konfirmasi JavaScript** dari halaman sebelumnya untuk mencegah penghapusan tidak sengaja.
* Setelah sukses, ditampilkan pesan keberhasilan dan link kembali ke arsip berita.

---

### 7. **Database (`koneksi.php`)**

* File ini digunakan untuk menyambungkan aplikasi dengan database MySQL.
* Biasanya berisi:

  ```php
  $conn = mysqli_connect("localhost", "root", "", "pw2");
  ```
* Semua file PHP lainnya akan `include "koneksi.php";` untuk menjalankan query SQL.

---

### 8. **Style CSS (`style.css`)**

* Mengatur tampilan teks, form, dan link agar lebih menarik.
* Beberapa efek desain:

  * Warna biru untuk link biasa
  * Efek highlight hijau saat hover
  * Tampilan seragam untuk input, textarea, dan dropdown

---

## 🗃️ Struktur Tabel Database (Perkiraan)

### **1. Tabel `kategori`**

```sql
CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nm_kategori VARCHAR(50)
);
```

### **2. Tabel `berita`**

```sql
CREATE TABLE berita (
    id_berita INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT,
    judul VARCHAR(255),
    headline TEXT,
    isi TEXT,
    pengirim VARCHAR(100),
    tanggal DATE,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);
```

---

## ⚙️ Cara Kerja Web Secara Umum

1. Admin membuka halaman input → menulis berita baru.
2. Berita masuk ke database.
3. Semua berita bisa dilihat di halaman arsip.
4. Admin dapat mengedit atau menghapus berita tertentu.
5. User dapat membaca berita lengkap dengan klik judul berita.


