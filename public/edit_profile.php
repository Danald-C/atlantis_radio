<?php
	require_once("../includes/all_includes.php");
	
	$misceObjs->set_title("Edit Profile");
?>

<?php if (!$session->is_logged_in()) { redirect_to("index.php"); } ?>

<?php
	// $max_file_size = 1048576;
	
	if(isset($_POST['submit_profilePic'])){
		$photo = new Photographs();
		
		$user_id = $_POST['users_id'];
		
		$fieldANDvalues_1 = array("temp_path"=>"tmp_name", "file_name"=>"name", "file_type"=>"type", "file_size"=>"size");
		$profile_img_sent;
		if(!empty($_FILES['profile_pic']['tmp_name'])){
			// $photo->attach_file($_FILES['profile_pic']);
			$photo->get_extension($_FILES['profile_pic'], $fieldANDvalues_1);
			$profile_img_sent = 1;
		}else{
			$profile_img_sent = 0;
		}
		
		$photo->visible = $_POST['profilePic_visible'];
		$photo->users_id = $user_id;
		
		
		//	**************************************	//
		//	**************************************	//
		//	** UPDATE THE USER FIRST **	//
		$update_user = Users::find_by_id($user_id, $uni_id="userID");
		if(!empty($_POST['username'])){
			$update_user->username = $_POST['username'];
			$session->edit_profilePic(false, $update_user->username);
		}else{
			$update_user->username;
		}
		if($_POST['em'] == 1){
			$update_user->email = "";
		}elseif(!empty($_POST['email'])){
			$update_user->email = $_POST['email'];
		}
		// (!empty($_POST['email'])) ? $update_user->email=$_POST['email'] : $update_user->email;
		$update_user->dom;
		
			//	** UPDATE THE FORMAL INFO NEXT **	//
			$formalInfo = formalInfo::find_by_id($user_id, $uni_id="users_id");
			$update_formalInfo;
			// If record'formal info' exist for a user
			// then update
			if(!empty($formalInfo->users_id)){
				$update_formalInfo = $formalInfo;
			}else{
				// Otherwise create a new record'formal info'
				// and use this id
				$update_formalInfo = new formalInfo();
				$update_formalInfo->users_id = $user_id;
			}
			
			$formalInfo_val_changed;
			$formalInfo_emptyVals = array("fn", "ln", "cmp", "wbs", "cnt", "phn", "dsc");
			$formalInfo_postVals = array("first_name", "other_names", "company", "website", "country", "phone", "description");
			/* foreach($formalInfo_postVals as $formalInfo){
				if(!empty($_POST[$formalInfo])){
					$update_formalInfo->$formalInfo = $_POST[$formalInfo];
					$formalInfo_val_changed = 1;
				}
			} */
			for($i=0; $i<count($formalInfo_postVals); $i++){
				if(isset($_POST[$formalInfo_postVals[$i]])){
					if($_POST[$formalInfo_emptyVals[$i]] == 1){
						$update_formalInfo->$formalInfo_postVals[$i] = "";
						$formalInfo_val_changed = 1;
					}elseif(!empty($_POST[$formalInfo_postVals[$i]])){
						$update_formalInfo->$formalInfo_postVals[$i] = $_POST[$formalInfo_postVals[$i]];
						$formalInfo_val_changed = 1;
					}
				}
			}
			
			$formal_info_img = formalInfo_compImg::find_by_id($update_formalInfo->formal_infoID,  $uni_id="formal_info_id");
			$update_formal_info_img;
			if(!empty($formal_info_img->formal_info_id)){
				$update_formal_info_img = $formal_info_img;
			}else{
				$update_formal_info_img = new formalInfo_compImg();
				$update_formal_info_img->formal_info_id = $_POST['formalInfo_id'];
			}
			
			$fieldANDvalues_2 = array("temp_path"=>"tmp_name", "file_name"=>"name");
			$comp_img_sent;
			if(!empty($_FILES['comp_img']['tmp_name'])){
				// $update_formal_info_img->attach_file($_FILES['comp_img']);
				$update_formal_info_img->get_extension($_FILES['comp_img'], $fieldANDvalues_2);
				$comp_img_sent = 1;
			}else{
				$comp_img_sent = 0;
			}
			$update_formal_info_img->visible = $_POST['comp_img_visible'];
			//$message = "New user details updated.";
			//	**************************************	//
			//	**************************************	//
		
		$photo->save($profile_img_sent);
		$update_user->update($update_user->userID, $db_field="userID");
		
		// Did the user type in something inside the formal fields?
		if(@$formalInfo_val_changed == 1){
			$update_formalInfo->update_formalInfo();
		}
		
		$update_formal_info_img->save($comp_img_sent);
		
		
		$combine_all_messages = array();
		
		$regular_successMessages = "Current process has been completed.";
		
		foreach($photo->success as $photo_success){
			$combine_all_messages[] = successANDfailed_messages($photo_success, $failed="");
		}
		foreach($update_formalInfo->success as $update_formalInfo_success){
			$combine_all_messages[] = successANDfailed_messages($update_formalInfo_success, $failed="");
		}
		foreach($update_formal_info_img->success as $update_formal_info_img_success){
			$combine_all_messages[] = successANDfailed_messages($update_formal_info_img_success, $failed="");
		}
		
		foreach($update_formalInfo->errors as $update_formalInfo_error){
			$combine_all_messages[] = successANDfailed_messages($success="", $update_formalInfo_error);
		}
		foreach($photo->errors as $photo_error){
			$combine_all_messages[] = successANDfailed_messages($success="", $photo_error);
		}
		foreach($update_formal_info_img->errors as $update_formal_info_img_error){
			$combine_all_messages[] = successANDfailed_messages($success="", $update_formal_info_img_error);
		}
		
		$combine_all_messages[] = successANDfailed_messages($regular_successMessages, $failed="");
		
		$session->message($combine_all_messages);
		redirect_to("edit_profile.php");
	}elseif(isset($_POST['finish_update'])){
		redirect_to("index.php");
	}else{
		
	}
	
	$user			= Users::find_by_id($session->user_id, $uni_id="userID");
	$profile_pic_img= Photographs::find_by_id($user->userID,  $uni_id="users_id");
	
	$formal_info	= formalInfo::find_by_id($session->user_id,  $uni_id="users_id");
	$formal_info_img= formalInfo_compImg::find_by_id($formal_info->formal_infoID,  $uni_id="formal_info_id");
	
	// Grab the visible value & assign to the session
	$session->all_visible(@$profile_pic_img->visible);
	$session->edit_profilePic(@$profile_pic_img->file_name, false);
