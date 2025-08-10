<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
require_once "config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
            <div>
                <a href="create.php" class="btn btn-success me-2">Create New Post</a>
                <a href="logout.php" class="btn btn-danger">Sign Out</a>
            </div>
        </div>

        <?php
        $sql = "SELECT id, title, content, created_at FROM posts ORDER BY created_at DESC";
        if($result = mysqli_query($link, $sql)){
            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_array($result)){
                    echo "<div class='card mb-4'>";
                    echo "<div class='card-body'>";
                    echo "<h2 class='card-title'>" . htmlspecialchars($row['title']) . "</h2>";
                    echo "<p class='card-text'>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
                    echo "<p class='card-text'><small class='text-muted'>Posted on " . $row['created_at'] . "</small></p>";
                    echo "<a href='update.php?id=" . $row['id'] . "' class='btn btn-warning me-2'>Edit</a>";
                    echo "<a href='delete.php?id=" . $row['id'] . "' class='btn btn-danger'>Delete</a>";
                    echo "</div>";
                    echo "</div>";
                }
                mysqli_free_result($result);
            } else{
                echo "<p class='alert alert-info'>No posts were found.</p>";
            }
        } else{
            echo "<p class='alert alert-danger'>ERROR: Could not execute $sql. " . mysqli_error($link) . "</p>";
        }
        mysqli_close($link);
        ?>
    </div>
</body>
</html>