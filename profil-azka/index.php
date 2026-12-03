<?php
include 'koneksi.php';
function h($s){ return htmlspecialchars((string)$s); }
function tgl($d){
    if (!$d || $d === '0000-00-00') return '-';
    $b = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    [$y,$m,$t] = explode('-', $d);
    return (int)$t.' '.$b[(int)$m].' '.$y;
}
$menu = ['biodata'=>'Biodata','pendidikan'=>'Pendidikan','pengalaman'=>'Pengalaman','keahlian'=>'Keahlian','publikasi'=>'Publikasi'];
$hal = $_GET['hal'] ?? 'biodata';
if (!isset($menu[$hal])) $hal = 'biodata';
$id = (int)($_GET['id'] ?? 0);
$bio = $conn->query("SELECT * FROM biodata WHERE id=$id")->fetch_assoc();
if (!$bio) {
    $bio = $conn->query("SELECT * FROM biodata ORDER BY id LIMIT 1")->fetch_assoc() ?: [];
    $id = (int)($bio['id'] ?? 0);
}
$daftar = $conn->query("SELECT id,nama FROM biodata ORDER BY id");
if ($hal !== 'biodata') $rows = $conn->query("SELECT * FROM $hal WHERE id_personil=$id ORDER BY id");
$hobi = $conn->query("SELECT hobi FROM hobi WHERE id_personil=$id ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profil Mahasiswa - <?= h($bio['nama'] ?? '') ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <svg class="ic-mob" width="56" height="56" viewBox="0 0 56 56" aria-hidden="true"><polygon points="28,2 54,28 28,54 2,28" fill="#4a86c8" stroke="#24508a" stroke-width="2"/></svg>
  <svg class="ic-desk" width="64" height="64" viewBox="0 0 64 64" aria-hidden="true"><rect x="2" y="2" width="60" height="60" fill="#fff" stroke="#4a86c8" stroke-width="3"/><circle cx="32" cy="24" r="9" fill="none" stroke="#4a86c8" stroke-width="3"/><path d="M12 56c0-12 9-18 20-18s20 6 20 18" fill="none" stroke="#4a86c8" stroke-width="3"/></svg>
  <h1>Profil Mahasiswa</h1>
  <form method="get" class="pilih">
    <input type="hidden" name="hal" value="<?= h($hal) ?>">
    <label>Personil: <select name="id" onchange="this.form.submit()">
    <?php while ($d = $daftar->fetch_assoc()): ?>
      <option value="<?= (int)$d['id'] ?>"<?= (int)$d['id'] === $id ? ' selected' : '' ?>><?= h($d['nama']) ?></option>
    <?php endwhile; ?>
    </select></label>
  </form>
</header>
<nav>
  <ul>
  <?php foreach ($menu as $k => $v): ?>
    <li><a href="?hal=<?= $k ?>&id=<?= $id ?>"<?= $k === $hal ? ' class="aktif"' : '' ?>><?= $v ?></a></li>
  <?php endforeach; ?>
  </ul>
</nav>
<section>
  <h2><?= h($menu[$hal]) ?></h2>
<?php if ($hal === 'biodata'): ?>
  <dl>
    <dt>NIM:</dt><dd><?= h($bio['nim'] ?? '') ?></dd>
    <dt>Nama:</dt><dd><?= h($bio['nama'] ?? '') ?></dd>
    <dt>Agama:</dt><dd><?= h($bio['agama'] ?? '') ?></dd>
    <dt>Tanggal Lahir:</dt><dd><?= h(tgl($bio['tgl_lahir'] ?? '')) ?></dd>
    <dt>Tempat Lahir:</dt><dd><?= h($bio['tempat_lahir'] ?? '') ?></dd>
    <dt>Program Studi:</dt><dd><?= h($bio['prodi'] ?? '') ?></dd>
  </dl>
<?php else: ?>
  <ul>
  <?php while ($r = $rows->fetch_assoc()): unset($r['id'], $r['id_personil']); ?>
    <li><?= h(implode(' — ', $r)) ?></li>
  <?php endwhile; ?>
  </ul>
<?php endif; ?>
</section>
<aside>
  <h3>Hobi:</h3>
  <ul>
  <?php while ($r = $hobi->fetch_assoc()): ?><li><?= h($r['hobi']) ?></li><?php endwhile; ?>
  </ul>
</aside>
<footer>
  <div>Twitter: <?= h($bio['twitter'] ?? '') ?><br>FB: <?= h($bio['facebook'] ?? '') ?><br>Instagram: <?= h($bio['instagram'] ?? '') ?></div>
  <div>&copy; <?= date('Y') ?>. All Rights Reserved</div>
  <div class="web"><strong>PROFIL <?= h(strtoupper($bio['nama'] ?? '')) ?></strong><br>Universitas Pembangunan Jaya &mdash; Sistem Informasi</div>
</footer>
</body>
</html>
