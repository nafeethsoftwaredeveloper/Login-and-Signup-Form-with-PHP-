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
    <title>Sign-up Form </title>
</head>

<body>

    <div class="container login-box">
        <?php if (isset($_GET["error"])) {?>
        <div class="alert alert-danger text-center" role="alert">
            <?php echo $_GET["error"] ?>
        </div>
        <?php }?>

        <?php if (isset($_GET["success"])) {?>
        <div class="alert alert-success text-center" role="alert">
            <?php echo $_GET["success"] ?>
        </div>
        <?php }?>
        <form action="./php/signup.php" method="post">
            <h3 class="mb-3">Create Account</h3>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Username</label>
                <input type="text" class="form-control" name="username">
            </div>
            <div class=" mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" name="email">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password">
            </div>

            <button type="submit" class="btn btn-primary">Sign Up</button>
            <a href="./login.php" class="btn btn-primary">Login</a>

        </form>
    </div>

    <!-- Boostrap-js-cdn -->
    <script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
</body>

</html>