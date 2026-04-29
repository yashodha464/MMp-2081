//to find out greatest number among three numbers
<?php
$a=25;
$b=12;
$c=19;
if($a>=$b && $a >=$c){
  echo "$a is the greatest number";
}
elseif($b >=$a && $b >=$c){
  echo "$b is greatest number";
}
else {
  echo "$c is greatest number";
}
?>
