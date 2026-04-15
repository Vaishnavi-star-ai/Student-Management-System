<?php
$xml = simplexml_load_file("students.xml");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Student List</h1>
</header>

<div class="container">

<div class="card">
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Age</th>
    <th>Course</th>
    <th>Actions</th>
</tr>

<?php foreach($xml->student as $s){ ?>
<tr>
    <td><?= $s->id ?></td>
    <td><?= $s->name ?></td>
    <td><?= $s->age ?></td>
    <td><?= $s->course ?></td>
    <td>
        <a href="edit.php?id=<?= $s->id ?>">Edit</a>
        <a href="delete.php?id=<?= $s->id ?>" class="delete">Delete</a>
    </td>
</tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>