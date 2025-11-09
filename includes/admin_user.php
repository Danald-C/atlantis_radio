<?php
	//require_once(ROOT_FOLDER.DS."database.php");
	require_once(LIBRARY_PATH.DS."database.php");
	
	class admin_Users extends DatabaseObjects{
		
		protected static $table_name = "admin_users";
		
		protected static $users_table_fields = array('admin_id', 'username', 'password', 'privilege', 'suspend');
		public $admin_id;
		public $username;
		public $password;
		public $privilege;
		public $suspend;
		
		
		public static function authenticate($username="", $password=""){
			global $database;

			$username = $database->escape_value($username);
			$password = sha1($database->escape_value($password));
			// $password = $database->escape_value($password);
			
			$sql = "select * from ".self::$table_name;
			$sql .= " where username = '{$username}' ";
			$sql .= "and password = '{$password}' ";
			$sql .= "limit 1";
			$result_array = self::find_by_sql($sql);
			
			// array_shift() grabs the first element
			return !empty($result_array) ? array_shift($result_array) : false;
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
	class admin_formalInfo extends DatabaseObjects{
		
		protected static $table_name = "admin_formalinfo";
		
		protected static $formal_info_table_fields = array('id', 'admin_userID', 'first_name', 'other_names');
		public $id;
		public $admin_userID;
		public $first_name;
		public $other_names;
		
		
		public function admin_fullName(){
			if(isset($this->first_name) && isset($this->other_names)){
				return $this->first_name." ".$this->other_names.",";
			}else{
				return "";
			}
		}
		
		public function get_formalInfo_toUpdate(){
			global $database;
			
			$sql = "select * from ".self::$table_name;
			$sql .= " where admin_userID=".$database->escape_value($this->admin_userID);
			$sql .= " limit 1";
			$result_array = self::find_by_sql($sql);
			return !empty($result_array) ? array_shift($result_array) : false;
		}
		
		public function update_formalInfo(){
			$formalInfo_exist = $this->get_formalInfo_toUpdate();
			if(!empty($formalInfo_exist)){
				$this->id = $formalInfo_exist->id;
				$this->users_id = $formalInfo_exist->users_id;
				$this->update($formalInfo_exist->id, $db_field="id");
			}else{
				$this->create();
			}
			//$this->update();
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

?>