<?php

include "config/db.php";

$message = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];

    $email = $_POST['email'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $role = $_POST['role'];

    $image = $_FILES['image']['name'];

    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "assets/uploads/".$image
    );

    $stmt = $conn->prepare(
        "INSERT INTO users(name,email,password,role_id,profile_pic)
         VALUES(?,?,?,?,?)"
    );

    $stmt->bind_param(
        "sssis",
        $name,
        $email,
        $password,
        $role,
        $image
    );

    if($stmt->execute()){

        $message = "Registration Successful";

    }

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container-box">

<h2 class="text-center mb-4">
Register
</h2>

<?php

if($message != ""){

echo "<div class='alert alert-success'>$message</div>";

}

?>

<form method="POST"
enctype="multipart/form-data">

<input type="text"
name="name"
class="form-control mb-3"
placeholder="Name"
required>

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

<select name="role"
class="form-control mb-3">

<option value="1">
Admin
</option>

<option value="2">
User
</option>

</select>

<input type="file"
name="image"
class="form-control mb-3"
required>

<button name="register"
class="btn btn-primary w-100">

Register

</button>

</form>

<p class="mt-3 text-center">

<a href="login.php">
Already have account?
</a>

</p>

</div>

</body>
</html>