<?php
include 'db.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    if ($username == "" || $password == "") {
        $message = "Please fill in all fields.";
    } else {
        // Is the username already used?
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
        $check_admin = mysqli_query($conn, "SELECT id FROM admins WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0 || mysqli_num_rows($check_admin) > 0) {
            $message = "That username is already taken.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$hash')");
            header("Location: login.php");
            exit;
        }
    }
}

top("Sign Up - NewsTech");
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="mb-3">Sign Up</h3>

                    <?php if ($message != "") { ?>
                        <div class="alert alert-danger"><?php echo $message; ?></div>
                    <?php } ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Create Account</button>
                    </form>

                    <p class="mt-3 mb-0">Already have an account? <a href="login.php">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php bottom(); ?>
