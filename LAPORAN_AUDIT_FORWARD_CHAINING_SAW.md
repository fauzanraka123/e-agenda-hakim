# LAPORAN IMPLEMENTASI FORWARD CHAINING DAN SAW

## 1. Ringkasan

Implementasi Forward Chaining dan SAW pada sistem E-Agenda Hakim telah disesuaikan dengan rancangan skripsi:

```text
Data Perkara
-> Forward Chaining
-> Tingkat Urgensi
-> SAW
-> Normalisasi
-> Pembobotan
-> Nilai Preferensi
-> Ranking Prioritas
-> Prioritas Antrean
-> Konfirmasi Admin
-> Validasi Jadwal
```

Forward Chaining menentukan tingkat urgensi perkara. Hasil urgensi disimpan pada `perkara.tingkat_urgensi`, kemudian digunakan sebagai kriteria C3 dalam perhitungan SAW.

SAW menghasilkan nilai preferensi dan ranking. Ranking digunakan untuk mengurutkan perkara pada proses pemilihan jadwal. Admin/Panitera tetap melakukan konfirmasi akhir jadwal.

Authentication dan login tidak diubah.

## 2. File yang Diubah

1. `database/seeders/KriteriaSeeder.php`
   - Menambahkan master lima kriteria SAW.
   - Menggunakan `updateOrCreate` agar aman dijalankan berulang.

2. `database/seeders/DatabaseSeeder.php`
   - Mendaftarkan `KriteriaSeeder`.

3. `app/Services/ForwardChainingService.php`
   - Menambahkan normalisasi klasifikasi jenis perkara.
   - Menyamakan klasifikasi FC dan SAW untuk `perceraian`, `cerai talak`, dan `cerai gugat`.

4. `app/Services/SAWService.php`
   - Membaca bobot dan jenis kriteria dari tabel `kriteria`.
   - Menolak konfigurasi kriteria kosong atau tidak valid.
   - Memastikan Forward Chaining selesai sebelum SAW.
   - Menghapus fallback urgensi kosong menjadi `rendah`.
   - Menggunakan satu pipeline matriks sampai penyimpanan hasil.
   - Menambahkan penyedia detail raw, normalisasi, bobot, kontribusi, preferensi, dan ranking.
   - Memperbaiki `calculateForPerkara()` agar membutuhkan koleksi alternatif yang sama.
   - Mempertahankan nilai C5 aktual `0` jika tidak ada hakim tersedia, tanpa fallback palsu ke `1`.

5. `app/Services/PerkaraService.php`
   - Mempertahankan FC sebelum INSERT saat create.
   - Menghapus hasil SAW lama saat data Perkara berubah.

6. `app/Http/Controllers/Admin/PerkaraController.php`
   - Menampilkan peringatan agar admin menjalankan ulang SAW setelah Perkara diubah.

7. `app/Services/JadwalService.php`
   - Hanya menawarkan Perkara yang sudah memiliki hasil SAW.
   - Menolak penyimpanan jadwal untuk Perkara tanpa ranking.
   - Menyimpan relasi `id_hasil` dari hasil SAW.
   - Menambahkan validasi bentrok ruang pada tanggal dan jam yang sama.
   - Mengurutkan prioritas berdasarkan ranking, nilai preferensi, lalu ID Perkara.

8. `database/migrations/2026_08_20_000001_add_jam_selesai_to_jadwal_sidang_table.php`
   - Menambahkan field `jam_selesai` tanpa menghapus migration lama.
   - Mengisi data jadwal lama dengan interval kompatibilitas satu jam.

9. `app/Http/Controllers/Admin/PerhitunganController.php`
   - Menampilkan error konfigurasi SAW secara jelas.

10. `app/Models/Kriteria.php`
   - Menyesuaikan dokumentasi model sebagai sumber konfigurasi SAW.

11. `tests/Unit/ForwardChainingServiceTest.php`
   - Menambahkan pengujian seluruh rule FC dan klasifikasi cerai.

12. `tests/Unit/SAWServiceTest.php`
    - Menggunakan database Kriteria.
    - Menguji bobot database, normalisasi, pembobotan, dan ranking.

13. `tests/Feature/PerkaraSawPipelineTest.php`
    - Menguji integrasi create Perkara, update Perkara, FC, SAW, ranking, invalidasi hasil lama, dan penjadwalan.

14. `tests/Feature/JadwalOverlapTest.php`
   - Menguji konflik interval hakim/ruang, endpoint bersebelahan, tanggal berbeda, durasi invalid, dan prioritas ranking yang tidak membypass konflik.

Migration lama tidak dihapus. Satu migration baru digunakan untuk menambahkan `jam_selesai`.

