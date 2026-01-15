<?php

include 'config/database.php';

if (isset($_POST['login'])) {

    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = md5($_POST['password']);

    $q = mysqli_query(
        $conn,
        "SELECT * FROM users 
         WHERE username='$u' 
         AND password='$p'"
    );

    if (mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_assoc($q);
        $_SESSION['user'] = $d;

        header("Location: dashboard");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<?php include 'layout/header.php'; ?>

<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card p-4 shadow-sm border-0">

            <h4 class="text-center mb-3">Login</h4>

            <form method="POST">
                <input type="text"
                       class="form-control mb-2"
                       name="username"
                       placeholder="Username"
                       required>

                <input type="password"
                       class="form-control mb-3"
                       name="password"
                       placeholder="Password"
                       required>

                <button class="btn btn-primary w-100" name="login">
                    Login
                </button>

                <?php if (isset($error)): ?>
                    <p class="text-danger text-center mt-2">
                        <?= $error ?>
                    </p>
                <?php endif; ?>
            </form>

        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
