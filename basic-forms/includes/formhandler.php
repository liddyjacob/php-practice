<?php

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    foreach ($_POST as $name => $value){
        echo "<strong>" . $name . "</strong>: " . htmlspecialchars($value);
        echo "<br>";
    }
} else {
    header("Location: ../index.html"); exit;
}