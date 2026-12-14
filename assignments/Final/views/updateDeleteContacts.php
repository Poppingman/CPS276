<?php
require_once __DIR__ . '/deleteContactsTable.php';

function init() {
    $table = deleteContactsTable();

    return <<<HTML
<div class="container mt-5">
    <p id="listMessage"></p>
    $table
</div>
<script src="js/updateDeleteContacts.js"></script>
HTML;
}
?>