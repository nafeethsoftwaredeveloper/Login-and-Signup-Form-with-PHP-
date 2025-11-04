<?php
    session_start();
    if (isset($_SESSION["id"]) &&
        isset($_SESSION["username"])) {
    ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Boostrap-cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- CSS -->
    <link rel="stylesheet" href="./css/style.css">

    <!-- Title -->
    <title>Dashboard Form </title>
</head>

<body>

    <div class="container login-box d-flex justify-content-center align-items-center ">

        <form action="./php/login.php" method="post">
            <h3 class="mb-3 text-center">Dashboard page</h3>

            <p>Welcome to Hello,
                <span class="text-primary fw-bold"><?php echo $_SESSION["username"] ?></span>
            </p>

            <a href="logout.php" class="btn btn-warning d-flex justify-content-center align-items-center mt-5 ">
                Logout</a>


        </form>
    </div>

    <!-- Boostrap-js-cdn -->
    <script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
</body>

</html>

<?php

    } else {
        header("Location: ./login.php");
        exit;
}
?>