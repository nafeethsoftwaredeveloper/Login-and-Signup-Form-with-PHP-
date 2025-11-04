<?php

$SName   = "localhost";
$UName   = "root";
$Pass    = "";
$db_Name = "auth_db";

try {
    $conn = new PDO("mysql:host=$SName;dbname=$db_Name", $UName, $Pass);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (\Throwable $th) {

    echo "Connection Failed :" . $th->getMessage(), "";
}
