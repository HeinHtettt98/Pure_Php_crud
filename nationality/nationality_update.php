<?php
include('../template/connectDatabase.php');
$id = $_POST['id'];
$name = $_POST['name'];
$date_of_birth = $_POST['date_of_birth'];
$father_name = $_POST['father_name'];
$height = $_POST['height'];
$ph_number = $_POST['ph_number'];
$idNumber = $_POST['idNumber'];
$sql = "UPDATE nationality SET name='$name',date_of_birth='$date_of_birth',father_name='$father_name',height='$height',ph_number='$ph_number',idNumber='$idNumber' WHERE id=$id";
$query = mysqli_query($connect,$sql);
if ($query) {
   header('Location:../nationality.php');
};

echo "something wronge";
