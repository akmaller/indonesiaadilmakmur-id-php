# Indonesia Adil Makmur (PHP)

Landing page statis berbasis PHP untuk inisiatif "Indonesia Adil Makmur". Berisi halaman utama, kebijakan privasi, dan ketentuan layanan, dengan desain modern, ikon, drawer mobile, serta slideshow hero.

## Fitur
- Layout responsif dengan drawer menu di mobile
- Slideshow hero 4 gambar (5 detik per slide)
- Ikon menu dan poin konten menggunakan Font Awesome
- Favicon + manifest + logo SVG
- Kontak via WhatsApp/email + tautan medsos
- Hardening dasar melalui `.htaccess` (rewrite, header keamanan, no-index listing)

## Struktur
- `index.php` halaman utama
- `partials_head.php` + `partials_footer.php` komponen layout
- `privacy.php` + `tos.php` halaman legal
- `assets/style.css` styling
- `assets/main.js` interaksi (drawer, smooth scroll)
- `assets/logo` dan `assets/favicon`

## Menjalankan secara lokal
Gunakan PHP built-in server:

```bash
php -S localhost:8000
```

Buka `http://localhost:8000`.

## Kustomisasi cepat
- Judul/deskripsi situs: edit di `partials_head.php`
- Ganti logo: `assets/logo/*.svg`
- Ganti gambar slideshow: edit daftar `img` di `index.php`
- Ubah tautan medsos: bagian kontak di `index.php`

## Catatan
- Link medsos dan WhatsApp masih dummy, silakan ganti dengan akun resmi.
- Jika menambah CDN/asset eksternal, perbarui CSP di `.htaccess`.

## Kredit
Dibuat oleh akmaller.
