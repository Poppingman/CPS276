<?php
function init() {
    return <<<HTML

<div class="container mt-5">
  <h2>Add Admin</h2>
<!-- Overall success/error sentence. JavaScript writes into this. -->
<p>Fields with * are required.</p>
<p id="acknowledgment"></p>
  <form id="adminForm" method="post">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="first_name" class="form-label">*First Name</label>
        <!-- id must match getFormData() and #error_first_name -->
        <input type="text" class="form-control" id="first_name" name="first_name" value="">
        <div id="error_first_name" class="text-danger"></div>
      </div>
      <div class="col-md-6 mb-3">
        <label for="last_name" class="form-label">*Last Name</label>
        <input type="text" class="form-control" id="last_name" name="last_name" value="">
        <div id="error_last_name" class="text-danger"></div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-3 mb-3">
        <label for="email" class="form-label">*Email</label>
        <input type="text" class="form-control" id="email" name="email" value="">
        <div id="error_email" class="text-danger"></div>
      </div>

      
      <div class="col-md-3 mb-3">
        <label for="password" class="form-label">*Password</label>
        <input type="password" class="form-control" id="password" name="password">
      <div id="error_password" class="text-danger">

      </div>
        </div>
        <div class="col-md-3 mb-3">
             <label for="status" class="form-label">*Status</label>
             <select class="form-select" id="status" name="status">
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </select>
            <div id="error_status" class="text-danger"></div>
        </div>

    </div>
    <input type="submit" class="btn btn-primary" id="addAdminBtn" value="Add Admin">
  </form>
</div>
<!-- Load JS last so #contactForm already exists when the script runs. -->
<script src="js/addAdmin.js"></script>
HTML;
}
?>