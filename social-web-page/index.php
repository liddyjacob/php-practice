<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .homebar{
            height: 50px;
            border: 1px solid black; 
            float: center;
            justify-content: center;
            align-items: center;
        }
        .feed {
            display: flex;
            flex-direction: column;
            height: auto;
            float: center;
            justify-content: bottom;
            align-items: center;
        }
        
        .post {
            border: 1px solid #000000;
            display: flex;
            margin-top: 15px;
            margin-bottom: 15px;
            flex-direction: column;
            float: center;
            width: 70%;
        }
        
        .post>.content p{
            font-size: 16px;
            margin-top: 3px;
            margin-bottom: 3px;  
        }

        .post>.content {
            font-size: 16px;
            margin-top: 3px;
            margin-bottom: 3px;      
        }
        .post>.content>.text {
            font-size: 16px;      
        }

        .post>.content>.header {
            height: 32px;
            border-bottom: 5px double black;  
        }

        .post>.content>.header>.user {
            width: 14%;
            float: right;
            font-size: 11px;
        }

        .post>.content>.header>.user>.handle {
            font-size: 11px;
        }

        .post>.likebar {
            font-size: 9px;
            margin-top: 2px;
            margin-bottom: 2px;
        }

        .post>.comments {
            font-size: 9px;
        }
        
        .post>.comments>.comment {
        }

        .post>.comments>.comment>.user {

        }

        .post>.comments>.comment>.user>.handle {
            width: 12%;
            float: left;
            font-size: 9pt;
        }

        .post>.comments>.comment>.field {
            width: 85%;
            float: right;
            font-size: 12px;
            border: 3px dotted #12ae21;
            margin-top: 3px;
            margin-bottom: 3px;  
            margin-right: 3px; 
        }
        
        .post>.content>.header>.title {
            width: 85%;
            float: left;
            color: green;
            font-size: 26px;
            text-align: center;
        }

        .post>.content>.
    </style>
</head>
<body>
    <?php include "includes/dbh.inc.php" ?>
    <div class="homebar">
        <table style="table-layout: auto; width: 100%;">
            <tr>
                <th> <a link="www.example.com">start / end doomscrolling.</a> </th>
                <th> <a link="www.example.com">yer home page.</a> </th>
                <th> <a link="www.example.com">post likers.</a> </th>
                <th> <a link="www.example.com">about this webpage.</a> </th>
            </tr>
        </table>
    </div>
    <div class="feed">
        <div class="post">
            <div class="content">
                <div class="header">
                    <div class = "user"> <br> by <a class = "handle" href="www.example.com">Username </a> </div>
                    <div class = "title"> hello </div>
                </div>
                <p class = "text"> content </p>

            </div>
            <div class="likebar">
                <hr>
                aad
                <hr>
            </div>
            <div class="comments">
                <div class="comment"> 
                    <div class="user"> <a class = "handle" href="www.example.com">Username </a> </div>
                    <div class="field"> content </div>
                </div>
                <div class="comment"> 
                    <div class="user"> <a class = "handle" href="www.example.com">Username </a> </div>
                    <div class="field"> content </div>
                </div>
            </div>
        </div>
        <div class="post">
            <div class="content">
                <div class="header">
                    <div class = "user"> <br> by <a class = "handle" href="www.example.com">Username </a> </div>
                    <div class = "title"> hello </div>
                </div>
                <hr>
                <p class = "text"> content </p>
            </div>
        </div>
    </div>
</body>
</html>