<?php
include "db.php";

$search = "";

if(isset($_GET['search'])){
$search = $_GET['search'];
}

$query = $conn->prepare("SELECT * FROM studenten 
WHERE name LIKE :search OR class LIKE :search");

$query->execute([
'search'=>"%$search%"
]);

$students = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>

<title>Student Manager</title>

<style>

body{
font-family: Arial;
background:#f5f5f5;
margin:0;
}

header{
display:flex;
justify-content:space-between;
align-items:center;
padding:25px;
background:white;
border-bottom:1px solid #ccc;
}

.logo{
border:1px solid #999;
padding:15px 25px;
font-size:20px;
}

nav a{
border:1px solid #999;
padding:10px 20px;
margin-left:10px;
text-decoration:none;
color:black;
}

.container{
width:85%;
margin:auto;
margin-top:40px;
}

.box{
border:1px solid #ccc;
background:white;
padding:20px;
margin-bottom:30px;
}

.search input{
width:100%;
padding:12px;
border:1px solid #ccc;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th,td{
border:1px solid #ccc;
padding:12px;
text-align:left;
}

th{
background:#eee;
}

.form-row{
display:flex;
gap:20px;
margin-bottom:15px;
}

.form-row input{
flex:1;
padding:10px;
border:1px solid #ccc;
}

button{
border:1px solid #999;
padding:10px 20px;
background:white;
cursor:pointer;
}

footer{
text-align:center;
padding:20px;
border-top:1px solid #ccc;
background:white;
}

</style>

</head>

<body>

<header>

<div class="logo">Student Manager</div>

<nav>
<a href="#">Home</a>
<a href="#add">Add Student</a>
<a href="#">Search</a>
</nav>

</header>

<div class="container">

<div class="box">

<h3>Search Students</h3>

<form class="search">

<input type="text" name="search" placeholder="Search by name or class...">

</form>

</div>


<div class="box">

<h3>Student List</h3>

<table>

<tr>
<th>Name</th>
<th>Class</th>
<th>Student Number</th>
<th>Email</th>
</tr>

<?php foreach($students as $student){ ?>

<tr>

<td><?= $student['name'] ?></td>
<td><?= $student['class'] ?></td>
<td><?= $student['student_number'] ?></td>
<td><?= $student['email'] ?></td>

</tr>

<?php } ?>

</table>

</div>


<div class="box" id="add">

<h3>Add New Student</h3>

<form action="add_student.php" method="POST">

<div class="form-row">

<div style="flex:1;">
<label>Name</label><br>
<input type="text" name="name" placeholder="Enter student name" required>
</div>

<div style="flex:1;">
<label>Class</label><br>
<input type="text" name="class" placeholder="Enter class" required>
</div>

</div>

<div class="form-row">

<div style="flex:1;">
<label>Student Number</label><br>
<input type="text" name="student_number" placeholder="Enter student number" required>
</div>

<div style="flex:1;">
<label>Email</label><br>
<input type="email" name="email" placeholder="Enter email" required>
</div>

</div>

<button type="submit">Submit</button>

</form>

</div>

</div>

<footer>

© 2026 Saranio Wijnaldum. All rights reserved.

</footer>

</body>
</html>