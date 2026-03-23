<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | Task Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body class="login-body">

<form method="POST" action="app/login.php" class="shadow p-4">

<h3 class="display-4">LOGIN</h3>

<?php if (isset($_GET['error'])) { ?>
<div class="alert alert-danger">
<?php echo $_GET['error']; ?>
</div>
<?php } ?>

<?php if (isset($_GET['success'])) { ?>
<div class="alert alert-success">
<?php echo $_GET['success']; ?>
</div>
<?php } ?>

<div class="mb-3">
<label class="form-label">User name</label>
<input type="text" class="form-control" name="user_name" required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" class="form-control" name="password" required>
</div>

<button type="submit" class="btn btn-primary w-100">Login</button>

</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>