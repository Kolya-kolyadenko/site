<?php
    // $myName = "Bobby";
    // $Age = 3;
    // if ($Age>18){echo "Hello Sr. $myName!";}
    // else{echo "Hello $myName!";}
    

    // $name = $_POST["name"];
    // $age = (int)$_POST["age"];

    // if ($age>18){echo "Hello Sr. $name!";}
    // else{echo "Hello $name!";}

    // // Общее нечто
    // $user="root";
    // $pass="";
    // $db="testbd";
    // $db= new mysqli('localhost',$user,$pass,$db);

    // Обращение к имеющийся базе
    // $result = $db->query("SELECT*FROM`users`");
    // Вывод общей инфы
    //  echo print_r($result);


    // Перебор Из БД
    // foreach($result as $row){
    //     echo 'id = ' . $row['id'] . '<br>';
    //     echo 'name = ' . $row['name'] . '<br>';
    //     echo 'surname = ' . $row['surname'] . '<br>';
    //     echo 'age = ' . $row['age'] . '<br>';
    // }
    // echo "<br><br>end<br><br>";
    
    // Добавление записи
    // $db->query("INSERT INTO `users` VALUES (12,'Oleg','Vovkin',25)");
        
    // $id = (int)$_POST["id"];
    // $name = $_POST["name"];
    // $surname = $_POST["surname"];
    // $age = (int)$_POST["age"];

    // echo $id,$name,$surname,$age,'<br><br>';

    // $db->query("INSERT INTO `users` VALUES ($id,$name,$surname,$age)");



    // foreach($result as $row){
    //     echo 'id = ' . $row['id'] . '<br>';
    //     echo 'name = ' . $row['name'] . '<br>';
    //     echo 'surname = ' . $row['surname'] . '<br>';
    //     echo 'age = ' . $row['age'] . '<br>';
    //     echo "<br>";
    // }
    // echo "<br><br>end<br><br>";

    $user="root";
    $pass="";
    $db="web";

    $db= new mysqli('localhost',$user,$pass,$db);

    // Обращение к имеющийся базе
    $result = $db->query("SELECT*FROM`users`");

    $id = (int)$_POST["id"];
    $name = $_POST["name"];
    $surname = $_POST["surname"];
    $age = (int)$_POST["age"];

    echo $id,$name,$surname,$age,'<br><br>';

    //$db->query("INSERT INTO `users` VALUES (12,'Oleg','Vovkin',25)");
    // $db->query("INSERT INTO `users` VALUES ('$id','$name','$surname','$age')");

    foreach($result as $row){
        echo 'id = ' . $row['id'] . '<br>';
        echo 'name = ' . $row['name'] . '<br>';
        echo 'surname = ' . $row['surname'] . '<br>';
        echo 'age = ' . $row['age'] . '<br>';
        echo "<br>";
    }
    echo "<br><br>end<br><br>";
?>