<?php
include("config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
</head>
<style>
            body {
            font-family: Arial, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0px 12px 0px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #6c63ff;
            box-shadow: 0 0 5px rgba(108,99,255,0.5);
        }

        button {
            width: 100%;
            padding: 10px;
            background: #6c63ff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            transition: 0.3s;
        }

        button:hover {
            background: #574fd6;
        }
</style>
<body>
    


<div class="container">

    <h2>Registration</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="text" name="father_name" placeholder="Enter Father Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="register">Register</button>
        <p>If you already have a account <a href="login.php">Login</a></p>
    </form>

</div>


<?php
if (isset($_POST['register'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $father_name = mysqli_real_escape_string($conn, $_POST['father_name']);

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM registered WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        echo "Email already exists!";
    } else {

        $sql = "INSERT INTO registered (name, father_name, email,  password)
                VALUES ('$name', '$father_name', '$email', '$password')";

        if (mysqli_query($conn, $sql)) {
            header("Location: registration.php");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

</body>
</html>