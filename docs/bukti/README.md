# Folder bukti

Bukti nyata untuk tiap butir Indeks KAMI yang diklaim "Diterapkan". **Simpan di repo privat atau drive tim**:
isinya detail konfigurasi server dan tidak boleh dipublikasikan. Jangan pernah memasukkan password, `.env`, kunci SSH, `APP_KEY`, atau `backup.key`.

```
docs/bukti/
  anggota1/   anggota2/   anggota3/   anggota4/   anggota5/
  server/<tanggal>/        <- keluaran collect-evidence.sh
  pentest/                 <- laporan ZAP, sqlmap, lynis, tabel temuan
```

Penamaan: `<butir>-<singkat>.<png|txt|pdf>`, mis. `6.17-lockout-akun.png`, `5.20-restore-test.txt`.
Nama berkas ditulis di kolom "Bukti terlampir" pada tracker Excel.
Screenshot: sembunyikan email asli, token, dan IP pribadi sebelum disimpan.
