<?php

$conn = mysqli_connect("localhost","root","","studentdb");

$result = mysqli_query($conn,"SELECT * FROM students");

?>

<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2 style="text-align:center; color:white;">Student List</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
echo "<tr>";
echo "<td>".$row['id']."</td>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['email']."</td>";
echo "<td>".$row['course']."</td>";
echo "</tr>";
}
?>

</table>

<a href="form.html" style="color:white;">Back</a>

</body>
</html>