<?php
include('../template/connectDatabase.php');
$id = $_POST['id'];
$type = $_POST['type'];
$sql = "UPDATE gender SET name='$type' WHERE id=$id";
$query = mysqli_query($connect,$sql);
if ($query) {
   header('Location:../gender.php');
};

echo "something wrong";
