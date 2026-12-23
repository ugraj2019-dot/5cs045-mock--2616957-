<?php
try {
  $sql = "INSERT INTO exam_books (title, pages) VALUES (:title, :pages)";
  // Prepare the SQL query template
  $stmt = $conn->prepare($sql);
  // Bind parameters
  $stmt->bindParam(':title', $title, PDO::PARAM_STR);
  $stmt->bindParam(':pages', $pages, PDO::PARAM_STR);

$stmt = null;
$conn = null;
?>
<!DOCTYPE html>
<html>
<body>

<form method="POST" action="<?php echo $_SERVER['PHP_SELF'];?>">
  Title: <input type="text" name="fname">
  Pages: <input type="number">
  <input type="submit">
</form>
</body>
</html>