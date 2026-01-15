<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../index.php?page=login");
    exit;
}

include '../config/database.php';
include '../layout/header.php';

$id = $_GET['id'];

// Ambil data mahasiswa
$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'")
);

if (isset($_POST['update'])) {
    mysqli_query(
        $conn,
        "UPDATE mahasiswa SET
            nim='$_POST[nim]',
            nama='$_POST[nama]',
            jurusan='$_POST[jurusan]',
            angkatan='$_POST[angkatan]'
         WHERE id='$id'"
    );

    header("Location: ../mahasiswa");
    exit;
}
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">

        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark text-center">
                <h5 class="mb-0">Edit Data Mahasiswa</h5>
            </div>

            <div class="card-body">
                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text"
                               name="nim"
                               class="form-control"
                               value="<?= htmlspecialchars($data['nim']) ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="<?= htmlspecialchars($data['nama']) ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <select name="jurusan" class="form-select" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <?php
                            $jurusanList = [
                                "Teknik Informatika",
                                "Informatika",
                                "Sistem Informasi",
                                "Manajemen",
                                "Akuntansi"
                            ];
                            foreach ($jurusanList as $j) {
                                $selected = ($data['jurusan'] == $j) ? 'selected' : '';
                                echo "<option $selected>$j</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Angkatan</label>
                        <input type="number"
                               name="angkatan"
                               class="form-control"
                               value="<?= htmlspecialchars($data['angkatan']) ?>"
                               required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="../mahasiswa" class="btn btn-secondary">
                            Kembali
                        </a>
                        <button type="submit" name="update" class="btn btn-warning">
                            Update Data
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<?php include '../layout/footer.php'; ?>
