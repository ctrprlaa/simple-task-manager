<?php 
require 'function.php';

// Total tugas
$totalTugas = count(query("SELECT * FROM task"));

// Total tugas yang selesai
$totalSelesai = count(query("SELECT * FROM task WHERE status='Complete'"));

//tambah tugas

if(isset($_POST["submit"])){
    if(tambah($_POST) > 0){
        echo "<script>
        alert ('Task Added Successfully');
        document.location.href = 'index.php';
        </script>";
    } else {
        echo "<script>
        alert ('Task Failed to Add');
        document.location.href = 'index.php';
        </script>";
    }
}

// konfigurasi pagination
$jumlahdataperhalaman = 10;
$totaldata = count(query("SELECT * FROM task"));
$jumlahhalaman = ceil($totaldata / $jumlahdataperhalaman);

$halamanaktif = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;
$awaldata = ($halamanaktif - 1) * $jumlahdataperhalaman;

$task = query("SELECT * FROM task ORDER BY id ASC LIMIT $awaldata, $jumlahdataperhalaman");

// ubah status dari checkbox
if (isset($_POST['toggle_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'] === 'Complete' ? 'Incomplete' : 'Complete';
    mysqli_query($db, "UPDATE task SET status='$status' WHERE id=$id");
    header("Location: index.php?halaman=$halamanaktif");
    exit;
}

//sorting atau pencarian prioritas dan tugas
$orderBy = "id ASC"; // default

if (isset($_GET['sort'])) {
    if ($_GET['sort'] == 'priority') {
        $orderBy = "FIELD(priority, 'High', 'Medium', 'Low') ASC";
    } 
    else if ($_GET['sort'] == 'status') {
$orderBy = "FIELD(status, 'Complete', 'Incomplete') DESC";
    } 
    else if ($_GET['sort'] == 'created') {
        $orderBy = "created DESC"; // terbaru di atas
    }
}

$task = query("SELECT * FROM task ORDER BY $orderBy LIMIT $awaldata, $jumlahdataperhalaman");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Task Manager</title>
  <link rel="stylesheet" href="style.css">
</head>

<body> 
    <!-- JUDUL -->
  <div class="headerr">
    <h1>My Task Manager</h1>
    <p>Don't forget to complete all your tasks today one by one!</p>
  </div>

      <!-- TOMBOL ADD
  <div class="task-links">
    <a href="tambah.php" class="add-link">Add Tasks</a>
  </div> -->

    <!--<div class="task">
</div>-->

<div class="task-list">

    <!-- TAMBAH TUGAS -->
<form method="post">
    <div class="label-add">
        <label for="title">Title</label>
        <input type="text" name="title" id="title" placeholder="Add a new task..." required>
    </div>

    <div class="label-add">
        <label for="priority">Priority</label>
        <select name="priority" id="priority" required>
            <option value="High">High</option>           
            <option value="Medium">Medium</option>
            <option value="Low">Low</option>
        </select>
    </div>

    <button class="btn" type="submit" name="submit">Add Task</button>
</form>

    <!-- PENCARIAN PRIORITAS DAN WAKTU BUAT -->
    <form method="get" style="text-align: right; margin-bottom: 10px;">
        <label for="sort">Sort: </label>
<select name="sort" id="sort" onchange="this.form.submit()">
    <option value="">-- Choose --</option>
    <option value="priority" <?= (isset($_GET['sort']) && $_GET['sort'] == 'priority') ? 'selected' : '' ?>>Priority</option>
    <option value="status" <?= (isset($_GET['sort']) && $_GET['sort'] == 'status') ? 'selected' : '' ?>>Status</option>
    <option value="created" <?= (isset($_GET['sort']) && $_GET['sort'] == 'created') ? 'selected' : '' ?>>Created Date</option>
</select>

    <div class="task-summary" style="text-align:left; margin: bottom 10px;">
    <p><strong><?= $totalSelesai; ?> </strong> of <strong> <?= $totalTugas; ?> Complete </strong></p> 

        <!-- TAMPILAN TABEL -->
    <table>
    <thead>
        <tr>
        <th>No</th>
        <th>Title</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Created</th>
        <th>Action</th>
        </tr>
    </thead>

        <!-- DATA TABEL -->
    <tbody>
        <?php $no = $awaldata + 1; ?>
        <?php foreach($task as $row): ?>
        <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($row["title"]); ?></td>
        <td><?= htmlspecialchars($row["priority"]); ?></td>
        <td>
            <form action="" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= $row['id']; ?>">
            <input type="hidden" name="status" value="<?= $row['status']; ?>">
            <input type="checkbox" name="toggle_status" onChange="this.form.submit()" <?= ($row['status'] == 'Complete') ? 'checked' : ''; ?>>
            <?= ($row['status'] == 'Complete') 
                    ? '<span style="color:green; font-weight:bold;">Complete</span>' 
                    : '<span style="color:#888;">Incomplete</span>'; ?>
            </form>
        </td>
        <td><?= htmlspecialchars($row["created"]); ?></td>
        <td>
            <a href="ubah.php?id=<?= $row["id"]; ?>">Edit</a> |
            <a href="hapus.php?id=<?= $row["id"]; ?>" onclick="return confirm('are you sure you want to delete it?');">Delete</a>
        </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    </table>
  </div>

    <!-- HALAMAN -->
    <div class="pagination">
    <?php for($i = 1; $i <= $jumlahhalaman; $i++): ?>
    <?php if($i == $halamanaktif): ?>
        <a href="?halaman=<?= $i; ?>" class="active"><?= $i; ?></a>
    <?php else: ?>
        <a href="?halaman=<?= $i; ?>"><?= $i; ?></a>
    <?php endif; ?>
    <?php endfor; ?>
</div>

</body>
</html>
