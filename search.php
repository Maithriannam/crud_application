<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query'])) {
    $q = trim($_POST['query']);
    if ($q === '') {
        echo '';
        exit;
    }

    $like_q = "%$q%";
    $stmt = $conn->prepare("SELECT id, name, role FROM users WHERE name LIKE ? ORDER BY name LIMIT 10");
    $stmt->bind_param("s", $like_q);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        echo "<div class='alert alert-warning'>No users found.</div>";
    } else {
        echo "<ul class='list-group'>";
        while ($row = $res->fetch_assoc()) {
            echo "<li class='list-group-item d-flex justify-content-between align-items-center'>";
            echo "<a href='update.php?id=" . $row['id'] . "' class='stretched-link text-decoration-none'>" . htmlspecialchars($row['name']) . "</a>";
            if (!empty($row['role'])) {
                echo "<span class='badge bg-info'>" . htmlspecialchars($row['role']) . "</span>";
            }
            echo "</li>";
        }
        echo "</ul>";
    }
    $stmt->close();
}
?>