## 3. Forward Chaining

Class utama:

```php
App\Services\ForwardChainingService
```

Method utama:

```php
public function determineUrgency(Perkara $perkara): string
```

Fakta yang digunakan:

- `lama_perkara`
- `jumlah_pihak`
- `jenis_perkara`

Rule yang digunakan:

| Rule | Hasil |
|---|---|
| Lama perkara >= 365 hari | `tinggi` |
| Jumlah pihak >= 6 | `tinggi` |
| Perceraian/hak asuh anak dan lama >= 180 hari | `tinggi` |
| Jenis perkara perceraian | `sedang` |
| Lama perkara >= 180 hari | `sedang` |
| Jumlah pihak >= 4 | `sedang` |
| Selain kondisi di atas | `rendah` |

Output FC selalu berupa string:

- `rendah`
- `sedang`
- `tinggi`

Saat create Perkara, proses berjalan sebelum INSERT:

```php
$perkaraUntukPenilaian = new Perkara($perkaraData);
$urgensi = $this->forwardChainingService
    ->determineUrgency($perkaraUntukPenilaian);

$perkara = Perkara::create([
    ...$perkaraData,
    'tingkat_urgensi' => $urgensi,
]);
```

Dengan urutan tersebut, database tidak pernah menerima `NULL` untuk `tingkat_urgensi`.

Saat update Perkara, FC dijalankan ulang. Hasil SAW lama dihapus karena nilai kriteria sudah berubah.

## 4. Konfigurasi Kriteria SAW

Tabel `kriteria` sekarang menjadi single source of truth.

| Kriteria | Bobot | Jenis |
|---|---:|---|
| Jenis Perkara | 0.20 | benefit |
| Lama Perkara | 0.25 | benefit |
| Tingkat Urgensi | 0.30 | benefit |
| Jumlah Pihak | 0.15 | benefit |
| Ketersediaan Hakim | 0.10 | cost |
| **Total** | **1.00** | |

Seeder dijalankan dua kali untuk menguji idempotensi. Hasilnya tetap lima baris tanpa duplikasi.

Jika tabel Kriteria kosong, jumlah tidak tepat, bobot tidak berjumlah `1.00`, atau jenis tidak valid, `SAWService` menghentikan proses dengan error konfigurasi. Tidak ada fallback diam-diam ke bobot hardcoded.

## 5. Implementasi SAW

Class utama:

```php
App\Services\SAWService
```

Method utama:

- `calculate()`
- `buildMatrix()`
- `normalize()`
- `calculateWeightedValue()`
- `rank()`
- `saveAndReturn()`
- `getCalculationDetails()`

Pipeline dalam satu eksekusi:

```text
1. Ambil seluruh alternatif Perkara
2. Pastikan seluruh Perkara memiliki hasil FC
3. Ambil jumlah hakim tersedia
4. Bentuk matriks nilai mentah
5. Normalisasi seluruh alternatif
6. Hitung nilai preferensi
7. Hitung ranking
8. Simpan hasil_perhitungan
```

Tidak ada lagi perhitungan ulang matriks pada saat penyimpanan. Nilai yang disimpan berasal dari snapshot perhitungan yang sama dengan nilai yang digunakan untuk ranking.

## 6. Nilai Lima Kriteria

### C1 - Jenis Perkara

- Sumber: `perkara.jenis_perkara`.
- Jenis: benefit.
- Konversi: mapping kategori ke angka.
- Contoh: perceraian/cerai gugat = `5`, waris = `3`, lainnya = `1`.
- Bobot: `0.20`.

### C2 - Lama Perkara

- Sumber: `perkara.lama_perkara`.
- Jenis: benefit.
- Nilai: jumlah hari.
- Bobot: `0.25`.

### C3 - Tingkat Urgensi

- Sumber: `perkara.tingkat_urgensi`.
- Asal: hasil Forward Chaining.
- Konversi:
  - rendah = `1`
  - sedang = `2`
  - tinggi = `3`
- Jenis: benefit.
- Bobot: `0.30`.

### C4 - Jumlah Pihak

- Sumber: `perkara.jumlah_pihak`.
- Jenis: benefit.
- Nilai: jumlah pihak.
- Bobot: `0.15`.

### C5 - Ketersediaan Hakim

- Sumber: tabel `hakim` dan `jadwal_sidang`.
- Nilai: jumlah hakim aktif yang tidak memiliki jadwal berstatus `terjadwal` atau `berlangsung`.
- Jenis: cost.
- Bobot: `0.10`.

C5 tetap dihitung dan tidak dihapus. Karena perhitungan dilakukan sebelum admin menentukan jadwal final, nilai C5 masih bersifat global untuk seluruh alternatif pada satu proses SAW.

