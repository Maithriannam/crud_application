<?php
include 'db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $password_raw = $_POST['password'] ?? '';
    $role = trim($_POST['role'] ?? '');

    if ($name === '' || $password_raw === '') {
        $message = "Please provide name and password.";
    } else {
        // Check duplicate
        $stmt = $conn->prepare("SELECT id FROM users WHERE name = ?");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $message = "Name already exists.";
            $stmt->close();
        } else {
            $stmt->close();
            $hash = password_hash($password_raw, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (name, password, role) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $name, $hash, $role);
            if ($ins->execute()) {
                header("Location: index.php?success=User+added");
                exit;
            } else {
                $message = "Error inserting user.";
            }
            $ins->close();
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white"><h5 class="mb-0">Add User</h5></div>
    <div class="card-body">
      <?php if($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>
      <form method="post">
        <input name="name" class="form-control mb-2" placeholder="Name" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        <input name="role" class="form-control mb-2" placeholder="Role (optional)">
        <div class="d-flex justify-content-between">
          <a href="index.php" class="btn btn-secondary">Cancel</a>
          <button class="btn btn-success" type="submit">Add User</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
