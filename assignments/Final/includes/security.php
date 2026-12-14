<?php
session_start();

function checkSecurity($page) {

    if ($page == "login") {
        return;
    }

    if (!isset($_SESSION["id"])) {
        header("Location: index.php?page=login");
        exit;
    }
    else if ($_SESSION["status"] != "admin") {
        if ($page == "addAdmin" || $page == "updateDeleteAdmins") {
            header("Location: logout.php");
            exit;
        }
    }
}