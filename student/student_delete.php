<?php
$connect = $conn = mysqli_connect('localhost', 'root', '', 'me_school');
if (!$conn) {
    die(mysqli_connect_errno());
};
$rowId = $_GET['row-id'];
$sql = "DELETE FROM students WHERE id=$rowId";
$query = mysqli_query($conn, $sql);
if ($query) {
    header('Location:../student.php');
};
