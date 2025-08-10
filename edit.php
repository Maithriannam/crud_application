<?php
session_start();
include 'config.php';
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $stmt = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
    $stmt->bind_param("ssi", $title, $content, $id);
    $stmt->execute();
    header('Location: index.php');
    exit();
}
$post = $conn->query("SELECT * FROM posts WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
<h2>Edit Post</h2>
<form method="POST">
    <input type="text" name="title" value="<?php echo $post['title']; ?>" class="form-control my-2" required>
    <textarea name="content" class="form-control my-2" required><?php echo $post['content']; ?></textarea>
    <button class="btn btn-warning">Update</button>
</form>
</body>
</html>