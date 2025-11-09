<?php
	//	///////////////////////////////////////////	//
	/*	***	SYSTEM DIRECTORIES FORM FUNCTIONS	***	*/
	//	///////////////////////////////////////////	//
	function adminProfile_form_function($user_id){
		global $database;
		global $session;

		$admin_user			= (!empty($user_id) ? admin_Users::find_by_id($user_id, $field_name="admin_id") : false);
		$admin_formalInfo	= (!empty($user_id) ? admin_formalInfo::find_by_id($user_id, $field_name="admin_userID") : false);
	
		$output = "<form action=\"\" method=\"post\">";
				
			@$output .= "<input type=\"text\" name=\"admin_uname\" class=\"required\" value=\"{$admin_user->username}\" placeholder=\"Your Username here..\" required />";
			
			@$output .= "<input type=\"text\" name=\"admin_firstName\" value=\"{$admin_formalInfo->first_name}\" placeholder=\"Your Firstname here..\" />";
			
			@$output .= "<input type=\"text\" name=\"admin_otherNames\" value=\"{$admin_formalInfo->other_names}\" placeholder=\"Your Lastname here..\" />";
			
			// IN THE FUTURE, ISOLATE THE PASSWORD FROM THIS FORM
			// BUILD A SEPARATE FORM FOR IT REQUIRING CURRENT & NEW PASSWORD
			@$output .= "<input type=\"password\" class=\"required\" name=\"admin_pass\" value=\"";
			// @$output .= sha1($admin_user->password);
			@$output .= "\" placeholder=\"Your Password here..\" /><br />";
			
			 // || $admin_user->privilege != 0
			if($session->admin_user_id != $user_id){
				// TAKE THESE OUT IN THE FUTURE INTO THE privileges TAB
				// AND ELABORATE/EXPAND ON IT e.g add/remove admin accounts, add/remove
				// privileges to an admin, allow/disallow the right to manipulate public
				// members etc
				$output .= "Add privilege? &nbsp;&nbsp;&nbsp;&nbsp;";
				$output .= "<label for=\"admin_privi_no\">No</label>";
				$output .= "<input type=\"radio\" name=\"admin_privi\" value=\"0\" id=\"admin_privi_no\"";
				@$output .= ($admin_user->privilege == 0 ? " checked" : false);
				$output .= " /> &nbsp;&nbsp;&nbsp;&nbsp;";
				
				$output .= "<label for=\"admin_privi_yes\">Yes</label>";
				$output .= "<input type=\"radio\" name=\"admin_privi\" value=\"1\" id=\"admin_privi_yes\"";
				@$output .= ($admin_user->privilege == 1 ? " checked" : false);
				$output .= " /><br />";
				
				
				if(!empty($user_id)){
					$output .= "Suspend account? &nbsp;&nbsp;";
					$output .= "<label for=\"admin_suspend_no\">No</label>";
					$output .= "<input type=\"radio\" name=\"admin_suspend\" value=\"0\" id=\"admin_suspend_no\"";
					@$output .= ($admin_user->suspend == 0 ? " checked" : false);
					$output .= " /> &nbsp;&nbsp;";
					
					$output .= "<label for=\"admin_suspend_yes\">Yes</label>";
					$output .= "<input type=\"radio\" name=\"admin_suspend\" value=\"1\" id=\"admin_suspend_yes\"";
					@$output .= ($admin_user->suspend == 1 ? " checked" : false);
					$output .= " />";
				}
			}
			
			if( @$admin_user->privilege != 1 || ($admin_user->privilege == 1 && $session->admin_user_id == $user_id) ){
				$output .= "<input type=\"submit\"";
				if(!empty($user_id)){
					$output .= " name=\"changeAdmin_profile_btn\" value=\"Change Administrator\"";
				}else{
					$output .= " name=\"newAdmin_profile_btn\" value=\"Add new Administrator\"";
				}
				$output .= " />";
			}
				
			if($session->admin_user_id != $user_id && @$admin_user->privilege != 1){
				if(!empty($user_id)){
					// $output .= "<input type=\"submit\" name=\"delAdmin_profile_btn\" value=\"Remove Administrator\" />";
					$output .= "<a href=\"{$_SERVER['PHP_SELF']}?system_dir=admin_profile&perform=change_profile&user_id={$admin_user->admin_id}&delAdmin_profile_btn\"";
					$output .= " style=\"display: block; background: rgba(255, 50, 50, .5); color: #fff; width: 250px; margin: 10px 0; padding: 10px; text-align: center;\"";
					$output .= " onClick=\" return Delete();\">Remove this Administrator</a>";
				}
			}
		
		$output .= "</form>";
		
		return $output;
		
	}
	
	
	
	function adminProfile_new_form($form_mess){
		global $database;
		global $session;
		global $message;
		
		$output = "<div id=\"adminProfile_new\">";
		
			if(isset($form_mess)){
				$output .= "<span class=\"";
				if($form_mess == "empty_fields"){
					$output .= "required_fields";
				}elseif($form_mess == "user_exists"){
					$output .= "user_already_exist";
				}
				$output .= "\">".output_message($message)."</span>";
			}
			
			$output .= "<p style=\"margin: 0 0 0 20px;\">Please fill in all fields. <em><strong>Note:</strong> the red asterics(*) stand for required.</em></p>";
			
			$output .= adminProfile_form_function($user_set="", $formalInfo_set="");
		
		$output .= "</div>";
		
		return $output;
					
	}
	
	
	function adminProfile_change_form($user_id){
		global $database;
		global $session;
		
		// $output = "<h2>You clicked on Change Profile</h2>";
		$select_users = admin_Users::find_all($visible_field="", $order_field="admin_id", $public = false, $like_field="", $like="", $per_page="", $offset="", $ascORdesc="");
		
		$output = "<article id=\"changeAdmin_editSpace\">";
		
			$output .= "<div id=\"list_users\" style=\"width: 250px;\">";
			while( $get_users = $database->get_selectedResults($select_users) ):
				$output .= "<a href=\"";
				$output .= $_SERVER['PHP_SELF'];
				$output .= "?system_dir=admin_profile&perform=change_profile&user_id={$get_users['admin_id']}\" class=\"changeProfile_userList ";
				$output .= ($get_users['admin_id'] == $user_id) ? "selected" : false;
				$output .= "\">{$get_users['username']}<span></span></a>";
			endwhile;
			
			$output .= "</div>";
			$output .= "<div id=\"selected_user\" style=\"width: 380px; height: 310px; background: #fff;\">";
			if(!empty($user_id)){
				$output .= adminProfile_form_function($user_id);
			}else{
				$output .= "<h3 style=\"padding: 10px;\">Select a User Name from the left space to show here.</h3>";
			}
			$output .= "</div>";
		
		$output .= "</article>";
		
		return $output;
	}
	
	
	function adminProfile_privileges_form(){
		global $database;
		global $session;
		
		$output = "<h4>Sorry, this feature is not available.</h4>";
					
		return $output;
	}
	
	
	/* function adminProfile_delPrivi_form(){
		global $database;
		global $session;
		
		$output = "<h2>You clicked on Remove Privilege</h2>";
					
		return $output;
	} */
?>