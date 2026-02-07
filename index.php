<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $users = ['John', 'Max', 'Bob'];
    ?>

    <?php if (count($users) > 2) { ?>
        <ul>
            <?php foreach($users as $name) : ?>
                <li><?= $name ?></li>
            <?php endforeach; ?>
        </ul>
    <?php } ?>

    <?php for($i=0; $i< 10; $i++) { ?>
        <h2>Строка</h2>
    <?php } ?>

    <h1>
        <?php echo "Привет, PHP!" ?>
    </h1>
    <p>
        <?= 2 * 2 + 2 - 5 ?>
    </p>
    <p>
        <!-- Комментарий -->
        <?php
            $hello = 'Привет';
            echo "<h1>Вот так работает</h1><!-- Комментарий -->";
            define('PI', 3.14);
            /*
            if (false) {
                echo 'Привет';
                echo 'PHP';
            } else {
                echo 'Не привет';
            }
            */
            
            // echo $user; // ошибка
            $user = 'John';
            echo $user;
            $user = 'Max';
            /*
                Несколько
                строк
            */
            
            # Комментарий
            
            calculate(4);

            function calculate($a) {
                echo $a * PI;
            }

            calculate(2);
        ?>
    </p>
</body>
</html>