Implementasi C5 membaca data aktual:

- hanya hakim dengan `status = aktif` yang menjadi kandidat;
- jadwal `terjadwal` dan `berlangsung` mengurangi jumlah tersedia;
- jadwal `ditunda` dan `selesai` tidak dianggap aktif;
- jika tidak ada hakim aktif yang tersedia, nilai C5 disimpan sebagai `0`, bukan dipaksa menjadi `1`.

Nilai `0` dipertahankan sampai matriks. Guard normalisasi cost mencegah pembagian dengan nol dan menghasilkan normalisasi `0` untuk kondisi tersebut. Ini merupakan representasi kondisi aktual, bukan data buatan.

## 7. Normalisasi

Untuk kriteria benefit digunakan rumus:

```text
rij = xij / max(xij)
```

Untuk kriteria cost digunakan rumus:

```text
rij = min(xij) / xij
```

Max/min dihitung dari seluruh alternatif dalam satu proses SAW.

Kriteria benefit:

- Jenis Perkara.
- Lama Perkara.
- Tingkat Urgensi.
- Jumlah Pihak.

Kriteria cost:

- Ketersediaan Hakim.

## 8. Nilai Preferensi dan Ranking

Rumus nilai preferensi:

```text
Vi = SUM(wj * rij)
```

Nilai preferensi tertinggi menjadi ranking `1`.

Tie-breaker:

1. Ranking/nilai preferensi lebih tinggi.
2. Jika sama, `id_perkara` lebih kecil mendapat prioritas lebih tinggi sebagai FIFO.

Hasil disimpan pada tabel `hasil_perhitungan`:

- `nilai_fc`
- `nilai_prioritas`
- `ranking`

`nilai_fc` konsisten dengan hasil FC:

```text
rendah = 1
sedang = 2
tinggi = 3
```

## 9. Contoh Perhitungan Aktual

Contoh berikut diambil dari eksekusi pipeline aktual dan dijalankan dalam transaksi yang kemudian di-rollback.

### Alternatif A

Data:

- Jenis: Waris
- Lama: 30 hari
- Jumlah pihak: 2
- Hasil FC: `rendah`

Nilai raw:

```text
C1 Jenis Perkara       = 3.0
C2 Lama Perkara        = 30.0
C3 Tingkat Urgensi     = 1.0
C4 Jumlah Pihak        = 2.0
C5 Ketersediaan Hakim = 1.0
```

Nilai normalisasi:

```text
C1 = 0.60000000
C2 = 0.15000000
C3 = 0.33333333
C4 = 1.00000000
C5 = 1.00000000
```

Kontribusi bobot:

```text
C1 = 0.12000000
C2 = 0.03750000
C3 = 0.10000000
C4 = 0.15000000
C5 = 0.10000000
```

Nilai preferensi:

```text
0.5075
```

Ranking:

```text
2
```

### Alternatif B

Data:

- Jenis: Cerai Gugat
- Lama: 200 hari
- Jumlah pihak: 2
- Hasil FC: `tinggi`

Nilai raw:

```text
C1 Jenis Perkara       = 5.0
C2 Lama Perkara        = 200.0
C3 Tingkat Urgensi     = 3.0
C4 Jumlah Pihak        = 2.0
C5 Ketersediaan Hakim = 1.0
```

Nilai normalisasi:

```text
C1 = 1.00000000
C2 = 1.00000000
C3 = 1.00000000
C4 = 1.00000000
C5 = 1.00000000
```

Kontribusi bobot:

```text
C1 = 0.20000000
C2 = 0.25000000
C3 = 0.30000000
C4 = 0.15000000
C5 = 0.10000000
```

Nilai preferensi:

```text
1.0000
```

Ranking:

```text
1
```

## 10. Prioritas Antrean dan Penjadwalan

`JadwalService::getPerkaraPrioritas()` sekarang hanya mengambil Perkara yang memiliki hasil SAW.

Urutan prioritas:

1. Ranking ASC.
2. Nilai preferensi lebih tinggi.
3. ID Perkara lebih kecil sebagai FIFO.

Perkara tanpa hasil SAW tidak muncul dalam daftar penjadwalan normal dan ditolak oleh `JadwalService::store()`.

Ranking tidak otomatis membuat jadwal. Alurnya tetap:

```text
Ranking tinggi
-> menjadi pilihan prioritas
-> Admin memilih dan mengonfirmasi jadwal
-> Sistem memvalidasi hakim, ruang, tanggal, jam mulai, dan jam selesai
-> Jadwal disimpan
```

Validasi interval menggunakan interval setengah-terbuka `[mulai, selesai)`:

```text
Bentrok jika startA < endB DAN endA > startB
```

