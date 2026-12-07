<?php
// Mulai session supaya data tersimpan selama browser dibuka
session_start();

// Jika data belum ada, isi dengan data contoh (nama, matematika, bahasa, ipa)
if (!isset($_SESSION['siswa'])) {
    // Isi data awal sesuai contoh soal
    $_SESSION['siswa'] = [
        ['Aldi', 75, 89, 90],   // siswa 1
        ['Citra', 90, 78, 80],  // siswa 2
        ['Ani', 70, 68, 65],    // siswa 3
        ['Radja', 70, 65, 65],  // siswa 4
        ['Anang', 70, 89, 90],  // siswa 5
    ];
}

// Jika form dikirim (tombol Tambah Data ditekan)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simpan data baru ke akhir daftar siswa
    $_SESSION['siswa'][] = [
        htmlspecialchars($_POST['nama']),  // nama (diamankan dari kode HTML)
        (float)$_POST['matematika'],       // nilai matematika
        (float)$_POST['bahasa'],           // nilai bahasa
        (float)$_POST['ipa'],              // nilai ipa
    ];
    // Kembali ke halaman ini agar form tidak terkirim ulang
    header('Location: index.php');
    // Hentikan program
    exit;
}

// Fungsi menentukan keterangan: lulus jika rata-rata >= 70
function keterangan($rata) {
    // Cek batas kelulusan 70
    return $rata >= 70 ? 'Lulus' : 'Tidak Lulus';
}

