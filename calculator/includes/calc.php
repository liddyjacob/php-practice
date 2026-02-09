<?php
namespace Calc;

function add($a,$b){
    return $a + $b;
}

function subtract($a,$b){
    return add($a, -$b);
}

function multiply($a,$b){
    return $a * $b;
}

function divide($a,$b){
    return multiply($a, 1/$b);
}


function evaluate($html_str){
    $html_str = $html_str . '!';
    $mode = 'init'; // get next blob to process
    $numeral_blob = ''; // Text containing blob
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
                    "+" => add($this_number, $last_number),
                    "-" => subtract($this_number, $last_number),
                    "*" => multiply($this_number, $last_number),
                    "/" => divide($this_number, $last_number),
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
    echo "Eval: " .$last_number;
}
?>