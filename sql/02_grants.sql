-- Hak akses minimum (butir 6.1, 5.16). Jalankan sebagai root DB SETELAH 01_schema.sql.
-- Ganti semua 'GANTI_...' dengan password acak panjang (>= 24 karakter), simpan di .env /
-- /etc/portal/*.cnf, jangan di git.
--
-- Catatan Laravel: tabel bawaan (migrations, sessions, cache, jobs, password_reset_tokens)
-- ikut diberi hak ke akun 'portal_app' bila dipakai. Perintah migrate dijalankan memakai
-- akun 'portal_migrate', bukan 'portal_app'.

-- 1) Akun aplikasi: tanpa DROP/ALTER/CREATE/GRANT, tanpa akses ke database lain
CREATE USER IF NOT EXISTS 'portal_app'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD_APP';
GRANT SELECT, INSERT, UPDATE, DELETE ON portal.users                   TO 'portal_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON portal.companies               TO 'portal_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON portal.student_profiles        TO 'portal_app'@'localhost';
GRANT SELECT, INSERT, UPDATE         ON portal.consents                TO 'portal_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON portal.cvs                     TO 'portal_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON portal.job_postings            TO 'portal_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON portal.applications            TO 'portal_app'@'localhost';
GRANT SELECT, INSERT, UPDATE         ON portal.data_deletion_requests  TO 'portal_app'@'localhost';
-- append-only: tidak bisa diubah atau dihapus lewat aplikasi (butir 6.9-6.11)
GRANT SELECT, INSERT                 ON portal.audit_logs              TO 'portal_app'@'localhost';
GRANT SELECT, INSERT                 ON portal.login_attempts          TO 'portal_app'@'localhost';

-- 2) Akun migrasi: dipakai hanya saat deploy
CREATE USER IF NOT EXISTS 'portal_migrate'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD_MIGRATE';
GRANT ALL PRIVILEGES ON portal.* TO 'portal_migrate'@'localhost';

-- 3) Akun backup: baca saja
CREATE USER IF NOT EXISTS 'portal_backup'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD_BACKUP';
GRANT SELECT, LOCK TABLES, SHOW VIEW, TRIGGER ON portal.* TO 'portal_backup'@'localhost';

-- 4) Akun pemeliharaan retensi: hanya boleh menghapus baris log lama
CREATE USER IF NOT EXISTS 'portal_maint'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD_MAINT';
GRANT SELECT, DELETE ON portal.audit_logs     TO 'portal_maint'@'localhost';
GRANT SELECT, DELETE ON portal.login_attempts TO 'portal_maint'@'localhost';

FLUSH PRIVILEGES;
