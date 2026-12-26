# Prompt backend (OpenCode)
Baca AGENTS.md dan docs/PRD.md. Kerjakan berurutan, berhenti setelah tiap tahap:
1. Lengkapi migration dan relasi (PRD bagian 5).
2. Login/logout tanpa registrasi; role admin dan editor; akun seeder dengan password dari .env.
3. CRUD admin sesuai hak akses PRD bagian 4, dengan Form Request, paginasi, unggah gambar.
4. CRUD modul khusus clubs dan club_events.
5. Feature test: editor 403 pada pengguna; tamu dialihkan dari admin; admin membuat UKM; slug tetap unik untuk nama sama; agenda ditolak bila ends_at sebelum starts_at.
