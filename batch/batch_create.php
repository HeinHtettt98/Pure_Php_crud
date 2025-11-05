<?php
include('../template/connectDatabase.php');
$name = $_POST['name'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$start_date = $_POST['start_date'];
$registration = $_POST['registration'];
$count = $_POST['count'];
$sql = "INSERT INTO batch(name,count,start_time,end_time,start_date,registration) VALUE ('$name','$count','$start_time','$end_time','$start_date','$registration')";
$query = mysqli_query($connect,$sql);
if ($query) {
    header("Location:../batch.php");
}