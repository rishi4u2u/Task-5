
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'db.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username)) {
        $errors[] = "Username is required.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (empty($errors)) {
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            $errors[] = "Username already taken.";
        } else {
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $password_hashed]);
            header("Location: login.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <script>
        function validateForm() {
            const username = document.forms["regForm"]["username"].value.trim();
            const password = document.forms["regForm"]["password"].value;

            if (username === "" || password.length < 6) {
                alert("Username is required and password must be at least 6 characters.");
                return false;
            }
            return true;
        }
    </script>
<style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #f7e1ff, #e7d6ff);
            height: 100vh;
        }

        h1 {
            position: absolute;
            top: 20px;
            left: 30px;
            color: #4c0070;
            font-size: 26px;
        }

        form {
            max-width: 300px;
            margin: 120px auto;
            padding: 30px;
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(128, 0, 128, 0.2);
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #4c0070;
            font-weight: 600;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #d3b3ff;
            border-radius: 8px;
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #b065ff, #d09eff);
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: linear-gradient(to right, #a04eff, #c98fff);
        }
    </style>
</head>
<body>
    <h2>Register</h2>
    <?php if (!empty($errors)) foreach ($errors as $e) echo "<p style='color:red;'>$e</p>"; ?>
    <form name="regForm" method="post" onsubmit="return validateForm();">
        Username: <input type="text" name="username"><br><br>
        Password: <input type="password" name="password"><br><br>
        <button type="submit">Register</button>
    </form>
</body>
</html>
