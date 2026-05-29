<?php

session_start();

include "config/db.php";

if(!isset($_SESSION['user'])){

header("Location: login.php");

}

$result = $conn->query(
"SELECT users.*, roles.role_name
FROM users
JOIN roles
ON users.role_id = roles.id"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between mb-4">

<h2>User Dashboard</h2>

<a href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>

<table class="table table-bordered table-striped">

<tr>

<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Action</th>

</tr>

<?php

while($row = $result->fetch_assoc()){

?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>

<img src="assets/uploads/<?php echo $row['profile_pic']; ?>"
width="60"
height="60">

</td>

<td>
<?php echo $row['name']; ?>
</td>

<td>
<?php echo $row['email']; ?>
</td>

<td>
<?php echo $row['role_name']; ?>
</td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a href="delete.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete User?')">

Delete

</a>

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>
</html>