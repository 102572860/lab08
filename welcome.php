
<?php
session_start();
if(isset($_SESSION['user'])){
    echo "<p> Welcome " . $_SESSION['user'] . "!</p>";
    }else {
        header('Location: login.php');
    }


include 'header.inc';
include 'footer.inc';

?>