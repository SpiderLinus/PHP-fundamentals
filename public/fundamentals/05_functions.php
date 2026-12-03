<?php
    
    function aGoodName($phoneNo, $street){
        $age = 7777;
        $number = 12;
        $res = $age * $number;
        echo 'Hello, några variabler: ' . ($age + $phoneNo) . '<br>' . $street . ' Och resultatet: ' . $res;
    }

    // echo $age; fungerar inte så $age är lokal, jmf lokala/globala variabler
    $phone = 123456;
    $street = "Home 12";
    aGoodName($phone, $street);

    $sum = function($phone){
        $sum = $phone * 3;
        return $sum;
    };

    echo '<br>' . $sum($phone);

    //arrow functions använder "fn" i php
    $sum = fn($phone) => $phone * pi();
    echo '<br>' . $sum($phone);

    echo '<br>';
    $i = 1;
    while($i <= 10) {    
        echo $i . ' ';
        $i++;
    }

?>