<?php
include "db.php";

$message = "";
$type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $role = $_POST['role'];

    if ($password != $confirm) {
        $message = "Passwords do not match!";
        $type = "error";
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, address, password, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $fullname, $email, $phone, $address, $hashed_password, $role);

        if ($stmt->execute()) {
            $message = "Registration successful! Please login.";
            $type = "success";
        } else {
            $message = "Email already exists!";
            $type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<div class="card" style="max-width:500px;margin:auto;">

<h2>Register</h2>

<?php if ($message != "") { ?>
    <div class="alert-<?php echo $type; ?>">
        <?php echo $message; ?>
    </div>
<?php } ?>

<form method="POST">

<input type="text" name="fullname" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="tel" name="phone" placeholder="Phone">
<textarea name="address" placeholder="Address"></textarea>

<input type="password" name="password" placeholder="Password" required>
<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<select name="role" required>
    <option value="">Select Role</option>
    <option value="user">User</option>
    <option value="admin">Admin</option>
</select>

<button type="submit" class="btn btn-primary">Register</button>

</form>

<p>Already have account? <a href="login.php">Login</a></p>

</div>
</div>

</body>
</html>