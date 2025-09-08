<?php
require_once 'student.php';
$student = new student();

 $id = $_GET['id'] ?? null;
   $data = $student ->getById($id);
   
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
     $first_name = $_POST['first_name'];
     $email = $_POST['email'];
     
     if($student ->update($id, $first_name, $email)){
        echo "Student updated successfully.";
        header('Location: index.php');
        } else {
     echo("Failed to update student.");
        }
    }    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPDATE STUDENT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    
</body>
</html>
    <h2>Update Student</h2>
    <form method="POST" action="">
        <label for="first_name">First Name:</label><br>
        <input type="text" id="first_name" name="first_name" value="<?= $data['first_name']; ?>" required><br><br>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?= $data['email']; ?>" required><br><br>
        <input type="submit" value="Update">
    </form>
    <br>
    <a href="index.php">Back to Student List</a>