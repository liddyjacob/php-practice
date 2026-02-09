<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header> asd </header>
    <strong>
        
        <?php
            echo "hello";
        ?>
    </strong>
    asdas dasdasd

    <p>
        <?php 
        echo $_SERVER["DOCUMENT_ROOT"];
        echo "<br>";
        echo $_SERVER["PHP_SELF"];
        echo "<br>";
        echo $_SERVER["SERVER_NAME"];
        echo "<br>";
        echo $_SERVER["REQUEST_METHOD"];
        ?>
    </p>

    <p>
        <?php 
        echo $_GET["name"];
        ?>
    </p>


    <p>
        <?php 
        echo $_REQUEST["name"];
        ?>
    </p>

    <p>
        <?php
        // the superglobals: 
        $_SERVER; // for information about self (server hosing etc)
        $_GET; // Information from get request method
        $_POST; // information from post method
        $_COOKIE; // Information from cookies
        $_FILES; // Uploaded attachments from an html form
        $_SESSION; // Information from this session (useful for carts of unlogged users for example)
        $_ENV; // Environment vars such as shell variables
        $_REQUEST; // Checks get, post, and cookie for information. Security hazard.
        ?>
    </p>

</body>
</html>