<?php
session_start();

// Hardcoded username and password
$USERNAME = "admin";
$PASSWORD = "12345";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $USERNAME && $password === $PASSWORD) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login|EAV KIVUMU TSS|2025</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 50px;
    }

    input[type="text"],
    input[type="password"] {
        padding: 10px;
        margin: 5px 0;
        width: 200px;
    }

    input[type="submit"] {
        padding: 10px 20px;
        background-color: #4CAF50;
        color: white;
        border: none;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
    }

    ] fieldset {
        width: 250px;
        padding: 10px;
    }
</style>

<body>
    <h2>Login</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        <fieldset>
            <legend>Personal Information:</legend>
            Username: <input type="text" name="username" required><br><br>
            Password: <input type="password" name="password" required><br><br>
            <input type="submit" name="login" value="Login">
        </fieldset>
    </form>
</body>

</html>