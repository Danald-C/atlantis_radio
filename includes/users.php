<?php
	//require_once(ROOT_FOLDER.DS."database.php");
	require_once(LIBRARY_PATH.DS."database.php");
	
	class Users extends DatabaseObjects{
		
		//protected static $users_table = "users";
		protected static $table_name = "users";
		
		protected static $users_table_fields = array('userID', 'username', 'password', 'email', 'dom'/* , 'author', 'partner' */, 'visible');
		public $userID;
		public $username;
		public $password;
		public $email;
		public $dom;
		// public $author;
		// public $partner;
		public $visible;
		
		
		public static function authenticate($username="", $password="", $email=""/* , $active=false */){
			global $database;
			
			$username = $database->escape_value($username);
			$password = $database->escape_value($password);
			$email = $database->escape_value($email);
			
			$sql = "select * from ".self::$table_name;
			$sql .= " where username = '{$username}' ";
			if(!empty($email)){
				$sql .= "and email = '{$email}' ";
			}else{
				$sql .= "and password = '{$password}' ";
			}
			/* if($active){
				$sql .= "and visible=1 ";
			} */
			$sql .= "limit 1";
			
			$result_array = self::find_by_sql($sql);
			
			// array_shift() grabs the first element
			return !empty($result_array) ? array_shift($result_array) : false;
		}
		
		public function update_user(){
			$this->update();
		}
		
		public static function uname_and_pPic_4Comments(){
			global $database;
			
			$query = " select * from ";
			$query .= "users, profile_pics where ";
			$query .= "users.userID=profile_pics.users_id ";
			
			$returned_values = self::find_by_sql($query);
			//$returned_values = $database->all_Queries($query);
			
			return $returned_values;
		}
		
		// This has been called at login
		public function user_profilePic(){
			return Photographs::get_info_toUpdate($this->userID);
		}
		
		
		
		//**********************************************//
		//**********************************************//
		// Common Database Methods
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
			foreach(self::$users_table_fields as $field){
				// If any of them exists in the database
				if(property_exists($this, $field)){
					// Make the field name already existing in the array "$attributes[]" index equal to array "$users_table_fields" that will be received from above
					$attributes[$field] = $this->$field;
				}
			}
			return $attributes;
		}
	}
