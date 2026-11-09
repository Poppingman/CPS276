<?php
require_once 'classes/Date_time.php';
$dt = new Date_time();
$notes = $dt->checkSubmit();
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

    <h1>Add Note</h1>
    <a href="display_notes.php">Display Notes</a>

        
    <form method="POST">
<br>
<?php echo $notes; ?>
    <label for="dateTime">Date and Time</label>
    <br>
    <input type="datetime-local" id="dateTime" name="dateTime" class="form-control" >
<br>

    <label for="note">Note</label>
    <textarea  rows="15" id="note" name="note" class="form-control" ></textarea>
    <br>
    <button type="submit" class="btn btn-primary" name="addNote">Add Notes</button>


    </form>



    </div>
</body>
</html>