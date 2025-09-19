<?php
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // In trial mode, allow any login
    if (!empty($username) || !empty($email)) {
        header('Location: profile.php');
        exit();
    } else {
        $error = "Please enter a username or email.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 350px;">
        <h3 class="text-center mb-3">Login</h3>
        <form method="POST" action="">
            <div class="mb-3">
                <input type="text" class="form-control" name="username" placeholder="Enter username" value="<?php echo htmlspecialchars($username ?? ''); ?>">
            </div>
            <div class="mb-3">
                <input type="email" class="form-control" name="email" placeholder="Enter email" value="<?php echo htmlspecialchars($email ?? ''); ?>">
            </div>
            <div class="mb-3">
                <input type="password" class="form-control" name="password" placeholder="Enter password">
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        
        <?php if (!empty($error)) echo "<div class='alert alert-danger mt-3'>$error</div>"; ?>
    </div>
</body>
</html>