//////////////////////////////////////////////////////////////////////
/********************************************************************/
	
	
/********************************************************************/
//////////////////////////////////////////////////////////////////////	
	class formalInfo extends Users{
		
		//protected static $formal_info_table = "formal_info";
		protected static $table_name = "formal_info";
		
		protected static $formal_info_table_fields = array('formal_infoID', 'users_id', 'first_name', 'other_names', 'company', 'website', 'country', 'phone', 'description');
		//public $formal_info_id;
		public $formal_infoID;
		public $users_id;
		public $first_name;
		public $other_names;
		public $company;
		public $website;
		public $country;
		public $phone;
		public $description;
		
		
		public function get_formalInfo_toUpdate(){
			global $database;
			//$sql = "select * from ".self::$formal_info_table;
			$sql = "select * from ".self::$table_name;
			$sql .= " where users_id=".$database->escape_value($this->users_id);
			$sql .= " limit 1";
			//$result_array = self::find_by_sql($sql);
			$result_array = self::find_by_sql($sql);
			return !empty($result_array) ? array_shift($result_array) : false;
		}
		
		public function update_formalInfo(){
			$formalInfo_exist = $this->get_formalInfo_toUpdate();
			if(!empty($formalInfo_exist)){
				//$this->formal_info_id = $formalInfo_exist->formal_info_id;
				$this->formal_infoID = $formalInfo_exist->formal_infoID;
				$this->users_id = $formalInfo_exist->users_id;
				if($this->update($formalInfo_exist->formal_infoID, $db_field="formal_infoID")){
					$this->success[] = "Your company information was successfully saved.";
				}else{
					$this->errors[] = "Something must have went wrong. Failed to save company information.";
				}
			}else{
				if($this->create()){
					$this->success[] = "Your company information was successfully created.";
				}else{
					$this->errors[] = "Something must have went wrong. Failed to create new company information.";
				}
			}
		}
		
		
		//**********************************************//
		//**********************************************//
		// Common Database Methods
		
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
			foreach(self::$formal_info_table_fields as $field){
				// If any of them exists in the database
				if(property_exists($this, $field)){
					// Make the field name already existing in the array "$attributes[]" index equal to array "$users_table_fields" that will be received from above
					$attributes[$field] = $this->$field;
				}
			}
			return $attributes;
		}
		
	}
	
	
	class formalInfo_compImg extends Users{
		
		//protected static $formal_info_table = "formal_info";
		protected static $table_name = "formal_info_comp_img";
		
		protected static $image_table_fields = array('id', 'formal_info_id', 'file_name', 'visible');
		public $id;
		public $formal_info_id;
		public $file_name;
		public $visible;
		
		
		private $compImg_temp_path;
		protected $upload_directory = "_images/pages/aside_membersInfo";
		
		
		public function temp_path($temp_path){
			$this->compImg_temp_path = $temp_path;
		}
		
		
		
		public function get_info_toUpdate($this_formalInfo_id=0){
			global $database;
			
			$sql = "select * from ".self::$table_name;
			$sql .= " where formal_info_id=";
			if(!empty($this_formalInfo_id)){
				$sql .= $database->escape_value($this_formalInfo_id);
			}else{
				$sql .= $database->escape_value($this->formal_info_id);
			}
			$sql .= " limit 1";
			
			$result_array = self::find_by_sql($sql);
			
			return !empty($result_array) ? array_shift($result_array) : false;
		}
		
		public function save($comp_img_sent){
			$formalInfo_img = self::get_info_toUpdate();
			
			$old_file = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$formalInfo_img->file_name;
			
			$target_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$this->file_name;
			
			$file_upload_success = "Your new picture has successfully been saved.";
			
			// If a record already exists
			// then go ahead & perform an update
			if(!empty($formalInfo_img->formal_info_id)){
				//	*************************	//
				// If visibility set to 1 & no file was sent
				if($this->visible == 1 && $comp_img_sent == 0){
					// Send this message only when visibility was checked.
					if($formalInfo_img->visible != $this->visible){
						$this->success[] = "The picture for your company is now showing.";
					}
					$formalInfo_img->visible = $this->visible;
					$formalInfo_img->update($formalInfo_img->id, $db_field="id");
					return true;
				
				//	*************************	//
				// If visibility set to 1 & a file was sent
				}elseif($this->visible == 1 && $comp_img_sent == 1){
					// In case errors came up
					if(!empty($this->errors)){ return false; }
					
					if(empty($this->file_name) || empty($this->temp_path)){
						$this->errors[] = $this->upload_errors[UPLOAD_ERR_NO_FILE];
						return false;
					}
					
					// If the old pic is the same as the new
					if($formalInfo_img->file_name == $this->file_name){
						// & was uploaded by the same user
						if(file_exists($target_path)){
							// Just set visibility to 1
							$formalInfo_img->visible = 1;
						}
					}else{
						file_exists($old_file) ? unlink($old_file) : false;
						move_uploaded_file($this->temp_path, $target_path);
					}
					
					$formalInfo_img->file_name = $this->file_name;
					if($formalInfo_img->update($formalInfo_img->formal_info_id, $db_field="formal_info_id")){
						unset($this->temp_path);
						$this->success[] = $file_upload_success;
						return true;
					}else{
						$this->errors[] = $this->upload_errors[UPLOAD_ERR_PARTIAL];
						return false;
					}
					
					
					
				// If visible set to 0 & a file was not sent
				}elseif($this->visible == 0 && $comp_img_sent == 0){
					// Send this message only when visibility was checked.
					if($formalInfo_img->visible != $this->visible){
						$this->errors[] = "The picture for your company will not be showing.";
					}
					$formalInfo_img->visible = $this->visible;
					$formalInfo_img->update($formalInfo_img->id, $db_field="id");
				}
			
			// Otherwise create a new record
			}else{
				if($this->visible == 1){
					if(!empty($this->errors)){ return false; }
					
					if(empty($this->file_name) || empty($this->temp_path)){
						$this->errors[] = $this->upload_errors[UPLOAD_ERR_NO_FILE];
						return false;
					}
		
					if(file_exists($target_path)){
						$this->errors[] = "The file {$this->file_name} already exists.";
						return false;
					}
					
					if(move_uploaded_file($this->temp_path, $target_path)){
						if($this->create()){
							unset($this->temp_path);
						}
						$this->success[] = $file_upload_success;
						return true;
					}else{
						// File was not moved.
						$this->errors[] = $this->upload_errors[UPLOAD_ERR_PARTIAL];
						return false;
					}
				}else{
					// Visible is 0
				}
			}
		}
		
		public function image_path($image="", $absolute=false){
			$full_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$image;
			$relative_path_1 = $this->upload_directory.DS.$this->file_name;
			$relative_path_2 = $this->upload_directory.DS.$image;
			if($absolute){
				if(!empty($image)){
					return '../public/'.$relative_path_1;
				}
			}else{
				if(!empty($image)){
					return '../public/'.$relative_path_2;
				}
			}
			// return ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$image;
		}
		
		public function image_path_2($image=""){
			// return $this->upload_directory.DS.$image;
			return ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$image;
		}
		
		public function destroy(){
			// First remove the database entry
			/*if($this->delete()){
				// then remove the file
				$target_path = SITE_ROOT.DS.'public'.DS.$this->image_path();
				return unlink($target_path) ? true : false;
			}else{
				// database delete failed
				return false;
			}*/
		}
		
		
		//**********************************************//
		//**********************************************//
		// Common Database Methods
		
		public static function find_by_sql($sql=""){
			global $database;
			$result_set = $database->all_Queries($sql);
			$object_array = array();
			while($row = $database->get_selectedResults($result_set)){
				$object_array[] = self::instantiate($row);
			}
			return $object_array;
		}
		
		
		private static function instantiate($row){
			//$called_class = get_called_class();
			//$object = new $called_class;
			$object = new self;
			
			foreach($row as $table_field=>$value){
				if($object->has_attribute($table_field)){ 
					$object->$table_field = $value;
				}
			}
			return $object;
		}
		
		
		protected function attributes(){
			$attributes = array();
			
			foreach(self::$image_table_fields as $field){
				if(property_exists($this, $field)){
					$attributes[$field] = $this->$field;
				}
			}
			return $attributes;
		}
	}

?>