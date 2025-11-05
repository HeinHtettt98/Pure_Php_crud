<?php
include('../template/connectDatabase.php');
$id = $_POST['id'];
$title = $_POST['title'];
$fees = $_POST['fees'];
$content = $_POST['content'];
$sql = "UPDATE course SET title='$title',fees='$fees',content='$content' WHERE id=$id";
$query = mysqli_query($connect,$sql);
if ($query) {
   header('Location:../courses.php');
};

echo "something wronge";
