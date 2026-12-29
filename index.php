<?php
session_start();
$c = require '/etc/panel-admin/config.php';
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
if (isset($_GET['logout'])) { session_destroy(); header('Location: /'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['user'] ?? '') === $c['admin_user'] && password_verify($_POST['pass'] ?? '', $c['admin_hash'])) {
        session_regenerate_id(true); $_SESSION['login'] = true; header('Location: /'); exit;
    }
    $error = 'Username atau password salah. Coba lagi.';
}
$masuk = !empty($_SESSION['login']);
if ($masuk) {
    $db = new mysqli('localhost', 'admin_ro', $c['db_pass'], 'db_projek_uts');
    $rows = $db->query('SELECT id, nama, pesan, created_at FROM data_test ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Panel Admin Kritik dan Saran</title>
<style>
*{box-sizing:border-box;margin:0}
body{font-family:"Segoe UI",system-ui,sans-serif;background:#eef0f8;color:#1c1b33;line-height:1.5}
header{background:#1f1a6b;color:#fff;border-bottom:6px solid #ffd500}
.isi{max-width:960px;margin:auto;padding:24px 20px}
header .isi{display:flex;justify-content:space-between;align-items:center;gap:16px}
h1{font-size:1.4rem}
header p{color:#c9c7ee;font-size:.9rem}
header a{color:#ffd500;border:1px solid #ffd500;padding:6px 16px;border-radius:6px;text-decoration:none}
.login{max-width:380px;margin:56px auto;background:#fff;padding:32px;border-radius:14px;border:1px solid #d9dbec}
.login h2{color:#1f1a6b;margin-bottom:20px}
label{display:block;font-weight:600;margin-bottom:14px}
input{display:block;width:100%;margin-top:4px;padding:11px;border:1px solid #b9bcd6;border-radius:8px;font:inherit}
button{width:100%;padding:12px;background:#1f1a6b;color:#fff;border:0;border-radius:8px;font:inherit;font-weight:600;cursor:pointer}
input:focus,button:focus-visible,a:focus-visible{outline:3px solid #ffd500;outline-offset:1px}
.salah{background:#fdecec;color:#a11d1d;padding:10px;border-radius:8px;margin-bottom:16px}
.jumlah{font-size:1.1rem;margin-bottom:14px}
.jumlah b{font-size:2rem;color:#1f1a6b}
.tabel{background:#fff;border:1px solid #d9dbec;border-radius:12px;overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:560px}
th,td{padding:13px 16px;text-align:left;border-bottom:1px solid #e6e8f4;vertical-align:top}
th{background:#f6f7fc;color:#1f1a6b}
tr:last-child td{border-bottom:0}
tbody tr:hover{background:#fffbe0}
td.waktu{color:#666987;white-space:nowrap}
</style>
</head>
<body>
<header><div class="isi">
  <div><h1>Panel Admin</h1><p>Kritik dan Saran</p></div>
  <?php if ($masuk): ?><a href="?logout=1">Keluar</a><?php endif; ?>
</div></header>
<main class="isi">
<?php if (!$masuk): ?>
  <form class="login" method="post">
    <h2>Masuk ke panel</h2>
    <?php if ($error): ?><p class="salah"><?= e($error) ?></p><?php endif; ?>
    <label>Username <input name="user" required autofocus></label>
    <label>Password <input name="pass" type="password" required></label>
    <button>Masuk</button>
  </form>
<?php else: ?>
  <p class="jumlah"><b><?= count($rows) ?></b> pesan diterima</p>
  <div class="tabel"><table>
    <thead><tr><th>ID</th><th>Nama</th><th>Pesan</th><th>Waktu</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['id']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['pesan']) ?></td><td class="waktu"><?= e($r['created_at']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="4">Belum ada pesan. Isi lewat form di situs utama.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</main>
</body>
</html>
