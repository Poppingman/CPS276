<?php
function init() {
    return <<<HTML

    <br>
     <h1>Login</h1>
    <br>
    <form id="loginForm" method="post">
    <p id="acknowledgment"></p>
    <label>Email</label>
    <input type="text" id="email" name="email" class="form-control">
    <label>Password</label>
    <input type="password" name="password" id="password" class="form-control">
    <br>
    <input type="submit" value="Login" class="btn btn-primary">
    
    </form>
    <script src="js/loginForm.js"></script>

    HTML;
}