# Mataholik - Sistem Pakar Penyakit Mata (PHP + SQLite)
<img width="573" height="118" alt="logo" src="https://github.com/user-attachments/assets/50faaab6-947b-4233-8756-0599d6c9e128" />

## Menjalankan (localhost)
1. Pastikan PHP 8+ dengan ekstensi `pdo_sqlite` (sudah aktif di XAMPP).
2. Cara cepat: buka terminal di folder ini, jalankan `php -S localhost:8000`, lalu buka http://localhost:8000
   Atau salin folder ini ke `htdocs` XAMPP dan buka http://localhost/mataholik
3. Database dibuat otomatis saat pertama dibuka (`data/mataholik.sqlite`). Hapus file itu untuk reset ke data rulebase awal.

Login admin: `admin` / `admin123` (menu Login di kanan atas).

## Metode
- Input user: 0, 0.2, 0.4, 0.6, 0.8, 1.0. Pertanyaan boleh dikosongkan (hanya yang diisi yang dihitung).
- CF gejala = CF pakar x CF user; CF gabungan: pendukung `CF1 + CF2 x (1 - CF1)`, penolak digabung terpisah, lalu `(pos + neg) / (1 - min(|pos|, |neg|))`.
- Forward chaining: 31 rule propositional. Diagnosis utama = CF tertinggi di antara penyakit yang minimal satu rule-nya terpenuhi (gejala dianggap hadir jika jawaban >= 0.4).
- Aturan penolakan (CF -0.8 / -1, 9 aturan): penyakit dikesampingkan jika jawaban gejala tersebut >= 0.6.
- Ambang 0.4 dan 0.6 ada di `inc/cf.php` (`AMBANG_ADA`, `AMBANG_TOLAK`).

## Struktur
`inc/data.json` rulebase (dari docx) · `inc/cf.php` mesin inferensi · `inc/db.php` skema + seed · `admin/` kelola data
