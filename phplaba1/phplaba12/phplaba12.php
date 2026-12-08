<?php
$age = '';
$mes = '';
$_age = filter_input(INPUT_POST, 'age');
if ($_age >= 0 && is_numeric($_age)) {
    $age = (int)$_age;
    $mes = "вам виповниться: " . $age + 1;
} else if(!is_numeric($_age)) {
    $age = $_age;
    $mes = 'потрібно ввести число';
} else {
    $age = $_age;
    $mes = 'потрібно ввести невідємне число';
}
?>

<!doctype html><html><head><title>simple form</title></head>
<body>
    <form method="POST" action="#">
        <input name="age" value="<?php echo $age ?>">
        <input type="submit">
    </form>
    <p><?=$mes ?></p>
</body>
</html>
