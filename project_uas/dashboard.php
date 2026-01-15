<?php
if (!isset($_SESSION['user'])) {
    header("Location: login");
    exit;
}

include 'config/database.php';
include 'layout/header.php';

$total = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) total FROM mahasiswa")
);
?>

<h3>Dashboard</h3>

<div class="row mt-4">
<div class="col-md-4">
<div class="card shadow-sm text-center">
<div class="card-body">
<h6>Total Mahasiswa</h6>
<h2 class="text-primary"><?= $total['total'] ?></h2>
</div>
</div>
</div>

<div class="col-md-8">
<div class="card shadow-sm">
<div class="card-body">
<h5>Selamat Datang</h5>
<?php if ($_SESSION['user']['role']=='admin'): ?>
<p>Anda memiliki akses penuh untuk mengelola data mahasiswa.</p>
<?php else: ?>
<p>Anda hanya memiliki akses untuk melihat data mahasiswa.</p>
<?php endif; ?>

<p class="text-muted">
Sistem Informasi Data Mahasiswa untuk mengelola data akademik.
</p>
<a href="mahasiswa" class="btn btn-primary btn-sm">
Kelola Data Mahasiswa
</a>
</div>
</div>
</div>
</div>

<?php include 'layout/footer.php'; ?>