// Ambil data siswa dari session
$siswa = $_SESSION['siswa'];
// Cek apakah halaman detail diminta (index.php?detail=nomor)
$detail = isset($_GET['detail']) ? (int)$_GET['detail'] : null;
// Kumpulkan seluruh nilai mapel semua siswa untuk mencari tertinggi dan terendah
$semua = [];
// Ulangi untuk setiap siswa
foreach ($siswa as $s) { $semua = array_merge($semua, [$s[1], $s[2], $s[3]]); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"> <!-- karakter UTF-8 -->
    <title>Aplikasi Pengolahan Nilai Ujian</title> <!-- judul tab -->
    <style>
        /* Warna dan font dasar halaman */
        body { font-family: "Segoe UI", Arial, sans-serif; margin: 0; background: #f1f5f9; color: #1e293b; }
        /* Header biru dengan teks putih di tengah */
        header { text-align: center; padding: 24px 16px; background: linear-gradient(135deg, #1d4ed8, #0ea5e9); color: #fff; }
        /* Ukuran teks judul header */
        header h1 { font-size: 22px; margin: 0 0 6px; }
        header h2 { font-size: 16px; margin: 0 0 4px; font-weight: 600; }
        header p { font-size: 12px; margin: 0; opacity: .85; }
        /* Isi halaman dibatasi lebarnya dan di tengah */
        main { max-width: 960px; margin: 0 auto; padding: 24px 16px; }
        /* Judul bagian */
        h3 { margin: 24px 0 12px; font-size: 18px; }
        /* Form berbentuk kartu putih */
        form { max-width: 340px; margin: 0 auto; display: flex; flex-direction: column; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        /* Label form */
        label { font-size: 13px; font-weight: 600; margin: 10px 0 4px; }
        /* Kolom input */
        input { padding: 9px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; }
        /* Efek saat input dipilih */
        input:focus { outline: none; border-color: #1d4ed8; box-shadow: 0 0 0 3px rgba(29,78,216,.15); }
        /* Tombol biru */
        button { margin-top: 18px; padding: 10px; background: #1d4ed8; color: #fff; border: 0; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        /* Tombol lebih gelap saat disentuh kursor */
        button:hover { background: #1e40af; }
        /* Tabel berbentuk kartu */
        table { border-collapse: collapse; width: 100%; font-size: 14px; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        /* Sel tabel */
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        /* Judul kolom */
        th { background: #1e293b; color: #fff; font-weight: 600; }
        /* Baris berselang-seling dan efek hover */
        tr:nth-child(even) td { background: #f8fafc; }
        tr:hover td { background: #eff6ff; }
        /* Keterangan Lulus dan Tidak Lulus */
        .lulus { color: #15803d; font-weight: 700; }
        .tidak { color: #b91c1c; font-weight: 700; }
        /* Tautan detail */
        a { color: #1d4ed8; text-decoration: none; font-weight: 600; }
        a:hover { text-decoration: underline; }
        /* Dua kotak nilai tertinggi dan terendah */
        .kotak { display: flex; gap: 12px; margin-top: 16px; flex-wrap: wrap; }
        .kotak div { flex: 1; min-width: 140px; background: #fff; padding: 14px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.08); font-size: 13px; }
        .kotak b { display: block; font-size: 26px; margin-top: 4px; }
        /* Catatan kecil */
        .catatan { color: #64748b; font-size: 12px; }
        /* Tabel bisa digeser di layar kecil */
        @media (max-width: 700px) { table { display: block; overflow-x: auto; } }
    </style>
</head>
<body>
    <!-- Judul aplikasi -->
    <header>
        <h1>Aplikasi Pengolahan Nilai Ujian</h1> <!-- judul -->
        <h2>SMK Negeri 1 Tengaran</h2> <!-- nama sekolah -->
        <p>Jl. Darurrasim Desa Karangduren Kec. Tengaran Kab. Semarang</p> <!-- alamat -->
    </header>

    <main>
    <?php if ($detail !== null): // jika sedang membuka halaman detail ?>

        <h3>Detail Nilai Siswa</h3> <!-- judul detail -->
        <?php if (isset($siswa[$detail])): // jika data siswa ditemukan
            // Ambil data siswa yang dipilih
            $s = $siswa[$detail];
            // Hitung total nilai
            $total = $s[1] + $s[2] + $s[3];
            // Hitung rata-rata
            $rata = $total / 3;
            // Tentukan keterangan lulus / tidak
            $ket = keterangan($rata);
        ?>
        <table>
            <!-- Judul kolom -->
            <tr><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Total</th><th>Tertinggi</th><th>Terendah</th><th>Rata-rata</th><th>Keterangan</th></tr>
            <!-- Isi data siswa -->
            <tr>
                <td><?= $s[0] ?></td> <!-- nama -->
                <td><?= $s[1] ?></td> <!-- matematika -->
                <td><?= $s[2] ?></td> <!-- bahasa -->
                <td><?= $s[3] ?></td> <!-- ipa -->
                <td><?= $total ?></td> <!-- total -->
                <td><?= max($s[1], $s[2], $s[3]) ?></td> <!-- nilai tertinggi siswa -->
                <td><?= min($s[1], $s[2], $s[3]) ?></td> <!-- nilai terendah siswa -->
                <td><?= number_format($rata, 2) ?></td> <!-- rata-rata -->
                <td class="<?= $ket == 'Lulus' ? 'lulus' : 'tidak' ?>"><?= $ket ?></td> <!-- keterangan berwarna -->
            </tr>
        </table>
        <?php else: ?>
            <p>Data siswa tidak ditemukan.</p> <!-- pesan jika data tidak ada -->
        <?php endif; ?>
        <p><a href="index.php">&larr; Kembali</a></p> <!-- tombol kembali -->

    <?php else: // jika bukan detail, tampilkan halaman utama ?>

        <!-- Form input data siswa -->
        <form method="post">
            <label>Nama Siswa:</label> <!-- label nama -->
            <input type="text" name="nama" required> <!-- input nama -->
            <label>Nilai Matematika:</label> <!-- label matematika -->
            <input type="number" name="matematika" min="0" max="100" required> <!-- input matematika -->
            <label>Nilai Bahasa:</label> <!-- label bahasa -->
            <input type="number" name="bahasa" min="0" max="100" required> <!-- input bahasa -->
            <label>Nilai IPA:</label> <!-- label ipa -->
            <input type="number" name="ipa" min="0" max="100" required> <!-- input ipa -->
            <button type="submit">Tambah Data</button> <!-- tombol kirim -->
        </form>

        <h3>Daftar Nilai Siswa</h3> <!-- judul tabel -->
        <table>
            <!-- Judul kolom -->
            <tr>
                <th>No</th><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th>
                <th>Total</th><th>Rata-rata</th><th>Keterangan</th><th>Detail</th>
            </tr>
            <!-- Ulangi untuk setiap siswa, $i = nomor indeks -->
            <?php foreach ($siswa as $i => $s):
                // Hitung total nilai siswa
                $total = $s[1] + $s[2] + $s[3];
                // Hitung rata-rata siswa
                $rata = $total / 3;
                // Tentukan Lulus / Tidak Lulus
                $ket = keterangan($rata);
            ?>
            <tr>
                <td><?= $i + 1 ?></td> <!-- nomor urut -->
                <td><?= $s[0] ?></td> <!-- nama -->
                <td><?= $s[1] ?></td> <!-- matematika -->
                <td><?= $s[2] ?></td> <!-- bahasa -->
                <td><?= $s[3] ?></td> <!-- ipa -->
                <td><?= $total ?></td> <!-- total -->
                <td><?= number_format($rata, 2) ?></td> <!-- rata-rata -->
                <td class="<?= $ket == 'Lulus' ? 'lulus' : 'tidak' ?>"><?= $ket ?></td> <!-- keterangan berwarna -->
                <td><a href="index.php?detail=<?= $i ?>">Detail</a></td> <!-- tautan detail -->
            </tr>
            <?php endforeach; ?>
        </table>

        <!-- Nilai tertinggi dan terendah dari seluruh nilai -->
        <div class="kotak">
            <div>Nilai Tertinggi <b style="color:#15803d"><?= max($semua) ?></b></div> <!-- nilai tertinggi -->
            <div>Nilai Terendah <b style="color:#b91c1c"><?= min($semua) ?></b></div> <!-- nilai terendah -->
        </div>
        <p class="catatan" style="margin-top:12px">Lulus jika rata-rata &ge; 70, Tidak Lulus jika di bawah 70.</p> <!-- aturan -->

    <?php endif; ?>
    </main>
</body>
</html>