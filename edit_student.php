<?php
include "db.php";

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();
?>

<h2>Edit Student</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

Name <br>
<input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

Email <br>
<input type="text" name="email" value="<?php echo $row['email']; ?>"><br><br>

Phone <br>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br><br>

Course <br>
<input type="text" name="course" value="<?php echo $row['course']; ?>"><br><br>

<button type="submit">Update</button>

</form>