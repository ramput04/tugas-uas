# PRD: Portal Kemahasiswaan (Project 23)

## 1. Tujuan
Portal publik unit Kemahasiswaan perguruan tinggi, berisi informasi kampus, direktori UKM, dan agenda kegiatan, dengan panel admin.

## 2. Fitur publik (tanpa login)
- Beranda: hero, sambutan, berita terbaru, pengumuman, agenda terdekat, UKM pilihan, footer
- Berita dan pengumuman: daftar berpaginasi dan detail (slug)
- Visi-misi, program studi, fasilitas
- Direktori UKM: cari nama, filter kategori, paginasi, detail UKM beserta agendanya
- Agenda kegiatan: filter UKM dan bulan, pisah akan datang / selesai, detail

## 3. Fitur admin (login)
CRUD berita, pengumuman, halaman (sambutan, visi-misi), program studi, fasilitas, UKM, agenda, dan pengguna.

## 4. Hak akses
| Modul | Admin | Editor |
|---|---|---|
| Berita, pengumuman, agenda | Ya | Ya |
| UKM, halaman, prodi, fasilitas | Ya | Tidak |
| Manajemen pengguna | Ya | Tidak (403) |

Tidak ada registrasi publik.

## 5. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email, password, role (admin/editor) |
| posts | type (berita/pengumuman), title, slug unik, body, image, published_at |
| pages | key unik, title, body |
| study_programs | name, slug unik, level, description |
| facilities | name, slug unik, description, image |
| clubs | name, slug unik, category, description, logo, advisor, contact, is_active |
| club_events | club_id (FK), title, slug unik, description, location, starts_at, ends_at, poster |

Relasi: clubs 1..* club_events (hapus UKM ikut menghapus agendanya).

## 6. Aturan validasi
- Judul/nama wajib, maksimal 150 karakter; slug dibuat otomatis dan unik
- Gambar jpg/png/webp, maksimal 2 MB
- ends_at tidak boleh sebelum starts_at

## 7. Nonfungsional
Laravel 13, Blade, Tailwind, Alpine.js; MySQL lokal, PostgreSQL Supabase dan Vercel untuk online; gambar di Supabase Storage; Data API nonaktif; tampilan rapi pada 360 px dan 1366 px.

## 8. Kriteria selesai
- [ ] Semua fitur publik dan CRUD berjalan
- [ ] Editor mendapat 403 pada manajemen pengguna
- [ ] Minimal 5 feature test lulus
- [ ] migrate --seed berhasil di MySQL dan PostgreSQL
- [ ] URL Vercel dapat diakses
