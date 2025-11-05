<?php
include('../template/connectDatabase.php');
$type = $_POST['type'];
$sql = "INSERT INTO gender (name) VALUE ('$type')";
$query = mysqli_query($conn, $sql);
if ($query) {
    header('Location:../gender.php');
};
