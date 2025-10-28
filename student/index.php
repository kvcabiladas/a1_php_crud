<?php

require_once 'student.php';
$student = new Student();
$students = $student->readAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIEW STUDENT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body class="container mt-4">

    <h2>STUDENT RECORDS</h2>
    <a href="create.php" class="btn btn-success mb-3">Add Student</a>
    <table class="table table-bordered">
        <thead class="table table-fixed table-dark">
            <tr>
               
                <th style="width: 35%;">First Name</th>
                <th style="width: 35%;">Email</th>
                <th style="width: 30%;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($students as $stud): ?>
            <tr>
            
                <td><?=$stud['first_name'];?></td>
                <td><?=$stud['email'];?></td>
                <td>
                    <a href="update.php?id=<?=$stud['id'];?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="delete.php?id=<?=$stud['id'];?>" 
                    class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                </td>
            </tr>
            <?php endforeach;?>
        </tbody>
    </table>
   
    
</body>
</html>