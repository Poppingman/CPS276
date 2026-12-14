<?php
require_once "includes/security.php";
$path = "index.php?page=login";
$page = $_GET["page"] ?? "";
checkSecurity($page);

if ($page === "login") {
  require_once "views/loginForm.php";
  $content = init();
} else if ($page === "addContact") {
  require_once "views/addContactForm.php";
  $content = init();
} else if ($page === "updateDeleteContacts") {
  require_once "views/updateDeleteContacts.php";
  $content = init();
} else if ($page === "addAdmin") {
  require_once "views/addAdminForm.php";
  $content = init();
} else if ($page === "updateDeleteAdmins") {
  require_once "views/updateDeleteAdmins.php";
  $content = init();
} else if ($page === "welcome") {
  require_once "views/welcome.php";
  $content = init();
} else {
  header("Location: " . $path);
  exit;
}
