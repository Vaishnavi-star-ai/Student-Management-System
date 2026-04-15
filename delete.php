<?php
$id = $_GET['id'];
$xml = simplexml_load_file("students.xml");

for($i=0; $i<count($xml->student); $i++){
    if($xml->student[$i]->id == $id){
        unset($xml->student[$i]);
        break;
    }
}

$xml->asXML("students.xml");

header("Location: view.php");
?>