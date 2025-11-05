<?php
$connect = mysqli_connect('localhost', 'root', '', 'me_school');
if (!$connect) {
    die(mysqli_connect_errno());
}
//