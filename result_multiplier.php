<?php
$m = $_GET["m"];
$n = $_GET["n"];
echo "Multiplier of ".$m ;
function getMulti($m,$n){
    return $m * $n;
}
for($i = 0; $i <= $n; $i++){
    echo "<br>".$m."x".$i. " = ".($m*$i);
}