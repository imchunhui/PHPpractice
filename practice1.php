<!-- <?php
$a = 'php';
$b = $a;
echo $a . PHP_EOL;  //echo:印出 ， PHP_EOL:換行
echo $b . PHP_EOL;
?>

<?php
$a = 'php';
$b = $a;
$a[0] = 'z';  //$a的第0個字改為z
echo $a . PHP_EOL;
echo $b . PHP_EOL;
?>

<?php
$c = 'php';
$d = &$c;  //&:$d變成跟$c一樣的東西
$c[0] = 'z';  //$c的第0個字改為z
echo $c . PHP_EOL;
echo $d . PHP_EOL;
?> -->

<!-- <?php
$i = 0;

function call()
{
    global $i;
}
while ($i <= 5) {
    call();
    echo $i . '<br>';
    $i++;
}
?> -->