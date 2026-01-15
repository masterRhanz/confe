<?php require 'db_con.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Bootstrap Example</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="assets/bootstrap-5.3.3-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="assets/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-3">
    <h2>Update record</h2>
    <?php
        if(isset($_GET['student_id'])) {
           
            $id = $_GET['student_id'];

            $sql = "SELECT * FROM students WHERE id = $id";
            $stmt = $pdo->query($sql);
            $students = $stmt->fetch();

        }
    
    ?>
    <form action="function.php" method="post">

        <input type="hidden" name="student_id" value="<?=$students['id']?>">
        <div class="mb-3 mt-3">
            <label for="firstname" class="form-label">firstname:</label>
            <input type="text" class="form-control" id="firstname" value="<?=$students['first_name'];?>"  placeholder="Enter firstname" name="firstname">
        </div>
        <div class="mb-3">
            <label for="pwd" class="form-label">Last name:</label>
            <input type="text" class="form-control" id="lname" value="<?=$students['last_name'];?>"  placeholder="Enter lastname" name="lastname">
        </div>
        <div class="mb-3 mt-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control" id="email"  value="<?=$students['email'];?>" placeholder="Enter email" name="email">
        </div>
       
        <button type="submit" name="updateStudent" class="btn btn-primary">Submit</button>
    </form>
</div>

</body>
</html>