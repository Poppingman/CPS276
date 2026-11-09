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
        

    <h1>Display Notes</h1>
    <a href="index.php">Add note</a>

    <form method="POST">
<br>

    <label for="begDate">Beginning Date</label>
    <input type="date"  id="begDate" name="begDate" class="form-control">

    <label for="endDate">Ending Date</label>
    <input type="date"  id="endDate" name="endDate" class="form-control">

    <br>
    <button type="submit" class="btn btn-primary" name="getNotes">Get Notes</button>
<br>




    </form>

<br>
    <?php echo $notes; ?>

    </div>
</body>
</html>