<?php

// looping for usimh list
$sayur = ["jagung","asem","melinjo","labu siam"];

//tampilkan


//for (star from,boolean,step)
for($a = 0; $a <= 3; $a++){
    echo $sayur[$a];
    echo "<br>";
}

//foreach (target as alias)
foreach($sayur as $a){
    echo $a;
    echo "<br>";
}


?>