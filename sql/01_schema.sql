-- Skema referensi Portal Lowongan Magang & Kerja Jurusan
-- Target: MariaDB 10.6+ / MySQL 8. Kalau tim memakai Laravel, jadikan ini acuan
-- untuk migration; nama tabel dan kolom sebaiknya dipertahankan supaya
-- 02_grants.sql tetap cocok.
--
-- Kolom bertanda [ENC] diisi ciphertext dari aplikasi (Laravel: cast 'encrypted'),
-- jadi tidak bisa dipakai untuk WHERE/UNIQUE/ORDER. Panjang VARCHAR(255) sengaja.

CREATE DATABASE IF NOT EXISTS portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portal;

CREATE TABLE users (
  id                    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name                  VARCHAR(120) NOT NULL,
  email                 VARCHAR(190) NOT NULL,
  password              VARCHAR(255) NOT NULL,                 -- hash (bcrypt/argon2id), bukan plaintext
  role                  ENUM('admin','hr','mahasiswa') NOT NULL,
  status                ENUM('pending','active','suspended') NOT NULL DEFAULT 'pending',
  email_verified_at     DATETIME NULL,
  failed_logins         SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until          DATETIME NULL,
  two_factor_secret     TEXT NULL,                             -- [ENC]
  two_factor_confirmed_at DATETIME NULL,
  password_changed_at   DATETIME NULL,
  last_login_at         DATETIME NULL,
  last_login_ip         VARCHAR(45) NULL,
  remember_token        VARCHAR(100) NULL,
  created_at            DATETIME NULL,
  updated_at            DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_role_status (role, status)
) ENGINE=InnoDB;

CREATE TABLE companies (
  id                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id             BIGINT UNSIGNED NOT NULL,                -- akun HR pemilik
  name                VARCHAR(160) NOT NULL,
  website             VARCHAR(190) NULL,
  description         TEXT NULL,
  verification_status ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  verified_by         BIGINT UNSIGNED NULL,                    -- admin yang memverifikasi
  verified_at         DATETIME NULL,
  rejection_reason    VARCHAR(255) NULL,
  created_at          DATETIME NULL,
  updated_at          DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_companies_user (user_id),
  CONSTRAINT fk_companies_user     FOREIGN KEY (user_id)     REFERENCES users(id),
  CONSTRAINT fk_companies_verifier FOREIGN KEY (verified_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE student_profiles (
  user_id    BIGINT UNSIGNED NOT NULL,
  nim        VARCHAR(255) NULL,                                -- [ENC]
  phone      VARCHAR(255) NULL,                                -- [ENC]
  prodi      VARCHAR(80)  NULL,
  angkatan   SMALLINT UNSIGNED NULL,
  bio        TEXT NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (user_id),
  CONSTRAINT fk_profiles_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Bukti persetujuan pemilik data (butir 5.14, 7.10)
CREATE TABLE consents (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id    BIGINT UNSIGNED NOT NULL,
  purpose    VARCHAR(60) NOT NULL,                             -- mis. 'pengolahan_profil', 'berbagi_cv_ke_mitra'
  version    VARCHAR(20) NOT NULL,                             -- versi teks persetujuan yang ditampilkan
  granted_at DATETIME NOT NULL,
  revoked_at DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_consents_user (user_id, purpose),
  CONSTRAINT fk_consents_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE cvs (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id       BIGINT UNSIGNED NOT NULL,
  original_name VARCHAR(255) NOT NULL,                         -- hanya untuk tampilan, jangan dipakai sebagai path
  stored_name   CHAR(40) NOT NULL,                             -- nama acak di storage (di luar webroot)
  mime          VARCHAR(100) NOT NULL,
  size_bytes    INT UNSIGNED NOT NULL,
  sha256        CHAR(64) NOT NULL,
  scan_status   ENUM('pending','clean','infected','error') NOT NULL DEFAULT 'pending',
  uploaded_at   DATETIME NOT NULL,
  deleted_at    DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cvs_stored (stored_name),
  KEY idx_cvs_user (user_id),
  CONSTRAINT fk_cvs_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE job_postings (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  company_id   BIGINT UNSIGNED NOT NULL,
  title        VARCHAR(160) NOT NULL,
  type         ENUM('magang','kerja') NOT NULL,
  location     VARCHAR(120) NULL,
  description  TEXT NOT NULL,
  requirements TEXT NULL,
  deadline     DATE NULL,
  status       ENUM('draft','pending_review','published','rejected','closed') NOT NULL DEFAULT 'draft',
  reviewed_by  BIGINT UNSIGNED NULL,
  reviewed_at  DATETIME NULL,
  review_note  VARCHAR(255) NULL,
  created_at   DATETIME NULL,
  updated_at   DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_jobs_status_deadline (status, deadline),
  KEY idx_jobs_company (company_id),
  CONSTRAINT fk_jobs_company  FOREIGN KEY (company_id)  REFERENCES companies(id),
  CONSTRAINT fk_jobs_reviewer FOREIGN KEY (reviewed_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE applications (
  id                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  job_id            BIGINT UNSIGNED NOT NULL,
  user_id           BIGINT UNSIGNED NOT NULL,                  -- mahasiswa pelamar
  cv_id             BIGINT UNSIGNED NOT NULL,
  cover_note        TEXT NULL,
  status            ENUM('submitted','reviewed','shortlisted','interview','accepted','rejected','withdrawn')
                    NOT NULL DEFAULT 'submitted',
  status_changed_by BIGINT UNSIGNED NULL,
  status_changed_at DATETIME NULL,
  created_at        DATETIME NULL,
  updated_at        DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_applications_job_user (job_id, user_id),       -- satu lamaran per lowongan
  KEY idx_applications_user (user_id),
  CONSTRAINT fk_apps_job  FOREIGN KEY (job_id)  REFERENCES job_postings(id),
  CONSTRAINT fk_apps_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_apps_cv   FOREIGN KEY (cv_id)   REFERENCES cvs(id),
  CONSTRAINT fk_apps_by   FOREIGN KEY (status_changed_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- Append-only: akun aplikasi hanya diberi INSERT dan SELECT (lihat 02_grants.sql)
CREATE TABLE audit_logs (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     BIGINT UNSIGNED NULL,                            -- tanpa FK: log harus bertahan walau akun dihapus
  action      VARCHAR(60) NOT NULL,                            -- mis. 'login.success', 'job.approve', 'cv.download'
  entity_type VARCHAR(40) NULL,
  entity_id   BIGINT UNSIGNED NULL,
  ip          VARCHAR(45) NULL,
  user_agent  VARCHAR(255) NULL,
  detail      JSON NULL,
  created_at  DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  PRIMARY KEY (id),
  KEY idx_audit_user (user_id, created_at),
  KEY idx_audit_action (action, created_at)
) ENGINE=InnoDB;

CREATE TABLE login_attempts (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  email      VARCHAR(190) NOT NULL,
  ip         VARCHAR(45) NOT NULL,
  success    TINYINT(1) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_attempts_ip (ip, created_at),
  KEY idx_attempts_email (email, created_at)
) ENGINE=InnoDB;

-- Permintaan hapus akun / data (butir 7.x PDP)
CREATE TABLE data_deletion_requests (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id      BIGINT UNSIGNED NOT NULL,
  requested_at DATETIME NOT NULL,
  processed_at DATETIME NULL,
  processed_by BIGINT UNSIGNED NULL,
  PRIMARY KEY (id),
  KEY idx_deletion_user (user_id),
  CONSTRAINT fk_deletion_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_deletion_by   FOREIGN KEY (processed_by) REFERENCES users(id)
) ENGINE=InnoDB;
