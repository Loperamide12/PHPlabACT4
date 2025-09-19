<?php
session_start();

// If not logged in, send back to login
if (!isset($_SESSION['username'])) {
header("Location: profile.php");
exit();
}

// Handle GET logout
if (isset($_GET['action']) && $_GET['action'] == "logout") {
session_destroy();
header("Location: index.php");
exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Profile</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4 text-center" style="width: 400px;">

<h3 class="mb-3">Profile</h3>

<p>Welcome! uh.., <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>?</p>

<a class="btn btn-danger w-100 mt-3" href="profile.php?action=logout">Logout</a>

</div>
</body>
</html>