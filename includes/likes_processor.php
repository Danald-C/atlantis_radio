<?php
	
	require_once("all_includes.php");
	
	
	function like_comment($c_id, $u_id, $commentLiked_byUser=false){
		global $database;
		
		$sql_1 = "select * from likes where user_id={$u_id} and comment_id={$c_id} limit 1";
		$query_1 = $database->all_Queries($sql_1);
		if($commentLiked_byUser){
			if($database->get_numOFrows($query_1) > 0){
				echo $database->get_numOFrows($query_1);
			}else{
				echo 0;
			}
		}else{
			if($database->get_numOFrows($query_1) > 0){
				$database->all_Queries("delete from likes where user_id={$u_id} and comment_id={$c_id}");
			}else{
				$database->all_Queries("insert into likes (user_id, comment_id) values({$u_id}, {$c_id})");
			}
		}
	}
	
	function num_of_comments($c_id){
		global $database;
		
		$sql_2			= "select comment_id from likes where comment_id={$c_id}";
		$query_2		= $database->all_Queries($sql_2);
		$num_returned	= $database->get_numOFrows($query_2);
		$suffix			= ($num_returned == 1 ? false : "s");
		
		// echo $num_returned." like".$suffix;
		echo $num_returned;
	}
	
	$action	= $_REQUEST['action'];
	$c_id	= $_REQUEST['comment_id'];
	@$u_id	= $_REQUEST['user_id'];
	if(isset($action)){
		if($action == "like"){
			like_comment($c_id, $u_id, $commentLiked_byUser=false);
		}elseif($action == "return"){
			num_of_comments($c_id);
		}elseif($action == "commentLikded_byUser"){
			like_comment($c_id, $u_id, $commentLiked_byUser=true);
		}
	}
	
?>