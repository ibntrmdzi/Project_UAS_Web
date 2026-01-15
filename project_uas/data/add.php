<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../index.php?page=login");
    exit;
}

include '../config/database.php';
include '../layout/header.php';

if (isset($_POST['simpan'])) {
    mysqli_query($conn,
        "INSERT INTO mahasiswa VALUES(
            NULL,
            '$_POST[nim]',
            '$_POST[nama]',
            '$_POST[jurusan]',
            '$_POST[angkatan]'
        )"
    );

    // 🔥 ROUTING BENAR
    header("Location: ../index.php?page=mahasiswa");
    exit;
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white text-center">
                <h5 class="mb-0">Tambah Data Mahasiswa</h5>
            </div>

            <div class="card-body">
                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <select name="jurusan" class="form-select" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <option>Informatika</option>
                            <option>Teknik Informatika</option>
                            <option>Sistem Informasi</option>
                            <option>Manajemen</option>
                            <option>Akuntansi</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Angkatan</label>
                        <input type="number" name="angkatan" class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="../index.php?page=mahasiswa" class="btn btn-secondary">
                            Kembali
                        </a>
                        <button type="submit" name="simpan" class="btn btn-primary">
                            Simpan Data
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<?php include '../layout/footer.php'; ?>
