<?php
require_once __DIR__ . '/deleteAdminsTable.php';

function init() {
    $table = deleteAdminsTable();

    return <<<HTML
<div class="container mt-5">
    <p id="listMessage"></p>
    $table
</div>
<script src="js/updateDeleteAdmins.js"></script>
HTML;
}
?>