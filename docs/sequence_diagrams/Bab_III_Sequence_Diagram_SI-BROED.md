# BAB III METODOLOGI PENELITIAN — Bagian Sequence Diagram (SI-BROED)

Susunan **Sequence Diagram** berikut diurutkan mulai dari **Login/Logout Pengguna**, **Role Siswa**, **Role Guru**, hingga **Role Admin**, lengkap dengan penjelasan alur per gambar untuk dimasukkan ke **Bab III (Subbab 3.2.3 Proses — Perancangan Sistem — Sequence Diagram)**.

## Daftar Gambar Sequence Diagram

- **Gambar 3.5 Sequence Diagram Login User (Siswa, Guru, Admin)** — 3.2.3.1 Sequence Diagram Login dan Logout Pengguna (Siswa, Guru, Admin)
- **Gambar 3.6 Sequence Diagram Dashboard, Jadwal Pelajaran, dan Mata Pelajaran (Siswa)** — 3.2.3.2 Sequence Diagram Role Siswa — Dashboard, Jadwal Pelajaran, dan Mata Pelajaran
- **Gambar 3.7 Sequence Diagram Lihat Nilai Akademik (Siswa)** — 3.2.3.3 Sequence Diagram Role Siswa — Nilai Akademik
- **Gambar 3.8 Sequence Diagram Lihat Kehadiran (Siswa)** — 3.2.3.4 Sequence Diagram Role Siswa — Kehadiran
- **Gambar 3.9 Sequence Diagram Informasi Sekolah (Pengumuman, Kalender Akademik, Agenda) (Siswa)** — 3.2.3.5 Sequence Diagram Role Siswa — Informasi Sekolah (Pengumuman, Kalender Akademik, Agenda)
- **Gambar 3.10 Sequence Diagram Kelola Profil Saya (Siswa)** — 3.2.3.6 Sequence Diagram Role Siswa — Profil Saya
- **Gambar 3.11 Sequence Diagram Dashboard Guru dan Daftar Siswa (Guru)** — 3.2.3.7 Sequence Diagram Role Guru — Dashboard dan Daftar Siswa
- **Gambar 3.12 Sequence Diagram Kelola Absensi Siswa (Guru)** — 3.2.3.8 Sequence Diagram Role Guru — Pengelolaan Absensi Siswa (Input, Riwayat, dan Rekapitulasi)
- **Gambar 3.13 Sequence Diagram Kelola Nilai Siswa (Guru)** — 3.2.3.9 Sequence Diagram Role Guru — Pengelolaan Nilai Siswa
- **Gambar 3.14 Sequence Diagram Pengelolaan Jadwal dan Profil Guru** — 3.2.3.10 Sequence Diagram Role Guru — Pengelolaan Jadwal dan Profil Guru
- **Gambar 3.15 Sequence Diagram Kelola Data Siswa (Admin)** — 3.2.3.11 Sequence Diagram Role Admin — Pengelolaan Data Siswa
- **Gambar 3.16 Sequence Diagram Kelola Data Guru (Admin)** — 3.2.3.12 Sequence Diagram Role Admin — Pengelolaan Data Guru
- **Gambar 3.17 Sequence Diagram Kelola Data Kelas (Admin)** — 3.2.3.13 Sequence Diagram Role Admin — Pengelolaan Data Kelas
- **Gambar 3.18 Sequence Diagram Kelola Mata Pelajaran (Admin)** — 3.2.3.14 Sequence Diagram Role Admin — Pengelolaan Mata Pelajaran
- **Gambar 3.19 Sequence Diagram Kelola Tahun Akademik (Admin)** — 3.2.3.15 Sequence Diagram Role Admin — Pengelolaan Tahun Akademik
- **Gambar 3.20 Sequence Diagram Kelola Pengumuman dan Penampilan ke Siswa** — 3.2.3.16 Sequence Diagram Role Admin — Pengelolaan Pengumuman dan Penampilan ke Siswa

---

### Sequence Diagram

Sequence Diagram menggambarkan interaksi antarobjek dan alur pesan secara berurutan berdasarkan waktu pada Sistem Informasi Akademik (SI-BROED) SMA Bruderan Purwokerto. Penyusunan sequence diagram dikelompokkan dan diurutkan berdasarkan alur masuk pengguna serta hak akses masing-masing aktor sesuai menu dropdown dan fitur pada sistem, yaitu Autentikasi Pengguna, Role Siswa, Role Guru, dan Role Admin.


