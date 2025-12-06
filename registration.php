<?php
$name = $email = $password = $confirm_password = "";
$nameErr = $emailErr = $passwordErr = $confirmErr = "";
$successMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get values
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Validation
    if (empty($name)) {
        $nameErr = "Name is required.";
    }

    if (empty($email)) {
        $emailErr = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format.";
    }

    if (empty($password)) {
        $passwordErr = "Password is required.";
    } elseif (strlen($password) < 6) {
        $passwordErr = "Password must be at least 6 characters.";
    }

    if (empty($confirm_password)) {
        $confirmErr = "Please confirm your password.";
    } elseif ($password !== $confirm_password) {
        $confirmErr = "Passwords do not match.";
    }

    // If no errors → Save
    if ($nameErr == "" && $emailErr == "" && $passwordErr == "" && $confirmErr == "") {

        // Read JSON file
        $jsonData = file_get_contents("users.json");
        $users = json_decode($jsonData, true);

        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Create user array
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashed
        ];

        // Add user
        $users[] = $newUser;

        // Write JSON
        file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT));

        $successMsg = "Registration successful!";

        // Reset form fields
        $name = "";
        $email = "";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
</head>
<body>

<h2>User Registration</h2>

<?php if ($successMsg): ?>
    <p style="color: green;"><?= $successMsg ?></p>
<?php endif; ?>

<form method="POST" action="">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?= $name ?>"><br>
    <span style="color:red;"><?= $nameErr ?></span><br><br>

    <label>Email:</label><br>
    <input type="text" name="email" value="<?= $email ?>"><br>
    <span style="color:red;"><?= $emailErr ?></span><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br>
    <span style="color:red;"><?= $passwordErr ?></span><br><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="confirm_password"><br>
    <span style="color:red;"><?= $confirmErr ?></span><br><br>

    <button type="submit">Register</button>
</form>

</body>
</html>
