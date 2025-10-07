<?php
session_start();
include("dbconnection.php");

if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Use filter_input to avoid undefined index warnings
    $rawUsername = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $rawPassword = filter_input(INPUT_POST, 'password');

    if (!$rawUsername || !$rawPassword) {
        $error = "Please provide username and password.";
    } else {
        $username = trim($rawUsername);
        $password = md5(trim($rawPassword)); // keep existing MD5 logic for compatibility

        if (!isset($conn) || $conn === null) {
            $error = "Database connection not established.";
        } else {
            // Prepared statement to avoid SQL injection
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND password = ?");
            if ($stmt) {
                $stmt->bind_param('ss', $username, $password);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows === 1) {
                    $_SESSION['username'] = $username;
                    $_SESSION['last_activity'] = time(); // for timeout tracking
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $error = "Invalid username or password.";
                }

                $stmt->close();
            } else {
                $error = "Failed to prepare statement.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
    <p style="color:red;"><?php echo $error; ?></p>
</div>
</body>
</html>
