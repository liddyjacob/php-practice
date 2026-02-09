<?php
include './calc.php';
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    foreach ($_POST as $name => $value){
        echo "<strong>" . $name . "</strong>: " . htmlspecialchars($value);
        echo "<br>";
    }

    \calc\evaluate($_POST["io"]);
}