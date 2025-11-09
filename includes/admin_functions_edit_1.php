<?php
	
	//	/////////////////////////////////	//
	/*	***	NAVIGATION FORM FUNCTIONS	***	*/
	//	/////////////////////////////////	//
	function form_4_menu($menu){
		global $database;
		
		if(is_numeric($menu)){
			@$this_menu = navigationManager::find_by_id($menu, $field_name="id");
		}
		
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
			$output .= " Disable </label>";
			$output .= "<label for=\"yes\">";
			$output .= "<input type=\"radio\" name=\"menu_visible\" value=\"1\" id=\"yes\"";
			if(is_numeric($menu)){
				($this_menu->menu_visible == 1) ? $output .= " checked" : "";
			}
			$output .= " />";
			$output .= " Enable </label>";
			$output .= "</td></tr>";
			
			
			$output .= "<tr><td colspan=\"2\">";
			$output .= "<input type=\"submit\"";
			$output .= " name=\"menu_edit\" value=\"Save\" />";
			$output .= "</td></tr></table>";
		
		
		$output .= "</form>";
		
		
		return $output;
	}
	
	function form_4_submenu($submenu, $this_menuID){
		global $database;
		
		if(is_numeric($submenu)){
			@$this_submenu = sub_navigationManager::find_by_id($submenu, $field_name="id");
		}
		
		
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
			$output .= " Disable </label>";
			$output .= "<label for=\"yes\">";
			$output .= "<input type=\"radio\" name=\"submenu_visible\" value=\"1\" id=\"yes\"";
			if(is_numeric($submenu)){
				($this_submenu->sub_menu_visible == 1) ? $output .= " checked" : "";
			}
			$output .= " />";
			$output .= " Enable </label>";
			$output .= "</td></tr>";
			
			
			$output .= "<tr><td colspan=\"2\">";
			$output .= "<input type=\"submit\"  name=\"submenu_edit\" value=\"Save\" />";
			$output .= "</td></tr></table>";
		
		$output .= "</form>";
		
		return $output;
	}
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//
	
	
	
	
	
	
	//	/////////////////////////////////	//
	/*	***	SLIDER FORM FUNCTIONS	***	*/
	//	/////////////////////////////////	//
	function form_4_slider($slider=""){
		global $database;
		
		// Only take up to 1mb
		$file_maximum_size = 1048576;
		
		if(is_numeric($slider)){
			$get_slider = sliderManager::find_by_id($slider, $field_name="id");
		}

		$slider_count = sliderManager::find_all($visible_field="visible", $order_field="position", $public=false, $per_page=0, $offset=0);
		$returned_num = $database->get_numOFrows($slider_count);
		
		
		$output = "<form action=\"";
		$output .= $_SERVER['PHP_SELF']."?";
		if(is_numeric($slider)){
			$output .= "slider={$slider}&";
		}else{
			// $output .= "slider=new_slider&";
			// $output .= "new_sliderPage&";
		}
		$output .= "action=slider\"";
		$output .= " enctype=\"multipart/form-data\" method=\"post\"";
		if(is_numeric($slider)){
			$output .= " style=\"background: url(../_images/slides/{$get_slider->slider_image}) no-repeat #000 0 0;\"";
		}
		$output .= ">";
		if(is_numeric($slider)){
			$output .= "<h2>Slider #No.: {$get_slider->position}</h2>";
		}else{
			$output .= "<h2>New Slider.</h2>";
		}
		
		$output .= "<div class=\"slider_window\" style=\"position: relative; background: rgba(0, 0, 0, .8); color: #fff; padding: 10px; font-size: 1.2em;\">";
		
			$output .= "<input type=\"hidden\" name=\"MAX_FILE_SIZE\" value=\"";
			$output .= $file_maximum_size."\" />";
			
			$output .= "<table><tr><td colspan=\"2\">";
			$output .= "<strong>Choose a file from a destination.</strong>";
			$output .= "</td></tr><tr><td>";
			
			$output .= "Desktop screen: <span class=\"file_appearance\" title=\"Select an image to use.\"><input type=\"file\" name=\"slider_img\" /></span></td><td>";
			$output .= "Tablet screen: <span class=\"file_appearance\" title=\"Select an image to use.\"><input type=\"file\" name=\"sliderTab_img\" /></span>";
			
			$output .= "<br class=\"clear\" /><br class=\"clear\" /><br class=\"clear\" /></td></tr>";
			
			$output .= "<tr><td colspan='2'><hr />";
			$output .= "<strong>Caption.</strong>";
			$output .= "</td></tr>";
			$output .= "<tr><td>";
			$output .= "Title: <input type=\"text\" name=\"caption_title\"";
			if(is_numeric($slider)){
				$output .= " value=\"{$get_slider->caption_title}\"";
			}
			$output .= " />";
			$output .= "</td><td>";
			$output .= "Body: <textarea name=\"caption_body\">";
			if(is_numeric($slider)){
				$output .= $get_slider->caption_body;
			}
			$output .= "</textarea>";
			$output .= "</td></tr>";
			$output .= "<tr><td colspan='2'>";
			$output .= "Image for the caption: <span class=\"file_appearance\" title=\"Select an image to use.\"><input type=\"file\" name=\"caption_img\" /></span>";
			$output .= "<br />";
			$output .= "";
			if(!empty($get_slider->caption_image)){
				$output .= "<label for=\"cImg_unshow\"><input type=\"checkbox\" name=\"cImg_unshow\" id=\"cImg_unshow\" value=\"";
				$output .= "{$get_slider->caption_image}";
				$output .= "\" />Do not show this.</label>";
			}
			$output .= "<br /><br /></td></tr>";
			$output .= "<tr><td>Slider active? &nbsp;&nbsp;";
			$output .= "<label for=\"no\">";
			$output .= "<input type=\"radio\" name=\"slider_visible\" value=\"0\" id=\"no\"";
			if(is_numeric($slider)){
				($get_slider->visible == 0) ? $output .= " checked" : "";
			}else{
				$output .= " checked";
			}
			$output .= " />";
			$output .= " No </label>";
			$output .= "<label for=\"yes\">";
			$output .= "<input type=\"radio\" name=\"slider_visible\" value=\"1\" id=\"yes\"";
			if(is_numeric($slider)){
				($get_slider->visible == 1) ? $output .= " checked" : "";
			}
			$output .= " />";
			$output .= " Yes </label></td>";
			
			$output .= "<td>Slider position:";
			$output .= "<select name=\"slider_position\"> ";
			if(is_numeric($slider)){
				for($count = 1; $count <= $returned_num; $count++){
					$output .= " <option value+\"{$count}\" ";
					if($get_slider->position == $count){
						$output .= " selected";
					}
					$output .= ">{$count}</option>";
				}
			}else{
				for($count = 1; $count <= $returned_num+1; $count++){
					$output .= "<option value=\"{$count}\">{$count}</option>";
				}
			}
			$output .= "</select></td></tr>";
			
			//$output .= "<tr><td colspan='2'>";
			//</td><td>&nbsp;</td></tr>
			$output .= "</table>";
			
			$output .= "<input type=\"submit\"";
			if(is_numeric($slider)){
				$output .= " name=\"change_slider_btn\"";
			}else{
				$output .= " name=\"new_slider_btn\"";
			}
			$output .= " value=\"Save\"";
			$output .= " style=\"position: absolute; right: 0; top: 0; height: 90%; border: 1px solid #999; outline: 0;\" />";
		
		$output .= "</div>";
		
		$output .= "</form>";
		
		return $output;
	}
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//