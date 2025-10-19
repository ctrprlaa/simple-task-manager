<?php
require 'function.php';
$id = $_GET['id'];

if (hapus($id) >0 ) {
    echo "<script>
    alert ('Task deleted successfully!');
    document.location.href = 'index.php';
    </script>
    ";
} else {
    echo "<script>
    alert ('Task failed to delete!');
    document.location.href = 'index.php';
    </script>
    ";
}
?>
