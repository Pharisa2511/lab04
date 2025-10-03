<?php
$Grade = $_GET["score"];
if($Grade <=49){
    echo "F";
}else if($Grade <=59){
    echo "D";
}else if($Grade <=69){
    echo "C";
}else if($Grade <=79){
    echo "B";
}else{
    echo "A";
}
?>