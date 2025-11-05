<?php
$connect = mysqli_connect('localhost', 'root', '', 'me_school');
if (!$connect) {
    die(mysqli_connect_errno());
};
$name = $_POST['name'];
$email = $_POST['email'];
$date_of_birth = $_POST['date_of_birth'];
$ph_number = $_POST['ph_number'];
$address = $_POST['address'];
echo $address;
$sql = "INSERT INTO students(name,email,date_of_birth,ph_number,address) VALUE ('$name','$email','$date_of_birth','$ph_number','$address')";
$query = mysqli_query($connect,$sql);
if ($query) {
   header("Location:../student.php");
};

