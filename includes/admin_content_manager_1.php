<?php
	//require_once(ROOT_FOLDER.DS."database.php");
	require_once(LIBRARY_PATH.DS."database.php");
	
	//	******************************************************	//
	/*	***	****************NAVIGATION CLASS**************	***	*/
	//	******************************************************	//
	class navigationManager extends DatabaseObjects{
		
		protected static $table_name = "page_menu";
		
		protected static $table_fields = array('id', 'menu_name', 'menu_visible', 'has_submenu');
		//public $menu_id;
		public $id;
		public $menu_name;
		public $menu_visible;
		public $has_submenu;
		
		
		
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
	
	
	class sub_navigationManager extends DatabaseObjects{
		
		protected static $table_name = "sub_menu";
		
		protected static $table_fields = array('id', 'page_menu_id', 'sub_menu_name', 'sub_menu_visible');
		public $id;
		public $page_menu_id;
		public $sub_menu_name;
		public $sub_menu_visible;
		
		
		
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
	
	
	
	
	
	
	//	******************************************************	//
	/*	***	****************SLIDER CLASS**************	***	*/
	//	******************************************************	//
	class sliderManager extends DatabaseObjects{
		
		protected static $table_name = "page_slider";
		
		protected static $table_fields = array('id', 'slider_image', 'sliderTab_image', 'caption_title', 'caption_body', 'caption_image', 'slider_type', 'slider_size', 'caption_type', 'caption_size', 'position', 'visible');
		public $id;
		public $slider_image;
		public $sliderTab_image;
		public $caption_title;
		public $caption_body;
		public $caption_image;
		public $position;
		public $visible;
		
		
		protected $upload_directory = "_images/slides";
		
		private $slider_temp_path;
		private $sliderTab_temp_path;
		private $caption_temp_path;
		
		
		public function temp_path_1($temp_path){
			$this->slider_temp_path = $temp_path;
		}
		public function temp_path_2($temp_path){
			$this->sliderTab_temp_path = $temp_path;
		}
		public function temp_path_3($temp_path){
			$this->caption_temp_path = $temp_path;
		}
		
		
		public function save($new, $slider_img_selected, $sliderTab_img_selected, $caption_img_selected, $this_id){
			global $database;
			
			$file_upload_failed = "A file failed to upload, possibly due to incorrect permissions on the upload folder.";
			// if(is_numeric($this->id)){
			if($new === 0){
				$slider_exist = self::find_by_id($this_id, $field_name="id");
				if(!empty($slider_exist)){
					if(!empty($this->errors)){
						$this->complete = 0;
						return false;
					}
					// $this->success[] = "Update mode.";
					if($slider_img_selected == 1){
						$slider_target_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$this->slider_image;
						$oldSlider_target_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$slider_exist->slider_image;
						file_exists($oldSlider_target_path) ? unlink($oldSlider_target_path) : false;
						if(move_uploaded_file($this->slider_temp_path, $slider_target_path)){
							unset($this->slider_temp_path);
						}else{
							// File was not moved.
							$this->errors[] = $file_upload_failed;
							return false;
						}
					}else{
						// $this->slider_image = $slider_exist->slider_image;
						// $this->success[] = $this->slider_image;
					}
					
					if($sliderTab_img_selected == 1){
						$sliderTab_target_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$this->sliderTab_image;
						$oldSliderTab_target_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$slider_exist->sliderTab_image;
						file_exists($oldSliderTab_target_path) ? unlink($oldSliderTab_target_path) : false;
						if(move_uploaded_file($this->sliderTab_temp_path, $sliderTab_target_path)){
							unset($this->sliderTab_temp_path);
						}else{
							// File was not moved.
							$this->errors[] = $file_upload_failed;
							return false;
						}
					}else{
						// $this->sliderTab_image = $slider_exist->sliderTab_image;
						// $this->success[] = $this->sliderTab_image;
					}
					
					if($caption_img_selected == 1){
						$caption_target_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$this->caption_image;
						$oldCaption_target_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$slider_exist->caption_image;
						file_exists($oldCaption_target_path) ? unlink($oldCaption_target_path) : false;
						if(move_uploaded_file($this->caption_temp_path, $caption_target_path)){
							unset($this->caption_temp_path);
						}else{
							// File was not moved.
							$this->errors[] = $file_upload_failed;
							return false;
						}
					}else{
						// $this->caption_image = $slider_exist->caption_image;
						// $this->success[] = $this->caption_image;
					}
					
					$this->id = $slider_exist->id;
					if($this->update($slider_exist->id, $db_field="id")){
						$this->complete = 1;
						return true;
					}else{
						$this->errors[] = "Sorry, this process has failed.";
						$this->complete = 0;
						return false;
					}
				}
			}else{
				if(!empty($this->errors)){
					$this->complete = 0;
					return false;
				}
				
				$sliderImg_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$this->slider_image;
				$sliderTabImg_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$this->sliderTab_image;
				$captionImg_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$this->caption_image;
				
				if($slider_img_selected == 1){
					if(empty($this->slider_image) || empty($this->slider_temp_path)){
						$this->errors[] = "The location for the desktop image cannot be found.";
						return false;
					}else{
						if(move_uploaded_file($this->slider_temp_path, $sliderImg_path)){
							unset($this->slider_temp_path);
						}else{
							// File was not moved.
							$this->errors[] = $file_upload_failed;
							return false;
						}
					}
				}
				
				if($sliderTab_img_selected == 1){
					if(empty($this->sliderTab_image) || empty($this->sliderTab_temp_path)){
						$this->errors[] = "The location for the desktop image cannot be found.";
						return false;
					}else{
						if(move_uploaded_file($this->sliderTab_temp_path, $sliderTabImg_path)){
							unset($this->sliderTab_temp_path);
						}else{
							// File was not moved.
							$this->errors[] = $file_upload_failed;
							return false;
						}
					}
				}
				
				if($caption_img_selected == 1){
					if(empty($this->caption_image) || empty($this->caption_temp_path)){
						$this->errors[] = "The location for the desktop image cannot be found.";
						return false;
					}else{
						if(move_uploaded_file($this->caption_temp_path, $captionImg_path)){
							unset($this->caption_temp_path);
						}else{
							// File was not moved.
							$this->errors[] = $file_upload_failed;
							return false;
						}
					}
				}
				
				if($this->create()){
					$this->complete = 1;
					// $this->success[] = "New mode.";
					return true;
				}else{
					$this->complete = 0;
					return false;
				}
			}
		}
		
		public function image_path_1($image=""){
			if(!empty($image)){
				return $this->upload_directory.DS.$image;
			}else{
				return $this->upload_directory.DS.$this->slider_image;
			}
		}
		
		public function image_path_2($image=""){
			// return $this->upload_directory.DS.$image;
			if(!empty($image)){
				return ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$image;
			}
		}
		
		public function destroy($id=0, $db_field=""){
			@$sliderImg_path = $this->image_path_2($this->slider_image);
			@$sliderTabImg_path = $this->image_path_2($this->sliderTab_image);
			@$captionImg_path = $this->image_path_2($this->caption_image);
			
			(file_exists($sliderImg_path) ? unlink($sliderImg_path) : false);
			(file_exists($sliderTabImg_path) ? unlink($sliderTabImg_path) : false);
			(file_exists($captionImg_path) ? unlink($captionImg_path) : false);

			if($this->delete($id, $db_field, $multiple=false)){
				return true;
			}else{
				// database delete failed
				return false;
			}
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
	//	******************************************************	//
	//	******************************************************	//
	//	******************************************************	//
?>