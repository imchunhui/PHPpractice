<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Progate</title>
    <link rel="stylesheet" type="text/css" href="stylesheet.css">
</head>

<body>
    <?php
    $number = 15;
    $reminder = $number % 3;
    switch ($reminder) {
        case 0:
            echo '大吉';
            break;
        case 1:
            echo '中吉';
            break;
        case 2:
            echo '小吉';
            break;
        default:
            echo '凶';
            break;
    }

    ?>
</body>

</html>