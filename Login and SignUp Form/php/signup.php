<?php

if (isset($_POST['username']) &&
    isset($_POST['email']) &&
    isset($_POST['password'])) {

    include '../db.conn.php';

    $username = trim($_POST['username']);
    $email    = $_POST['email'];
    $password = $_POST['password'];

    if (empty($username)) {
        $em = "User name is required";
        header("Location: ../index.php?error=$em");
        exit();

    } else if (empty($email)) {
        $em = "Email is required";
        header("Location: ../index.php?error=$em");
        exit();

    } else if (empty($password)) {
        $em = "Password is required";
        header("Location: ../index.php?error=$em");
        exit();

    } else {

        $Hashpassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(username,email,password) VALUES (?,?,?)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([$username, $email, $Hashpassword]);

        $resultMsg = "Your account has been created successfully!";

        header("Location: ../index.php?success=" . urldecode($resultMsg));
        exit();

    }

} else {
    header("Location: ../index.php?error=error");
    exit();
}