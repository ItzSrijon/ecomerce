<?php
$c = mysqli_connect("localhost", "root", "", "Ecommerce_Management");
if (!$c) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected OK";