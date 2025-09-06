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
        <form action="signup-action.php" method="POST">
            <div class="form-group">
                <label for="name">Name</label>
                <input class="form-control" type="text" name="iName" placeholder="Enter name" required>
            </div>
            <div class="form-group">
                <label for="email">Email adress</label>
                <input class="form-control" type="email" name="iEmail" placeholder="Enter email" required>
            </div>
            <div class="form-group">
                <label for="pass">Password</label>
                <input class="form-control" type="password" name="iPass" placeholder="Enter password" required>
            </div>
            <div class="form-group">
                <label for="cpass">Confirm Password</label>
                <input class="form-control" type="password" name="iCpass" placeholder="Confirm password" required>
            </div>
            <div class="form-group">
                <select class="form-control" name="role" required>
                    <option value="">Select your role</option>
                    <option value="Student">Student</option>
                    <option value="Faculty">Faculty</option>
                    <option value="Staff'">Staff</option>
                </select>
            </div>
            <!-- <button class="btn btn-primary btn-lg" type="submit">Submit</button> -->
            <button class="btn btn-primary btn-block" type="submit" name="SignupSubmit">Sign Up</button>
        </form>

    </div>

    <!-- 
    echo "<script>alert('Your password is not matching');</script>"
    <script>alert('This email is already in use');</script> -->
</body>

</html>