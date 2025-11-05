<?php
$connect = mysqli_connect('localhost', 'root', '', 'me_school');
if (!$connect) {
    die(mysqli_connect_errno());
};
$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$ph_number = $_POST['ph_number'];
$date_of_birth = $_POST['date_of_birth'];
$address = $_POST['address'];
$sql = "UPDATE students SET name='$name',email='$email',ph_number='$ph_number',date_of_birth='$date_of_birth',address='$address' WHERE id=$id";
$query = mysqli_query($connect, $sql);
if ($query) {
    header('Location:../student.php');
};

echo "something wronge";
