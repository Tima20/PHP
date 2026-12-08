<?php 
foreach ($_POST['toppings'] as $topping) {
    echo $topping . " ";
}

if ($_POST['metallic_paint']) {
    $metallic = "мetallic paint ";
}

if ($_POST['fog_lights']) {
    $fogLights = "fog lights ";
}

if ($_POST['reversing_camera']) {
    $camera = "reversing camera";
}
echo $metallic;
echo $fogLights;
echo $camera;
?>
