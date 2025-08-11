<?php
date_default_timezone_set('Asia/Colombo');
$hour = date('H');

if ($hour < 12) {
    $greeting = "Good Morning!";
} elseif ($hour < 18) {
    $greeting = "Good Afternoon!";
} else {
    $greeting = "Good Evening!";
}

$html = file_get_contents('home.html');
$html = str_replace('{{GREETING}}', $greeting, $html);

echo $html;
?>
