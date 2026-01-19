<?php
$con=mysqli_connect("localhost","root","","plant-ecommerce");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
