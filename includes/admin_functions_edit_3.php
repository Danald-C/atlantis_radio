<?php
	
	//	//////////////////////////////////////////////////////////////////////	//
	/*	***	MEMBERS COMMENTS ALL REPLIES THAT A COMMENT HAS FORM FUNCTIONS	***	*/
	//	///////////////////////////////////////////////////////////////////////	//
	function form_4_members_allReplies_toAComment($comment_id, $member){
		global $database;
		global $session;
		
		$result_set = replies::findMultiple_by_id($visible_field="visible", $order_field="reply_id", $comment_id, $field_name="id4comment_tb", $public=false, $per_page="", $offset="");
		
		$output = "<div id=\"view_member\">";
		
		$confirm = "Would you want to proceed? Click yes or cancel.";
		while( $get_set = $database->get_associativeResults($result_set) ):
			$output .= "<table style=\"background: #ccc;\"><caption>About this reply.</caption><tr><td class=\"right\">";
			$output .= $get_set['reply'];
			$output .= "</td><td class=\"left\">";
			if($get_set['guest_id'] != $member){
				$output .= "<a href=\"".$_SERVER['PHP_SELF'];
				$output .= "?action=members&member={$get_set['guest_id']}&view_more\"";
				$output .= " alt=\"{$confirm}\" class=\"confirm\">View <strong>Author</strong></a>&nbsp;&nbsp;<strong>|</strong>&nbsp;&nbsp;";
				$output .= "Note: <em>By clicking, this will lead to or open another member.</em>";
			}else{
				$output .= "<i>This same member.</i>";
			}
			$output .= "</td></tr>";
			$output .= "</table>";
		endwhile;
		
		$output .= "</div>";
		
		//$message .= "</table>";
		
		return $output;
	}
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//
	
	
	
	
	
	//	////////////////////////////////////////////////////////////////////////	//
	/*	***	MEMBERS COMMENTS VIEW A SELECTED COMMENT OR REPLY FORM FUNCTIONS	***	*/
	//	////////////////////////////////////////////////////////////////////////	//
	function form_4_members_viewCommentORreply($id, $view_commentORreply, $all_commentORreply="", $commentORreply_last_page=""){
		global $database;
		global $session;
		
		$field_name = ($view_commentORreply == "comment" ? "c_id" : "reply_id");
		$this_class = ($view_commentORreply == "comment" ? "Comments" : "replies");
		$get_commentORreply = $this_class::find_by_id($id, $field_name);
		
		
		$message_id = !empty($get_commentORreply->c_id) ? $get_commentORreply->c_id : $get_commentORreply->reply_id;
		$member_id = !empty($get_commentORreply->user_id) ? $get_commentORreply->user_id : $get_commentORreply->guest_id;
		$message = !empty($get_commentORreply->comment) ? $get_commentORreply->comment : $get_commentORreply->reply;
		
		// Representing both comment & reply
		$visibility = $get_commentORreply->visible;
		
		$straight_line = "&nbsp;&nbsp;<strong>|</strong>&nbsp;&nbsp;";
		
		$output = "<div id=\"view_member\">";
		
			//echo "<center><h2>$view_commentORreply</h2></center>";
			
			 /* style=\"background: #ccc; width: 600px;\" */
			$output .= "<table style=\"background: #ccc;\"><caption>About this ".strtoupper($view_commentORreply).".</caption><tr><td class=\"fill\">";
			$output .= $message;
			$output .= "</td></tr>";
			
			if($view_commentORreply == "comment"){
				$likes = Likes::findMultiple_by_id($visible_field="", $order_field="user_id", $get_commentORreply->c_id, $field_name="comment_id", $public=false, $per_page="", $offset="", $ascORdesc="");
				$numOFlikes = $database->get_numOFrows($likes);
				
				$output .= "<tr><td class=\"fill\">";
				// $output .= "Likes: ";
				$output .= "<span class=\"likes_icon\">";
				$output .= "</span>";
				$output .= "<span class=\"like_num\">".$numOFlikes."</span>";
				$output .= $straight_line;
				$output .= "Date:fgawgfghfht ".datetime_to_text($get_commentORreply->date);
				$output .= "</td></tr>";
			}else{
				
				$get_comment = Comments::find_by_id($get_commentORreply->id4comment_tb, $field_name="c_id");
				
				$output .= "<tr><td class=\"fill\">";
				$confirm = "You will be opening another user if you should proceed. Click yes to preceed or cancel.";
				if(!empty($get_comment->comment)){
					// 'from_reply' request means from the selected reply page
					// we're requesting for the comment the reply belong to
					$output .= "<em>On this:</em> <a href=\"".$_SERVER['PHP_SELF'];
					// If the comment belongs to another member give the value a name
					$output .= "?from_reply".($member_id != $get_comment->user_id ? "=toAnother_memberComment" : false)."&message_id={$get_comment->c_id}&view_commentORreply=comment&member={$get_comment->user_id}&action=members\"";
					$output .= ($member_id != $get_comment->user_id ? " alt=\"{$confirm}\"" : false);
					$output .= " class=\"";
					$output .= ($member_id != $get_comment->user_id ? "confirm" : false);
					$output .= " goBack_link\"";
					
					$output .= ">Comment.</a>";
					
					if($member_id == $get_comment->user_id){
						$output .= " <em>from: Same Member</em>";
					}
				}
				$output .= "</td></tr>";
			}
			
			$output .= "</table>";
		
			$output .= "<br />";
		
			// Only available for comments
			$output .= ($view_commentORreply == "comment" ? "<span style=\"display: block; background: #999; border-radius: 10px;\">".form_4_members_allReplies_toAComment($message_id, $member_id)."</span>" : false);
		
			$output .= "<hr />";
			
			$suffix = ($view_commentORreply == "comment" ? "comment" : "reply");
			
			$confirm = "This temporarily suspends or resumes this account. Click yes to continue or cancel.";
			$output .= "<a href=\"".$_SERVER['PHP_SELF']."?".(!empty($all_commentORreply) ? "from_allCommentsORreplies&" : false)."commentORreply_visibility=".($visibility == 1 ? 0 : 1)."&message_id={$message_id}&this_commentORreply=".($view_commentORreply == "comment" ? "comments" : "replies")."&member={$member_id}&action=members".$commentORreply_last_page."\" alt=\"{$confirm}\" class=\"confirm\">";
			$output .= $visibility == 1 ? "Deactivate ".$suffix."." : "Activate ".$suffix;
			$output .= ".</a>".$straight_line;
			
			$confirm = "If you want to completely remove this comment or reply then click yes or cancel.";
			$output .= "<a href=\"".$_SERVER['PHP_SELF']."?delete_commentORreply".(!empty($all_commentORreply) ? "=from_allCommentsORreplies" : false)."&message_id={$message_id}&this_commentORreply=".($view_commentORreply == "comment" ? "comments" : "replies")."&member={$member_id}&action=members".$commentORreply_last_page."\" alt=\"{$confirm}\" class=\"confirm\">Delete {$suffix}.</a>".$straight_line;
			
			$output .= "<a href=\"".$_SERVER['PHP_SELF']."?view_more&member={$member_id}&action=members\">Who is the <strong>Author</strong>.</a>";
		
		$output .= "</div>";
		
		return $output;
	}
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//
	
	
	
	
	
	//	////////////////////////////////////////////////////	//
	/*	***	MEMBERS ALL COMMENTS AND REPLIES FORM FUNCTIONS	***	*/
	//	////////////////////////////////////////////////////	//
	function form_4_members_ALL_commentsORreplies($all_commentsORreplies){
		global $database;
		global $session;
		
		// THERE'S ANOTHER ONE OF THIS SHOWING IN
		// admin_members_ALL_commentsORreplies_load.php which allows live search of
		// both comments & replies
		// This is only for first screen

		$field_name = ($all_commentsORreplies == "comments" ? "c_id" : "reply_id");
		$this_class = ($all_commentsORreplies == "comments" ? "Comments" : "replies");
		
		$result_set = $this_class::find_all($visible_field="", $field_name, $public = false, $like_field="", $like="", $per_page="", $offset="", $ascORdesc="desc");

		$message = "<table class=\"zebra\" style=\"background: #dfdfdf; width: 720px;\">";
		
		while($get_set = $database->get_associativeResults($result_set) ):
		
			if(!empty($get_set['comment'])){
				
				$repliesTOthis_comment = replies::findMultiple_by_id($visible_field="visible", $order_field="reply_id", $get_set['c_id'], $field_name="id4comment_tb", $public=false, $per_page="", $offset="");
				$numOFreplies = $database->get_numOFrows($repliesTOthis_comment);
				$suffix = ($numOFreplies > 1 ? "ies" : "y");
				
				$message .= "<tr>";
				$message .= "<td colspan=\"2\" class=\"extra_large\">".substr($get_set['comment'], 0, 50)."....</td><td><a href=\"".$_SERVER['PHP_SELF'];
				$message .= "?view_ALL_cORr=comments&message_id={$get_set['c_id']}&view_commentORreply=comment&member={$get_set['user_id']}&action=members\" class=\"view_more\">View comment</a></td>";
				$message .= "</tr>";
				
			}else{
				
				$get_comment = Comments::find_by_id($get_set['id4comment_tb'], $field_name="c_id");
				
				$message .= "<tr>";
				$message .= "<td colspan=\"2\" class=\"extra_large\">".substr($get_set['reply'], 0, 50)."....</td><td><a href=\"".$_SERVER['PHP_SELF'];
				$message .= "?view_ALL_cORr=replies&message_id={$get_set['reply_id']}&view_commentORreply=reply&member={$get_set['guest_id']}&action=members\" class=\"view_more\">View reply</a></td>";
				$message .= "</tr>";
			
			}
			
			$confirm = "This temporarily suspends or resumes this account. Click yes to continue or cancel.";
			$message .= "<tr><td class=\"extra_large\" ";
			$message .= empty($get_set['comment']) ? "colspan=\"2\"" : false;
			// Display inline on the list comments or replies page
			$message .= "><a href=\"".$_SERVER['PHP_SELF']."?from_allCommentsORreplies&commentORreply_visibility=".($get_set['visible'] == 1 ? 0 : 1)."&message_id=".(!empty($get_set['comment']) ? $get_set['c_id'] : $get_set['reply_id'])."&this_commentORreply=".(!empty($get_set['comment']) ? "comments" : "replies")."&member=".(!empty($get_set['comment']) ? $get_set['user_id'] : $get_set['guest_id'])."&action=members\" alt=\"{$confirm}\" class=\"confirm\">";
			$message .= $get_set['visible'] == 1 ? "Deactivate" : "Activate";
			$message .= "</a>&nbsp;&nbsp;<strong>|</strong>&nbsp;&nbsp;";
			
			$confirm = "If you want to completely remove this comment or reply then click yes or cancel.";
			$message .= "<a href=\"".$_SERVER['PHP_SELF']."?delete_commentORreply=from_allCommentsORreplies&message_id=".(!empty($get_set['comment']) ? $get_set['c_id'] : $get_set['reply_id'])."&this_commentORreply=".(!empty($get_set['comment']) ? "comments" : "replies")."&member=".(!empty($get_set['comment']) ? $get_set['user_id'] : $get_set['guest_id'])."&action=members\" alt=\"{$confirm}\" class=\"confirm\">Delete</a></td>";
			
			//$message .= "<tr>";
			// LINK COMMENT TO ALL OF IT'S REPLIES
			if(!empty($get_set['comment'])){
				$message .= "<td>Has: ";
				if($numOFreplies == 0){
					$message .= $numOFreplies;
				}else{
					$message .= "<a href=\"".$_SERVER['PHP_SELF'];
					$message .= "?repliesTo_thisComment=all_commentsORreplies&message_id={$get_set['c_id']}&member={$get_set['user_id']}&action=members";
					$message .= "\" class=\"goBack_link\">{$numOFreplies}</a>";
				}
				$message .= " repl".$suffix.".</td>";
			}
			
			$confirm = "You will be opening another user if you should proceed. Click yes to preceed or cancel.";
			if(!empty($get_set['comment'])){
				// $message .= "<td style=\"width: 160px;\">Likes: ".$get_set['likes']."</td>";
			}else{ /* LINK TO ASSOCIATED COMMENT >>> */
				$message .= "<td style=\"width: 220px;\">";
				if(!empty($get_comment->comment)){
					$message .= "On this: <a href=\"".$_SERVER['PHP_SELF'];
					$message .= "?from_reply&message_id={$get_comment->c_id}&view_commentORreply=comment&member={$get_comment->user_id}&action=members\"";
					$message .= " alt=\"{$confirm}\" class=\"";
					$message .= ($get_set['guest_id'] != $get_comment->user_id ? "confirm" : false);
					$message .= " goBack_link\"";
					
					$message .= ">Comment.</a>";
					
					if($get_set['guest_id'] == $get_comment->user_id){
						$message .= " SM";
					}
				}else{
					// The Author of a comment may be removed but replies
					// to it may still exist
					$message .= "<em>Comment removed</em>";
				}
				$message .= ".</td>";
			}
			
			$message .= "</tr>";
		endwhile;
		
		$message .= "</table>";
		
		return $message;
	}
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//