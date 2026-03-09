<?php

$conn = mysqli_connect("localhost", "root", "", "apsystem_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}