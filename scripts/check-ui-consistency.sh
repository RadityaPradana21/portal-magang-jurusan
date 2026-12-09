#!/usr/bin/env bash
# Pemeriksa tampilan: menjaga semua halaman konsisten dan patuh CSP. Jalan di CI dan bisa dijalankan lokal:
#   bash scripts/check-ui-consistency.sh            (memeriksa resources/views)
# Keluar dengan kode 1 jika ada pelanggaran.
#
# Aturan "semua view" (keamanan + satu sumber warna):
#   tanpa style=, <style, <script, onclick=, {!! !!}, CDN, warna bawaan Tailwind (bg-blue-600), warna sembarang ([#fff]).
# Aturan "view modul" (di luar components/ dan layouts/):
#   tanpa <button, <input (kecuali hidden), <select, <textarea, <table mentah; pakai <x-button>, <x-input>, dst.
# Aturan "struktur": setiap halaman @extends('layouts.app'|'layouts.guest') dan punya @section('title', ...).
set -u

VIEWS="${1:-resources/views}"
if [[ ! -d "$VIEWS" ]]; then
  echo "Folder $VIEWS tidak ada; pemeriksaan dilewati."
  exit 0
fi

fail=0
report() { printf 'GAGAL: %s\n%s\n\n' "$1" "$2"; fail=1; }

all_views()    { grep -rnE --include='*.blade.php' -e "$1" "$VIEWS" || true; }
module_views() { grep -rnE --include='*.blade.php' --exclude-dir=components --exclude-dir=layouts -e "$1" "$VIEWS" || true; }

PALETTE='(slate|gray|zinc|neutral|stone|red|orange|amber|yellow|lime|green|emerald|teal|cyan|sky|blue|indigo|violet|purple|fuchsia|pink|rose)'
UTIL='(bg|text|border|ring|divide|from|via|to|fill|stroke|outline|decoration|accent|caret|shadow|placeholder)'

out="$(all_views '(^|[[:space:]])style[[:space:]]*=|<style')";                      [[ -n "$out" ]] && report "style inline dilarang (CSP). Pakai kelas Tailwind." "$out"
out="$(all_views '<script')";                                                      [[ -n "$out" ]] && report "<script> di dalam view dilarang (CSP). Tulis di resources/js/." "$out"
out="$(all_views '[[:space:]]on[a-z]+[[:space:]]*=')";                             [[ -n "$out" ]] && report "atribut event inline (onclick=, dst.) dilarang (CSP)." "$out"
out="$(all_views '\{!!')";                                                         [[ -n "$out" ]] && report "{!! !!} tidak di-escape (risiko XSS). Pakai {{ }}." "$out"
out="$(all_views '(cdn\.jsdelivr|cdnjs\.|unpkg\.com|fonts\.googleapis|fonts\.bunny\.net|ajax\.googleapis|code\.jquery|cdn\.tailwindcss)')"
[[ -n "$out" ]] && report "sumber eksternal/CDN dilarang (CSP). Pakai paket npm + npm run build." "$out"
out="$(all_views "${UTIL}-${PALETTE}-[0-9]{2,3}")";                                [[ -n "$out" ]] && report "warna bawaan Tailwind dilarang. Pakai token: primary, ink, line, danger, success, warning, ... (resources/css/app.css)." "$out"
out="$(all_views '-\[(#|rgb|hsl)')";                                               [[ -n "$out" ]] && report "warna sembarang ([#...]) dilarang. Tambahkan token di resources/css/app.css lewat PR ke pemilik." "$out"

out="$(module_views '<button')";                                                   [[ -n "$out" ]] && report "<button> mentah di view modul. Pakai <x-button>." "$out"
out="$(module_views '<input[[:space:]]' | grep -v 'type="hidden"' || true)";       [[ -n "$out" ]] && report "<input> mentah di view modul. Pakai <x-input>." "$out"
out="$(module_views '<select')";                                                   [[ -n "$out" ]] && report "<select> mentah di view modul. Pakai <x-select>." "$out"
out="$(module_views '<textarea')";                                                 [[ -n "$out" ]] && report "<textarea> mentah di view modul. Pakai <x-textarea>." "$out"
out="$(module_views '<table')";                                                    [[ -n "$out" ]] && report "<table> mentah di view modul. Pakai <x-table>." "$out"

# Setiap halaman memakai layout bersama dan punya judul tab (halaman tanpa layout = gaya sendiri)
no_layout=""
no_title=""
while IFS= read -r f; do
  grep -q "@extends('layouts\." "$f" || no_layout+="$f"$'\n'
  grep -q "@section('title'" "$f" || no_title+="$f"$'\n'
done < <(find "$VIEWS" -name '*.blade.php' -not -path '*/components/*' -not -path '*/layouts/*' -not -path '*/errors/*' -not -path '*/vendor/*' -not -path '*/partials/*')
[[ -n "$no_layout" ]] && report "halaman tanpa @extends('layouts.app') atau @extends('layouts.guest')." "$no_layout"
[[ -n "$no_title" ]] && report "halaman tanpa @section('title', '...')." "$no_title"

if [[ $fail -eq 0 ]]; then echo "OK: tampilan konsisten dan patuh CSP ($VIEWS)."; fi
exit $fail
