
<?php

	function display_for_pages(){
		global $database;
		global $session;
			
		
		// Don't touch this, determines the current action
		$this_action = $_REQUEST['action'];
		
		// This variable $menu will feed default, other pages
		// & new pages for navigation
		$menu;
		( isset($_REQUEST['menu']) || !empty($_REQUEST['menu']) && is_numeric($_REQUEST['menu']) ) ? $menu=$_REQUEST['menu'] : false;
		
		$submenu;
		if(!isset($_REQUEST['submenu'])){
			// Do nothing.
		}else{
			( !empty($_REQUEST['submenu']) && is_numeric($_REQUEST['submenu']) ) ? $submenu=$_REQUEST['submenu'] : false;
		}
		
		// Caption for page level
		@$btn_caption_1	= $_REQUEST['save_pageCaption'];
		// Caption for sub page level
		@$btn_caption_2	= $_REQUEST['save_subPage_caption'];
		
		@$btn_page		= $_REQUEST['save_pageContent'];
		@$btn_subPage	= $_REQUEST['save_subPage_content'];
		
		@$this_caption_btn	= (isset($btn_caption_2) ? $btn_caption_2 : $btn_caption_1);
		@$this_page_btn		= (isset($btn_subPage) ? $btn_subPage : $btn_page);
		
		@$caption_fieldID	= $_REQUEST['caption_id'];
		@$images_fieldID	= $_REQUEST['txt_imageID'];
		@$body_fieldID		= $_REQUEST['body_id'];
		
		$change_caption = (isset($btn_caption_2) ? new subPages_captionManager() : new pages_captionManager());
			@$change_caption->cap_id	= $caption_fieldID;
			(isset($btn_caption_2) ? $change_caption->subPage_id = $submenu : $change_caption->page_id = $menu);
			@$change_caption->caption	= $_REQUEST['caption'];
		
		
		// INITIATE IMAGES FOR THE CONTENT
		$change_image;
		if(isset($btn_subPage)){
			if(isset($images_fieldID)){
				@$change_image = subPages_imageManager::find_by_id($images_fieldID, $field_name="id");
			}
		}else{
			if(isset($images_fieldID)){
				@$change_image = pages_imageManager::find_by_id($images_fieldID, $field_name="id");
			}
		}
			//@$change_image->id = $images_fieldID;
			@$change_image->page_bodyID = $body_fieldID;
		
		
		// INITIATE THE CONTENT FOR THE BODY
		$change_body;
		if(isset($btn_subPage)){
			if(isset($body_fieldID)){
				@$change_body = subPages_bodyManager::find_by_id($body_fieldID, $field_name="id");
			}
		}else{
			if(isset($body_fieldID)){
				@$change_body = pages_bodyManager::find_by_id($body_fieldID, $field_name="id");
			}
		}
			//@$change_body->id = $body_fieldID;
			@$change_body->captionID = $caption_fieldID;
			/*@$change_body->text_1	= $_REQUEST['text_1'];
			@$change_body->text_2	= $_REQUEST['text_2'];
			@$change_body->text_3	= $_REQUEST['text_3'];
			@$change_body->text_4	= $_REQUEST['text_4'];
			@$change_body->text_5	= $_REQUEST['text_5'];
			@$change_body->text_6	= $_REQUEST['text_6'];*/
			
			$empty_bodyFields		= array();
			
			for($i=1; $i<7; $i++){
				$image_num	= "image_$i";
				$text_num	= "text_$i";
				@$file_num	= $_FILES['image_'.$i];
				@$change_body->$text_num = $_REQUEST['text_'.$i];
				//echo $change_body->$text_num;
				if(!empty($file_num['name'])){
					$fieldANDvalues = array("temp_path"=>"tmp_name", "{$image_num}"=>"name");
					// $change_image->attach_pageImg($file_num, $i);
					$change_image->get_extension($file_num, $fieldANDvalues);
					$this_num = $i;
				}else{
					/*if(!empty($_REQUEST['image_'.$i])){
						@$change_image->$image_num = $_REQUEST['image_'.$i];
						//echo $change_image->$image_num;
					}*/
					if(empty($_REQUEST['text_'.$i])){
						$empty_bodyFields[] = $i;
					}
				}
			}
			@$change_image->visible	= $_REQUEST['contImage_visibilty'];
			@$change_body->visible	= $_REQUEST['contText_visibilty'];
		
		
		// INITIATE THE LINK SECTION
		$change_link;
		if(isset($body_fieldID)){
			$link = pages_linkConts_toSubconts::find_by_id($body_fieldID, $field_name="subpage_id");
			if(!empty($link->id)){
				@$change_link = $link;
			}else{
				@$change_link = new pages_linkConts_toSubconts();
			}
		}
			// $change_link->id = $_REQUEST['id'];
			for($i=0; $i<4; $i++){
				$submenu_id = "submenu_id_{$i}";
				// @$change_link->$submenu_id = (!is_null($_REQUEST['submenu_id_'.$i]) ? $_REQUEST['submenu_id_'.$i] : false);
				$this_submenuID;
				if(!empty($_REQUEST[$submenu_id])){
					@$change_link->$submenu_id = $_REQUEST[$submenu_id];
					// @$this_submenuID = $_REQUEST[$submenu_id];
				}
				if(!empty($change_link->$submenu_id)){
					@$this_submenuID = @$change_link->$submenu_id;
				}
				
				$link_name = "link_name_{$i}";
				@$change_link->$link_name = (!is_null($_REQUEST['name_link_'.$i]) ? $_REQUEST['name_link_'.$i] : false);
			}
			@$change_link->menu_id		= $_REQUEST['link_to_thisMenu'];
			$change_link->subpage_id	= $body_fieldID;
			@$change_link->visible		= $_REQUEST['contLink_visibility'];
		
		
		$subPage_active = (isset($btn_caption_2) || isset($btn_subPage) ? "&submenu={$submenu}" : false);
		
		
		if(isset($body_fieldID)){
			if(!empty($this_submenuID)){
				@$this_submenu = sub_navigationManager::find_by_id($this_submenuID, $field_name="id");
				$this_menu = navigationManager::find_by_id($this_submenu->page_menu_id, $field_name="id");
			}
		}
		
		
		
		echo show_navigation($this_action, $default_subPage=true);
		echo show_sub_navigation($this_action);
		
		
		
		echo "<div class=\"handle_requests\">";
		
		
			//////////////////////////////////////////
			//		PROCESS THE FORM FROM PAGE		//
			//////////////////////////////////////////
			
			if(isset($this_caption_btn)){
				if( $change_caption->update($caption_fieldID, $db_field="cap_id") ){
					$session->message("This page: Caption on this page has successfully been changed.");
					log_file('Change', "{$session->admin_username} made some changes to a page.");
					redirect_to($_SERVER['PHP_SELF']."?action=pages&menu={$menu}{$subPage_active}&success");
					
				}else{
					$session->message("Failed to change page.");
					redirect_to($_SERVER['PHP_SELF']."?action=pages&menu={$menu}{$subPage_active}&error");
				}
			}elseif(isset($this_page_btn)){
				// Save requests for the image
				@$use_num = "image_$this_num";
				if(!empty($change_image->$use_num)){
					$change_image->save($this_num);
				}else{
					// There's always a visibility value coming through, go ahead & update.
					$pageORsubpage_imgTable = (isset($btn_subPage) ? "subpages_images" : "pages_images");
					$sql_1 = "update {$pageORsubpage_imgTable} set visible={$_REQUEST['contImage_visibilty']} where id={$images_fieldID}";
					mysql_query($sql_1);
					
					for($j=0; $j<count($empty_bodyFields); $j++){
						$empty_image = "image_{$empty_bodyFields[$j]}";
						// Make sure first, an image is available
						if(!empty($change_image->$empty_image)){
							$file_exists = $change_image->image_path($change_image->$empty_image);
							file_exists($file_exists) ? unlink($file_exists) : false;
						}
						$sql_2 = "update {$pageORsubpage_imgTable} set {$empty_image}=\"\" where id={$images_fieldID}";
						mysql_query($sql_2);
					}
				}
				
				// Save requests for the texts
				$change_body->update($body_fieldID, $db_field="id");
				
				// Save requests for the link
				if(is_null($change_link->id)){
					// Don't save when no subpage was not selected or the subpage value was empty
					if(empty($_REQUEST['submenu_id_1']) && empty($_REQUEST['submenu_id_2']) && empty($_REQUEST['submenu_id_3'])){
						// Do nothing
					}else{
						$change_link->create();
						$this_menu->menu_visible = 1;
						$this_submenu->sub_menu_visible = 1;
						$this_menu->update($this_menu->id, $db_field="id");
						$this_submenu->update($this_submenu->id, $db_field="id");
					}
				}else{
					if(empty($_REQUEST['submenu_id_1']) && empty($_REQUEST['submenu_id_2']) && empty($_REQUEST['submenu_id_3'])){
						// Do nothing
					}else{
						$change_link->update($body_fieldID, $db_field="subpage_id");
						$this_menu->menu_visible = 1;
						$this_submenu->sub_menu_visible = 1;
						$this_menu->update($this_menu->id, $db_field="id");
						$this_submenu->update($this_submenu->id, $db_field="id");
					}
				}
				
				// Do this when the above was successful
				if($change_image->complete >= 1 || $database->get_affectedRow() >= 1){
					$session->message("This page: Content on this page has successfully been changed.");
					log_file('Change', "{$session->admin_username} made some changes to a page.");
					redirect_to($_SERVER['PHP_SELF']."?action=pages&menu={$menu}{$subPage_active}&success");
				}else{
					$session->message(join("<br />", $change_image->errors));
					// $session->message("A text was not entered or failed to change page.");
					redirect_to($_SERVER['PHP_SELF']."?action=pages&menu={$menu}{$subPage_active}&error");
				}
				
			}elseif(isset($_REQUEST['unlinkTo_subpage'])){
				$this_submenu->sub_menu_visible = 0;
				$this_submenu->update($this_submenu->id, $db_field="id");
				// echo "<h2>".$this_submenu->sub_menu_visible."</h2>";
				if($change_link->delete($body_fieldID, $db_field="subpage_id", $multiple=false)){
					$session->message("This page: You have successfully unlinked to a subpage.");
					log_file('Unlink', "{$session->admin_username} cancelled a link to a subpage.");
					redirect_to($_SERVER['PHP_SELF']."?action=pages&menu={$menu}{$subPage_active}&success");
				}else{
					$session->message("Failed to cancel the link to a subpage.");
					redirect_to($_SERVER['PHP_SELF']."?action=pages&menu={$menu}{$subPage_active}&error");
				}
			}
			
			
			// SHOW THE FORM DEPENDING ON WHAT LINK WAS CLICKED'menu/submenu'
			// AND SEND ITS DATA TO THE ABOVE SCRIPTS TO PROCESS
			if(isset($submenu)){
				//echo "<h3>Submenu is set.</h3>";
				echo form_4_sub_pagesMenu($submenu, $menu);
			}elseif(isset($menu)){
				//echo "<h3>Submenu is not set.</h3>";
				echo form_4_pagesMenu($menu);
			}
		
		echo "</div>";
		
	}
?>