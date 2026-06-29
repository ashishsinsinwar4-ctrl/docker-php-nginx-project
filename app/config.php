<?php
      $conn=new mysqli("mysql","admin","root123","company");

       if($conn->connect_error){
               die("Connection Failed");
         }

       echo "Database Connected";

?> 
