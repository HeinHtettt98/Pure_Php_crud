<?php
include('../template/connectDatabase.php');
$rowId = $_GET['row-id'];
echo $rowId;
$sql = "DELETE FROM nationality WHERE id=$rowId";
$query = mysqli_query($connect, $sql);
if ($query) {
    header('Location:../nationality.php');
};
