<?php
	//require_once(ROOT_FOLDER.DS."database.php");
	require_once(LIBRARY_PATH.DS."database.php");
	
	//	******************************************************	//
	/*	***	****************PAGES CLASS**************	***	*/
	//	******************************************************	//
	class pages_imageManager extends DatabaseObjects{
		
		protected static $table_name = "pages_images";
		
		protected static $table_fields = array('id', 'page_bodyID', 'image_1', 'image_2', 'image_3', 'image_4', 'image_5', 'image_6', 'visible');
		public $id;
		public $page_bodyID;
		public $image_1;
		public $image_2;
		public $image_3;
		public $image_4;
		public $image_5;
		public $image_6;
		public $visible;
		
		
		protected $upload_directory = "_images/pages";
		
		private $image_temp_path;
		
		
		public function temp_path($temp_path){
			$this->image_temp_path = $temp_path;
		}
		
		
		/* public function attach_pageImg($pageImg, $num){
			if(!$pageImg || empty($pageImg) || !is_array($pageImg)){
				$this->errors[] = "No page image was uploaded.";
				return false;
			}elseif($pageImg['error'] != 0){
				$this->errors[] = $this->upload_errors[$pageImg['error']];
				return false;
			}else{
				$image_num = "image_$num";
				$this->image_temp_path	= $pageImg['tmp_name'];
				$this->$image_num	= basename($pageImg['name']);
				//$this->slider_type			= $sliderImg['type'];
				//$this->slider_size			= $sliderImg['size'];
				
				return true;
			}
		} */
		
		public function save($num){
			global $database;
					
			// $img_exist = self::get_pageImg_toUpdate();
			$img_exist = self::find_by_id($this->id, $field_name="id");
			
			$image_num = "image_$num";
			$unlink_img = "image_$num";
			
			for($i=1; $i<7; $i++){
				if($num == $i){
					$image_old_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$img_exist->$unlink_img;
				}
			}
			
			if(empty($this->image_temp_path)){
				// Nothing here..
			}else{
				if(!empty($this->errors)){
					$this->complete = 0;
					return false;
				}
				$image_target_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$this->$image_num;
				move_uploaded_file($this->image_temp_path, $image_target_path);
				file_exists($image_old_path) ? unlink($image_old_path) : false;
				if($this->update($this->id, $db_field="id") && $database->get_affectedRow() == 1){
					unset($this->image_temp_path);
					$this->complete = 1;
					return true;
				}else{
					$this->complete = 0;
					$this->errors[] = "Sorry, this process has failed.";
					return false;
				}
			}
			
		}
		
		public function image_path($image=""){
			// return $this->upload_directory.DS.$image;
			return ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$image;
		}
		
		
		
		//**********************************************//
		//**********************************************//
		// Common Database Methods
		
		// find by sql will return just a single row
		// It only works with sql having where clause returning a single record
		public static function find_by_sql($sql=""){
			global $database;
			$result_set = $database->all_Queries($sql);
			$object_array = array();
			// Put each individual queries performed into an array
			while($row = $database->get_selectedResults($result_set)){
				$object_array[] = self::instantiate($row);
			}
			return $object_array;
		}
		
		
		//called by find_by_sql to make each query unique
		private static function instantiate($row){
			// Make a new instance of this class
			//$called_class = get_called_class();
			//$object = new $called_class;
			$object = new self;
			
			// Get associated table field & value results
			foreach($row as $table_field=>$value){
				// Call the has_attribute() method
				// Find the current table_field
				if($object->has_attribute($table_field)){
					// If the field exists then assign its own value to it 
					$object->$table_field = $value;
				}
			}
			return $object;
		}
		
		
		protected function attributes(){
			// return an array of attribute keys and their values
			// Originally used: return get_object_vars($this);
			$attributes = array();
			
			// Get the names in the $users_table_fields array individually
			foreach(self::$table_fields as $field){
				// If any of them exists in the database
				if(property_exists($this, $field)){
					// Make the field name already existing in the array "$attributes[]" index equal to array "$users_table_fields" that will be received from above
					$attributes[$field] = $this->$field;
				}
			}
			return $attributes;
		}
		
	}
	
	
	class pages_bodyManager extends DatabaseObjects{
		
		protected static $table_name = "pages_body";
		
		protected static $table_fields = array('id', 'captionID', 'text_1', 'text_2', 'text_3', 'text_4', 'text_5', 'text_6', 'visible');
		public $id;
		public $captionID;
		public $text_1;
		public $text_2;
		public $text_3;
		public $text_4;
		public $text_5;
		public $text_6;
		public $visible;
		
		
		
		//**********************************************//
		//**********************************************//
		// Common Database Methods
		
		// find by sql will return just a single row
		// It only works with sql having where clause returning a single record
		public static function find_by_sql($sql=""){
			global $database;
			$result_set = $database->all_Queries($sql);
			$object_array = array();
			// Put each individual queries performed into an array
			while($row = $database->get_selectedResults($result_set)){
				$object_array[] = self::instantiate($row);
			}
			return $object_array;
		}
		
		
		//called by find_by_sql to make each query unique
		private static function instantiate($row){
			// Make a new instance of this class
			//$called_class = get_called_class();
			//$object = new $called_class;
			$object = new self;
			
			// Get associated table field & value results
			foreach($row as $table_field=>$value){
				// Call the has_attribute() method
				// Find the current table_field
				if($object->has_attribute($table_field)){
					// If the field exists then assign its own value to it 
					$object->$table_field = $value;
				}
			}
			return $object;
		}
		
		
		protected function attributes(){
			// return an array of attribute keys and their values
			// Originally used: return get_object_vars($this);
			$attributes = array();
			
			// Get the names in the $users_table_fields array individually
			foreach(self::$table_fields as $field){
				// If any of them exists in the database
				if(property_exists($this, $field)){
					// Make the field name already existing in the array "$attributes[]" index equal to array "$users_table_fields" that will be received from above
					$attributes[$field] = $this->$field;
				}
			}
			return $attributes;
		}
		
	}
	
	class pages_linkConts_toSubconts extends DatabaseObjects{
		
		protected static $table_name = "linkconts_to_subpages";
		
		protected static $table_fields = array('id', 'menu_id', 'subpage_id', 'submenu_id_1', 'submenu_id_2', 'submenu_id_3', 'link_name_1', 'link_name_2', 'link_name_3'/*, 'destination'*/);
		public $id;
		public $menu_id;
		public $subpage_id;
		public $submenu_id_1;
		public $submenu_id_2;
		public $submenu_id_3;
		public $link_name_1;
		public $link_name_2;
		public $link_name_3;
		// public $destination;
		
		
		protected static function pageCont_links_1($get_link, $nav_visble, $subpage_visible, $url_requests){
			global $misceObjs;
			
			/* for($j=0; $j<=3; $j++){
				$this_id = "submenu_id_{$j}";
				if(@$get_link->$this_id > 0){
					// echo @$get_link->$this_id;
					$this_subID = $get_link->$this_id;
				}
			} */
			// $subnav_name = sub_navigationManager::find_by_id($this_subID, $field_name="id");
			
			// $url_requests = "page_name={$subnav_name->sub_menu_name}&subpage_id={$get_link->subpage_id}&subdir=1";
			
			if($subpage_visible == 1 && $nav_visble == 1){
				$output = "<a href=\"";
				if($get_link->menu_id == 5){
					$output .= $misceObjs->basic_url("sub_pages/submenu_set_2.php?{$url_requests}", $custom_path=false);
				}elseif($get_link->menu_id == 6){
					$output .= $misceObjs->basic_url("sub_pages/submenu_set_3.php?{$url_requests}", $custom_path=false);
				}else{
					$output .= $misceObjs->basic_url("sub_pages/submenu_set_1.php?{$url_requests}", $custom_path=false);
				}
				$output .= "\" class=\"subCont_link\">";
					for($i=0; $i<=3; $i++){
						$link_name = "link_name_{$i}";
						if(!empty($get_link->$link_name)){
							$output .= $get_link->$link_name;
						}
					}
				$output .= "</a><br />";
				return $output;
			}
			
		}
		
		protected static function pageCont_links_2($get_link, $nav_visble, $subpage_visible, $url_requests){
			global $misceObjs;
			
			for($i=0; $i<=3; $i++){
				/* $this_id = "submenu_id_{$i}";
				if(@$get_link->$this_id > 0){
					// echo @$get_link->$this_id;
					$this_subID = $get_link->$this_id;
					$subnav_name = sub_navigationManager::find_by_id($this_subID, $field_name="id");
				} */
				
				// $url_requests = "page_name={$subnav_name->sub_menu_name}&subpage_id={$get_link->subpage_id}&subdir=1";
				
				$link_name = "link_name_{$i}";
				if(!empty($get_link->$link_name)){
					if($subpage_visible == 1 && $nav_visble == 1){
						$output = "<a href=\"";
						if($get_link->menu_id == 5){
							$output .= $misceObjs->basic_url("sub_pages/submenu_set_2.php?{$url_requests}", $custom_path=false);
						}elseif($get_link->menu_id == 6){
							$output .= $misceObjs->basic_url("sub_pages/submenu_set_3.php?{$url_requests}", $custom_path=false);
						}else{
							$output .= $misceObjs->basic_url("sub_pages/submenu_set_1.php?{$url_requests}", $custom_path=false);
						}
						$output .= "\" class=\"subCont_link\">";
							$output .= $get_link->$link_name;
						$output .= "</a><br />";
					}
				}
			}
			return $output;
		}
		
		public static function call_link($get_link, $nav_visble, $subpage_visible, $url_requests, $outer_a=false){
			if($outer_a){
				return self::pageCont_links_1($get_link, $nav_visble, $subpage_visible, $url_requests);
			}else{
				return self::pageCont_links_2($get_link, $nav_visble, $subpage_visible, $url_requests);
			}
		}
		
		
		public function subpage_contents($subpage_id){
			global $database;
		
			$caption_set	= subPages_captionManager::findMultiple_by_id($visible_field="", $order_field="cap_id", $subpage_id, $field_name="subPage_id", $public=false, $per_page="", $offset="", $ascORdesc="");
	
			$count_caption = 0;
			while($get_caption = $database->get_associativeResults($caption_set)):
			
				$body_set = subPages_bodyManager::findMultiple_by_id($visible_field="visible", $order_field="id", $get_caption['cap_id'], $field_name="captionID", $public=true, $per_page="", $offset="", $ascORdesc="");
				
				$count_caption++;
				$output = (!empty($get_caption['caption']) ? "<h3>{$get_caption['caption']}</h3>" : "<div class=\"clear\"></div>");
				$output .= "<div class=\"subCont_group\">";

					$count_body = 0;
					while($get_body = $database->get_associativeResults($body_set)):
					
						$image_set = subPages_imageManager::findMultiple_by_id($visible_field="visible", $order_field="id", $get_body['id'], $field_name="subpage_bodyID", $public=true, $per_page="", $offset="", $ascORdesc="");
					
						$get_image = $database->get_selectedResults($image_set);
						
						$count_body++;
						for($i=0; $i<7; $i++){
							if(!empty($get_body['text_'.$i])){
								$output .= "<section class=\"subCont\">";
									$output .= "<div class=\"info tabscreen mobscreen ";
									$output .= (!empty($get_image['image_'.$i]) ? "infoPlus_img" : "infoMinus_img");
									$output .= "\">";
										$output .= "<p>";
											$output .= $get_body['text_'.$i];
										$output .= "</p>";
									$output .= "</div>";
									// The image could be empty
									if(!empty($get_image['image_'.$i])){
										$output .= "<div class=\"info_img\" style=\"background-image: url(../_images/pages/subpages/".$get_image['image_'.$i].");\" alt=\"\"></div>";
									}
									$output .= "<br class=\"clear\" />";
								$output .= "</section>";
							}
						}
					endwhile;
				$output .= "</div>";
				
			endwhile;
			
			return @$output;
		}
		
		
		
		//**********************************************//
		//**********************************************//
		// Common Database Methods
		
		// find by sql will return just a single row
		// It only works with sql having where clause returning a single record
		public static function find_by_sql($sql=""){
			global $database;
			$result_set = $database->all_Queries($sql);
			$object_array = array();
			// Put each individual queries performed into an array
			while($row = $database->get_selectedResults($result_set)){
				$object_array[] = self::instantiate($row);
			}
			return $object_array;
		}	
		
		//called by find_by_sql to make each query unique
		private static function instantiate($row){
			// Make a new instance of this class
			//$called_class = get_called_class();
			//$object = new $called_class;
			$object = new self;
			
			// Get associated table field & value results
			foreach($row as $table_field=>$value){
				// Call the has_attribute() method
				// Find the current table_field
				if($object->has_attribute($table_field)){
					// If the field exists then assign its own value to it 
					$object->$table_field = $value;
				}
			}
			return $object;
		}
		
		
		protected function attributes(){
			// return an array of attribute keys and their values
			// Originally used: return get_object_vars($this);
			$attributes = array();
			
			// Get the names in the $users_table_fields array individually
			foreach(self::$table_fields as $field){
				// If any of them exists in the database
				if(property_exists($this, $field)){
					// Make the field name already existing in the array "$attributes[]" index equal to array "$users_table_fields" that will be received from above
					$attributes[$field] = $this->$field;
				}
			}
			return $attributes;
		}
		
	}
	
	class pages_captionManager extends DatabaseObjects{
		
		protected static $table_name = "pages_captions";
		
		protected static $table_fields = array('cap_id', 'page_id', 'caption');
		public $cap_id;
		public $page_id;
		public $caption;
		
		
		
		//**********************************************//
		//**********************************************//
		// Common Database Methods
		
		// find by sql will return just a single row
		// It only works with sql having where clause returning a single record
		public static function find_by_sql($sql=""){
			global $database;
			$result_set = $database->all_Queries($sql);
			$object_array = array();
			// Put each individual queries performed into an array
			while($row = $database->get_selectedResults($result_set)){
				$object_array[] = self::instantiate($row);
			}
			return $object_array;
		}	
		
		//called by find_by_sql to make each query unique
		private static function instantiate($row){
			// Make a new instance of this class
			//$called_class = get_called_class();
			//$object = new $called_class;
			$object = new self;
			
			// Get associated table field & value results
			foreach($row as $table_field=>$value){
				// Call the has_attribute() method
				// Find the current table_field
				if($object->has_attribute($table_field)){
					// If the field exists then assign its own value to it 
					$object->$table_field = $value;
				}
			}
			return $object;
		}
		
		
		protected function attributes(){
			// return an array of attribute keys and their values
			// Originally used: return get_object_vars($this);
			$attributes = array();
			
			// Get the names in the $users_table_fields array individually
			foreach(self::$table_fields as $field){
				// If any of them exists in the database
				if(property_exists($this, $field)){
					// Make the field name already existing in the array "$attributes[]" index equal to array "$users_table_fields" that will be received from above
					$attributes[$field] = $this->$field;
				}
			}
			return $attributes;
		}
		
	}
	//	******************************************************	//
	//	******************************************************	//
	//	******************************************************	//
?>