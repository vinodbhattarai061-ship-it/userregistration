<?php
$error = "";
$success = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    }
    elseif (strlen($password) < 6 || !preg_match('/[\W]/', $password)) {
        $error = "Password must be at least 6 characters and include a special character.";
    }
    elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    }
    else {

        $file = __DIR__ . "/users.json";

        if (!file_exists($file)) {
            file_put_contents($file, "[]");
        }

        if (!is_writable($file)) {
            $error = "users.json is not writable (permission denied).";
        } else {

            $jsonData = file_get_contents($file);
            $users = json_decode($jsonData, true);

            if (!is_array($users)) {
                $users = [];
            }

            // Check duplicate email
            foreach ($users as $user) {
                if ($user['email'] === $email) {
                    $error = "Email already registered.";
                    break;
                }
            }

            if ($error === "") {

                $users[] = [
                    "name" => $name,
                    "email" => $email,
                    "password" => password_hash($password, PASSWORD_DEFAULT)
                ];

                $saved = file_put_contents(
                    $file,
                    json_encode($users, JSON_PRETTY_PRINT),
                    LOCK_EX
                );

                if ($saved !== false) {
                    $success = "Registration successful!";
                } else {
                    $error = "File write failed.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body { font-family: Arial; }
        .container { width: 350px; margin: 50px auto; }
        .error { color: red; }
        .success { color: green; }
        input, button { width: 100%; padding: 8px; }
    </style>
</head>
<body>

<div class="container">
    <h2>User Registration</h2>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <?php if ($success) echo "<p class='success'>$success</p>"; ?>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="name">

        <label>Email</label>
        <input type="email" name="email">

        <label>Password</label>
        <input type="password" name="password">

        <label>Confirm Password</label>
        <input type="password" name="confirm_password">

        <button type="submit" name="register">Register</button>
    </form>
</div>

</body>
</html>
