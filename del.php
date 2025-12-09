<?php
  include_once("db.php");  

	$id =$_REQUEST['sendid'];
	
	$sql="DELETE FROM mulkakan WHERE ID = '$id'";

	mysqli_query($conn,$sql)
	or die("هەڵەیەک ڕوویدا." . mysqli_error());  	
	
	header("Location: index.php");
?>