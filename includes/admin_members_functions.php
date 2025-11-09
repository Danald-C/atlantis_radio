
<?php

	function edit_members_moreOptions(){
		global $database;
		
		
		// Send out these values
		@$by_unameORfname = $_REQUEST['by_usernameORfirstname'];
		@$member_search = $_REQUEST['member_search'];
		
		
		$message = "<nav><ul class=\"members\">";
			$message .= "<li><a href=\"".$_SERVER['PHP_SELF']."?all_commentsORreplies=comments&action=members\">All comments</a></li>";
			$message .= "<li><a href=\"".$_SERVER['PHP_SELF']."?all_commentsORreplies=replies&action=members\">All replies</a></li>";
			//$message .= "<li><a href=\"#\">Who is our partner</a></li>";
			$message .= "<li style=\"background: #ccc; padding: 5px 10px;\">";
			
			// Called from functions.php in the includes library
			$message .= admin_live_searchForm($check_type="radio", $radio_1="by_username", $radio_1_text="By username", $radio_2="by_firstname", $radio_2_text="By firstname", $by_unameORfname, $input_type="search", $searchBox_id="member_search", $member_search);
			
			$message .= "</li>";
		$message .= "</ul></nav>";
		
		return $message;
		
	}
	
	
	
	
	function display_for_members(){
		global $database;
		global $session;
		global $message;
		global $misceObjs;
		
		
		// Receive values sent from edit_members_moreOptions() above
		// and send them back to the main page
		// Only available to member search
		@$by_usernameORfirstname = $_REQUEST['by_usernameORfirstname'];
		@$member_search = $_REQUEST['member_search'];
		@$page = $_REQUEST['page'];
		$last_page = "";
		if(!empty($member_search)){
			$last_page .= "&member_search=".$member_search;
		}
		if(!empty($by_usernameORfirstname)){
			$last_page .= "&by_usernameORfirstname=".$by_usernameORfirstname;
		}
		if(!empty($page)){
			$last_page .= "&page=".(int)$page;
		}
		
		
		// Only available to Comment & reply search
		@$commentORreply = $_REQUEST['commentORreply'];
		@$search_by_this = $_REQUEST['by_dateORvisibility'];
		@$search_4_this = $_REQUEST['comment_search'];
		$commentORreply_last_page = (!empty($search_4_this) ? "&comment_search=".$search_4_this : false).(!empty($search_by_this) ? "&by_dateORvisibility=".$search_by_this : false);
		//$all_commentORreply_last_page = (!empty($search_4_this) ? "&allComment_search=".$search_4_this : false).(!empty($search_by_this) ? "&by_dateORvisibility=".$search_by_this : false);
		
		
		// View lists of comments or replies
		@$commentsANDreplies = $_REQUEST['commentsANDreplies'];
		// From view lists of comments or replies choose one to open
		@$view_commentORreply = $_REQUEST['view_commentORreply'];
		
		@$cORr_visibility = $_REQUEST['commentORreply_visibility'];
		@$this_commentORreply = $_REQUEST['this_commentORreply'];
		@$commentORreply_tableID = $_REQUEST['message_id'];
		
		@$all_commentsORreplies = $_REQUEST['all_commentsORreplies'];
		
		if(isset($all_commentsORreplies)){
			
			echo "<a href=\"".$_SERVER['PHP_SELF']."?action=members\" class=\"goBack_link\">&laquo; Go Back</a>";
			echo "<h3 style=\"float: right; background: #ccc; border-bottom: 3px solid #999; width: 200px; text-align: center;\">All {$all_commentsORreplies}</h3>";
			
			// THIS IS THE HEAD SECTION OF WHEN THIS VARIABLE IS SENT
			// Go to line .... for body section
			// There are some supporting scripts in javascript allowing
			// live comment or reply search & relying on the id, title
			// & class attributes of this span element
			//".$_REQUEST['member']."
			echo "<span id=\"\" title=\"{$all_commentsORreplies}\" class=\"all_comments\" style=\"display: block; background: #ccc; padding: 5px 10px; margin-bottom: 10px;\">";
			
				if($all_commentsORreplies == "comments"){
					
					// Called from functions.php in the includes library
					echo admin_live_searchForm($check_type="radio", $radio_1="allComments_by_date", $radio_1_text="Search by date", $radio_2="allComments_by_visibility", $radio_2_text="Search by active ones", @$search_by_this, $input_type="date", $searchBox_id="all_comment_search", @$search_4_this);
				
				}else{
					
					// Called from functions.php in the includes library
					echo admin_live_searchForm($check_type="checkbox", $radio_1="all_no_date", $radio_1_text="Search by date", $radio_2="allReplies_by_visibility", $radio_2_text="Search by active ones", @$search_by_this, $input_type="text", $searchBox_id="allReply_search", @$search_4_this);
				}
				
			echo "</span>";
			
		}elseif(isset($_REQUEST['view_more'])){
			
			// echo "<a href=\"{$_SERVER['PHP_SELF']}?action=members".$last_page."\" class=\"goBack_link\">&laquo; Go Back</a>";
			echo "<a href=\"";
			echo $misceObjs->basic_url($_SERVER['PHP_SELF'], $custom_path=true);
			echo "?action=members".$last_page."\" class=\"goBack_link\">&laquo; Go Back</a>";
			
		}elseif(isset($commentsANDreplies)){
			echo "<a href=\"".$_SERVER['PHP_SELF']."?action=members&member={$_REQUEST['member']}&view_more\" class=\"goBack_link\">&laquo; Go Back</a>";
			
	//echo "<h2>{$commentsANDreplies}</h2>";
			// THIS IS THE HEAD SECTION OF WHEN THIS VARIABLE IS SENT
			// Go to line 119 for body section
			// There are some supporting scripts in javascript allowing
			// live comment or reply search & relying on the id, title
			// & class attributes of this span element
			echo "<span id=\"".$_REQUEST['member']."\" title=\"{$commentsANDreplies}\" class=\"comments\" style=\"display: block; background: #ccc; padding: 5px 10px; margin-bottom: 10px;\">";
			
				if($commentsANDreplies == "comments"){
					// Called from functions.php in the includes library
					echo admin_live_searchForm($check_type="radio", $radio_1="by_date", $radio_1_text="Search by date", $radio_2="comment_by_visibility", $radio_2_text="Search by active ones", @$search_by_this, $input_type="date", $searchBox_id="comment_search", @$search_4_this);
					
				}else{
					// Called from functions.php in the includes library
					echo admin_live_searchForm($check_type="checkbox", $radio_1="no_date", $radio_1_text="Search by date", $radio_2="reply_by_visibility", $radio_2_text="Search by active ones", @$search_by_this, $input_type="text", $searchBox_id="reply_search", @$search_4_this);
				}
			echo "</span>";
			
		// Return to the list comments page if this request is from all replies to
		// one comment page
		}elseif(isset($_REQUEST['repliesTo_thisComment'])){
			
			// If we're in replies to all comment and replies to one comment is active
			if($_REQUEST['repliesTo_thisComment'] == "all_commentsORreplies"){
				
				echo "<a href=\"".$_SERVER['PHP_SELF']."?all_commentsORreplies=comments&action=members".$commentORreply_last_page."\" class=\"goBack_link\">&laquo; Go Back</a>";
				
			}else{
				
				echo "<a href=\"".$_SERVER['PHP_SELF']."?commentsANDreplies=comments&member=".$_REQUEST['member']."&action=members".$commentORreply_last_page."\" class=\"goBack_link\">&laquo; Go Back</a>";
			
			}
		
		// When the view comment or reply link was clicked
		}elseif(isset($view_commentORreply)){
			
			// If it was passed through from the list replies or view selected reply
			if(isset($_REQUEST['from_reply'])){
				
				// View comment from reply/ies page belongs to a deff member
				if($_REQUEST['from_reply'] == "toAnother_memberComment"){
					echo "<a href=\"".$_SERVER['PHP_SELF']."?commentsANDreplies=comments&member={$_REQUEST['member']}&action=members".$commentORreply_last_page."\" class=\"goBack_link\">&laquo; Go Back</a>";
				
				// Perform the default
				}else{
					echo "<a href=\"".$_SERVER['PHP_SELF']."?commentsANDreplies=replies&member={$_REQUEST['member']}&action=members".$commentORreply_last_page."\" class=\"goBack_link\">&laquo; Go Back</a>";
				}
				
			// show this when this is coming from all comments or replies request
			}elseif(isset($_REQUEST['view_ALL_cORr'])){
				
				echo "<a href=\"".$_SERVER['PHP_SELF']."?all_commentsORreplies={$_REQUEST['view_ALL_cORr']}&action=members".$commentORreply_last_page."\" class=\"goBack_link\">&laquo; Go back</a>";
				
			// Otherwise, no other request was passed through just show this Only
			}else{
				echo "<a href=\"".$_SERVER['PHP_SELF'];
				echo "?commentsANDreplies=".($view_commentORreply == "comment" ? "comments" : "replies" );
				echo "&member=".$_REQUEST['member']."&action=members".$commentORreply_last_page."\" class=\"goBack_link\">&laquo; Go Back</a>";
			}
			
		}else{
			echo edit_members_moreOptions();
		}

		
		
		echo "<div class=\"handle_requests\">";
		
		$member;
		( isset($_REQUEST['member']) || !empty($_REQUEST['member']) && is_numeric($_REQUEST['member']) ) ? $member=$database->escape_value($_REQUEST['member']) : false;
		
		
		//	@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@	//
		// PREPARE INSTANCES OF ALL THE CLASSES TO BE USED
		$profilePic_1 = new Photographs();
		
		$username_1 = new Users();
		$username_2 = (!empty($member)) ? Users::find_by_id($member, $field_name="userID") : false;
		
		$proper_info_1 = new formalInfo();
		//$proper_info_2 = (!empty($member)) ? formalInfo::find_by_id($member, $field_name="users_id") : false;
		
		$comments_1 = new Comments();
		// This is feeding line 124
		$comments_2 = (!empty($member)) ? Comments::findMultiple_by_id($visible_field="visible", $order_field="c_id", $member, $field_name="user_id", $public=false, $per_page="", $offset="", $ascORdesc="desc") : false;
		$comments_3 = (!empty($commentORreply_tableID)) ? Comments::find_by_id($commentORreply_tableID, $field_name="c_id") : false;
		
		$replies_1 = new replies();
		// This is feeding line 124
		$replies_2 = (!empty($member)) ? replies::findMultiple_by_id($visible_field="visible", $order_field="reply_id", $member, $field_name="guest_id", $public=false, $per_page="", $offset="", $ascORdesc="desc") : false;
		$replies_3 = (!empty($commentORreply_tableID)) ? replies::find_by_id($commentORreply_tableID, $field_name="reply_id") : false;
		
		$likes =  new Likes();
		
		@$user_image = (!empty($member)) ? Photographs::find_by_id($member, $field_name="users_id") : false;
		@$proper_info_compImg = (!empty($member)) ? formalInfo_compImg::find_by_id($member, $field_name="formal_info_id") : false;
		//	@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@	//
		//	@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@	//
		
		
		// DISPLAY STUFF HERE BUT PERFORM NOTHING
		if(isset($all_commentsORreplies)){
			//echo "<h2>Ready to view all comments & replies.</h2>";
			
			// THE BODY SECTION OF WHEN THIS VARIABLE IS SENT
			// Go to line ... for the head section
			echo "<section id=\"all_commentsANDreplies\">";
			
				echo form_4_members_ALL_commentsORreplies($all_commentsORreplies);
			
			// Called from the admin_functions_edit_3.php
			echo "</section>";
			
		}elseif(isset($_REQUEST['view_more'])){
			
			echo form_4_members($member, $last_page);
	
		}elseif(isset($commentsANDreplies)){
			//echo "<h2>Ready to view comments & replies.</h2>";
			
			// THE BODY SECTION OF WHEN THIS VARIABLE IS SENT
			// Go to line ... for the head section
			echo "<section id=\"commentsANDreplies\">";
			
				// Call class comment or reply depending on the request
				$this_set = ($commentsANDreplies == "comments" ? $comments_2 : $replies_2);
			
				// Called from the admin_functions_edit_2.php
				echo commentsORreplies($this_set);
			
			echo "</section>";
			
		}elseif(isset($_REQUEST['repliesTo_thisComment'])){
			//echo "<h2>Ready to view all associated replies.</h2>";
			echo form_4_members_allReplies_toAComment($commentORreply_tableID, $member);
		}elseif(isset($view_commentORreply)){
			//echo "<h2>{$_REQUEST['id']}</h2>";
			// THIS IS LOCATED IN admin_functions_edit_3.php
			echo form_4_members_viewCommentORreply($commentORreply_tableID, $view_commentORreply, @$_REQUEST['view_ALL_cORr'], @$commentORreply_last_page);
		}else{
			// DEFAULT MEMBERS PAGE
			// echo edit_members();
			require_once("admin_members_load.php");
		}
		
		// JUST PERFORM AN ACTION BUT DISPLAY NOTHING
		@$member_V = $_REQUEST['member_visibility'];
		if(isset($member_V)){
			$username_2->visible = $member_V;
			$database->all_Queries("LOCK TABLES users WRITE, comment WRITE, reply WRITE");
			if($username_2->update($member, $db_field="userID")){
				$comments_1->update_multiple($table="comment", $change_field="visible", $member_V, $where_this_field="user_id", $member);
				
				$replies_1->update_multiple($table="reply", $change_field="visible", $member_V, $where_this_field="guest_id", $member);
				
				// If update chain was successful
				$database->all_Queries("UNLOCK TABLES");
				
				$session->message("Changes has successfully been made to this member.");
				log_file('Change', "{$session->admin_username} made some changes to a member.");
				redirect_to($_SERVER['PHP_SELF']."?action=members&success".$last_page);
			}else{
				// If update chain failed
				$database->all_Queries("UNLOCK TABLES");
				$session->message("Failed to make this change.");
				redirect_to($_SERVER['PHP_SELF']."?action=members&member={$member}&error".$last_page);
			}
		}elseif(isset($_REQUEST['delete_member'])){
			
			// 1. Remove username
			if($username_1->delete($member, $db_field="userID", $multiple=false)){
				
				// 2. Remove all proper information. e.g fullname, company, etc.
				$proper_info_1->delete($member, $db_field="users_id", $multiple=false);
				// & it's company picture
				if(!empty($proper_info_compImg->id)){
					$proper_info_compImg->delete($member, $db_field="formal_info_id", $multiple=false);
				}
				
				// 3. Remove profile picture information.
				$profilePic_1->delete($member, $db_field="users_id", $multiple=false);
				
				// 4. Remove comment/s if any exists
				$comments_1->delete($member, $db_field="user_id", $multiple=true);
				
				// 5. Remove reply/ies if any exists
				$replies_1->delete($member, $db_field="guest_id", $multiple=true);
				
				$likes->delete($member, $db_field="user_id", $multiple=true);
				
				if(!empty($user_image->id)){
					$uImg_exists = $user_image->image_path_2($user_image->file_name);
					file_exists($uImg_exists) ? unlink($uImg_exists) : false;
				}
				if(!empty($proper_info_compImg->id)){
					$compImg_exists = $proper_info_compImg->image_path_2($proper_info_compImg->file_name);
					file_exists($compImg_exists) ? unlink($compImg_exists) : false;
				}
				
				$session->message("This member has successfully been deleted.");
				log_file('Delete', "{$session->admin_username} removed a member.");
				redirect_to($_SERVER['PHP_SELF']."?action=members&success".$last_page);
			}else{
				$session->message("Something went wrong with removing this member.");
				redirect_to($_SERVER['PHP_SELF']."?action=members&member={$member}&error".$last_page);
			}
		}elseif(isset($cORr_visibility)){
			
			// This checks whether this request is comeing from the
			// all commentsORreplies page or from the member's commentsANDreplies page
			$go_here = (isset($_REQUEST['from_allCommentsORreplies']) ? "all_commentsORreplies={$this_commentORreply}" : "commentsANDreplies={$this_commentORreply}&member={$member}");
			
			($this_commentORreply == "comments" ? $comments_3->visible = $cORr_visibility : $replies_3->visible = $cORr_visibility);
			
			if($this_commentORreply == "comments"){
				//echo "<h2>{$this_commentORreply}</h2>";
				$database->all_Queries("LOCK TABLES comment WRITE, reply WRITE");
				if($comments_3->update($commentORreply_tableID, $db_field="c_id")){
					$replies_1->update_multiple($table="reply", $change_field="visible", $cORr_visibility, $where_this_field="id4comment_tb", $commentORreply_tableID);
				
					// If update chain was successful
					$database->all_Queries("UNLOCK TABLES");
					
					$session->message("Changes has successfully been made to this comment.");
					log_file('Change', "{$session->admin_username} made some changes to a comment.");
					redirect_to($_SERVER['PHP_SELF']."?{$go_here}&action=members&success".$commentORreply_last_page);
				}else{
					// If update chain was failed
					$database->all_Queries("UNLOCK TABLES");
					$session->message("Failed to make this change.");
					redirect_to($_SERVER['PHP_SELF']."?{$go_here}&action=members&error".$commentORreply_last_page);
				}
				
			}else{
				
				if($replies_3->update($commentORreply_tableID, $db_field="reply_id")){
					
					$session->message("Changes has successfully been made to this reply.");
					log_file('Change', "{$session->admin_username} made some changes to a reply.");
					redirect_to($_SERVER['PHP_SELF']."?{$go_here}&action=members&success".$commentORreply_last_page);
				}else{
					$session->message("Failed to make this change.");
					redirect_to($_SERVER['PHP_SELF']."?{$go_here}&action=members&error".$commentORreply_last_page);
				}
			}
			
		}elseif(isset($_REQUEST['delete_commentORreply'])){
			
			// This checks whether this request is comeing from the
			// all commentsORreplies page or from the member's commentsANDreplies page
			$go_here = ($_REQUEST['delete_commentORreply'] == "from_allCommentsORreplies" ? "all_commentsORreplies={$this_commentORreply}" : "commentsANDreplies={$this_commentORreply}&member={$member}");
			
			if($this_commentORreply == "comments"){
				
				if($comments_1->delete($commentORreply_tableID, $db_field="c_id", $multiple=false)){
					$replies_1->delete($commentORreply_tableID, $db_field="id4comment_tb", $multiple=true);
				
					$likes->delete($commentORreply_tableID, $db_field="comment_id", $multiple=true);
					
					$database->all_Queries("delete from joincandr where comment_id={$commentORreply_tableID}");
					
					$session->message("This comment has successfully been deleted.");
					log_file('Delete', "{$session->admin_username} removed a comment.");
					redirect_to($_SERVER['PHP_SELF']."?{$go_here}&action=members&success".$commentORreply_last_page);
				}else{
					$session->message("Failed to make this change.");
					redirect_to($_SERVER['PHP_SELF']."?{$go_here}&action=members&error".$commentORreply_last_page);
				}
				
			}else{
				
				if($replies_1->delete($commentORreply_tableID, $db_field="reply_id", $multiple=false)){
					$database->all_Queries("delete from joincandr where reply_id={$commentORreply_tableID}");
					
					$session->message("This reply has successfully been deleted.");
					log_file('Delete', "{$session->admin_username} removed a reply.");
					redirect_to($_SERVER['PHP_SELF']."?{$go_here}&action=members&success".$commentORreply_last_page);
				}else{
					$session->message("Failed to make this change.");
					redirect_to($_SERVER['PHP_SELF']."?{$go_here}&action=members&error".$commentORreply_last_page);
				}
			}
		}
		
		echo "</div>";
	}
?>