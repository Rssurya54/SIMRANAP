<?php
$mysqli = new mysqli("localhost", "root", "", "simranap");
function refresh($delay, $url) {  
    echo"<meta http-equiv='refresh' content='$delay;url=$url'>";  
}  
?>