<?php
include('../includes/db.php');  // Database connection
session_start();

if (isset($_POST['register'])) {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password
    $role = 'user'; // Default role for users

    // Check if the email already exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "<script>alert('Email is already registered!');</script>";
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$email, $password, $role]);

        // Log the user in after successful registration
        $_SESSION['user_id'] = $conn->lastInsertId();
        header("Location: ../index.php"); // Redirect to the homepage
        exit();
    }
}
?>
<?php
// SHOW ERRORS (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB CONNECTION
include("../includes/db.php");

// VARIABLES
$error_message = "";
$success_message = "";

// FORM SUBMIT
if (isset($_POST['register'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email === "" || $password === "") {
        $error_message = "All fields are required";
    } else {

        // CHECK EMAIL EXISTS
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error_message = "Email already registered";
        } else {

            // HASH PASSWORD
            $password = password_hash($password, PASSWORD_DEFAULT);

            // INSERT USER
            $sql = "INSERT INTO users (email, password)
                    VALUES ('$email', '$password')";

            if (mysqli_query($conn, $sql)) {
                $success_message = "Registration successful!";
            } else {
                $error_message = "Database error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<style>
body {
    font-family: Arial;
    background: #f4f4f9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.register-container {
    background: #fff;
    padding: 30px;
    width: 350px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
input, button {
    width: 100%;
    padding: 10px;
    margin-bottom: 12px;
}
button {
    background: #28a745;
    color: #fff;
    border: none;
    cursor: pointer;
}
.error {
    color: red;
}
.success {
    color: green;
}
</style>
</head>
<body>

<div class="register-container">
    <h2>Register</h2>

    <?php if ($error_message): ?>
        <p class="error"><?= $error_message ?></p>
    <?php endif; ?>

    <?php if ($success_message): ?>
        <p class="success"><?= $success_message ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>
</div>

</body>
</html>
