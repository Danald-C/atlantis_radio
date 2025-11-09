<?php
	
	require_once("all_includes.php");
	//require_once("show_lessORmore.php");
	
	
	//function edit_member_commentsORreply(){
	
	global $database;
	
	// Variables are sent from the admin j-script file allowing live search
	$commentORreply = $_REQUEST['commentORreply'];
	$this_id = $_REQUEST['this_id'];
	@$search_4_this = $_REQUEST['comment_search'];
	@$search_by_this = $_REQUEST['by_dateORvisibility'];

	//echo "<h2>{$commentORreply}</h2>";
	//echo "<h2>{$this_id}</h2>";
	//echo "<h2>{$search_4_this}</h2>";
	//echo "<h2>{$search_by_this}</h2>";

	
	$table = ($commentORreply == "comments" ? "comment" : "reply");
	$id_field = ($commentORreply == "comments" ? "user_id" : "guest_id");
	if($search_by_this == "by_date" || $search_by_this == "comment_by_visibility"){
		if(!empty($search_4_this) && $search_by_this == "by_date"){
			$sql = "select * from ".$table." where {$id_field}={$this_id} and date like '%".$search_4_this."%' order by c_id desc";
		}elseif($search_by_this == "comment_by_visibility"){
			$sql = "select * from ".$table." where {$id_field}={$this_id} and visible=1 order by c_id desc";
		}else{
			$sql = "select * from ".$table." where {$id_field}={$this_id} order by c_id desc";
		}
	}else{
		if($search_by_this == "reply_by_visibility"){
			$sql = "select * from ".$table." where {$id_field}={$this_id} and visible=1 order by reply_id desc";
		}else{
			$sql = "select * from ".$table." where {$id_field}={$this_id} order by reply_id desc";
		}
	}
	
	$searched_comments_display_1 = $database->all_Queries($sql);
	
	$total_count = $database->get_numOFrows($searched_comments_display_1);
	
	if(!empty($search_4_this)){
		$suffix = ($total_count != 1 ? 's' : '');
		echo "<p>";
		echo "Your search for <strong>".$search_4_this."</strong> returned <strong>".$total_count."</strong> result".$suffix;
		echo ".<strong>&nbsp;&nbsp;<strong>!&nbsp;&nbsp;";
		
		// echo "<a href=\"../admin/index.php";
		echo "<a href=\"";
		echo $misceObjs->basic_url("admin/index.php", $custom_path=false);
		
		echo "?action=members&member={$this_id}&commentsANDreplies={$commentORreply}";
		echo "\">&laquo; Reset</a></strong></p>";
	}


	$last_page = (!empty($search_4_this) ? "&comment_search=".$search_4_this : false).(!empty($search_by_this) ? "&by_dateORvisibility=".$search_by_this : false );
	
	
	$message = "<table class=\"zebra\" style=\"background: #dfdfdf; width: 720px;\">";
	
	// THERE'S ANOTHER ONE OF THIS SHOWING IN
	// admin_functions_edit_2.php which allows live search of
	// both comments & replies
	while( $get_set = @$database->get_selectedResults($searched_comments_display_1) ):
	
		if(!empty($get_set['comment'])){
				
			$repliesTOthis_comment = replies::findMultiple_by_id($visible_field="visible", $order_field="reply_id", $get_set['c_id'], $field_name="id4comment_tb", $public=false, $per_page="", $offset="");
			$numOFreplies = $database->get_numOFrows($repliesTOthis_comment);
			$suffix = ($numOFreplies > 1 ? "ies" : "y");
				
			$message .= "<tr>";
			$message .= "<td colspan=\"2\" class=\"extra_large\">".substr($get_set['comment'], 0, 50).".....</td><td><a href=\"../admin/index.php?message_id={$get_set['c_id']}&view_commentORreply=comment&member={$get_set['user_id']}&action=members".$last_page;
			$message .= "\" class=\"view_more\">View comment</a></td>";
			$message .= "</tr>";
		}else{
				
				$get_comment = Comments::find_by_id($get_set['id4comment_tb'], $field_name="c_id");
				
			$message .= "<tr>";
			$message .= "<td colspan=\"2\" class=\"extra_large\">".substr($get_set['reply'], 0, 50).".....</td><td><a href=\"../admin/index.php?message_id={$get_set['reply_id']}&view_commentORreply=reply&member={$get_set['guest_id']}&action=members".$last_page;
			$message .= "\" class=\"view_more\">View reply</a></td>";
			$message .= "</tr>";
		}
		$message .= "<tr><td class=\"extra_large\" ";
		$message .= empty($get_set['comment']) ? "colspan=\"2\"" : false;
		$message .= "><a href=\"../admin/index.php?commentORreply_visibility=".($get_set['visible'] == 1 ? 0 : 1)."&message_id=".(!empty($get_set['comment']) ? $get_set['c_id'] : $get_set['reply_id'])."&this_commentORreply=".(!empty($get_set['comment']) ? "comments" : "replies")."&member=".(!empty($get_set['comment']) ? $get_set['user_id'] : $get_set['guest_id'])."&action=members".$last_page."\" onClick=\" return Delete();\">";
			$message .= $get_set['visible'] == 1 ? "Deactivate" : "Activate";
			$message .= "</a>&nbsp;&nbsp;<strong>|</strong>&nbsp;&nbsp;";
			
			$message .= "<a href=\"../admin/index.php";
			$message .= "?delete_commentORreply&message_id=".(!empty($get_set['comment']) ? $get_set['c_id'] : $get_set['reply_id'])."&this_commentORreply=".(!empty($get_set['comment']) ? "comments" : "replies")."&member=".(!empty($get_set['comment']) ? $get_set['user_id'] : $get_set['guest_id'])."&action=members".$last_page."\" onClick=\" return Delete();\">Delete</a></td>";
			
		// LINK COMMENT TO ALL OF IT'S REPLIES
		if(!empty($get_set['comment'])){
			$message .= "<td>Has: ";
			if($numOFreplies == 0){
				$message .= $numOFreplies;
			}else{
				$message .= "<a href=\"../admin/index.php";
				$message .= "?repliesTo_thisComment&message_id={$get_set['c_id']}&member={$get_set['user_id']}&action=members".$last_page;
				$message .= "\" class=\"goBack_link\">{$numOFreplies}</a>";
			}
			$message .= " repl".$suffix.".</td>";
		}
		
		$confirm = "Proceed to open this comment?.";
		if(!empty($get_set['comment'])){
			// $message .= "<td style=\"width: 160px;\">Likes: ".$get_set['likes']."</td>";
		}else{ /* LINK TO ASSOCIATED COMMENT >>> */
			// Display inline on the list replies page
			$message .= "<td style=\"width: 220px;\">";
			if(!empty($get_comment->comment)){
				// 'from_reply' request means from the selected reply page
				// we're requesting for the comment the rhe reply belong to
				$message .= "On this: <a href=\"../admin/index.php";
				// If the comment belongs to another member give the value a name
				$message .= "?from_reply".($get_set['guest_id'] != $get_comment->user_id ? "=toAnother_memberComment" : false)."&message_id={$get_comment->c_id}&view_commentORreply=comment&member={$get_comment->user_id}&action=members".$last_page."\"";
				
				$message .= " alt=\"{$confirm}\" class=\"goBack_link confirm\">Comment.</a>";
				
				if($get_set['guest_id'] == $get_comment->user_id){
					$message .= " SM";
				}
			}else{
				$message .= "<em>Comment removed</em>";
			}
			$message .= ".</td>";
		}
			
		//<br />Date: ".datetime_to_text($get_set['date'])."
		$message .= "</tr>";
	endwhile;
	
	$message .= "</table>";	
	
	echo $message;
	//}
	
?>