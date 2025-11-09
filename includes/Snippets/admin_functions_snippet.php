
<?php
	function edit_header(){
		echo "This is the header.";
	}
	
	

	function edit_navigation(){
		global $database;
		global $other_menu_display;
		//global $menu;
		$menu = $_REQUEST['menu'];
		
		
		
		$message = "<nav><ul class=\"menu\">";
		while( $get_menu = $database->get_selectedResults($other_menu_display) ){
			
			if( !isset($counter)) $counter = 1;
			
			$message .= "<li ";
			if($get_menu['id'] == $menu){
				$message .= "class=\"selected_menu\"";
				// Find menu_id for this id
				$menu_id = $get_menu['id'];
			}
			$message .= ">";
			$message .= "<a href=\"";
			$message .= $_SERVER['PHP_SELF']."?menu=";
			$message .= urlencode($get_menu['id']);
			if( $get_menu['has_submenu'] == 1 ){
				$message .= "&show_submenu_link";
			}
			$message .= "&action=navigation\"";
			// 4, 6 & 7 instead of 3, 5 & 6 are here because mysql begins with index 0.
			if( $get_menu['has_submenu'] == 1 ){
				$message .= "class=\"has_submenu\"";
			}
			$message .= ">";
			$message .= "{$get_menu['menu_name']}</a>";
			$message .= "<span></span></li>";
			
			//do stuff with each record.
			$counter++;
			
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
	
	function edit_sub_navigation(){
		global $database;
		//global $menu;
		global $sub_menu_display;
		//global $submenu;
		
		// Associated menu id coming from function above
		$menu_id = $_REQUEST['menu'];
		// This same function will send the submenu request
		$submenu = @$_REQUEST['submenu'];
		
		
		$message = "<nav><ul class=\"submenu\">";
		while( $get_sub_menu = $database->get_selectedResults($sub_menu_display) ){
			
			//if($menu == $get_sub_menu['page_menu_id']){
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
				$message .= "&action=navigation\">";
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
		//global $menu;
		global $other_menu_display;
		//global $submenu;
		global $sub_menu_display;
			
		
		
		
		// This variable $menu will feed default, other pages & new page
		$menu;
		( isset($_REQUEST['menu']) || !empty($_REQUEST['menu']) && is_numeric($_REQUEST['menu']) ) ? $menu=$_REQUEST['menu'] : $menu="true";
		
		// Receive values for a new/edit menu
		$menu_id = @$database->escape_value($menu);
		$menu_name = @$database->escape_value($_REQUEST['menu_name']);
		$menu_position = @$database->escape_value($_REQUEST['menu_position']);
		$menu_visible = @$database->escape_value($_REQUEST['menu_visible']);
		
		// Prepare information to create/edit menu
		$createORedit_menu = new navigationManager();
			$createORedit_menu->id = $menu_id;
			$createORedit_menu->menu_name = $menu_name;
			$createORedit_menu->menu_position = $menu_position;
			$createORedit_menu->menu_visible = $menu_visible;

			
			$get_quantity = array();
			// If the next menu to create falls on a submenu position
			// then activate the has_submenu field
			$get_hasmenu_pos = navigationManager::find_all($visible_field="menu_visible", $order_field="menu_position", $public=false);
			$find_existing_pos = $database->get_numOFrows($get_hasmenu_pos);
			// It may fall on a submenu position
			// but the required quantity already exist
			while( $get_all = $database->get_selectedResults($get_hasmenu_pos) ){
				$get_quantity[] = $get_all['has_submenu'];
			}
			for($i=0; $i<count($get_quantity); $i++){
				$notMore_than3 = $i;
			}
			
			
			// The current operation could be editing
			// If it is, first check to see whether the record already exists
			// & re-assign its hasubmenu field/value to the new change to be made
			(is_numeric($menu)) ? $get_hasmenu_pos = navigationManager::find_by_id($menu, $field_name="id") : false;
			
			if(!empty($get_hasmenu_pos->id)){
				$createORedit_menu->has_submenu = $get_hasmenu_pos->has_submenu;
			}else{
				if( ($find_existing_pos == 2 || $find_existing_pos == 4 || $find_existing_pos == 5) && $notMore_than3 < 2 ){
					$createORedit_menu->has_submenu = 1;
				}elseif( ($find_existing_pos >= 2 || $find_existing_pos >= 4 || $find_existing_pos >= 5) && $notMore_than3 < 2 ){
					$createORedit_menu->has_submenu = 1;
				}else{
					$createORedit_menu->has_submenu = 0;
				}
			}
			
			
			
			
			
			
		$submenu;
		if(!isset($_REQUEST['submenu'])){
			//echo "<h2>Submenu not ready.</h2>";
		}else{
			( !empty($_REQUEST['submenu']) && is_numeric($_REQUEST['submenu']) ) ? $submenu=$_REQUEST['submenu'] : $submenu="true";
		}
		
		// Receive values for a new/edit submenu
		$submenu_id = @$database->escape_value($submenu);
		$submenu_name = @$database->escape_value($_REQUEST['submenu_name']);
		$submenu_position = @$database->escape_value($_REQUEST['submenu_position']);
		$submenu_visible = @$database->escape_value($_REQUEST['submenu_visible']);
		
		// Prepare information to create/edit submenu
		$createORedit_submenu = new sub_navigationManager();
			$createORedit_submenu->id = $submenu_id;
			$createORedit_submenu->page_menu_id = $menu;
			$createORedit_submenu->sub_menu_name = $submenu_name;
			$createORedit_submenu->sub_menu_position = $submenu_position;
			$createORedit_submenu->sub_menu_visible = $submenu_visible;
		
		
		
		
		
		// DISPLAY NAVIGATION & SUBNAVIGATION EDITING
		echo edit_navigation();
		echo edit_sub_navigation();
		/////////////////////////////////////////////
		
		
		echo "<div>";
		
		
		//////////////////////////////////////////
		//		PROCESS THE FORM FROM MENU		//
		//////////////////////////////////////////
		
		// If none of the create update or delete menu functions was successful, call this error.
		echo (isset($_GET['error'])) ? "<span class=\"incorrect\">".output_message($message)."</span>" : "" ;
		
		// If create new menu button is clicked & no menu name provided
		// or edit menu button is clicked & no menu name provided
		if( isset($_REQUEST['menu_new']) && $menu_name == "" || (isset($_REQUEST['menu_edit']) && $menu_name == "") ){
			$session->message("Caution:<br />1 important field was left empty.");
			redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&error");
			
		}else{
			// WHEN THE CREATE NEW MENU BUTTON IS CLICKED
			if(isset($_REQUEST['menu_new'])){
				// First check the length to validate
				if(strlen($menu_name) > 10){
					$session->message("Failed operation:<br />You seem to have entered more than required characters.");
					redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&error");
				
				// Otherwise if the form passed the validation test
				}else{
					// Go ahead & create a new menu
					if( $createORedit_menu->create() ){
						$session->message("New menu was created successfully.");
						log_file('New menu', "{$session->username} added a new menu.");
						redirect_to($_SERVER['PHP_SELF']);
						
					// Otherwise do this if unable to create new menu
					}else{
						$session->message("Failed to create menu.");
						redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&error");
					}
				}
			
			// WHEN THE EDIT EXISTING MENU BUTTON IS CLICKED
			// $_REQUEST['menu_edit'] is coming from the form in the function form_4_menu()
			}elseif(isset($_REQUEST['menu_edit'])){
				if(strlen($menu_name) > 10){
					$session->message("Failed operation:<br />You seem to have entered more than required characters.");
					redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&error");
				}else{
					// Go ahead & update this existing menu
					if( $createORedit_menu->update($menu, $db_field="id") ){
						$session->message("This menu: {$menu_name} has successfully been changed.");
						log_file('Change', "{$session->username} made some changes to a menu.");
						redirect_to($_SERVER['PHP_SELF']);
						
					// Otherwise do this if unable to edit existing menu
					}else{
						$session->message("Failed to change menu.");
						redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&error");
					}
				}
				
			// WHEN THE DELETE/REMOVE EXISTING MENU BUTTON IS CLICKED
			}elseif(isset($_REQUEST['menu_delete'])){
				$remove_submenu = sub_navigationManager::findMultiple_by_id($visible_field="", $order_field="page_menu_id", $menu, $field_name="page_menu_id", $public=false);
				if($database->get_numOFrows($remove_submenu) >= 1){
					$createORedit_submenu->delete($menu, $db_field="page_menu_id", $multiple=true);
				}
				// Go ahead & delete/remove this existing menu
				if( $createORedit_menu->delete($menu, $db_field="id", $multiple=false) ){
					$session->message("This menu: {$menu_name} has successfully been deleted.");
					log_file('Delete', "{$session->username} deleted a menu.");
					redirect_to($_SERVER['PHP_SELF']);
					
				// Otherwise do this if unable to delete/remove existing menu
				}else{
					$session->message("Failed to delete menu.");
					redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&error");
				}
			}
		}
		////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////
		
		
		
		//////////////////////////////////////
		//	PROCES THE FORM FROM SUBMENU	//
		//////////////////////////////////////
		
		if( isset($_REQUEST['submenu_new']) && $submenu_name == "" || (isset($_REQUEST['submenu_edit']) && $submenu_name == "") ){
			$session->message("Caution:<br />1 important field was left empty.");
			redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&submenu={$submenu}&error");
			
		}else{
			
			if(isset($_REQUEST['submenu_new'])){
				
				if(strlen($submenu_name) > 10){
					$session->message("Failed operation:<br />You seem to have entered more than required characters.");
					redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&submenu={$submenu}&error");
					
				}else{
					
					if( $createORedit_submenu->create() ){
						$session->message("A new submenu was added to {$createORedit_submenu->sub_menu_name} successfully.");
						log_file('New submenu', "{$session->username} added a new submenu.");
						redirect_to($_SERVER['PHP_SELF']);
						
					}else{
						$session->message("Failed to create submenu.");
						redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&submenu={$submenu}&error");
					}
					
				}
			
			}elseif(isset($_REQUEST['submenu_edit'])){
				
				if(strlen($submenu_name) > 10){
				
					$session->message("Failed operation:<br />You seem to have entered more than required characters.");
					redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&submenu={$submenu}&error");
				
				}else{
					
					if( $createORedit_submenu->update($submenu, $db_field="id") ){
						$session->message("This submenu: {$submenu_name} has successfully been changed to {$createORedit_submenu->sub_menu_name}.");
						log_file('Change', "{$session->username} made some changes to a submenu.");
						redirect_to($_SERVER['PHP_SELF']);
					}else{
						$session->message("Failed to change submenu.");
						redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&submenu={$submenu}&error");
					}
					
				}
				
			}elseif(isset($_REQUEST['submenu_delete'])){
				
				if( $createORedit_submenu->delete($submenu, $db_field="id", $multiple=false) ){
					$session->message("This submenu: {$submenu_name} has successfully been removed from {$createORedit_submenu->sub_menu_name}.");
					log_file('Delete', "{$session->username} removed a submenu.");
					redirect_to($_SERVER['PHP_SELF']);
				}else{
					$session->message("Failed to remove submenu.");
					redirect_to($_SERVER['PHP_SELF']."?action=navigation&menu={$menu}&submenu={$submenu}&error");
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
			echo form_4_menu($menu, @$_REQUEST['show_submenu_link']);
		}
		
		echo "</div>";
	}
	
	
	
	
	
	function edit_slider(){
		
	}
	
	
	function edit_comments(){
		
	}
	
	
	function edit_footer(){
		
	}
	
	
	function edit_admin_profile(){
		
	}
	
	
	function edit_settings(){
		
	}
	
	
	function edit_statements_and_manuals(){
		
	}
?>