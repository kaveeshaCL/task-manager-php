<?php
include "db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Basic check to see if username already exists (optional but good practice)
    $check_sql = "SELECT id FROM users WHERE username = '$username'";
    $check_result = $conn->query($check_sql);

    if ($check_result && $check_result->num_rows > 0) {
        $error = "Username already exists. Please choose another one.";
    } else {
        $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

        if ($conn->query($sql)) {
            $success = "Account created successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TaskApp</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>

    <div class="auth-container">
        <div class="auth-card">
            <h2>Create Account</h2>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
                <div style="text-align: center; margin-bottom: 20px;">
                    <a href="login.php" class="btn-secondary">Go to Login</a>
                </div>
            <?php elseif (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if (empty($success)): // Hide form if successfully registered ?>
                <form method="POST">
                    <div class="input-group">
                        <input name="username" placeholder="Username" required autocomplete="username">
                    </div>
                    <div class="input-group">
                        <input name="password" placeholder="Password" type="password" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn">Register</button>
                </form>
            <?php endif; ?>

            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>

    <script src="auth.js"></script>
</body>
</html>
