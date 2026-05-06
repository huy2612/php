<?php

echo $_POST['test'];
$a=[
'ID'=>['2', '3'],
'NAME'=>['3', '4'],
];

foreach($a as $key=>$value)
{
    echo $key;
}

echo '<br>';
$b=md5("dsds");
$c=md5($b);
echo $b.'<br>';
echo $c.'<br>';
?>
