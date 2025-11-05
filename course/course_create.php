<?php
include('../template/connectDatabase.php');
$title = $_POST['title'];
$fees = $_POST['fees'];
$content = $_POST['content'];
$sql = "INSERT INTO course(title,fees,content) VALUE ('$title','$fees','$content')";
$query = mysqli_query($connect,$sql);
if ($query) {
   header("Location:../courses.php");
};

