<?php
function init(){
    $name = htmlspecialchars($_SESSION["fname"] . " " . $_SESSION["lname"]);
  return <<<HTML
    <h1>Welcome Page</h1>
    <p>Welcome $name</p>
    




    HTML;
}