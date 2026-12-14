<?php
function deleteContactsTable() {
    return <<<HTML


    <div id="contactsPanel">
    <!-- data-mode="update" tells contacts.js to draw text inputs plus Update/Delete. -->
    <table class="table table-striped table-bordered" id="contactsTable" data-mode="update">
      <thead>
        <tr>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Address</th>
          <th>City</th>
          <th>State</th>
          <th>Zip</th>
          <th>Phone</th>
          <th>Email</th>
          <th>Update</th>
          <th>Delete</th>
        </tr>
      </thead>
      <!-- JavaScript fills this tbody with inputs and buttons (renderContacts). -->
      <tbody id="contactsTableBody">
      </tbody>
    </table>
  </div>


HTML;
}
?>