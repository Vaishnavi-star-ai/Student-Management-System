<?php
$id = $_POST['id'];
$xml = simplexml_load_file("students.xml");

foreach($xml->student as $s){
    if($s->id == $id){
        $s->name = $_POST['name'];
        $s->age = $_POST['age'];
        $s->course = $_POST['course'];
    }
}

$xml->asXML("students.xml");

header("Location: view.php");
?>