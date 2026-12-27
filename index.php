<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title !== "" && $content !== "") {
        $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $content);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php");
        exit;
    }
}

$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head><title>ApexPlanet PHP Blog</title></head>
<body>
  <h2>Welcome, <?= htmlspecialchars($_SESSION["username"]) ?>!</h2>
  <p><a href="logout.php">Logout</a></p>

  <h3>Add New Post</h3>
  <form method="post">
    <label>Title:<br><input type="text" name="title" required style="width:300px;"></label><br><br>
    <label>Content:<br><textarea name="content" rows="4" required style="width:300px;"></textarea></label><br><br>
    <button type="submit">Publish Post</button>
  </form>

  <hr>
  <h3>All Blog Posts</h3>
  <?php while ($row = $result->fetch_assoc()): ?>
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
      <h4><?= htmlspecialchars($row["title"]) ?></h4>
      <p><?= nl2br(htmlspecialchars($row["content"])) ?></p>
      <small><?= $row["created_at"] ?></small><br>
      <a href="edit.php?id=<?= $row["id"] ?>">Edit</a> |
      <a href="delete.php?id=<?= $row["id"] ?>" onclick="return confirm('Delete this post?');">Delete</a>
    </div>
  <?php endwhile; ?>
</body>
</html>