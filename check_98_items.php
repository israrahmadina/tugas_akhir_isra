<?php

$tests = [
    // 1. AuthController (6)
    ["AuthController", "Halaman login dapat diakses dengan sukses", "Controller, View", "Request GET `/login`", "Sistem mengembalikan status 200 dan form login ditampilkan", "Sistem mengembalikan status 200 dan form login berhasil dimuat", "Lulus"],
    ["AuthController", "Login gagal jika email atau password salah", "Controller, Request, Model, Database", "Email dan password salah", "Sistem mengembalikan status 302 dan pesan error kredensial muncul", "Sistem mengembalikan status 302 dan pesan kesalahan kredensial muncul", "Lulus"],
    ["AuthController", "Registrasi gagal jika input tidak lengkap", "Controller, Request, Validasi", "Form registrasi dengan kolom kosong", "Sistem mengembalikan status 302 dan pesan validasi error muncul", "Sistem mengembalikan status 302 dan pendaftaran ditolak", "Lulus"],
    ["AuthController", "Logout berhasil mengakhiri sesi user", "Controller, Session", "Request POST `/logout`", "Sistem mengembalikan status 302 dan sesi user dihapus", "Sistem mengembalikan status 302 dan sesi user berhasil diakhiri", "Lulus"],
    ["AuthController", "Tamu tanpa login tidak bisa akses pelaporan", "Middleware, Session", "Request GET `/kelompok/pelaporan` tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan tamu dialihkan ke login", "Lulus"],
    ["AuthController", "Kelompok binaan dapat mengakses index pelaporan", "Middleware, Controller, View", "Request GET `/kelompok/pelaporan` dengan akun kelompok", "Sistem mengembalikan status 200 dan halaman pelaporan terbuka", "Sistem mengembalikan status 200 dan halaman pelaporan berhasil dimuat", "Lulus"],

    // 2. CatalogController (1)
    ["CatalogController", "Halaman katalog publik dapat diakses bebas", "Controller, Model, View", "Request GET ke `/catalog` tanpa autentikasi", "Sistem mengembalikan status 200 dan daftar katalog produk terbuka", "Sistem mengembalikan status 200 dan katalog produk berhasil ditampilkan", "Lulus"],

    // 3. ForgotPasswordController (4)
    ["ForgotPasswordController", "Halaman lupa password dapat diakses", "Controller, View", "Request GET ke `/forgot-password`", "Sistem mengembalikan status 200 dan form lupa password terbuka", "Sistem mengembalikan status 200 dan form lupa password berhasil dimuat", "Lulus"],
    ["ForgotPasswordController", "Kirim OTP gagal jika email tidak terdaftar", "Controller, Request, Model, Database", "Email yang tidak ada di database", "Sistem mengembalikan status 302 dan pesan email tidak ditemukan", "Sistem mengembalikan status 302 dan muncul error email tidak terdaftar", "Lulus"],
    ["ForgotPasswordController", "Form verifikasi OTP redirect jika tanpa sesi email", "Controller, Session", "Request GET `/verify-otp` langsung tanpa sesi", "Sistem mengembalikan status 302 dan redirect ke form lupa password", "Sistem mengembalikan status 302 dan diarahkan kembali ke awal", "Lulus"],
    ["ForgotPasswordController", "Form reset password redirect jika tanpa sesi verified", "Controller, Session", "Request GET `/reset-password` langsung", "Sistem mengembalikan status 302 dan redirect ke tahapan awal", "Sistem mengembalikan status 302 dan proses reset dibatalkan", "Lulus"],

    // 4. NotifikasiController (2)
    ["NotifikasiController", "Tamu tidak dapat mengakses notifikasi", "Middleware, Session", "Request GET `/notifikasi` tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["NotifikasiController", "User kelompok dapat mengakses notifikasi", "Middleware, Controller, Model, View", "Request GET `/notifikasi` dengan akun kelompok", "Sistem mengembalikan status 200 dan daftar notifikasi dimuat", "Sistem mengembalikan status 200 dan notifikasi berhasil ditampilkan", "Lulus"],

    // 5. PelaporanController (10)
    ["PelaporanController", "Cek jadwal menampilkan status belum mulai dan aktif", "Controller, Model, Database", "ID Kelompok Usaha & tanggal request", "Sistem mengembalikan status 200 dan status jadwal pelaporan", "Sistem mengembalikan status 200 dan periode aktif ditampilkan", "Lulus"],
    ["PelaporanController", "Simpan pelaporan pertama kali (stup awal & saat ini)", "Controller, Request, Validasi, Model, Storage, Database", "Data produksi, stup awal, stup saat ini, file bukti", "Sistem mengembalikan status 302, data laporan & stup awal tersimpan", "Sistem mengembalikan status 302 dan data awal tersimpan di database", "Lulus"],
    ["PelaporanController", "Simpan pelaporan kedua hanya ubah stup saat ini", "Controller, Request, Validasi, Model, Database", "Data perkembangan stup & produksi periode lanjutan", "Sistem mengembalikan status 302, laporan tersimpan tanpa ubah stup awal", "Sistem mengembalikan status 302 dan stup awal tetap dipertahankan", "Lulus"],
    ["PelaporanController", "Update pelaporan berhasil saat status masih pending", "Controller, Request, Validasi, Model, Database", "Form pembaruan data laporan pending", "Sistem mengembalikan status 302 dan data laporan berhasil diperbarui", "Sistem mengembalikan status 302 dan data baru tersimpan di database", "Lulus"],
    ["PelaporanController", "Update pelaporan ditolak jika sudah divalidasi seksi", "Controller, Model, Session", "Request update pada laporan status Validated", "Sistem mengembalikan status 302 dan mencegah perubahan data", "Sistem mengembalikan status 302 dan penolakan perubahan aktif", "Lulus"],
    ["PelaporanController", "Update pelaporan ditolak jika diverifikasi penyuluh", "Controller, Model, Session", "Request update pada laporan status Verified", "Sistem mengembalikan status 302 dan mencegah perubahan data", "Sistem mengembalikan status 302 dan perubahan ditolak", "Lulus"],
    ["PelaporanController", "Update pelaporan berhasil jika status ditolak seksi", "Controller, Request, Validasi, Model, Database", "Data revisi laporan dan catatan perbaikan", "Sistem mengembalikan status 302 dan laporan masuk verifikasi ulang", "Sistem mengembalikan status 302 dan status berhasil direset", "Lulus"],
    ["PelaporanController", "Update pelaporan berhasil ganti dan hapus foto bukti", "Controller, Request, Storage, Database", "Upload file foto bukti laporan baru", "Sistem mengembalikan status 302, foto baru disimpan, file lama dihapus", "Sistem mengembalikan status 302 dan berkas storage terbarui bersih", "Lulus"],
    ["PelaporanController", "Riwayat dapat diakses oleh user kelompok pemilik", "Controller, Model, Database, View", "Request GET riwayat oleh pemilik akun", "Sistem mengembalikan status 200 dan daftar riwayat ditampilkan", "Sistem mengembalikan status 200 dan riwayat berhasil ditampilkan", "Lulus"],
    ["PelaporanController", "Riwayat ditolak 403 jika diakses bukan kelompok", "Middleware, Controller", "Request GET riwayat oleh role selain kelompok", "Sistem mengembalikan status 403 Forbidden", "Sistem mengembalikan status 403 Forbidden", "Lulus"],

    // 6. WilayahController (2)
    ["WilayahController", "Endpoint API provinsi mengembalikan response JSON", "Controller, Model, Database, Response", "Request GET `/api/provinsi`", "API mengembalikan status 200 dan payload JSON daftar provinsi", "API mengembalikan status 200 dan data JSON provinsi berhasil dikirim", "Lulus"],
    ["WilayahController", "Endpoint API kabupaten mengembalikan response JSON", "Controller, Model, Database, Response", "Request GET `/api/kabupaten/{id}`", "API mengembalikan status 200 dan payload JSON daftar kabupaten", "API mengembalikan status 200 dan data JSON kabupaten berhasil dikirim", "Lulus"],

    // 7. Admin\KategoriProdukController (3)
    ["Admin/KategoriProduk", "Tamu tidak dapat mengakses kategori produk index", "Middleware, Session", "Request GET `/admin/kategori-produk` tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Admin/KategoriProduk", "Admin dapat mengakses kategori produk index", "Middleware, Controller, Model, View", "Request GET `/admin/kategori-produk` akun Admin", "Sistem mengembalikan status 200 dan master kategori ditampilkan", "Sistem mengembalikan status 200 dan data kategori berhasil dimuat", "Lulus"],
    ["Admin/KategoriProduk", "Tambah kategori produk gagal validasi jika kosong", "Controller, Request, Validasi", "Form submit nama kategori kosong", "Sistem mengembalikan status 302 dan pesan validasi nama wajib diisi", "Sistem mengembalikan status 302 dan form ditolak", "Lulus"],

    // 8. Admin\KelompokUsahaController (16)
    ["Admin/KelompokUsaha", "Menampilkan data kelompok usaha di halaman index", "Controller, Model, Database, View", "Request GET ke `/admin/kelompok-usaha`", "Sistem mengembalikan status 200 dan data kelompok ditampilkan", "Sistem mengembalikan status 200 dan tabel kelompok berhasil dimuat", "Lulus"],
    ["Admin/KelompokUsaha", "Menampilkan data kelompok usaha tersaring filter", "Controller, Request, Model, Database", "Parameter query filter KPHL / Lembaga", "Sistem mengembalikan status 200 dan data tersaring ditampilkan", "Sistem mengembalikan status 200 dan filter data berfungsi", "Lulus"],
    ["Admin/KelompokUsaha", "Membuka halaman form tambah kelompok usaha", "Controller, View", "Request GET form tambah kelompok", "Sistem mengembalikan status 200 dan form tambah ditampilkan", "Sistem mengembalikan status 200 dan form berhasil dimuat", "Lulus"],
    ["Admin/KelompokUsaha", "Tambah kelompok usaha dengan data valid berhasil", "Controller, Request, Validasi, Model, Database", "Data profil kelompok dan akun user lengkap", "Sistem mengembalikan status 302 dan akun kelompok berhasil dibuat", "Sistem mengembalikan status 302 dan data tersimpan di database", "Lulus"],
    ["Admin/KelompokUsaha", "Tambah KTH dengan kode penyuluh valid berhasil", "Controller, Request, Validasi, Model, Database", "Data kelompok KTH & kode penyuluh valid", "Sistem mengembalikan status 302 dan relasi penyuluh tersimpan", "Sistem mengembalikan status 302 dan kelompok terhubung ke penyuluh", "Lulus"],
    ["Admin/KelompokUsaha", "Tambah KTH gagal jika kode penyuluh tidak ditemukan", "Controller, Request, Validasi, Database", "Data kelompok KTH & kode penyuluh fiktif", "Sistem mengembalikan status 302 dan error kode penyuluh tidak ada", "Sistem mengembalikan status 302 dan transaksi dibatalkan", "Lulus"],
    ["Admin/KelompokUsaha", "Tambah KPS dengan kode lembaga valid berhasil", "Controller, Request, Validasi, Model, Database", "Data kelompok KPS & kode lembaga valid", "Sistem mengembalikan status 302 dan relasi lembaga tersimpan", "Sistem mengembalikan status 302 dan kelompok terhubung ke lembaga", "Lulus"],
    ["Admin/KelompokUsaha", "Tambah KPS gagal jika kode lembaga tidak ditemukan", "Controller, Request, Validasi, Database", "Data kelompok KPS & kode lembaga fiktif", "Sistem mengembalikan status 302 dan error kode lembaga tidak ada", "Sistem mengembalikan status 302 dan transaksi dibatalkan", "Lulus"],
    ["Admin/KelompokUsaha", "Tambah kelompok gagal saat validasi tidak lengkap", "Controller, Request, Validasi", "Form submit dengan field wajib kosong", "Sistem mengembalikan status 302 dan pesan validasi field muncul", "Sistem mengembalikan status 302 dan validasi error muncul", "Lulus"],
    ["Admin/KelompokUsaha", "Rollback transaksi tambah kelompok saat terjadi error", "Controller, Database Transaction, Model", "Simulasi error saat penyimpanan database", "Sistem membatalkan transaksi dan tidak ada data yang tersimpan", "Transaksi di-rollback dan integritas data terjaga", "Lulus"],
    ["Admin/KelompokUsaha", "Update data kelompok usaha dengan data valid", "Controller, Request, Validasi, Model, Database", "Data pembaruan profil kelompok", "Sistem mengembalikan status 302 dan data kelompok diperbarui", "Sistem mengembalikan status 302 dan perubahan tersimpan", "Lulus"],
    ["Admin/KelompokUsaha", "Update mengembalikan 404 jika user tidak ditemukan", "Controller, Model, Database", "Request update dengan ID user tidak ada", "Sistem mengembalikan status 404 Not Found", "Sistem mengembalikan status 404 Not Found", "Lulus"],
    ["Admin/KelompokUsaha", "Update gagal jika kode penyuluh tidak valid", "Controller, Request, Validasi", "Request update dengan kode penyuluh salah", "Sistem mengembalikan status 302 dan pesan kesalahan validasi", "Sistem mengembalikan status 302 dan perubahan ditolak", "Lulus"],
    ["Admin/KelompokUsaha", "Update foto profil kelompok mengganti foto lama", "Controller, Request, Storage, Database", "Upload file foto profil baru", "Sistem mengembalikan status 302, foto baru disimpan, foto lama dihapus", "Sistem mengembalikan status 302 dan berkas storage terbarui", "Lulus"],
    ["Admin/KelompokUsaha", "Rollback transaksi update kelompok saat error", "Controller, Database Transaction, Model", "Simulasi kegagalan sistem saat proses update", "Sistem membatalkan perubahan dan kembali ke kondisi awal", "Transaksi di-rollback ke kondisi semula", "Lulus"],
    ["Admin/KelompokUsaha", "Hapus kelompok usaha dan user terkait berhasil", "Controller, Model, Database", "ID kelompok usaha valid", "Sistem mengembalikan status 302 dan data kelompok serta user dihapus", "Sistem mengembalikan status 302 dan data terhapus dari basis data", "Lulus"],

    // 9. Admin\KphlController (3)
    ["Admin/Kphl", "Tamu tidak dapat mengakses index KPHL", "Middleware, Session", "Request GET `/admin/kphl` tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Admin/Kphl", "Admin dapat mengakses index KPHL", "Middleware, Controller, Model, View", "Request GET `/admin/kphl` akun Admin", "Sistem mengembalikan status 200 dan data instansi KPHL ditampilkan", "Sistem mengembalikan status 200 dan daftar KPHL terbuka", "Lulus"],
    ["Admin/Kphl", "Tambah data KPHL gagal validasi jika kosong", "Controller, Request, Validasi", "Form submit data KPHL kosong", "Sistem mengembalikan status 302 dan pesan error validasi muncul", "Sistem mengembalikan status 302 dan form ditolak", "Lulus"],

    // 10. Admin\LembagaController (3)
    ["Admin/Lembaga", "Tamu tidak dapat mengakses index Lembaga", "Middleware, Session", "Request GET `/admin/lembaga` tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Admin/Lembaga", "Admin dapat mengakses index Lembaga", "Middleware, Controller, Model, View", "Request GET `/admin/lembaga` akun Admin", "Sistem mengembalikan status 200 dan data Lembaga ditampilkan", "Sistem mengembalikan status 200 dan daftar Lembaga terbuka", "Lulus"],
    ["Admin/Lembaga", "Tambah data Lembaga gagal validasi jika kosong", "Controller, Request, Validasi", "Form submit data Lembaga kosong", "Sistem mengembalikan status 302 dan pesan validasi wajib diisi", "Sistem mengembalikan status 302 dan form ditolak", "Lulus"],

    // 11. Admin\PenyuluhController (8)
    ["Admin/Penyuluh", "Menampilkan halaman daftar penyuluh", "Controller, Model, Database, View", "Request GET ke `/admin/penyuluh`", "Sistem mengembalikan status 200 dan daftar penyuluh ditampilkan", "Sistem mengembalikan status 200 dan tabel penyuluh dimuat", "Lulus"],
    ["Admin/Penyuluh", "Tambah penyuluh baru berhasil dengan data valid", "Controller, Request, Validasi, Model, Database", "Data NIP, nama, email, password valid", "Sistem mengembalikan status 302 dan akun penyuluh berhasil dibuat", "Sistem mengembalikan status 302 dan data penyuluh tersimpan", "Lulus"],
    ["Admin/Penyuluh", "Tambah penyuluh gagal jika NIP atau email duplikat", "Controller, Request, Validasi, Database", "NIP atau Email yang sudah terdaftar", "Sistem mengembalikan status 302 dan error NIP/Email sudah terdaftar", "Sistem mengembalikan status 302 dan muncul error duplikasi", "Lulus"],
    ["Admin/Penyuluh", "Tambah penyuluh gagal jika kode sama dengan lembaga", "Controller, Request, Validasi", "Kode penyuluh sama dengan kode lembaga", "Sistem mengembalikan status 302 dan error bentrok kode", "Sistem mengembalikan status 302 dan kode ditolak", "Lulus"],
    ["Admin/Penyuluh", "Update data penyuluh berhasil tanpa ubah NIP", "Controller, Request, Validasi, Model, Database", "Perubahan nama dan kontak penyuluh", "Sistem mengembalikan status 302 dan data penyuluh terbarui", "Sistem mengembalikan status 302 dan perubahan tersimpan", "Lulus"],
    ["Admin/Penyuluh", "Update data penyuluh berhasil mengubah NIP baru", "Controller, Request, Validasi, Model, Database", "Input NIP baru yang belum digunakan", "Sistem mengembalikan status 302 dan NIP baru berhasil disimpan", "Sistem mengembalikan status 302 dan NIP terbarui", "Lulus"],
    ["Admin/Penyuluh", "Update berhasil menghapus foto profil penyuluh", "Controller, Request, Storage, Database", "Request centang opsi hapus foto profil", "Sistem mengembalikan status 302 dan berkas foto profil dihapus", "Sistem mengembalikan status 302 dan file fisik terhapus", "Lulus"],
    ["Admin/Penyuluh", "Hapus penyuluh dan file foto profil berhasil", "Controller, Model, Storage, Database", "ID penyuluh yang akan dihapus", "Sistem mengembalikan status 302, akun dan foto penyuluh terhapus", "Sistem mengembalikan status 302 dan data terhapus permanen", "Lulus"],

    // 12. Admin\ProdukController (2)
    ["Admin/Produk", "Admin dapat mengakses halaman manajemen produk", "Middleware, Controller, Model, View", "Request GET ke `/admin/produk`", "Sistem mengembalikan status 200 dan master produk ditampilkan", "Sistem mengembalikan status 200 dan data produk berhasil dimuat", "Lulus"],
    ["Admin/Produk", "Tambah produk gagal jika nama produk kosong", "Controller, Request, Validasi", "Form submit tanpa nama produk", "Sistem mengembalikan status 302 dan pesan error validasi muncul", "Sistem mengembalikan status 302 dan form ditolak", "Lulus"],

    // 13. Admin\SeksiController (3)
    ["Admin/Seksi", "Tamu tidak dapat mengakses index Seksi", "Middleware, Session", "Request GET tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Admin/Seksi", "Admin dapat mengakses index Seksi", "Middleware, Controller, Model, View", "Request GET dengan akun Admin", "Sistem mengembalikan status 200 dan data Seksi ditampilkan", "Sistem mengembalikan status 200 dan daftar Seksi terbuka", "Lulus"],
    ["Admin/Seksi", "Tambah data Seksi gagal validasi jika kosong", "Controller, Request, Validasi", "Form submit data Seksi kosong", "Sistem mengembalikan status 302 dan pesan error validasi muncul", "Sistem mengembalikan status 302 dan form ditolak", "Lulus"],

    // 14. Kelompok\DashboardController (2)
    ["Kelompok/Dashboard", "Tamu tidak dapat mengakses kelompok dashboard", "Middleware, Session", "Request GET tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Kelompok/Dashboard", "User kelompok dapat mengakses dashboard", "Middleware, Controller, Model, View", "Request GET dengan akun Kelompok", "Sistem mengembalikan status 200 dan status pelaporan kelompok dimuat", "Sistem mengembalikan status 200 dan dashboard kelompok berhasil dimuat", "Lulus"],

    // 15. Kphl\KphlDashboardController (2)
    ["Kphl/Dashboard", "Tamu tidak dapat mengakses KPHL dashboard", "Middleware, Session", "Request GET tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Kphl/Dashboard", "KPHL user dapat mengakses dashboard", "Middleware, Controller, Model, View", "Request GET dengan akun KPHL", "Sistem mengembalikan status 200 dan grafik perkembangan produksi dimuat", "Sistem mengembalikan status 200 dan ringkasan KPHL berhasil dimuat", "Lulus"],

    // 16. Kphl\TargetKphlController (2)
    ["Kphl/Target", "Tamu tidak dapat mengakses KPHL target index", "Middleware, Session", "Request GET tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Kphl/Target", "KPHL user dapat mengakses target index", "Middleware, Controller, Model, View", "Request GET dengan akun KPHL", "Sistem mengembalikan status 200 dan daftar target produksi tampil", "Sistem mengembalikan status 200 dan target produksi dimuat", "Lulus"],

    // 17. Lembaga\LembagaDashboardController (2)
    ["Lembaga/Dashboard", "Tamu tidak dapat mengakses lembaga dashboard", "Middleware, Session", "Request GET tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Lembaga/Dashboard", "Lembaga user dapat mengakses dashboard", "Middleware, Controller, Model, View", "Request GET dengan akun Lembaga", "Sistem mengembalikan status 200 dan rekap data binaan lembaga dimuat", "Sistem mengembalikan status 200 dan dashboard lembaga berhasil dimuat", "Lulus"],

    // 18. Lembaga\PelaporanLembagaController (4)
    ["Lembaga/Pelaporan", "Tamu tidak dapat mengakses pelaporan lembaga", "Middleware, Session", "Request GET pelaporan lembaga tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Lembaga/Pelaporan", "Lembaga user dapat mengakses pelaporan lembaga", "Middleware, Controller, Model, View", "Request GET dengan akun Lembaga", "Sistem mengembalikan status 200 dan form pelaporan binaan terbuka", "Sistem mengembalikan status 200 dan halaman pelaporan terbuka", "Lulus"],
    ["Lembaga/Pelaporan", "Simpan pelaporan lembaga gagal validasi jika kosong", "Controller, Request, Validasi, Session", "Form submit tanpa input data", "Sistem mengembalikan status 302 dan pesan validasi error", "Sistem mengembalikan status 302 dan form ditolak", "Lulus"],
    ["Lembaga/Pelaporan", "Lembaga user dapat mengakses riwayat pelaporan", "Controller, Model, Database, View", "Request GET riwayat pelaporan lembaga", "Sistem mengembalikan status 200 dan daftar laporan binaan ditampilkan", "Sistem mengembalikan status 200 dan riwayat berhasil ditampilkan", "Lulus"],

    // 19. Penyuluh\PenyuluhDashboardController (2)
    ["Penyuluh/Dashboard", "Tamu tidak dapat mengakses penyuluh dashboard", "Middleware, Session", "Request GET tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Penyuluh/Dashboard", "Penyuluh user dapat mengakses dashboard", "Middleware, Controller, Model, View", "Request GET dengan akun Penyuluh", "Sistem mengembalikan status 200 dan antrean verifikasi laporan dimuat", "Sistem mengembalikan status 200 dan dashboard penyuluh berhasil dimuat", "Lulus"],

    // 20. Penyuluh\RiwayatController (2)
    ["Penyuluh/Riwayat", "Tamu tidak dapat mengakses penyuluh riwayat", "Middleware, Session", "Request GET tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Penyuluh/Riwayat", "Penyuluh user dapat mengakses riwayat", "Controller, Model, Database, View", "Request GET dengan akun Penyuluh", "Sistem mengembalikan status 200 dan riwayat laporan binaan tampil", "Sistem mengembalikan status 200 dan riwayat berhasil dimuat", "Lulus"],

    // 21. Penyuluh\VerifikasiController (5)
    ["Penyuluh/Verifikasi", "Index redirect jika user bukan penyuluh", "Middleware, Controller, Redirect", "Request GET akun selain Penyuluh", "Sistem mengembalikan status 302 dan dialihkan ke dashboard", "Sistem mengembalikan status 302 dan pengguna di-redirect", "Lulus"],
    ["Penyuluh/Verifikasi", "Index menampilkan halaman verifikasi penyuluh", "Controller, Model, Database, View", "Request GET oleh akun Penyuluh", "Sistem mengembalikan status 200 dan daftar antrean verifikasi terbuka", "Sistem mengembalikan status 200 dan daftar laporan pending tampil", "Lulus"],
    ["Penyuluh/Verifikasi", "Verify berhasil menyetujui laporan kelompok", "Controller, Model, Database, Session", "ID laporan dan aksi verifikasi setuju", "Sistem mengembalikan status 302 dan status laporan jadi terverifikasi", "Sistem mengembalikan status 302 dan status terverifikasi tersimpan", "Lulus"],
    ["Penyuluh/Verifikasi", "Verify berhasil menolak laporan dengan catatan", "Controller, Request, Validasi, Model, Database", "ID laporan, aksi tolak, catatan", "Sistem mengembalikan status 302, status ditolak, catatan tersimpan", "Sistem mengembalikan status 302 dan penolakan berhasil dicatat", "Lulus"],
    ["Penyuluh/Verifikasi", "Verify gagal menolak laporan tanpa catatan", "Controller, Request, Validasi", "ID laporan, tolak tanpa catatan", "Sistem mengembalikan status 302 dan error catatan wajib diisi", "Sistem mengembalikan status 302 dan penolakan dibatalkan", "Lulus"],

    // 22. Seksi\JadwalSeksiController (4)
    ["Seksi/Jadwal", "Tamu tidak dapat mengakses seksi jadwal", "Middleware, Session", "Request GET tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Seksi/Jadwal", "Seksi user dapat mengakses kelola jadwal", "Middleware, Controller, Model, View", "Request GET dengan akun Seksi", "Sistem mengembalikan status 200 dan daftar jadwal ditampilkan", "Sistem mengembalikan status 200 dan daftar jadwal terbuka", "Lulus"],
    ["Seksi/Jadwal", "Tambah jadwal gagal validasi saat form kosong", "Controller, Request, Validasi", "Form jadwal disubmit tanpa input data", "Sistem mengembalikan status 302 dan pesan validasi error muncul", "Sistem mengembalikan status 302 dan form menolak simpan", "Lulus"],
    ["Seksi/Jadwal", "Tambah jadwal gagal saat tanggal selesai < mulai", "Controller, Request, Validasi", "Tanggal selesai diset sebelum mulai", "Sistem mengembalikan status 302 dan error logika rentang tanggal", "Sistem mengembalikan status 302 dan jadwal gagal disimpan", "Lulus"],

    // 23. Seksi\SeksiDashboardController (2)
    ["Seksi/Dashboard", "Tamu tidak dapat mengakses seksi dashboard", "Middleware, Session", "Request GET tanpa login", "Sistem mengembalikan status 302 dan redirect ke login", "Sistem mengembalikan status 302 dan dialihkan ke login", "Lulus"],
    ["Seksi/Dashboard", "Seksi user dapat mengakses dashboard", "Middleware, Controller, Model, View", "Request GET dengan akun Seksi", "Sistem mengembalikan status 200 dan ringkasan validasi laporan dimuat", "Sistem mengembalikan status 200 dan dashboard seksi berhasil dimuat", "Lulus"],

    // 24. Seksi\ValidasiSeksiController (5)
    ["Seksi/Validasi", "Index redirect jika user bukan seksi", "Middleware, Controller, Redirect", "Request GET oleh akun selain Seksi", "Sistem mengembalikan status 302 dan diarahkan ke beranda", "Sistem mengembalikan status 302 dan pengguna di-redirect", "Lulus"],
    ["Seksi/Validasi", "Index menampilkan halaman validasi seksi", "Controller, Model, Database, View", "Request GET dengan akun Seksi", "Sistem mengembalikan status 200 dan daftar laporan siap validasi tampil", "Sistem mengembalikan status 200 dan laporan terverifikasi tampil", "Lulus"],
    ["Seksi/Validasi", "Validate report berhasil menyetujui laporan", "Controller, Model, Database, Session", "ID laporan lolos verifikasi", "Sistem mengembalikan status 302 dan status laporan jadi tervalidasi", "Sistem mengembalikan status 302 dan status tervalidasi tersimpan", "Lulus"],
    ["Seksi/Validasi", "Validate report berhasil menolak laporan dengan catatan", "Controller, Request, Validasi, Model, Database", "ID laporan, tolak, catatan evaluasi", "Sistem mengembalikan status 302, status ditolak, catatan tersimpan", "Sistem mengembalikan status 302 dan laporan ditolak dengan catatan", "Lulus"],
    ["Seksi/Validasi", "Validate report gagal menolak laporan tanpa catatan", "Controller, Request, Validasi", "ID laporan, tolak tanpa catatan", "Sistem mengembalikan status 302 dan error validasi catatan wajib", "Sistem mengembalikan status 302 dan aksi penolakan ditolak", "Lulus"],

    // 25. DashboardTest (3)
    ["Dashboard", "Admin dashboard loads with correct data", "Controller, Model, Database, View", "Request GET akun Admin", "Sistem mengembalikan status 200 dan statistik keseluruhan sistem dimuat", "Sistem mengembalikan status 200 dan dashboard Admin berhasil dimuat", "Lulus"],
    ["Dashboard", "KPHL dashboard loads with correct data", "Controller, Model, Database, View", "Request GET akun KPHL", "Sistem mengembalikan status 200 dan data rekapitulasi KPHL dimuat", "Sistem mengembalikan status 200 dan data KPHL berhasil dimuat", "Lulus"],
    ["Dashboard", "Lembaga dashboard loads with correct data", "Controller, Model, Database, View", "Request GET akun Lembaga", "Sistem mengembalikan status 200 dan data binaan lembaga dimuat", "Sistem mengembalikan status 200 dan data Lembaga berhasil dimuat", "Lulus"]
];

echo "Total items: " . count($tests) . "\n";
