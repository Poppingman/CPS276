<?php
$adminNav = "";
if (isset($_SESSION["status"]) && $_SESSION["status"] == "admin") {
    $adminNav = '
        <li class="nav-item">
          <a class="nav-link" href="index.php?page=addAdmin">Add Admin</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?page=updateDeleteAdmins">Update/Delete Admins</a>
        </li>
    ';
}
$nav = <<<HTML
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#">Modular Website</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item">
          <a class="nav-link" href="index.php?page=addContact">Add Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?page=updateDeleteContacts">Update/Delete Contacts</a>
        </li>

        $adminNav

        <li class="nav-item">
          <a class="nav-link" href="logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </nav>
HTML;
if ($page == "login") {
    $nav = "";
}