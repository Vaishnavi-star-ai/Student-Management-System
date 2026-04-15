<?php
$id = $_GET['id'];
$xml = simplexml_load_file("students.xml");

foreach($xml->student as $s){
    if($s->id == $id){
        $name = $s->name;
        $age = $s->age;
        $course = $s->course;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header><h1>Edit Student</h1></header>

<div class="container">
<div class="card">

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="text" name="name" value="<?= $name ?>">
    <input type="text" name="age" value="<?= $age ?>">
    <input type="text" name="course" value="<?= $course ?>">
    <button class="update" type="submit">Update</button>
</form>

</div>
</div>

</body>
</html>