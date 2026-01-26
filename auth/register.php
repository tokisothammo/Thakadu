<?php
session_start();
require_once 'includes/db_thakadu.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'customer';

    if (!$name || !$email || !$password) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (empty($errors)) {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
            if ($stmt->execute([$name,$email,$hash,$role])) {
                $_SESSION['success'] = "Registration successful. You can now login.";
                header("Location: login.php");
                exit;
            } else {
                $errors[] = "Failed to register user.";
            }
        }
    }
}
?>

<!-- HTML -->
<!DOCTYPE html>
<html>
<head>
    <title>Register - Thakadu</title>
</head>
<body>
<h2>Register</h2>
<?php if($errors) { foreach($errors as $e) echo "<p style='color:red;'>$e</p>"; } ?>
<form method="post">
    <input type="text" name="name" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <select name="role">
        <option value="customer">Customer</option>
        <option value="staff">Staff</option>
        <option value="admin">Admin</option>
    </select><br>
    <button type="submit">Register</button>
</form>
<a href="login.php">Login</a>
</body>
</html>
