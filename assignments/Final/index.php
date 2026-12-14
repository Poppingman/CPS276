<?php
require_once "routes/router.php";
require_once "includes/navigation.php";

if ($page === "login") {
    $nav = "";
}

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
        

     <?php
      echo $nav;
      echo $content;
    ?>




    </div>
</body>
</html>