<?php
	
	//	/////////////////////////////////	//
	/*	***	MEMBERS FORM FUNCTIONS	***	*/
	//	/////////////////////////////////	//
	function form_4_members($member, $last_page){
		global $database;
		global $session;
		
		
		if(is_numeric($member)){
			$get_member = membersManager::find_by_id_4rm2Tables($table_1="users", $table_1_field="userID", $table_2="formal_info", $table_2_field="users_id", $member);
			//$get_member = Users::find_by_id($member, $field_name="userID");
		}

		$member_comments_count = Comments::findMultiple_by_id($visible_field="visible", $order_field="c_id", $member, $field_name="user_id", $public=false, $per_page="", $offset="");
		$returned_numOF_comments = $database->get_numOFrows($member_comments_count);
		
		$member_replies_count = replies::findMultiple_by_id($visible_field="visible", $order_field="reply_id", $member, $field_name="guest_id", $public=false, $per_page="", $offset="");
		$returned_numOF_replies = $database->get_numOFrows($member_replies_count);
		
		$id;
		$output = "<div id=\"view_member\">";
		
		while( $view_member = @$database->get_selectedResults($get_member) ):
			$output .= "<p><strong><em>username: </em></strong>".$view_member['username'].". <strong><em>A member since: </em></strong>".$view_member['dom']."</p>";
			$output .= "<table class=\"caption_2_cols\"><caption>Personal details.</caption><tr>";
			$output .= "<td class=\"left\">Full name:</td>";
			$output .= "<td class=\"right\">".$view_member['first_name']." &nbsp;&nbsp; ".$view_member['other_names']."</td></tr>";
			!empty($view_member['country']) ? $output .= "<tr><td class=\"left\">Country:</td><td class=\"right\">".$view_member['country']."</td></tr>" : false;
			!empty($view_member['phone']) ? $output .= "<tr><td class=\"left\">Phone:</td><td class=\"right\">".$view_member['phone']."</td></tr>" : false;
			// $output .= "<caption>Business details.</caption>";
			$output .= "</table>";
			
			$output .= "<table>
	        <caption>Business details.</caption>";
			!empty($view_member['company']) ? $output .= "<tr><td class=\"left\">Company:</td><td class=\"right\">".$view_member['company']."</td></tr>" : false;
			!empty($view_member['website']) ? $output .= "<tr><td class=\"left\">Website:</td><td class=\"right\"><a href=\"http://{$view_member['website']}\">".$view_member['website']."</a></td></tr>" : false;
			$output .= "<tr><td class=\"left\">Email:</td><td class=\"right\"><a href=\"mailto:{$view_member['email']}\">".$view_member['email']."</a></td></tr>";
			$output .= "</table>";
			
			if($returned_numOF_comments > 0 || $returned_numOF_replies > 0){
				$output .= "<table style=\"background: #ccc; width: 450px;\"><caption>Other details.</caption><tr>";
				$suffix_comments = ($returned_numOF_comments == 1 ? "" : "s");
				 /* colspan=\"2\" */
				$output .= "<td class=\"left\"><strong>Author:</strong> of </td><td class=\"right\">";
				if($returned_numOF_comments > 0){
					$output .=$returned_numOF_comments." comment".$suffix_comments;
					$output .= ($returned_numOF_replies > 0 ? " &" : false);
				}
				//$output .= "</td><td>";
				$suffix_replies = ($returned_numOF_replies == 1 ? "y" : "ies");
				if($returned_numOF_replies > 0){
					$output .= " ".$returned_numOF_replies." repl".$suffix_replies;
				}
				$output .= "</td></tr>";
				$output .= "<tr><td class=\"left\">";
				$output .= "</td><td class=\"right\">";
				if($returned_numOF_comments > 0){
					$output .= "<a href=\"".$_SERVER['PHP_SELF']."?commentsANDreplies=comments&member={$view_member['userID']}&action=members\">View comment".$suffix_comments."</a>";
				}
				$output .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
				if($returned_numOF_replies > 0){
					$output .= "<a href=\"".$_SERVER['PHP_SELF']."?commentsANDreplies=replies&member={$view_member['userID']}&action=members\">View repl".$suffix_replies."</a>";
				}
				$output .= "</td></tr></table>";
			}
			$id = $view_member['userID'];
			
			$member_visibility = $view_member['visible'];
		
		endwhile;
		
		
			$output .= "<hr />";
			
			$confirm = "This temporarily suspends or resumes this account. Click yes to continue or cancel.";
			$output .= "<a href=\"".$_SERVER['PHP_SELF']."?member_visibility=".($member_visibility == 1 ? 0 : 1)."&member={$id}&action=members".$last_page."\" alt=\"{$confirm}\" class=\"confirm\">".($member_visibility == 1 ? "Deactivate member's account." : "Activate member's account.")."</a>&nbsp;&nbsp;<strong>|</strong>&nbsp;&nbsp;";
			
			$confirm = "If you completely want to remove this member then click yes or cancel.";
			@$output .= "<a href=\"".$_SERVER['PHP_SELF']."?delete_member&member={$id}&action=members".$last_page."\" alt=\"{$confirm}\" class=\"confirm\">Delete this member.</a>&nbsp;&nbsp;<strong>|</strong>&nbsp;&nbsp;";
			
			$output .= "<a href=\"".$_SERVER['PHP_SELF']."?subscripted_member&member={$id}&action=members".$last_page."\">Subscription details.</a>";
		
		$output .= "</div>";
		
		return $output;
	}
	
	
	function commentsORreplies($this_set){
		global $database;
		
		// THERE'S ANOTHER ONE OF THIS SHOWING IN
		// admin_members_commentsORreplies_load.php which allows live search of
		// both comments & replies
		// This is only for first screen
		$message = "<table class=\"zebra\" style=\"background: #dfdfdf; width: 720px;\">";
		
		while( $get_set = @$database->get_selectedResults($this_set) ):
		
			if(!empty($get_set['comment'])){
				
				$repliesTOthis_comment = replies::findMultiple_by_id($visible_field="visible", $order_field="reply_id", $get_set['c_id'], $field_name="id4comment_tb", $public=false, $per_page="", $offset="");
				$numOFreplies = $database->get_numOFrows($repliesTOthis_comment);
				$suffix = ($numOFreplies > 1 ? "ies" : "y");
				
				$message .= "<tr>";
				$message .= "<td colspan=\"2\" class=\"extra_large\">".substr($get_set['comment'], 0, 50).".....</td><td><a href=\"".$_SERVER['PHP_SELF'];
				$message .= "?message_id={$get_set['c_id']}&view_commentORreply=comment&member={$get_set['user_id']}&action=members";
				$message .= "\" class=\"view_more\">View comment</a></td>";
				$message .= "</tr>";
				
			}else{
				
				$get_comment = Comments::find_by_id($get_set['id4comment_tb'], $field_name="c_id");
				
				$message .= "<tr>";
				$message .= "<td colspan=\"2\" class=\"extra_large\">".substr($get_set['reply'], 0, 50).".....</td><td><a href=\"".$_SERVER['PHP_SELF'];
				$message .= "?message_id={$get_set['reply_id']}&view_commentORreply=reply&member={$get_set['guest_id']}&action=members";
				$message .= "\" class=\"view_more\">View reply</a></td>";
				$message .= "</tr>";
				
			}
			
			$confirm = "This temporarily suspends or resumes this account. Click yes to continue or cancel.";
			$message .= "<tr><td class=\"extra_large\" ";
			$message .= empty($get_set['comment']) ? "colspan=\"2\" class=\"extra_large\"" : false;
			$message .= "><a href=\"".$_SERVER['PHP_SELF']."?commentORreply_visibility=".($get_set['visible'] == 1 ? 0 : 1)."&message_id=".(!empty($get_set['comment']) ? $get_set['c_id'] : $get_set['reply_id'])."&this_commentORreply=".(!empty($get_set['comment']) ? "comments" : "replies")."&member=".(!empty($get_set['comment']) ? $get_set['user_id'] : $get_set['guest_id'])."&action=members\" alt=\"{$confirm}\" class=\"confirm\">";
			$message .= $get_set['visible'] == 1 ? "Deactivate" : "Activate";
			$message .= "</a>&nbsp;&nbsp;<strong>|</strong>&nbsp;&nbsp;";
			
			$confirm = "If you want to completely remove this comment or reply then click yes or cancel.";
			$message .= "<a href=\"".$_SERVER['PHP_SELF']."?delete_commentORreply&message_id=".(!empty($get_set['comment']) ? $get_set['c_id'] : $get_set['reply_id'])."&this_commentORreply=".(!empty($get_set['comment']) ? "comments" : "replies")."&member=".(!empty($get_set['comment']) ? $get_set['user_id'] : $get_set['guest_id'])."&action=members\" alt=\"{$confirm}\" class=\"confirm\">Delete</a></td>";
			
			// LINK COMMENT TO ALL OF IT'S REPLIES
			if(!empty($get_set['comment'])){
				$message .= "<td>Has: ";
				if($numOFreplies == 0){
					$message .= $numOFreplies;
				}else{
					$message .= "<a href=\"".$_SERVER['PHP_SELF'];
					$message .= "?repliesTo_thisComment&message_id={$get_set['c_id']}&member={$get_set['user_id']}&action=members";
					$message .= "\" class=\"goBack_link\">{$numOFreplies}</a>";
				}
				$message .= " repl".$suffix.".</td>";
			}
			
			$confirm = "You will be opening another user if you should proceed. Click yes to preceed or cancel.";
			if(!empty($get_set['comment'])){
				// $message .= "<td style=\"width: 160px;\">Likes: ".$get_set['likes']."</td>";
			}else{ /* LINK TO ASSOCIATED COMMENT >>> */
				// Display inline on the list replies page
				$message .= "<td style=\"width: 220px;\">";
				if(!empty($get_comment->comment)){
					// 'from_reply' request means from the selected reply page
					// we're requesting for the comment the rhe reply belong to
					$message .= "On this: <a href=\"".$_SERVER['PHP_SELF'];
					// If the comment belongs to another member give the value a name
					$message .= "?from_reply".($get_set['guest_id'] != $get_comment->user_id ? "=toAnother_memberComment" : false)."&message_id={$get_comment->c_id}&view_commentORreply=comment&member={$get_comment->user_id}&action=members\"";
					$message .= " alt=\"{$confirm}\" class=\"";
					$message .= ($get_set['guest_id'] != $get_comment->user_id ? "confirm" : false);
					$message .= " goBack_link\"";
					
					$message .= ">Comment.</a>";
					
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
		
		return $message;
		
	}
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//