#### 3.2.3.1 Sequence Diagram Login dan Logout Pengguna (Siswa, Guru, Admin)

![Gambar 3.5 Sequence Diagram Login User (Siswa, Guru, Admin)](images/fig_3_5_login_user.png)

**Gambar 3.5 Sequence Diagram Login User (Siswa, Guru, Admin)**

Sequence Diagram Login dan Logout User (Gambar 3.5) menggambarkan proses autentikasi yang digunakan oleh ketiga aktor utama dalam sistem SI-BROED, yaitu Siswa, Guru, dan Admin. Proses diawali ketika pengguna membuka halaman login dan sistem menampilkan formulir masuk berupa input username serta password. Setelah pengguna mengisi kredensial dan menekan tombol Masuk, halaman login mengirimkan data tersebut kepada sistem untuk diperiksa kesesuaiannya dengan data akun dan status keaktifan pengguna pada database. Apabila akun ditemukan dalam kondisi aktif serta kredensial sesuai, sistem memperbarui waktu login terakhir pengguna, membentuk sesi terautentikasi, dan mengarahkan pengguna ke halaman dashboard sesuai peran masing-masing (Portal Siswa, Portal Guru, atau Portal Admin). Sebaliknya, apabila username atau password tidak sesuai, akun berstatus nonaktif, atau melebihi batas percobaan masuk, sistem menolak akses dan menampilkan pesan kesalahan pada halaman login. Selain itu, ketika pengguna memilih menu Logout, sistem menghapus sesi aktif pengguna dan mengembalikan tampilan ke halaman login.


#### 3.2.3.2 Sequence Diagram Role Siswa — Dashboard, Jadwal Pelajaran, dan Mata Pelajaran

![Gambar 3.6 Sequence Diagram Dashboard, Jadwal Pelajaran, dan Mata Pelajaran (Siswa)](images/fig_3_6_siswa_dashboard_jadwal_mapel.png)

**Gambar 3.6 Sequence Diagram Dashboard, Jadwal Pelajaran, dan Mata Pelajaran (Siswa)**

Sequence Diagram pada Gambar 3.6 menggambarkan alur interaksi Siswa pada halaman Beranda serta dua submenu awal di dropdown Akademik, yaitu Jadwal Pelajaran dan Mata Pelajaran. Ketika Siswa membuka Beranda, sistem mengambil data ringkasan akademik dari database meliputi identitas kelas, jadwal hari ini, persentase kehadiran, nilai terbaru, dan pengumuman terkini untuk ditampilkan pada dashboard. Selanjutnya, saat Siswa memilih submenu Jadwal Pelajaran pada dropdown Akademik, sistem terlebih dahulu memverifikasi penempatan kelas siswa dan tahun akademik aktif. Jika kelas siswa telah ditentukan, sistem mengambil jadwal pelajaran yang berstatus aktif beserta nama mata pelajaran, guru pengampu, jam belajar, dan ruangan kelas, lalu menampilkannya secara terstruktur per hari. Apabila kelas belum ditentukan oleh admin, sistem mengarahkan kembali ke beranda dengan pesan pemberitahuan. Pada alur berikutnya, ketika Siswa memilih submenu Mata Pelajaran, sistem mengambil seluruh mata pelajaran aktif yang diajarkan pada kelas siswa tersebut beserta kode dan deskripsinya untuk ditampilkan kepada siswa.


#### 3.2.3.3 Sequence Diagram Role Siswa — Nilai Akademik

![Gambar 3.7 Sequence Diagram Lihat Nilai Akademik (Siswa)](images/fig_3_7_siswa_nilai.png)

**Gambar 3.7 Sequence Diagram Lihat Nilai Akademik (Siswa)**

