<?php
$number=23;
$count=0;
for($i=2;$i*$i<=$number;$i++){
    if($number%$i==0){
        $count++;
        break;
    }


}
if($count==0 && $number>1){
    echo"$number is a prime number";
    
}
else{
    echo "$number is not a prime number";
}

//my second comment ###




?>