<?php
require_once "Pdo_methods.php";

class Date_time {

    public function checkSubmit() {

    if (isset($_POST["addNote"])) {

    $date = $_POST["dateTime"] ?? "";
    $note = $_POST["note"] ?? "";

    if ($date == "" || $note == ""){
        return "You need to enter a date, time and note";
    }
        date_default_timezone_set("America/Detroit");

        

        $timestamp = strtotime($date);
        $pdo = new PdoMethods();
        $sql = "INSERT INTO note (date_time, note) VALUES (:date_time, :note)";
        $bindings = [
        [':date_time', $timestamp, 'int'],
        [':note', $note, 'str']];
        $result = $pdo->otherBinded($sql, $bindings);
        if ($result == "noerror") {
             return "Note has been added";}
        else {
            return "There was an error";}

    }//end of if



    //start of getting NOTES
    if (isset($_POST["getNotes"])) {
        $begDate = $_POST["begDate"] ?? "";
        $endDate = $_POST["endDate"] ?? "";


        if ($begDate == "" || $endDate == "") {
            return "No notes found for the date range selected";}

        date_default_timezone_set("America/Detroit");

        $start = strtotime($begDate);
        $end = strtotime($endDate . " +1 day") - 1;


        $pdo = new PdoMethods();
        $sql = "SELECT date_time, note FROM note WHERE date_time BETWEEN :begDate AND :endDate ORDER BY date_time DESC";

        $bindings = [
            [':begDate', $start, 'int'],[':endDate', $end, 'int']

        ];


        $result = $pdo->selectBinded($sql, $bindings);
        if (empty($result)) {
            return "No notes found for the date range selected";}





            $table = "<table class='table table-striped'>";
            $table .= "<tr><th>Date and Time</th><th>Note</th></tr>";


            foreach ($result as $row){
                $date = date("m/d/Y h:i A", $row["date_time"]);

                $table .= "<tr>";
                $table .= "<td>" . $date . "</td>";
                $table .= "<td>" . htmlspecialchars($row["note"]) . "</td>";

                $table .="</tr>";


                
                
            }
$table .= "</table>";
            return $table;

    }//end of main if



    return "";

    }//end of function

}

?>