<!DOCTYPE html>
<html lang="en">
<style>
    table {
        border: 1px solid black;
        margin-left: auto;
        margin-right: auto;
    }
    input[type="submit"] {
        width: 100%;
        padding: 20px 40px;
        background-color: green;
        color: white;
        font-size: 24px;
        font-weight: bold;
        border: none;
        border-radius: 5px;
    }

    input[type="button"] {
        width: 100%;
        padding: 20px 40px;
        background-color: green;
        color: white;
        font-size: 24px;
        font-weight: bold;
        border: none;
        border-radius: 5px;
    }

    input[type="text"] {
        padding: 20px 30px;
        font-size: 24px;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        border: 2px solid black;
    }
</style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form action = "" method = "post">
        <table>
            <tr>
                <td colspan="3"><input type="text" name="io" id="calcDisplay" value="<?php 
                        include "includes/calc.php";

                        if ($_SERVER["REQUEST_METHOD"] == "POST"){
                            if ($_POST['calc_event'] == "="){ 
                                $html_str = $_POST["io"];
                                $html_str = $html_str . '!';
                                $mode = 'init'; // get next blob to process
                                $numerical_blob = ''; // Text containing blob
                                $op = '';
                                $last_number = null;
                                foreach (str_split($html_str) as $char){
                                    $last_mode = $mode;
                                    $mode = match($char){
                                        "0","1","2","3","4","5","6","7","8","9",".", => 'numeric',
                                        "+","-","/","*" => 'op',
                                        "!" => 'end',
                                        default => 'invalid'
                                    };

                                    if ($mode == 'invalid'){
                                        echo "Invalid values captured in calculator";
                                        exit();
                                    }
                                    if (($last_mode == 'init') and ($mode != 'numeric')){
                                        echo "Error!";
                                        exit();
                                    }
                                    if (($mode != $last_mode) and ($last_mode == 'numeric')){
                                        if ($last_number != null){
                                            $this_number = floatval($numerical_blob);
                                            $last_number = match($op){
                                                "+" => \calc\add($this_number, $last_number),
                                                "-" => \calc\subtract($this_number, $last_number),
                                                "*" => \calc\multiply($this_number, $last_number),
                                                "/" => \calc\divide($this_number, $last_number),
                                            };
                                        } else {
                                            $last_number = floatval($numerical_blob);
                                        }
                                        $op = $char;
                                        $numerical_blob = "";
                                    }
                                    if ($mode == 'numeric'){
                                        $numerical_blob .= $char;
                                    }
                                }
                                echo $last_number;
                            } else {
                                echo "";
                            }
                        } else {
                            echo "";
                        }
                    ?>">
                </td>
                <td><input type="submit" value="c" name="calc_event"></td>
            </tr>
            <tr>
                <td><input type="button" value=1 onclick="calculator_punch('1')"></td>
                <td><input type="button" value=2 onclick="calculator_punch('2')"></td>
                <td><input type="button" value=3 onclick="calculator_punch('3')"></td>
                <td><input type="button" value="+" onclick="calculator_punch('+')"></td>

            </tr>
            <tr>
                <td><input type="button" value=4 onclick="calculator_punch('4')"></td>
                <td><input type="button" value=5 onclick="calculator_punch('5')"></td>
                <td><input type="button" value=6 onclick="calculator_punch('6')"></td>
                <td><input type="button" value="-" onclick="calculator_punch('-')"></td>
            </tr>
            <tr>
                <td><input type="button" value=7 onclick="calculator_punch('7')"></td>
                <td><input type="button" value=8 onclick="calculator_punch('8')"></td>
                <td><input type="button" value=9 onclick="calculator_punch('9')"></td>
                <td><input type="button" value="*" onclick="calculator_punch('*')"></td>

            </tr>
            <tr>
                <td><input type="button" value=0 onclick="calculator_punch('0')"></td>
                <td><input type="button" value="." onclick="calculator_punch('.')"></td>
                <td><input type="submit" value="=" name="calc_event"></td>
                <td><input type="button" value="/" onclick="calculator_punch('/')"></td>
            </tr>
        </table>
    </form>
<script>
function calculator_punch(calc_input){
    document.getElementById("calcDisplay").value += calc_input
}
</script>
</body>
</html>