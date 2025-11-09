<?php
	//require_once(ROOT_FOLDER.DS."database.php");
	require_once(LIBRARY_PATH.DS."database.php");
	
	//	******************************************************	//
	/*	***	****************SUBPAGES CLASS**************	***	*/
	//	******************************************************	//
	class subPages_imageManager extends DatabaseObjects{
		
		protected static $table_name = "subpages_images";
		
		protected static $table_fields = array('id', 'subpage_bodyID', 'image_1', 'image_2', 'image_3', 'image_4', 'image_5', 'image_6', 'visible');
		public $id;
		public $subpage_bodyID;
		public $image_1;
		public $image_2;
		public $image_3;
		public $image_4;
		public $image_5;
		public $image_6;
		public $visible;
		
		
		protected $upload_directory = "_images/pages/subpages";
		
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
				
			}else{
				if(!empty($this->errors)){
					$this->complete = 0;
					return false;
				}
				$image_target_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$this->$image_num;
				move_uploaded_file($this->image_temp_path, $image_target_path);
				file_exists($image_old_path) ? unlink($image_old_path) : false;
				if($this->update($this->id, $db_field="id") && $database->get_affectedRow() == 1){
					$this->complete = 1;
					unset($this->image_temp_path);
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
			if(!empty($image)){
				return ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$image;
			}/* else{
				return ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$this->;
			} */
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
	
	
	class subPages_bodyManager extends DatabaseObjects{
		
		protected static $table_name = "subpages_body";
		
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
	
	class subPages_captionManager extends DatabaseObjects{
		
		protected static $table_name = "subpages_caption";
		
		protected static $table_fields = array('cap_id', 'subPage_id', 'caption');
		public $cap_id;
		public $subPage_id;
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