?>

<?php
	require_once("_layouts/header.php");
	//include_layout_template('header.php');
?>

<?php
	//require_once("_layouts/navigation.php");
	include_layout_template('navigation.php');
?>

<div id="custom_checkbox">
	<div class="group_checkbox">
		<label class="checkbox_container" title="Delete/Remove">
			<input type="checkbox" id="delete">
			<span class="checkbox_checkmark"></span>
			<span class="tooltip_text">Empty this box or show nothing.</span>
		</label>
		<label class="checkbox_container" title="Edit/Change">
			<input type="checkbox" id="change">
			<span class="checkbox_checkmark"></span>
			<span class="tooltip_text">Edit or change texts in this box.</span>
		</label>
	</div>
</div>
<article class="profilePic_content">
	<section>
    	<h3>Fill in the form below correctly &amp; click save after.</h3>
        <span><?php echo output_message($message); ?></span> 
    	<form action="edit_profile.php" enctype="multipart/form-data" method="POST">
           <!--<input type="hidden" name="MAX_FILE_SIZE" value="<?php //echo $max_file_size; ?>" />-->
            <input type="hidden" name="users_id" value="<?php echo $session->user_id; ?>" />
            Profile Picture:
			<!-- "_userprofileimages/{$profile_pic_img->file_name}" -->
            <div class="profilePic" title="<?php echo (@$profile_pic_img->visible == 1) ? "Change Picture" : "Select Picture"; ?>" style="background-image: url(<?php echo (@$profile_pic_img->visible == 1) ? $misceObjs->gen_srcAttr($subdir, $src="_userprofileimages/{$profile_pic_img->file_name}") : "_images/user_icon_BGcolor.png"; ?>);">
                <input type="file" name="profile_pic" />
                Visible?:<br />
                <p>
                	<label for="yes">
                    	<input type="radio" id="yes" name="profilePic_visible" value="1" <?php if (@$profile_pic_img->visible == 1) { echo "checked"; } ?> /> Yes
                    </label>
                    &nbsp;
                    <label for="no">
                    	<input type="radio" id="no" name="profilePic_visible" value="0" <?php if (@$profile_pic_img->visible == 0) { echo "checked"; } ?> /> No
                    </label>
                </p>
            </div>
           
			<span class="comp_info">
				<input type="hidden" name="fn" />
				<input type="text" name="first_name" placeholder="<?php echo (!empty($formal_info->first_name)) ? $formal_info->first_name : "Firstname..."; ?>" />
			</span>
		   
			<span class="comp_info">
				<input type="hidden" name="ln" />
				<input type="text" name="other_names" placeholder="<?php echo (!empty($formal_info->other_names)) ? $formal_info->other_names : "Other names..."; ?>" />
			</span>
			<span class="comp_info">
				<input type="text" name="username" placeholder="<?php echo $user->username; ?>" <?php echo (!empty($user->username)) ? "" : "required"; ?> />
			</span>
			<span class="comp_info optional">
				<input type="hidden" name="em" />
				<input type="email" name="email" alt="me@host.com..." placeholder="<?php echo (!empty($user->email)) ? $user->email : false; ?>" <?php echo (!empty($user->email)) ? "" : "required"; ?> />
			</span>
			
			<br class="clear" />
			
           <fieldset>
	            <legend>optional</legend>
				<div class="comp_info_container">
					<span class="comp_info optional">
						<input type="hidden" name="cmp" />
						<input type="text" name="company" alt="Company name..." placeholder="<?php echo (!empty($formal_info->company)) ? $formal_info->company : false; ?>" />
					</span>
					<span class="comp_info optional">
						<input type="hidden" name="wbs" />
						<input type="text" name="website" alt="www.yourcompany.com..." placeholder="<?php echo (!empty($formal_info->website)) ? $formal_info->website : false; ?>" />
					</span>
					<span class="comp_info">
						<input type="text" name="country" placeholder="<?php echo (!empty($formal_info->country)) ? $formal_info->country : "Country..."; ?>" />
					</span>
					<span class="comp_info optional">
						<input type="hidden" name="phn" />
						<input type="tel" name="phone" alt="Phone Number..." placeholder="<?php echo (!empty($formal_info->phone)) ? $formal_info->phone : false; ?>" />
					</span>
					<span class="comp_info optional">
						<input type="hidden" name="dsc" />
						<textarea name="description" alt="Describe your company..." placeholder="<?php echo (empty($formal_info->description)) ? false : $formal_info->description; ?>"><?php //echo $formal_info->description; ?></textarea>
					</span>
				</div>
				
				<h4>An image to represent your company.</h4>
				<div class="comp_img_container" title="<?php echo (@$formal_info_img->visible == 1) ? "Change Picture" : "Select Picture"; ?>" style="background-image: url(<?php echo (@$formal_info_img->visible == 1) ? "_images/pages/aside_membersInfo/{$formal_info_img->file_name}" : "_images/pages/aside_membersInfo/No_Image.png"; ?>);">
					<input type="hidden" name="formalInfo_id" value="<?php echo $formal_info->formal_infoID; ?>" />
					<input type="file" name="comp_img" />
					<span class="radio_txt">Show?</span>
					<label class="radio_container">Yes
						<input type="radio" name="comp_img_visible" value="1" <?php if (@$formal_info_img->visible == 1) { echo "checked"; } ?> />
						<span class="radio_checkmark"></span>
					</label>
					<label class="radio_container">No
						<input type="radio" name="comp_img_visible" value="0" <?php if (@$formal_info_img->visible == 0) { echo "checked"; } ?> />
						<span class="radio_checkmark"></span>
					</label>
				</div>
           </fieldset>
           
           <input type="submit" name="submit_profilePic" value="Save" />
           <input type="submit" name="finish_update" value="Finish" />
                    	<!--<a href="index.php">Finish</a>-->
        </form>
    </section>
</article>

<?php
	//require_once("_layouts/footer.php");
	include_layout_template('footer.php');
?>