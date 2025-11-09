<?php
	
	
	function form_4_menu($menu, $show_submenu_link){
		global $database;
		
		if(is_numeric($menu)){
			@$this_menu = navigationManager::find_by_id($menu, $field_name="id");
		}

		$menu_count = navigationManager::find_all($visible_field="menu_visible", $order_field="menu_position", $public=false);
		$returned_num = $database->get_numOFrows($menu_count);
		
		
		$output = " <form action=\" ";
		$output .= $_SERVER['PHP_SELF'];
		$output .= "?menu=";
		if(is_numeric($menu)){
			$output .= urlencode($this_menu->id);
		}
		$output .= "&action=navigation\" ";
		$output .= "method=\"post\"> ";
		
		
			$output .= "<table><tr><td>";
			$output .= "Menu name: ";
			$output .= "</td><td>";
			$output .= "<input type=\"text\" name=\"menu_name\" ";
			if(is_numeric($menu)){ $output .= "value=\"{$this_menu->menu_name}\" autofocus />"; }
			$output .= "</td></tr>";
			
			
			$output .= "<tr><td>";
			$output .= "Menu position: ";
			$output .= "</td><td>";
			$output .= "<select name=\"menu_position\"> ";
			if(is_numeric($menu)){
				for($count = 1; $count <= $returned_num+1; $count++){
					$output .= " <option value+\"{$count}\" ";
					if($this_menu->menu_position == $count){
						$output .= " selected";
					}
					$output .= ">{$count}</option>";
				}
			}else{
				for($count = 1; $count <= $returned_num+1; $count++){
					$output .= "<option value=\"{$count}\">{$count}</option>";
				}
			}
			$output .= "</select>";
			$output .= "</td></tr>";
			
			
			$output .= "<tr><td>";
			$output .= "Menu visible: ";
			$output .= "</td><td>";
			$output .= "<label for=\"no\">";
			$output .= "<input type=\"radio\" name=\"menu_visible\" value=\"0\" id=\"no\"";
			if(is_numeric($menu)){
				($this_menu->menu_visible == 0) ? $output .= " checked" : "";
			}else{
				$output .= " checked";
			}
			$output .= " />";
			$output .= " No </label>";
			$output .= "<label for=\"yes\">";
			$output .= "<input type=\"radio\" name=\"menu_visible\" value=\"1\" id=\"yes\"";
			if(is_numeric($menu)){
				($this_menu->menu_visible == 1) ? $output .= " checked" : "";
			}
			$output .= " />";
			$output .= " Yes </label>";
			$output .= "</td></tr>";
			
			
			$output .= "<tr><td colspan=\"2\">";
			$output .= "<input type=\"submit\"";
			if(is_numeric($menu)){
				$output .= " name=\"menu_edit\" value=\"Edit menu\" />";
				$output .= "<input type=\"submit\" name=\"menu_delete\" value=\"Delete menu\" />";
			}else{
				$output .= " name=\"menu_new\" value=\"Create new menu\" />";
			}
			$output .= "</td></tr></table>";
		
		
		$output .= "</form>";
		
		
		$output .= "<span class=\"new_menu\">";
		if($returned_num > 6){
			$output .= "<strong><em>The limit of required set of menus has been reached.</em></strong>";
			
			if(isset($show_submenu_link)){
				$output .= "<a href=\"".$_SERVER['PHP_SELF']."?menu={$menu}&submenu=add_submenu&action=navigation\">Create new submenu</a>";
			}
		}else{
			if(is_numeric($menu)){
				$output .= "<a href=\"".$_SERVER['PHP_SELF']."?menu=add_menu&action=navigation\">Create new menu</a>";
			}
			
			if(isset($show_submenu_link)){
				$output .= "<a href=\"".$_SERVER['PHP_SELF']."?menu={$menu}&submenu=add_submenu&action=navigation\">Create new submenu</a>";
			}
		}
		$output .= "</span>";
		
		
		return $output;
	}
	
	
	
	
	
	
	
	function form_4_submenu($submenu, $this_menuID){
		global $database;
		
		if(is_numeric($submenu)){
			@$this_submenu = sub_navigationManager::find_by_id($submenu, $field_name="id");
		}
		
		
		$submenu_count = sub_navigationManager::findMultiple_by_id($visible_field="sub_menu_visible", $order_field="sub_menu_position", $this_menuID, $field_name="page_menu_id", $public=false);
		$returned_num = $database->get_numOFrows($submenu_count);
		
		
		$output = "<form action=\" ";
		$output .= $_SERVER['PHP_SELF'];
		$output .= "?submenu=";
		if(is_numeric($submenu)){
			$output .= urlencode($this_submenu->id);
		}
		$output .= "&menu=".urlencode($this_menuID);
		$output .= "&action=navigation\" ";
		$output .= "method=\"post\"> ";
		
		
			$output .= "<table><tr><td>";
			$output .= "Submenu name: ";
			$output .= "</td><td>";
			$output .= "<input type=\"text\" name=\"submenu_name\" ";
			if(is_numeric($submenu)){ $output .= "value=\"{$this_submenu->sub_menu_name}\" autofocus />"; }
			$output .= "</td></tr>";
			
			
			$output .= "<tr><td>";
			$output .= "Submenu position: ";
			$output .= "</td><td>";
			$output .= "<select name=\"submenu_position\"> ";
			if(is_numeric($submenu)){
				for($count = 1; $count <= $returned_num+1; $count++){
					$output .= " <option value+\"{$count}\" ";
					if($this_submenu->sub_menu_position == $count){
						$output .= " selected";
					}
					$output .= ">{$count}</option>";
				}
			}else{
				for($count = 1; $count <= $returned_num+1; $count++){
					$output .= "<option value=\"{$count}\">{$count}</option>";
				}
			}
			$output .= "</select>";
			$output .= "</td></tr>";
			
			
			$output .= "<tr><td>";
			$output .= "Submenu visible: ";
			$output .= "</td><td>";
			$output .= "<label for=\"no\">";
			$output .= "<input type=\"radio\" name=\"submenu_visible\" value=\"0\" id=\"no\"";
			if(is_numeric($submenu)){
				($this_submenu->sub_menu_visible == 0) ? $output .= " checked" : "";
			}else{
				$output .= " checked";
			}
			$output .= " />";
			$output .= " No </label>";
			$output .= "<label for=\"yes\">";
			$output .= "<input type=\"radio\" name=\"submenu_visible\" value=\"1\" id=\"yes\"";
			if(is_numeric($submenu)){
				($this_submenu->sub_menu_visible == 1) ? $output .= " checked" : "";
			}
			$output .= " />";
			$output .= " Yes </label>";
			$output .= "</td></tr>";
			
			
			$output .= "<tr><td colspan=\"2\">";
			$output .= "<input type=\"submit\"";
			if(is_numeric($submenu)){
				$output .= " name=\"submenu_edit\" value=\"Edit submenu\" />";
				$output .= "<input type=\"submit\" name=\"submenu_delete\" value=\"Delete submenu\" />";
			}else{
				$output .= " name=\"submenu_new\" value=\"Create new submenu\" />";
			}
			$output .= "</td></tr></table>";
		
		
		$output .= "</form>";
			
			
		$output .= "<span class=\"new_menu\">";
		if($returned_num > 5){
			$output .= "<strong><em>The limit of required set of submenus has been reached.</em></strong>";
		}else{
			if(is_numeric($submenu)){
				$output .= "<a href=\"".$_SERVER['PHP_SELF']."?menu={$this_menuID}&submenu=add_submenu&action=navigation\">Create new submenu</a>";
			}
		}
		$output .= "</span>";
		
		
		return $output;
	}
	