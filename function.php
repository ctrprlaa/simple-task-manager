<?php
// koneksi db
$db = mysqli_connect("localhost","root","","task_manager");
function query ($query){
    global $db;
    $result = mysqli_query($db, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows [] = $row;
    }
    return $rows;
}
function tambah($POST){
    global $db;
    $title = mysqli_real_escape_string($db, $POST["title"]);
    $priority = mysqli_real_escape_string($db, $POST["priority"]);
    $status = "Incomplete";

    $query = "INSERT INTO task (title, priority, status) 
            VALUES ('$title', '$priority', '$status')";
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}



function hapus ($id){
    global $db;
    mysqli_query($db, "DELETE FROM task WHERE id=$id");
return mysqli_affected_rows($db);
}

function ubah($POST){
    global $db;

    // pastikan id ada
    if (!isset($POST["id"]) || empty($POST["id"])) {
        return 0; // biar gak lanjut kalau id kosong
    }

    $id = intval($POST["id"]); // ubah ke angka
    $title = mysqli_real_escape_string($db, $POST["title"]);
    $priority = mysqli_real_escape_string($db, $POST["priority"]);
    $status = mysqli_real_escape_string($db, $POST["status"]);

    $query = "UPDATE task SET
                title = '$title',
                priority = '$priority',
                status = '$status'
            WHERE id = $id";

    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}


function cari($keyword)
{
    $query = "SELECT * FROM task
                WHERE
                id LIKE '%$keyword%' OR
                title LIKE '%$keyword%' OR
                status LIKE '%$keyword%' OR
                priority LIKE '%$keyword%' 
                
                ";
    return query($query);
}



?>