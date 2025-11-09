
<?php
	function show_navigation($this_action, $this_subPage=false){
		global $database;
		global $other_menu_display;
		
		$menu = $_REQUEST['menu'];
		
		$message = "<nav><ul class=\"menu\">";
		while( $get_menu = $database->get_selectedResults($other_menu_display) ){
			
			//if( !isset($counter)) $counter = 1;
			
			$message .= "<li ";
			if($get_menu['id'] == $menu){
				$message .= "class=\"selected_menu\"";
				// Find menu_id for this id
				//$menu_id = $get_menu['id'];
			}
			$message .= ">";
			$message .= "<a href=\"";
			$message .= $_SERVER['PHP_SELF']."?menu=";
			$message .= urlencode($get_menu['id']);
			$message .= "&action={$this_action}";
			if( $get_menu['has_submenu'] == 1 ){
				$sql = mysql_query(" select * from sub_menu where page_menu_id={$get_menu['id']} ");
				$subpage_id = $database->get_selectedResults($sql);
				$message .= "&submenu=".($this_subPage ? $subpage_id['id'] : false);
			}
			$message .= "\"";
			if( $get_menu['has_submenu'] == 1 ){
				$message .= " class=\"has_submenu\"";
			}
			$message .= ">";
			$message .= "{$get_menu['menu_name']}</a>";
			$message .= "<span></span></li>";
			
		}
		$message .= "</ul></nav>";
		
		return $message;
		
		/*$prepare_list = array();
		while( $get_menu = $database->get_associativeResults($page_menu) ){
			foreach($get_menu as $key=>$value){
				if($key == "menu_id"){
					
				}else{
					$prepare_list["$key={$value}"] = "{$key}='{$value}'";
				}
			}
		}
		echo join("<br /> ", array_keys($prepare_list));*/
		
	}
	
	function show_sub_navigation($this_action){
		global $database;
		//global $menu;
		global $sub_menu_display;
		//global $submenu;
		
		// Associated menu id coming from function above
		$menu_id = $_REQUEST['menu'];
		// This same function will send the sub menu request
		$submenu = @$_REQUEST['submenu'];
		
		
		$message = "<nav><ul class=\"submenu\">";
		while( $get_sub_menu = $database->get_selectedResults($sub_menu_display) ){
			
			if($menu_id == $get_sub_menu['page_menu_id']){
				$message .= "<li ";
				if($submenu == $get_sub_menu['id']){
					$message .= "class=\"selected_submenu\"";
					$menu_id = $get_sub_menu['page_menu_id'];
				}
				$message .= "><a href=\"";
				$message .= $_SERVER['PHP_SELF']."?menu=";
				$message .= urlencode($menu_id)."&submenu=";
				$message .= urlencode($get_sub_menu['id']);
				//$message .= "&action=navigation\">";
				$message .= "&action={$this_action}\">";
				$message .= "{$get_sub_menu['sub_menu_name']}</a>";
				$message .= "</li>";
			}
			
		}
		$message .= "</ul></nav>";
		
		return $message;	
			
	}
	
	
	
	
	
	function display_for_navigation(){
		global $database;
		global $session;
		global $message;
		global $other_menu_display;
		global $sub_menu_display;
			
		
		$this_action = $_REQUEST['action'];
		
		
		// This variable $menu will feed default, other pages
		// & new pages for navigation
		$menu;
		( isset($_REQUEST['menu']) || !empty($_REQUEST['menu']) && is_numeric($_REQUEST['menu']) ) ? $menu=$_REQUEST['menu'] : false;
		
		// Receive values for a new/edit menu
		$menu_id = @$database->escape_value($menu);
		$menu_name = @$database->escape_value($_REQUEST['menu_name']);
		$menu_visible = @$database->escape_value($_REQUEST['menu_visible']);
		
		// Prepare information to create/edit menu
		$change_menu = new navigationManager();
			$change_menu->id = $menu_id;
			$change_menu->menu_name = $menu_name;
			$change_menu->menu_visible = $menu_visible;
			
		// First check to see whether the record already exists
		// & re-assign its has_submenu field/value to the new change to be made
		(is_numeric($menu)) ? $get_has_submenu = navigationManager::find_by_id($menu, $field_name="id") : false;
		
		if(!empty($get_has_submenu->id)){
			$change_menu->has_submenu = $get_has_submenu->has_submenu;
		}

			
			
			
			
		$submenu;
		if(!isset($_REQUEST['submenu'])){
			// Do nothing.
		}else{
			( !empty($_REQUEST['submenu']) && is_numeric($_REQUEST['submenu']) ) ? $submenu=$_REQUEST['submenu'] : false;
		}
		
		// Receive values for a new/edit submenu
		$submenu_id = @$database->escape_value($submenu);
		$submenu_name = @$database->escape_value($_REQUEST['submenu_name']);
		$submenu_visible = @$database->escape_value($_REQUEST['submenu_visible']);
		
		// Prepare information to create/edit submenu
		$change_submenu = new sub_navigationManager();
			$change_submenu->id = $submenu_id;
			$change_submenu->page_menu_id = $menu;
			$change_submenu->sub_menu_name = $submenu_name;
			$change_submenu->sub_menu_visible = $submenu_visible;
		
		
		// DISPLAY NAVIGATION & SUBNAVIGATION EDITING
		echo show_navigation($this_action, $default_subPage=false);
		echo show_sub_navigation($this_action);
		/////////////////////////////////////////////
		
		
		
		echo "<div class=\"handle_requests\">";
		
		
		//////////////////////////////////////////
		//		PROCESS THE FORM FROM MENU		//
		//////////////////////////////////////////
		
		// If edit menu button is clicked & no menu name provided
		if( isset($_REQUEST['menu_edit']) && $menu_name == "" ){
			$session->message("Caution:<br />1 important field was left empty.");
			redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&error");
			
		}else{
			
			// WHEN THE EDIT EXISTING MENU BUTTON IS CLICKED
			// $_REQUEST['menu_edit'] is coming from the form in the function form_4_menu()
			if(isset($_REQUEST['menu_edit'])){
				if(strlen($menu_name) > 15){
					$session->message("Failed operation:<br />You seem to have entered more than required characters.");
					redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&error");
				}else{
					// Go ahead & update this existing menu
					if( $change_menu->update($menu, $db_field="id") ){
						$session->message("This menu: {$menu_name} has successfully been changed.");
						log_file('Change', "{$session->admin_username} made some changes to a menu.");
						redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&success");
						
					// Otherwise do this if unable to edit existing menu
					}else{
						$session->message("Failed to change menu.");
						redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&error");
					}
				}
			}
		}
		////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////
		
		
		
		//////////////////////////////////////
		//	PROCES THE FORM FROM SUBMENU	//
		//////////////////////////////////////
		
		if( isset($_REQUEST['submenu_edit']) && $submenu_name == "" ){
			$session->message("Caution:<br />1 important field was left empty.");
			redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&submenu={$submenu}&error");
			
		}else{
			
			if(isset($_REQUEST['submenu_edit'])){
				
				if(strlen($submenu_name) > 20){
				
					$session->message("Failed operation:<br />You seem to have entered more than required characters.");
					redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&submenu={$submenu}&error");
				
				}else{
					
					if( $change_submenu->update($submenu, $db_field="id") ){
						$session->message("This submenu: {$submenu_name} has successfully been changed to {$change_submenu->sub_menu_name}.");
						log_file('Change', "{$session->admin_username} made some changes to a submenu.");
						redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&submenu={$submenu}&success");
					}else{
						$session->message("Failed to change submenu.");
						redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&submenu={$submenu}&error");
					}
					
				}
				
			}
			
		}
		
		
		
		
		// SHOW THE FORM DEPENDING ON WHAT LINK WAS CLICKED'menu/submenu'
		// AND SEND ITS DATA TO THE ABOVE SCRIPTS TO PROCESS
		if(isset($submenu)){
			//echo "<h3>Submenu is set.</h3>";
			echo form_4_submenu($submenu, $menu);
		}elseif(isset($menu)){
			//echo "<h3>Submenu is not set.</h3>";
			echo form_4_menu($menu);
		}
		
		echo "</div>";
	}
?>