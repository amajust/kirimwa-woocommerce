=== KirimWA — WhatsApp Notifications for WooCommerce ===
Contributors: amajust, kirimwa
Tags: whatsapp, woocommerce, order notifications, whatsapp api, otp
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 0.1.0
License: MIT
License URI: https://opensource.org/licenses/MIT

Kirim notifikasi pesanan WooCommerce otomatis ke WhatsApp pembeli lewat REST API KirimWA.

== Description ==

KirimWA menghubungkan toko WooCommerce Anda ke WhatsApp sehingga pembeli otomatis menerima kabar status pesanan — dikirim dari nomor WhatsApp Anda sendiri lewat scan QR, tanpa biaya per pesan.

**Fitur**

* Kirim notifikasi saat pesanan masuk status tertentu (Diproses, Selesai, Ditahan, Dibatalkan, dan lainnya).
* Template pesan dengan placeholder: `{name}`, `{order_id}`, `{total}`, `{status}`, `{items}`, dan lainnya.
* Anti-duplikat: satu notifikasi per status per pesanan, agar kuota tidak terpakai dua kali.
* Format nomor otomatis: `08…`, `8…`, `+62…` dikonversi ke format `62…`.
* Catatan pesanan (order note) otomatis setiap kali pengiriman berhasil atau gagal.
* Halaman "Kirim pesan tes" untuk memastikan konfigurasi API key sudah benar.
* Kompatibel dengan WooCommerce HPOS (High-Performance Order Storage).

**Yang Anda butuhkan**

* Akun KirimWA gratis di https://kirimwa.cloud (1.000 pesan/bulan, tanpa kartu kredit).
* Satu nomor WhatsApp yang ditautkan lewat scan QR di console KirimWA.
* API key dari console KirimWA.

KirimWA memakai metode WhatsApp tidak resmi (bukan WhatsApp Business API milik Meta). Layanan hanya mengirim pesan teks, dan pesan tidak dijamin sampai. Baca https://kirimwa.cloud/legal/terms.

== Installation ==

1. Unggah folder plugin ke `/wp-content/plugins/`, atau pasang ZIP lewat **Plugins → Add New → Upload Plugin**.
2. Aktifkan plugin melalui menu **Plugins**.
3. Buka **WooCommerce → KirimWA WhatsApp**.
4. Isi **API Key** (dan biarkan Base URL default), pilih status pemicu, lalu simpan.
5. Gunakan tombol **Kirim pesan tes** untuk memverifikasi koneksi.

== Frequently Asked Questions ==

= Apakah ini WhatsApp Business API resmi? =

Bukan. KirimWA adalah gateway WhatsApp tidak resmi yang memakai scan QR. Cocok untuk notifikasi transaksional dalam jumlah wajar, tetapi tidak punya jaminan uptime maupun jaminan pesan sampai seperti WABA resmi.

= Apakah notifikasi dikirim lebih dari sekali? =

Tidak. Plugin menyimpan status yang sudah dikirimi notifikasi pada meta pesanan, sehingga perubahan status berulang tidak mengirim pesan ganda.

= Bagaimana cara mendapatkan API key? =

Daftar gratis di https://kirimwa.cloud, tautkan nomor WhatsApp lewat scan QR di console, lalu buat API key di menu console.

= Nomor apa saja yang didukung? =

Nomor Indonesia `08…`, `8…`, `62…`, dan `+62…` otomatis dinormalisasi. Nomor internasional juga didukung bila ditulis dengan kode negara.

== Changelog ==

= 0.1.0 =
* Rilis awal: notifikasi status pesanan, template placeholder, anti-duplikat, dan pengiriman pesan tes.
