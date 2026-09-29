<?php   /* start */
echo "Even Numbers: ";

    for ($i = 0; $i <= 50; $i += 2) {
    echo  " - $i";
}

function createtable($rows, $columns) {
   $table = '<table class="table table-bordered">';
    
}    





/* End */?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Name List</title>
  </head>
  <body>

<br><br>


   <label for="email">Email Adress:
    <input type="text" size="65" id="email" name="email" class="form-control" >
    </label>

    <br><br>

    <label for="Exampletext">Example Text:
    <input type="text" size="65" id="Exampletext" name="Exampletext" class="form-control" >
    </label>

    <br>
            <?php 
                createtable(8.6)
            ?>
   



  </body>
</html>    