Sequence Diagram Nilai Akademik (Gambar 3.7) menjelaskan alur Siswa dalam memantau hasil penilaian belajar melalui dropdown Akademik pada menu Nilai Akademik. Saat halaman dibuka, sistem mengambil seluruh data nilai milik siswa dari database yang terhubung dengan informasi mata pelajaran serta guru pengampu, kemudian menghitung ringkasan statistik berupa jumlah penilaian tercatat, nilai rata-rata, nilai tertinggi, dan nilai terendah. Siswa juga dapat melakukan pencarian berdasarkan nama mata pelajaran, judul penilaian, atau nama guru, serta menyaring data berdasarkan jenis penilaian (Tugas, Ulangan, UTS, UAS, atau Praktik). Apabila Siswa memilih tautan Lihat Detail pada salah satu item nilai, sistem memverifikasi kepemilikan data nilai tersebut dan menampilkan rincian lengkap penilaian beserta catatan dari guru.


#### 3.2.3.4 Sequence Diagram Role Siswa — Kehadiran

![Gambar 3.8 Sequence Diagram Lihat Kehadiran (Siswa)](images/fig_3_8_siswa_kehadiran.png)

**Gambar 3.8 Sequence Diagram Lihat Kehadiran (Siswa)**

Sequence Diagram Kehadiran Siswa (Gambar 3.8) menggambarkan proses Siswa dalam melihat rekap dan riwayat presensi melalui submenu Kehadiran pada dropdown Akademik. Ketika Siswa mengakses menu ini, sistem memeriksa profil siswa yang sedang login dan mengambil seluruh catatan kehadiran milik siswa dari tabel kehadiran pada database, diurutkan dari tanggal pertemuan terbaru. Sistem kemudian mengelompokkan dan menghitung total status kehadiran ke dalam kategori Hadir, Izin, Sakit, dan Alpa, lalu menampilkannya bersama daftar riwayat presensi pada antarmuka halaman Kehadiran.


#### 3.2.3.5 Sequence Diagram Role Siswa — Informasi Sekolah (Pengumuman, Kalender Akademik, Agenda)

![Gambar 3.9 Sequence Diagram Informasi Sekolah (Pengumuman, Kalender Akademik, Agenda) (Siswa)](images/fig_3_9_siswa_informasi_sekolah.png)

**Gambar 3.9 Sequence Diagram Informasi Sekolah (Pengumuman, Kalender Akademik, Agenda) (Siswa)**

Sequence Diagram Informasi Sekolah (Gambar 3.9) menggambarkan interaksi Siswa pada tiga fitur di bawah dropdown Informasi Sekolah, yaitu Pengumuman, Kalender Akademik, dan Agenda Sekolah. Pada submenu Pengumuman, sistem hanya menampilkan pengumuman yang telah berstatus terbit, sudah memasuki tanggal publikasi, serta ditujukan untuk seluruh pengguna atau khusus siswa. Siswa dapat mencari pengumuman berdasarkan judul atau isi serta membuka detail isi pengumuman. Pada submenu Kalender Akademik, sistem menampilkan tahun ajaran dan semester aktif beserta kalender bulanan yang memuat jadwal kegiatan sekolah sesuai bulan dan tahun yang dipilih siswa. Sementara itu, pada submenu Agenda Sekolah, siswa dapat melihat daftar kegiatan sekolah dan menyaringnya berdasarkan status waktu pelaksanaan, yaitu semua agenda, agenda yang akan datang, sedang berlangsung, maupun yang telah selesai.


#### 3.2.3.6 Sequence Diagram Role Siswa — Profil Saya

![Gambar 3.10 Sequence Diagram Kelola Profil Saya (Siswa)](images/fig_3_10_siswa_profil.png)

**Gambar 3.10 Sequence Diagram Kelola Profil Saya (Siswa)**

Sequence Diagram Profil Saya (Gambar 3.10) menjelaskan alur Siswa dalam melihat dan memperbarui data pribadinya melalui dropdown Data Siswa pada menu Profil Saya. Saat menu dibuka, sistem mengambil informasi akun, kelas, biodata siswa, dan kontak orang tua/wali dari database, dengan kolom NIPD dan Kelas ditetapkan hanya-baca agar tidak dapat diubah secara mandiri oleh siswa. Ketika Siswa memperbarui data diri (seperti nama, email, tempat/tanggal lahir, jenis kelamin, nomor HP, alamat, nama dan nomor HP orang tua) atau mengunggah foto profil baru, sistem memvalidasi seluruh masukan termasuk keunikan alamat email serta format dan ukuran berkas gambar maksimal 2 MB. Jika valid, sistem menyimpan foto baru, memperbarui data pengguna dan data siswa pada database, menghapus foto lama agar penyimpanan tetap rapi, lalu menampilkan notifikasi keberhasilan.


