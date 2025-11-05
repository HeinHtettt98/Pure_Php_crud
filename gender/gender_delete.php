<?php
include('../template/connectDatabase.php');
$rowId = $_GET['row-id'];
$sql = "DELETE FROM gender WHERE id=$rowId";
$query = mysqli_query($conn, $sql);
if ($query) {
    header('Location:../gender.php');
};
