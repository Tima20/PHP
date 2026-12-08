<?php
$mes='';
$xx = filter_input(INPUT_POST, 'email');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pattern = '/(.+)@(gmail\.com|email\.com|edu\.ua|edu\.en)$';

    if (filter_var($xx, FILTER_VALIDATE_EMAIL) && preg_match($pattern, $xx)) {
        $mes = 'красава!';
    } else {
        $mes = 'переделай!';
    }
}
?>

<!doctype html><html><head><title>simple form</title></head>
<body>
    <form method="POST" action="#">
        <input name="email" value="<?php echo $xx ?>">
        <input type="submit">
    </form>
    <p><?=$mes ?></p>
</body>
</html>
