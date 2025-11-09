<?php require_once("../includes/database.php"); ?>
<?php
	if(isset($_POST['show_lessORmore'])){
	//header("Refresh: 0.1; URL=http://localhost/atlantis_radio/includes/comments.php");
	//header("location: ../includes/comments.php?get_lessORmore");
	//echo $_POST['show_lessORmore'];
	$database->moreORless_comments($_POST['show_lessORmore']);
	//echo "I have received it.";
	}else{
		echo "Did not receive it.";
	}
	//echo $database->show_lessORmore = $_POST['show_lessORmore'];
	
	
	
	
?>