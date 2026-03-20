<?php
    $a = 3;
    $b = 4;

    $c = $a + $b;
    
    echo $c;
?>

<br>
<br>

<?php
    $book_name = "Властелин колец. Братство кольца.";
    $book_author = "Джон Толкин";
    ?>

<!doctype html>
<html lang ="ru">
    <head>
            <meta charset="UTF-8">
            <title>Информация о книге</title>
</head>
<body>

    <h1>Книга "<?php echo $book_name; ?>"</h1>
    <p>Погрузитесь в волшебный мир созданный <?php echo $book_author; ?></p>
</body>
</html>

<br>
<br>

<?php
    $website = "https://agiki.ru";
    define("WEBSITE", "https://agiki.ru");
    echo WEBSITE;
?>

<br>
<br>

<?php

    $svetofor = 'red';

    if($svetofor == 'green') {
        echo 'Светофор зеленый, можно переходить дорогу';
    }
    else {
        echo 'Светофор красный, я жду когда загорится зеленый';
    }

    ?>

<br>
<br>

<?php

    $svetofor = 'red';

    switch ($svetofor) {
        case 'green' :
            echo "Светофор зеленый, я перехожу дорогу";
            break;
            case 'yellow' :
                echo "Сейчас светофор желтый";
                break;
            case 'red' :
                echo "Жду когда загорится зеленый";
                break;
            default:
                echo "Светофор сломался, пойду искать другой пешеходный перекресток";

    }
?>

<br>
<br>

<?php

    $i = 1;

    while($i <= 10) {
        echo $i. "<br>";
        $i++;
    }

?>