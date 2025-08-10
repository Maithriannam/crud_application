<?php
include 'db.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php?success=User+deleted");
    exit;
}

// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Get total rows
$total = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$total_pages = max(1, ceil($total / $limit));

// Fetch users
$stmt = $conn->prepare("SELECT id, name, role FROM users ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$recent_users = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>CRUD Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">CRUD App</a>
    <div>
      <a href="create.php" class="btn btn-success ms-2">Add User</a>
    </div>
  </div>
</nav>
<div class="container mt-4">
  <?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
  <?php endif; ?>

  <div class="row">
    <div class="col-md-12 mb-3">
      <h5>Recent Users (Page <?= $page ?> / <?= $total_pages ?>)</h5>
      <ul class="list-group">
        <?php while($u = $recent_users->fetch_assoc()): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>
              <strong><?= htmlspecialchars($u['name']) ?></strong>
              <?php if(!empty($u['role'])): ?>
                <span class="badge bg-info ms-2"><?= htmlspecialchars($u['role']) ?></span>
              <?php endif; ?>
            </div>
            <div>
              <a href="update.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <a href="index.php?delete=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete user?')">Delete</a>
            </div>
          </li>
        <?php endwhile; ?>
      </ul>

      <nav class="mt-3">
        <ul class="pagination">
          <?php for($i=1;$i<=$total_pages;$i++): ?>
            <li class="page-item <?= $i==$page ? 'active':'' ?>"><a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a></li>
          <?php endfor; ?>
        </ul>
      </nav>
    </div>
  </div>

  <div class="mt-4">
    <h5>🔍 Search users</h5>
    <input id="searchBox" class="form-control" placeholder="Type name...">
    <div id="searchResults" class="mt-3"></div>
  </div>
</div>

<script>
$(function(){
  $("#searchBox").on("keyup", function(){
    let q = $(this).val();
    if(q.length === 0) { $("#searchResults").html(''); return; }
    $.post("search.php", {query: q}, function(html){
      $("#searchResults").html(html);
    });
  });
});
</script>

</body>
</html>
