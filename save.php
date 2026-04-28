<?php

$conn = mysqli_connect("localhost","root","","studentdb");

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];

$sql = "INSERT INTO students(name,email,course) 
VALUES('$name','$email','$course')";

mysqli_query($conn,$sql);

?>

<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>✅ Student Registered</h2>

<p style="text-align:center;">
Data saved successfully!
</p>

<a href="form.html">➕ Add Another Student</a>
<a href="view.php">📋 View Students</a>

</div>

</body>
</html>