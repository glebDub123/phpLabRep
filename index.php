<!DOCTYPE html>
<html>
 <head>
  <meta charset="utf-8" />
  <title>Дубовик</title>
  <style>
  </style>
 </head>
 <body>
        <?php
        $a = 120;
        $b = 100;
        $sum = (0.4*$a)+(0.84*$b);
        echo "Задание 1<br>";
        //Задание 1
        
        function mul($a,$b){
            return $a*$b;
        }
        $num1 = rand(1,20);
        $num2 = rand(1,20);
        echo "a=$num2 и b=$num1 <br>  mul(a,b)=".mul($num1,$num2)."<br><br>";
        

        echo "Задание 2<br>";
        //Задание 2
        
        $m1 = function() use ($num1,$num2){
            return mul($num1,$num2);
        };

        function m2($a, $b){
            return mul($a,$b);
        }

        echo "Вызов m1 с use=".$m1()."<br>";
        echo "Вызов m2 с параметрами=".m2($num1,$num2)."<br><br>";

        echo "Задание 3<br>";
        //Задание 3
        $addition = function($a,$b){
            return $a+$b;
        };

        function operation($m, $n, $o){
            return $o($m,$n);
        }

        echo "Функция operation=".operation(rand(0,10),rand(0,10),$addition)."<br><br>";


        echo "Задание 4<br>";
        //Задание 4
        
        function increaseNum($num){
            return $num+$num;
        }
        $arr = [5, 42, 59];
	    $result = array_map('increaseNum', $arr);
        
        echo "Начальный массив: ".implode(', ',$arr)."<br>";
        echo "Результат: ".implode(', ',$result)."<br><br>";


        echo "Задание 5<br>";
        //Задание 5

        $password="qwert1234";
        echo "Пароль: $password";
        if(strlen($password)>5 && strlen($password)<10)
        {
            echo "Пароль подходит!";
        }
        else{
            echo "Пароль не подходит!"; 
        }
        echo "<br><br>";

        echo "Задание 6<br>";
        //Задание 6

        $siteString = "https://glebchikDubov.vom";
        echo "Сайт: $siteString <br>";
        if(strpos($siteString,"http://") == 0&& strpos($siteString, "https://")==0){
            echo "Да";
        }
        else{
            echo "Нет";
        }
        echo "<br><br>";


        echo "Задание 7<br>";
        //Задание 7

        $imageString ="image.png";
        echo "Изображение: $imageString <br>";
        if(strpos($imageString,".png")==strlen($imageString)-4 || strpos($imageString,".jpg")==strlen($imageString)-4)
        {
            echo "Да";
        }
        else{
            echo "Нет";
        }
        
        ?>
        
 </body>
</html>


