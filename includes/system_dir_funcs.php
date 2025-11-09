<?php
	
	function edit_system_dir(){
		
		@$perform = $_GET['perform'];
		
		$output = "<nav id=\"admin_profile_menu\"><ul>";
			$output .= "<li><a href=\"";
			$output .= $_SERVER['PHP_SELF'];
			$output .= "?system_dir=admin_profile&perform=new_profile\"";
			$output .= ($perform == "new_profile" ? " class=\"selected\"" : false);
			$output .= ">New Profile</a></li>";
			
			$output .= "<li><a href=\"";
			$output .= $_SERVER['PHP_SELF'];
			$output .= "?system_dir=admin_profile&perform=change_profile\"";
			$output .= ($perform == "change_profile" ? " class=\"selected\"" : false);
			$output .= ">Change Profile</a></li>";
			
			$output .= "<li><a href=\"";
			$output .= $_SERVER['PHP_SELF'];
			$output .= "?system_dir=admin_profile&perform=privileges\"";
			$output .= ($perform == "privileges" ? " class=\"selected\"" : false);
			$output .= ">Regulate Privileges</a></li>";
			
			// $output .= "<li><a href=\"";
			// $output .= $_SERVER['PHP_SELF'];
			// $output .= "?system_dir=admin_profile&perform=del_privi\"";
			// $output .= ($perform == "del_privi" ? " class=\"selected\"" : false);
			// $output .= ">Remove Privilege</a></li>";
		$output .= "</ul></nav>";
		
		return $output;
		
	}
	
	
	function display_for_adminProfile(){
		global $database;
		global $session;
	
		$perform	= $_GET['perform'];
		
		@$admin_uID	= $_REQUEST['user_id'];
		
		$admin_user			= isset($admin_uID) ? admin_Users::find_by_id($admin_uID, $field_name="admin_id") : new admin_Users();
		
		$admin_formalInfo	= isset($admin_uID) ? admin_formalInfo::find_by_id($admin_uID, $field_name="admin_userID") : new admin_formalInfo();
	
		@$username		= $_POST['admin_uname'];
		@$firstname		= $_POST['admin_firstName'];
		@$othernames	= $_POST['admin_otherNames'];
		@$password		= $_POST['admin_pass'];
		@$privilege		= $_POST['admin_privi'];
		@$suspend		= $_POST['admin_suspend'];
		
		$errors = array();
		$required_fields = array('admin_uname', 'admin_pass');
		$error = array_merge($errors, check_required_fields($required_fields, $_POST));
		
		$find_user = admin_Users::authenticate($username, $password);
		
		// &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
		// &&&&&&&	ASSIGN ADMIN USER AND FORMAL INFO DB ORIENTATION	&&&&&&&
		/* && */// $admin_user->admin_id	= $username;
		/* && */$admin_user->username	= $database->escape_value($username);
		/* && */if(!empty($password)){
		/* && */	$admin_user->password = $database->escape_value(sha1($password));
		/* && */}
		/* && */$admin_user->privilege	= $privilege;
		/* && */$admin_user->suspend	= $suspend;
		// &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
		/* && */// $admin_formalInfo->id	= $firstname;
		/* && */$admin_formalInfo->first_name	= $database->escape_value($firstname);
		/* && */$admin_formalInfo->other_names	= $database->escape_value($othernames);
		// &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
		// &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
	
		echo edit_system_dir();
		
		echo "<div class=\"handle_requests\">";
		
			if(isset($_POST['newAdmin_profile_btn'])){
				if(empty($error)){
					if(empty($find_user)){
						if($admin_user->create()){
							$admin_formalInfo->admin_userID	= $admin_user::$new_id;
							// echo $admin_user::$new_id;
							if($admin_formalInfo->create()){
								$session->message("New Profile: A new Administrator has successfully been created.");
								log_file('Change', "{$session->admin_username} added a new Administrator.");
								redirect_to($_SERVER['PHP_SELF']."?system_dir=admin_profile&perform=new_profile&success");
							}else{
								$session->message("Failed to add new Administrator.");
								redirect_to($_SERVER['PHP_SELF']."?system_dir=admin_profile&perform=new_profile&error");
							}
						}
					}else{
						$session->message("User already exist or another person has same details. This process has failed, try again.");
						redirect_to($_SERVER['PHP_SELF']."?system_dir=admin_profile&perform=new_profile&other_message=user_exists");
					}
				}else{
					$count_errors;
					$errors_noun;
					$quantity_noun;
					if(count($error) == 1){
						$count_errors	= 1;
						$errors_noun	= "field";
						$quantity_noun	= "was";
					}else{
						$count_errors	= count($error);
						$errors_noun	= "fields";
						$quantity_noun	= "were";
					}
					echo "";
					$session->message("{$count_errors} important {$errors_noun} {$quantity_noun} left empty. This process did not complete, try again.");
					redirect_to($_SERVER['PHP_SELF']."?system_dir=admin_profile&perform=new_profile&other_message=empty_fields");
				}
			}elseif(isset($_GET['delAdmin_profile_btn'])){
			
				$admin_formalInfo->delete($admin_uID, $db_field="admin_userID", $multiple=false);
				
				if($admin_user->delete($admin_uID, $db_field="admin_id", $multiple=false)){
					$session->message("This Administrator has successfully been deleted.");
					log_file('Delete', "{$session->admin_username} removed an Administrator.");
					redirect_to($_SERVER['PHP_SELF']."?system_dir=admin_profile&perform=change_profile&success");
				}else{
					$session->message("Something went wrong with removing this Administrator.");
					redirect_to($_SERVER['PHP_SELF']."?system_dir=admin_profile&perform=change_profile&error");
				}
				
			}elseif(@$_POST['changeAdmin_profile_btn']){
				
				// $admin_formalInfo->update($admin_uID, $db_field="admin_userID");
				if($admin_user->update($admin_uID, $db_field="admin_id") || $admin_formalInfo->update($admin_uID, $db_field="admin_userID")){
					$session->message("Changes has successfully been made to this Administrator.");
					log_file('Change', "{$session->admin_username} made some changes to an Administrator.");
					redirect_to($_SERVER['PHP_SELF']."?system_dir=admin_profile&perform=change_profile&success");
				}else{
					$session->message("Failed to make this change.");
					redirect_to($_SERVER['PHP_SELF']."?system_dir=admin_profile&perform=change_profile&error");
				}
			}
		
			if(isset($perform)){
				if($perform == "change_profile"){
					echo adminProfile_change_form($admin_uID);
				}elseif($perform == "privileges"){
					echo adminProfile_privileges_form();
				}/* elseif($perform == "del_privi"){
					echo adminProfile_delPrivi_form();
				} */else{
					//echo $message;
					echo adminProfile_new_form(@$_GET['other_message']);
				}
			}
		echo "</div>";
	
	}
	
?>