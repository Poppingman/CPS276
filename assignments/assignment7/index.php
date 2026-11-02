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
        <h1>File Upload</h1>
        <p><a href="listFiles.php">Show File List</a></p>
        <?php 

        if (isset($_GET["message"])) {
             echo "<p>" . htmlspecialchars($_GET["message"]) . "</p>";
        }
        ?>

        <form action="php/fileUploadProc.php" method="POST" enctype="multipart/form-data">

        <label for="fileName">File Name</label>
        <input type="text" name="fileName" id="fileName" class="form-control">
        <br>
        

        <input type="file" name="pdf" id="pdf" accept=".pdf,application/pdf">

        <br><br>

        <button type="submit" class="btn btn-primary">Upload File</button>



        </form>



    </div>
</body>
</html>