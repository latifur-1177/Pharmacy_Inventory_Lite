<?php
session_start();
include 'db.php';

// Signup Logic
if (isset($_POST['signup'])) {
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Password secure kora

    $sql = "INSERT INTO users (username, password) VALUES ('$user', '$pass')";
    if ($conn->query($sql)) {
        echo "<script>alert('Account created! Please Login.');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Login Logic
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$user'");
    if ($row = $result->fetch_assoc()) {
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user'] = $user;
            header("Location: index.php"); // Login hole Dashboard-e niye jabe
        } else {
            echo "<script>alert('Wrong Password!');</script>";
        }
    } else {
        echo "<script>alert('User not found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login / Signup</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .auth-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .toggle-link { text-align: center; margin-top: 15px; font-size: 14px; cursor: pointer; color: blue; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div id="login-form">
            <h2>Login</h2>
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
            </form>
            <div class="toggle-link" onclick="toggleForm()">Create an account? Signup</div>
        </div>

        <div id="signup-form" style="display:none;">
            <h2>Signup</h2>
            <form method="POST">
                <input type="text" name="username" placeholder="Choose Username" required>
                <input type="password" name="password" placeholder="Choose Password" required>
                <button type="submit" name="signup" style="background: #27ae60;">Signup</button>
            </form>
            <div class="toggle-link" onclick="toggleForm()">Already have an account? Login</div>
        </div>
    </div>

    <script>
        function toggleForm() {
            var login = document.getElementById('login-form');
            var signup = document.getElementById('signup-form');
            if (login.style.display === "none") {
                login.style.display = "block";
                signup.style.display = "none";
            } else {
                login.style.display = "none";
                signup.style.display = "block";
            }
        }
    </script>
</body>
</html>