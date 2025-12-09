<?php  
	$conn = mysqli_connect("localhost", "root", "");
	 if (!$conn)
    {
	 die('Could not connect: ' . mysqli_connect_error());
	}
	mysqli_select_db($conn,"xanwbaradb");
	
	mysqli_set_charset($conn,'utf8'); 
?>