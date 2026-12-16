# Nihongo Manabu — Android Native WebView Wrapper

Proyek Android Gradle (Kotlin, `minSdk 24`, `targetSdk 34`) untuk membungkus aplikasi web **Nihongo Manabu** menjadi file `.apk` yang berjalan melalui jaringan lokal (Wi-Fi / Hotspot).

## Cara Menjalankan Server Lokal di Laptop (Windows)
1. Pastikan HP dan Laptop terhubung ke **Wi-Fi / Hotspot yang sama**.
2. Cek IPv4 lokal laptop melalui PowerShell/CMD: `ipconfig` (misalnya `192.168.1.10`).
3. Jalankan server CodeIgniter 4 dari root proyek `nihongo-manabu`:
   ```powershell
   php spark serve --host 0.0.0.0 --port 8080
   ```
4. Pastikan Windows Firewall mengizinkan port `8080` pada jaringan Private.

## Cara Build APK di Android Studio
1. Buka **Android Studio** → **Open** → pilih folder `android-app/`.
2. Tunggu **Gradle Sync** selesai.
3. Pilih **Build → Build Bundle(s) / APK(s) → Build APK(s)** (atau langsung klik **Run ▶** ke HP via USB Debugging).
4. Jika IP Wi-Fi laptop berubah, ketuk ikon **⚙️** di pojok kanan atas aplikasi atau isi kolom IP pada layar error tanpa perlu build ulang APK.