Contoh:

```text
09:00-10:00 dan 09:30-10:30 -> ditolak
09:00-10:00 dan 10:00-11:00 -> diperbolehkan
```

Validasi diterapkan pada:

- hakim yang sama;
- ruang yang sama;
- tanggal yang sama.

Field yang digunakan adalah `jam_selesai`. Request mewajibkan format `H:i` dan memastikan `jam_selesai` lebih besar daripada `jam_sidang`.

Route Perkara telah diverifikasi tetap menggunakan route `admin.perkara.*` dan tidak mengarah ke login. Tidak ditemukan route atau referensi `JARVIS` khusus dalam source code yang diperiksa.

## 11. Invalidasi Hasil SAW

Jika Perkara diubah pada field yang memengaruhi perhitungan:

- jenis perkara;
- lama perkara;
- jumlah pihak;
- status/urgensi hasil FC;

maka:

```text
FC dihitung ulang
-> hasil SAW lama dihapus
-> ranking lama tidak lagi dianggap valid
-> perkara tidak muncul pada daftar penjadwalan normal
-> SAW harus dijalankan ulang untuk membuat ranking terbaru
```

Controller menampilkan peringatan kepada admin setelah update: perhitungan SAW harus dijalankan ulang sebelum Perkara dapat dijadwalkan kembali.

## 12. Pengujian

Command utama:

```text
php artisan test
```

Hasil terbaru:

```text
58 tests passed
131 assertions
```

Test yang mencakup perubahan:

- Seluruh rule Forward Chaining.
- Klasifikasi `cerai gugat` sebagai perceraian.
- Create Perkara menjalankan FC sebelum INSERT.
- Update Perkara menghitung ulang FC.
- Hasil SAW lama dihapus setelah perubahan Perkara.
- Bobot SAW dibaca dari tabel `kriteria`.
- Total bobot sama dengan `1.00`.
- Normalisasi benefit menggunakan maksimum.
- Normalisasi cost menggunakan minimum.
- Lima kriteria masuk matriks.
- Nilai preferensi dan ranking.
- Detail raw, normalisasi, kontribusi, dan ranking.
- Perkara tanpa ranking tidak masuk penjadwalan normal.
- Interval overlap hakim ditolak.
- Interval overlap ruang ditolak.
- Interval bersebelahan diperbolehkan.
- Jadwal tanggal berbeda diperbolehkan.
- Jam selesai invalid ditolak.
- Ranking tinggi tidak membypass konflik jadwal.
- C5 bernilai nol jika tidak ada hakim aktif.
- C5 hanya menghitung hakim aktif yang tidak sibuk.
- Update jadwal mengabaikan record yang sedang diedit.
- Update jadwal menolak overlap dengan record lain.

Validasi tambahan:

```text
php artisan view:cache                  -> berhasil
php artisan route:list --path=perkara   -> route terdaftar
php artisan route:list --path=jadwal    -> route terdaftar
php artisan db:seed --class=KriteriaSeeder -> berhasil
php artisan migrate                         -> berhasil (Nothing to migrate)
```

Seeder Kriteria dijalankan dua kali dan tidak menghasilkan data duplikat.

## 13. Masalah yang Masih Tersisa

1. **C5 masih global.**
   Struktur data saat ini belum memiliki penugasan kandidat hakim per Perkara sebelum jadwal final dipilih. Karena itu C5 tetap memakai jumlah hakim aktif yang tidak sibuk sebagai nilai aktual global untuk seluruh alternatif. C5 tidak dihapus dan tidak diberi nilai palsu, tetapi belum membedakan setiap Perkara secara individual.

2. **Durasi default untuk data legacy.**
   Migration mengisi jadwal lama yang belum memiliki `jam_selesai` dengan interval kompatibilitas satu jam. Jadwal baru melalui FormRequest wajib mengirim jam selesai secara eksplisit.

3. **SAW harus dijalankan ulang setelah perubahan Perkara.**
   Ini disengaja agar ranking lama tidak dianggap valid. Sistem tidak menjalankan ulang SAW otomatis.

## 14. Kesimpulan

Implementasi sekarang sudah mengikuti konsep utama skripsi:

```text
Perkara
-> Forward Chaining
-> Tingkat Urgensi
-> SAW berbasis tabel Kriteria
-> Normalisasi seluruh alternatif
-> Pembobotan
-> Nilai Preferensi
-> Ranking Prioritas
-> Prioritas Antrean
-> Konfirmasi Admin
-> Validasi Jadwal
```

Tidak ada authentication yang diubah, tidak ada migration lama yang dihapus, tidak ada database reset, migration baru berhasil dijalankan, dan seluruh test project berhasil.
