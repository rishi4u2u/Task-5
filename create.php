
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $imageName = null;

    if (empty($title) || empty($content)) {
        $error = "Title and content are required.";
    } else {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['image']['tmp_name'];
            $originalName = basename($_FILES['image']['name']);
            $imageName = uniqid() . "_" . $originalName;
            move_uploaded_file($tmpName, "uploads/" . $imageName);
        }

        $stmt = $pdo->prepare("INSERT INTO posts (user_id, title, content, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $title, $content, $imageName]);
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <script>
        function validatePost() {
            const t = document.forms["postForm"]["title"].value.trim();
            const c = document.forms["postForm"]["content"].value.trim();
            if (t === "" || c === "") {
                alert("Title and content are required.");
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

    h2 {
        text-align: center;
        color: #4c0070;
        margin-top: 30px;
    }

    form {
        max-width: 500px;
        margin: 40px auto;
        padding: 30px;
        background-color: white;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(128, 0, 128, 0.2);
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #4c0070;
        font-weight: 600;
    }

    input[type="text"],
    input[type="file"],
    textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #d3b3ff;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
    }

    textarea {
        height: 120px;
        resize: vertical;
    }

    button {
        width: 100%;
        padding: 12px;
        background: linear-gradient(to right, #b065ff, #d09eff);
        border: none;
        color: white;
        font-weight: bold;
        border-radius: 8px;
        cursor: pointer;
    }

    button:hover {
        background: linear-gradient(to right, #a04eff, #c98fff);
    }
</style>

</head>
<body>
    <h2>Create Post</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form name="postForm" method="post" enctype="multipart/form-data" onsubmit="return validatePost();">
        Title: <input type="text" name="title"><br><br>
        Content: <textarea name="content"></textarea><br><br>
        Image: <input type="file" name="image"><br><br>
        <button type="submit">Post</button>
    </form>
</body>
</html>
