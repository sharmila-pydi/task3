<?php

include "config/db.php";

$id = $_GET['id'];

$result = $conn->query(
"SELECT * FROM users WHERE id=$id"
);

$user = $result->fetch_assoc();

if(isset($_POST['update'])){

$name = $_POST['name'];

$email = $_POST['email'];

$conn->query(
"UPDATE users
SET name='$name',
email='$email'
WHERE id=$id"
);

header("Location: dashboard.php");

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container-box">

<h2 class="text-center mb-4">
Edit User
</h2>

<form method="POST">

<input type="text"
name="name"
class="form-control mb-3"
value="<?php echo $user['name']; ?>"
required>

<input type="email"
name="email"
class="form-control mb-3"
value="<?php echo $user['email']; ?>"
required>

<button name="update"
class="btn btn-primary w-100">

Update

</button>

</form>

</div>

</body>
</html>