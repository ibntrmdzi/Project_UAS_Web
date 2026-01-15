<?php
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit;
}

include 'config/database.php';
include 'layout/header.php';

/* ================= SEARCH ================= */
$cari = $_GET['cari'] ?? '';

/* ================= PAGINATION ================= */
$batas = 10; // 🔥 tampil lebih banyak biar tabel penuh
$halaman = isset($_GET['hal']) ? (int)$_GET['hal'] : 1;
if ($halaman < 1) $halaman = 1;
$mulai = ($halaman - 1) * $batas;

/* ================= TOTAL DATA ================= */
$totalQuery = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM mahasiswa
 WHERE nim LIKE '%$cari%' OR nama LIKE '%$cari%'");

$totalData = mysqli_fetch_assoc($totalQuery)['total'];
$totalHalaman = ceil($totalData / $batas);

/* ================= DATA ================= */
$data = mysqli_query($conn,
"SELECT * FROM mahasiswa
 WHERE nim LIKE '%$cari%' OR nama LIKE '%$cari%'
 ORDER BY id ASC
 LIMIT $mulai, $batas");
?>

<h3 class="mb-3">Data Mahasiswa</h3>

<div class="d-flex justify-content-between mb-3">

<?php if ($_SESSION['user']['role'] === 'admin'): ?>
<a href="data/add.php" class="btn btn-primary btn-sm">
+ Tambah Mahasiswa
</a>
<?php endif; ?>

<input type="text"
       id="search"
       class="form-control form-control-sm"
       style="max-width:220px"
       placeholder="Cari NIM / Nama"
       value="<?= htmlspecialchars($cari) ?>">

</div>

<div class="table-responsive">
<table class="table table-bordered table-hover align-middle">
<thead class="table-primary text-center">
<tr>
<th style="width:60px;">No</th>
<th>NIM</th>
<th>Nama</th>
<th>Jurusan</th>
<th>Angkatan</th>
<th style="width:160px;">Aksi</th>
</tr>
</thead>

<tbody>
<?php
$no = $mulai + 1;
if ($totalData > 0):
while ($m = mysqli_fetch_assoc($data)):
?>
<tr>
<td class="text-center"><?= $no++ ?></td>
<td><?= htmlspecialchars($m['nim']) ?></td>
<td><?= htmlspecialchars($m['nama']) ?></td>
<td><?= htmlspecialchars($m['jurusan']) ?></td>
<td class="text-center"><?= htmlspecialchars($m['angkatan']) ?></td>
<td class="text-center">
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
        <a href="data/edit.php?id=<?= $m['id'] ?>" class="btn btn-warning btn-sm">
            Edit
        </a>
        <a href="data/delete.php?id=<?= $m['id'] ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin hapus data?')">
            Hapus
        </a>
    <?php else: ?>
        <span class="text-muted">View</span>
    <?php endif; ?>
</td>

</tr>
<?php endwhile; else: ?>
<tr>
<td colspan="6" class="text-center text-muted">
Data tidak ditemukan
</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>

<!-- ================= PAGINATION ================= -->
<nav>
<ul class="pagination justify-content-center">

<?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
<li class="page-item <?= ($i == $halaman) ? 'active' : '' ?>">
<a class="page-link"
href="index.php?page=mahasiswa&hal=<?= $i ?>&cari=<?= urlencode($cari) ?>">
<?= $i ?>
</a>
</li>
<?php endfor; ?>

</ul>
</nav>

<!-- ================= AUTO SEARCH ================= -->
<script>
let timer;
document.getElementById('search').addEventListener('keyup', function () {
    clearTimeout(timer);
    let keyword = this.value;
    timer = setTimeout(() => {
        window.location =
            'index.php?page=mahasiswa&cari=' + encodeURIComponent(keyword);
    }, 400);
});
</script>

<?php include 'layout/footer.php'; ?>
