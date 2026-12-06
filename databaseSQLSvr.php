<?php

//find out which query has been selected
if (isset($_POST['submit'])) 
{
    //show the html page again
    if($_POST['qry']=='qry1')
    {

        runSQL("Select bookTitle from tBook");
    }
    else if ($_POST['qry']=='qry2')
    {

        runSQL("Select bookNo, author from tBook");
    }
    else if ($_POST['qry']=='qry3')
    {

        runSQL("Select * from tBook");
    }
}        


function runSQL($qry)  
{
    try  
    { 
        //debug - check query text (from html select)
        echo $qry."<br/>";

		//make the connection
		//note - user name and pwd insecure - don't pass over in plain text
		$conn = new PDO( "sqlsrv:server=DESKTOP-CRDDIA1\SQLEXPRESS01;Database = CI504_LendLib_2526","test20","test20");             
            
		$result = $conn->query($qry);
		$cols =$result->columnCount();
		echo("<p>cols = ". $cols. "</p>");	
		
		//check connection
		if($conn){
			echo ("Can connect! happyface <br/>");
			/*unpack rows*/
			foreach ($result as $row){
				echo "<p>";
				/*unpack columns*/
				for($i = 0; $i < $cols; $i++){
					/*echo("<p>got inside for loop <p>");*/
                    echo $row[$i];
					echo " ";
                }
			echo "</p>";
			}
		}	

	$conn = null;
           
	} 
	catch( PDOException $e ) {  
	die( "Error connecting to SQL Server sadface" );   
	}  
}  

?>
