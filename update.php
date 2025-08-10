<?php
include 'db.php';

$message = '';
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT name, role FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($name, $role);
if (!$stmt->fetch()) {
    $stmt->close();
    header("Location: index.php?error=User+not+found");
    exit;
}
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_name = trim($_POST['name'] ?? '');
    $new_role = $_POST['role'] ?? '';
    $password_raw = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($new_name === '') {
        $message = "Name cannot be empty.";
    } elseif ($password_raw !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE name = ? AND id != ?");
        $stmt->bind_param("si", $new_name, $id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $message = "Name already taken by another user.";
            $stmt->close();
        } else {
            $stmt->close();

            if ($password_raw !== '') {
                $hash = password_hash($password_raw, PASSWORD_DEFAULT);
                $upd = $conn->prepare("UPDATE users SET name = ?, password = ?, role = ? WHERE id = ?");
                $upd->bind_param("sssi", $new_name, $hash, $new_role, $id);
            } else {
                $upd = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE id = ?");
                $upd->bind_param("ssi", $new_name, $new_role, $id);
            }

            if ($upd->execute()) {
                $upd->close();
                header("Location: index.php?success=User+updated");
                exit;
            } else {
                $message = "Error updating user.";
                $upd->close();
            }
        }
    }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .password-toggle {
      cursor: pointer;
      position: absolute;
      right: 15px;
      top: 10px;
      color: #6c757d;
    }
    .position-relative {
      position: relative;
    }
  </style>
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow-sm mx-auto" style="max-width: 500px;">
    <div class="card-header bg-primary text-white"><h5 class="mb-0">Edit User</h5></div>
    <div class="card-body">
      <?php if ($message): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?= htmlspecialchars($message) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>
      <form method="post" novalidate>
        <input name="name" class="form-control mb-3" placeholder="Name" required value="<?= htmlspecialchars($_POST['name'] ?? $name) ?>">

        <div class="position-relative">
          <input type="password" name="password" class="form-control mb-3" placeholder="New Password (leave blank to keep current)" id="password">
          <span class="password-toggle" onclick="togglePassword('password')">&#128065;</span>
        </div>

        <div class="position-relative">
          <input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm Password" id="confirm_password">
          <span class="password-toggle" onclick="togglePassword('confirm_password')">&#128065;</span>
        </div>

        <select name="role" class="form-control mb-3">
          <option value="">Select Role (optional)</option>
          <option value="admin" <?= (($_POST['role'] ?? $role) === 'admin') ? 'selected' : '' ?>>Admin</option>
          <option value="teacher" <?= (($_POST['role'] ?? $role) === 'teacher') ? 'selected' : '' ?>>Teacher</option>
          <option value="student" <?= (($_POST['role'] ?? $role) === 'student') ? 'selected' : '' ?>>Student</option>
        </select>

        <div class="d-flex justify-content-between">
          <a href="index.php" class="btn btn-secondary">Cancel</a>
          <button class="btn btn-primary" type="submit">Update User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function togglePassword(id) {
    const input = document.getElementById(id);
    input.type = input.type === "password" ? "text" : "password";
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
