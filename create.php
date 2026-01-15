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
    <h2>Basic Table</h2>
    <a href="insertForm.php" class="btn btn-sm btn-success">Add new record</a>
    <table class="table">
        <thead>
            <tr>
                <th>Firstname</th>
                <th>Lastname</th>
                <th>Email</th>
                <th>Registration Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <?php 
            $sql = 'SELECT * FROM students';
            $students = $pdo->query($sql);
        ?>
        <tbody>
            <?php foreach($students as $student): ?>
            <tr>
                <td><?= $student['first_name']?></td>
                <td><?= $student['last_name']?></td>
                <td><?= $student['email']?></td>
                <td><?= $student['registration_date']?></td>
                <td>
                    <a href="editForm.php?student_id=<?= $student['id']?>" class="btn btn-sm btn-success">Edit</a>
                    <a href="function.php?delete_record=<?= $student['id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                </td>
            </tr>
            <?php endforeach;?>
        </tbody>
    </table>
</div>

</body>
</html>