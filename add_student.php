<?php
include "db.php";

$name = $_POST['name'];
$class = $_POST['class'];
$student_number = $_POST['student_number'];
$email = $_POST['email'];

$sql = "INSERT INTO studenten (name,class,student_number,email)
VALUES (:name,:class,:student_number,:email)";

$query = $conn->prepare($sql);

$query->execute([
'name'=>$name,
'class'=>$class,
'student_number'=>$student_number,
'email'=>$email
]);

header("Location: index.php");
?>