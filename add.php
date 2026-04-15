<?php
$file = "students.xml";
$xml = simplexml_load_file($file);

$new = $xml->addChild("student");
$new->addChild("id", time());
$new->addChild("name", $_POST['name']);
$new->addChild("age", $_POST['age']);
$new->addChild("course", $_POST['course']);

$xml->asXML($file);

header("Location: view.php");
?>