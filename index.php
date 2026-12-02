<?php
// index.php - halaman profil personil (HTML5 semantik, konten dari database)
require 'koneksi.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function ambil($koneksi, $sql) {
    $hasil = mysqli_query($koneksi, $sql);
    return $hasil ? mysqli_fetch_all($hasil, MYSQLI_ASSOC) : [];
}

$menu = [
    'biodata'    => 'Biodata',
    'pendidikan' => 'Pendidikan',
    'pengalaman' => 'Pengalaman',
    'keahlian'   => 'Keahlian',
    'publikasi'  => 'Publikasi',
];
$hal = $_GET['hal'] ?? 'biodata';
if (!isset($menu[$hal])) { $hal = 'biodata'; }

$bio   = ambil($koneksi, "SELECT * FROM biodata ORDER BY id LIMIT 1");
$bio   = $bio[0] ?? ['nama' => 'Nama Personil'];
$hobi  = ambil($koneksi, "SELECT * FROM hobi ORDER BY id");
$kontak = ambil($koneksi, "SELECT * FROM kontak ORDER BY id");
$namaWeb = "Profil Personil";
$slogan  = "Portofolio Mahasiswa Sistem Informasi";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($namaWeb) ?> - <?= e($bio['nama']) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="halaman">

  <header>
    <div class="logo" aria-hidden="true"></div>
    <h1>Profil Mahasiswa <span><?= e($bio['nama']) ?></span></h1>
  </header>

  <nav aria-label="Menu profil">
    <ul>
      <?php foreach ($menu as $kunci => $label): ?>
        <li><a href="?hal=<?= e($kunci) ?>" class="<?= $hal === $kunci ? 'aktif' : '' ?>"><?= e($label) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>

  <main>
    <section>
      <h2><?= e($menu[$hal]) ?></h2>

      <?php if ($hal === 'biodata'): ?>
        <?php $b = ambil($koneksi, "SELECT * FROM biodata ORDER BY id LIMIT 1")[0] ?? null; ?>
        <?php if ($b): ?>
        <dl class="detail">
          <dt>NIM:</dt>           <dd><?= e($b['nim']) ?></dd>
          <dt>Nama:</dt>          <dd><?= e($b['nama']) ?></dd>
          <dt>Agama:</dt>         <dd><?= e($b['agama']) ?></dd>
          <dt>Tanggal Lahir:</dt> <dd><?= e(date('d-m-Y', strtotime($b['tanggal_lahir']))) ?></dd>
          <dt>Tempat Lahir:</dt>  <dd><?= e($b['tempat_lahir']) ?></dd>
        </dl>
        <?php else: ?><p>Data belum tersedia.</p><?php endif; ?>

      <?php elseif ($hal === 'pendidikan'): ?>
        <?php foreach (ambil($koneksi, "SELECT * FROM pendidikan ORDER BY tahun_masuk") as $r): ?>
          <article>
            <h3><?= e($r['jenjang']) ?></h3>
            <p><?= e($r['institusi']) ?> (<?= e($r['tahun_masuk']) ?> - <?= e($r['tahun_lulus']) ?>)</p>
          </article>
        <?php endforeach; ?>

      <?php elseif ($hal === 'pengalaman'): ?>
        <?php foreach (ambil($koneksi, "SELECT * FROM pengalaman ORDER BY id DESC") as $r): ?>
          <article>
            <h3><?= e($r['posisi']) ?></h3>
            <p><strong><?= e($r['organisasi']) ?></strong> | <?= e($r['periode']) ?></p>
            <p><?= nl2br(e($r['deskripsi'])) ?></p>
          </article>
        <?php endforeach; ?>

      <?php elseif ($hal === 'keahlian'): ?>
        <ul class="daftar">
        <?php foreach (ambil($koneksi, "SELECT * FROM keahlian ORDER BY id") as $r): ?>
          <li><strong><?= e($r['nama_keahlian']) ?></strong> - <?= e($r['tingkat']) ?></li>
        <?php endforeach; ?>
        </ul>

      <?php elseif ($hal === 'publikasi'): ?>
        <ol class="daftar">
        <?php foreach (ambil($koneksi, "SELECT * FROM publikasi ORDER BY tahun DESC") as $r): ?>
          <li><?= e($r['judul']) ?> - <em><?= e($r['penerbit']) ?></em> (<?= e($r['tahun']) ?>)</li>
        <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </section>
  </main>

  <aside aria-label="Hobi">
    <h2>Hobi:</h2>
    <ul>
      <?php foreach ($hobi as $h): ?>
        <li><?= e($h['nama_hobi']) ?></li>
      <?php endforeach; ?>
    </ul>
  </aside>

  <footer>
    <address>
      <?php foreach ($kontak as $k): ?>
        <?= e($k['platform']) ?>: <?= e($k['akun']) ?><br>
      <?php endforeach; ?>
    </address>
    <p class="hak-cipta">&copy; <?= date('Y') ?> <?= e($bio['nama']) ?>. All Rights Reserved</p>
    <p class="nama-web"><strong><?= e($namaWeb) ?></strong><br><?= e($slogan) ?></p>
  </footer>

</div>
</body>
</html>
