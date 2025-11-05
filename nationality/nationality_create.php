<?php
include('../template/connectDatabase.php');
$name = $_POST['name'];
$idNumber = $_POST['idNumber'];
$height = $_POST['height'];
$father_name = $_POST['father_name'];
$ph_number = $_POST['ph_number'];
$date_of_birth = $_POST['date_of_birth'];
$sql = "INSERT INTO nationality(name,idNumber,date_of_birth,ph_number,height,father_name) VALUE ('$name','$idNumber','$date_of_birth','$ph_number','$height','$father_name')";
$query = mysqli_query($connect,$sql);
if ($query) {
   header("Location:../nationality.php");
};

