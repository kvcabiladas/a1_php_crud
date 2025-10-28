<?php

require_once 'student.php';
$student = new Student();

$id = $_GET['id'] ?? null;
if($id) {
    $student->delete($id);
}

header("Location: index.php");



?>