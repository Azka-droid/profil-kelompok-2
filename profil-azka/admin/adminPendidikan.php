<?php
include '../koneksi.php';
$tabel = 'pendidikan'; $judul = 'Pendidikan';
$fields = ['id_personil'=>['Personil','personil'],'jenjang'=>['Jenjang','text'],'institusi'=>['Institusi','text'],'tahun'=>['Tahun','text']];
$cols = array_keys($fields);
$self = basename(__FILE__);
$personil = [];
$qp = $conn->query("SELECT id,nama FROM biodata ORDER BY id");
while ($p = $qp->fetch_assoc()) $personil[$p['id']] = $p['nama'];
function h($s){ return htmlspecialchars((string)$s); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vals = array_map(fn($c) => $_POST[$c] ?? '', $cols);
    $types = str_repeat('s', count($cols));
    if (!empty($_POST['id'])) {
        $set = implode(',', array_map(fn($c) => "$c=?", $cols));
        $st = $conn->prepare("UPDATE $tabel SET $set WHERE id=?");
        $vals[] = (int)$_POST['id'];
        $st->bind_param($types.'i', ...$vals);
    } else {
        $ph = implode(',', array_fill(0, count($cols), '?'));
        $st = $conn->prepare("INSERT INTO $tabel (".implode(',', $cols).") VALUES ($ph)");
        $st->bind_param($types, ...$vals);
    }
    $st->execute();
    header("Location: $self"); exit;
}

$aksi = $_GET['aksi'] ?? '';
$id = (int)($_GET['id'] ?? 0);
if ($aksi === 'hapus' && $id) {
    $st = $conn->prepare("DELETE FROM $tabel WHERE id=?");
    $st->bind_param('i', $id);
    $st->execute();
    header("Location: $self"); exit;
}
$edit = null;
if ($aksi === 'ubah' && $id) {
    $st = $conn->prepare("SELECT * FROM $tabel WHERE id=?");
    $st->bind_param('i', $id);
    $st->execute();
    $edit = $st->get_result()->fetch_assoc();
}
$data = $conn->query("SELECT * FROM $tabel ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin <?= h($judul) ?></title>
<style>
*{box-sizing:border-box}
body{font-family:"Times New Roman",serif;margin:8px 12px}
h3{margin:4px 0;font-size:1rem}
select{width:250px;max-width:100%;padding:3px}
input[type=text],input[type=date]{width:250px;padding:3px;border:1px solid #999;border-radius:2px}
table{border-collapse:separate;border-spacing:2px}
table.data{border:2px outset #999;margin-top:12px}
table.data th,table.data td{border:1px inset #999;padding:2px 3px}
td.f{border:0;padding:2px 4px;text-align:right;font-weight:bold}
td.i{border:0;padding:2px 4px}
td.k{white-space:nowrap}
a.btn,button{font:13px Arial,sans-serif;border:2px outset #ddd;padding:2px 10px;background:#efefef;color:#000;text-decoration:none;cursor:pointer}
.scroll{overflow-x:auto;max-width:100%}
input[type=text],input[type=date]{max-width:100%}
@media (max-width:600px){
 table.form,table.form tbody,table.form tr,table.form td.f,table.form td.i{display:block;width:100%}
 td.f{text-align:left;padding-bottom:0}
 input[type=text],input[type=date],select{width:100%}
 body{margin:8px;font-size:14px}
 td.f{font-size:13px;word-break:break-word}
 table.form{width:100%;table-layout:fixed}
 input[type=text],input[type=date]{display:block;max-width:100%;min-width:0}
}
hr{border:0;border-top:3px solid #ddd;margin:12px 0 0}
</style>
</head>
<body>
<h3><?= $edit ? 'FORM UBAH DATA' : 'FORM TAMBAH DATA' ?></h3>
<form method="post" action="<?= h($self) ?>">
<?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
<table class="form" style="border:0">
<?php foreach ($fields as $c => [$label, $type]): ?>
<tr><td class="f"><?= h(strtoupper($label)) ?> :</td>
<td class="i"><?php if ($type === 'personil'): ?>
<select name="<?= $c ?>" required>
<?php foreach ($personil as $pid => $pn): ?><option value="<?= $pid ?>"<?= (($edit[$c] ?? '') == $pid) ? ' selected' : '' ?>><?= h($pn) ?></option><?php endforeach; ?>
</select>
<?php else: ?><input type="<?= $type ?>" name="<?= $c ?>" value="<?= h($edit[$c] ?? '') ?>" required><?php endif; ?></td></tr>
<?php endforeach; ?>
<tr><td class="f"></td><td class="i">
<?php if ($edit): ?><a class="btn" href="<?= h($self) ?>">BATAL</a> <button type="submit">UBAH</button>
<?php else: ?><button type="submit">SIMPAN</button><?php endif; ?>
</td></tr>
</table>
</form>
<hr>
<div class="scroll"><table class="data">
<tr><th>NO</th><?php foreach ($fields as [$label]): ?><th><?= h(strtoupper($label)) ?></th><?php endforeach; ?><th>KELOLA</th></tr>
<?php $no = 1; while ($r = $data->fetch_assoc()): ?>
<tr><td><?= $no++ ?></td>
<?php foreach ($cols as $c): ?><td><?= h($c === 'id_personil' ? ($personil[$r[$c]] ?? $r[$c]) : $r[$c]) ?></td><?php endforeach; ?>
<td class="k"><a class="btn" href="?aksi=ubah&id=<?= (int)$r['id'] ?>">UBAH</a>
<a class="btn" href="?aksi=hapus&id=<?= (int)$r['id'] ?>" onclick="return confirm('Hapus data ini?')">HAPUS</a></td></tr>
<?php endwhile; ?>
</table></div>
<p><a href="index.php">&larr; Menu Admin</a> | <a href="../index.php">Lihat profil</a></p>
</body>
</html>
