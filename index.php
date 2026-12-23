<?php
require 'connect.php';

?>
<!DOCTYPE html>
<html>
<body>

<h1>ExamBooks</h1>
<div class="Card">
  <h2>Title:And Then There Were None</h2>
  <p>Pages:250</p>
</div>

<form action="/add.php">
  Title: <input type="text" name="fname">
  Pages: <input type="number">

  <button type="submit">Submit</button>
</form>
</body>
</html>