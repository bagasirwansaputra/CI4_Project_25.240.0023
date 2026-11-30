#!/usr/bin/env bash
# === Setup CI4_Project_NIM (Linux/macOS/Git Bash) - jalankan DI DALAM folder ini ===
set -e
echo "[1/3] Mengunduh framework CodeIgniter 4..."
composer create-project codeigniter4/appstarter _tmp --no-interaction
cp -rn _tmp/. . ; rm -rf _tmp

echo "[2/3] Mengunduh AdminLTE 3.2.0..."
curl -L -o adminlte.zip https://github.com/ColorlibHQ/AdminLTE/archive/refs/tags/v3.2.0.zip
unzip -q -o adminlte.zip -d _adminlte
SRC=_adminlte/AdminLTE-3.2.0; DST=public/assets
mkdir -p $DST/vendor
cp -r $SRC/dist/css $SRC/dist/js $SRC/dist/img $DST/
for p in jquery bootstrap fontawesome-free; do cp -r $SRC/plugins/$p $DST/vendor/$p; done
rm -rf adminlte.zip _adminlte

echo "[3/3] Selesai! Jalankan: php spark serve"
