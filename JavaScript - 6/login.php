<?php
require "config.php";

if (isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}

$error = "";
$username = $_COOKIE["last_user"] ?? ""; // cookie: remember last username

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Server-side validation
    if ($username === "" || $password === "") {
        $error = "Username and password are required.";
    } else {
        $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if ($row && password_verify($password, $row["password"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = $username;
            setcookie("last_user", $username, time() + 86400 * 30, "/");
            header("Location: index.php");
            exit();
        }
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="card small">
    <h2>Student Management Login</h2>
    <p class="error" id="loginError"><?= htmlspecialchars($error) ?></p>
    <form id="loginForm" method="post">
      <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars(
          $username,
      ) ?>">
      <input type="password" name="password" placeholder="Password">
      <button type="submit">Login</button>
    </form>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="app.js"></script>
</body>
</html>
