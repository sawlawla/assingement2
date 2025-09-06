<?php

    $db = mysqli_connect('localhost','root','','sawlawla');
    if($db == false){
        die('some Error:' .mysqli_connect_error($db));
    }

?>