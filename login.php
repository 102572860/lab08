<?php 
session_start();
include 'header.inc';
?>
<form method="post" action="process.php">
    <label for="username" id="username">Username:</label>
    <input type="text" name="username"required><br>

    <label for="password" id="password">Password:</label>
    <input type="text" name="password" required><br>

    <input type="hidden" name="token" value="abc123">
    <input type="submit" value="Login">
</form>
<?php
include 'footer.inc';
?> 

