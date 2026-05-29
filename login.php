<?php

session_start();

include "config/db.php";

$message = "";

if(isset($_POST['login'])){

$email = $_POST['email'];

$password = $_POST['password'];

$stmt = $conn->prepare(
"SELECT * FROM users WHERE email=?"
);

$stmt->bind_param("s",$email);

$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0){

$user = $result->fetch_assoc();

if(password_verify(
$password,
$user['password']
)){

$_SESSION['user'] = $user;

header("Location: dashboard.php");

}

else{

$message = "Wrong Password";

}

}

else{

$message = "User Not Found";

}

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container-box">

<h2 class="text-center mb-4">
Login
</h2>

<?php

if($message != ""){

echo "<div class='alert alert-danger'>$message</div>";

}

?>

<form method="POST">

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button name="login"
class="btn btn-success w-100">

Login

</button>

</form>

<p class="mt-3 text-center">

<a href="register.php">
Create Account
</a>

</p>

</div>

</body>
</html>