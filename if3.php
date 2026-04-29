//to find out the smallest number among three numbers
<?php
$a=10;
$b=14;
$c=15;
if($a<=$b && $a <=$c){
  echo "$a is the smallest number";
}
elseif($b <=$a && $b <=$c){
  echo "$b is smallest number";
}
else {
  echo "$c is smallest number";
}
?>
