<?php
function deleteAdminsTable() {
    return <<<HTML

    <div id="adminsPanel">
    <!-- data-mode="update" tells contacts.js to draw text inputs plus Update/Delete. -->
    <table class="table table-striped table-bordered" id="adminsTable" data-mode="update">
      <thead>
        <tr>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Email</th>
          <th>Status</th>
          <th>Update</th>
          <th>Delete</th>
        </tr>
      </thead>
      <!-- JavaScript fills this tbody with inputs and buttons (renderContacts). -->
      <tbody id="adminsTableBody">
      </tbody>
    </table>
  </div>

HTML;
}
?>