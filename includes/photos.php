<?php
	//require_once(ROOT_FOLDER.DS."database.php");
	require_once(LIBRARY_PATH.DS."database.php");
	
	class Photographs extends DatabaseObjects{
		
		// ************************************************** //
		//public static $profilePics_table = "profile_pics";
		public static $table_name = "profile_pics";
		
		public static $profilePics_table_fields = array('id', 'users_id', 'file_name', 'file_type', 'file_size', 'visible');
		public $id;
		public $users_id;
		public $file_name;
		public $file_type;
		public $file_size;
		public $visible;
		
		private $uImg_temp_path;
		protected $upload_directory = "_userprofileimages";
		// ************************************************** //
		
		public function temp_path($temp_path){
			$this->uImg_temp_path = $temp_path;
		}
		
		public function get_info_toUpdate($id_inUserClass=0){
			global $database;
			
			$sql = "select * from ".self::$table_name;
			$sql .= " where users_id=";
			if(!empty($id_inUserClass)){
				$sql .= $database->escape_value($id_inUserClass);
			}else{
				$sql .= $database->escape_value($this->users_id);
				//$sql .= $database->escape_value(self::$users_id);
			}
			$sql .= " limit 1";
			//$result_array = $this->find_by_sql($sql);
			$result_array = self::find_by_sql($sql);
			
			return !empty($result_array) ? array_shift($result_array) : false;
		}
		
		public function save($profile_img_sent){
			$profilePic_exist = self::get_info_toUpdate();
			
			$target_path = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$this->file_name;
			
			$old_file = ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$profilePic_exist->file_name;
			
			$file_upload_success = "Your new profile picture has successfully been saved.";
			
			// If a record already exists
			// then go ahead & perform an update
			if(!empty($profilePic_exist->users_id)){
				
				//	*************************	//
				// If visibility set to 1 & no file was sent
				if($this->visible == 1 && $profile_img_sent == 0){
					// Send this message only when visibility was checked.
					if($profilePic_exist->visible != $this->visible){
						$this->success[] = "Your profile picture is now showing.";
					}
					$profilePic_exist->visible = $this->visible;
					$profilePic_exist->update($profilePic_exist->id, $db_field="id");
					return true;
				
				//	*************************	//
				// If visibility set to 1 & a file was sent
				}elseif($this->visible == 1 && $profile_img_sent == 1){
					// In case errors came up
					if(!empty($this->errors)){ return false; }
					
					if(empty($this->file_name) || empty($this->temp_path)){
						// $this->visible = 0;
						$this->errors[] = $this->upload_errors[UPLOAD_ERR_NO_FILE];
						return false;
					}
					
					// If the old pic is the same as the new
					if($profilePic_exist->file_name == $this->file_name){
						// & was uploaded by the same user
						if(file_exists($target_path)){
							$this->errors[] = "You can't select a picture same as your current profile picture.";
							return false;
						}
					}else{
						$profilePic_exist->file_name = $this->file_name;
						$profilePic_exist->file_type = $this->file_type;
						$profilePic_exist->file_size = $this->file_size;
						
						if($profilePic_exist->update($profilePic_exist->users_id, $db_field="users_id")){
							file_exists($old_file) ? unlink($old_file) : false;
							move_uploaded_file($this->temp_path, $target_path);
							unset($this->temp_path);
							$this->success[] = $file_upload_success;
							return true;
						}else{
							$this->errors[] = $this->upload_errors[UPLOAD_ERR_PARTIAL];
							return false;
						}
					}
					
				// If visible set to 0 & a file was not sent
				}elseif($this->visible == 0 && $profile_img_sent == 0){
					// Send this message only when visibility was checked.
					if($profilePic_exist->visible != $this->visible){
						$this->errors[] = "Your profile picture will not be showing.";
					}
					$profilePic_exist->visible = $this->visible;
					$profilePic_exist->update($profilePic_exist->id, $db_field="id");
					return true;
				}
			
			// Otherwise create a new record
			}else{
				
				// If visibility set to 1 & no file was sent
				if($this->visible == 1 && $profile_img_sent == 0){
					$this->errors[] = "You need to select a profile picture.";
					return false;
					
				// Accept both visibility values.
				}elseif($profile_img_sent == 1){
					
					if(!empty($this->errors)){ return false; }
					
					if(empty($this->file_name) || empty($this->temp_path)){
						$this->errors[] = $this->upload_errors[UPLOAD_ERR_NO_FILE];
						return false;
					}
		
					if(file_exists($target_path)){
						$this->errors[] = "The file {$this->file_name} already exists or someone's already using it<br />Please select another one.";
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
						$this->errors[] = $this->upload_errors[UPLOAD_ERR_CANT_WRITE];
						return false;
					}
				}else{
					// Both file & visible was set to 0
				}
				
			}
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
		
		public function image_path(){
			return $this->upload_directory.DS.$this->file_name;
		}
		
		public function image_path_2($image=""){
			// return $this->upload_directory.DS.$image;
			return ROOT_FOLDER.DS.'public'.DS.$this->upload_directory.DS.$image;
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
			$attributes = array();
			// Get the names in the $users_table_fields array individually
			foreach(self::$profilePics_table_fields as $field){
				// If any of them exists in the database
				if(property_exists($this, $field)){
					// Make the field name already existing in the array "$attributes[]" index equal to array "$users_table_fields" that will be received from above
					$attributes[$field] = $this->$field;
				}
			}
			return $attributes;
		}
		
		
		/*
		// *** WHEN update_1 FOUND IN DATABASE_OBJECTS FAILS *** //
		public function update_2(){
			global $database;
			
			//$sql = "update ".self::$profilePics_table." set ";
			$sql = "update ".self::$table_name." set ";
			$sql .= "file_name='".$this->file_name;
			$sql .= "', type='".$this->type;
			$sql .= "', size='".$this->size;
			$sql .= "' where users_id=".$database->escape_value($this->users_id);
			$database->all_Queries($sql);
			
			return($database->get_affectedRow() == 1) ? true : false;
		}
		// **************************** //*/
	}
?>