<?php
    // echo 'Привет' . ', ' . 'Мир';
    // сложный код
    $temperature = 30;
    // echo $temperature;
    $city = 'Pavlodar';
    // echo $city;

    // echo json_encode([
    //     'temperature' => $temperature,
    //     'city' => $city
    // ]);

    $arr = [
        999,
        998,
        100 => '100',
        "id" => 1,
        "is_admin" => true,
        "name" => 'Hello',
        "user" => null,
        997,
        "marks" => [
            100, 99, 90, 80
        ]
    ];

    // $arr['name'] = 'John';
    // echo $arr['name'];
    $arr['marks'][4] = 70;
    $arr['price'] = 1000;

    // $i = 0;
    // while($i < 5) {
    //     $i++;
        // echo $i;
    // }

    // do {
    //     $i++;
    //     echo $i;
    // } while($i < 0);

    // for ($i = 0; $i < 5; $i++) {
    //     echo $i;
    // }
    
    // foreach($arr as $element) {
    //     echo $element . "<br>";
    // }

    foreach($arr as $key => $value) {
        if (!is_array($value)) {
            echo "${key}: ${value} <br>";
        } else {
            echo 'Оценки: ';
            echo implode(', ', $value);
            // foreach ($value as $mark) {
            //     echo $mark . ', ';
            // }
        }
    }

    // echo $arr;
    // print_r($arr);
    // echo json_encode($arr);