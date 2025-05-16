<?php
        
        $server="localhost";
        $user="root";
        $pass=""; 
        $db="donetionweb";

        $con = mysqli_connect($server, $user, $pass,$db);
        

            if($con){

               // echo "Connected!";

                
            }else{
                echo "Error : ".mysqli_connect_error();
            }

        ?>

        



