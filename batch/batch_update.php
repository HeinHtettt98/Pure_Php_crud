<?php
include('../template/connectDatabase.php');
$id = $_POST['id'];
$name = $_POST['name'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$start_date = $_POST['start_date'];
$registration = $_POST['registration'];
$count = $_POST['count'];
$sql = "UPDATE batch SET name='$name',count='$count',start_time='$start_time',end_time='$end_time',start_date='$start_date',registration='$registration' WHERE id=$id";
$query = mysqli_query($connect,$sql);
if ($query) {
   header('Location:../batch.php');
};

echo "something wronge";