#### 3.2.3.7 Sequence Diagram Role Guru — Dashboard dan Daftar Siswa

![Gambar 3.11 Sequence Diagram Dashboard Guru dan Daftar Siswa (Guru)](images/fig_3_11_guru_dashboard_daftar_siswa.png)

**Gambar 3.11 Sequence Diagram Dashboard Guru dan Daftar Siswa (Guru)**

Sequence Diagram pada Gambar 3.11 menggambarkan alur aktivitas Guru saat mengakses menu Dashboard serta submenu Daftar Siswa pada dropdown Pengelolaan Absensi. Pada Dashboard Guru, sistem mengambil identitas guru, tahun ajaran dan semester aktif, serta daftar penugasan mengajar untuk menghitung jumlah jadwal, jumlah siswa yang diajar, jumlah mata pelajaran, dan jumlah kelas, kemudian menampilkan jadwal mengajar hari ini maupun jadwal pertemuan berikutnya. Selanjutnya, ketika Guru membuka submenu Daftar Siswa, sistem membatasi data siswa yang ditampilkan hanya pada kelas dan tahun ajaran yang memang ditugaskan kepada guru tersebut. Guru dapat melakukan pencarian berdasarkan NIPD, NIS, NISN, atau nama siswa, menyaring berdasarkan kelas, serta membuka halaman detail untuk melihat biodata dan riwayat kelas siswa.


#### 3.2.3.8 Sequence Diagram Role Guru — Pengelolaan Absensi Siswa (Input, Riwayat, dan Rekapitulasi)

![Gambar 3.12 Sequence Diagram Kelola Absensi Siswa (Guru)](images/fig_3_12_guru_kelola_absensi.png)

**Gambar 3.12 Sequence Diagram Kelola Absensi Siswa (Guru)**

Sequence Diagram Pengelolaan Absensi Siswa (Gambar 3.12) menggambarkan alur lengkap fitur pada dropdown Pengelolaan Absensi milik Guru, mulai dari Input Absensi, Riwayat Absensi, hingga Rekapitulasi Absensi. Pada tahap Input Absensi, Guru memilih tanggal absensi serta kelas/jadwal mengajar yang diampu, lalu sistem menampilkan daftar siswa pada kelas tersebut beserta status kehadiran yang telah tercatat sebelumnya (atau bawaan Hadir). Guru kemudian menetapkan status kehadiran tiap siswa (Hadir, Izin, Sakit, Alpa, atau Terlambat) beserta keterangan opsional dan menyimpannya. Sistem memvalidasi kesesuaian jadwal guru dan daftar siswa sebelum menyimpan data ke database. Selanjutnya, melalui submenu Riwayat Absensi, Guru dapat melihat rekap jumlah kehadiran per tanggal dan sesi pertemuan dengan filter tanggal maupun kelas; sedangkan melalui submenu Rekapitulasi Absensi, Guru dapat melihat total pertemuan dan akumulasi status kehadiran setiap siswa per mata pelajaran.


#### 3.2.3.9 Sequence Diagram Role Guru — Pengelolaan Nilai Siswa

![Gambar 3.13 Sequence Diagram Kelola Nilai Siswa (Guru)](images/fig_3_13_guru_kelola_nilai.png)

**Gambar 3.13 Sequence Diagram Kelola Nilai Siswa (Guru)**

Sequence Diagram Pengelolaan Nilai Siswa (Gambar 3.13) menjelaskan alur fitur pada dropdown Pengelolaan Nilai yang tersedia di Portal Guru, meliputi submenu Pilih Kelas dan Mapel, Input Nilai, Daftar Nilai, Analisis Butir Soal, dan Rekap Nilai Siswa. Proses dimulai saat Guru memilih kelas dan mata pelajaran yang diampu sesuai penugasan pada semester aktif. Setelah daftar siswa ditampilkan, Guru memilih menu Input Nilai, menentukan jenis penilaian (Tugas, Ulangan, UTS, UAS, atau Praktik) beserta nama penilaian, lalu memasukkan skor setiap siswa. Sistem memvalidasi rentang nilai sebelum menyimpannya ke database. Setelah tersimpan, Guru dapat memantau kembali hasil penilaian melalui submenu Daftar Nilai, mengevaluasi butir soal, serta melihat akumulasi capaian siswa pada menu Rekap Nilai Siswa.


