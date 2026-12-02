<?php
// adminbiodata.php - CRUD all in one untuk tabel biodata
require 'koneksi.php';

$tabel = 'biodata';
$judul = 'BIODATA';
// 'nama_kolom' => ['Label', 'tipe input']
$kolom = [
    'nim'           => ['NIM', 'text'],
    'nama'          => ['NAMA', 'text'],
    'agama'         => ['AGAMA', 'text'],
    'tanggal_lahir' => ['TGL LAHIR', 'date'],
    'tempat_lahir'  => ['TEMPAT LAHIR', 'text'],
];

$keys = array_keys($kolom);
$jml  = count($keys);
$self = basename(__FILE__);
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// ---- TAMBAH DATA ----
if (isset($_POST['simpan'])) {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO $tabel (" . implode(',', $keys) . ") VALUES (" . implode(',', array_fill(0, $jml, '?')) . ")");
    $vals = array_map(fn($k) => trim($_POST[$k] ?? ''), $keys);
    mysqli_stmt_bind_param($stmt, str_repeat('s', $jml), ...$vals);
    mysqli_stmt_execute($stmt);
    header("Location: $self"); exit;
}

// ---- UBAH DATA (simpan perubahan) ----
if (isset($_POST['ubah'])) {
    $set  = implode(',', array_map(fn($k) => "$k=?", $keys));
    $stmt = mysqli_prepare($koneksi, "UPDATE $tabel SET $set WHERE id=?");
    $vals = array_map(fn($k) => trim($_POST[$k] ?? ''), $keys);
    $vals[] = (int)$_POST['id'];
    mysqli_stmt_bind_param($stmt, str_repeat('s', $jml) . 'i', ...$vals);
    mysqli_stmt_execute($stmt);
    header("Location: $self"); exit;
}

// ---- HAPUS DATA ----
if (isset($_GET['hapus'])) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM $tabel WHERE id=?");
    $id = (int)$_GET['hapus'];
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    header("Location: $self"); exit;
}

// ---- AMBIL DATA UNTUK FORM UBAH ----
$edit = null;
if (isset($_GET['ubah'])) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM $tabel WHERE id=?");
    $id = (int)$_GET['ubah'];
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// ---- TAMPIL DATA ----
$data = mysqli_query($koneksi, "SELECT * FROM $tabel ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin <?= e($judul) ?></title>
<style>
  body { font-family: "Times New Roman", serif; margin: 12px; }
  table { border-collapse: collapse; }
  th, td { border: 1px solid #555; padding: 3px 6px; }
  .form td { border: 0; }
  label { font-weight: bold; }
  textarea { width: 260px; height: 60px; }
  input[type=text], input[type=date], input[type=number] { width: 260px; }
</style>
</head>
<body>
<p><a href="index.php">&laquo; Kembali ke profil</a></p>

<form method="post" action="<?= e($self) ?>" class="form">
  <b><?= $edit ? 'FORM UBAH DATA' : 'FORM TAMBAH DATA' ?> <?= e($judul) ?></b>
  <table>
    <?php foreach ($kolom as $k => [$label, $tipe]): $nilai = $edit[$k] ?? ''; ?>
    <tr>
      <td align="right"><label for="<?= $k ?>"><?= e($label) ?> :</label></td>
      <td>
        <?php if ($tipe === 'textarea'): ?>
          <textarea id="<?= $k ?>" name="<?= $k ?>"><?= e($nilai) ?></textarea>
        <?php else: ?>
          <input type="<?= $tipe ?>" id="<?= $k ?>" name="<?= $k ?>" value="<?= e($nilai) ?>" required>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
    <tr>
      <td></td>
      <td align="right">
        <?php if ($edit): ?>
          <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
          <a href="<?= e($self) ?>"><button type="button">BATAL</button></a>
          <button type="submit" name="ubah">UBAH</button>
        <?php else: ?>
          <button type="submit" name="simpan">SIMPAN</button>
        <?php endif; ?>
      </td>
    </tr>
  </table>
</form>
<br>

<table>
  <tr>
    <th>NO</th>
    <?php foreach ($kolom as [$label, $tipe]): ?><th><?= e($label) ?></th><?php endforeach; ?>
    <th colspan="2">KELOLA</th>
  </tr>
  <?php $no = 1; while ($r = mysqli_fetch_assoc($data)): ?>
  <tr>
    <td><?= $no++ ?></td>
    <?php foreach ($keys as $k): ?><td><?= e($r[$k]) ?></td><?php endforeach; ?>
    <td><a href="?ubah=<?= (int)$r['id'] ?>"><button type="button">UBAH</button></a></td>
    <td><a href="?hapus=<?= (int)$r['id'] ?>" onclick="return confirm('Hapus data ini?')"><button type="button">HAPUS</button></a></td>
  </tr>
  <?php endwhile; ?>
</table>
</body>
</html>
