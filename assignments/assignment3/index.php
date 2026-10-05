<?php  

$names = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "processNames.php";
}




?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Name List</title>
  </head>
  <body class="container">


        <form method="POST">
            <h1>Add Names</h1>
            
            <button type="submit" name="add" value="add" class="btn btn-primary">Add Names</button>
            <button type="submit" name="clear" value="clear" class="btn btn-primary">Clear Names</button>
            <br>
            <label for="enterName">Enter Name:</label>
            <input type="text"  id="enterNames" name="enterNames" class="form-control" >
            <br>
            <label for="listOfNames">List of Names:</label>
            <textarea id="listOfNames" name="listOfNames" class="form-control" rows="20"><?php echo $names; ?></textarea>
            <br>
            
            
                

        </form>


 

  


    
  </body>
</html>    