#### 3.2.3.10 Sequence Diagram Role Guru — Pengelolaan Jadwal dan Profil Guru

![Gambar 3.14 Sequence Diagram Pengelolaan Jadwal dan Profil Guru](images/fig_3_14_guru_jadwal_profil.png)

**Gambar 3.14 Sequence Diagram Pengelolaan Jadwal dan Profil Guru**

Sequence Diagram Pengelolaan Jadwal dan Profil Guru (Gambar 3.14) menggambarkan alur akses informasi jadwal serta pengelolaan profil pada Portal Guru. Melalui dropdown Pengelolaan Jadwal yang terdiri atas submenu Jadwal Mengajar, Informasi Mata Pelajaran, serta Informasi Kelas dan Ruang, sistem menampilkan seluruh jadwal aktif milik guru beserta informasi mata pelajaran yang diampu, kelas, jam pelajaran, dan ruang mengajar. Sementara itu, melalui dropdown Profil Guru pada submenu Profil Saya, Guru dapat melihat data akun dan identitas kepegawaiannya (seperti NUPTK, NIP, status kepegawaian, kontak, dan alamat) serta melakukan pembaruan informasi pribadi yang selanjutnya divalidasi dan disimpan oleh sistem ke dalam database.


#### 3.2.3.11 Sequence Diagram Role Admin — Pengelolaan Data Siswa

![Gambar 3.15 Sequence Diagram Kelola Data Siswa (Admin)](images/fig_3_15_admin_data_siswa.png)

**Gambar 3.15 Sequence Diagram Kelola Data Siswa (Admin)**

Sequence Diagram Pengelolaan Data Siswa oleh Admin (Gambar 3.15) menggambarkan fungsi bagian administrasi atau kesiswaan dalam mengelola seluruh data peserta didik. Alur dimulai saat Admin melihat daftar maupun detail data siswa yang sudah tersimpan di sistem. Untuk menambahkan siswa baru, Admin mengisi formulir data akun dan biodata siswa beserta penempatan kelas awal; sistem memvalidasi keunikan identitas (seperti NIPD, NIS, NISN, dan username) sebelum menyimpannya bersama riwayat kelas awal ke database. Admin juga dapat mengubah data siswa sekaligus mengelola data kelas siswa apabila terjadi penempatan atau perpindahan kelas, di mana sistem memperbarui kelas aktif dan mencatat riwayat perubahan kelas. Selain itu, Admin memiliki wewenang untuk menonaktifkan akun siswa agar tidak dapat mengakses sistem lagi atau menghapus data siswa secara permanen.


#### 3.2.3.12 Sequence Diagram Role Admin — Pengelolaan Data Guru

![Gambar 3.16 Sequence Diagram Kelola Data Guru (Admin)](images/fig_3_16_admin_data_guru.png)

**Gambar 3.16 Sequence Diagram Kelola Data Guru (Admin)**

Sequence Diagram Pengelolaan Data Guru oleh Admin (Gambar 3.16) memodelkan proses administrasi dalam mengelola data tenaga pendidik di sekolah. Admin terlebih dahulu dapat melihat seluruh daftar maupun detail profil guru yang terdaftar. Ketika menambah data guru baru, Admin mengisi informasi akun login, NUPTK, NIP, biodata pribadi, serta status kepegawaian; sistem memeriksa validitas dan keunikan NUPTK/NIP sebelum menyimpan data ke database. Selanjutnya, Admin dapat mengubah data guru apabila terdapat pembaruan informasi maupun mengelola status guru, baik berupa pengaturan status aktif/nonaktif akun maupun pembaruan status kepegawaian guru, yang langsung diperbarui pada basis data.


#### 3.2.3.13 Sequence Diagram Role Admin — Pengelolaan Data Kelas

![Gambar 3.17 Sequence Diagram Kelola Data Kelas (Admin)](images/fig_3_17_admin_data_kelas.png)

**Gambar 3.17 Sequence Diagram Kelola Data Kelas (Admin)**

