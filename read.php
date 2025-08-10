<?php
include 'db.php';
$limit = 10;
$page = isset($_GET['page']) ? max(1,intval($_GET['page'])) : 1;
$offset = ($page-1)*$limit;

$total = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$total_pages = max(1, ceil($total/$limit));

$stmt = $conn->prepare("SELECT id, name, role, created_at FROM users ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii",$limit,$offset);
$stmt->execute();
$res = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>All Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>All Users</h3>
    <a href="index.php" class="btn btn-secondary">Back</a>
  </div>

  <table class="table table-striped table-bordered">
    <thead class="table-dark">
      <tr><th>ID</th><th>Username</th><th>Role</th><th>Created At</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php while($r = $res->fetch_assoc()): ?>
        <tr id="row<?= $r['id'] ?>">
          <td><?= $r['id'] ?></td>
          <td><?= htmlspecialchars($r['username']) ?></td>
          <td><?= htmlspecialchars($r['role']) ?></td>
          <td><?= $r['created_at'] ?></td>
          <td>
            <a href="update.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="delete.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <nav>
    <ul class="pagination">
      <?php for($i=1;$i<=$total_pages;$i++): ?>
        <li class="page-item <?= $i==$page ? 'active':'' ?>"><a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a></li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>
</body>
</html>
