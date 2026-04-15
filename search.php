<?php
$xml = simplexml_load_file("students.xml");
$result = [];

if(isset($_GET['q'])){
    $q = strtolower($_GET['q']);

    foreach($xml->student as $s){
        if(strpos(strtolower($s->name), $q) !== false){
            $result[] = $s;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header><h1>Search Student</h1></header>

<div class="container">

<div class="card">
<form method="GET">
    <input type="text" name="q" placeholder="Search by name">
    <button class="search">Search</button>
</form>
</div>

<div class="card">
<table>
<tr>
    <th>Name</th>
    <th>Age</th>
    <th>Course</th>
</tr>

<?php foreach($result as $s){ ?>
<tr>
    <td><?= $s->name ?></td>
    <td><?= $s->age ?></td>
    <td><?= $s->course ?></td>
</tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>