Sequence Diagram Pengelolaan Data Kelas (Gambar 3.17) menggambarkan proses Admin dalam mengatur struktur kelas di SMA Bruderan Purwokerto. Admin dapat melihat daftar kelas yang tersedia, menambahkan kelas baru dengan menentukan nama kelas, tingkat kelas (seperti kelas X, XI, atau XII), kapasitas maksimal, serta wali kelasnya, maupun mengubah informasi serta tingkat kelas yang sudah ada. Selain itu, melalui fitur pengelolaan anggota kelas, Admin dapat memasukkan siswa ke dalam kelas, memindahkan siswa antar kelas, atau mengeluarkan siswa dari kelas tertentu; sistem memeriksa kapasitas kelas dan memperbarui status kelas siswa beserta riwayat keanggotaannya di dalam database.


#### 3.2.3.14 Sequence Diagram Role Admin — Pengelolaan Mata Pelajaran

![Gambar 3.18 Sequence Diagram Kelola Mata Pelajaran (Admin)](images/fig_3_18_admin_mata_pelajaran.png)

**Gambar 3.18 Sequence Diagram Kelola Mata Pelajaran (Admin)**

Sequence Diagram Pengelolaan Mata Pelajaran (Gambar 3.18) menggambarkan tahapan yang dilakukan Admin untuk mengelola daftar mata pelajaran dan penugasan pengajarnya. Admin dapat menambah mata pelajaran baru dengan memasukkan kode, nama, dan deskripsi mata pelajaran, serta mengubah informasi mata pelajaran yang telah ada setelah sistem memvalidasi keunikan kode dan nama. Untuk menentukan guru pengampu, Admin memilih guru, kelas, tahun akademik, dan semester pengajaran; sistem memverifikasi agar tidak terjadi duplikasi penugasan yang identik sebelum menyimpannya ke database. Selain itu, Admin dapat mengatur status keaktifan mata pelajaran (Aktif atau Nonaktif), yang secara langsung memengaruhi penampilannya pada jadwal dan portal siswa.


#### 3.2.3.15 Sequence Diagram Role Admin — Pengelolaan Tahun Akademik

![Gambar 3.19 Sequence Diagram Kelola Tahun Akademik (Admin)](images/fig_3_19_admin_tahun_akademik.png)

**Gambar 3.19 Sequence Diagram Kelola Tahun Akademik (Admin)**

Sequence Diagram Pengelolaan Tahun Akademik (Gambar 3.19) menggambarkan pengelolaan periode akademik oleh Admin yang mencakup penambahan tahun akademik, penentuan semester, penetapan tahun akademik aktif, serta pengelolaan histori tahun akademik. Saat membuka halaman Tahun Akademik, Admin dapat melihat seluruh histori tahun akademik sebelumnya beserta semester yang terkait. Admin dapat menambahkan tahun akademik baru dengan nama dan rentang tanggal mulai hingga selesai, mengatur semester ganjil maupun genap beserta status aktifnya, serta mengaktifkan tahun akademik tertentu. Ketika tahun akademik baru diaktifkan, sistem secara otomatis menonaktifkan tahun akademik sebelumnya dan menyimpannya ke dalam daftar histori.


#### 3.2.3.16 Sequence Diagram Role Admin — Pengelolaan Pengumuman dan Penampilan ke Siswa

![Gambar 3.20 Sequence Diagram Kelola Pengumuman dan Penampilan ke Siswa](images/fig_3_20_admin_pengumuman.png)

**Gambar 3.20 Sequence Diagram Kelola Pengumuman dan Penampilan ke Siswa**

Sequence Diagram Pengelolaan Pengumuman (Gambar 3.20) menggambarkan proses Admin dalam membuat, mengubah, menghapus, menjadwalkan tanggal publikasi, serta menampilkan pengumuman kepada Siswa. Admin dapat membuat pengumuman baru dengan mengisi judul, konten pengumuman, target audiens (seluruh warga sekolah atau khusus siswa), status publikasi, dan tanggal publikasi. Pengumuman yang telah dibuat dapat diubah sewaktu-waktu baik isi maupun tanggal publikasinya, atau dihapus apabila sudah tidak diperlukan. Selanjutnya, ketika Siswa membuka menu Pengumuman pada Portal Siswa, sistem menyaring dan hanya menampilkan pengumuman yang berstatus terbit, telah memasuki atau melewati tanggal publikasi yang ditetapkan Admin, serta sesuai dengan target audiens siswa.
