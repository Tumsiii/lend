<?php
//put the css here too
echo     "<html><head><link rel='stylesheet' href='style.css'></head><body>";

//find out which query has been selected
if (isset($_POST['submit'])) {
    
    //show the html page again
    
    if($_POST['qry']=='qry1'){
        runSQL("Select forename from tMember order by memberNo");

    }
    else if ($_POST['qry']=='qry2'){
        runSQL("Select forename, surname, deptNo from tMember order by memberNo");

    }
    else if ($_POST['qry']=='qry3'){
        runSQL("Select * from tMember order by memberNo");

    }
}        

function runSQL($txt){
    
    //connection variables - you'll need to change these to match YOUR own database
    //also the queries will need to change, to match YOUR database
    //because this page is on this server
    $servername = "brighton";
    //need to have a specific user (add in User Mgr from MySQL in dashboard)
    $username = "jh1033_testSelect";
    //need to have a database of this name
    $password = "jh1033_test2026!";  //shouldn't really be in plain text
    $db="jh1033_lendLib";     

    $mysqli = new mysqli($servername, $username,$password,$db);
    
    // check connection 
    if ($mysqli->connect_errno) {
        printf("Connect failed why oh why: %s\n", $mysqli->connect_error);
        exit();
    }


  if ($result = $mysqli->query($txt)) {
        $noFields= $result->field_count;
        printf("Result set has %d field(s).\n", $result->field_count);
        echo "<br/>";
        printf("Result set has %d row(s).\n",$result->num_rows);
        echo "<br/>";
        
      
        /* Get field titles for all columns */
        $finfo = $result->fetch_fields();
       //start the table
       
      
       echo "<table>";
        echo "<tr>";
        foreach ($finfo as $val) {
            echo "<th>";
            printf("%s  \n",   $val->name);
            echo "</th>";

      
        }
        echo "<tr>"; 

            //now get each field from the row            
            while ($row = $result->fetch_array())  {
                //now get each fields out of that row
                //notice - noFields was set earlier
                for($i = 0; $i < $noFields; $i++){
                    echo "<td>";
                    echo $row[$i];
                    echo "</td>";
                }
                echo "</tr>"; 
            }    

         echo "</table>";
        // free result set
       $result->free();
    }

    //close connection
    $mysqli->close();
}
 
echo "</body></html>";
?>
