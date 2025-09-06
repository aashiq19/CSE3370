<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSE 370</title>
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body>
    <!-- import navbar!!! -->
    <?php require_once "_navBar.php" ?>

    <div class="container mt-3">
        <form action="login-action.php" method="POST">
            <div class="form-group">
                <label for="email">Email adress</label>
                <!-- Email adress -->
                <input class="form-control" type="email" name="hEmail" placeholder="Enter email" required>
            </div>
            <div class="form-group">
                <label for="pass">Password</label>
                <!-- Password -->
                <input class="form-control" type="password" name="hPass" placeholder="Enter password" required>
            </div>

            <!-- <button class="btn btn-primary btn-lg" type="submit">Submit</button> -->
            <button class="btn btn-primary btn-block" type="submit">Log in</button>
            <!-- <input class="btn btn-primary btn-block" type="submit" value="Log in"> -->
        </form>

    </div>
</body>

</html>