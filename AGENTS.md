# Aturan untuk agen
- Sumber kebenaran: docs/PRD.md. Jangan menambah fitur di luar PRD.
- Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js. Tanpa React/Vue.
- Query harus jalan di MySQL dan PostgreSQL (hindari sintaks khusus MySQL; pencarian pakai whereLike).
- Validasi lewat Form Request; hak akses lewat middleware/Policy di server.
- Daftar berpaginasi; slug unik; unggahan lewat disk Storage yang bisa diganti via .env.
- Jangan pernah commit .env, API key, atau password.
- Kerjakan per tahap, jalankan php artisan test, lalu jelaskan berkas yang diubah dalam bahasa Indonesia.
