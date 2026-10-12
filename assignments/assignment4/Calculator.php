<?php 


class Calculator {

    public function calc($operator = null, $num1 = null, $num2 = null) {
    if ((!is_int($num1) && !is_float($num1)) || (!is_int($num2) && !is_float($num2))) {
        return "<p>Cannot perform operation. You must have three arguments. A string for the operator (+,-,*,/) and two integers or floats for the numbers.</p>" ;
    }
    elseif($operator == "+") {
        return "<p>The calculation is " . $num1 . " + " . $num2 . " the answer is " . ($num1 + $num2) . "</p>";
    }
    elseif ($operator == "-") {
        return "<p>The calculation is " . $num1 . " - " . $num2 . " the answer is " . ($num1 - $num2) . "</p>";
    }
     elseif ($operator == "*") {
        return "<p>The calculation is " . $num1 . " * " . $num2 . " the answer is " . ($num1 * $num2) . "</p>";
    }
     elseif ($operator == "/" && ($num1 != 0 && $num2 != 0)) {
        return "<p>The calculation is " . $num1 . " / " . $num2 . " the answer is " . ($num1 / $num2) . "</p>";
    }
     elseif ($operator == "/"  && ($num2 == 0)) {
        return "<p>The calculation is " . $num1 . " / " . $num2 .  " the answer cannot be divide by 0" . "</p>";
    }
    elseif ($operator == "/"  && ($num1 == 0)) {
        return "<p>The calculation is " . $num1 . " / " . $num2 .  " the answer is 0" . "</p>";
    }
   else {
    
    }

    
    }


}


