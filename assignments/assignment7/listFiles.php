<?php 



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap Example</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>List Files</h1>
        <p><a href="index.php">Add File</a></p>
        <ul>
        <?php include "php/listFilesProc.php"; ?>
        </ul>


    </div>
</body>
</html>