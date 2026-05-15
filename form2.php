<?php

    $nome = $_POST["nome"];
    $idade = $_POST["idade"];

    if($idade==29 && $nome =="João")
    {
        for($i=0;$i<20;$i++)
        echo "Você Ganhou!<br>";
        
    }

?>