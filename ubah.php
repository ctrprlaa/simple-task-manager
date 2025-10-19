<?php 
require 'function.php';

$id = $_GET["id"];
$task = query("SELECT * FROM task WHERE id = $id")[0];

if(isset($_POST["submit"])){
    if(ubah($_POST) > 0){
        echo"<script>
        alert('Task Updated Successfully!');
        document.location.href = 'index.php';
        </script>";
    } else {
        echo"<script>
        alert('Failed to Update Task!');
        document.location.href = 'index.php';
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
    .back {
  position: absolute;
  top: 130px;
  left: 350px;
}

.back a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 35px;
  height: 35px;
  background-color: #6200ee;
  color: white;
  text-decoration: none;
  font-weight: bold;
  border-radius: 50%; /* bikin lingkaran */
  transition: 0.3s;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.back a:hover {
  background-color: #3700b3;
}

</style>
<body>
        <!-- JUDUL -->
<div class="container">
    <h2>Edit Task</h2>
</div>

<div class="back">
    <a href="index.php">X</a>
</div>

    <!-- DATA UBAH -->
<div class="task">
<form method="post">
    <input type="hidden" name="id" value="<?= $task['id']; ?>">

    <div class="label-add">
        <label for="title">Title</label>
        <input type="text" name="title" id="title" required value="<?= htmlspecialchars($task['title']) ?>">
    </div>

    <div class="label-add">
        <label for="priority">Priority</label>
        <select name="priority" id="priority" required>
            <option value="High" <?= ($task['priority'] == 'High') ? "selected" : "" ?>>High</option>
            <option value="Medium" <?= ($task['priority'] == 'Medium') ? "selected" : "" ?>>Medium</option>
            <option value="Low" <?= ($task['priority'] == 'Low') ? "selected" : "" ?>>Low</option>
        </select>
    </div>

    <center><button class="btn" type="submit" name="submit">Update Task</button></center>
</form>
</div>
</body>
</html>
