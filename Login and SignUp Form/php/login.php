<?php
session_start();

if (isset($_POST["username"]) &&
    isset($_POST["password"])) {

    include "../db.conn.php";

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (empty($username)) {
        $em = "User name is required!";
        header("Location:../login.php?error=" . urldecode($em));
        exit();

    } else if (empty($password)) {
        $em = "Password is required!";
        header("Location:../login.php?error=" . urldecode($em));
        exit();

    } else {

        $sql = "SELECT id, username, email, password FROM users WHERE username = ? LIMIT 1";

        $stmt = $conn->prepare($sql);

        $stmt->bindParam(1, $username, PDO::PARAM_STR);

        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $failedMsg = "Incorrect username & password!";

        if ($user && password_verify($password, $user["password"])) {

            $_SESSION["username"] = $user["username"];
            $_SESSION["id"] = $user["id"];

            $msg = "Login successful!";
            header("Location:../home.php?msg=" . urldecode($msg));
            exit();

        } else {
            header("Location:../login.php?error=" . urlencode($failedMsg));
            exit();
        }
    }

} else {
    $em = "invalid request!";
    header("Location:../login.php?error=" . urldecode($em));
    exit();
}