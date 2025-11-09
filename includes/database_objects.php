<?php
	//require_once(ROOT_FOLDER.DS.'database.php');
	require_once(LIBRARY_PATH.DS.'database.php');
	
	class DatabaseObjects{
		
		// This retrieves the new id every time there's an insert		
		public static $new_id;
		
		public $errors = array();
		public $success = array();
		
		public $complete;
	
		protected static $image_mime_types = array('image/pjpeg'=>"jpg", 'image/jpeg'=>"jpg", 'image/jpg'=>"jpg", 'image/png'=>"png", 'image/x-png'=>"png", 'image/gif'=>"gif");
		
		protected $upload_errors = array(
UPLOAD_ERR_OK			=>	"Upload Successful.", 
UPLOAD_ERR_INI_SIZE		=>	"Your file is larger than the maximum size.",
UPLOAD_ERR_FORM_SIZE	=>	"The size of your file is not allowed.", 
UPLOAD_ERR_PARTIAL		=>	"could not save your company picture.<br />Please try again or <a href=\"contact.php\">report</a> this.", 
UPLOAD_ERR_NO_FILE		=>	"No file was specified or the file location was not available.", 
UPLOAD_ERR_NO_TMP_DIR	=>	"Temporary directory cannot be found.", 
UPLOAD_ERR_CANT_WRITE	=>	"Could not save your new picture. Possibly due to permissions on it.<br />Please try again or <a href=\"contact.php\">report</a> this.", 
UPLOAD_ERR_EXTENSION	=>	"You selected an invalid image file. A valid image file is required."
);
		
		public static function validate_image($extension, $mime){
			foreach (self::$image_mime_types as $mime_type => $ext) {
				if($extension == $ext && $mime == $mime_type){
					$message = 1;
					break;
				}else{
					$message = 0;
				}
			}
			return $message;
		}
		
		public function get_extension($file, $fields=""){
			$full_name = basename($file['name']);
			$extension = strtolower(substr($full_name, strrpos($full_name, '.') + 1));
			$validate_img = $this->validate_image($extension, $file['type']);
			
			$image_ext = array_unique(self::$image_mime_types);
			$req_ext = "";
			foreach ($image_ext as $mime_type => $ext) {
				$req_ext.= strtoupper($ext)." ";
			}
				
			if($validate_img == 1){
				$this->attach_file($file, $fields);
			}else{
				$this->errors[] = $this->upload_errors[UPLOAD_ERR_EXTENSION];
				$this->errors[] = "Only <strong>".$req_ext."</strong> image extensions are accepted for upload.<br />";
				return false;
			}
		}
		
		// Pass in the image file as an argument
		public function attach_file($file, $fields){
			if(!$file || empty($file) || !is_array($file)){
				// error: nothing uploaded or wrong argument usage
				$this->errors[] = $this->upload_errors[UPLOAD_ERR_NO_FILE];
				return false;
			}elseif($file['error'] != 0){
				// upload_errors[] is a declared array above
				$this->errors[] = $this->upload_errors[$file['error']];
				return false;
			}else{
				foreach($fields as $field => $name){
					// Set object attributes to the form parameters.
					if($name === "tmp_name"){
						$this->$field($file[$name]);
					}
					if($name === "name"){
						// basename gets just the name of the file e.g name.ext
						$this->$field = basename($file[$name]);
					}
					$this->$field = $file[$name];
				}
				// Don't worry about saving anything to the database yet.
				return true;
			}
		}
		
		
		
		// visible only works when public is true
		// order is required "usually the id of the table"
		// like_field & like works together but are both optional "both must be either empty/not"
		// per_page & offset works together but are both optional "both must be either empty/not"
		// ascORdesc is optional "takes only desc/asc"
		public static function find_all($visible_field="", $order_field="", $public=false, $like_field="", $like="", $per_page="", $offset="", $ascORdesc=""){
			global $database;
			
			$list_all = "select * from ";
			$list_all .= static::$table_name;
			if($public){
				$list_all .= " where {$visible_field} = 1 ";	
			}
			if( !empty($like_field) && !empty($like) ){
				if($public){
					// Only when public was activated
					$list_all .= " and ".$like_field." like '%".$like."%'";
				}else{
					// Only when public was not activated
					$list_all .= " where ".$like_field." like '%".$like."%'";
				}
			}
			$list_all .= " order by {$order_field}";
			if(!empty($ascORdesc)){
				$list_all .= " {$ascORdesc} ";
			}/*else{
				$list_all .= " desc ";
			}*/
			if( !empty($per_page) ){
				$list_all .= "limit {$per_page} ";
				$list_all .= "offset {$offset}";
			}
			
			$list_returned = $database->all_Queries($list_all);
			return $list_returned;
		}
		
		
		public static function find_by_id($this_id=0, $field_name=""){
			global $database;
			
			$result_array = static::find_by_sql("select * from ".static::$table_name." where {$field_name}=".$database->escape_value($this_id)." limit 1");
			// array_shift() grab the first element
			return !empty($result_array) ? array_shift($result_array) : false;
		}
		
		public static function findOne_by_twoIDs($id_1=0, $field_1_name="", $id_2=0, $field_2_name=""){
			global $database;
			
			$sql = "select * from ";
			$sql .= static::$table_name;
			$sql .= " where";
			$sql .= " {$field_1_name}=".$database->escape_value($id_1);
			$sql .= " and {$field_2_name}=".$database->escape_value($id_2);
			$sql .= " limit 1";
			
			$result_array = static::find_by_sql($sql);
			
			// array_shift() grab the first element
			return !empty($result_array) ? array_shift($result_array) : false;
		}
		
		
		public static function findMultiple_by_id($visible_field="", $order_field="", $this_id=0, $field_name="", $public=false, $per_page="", $offset="", $ascORdesc=""){
			global $database;
			
			$get_selected = "select * from ".static::$table_name." where";
			if($public){
				$get_selected .= " {$visible_field} = 1 and";	
			}
			$get_selected .= " {$field_name} = {$this_id}";
			$get_selected .= " order by {$order_field}";
			if(!empty($ascORdesc)){
				$get_selected .= " {$ascORdesc} ";
			}/*else{
				$get_selected .= " desc ";
			}*/
			if( !empty($per_page) ){
				$get_selected .= "limit {$per_page} ";
				$get_selected .= "offset {$offset}";
			}
			
			$selected_returned = $database->all_Queries($get_selected);
			return $selected_returned;
		}
		
		
		public static function find_by_id_4rm2Tables($table_1="", $table_1_field="", $table_2="", $table_2_field="", $on_this_field=""){
			global $database;
			
			$get_selected = "select * from ";
			$get_selected .= "{$table_1}, {$table_2} where ";
			$get_selected .= $table_1.".".$table_1_field."=".$table_2.".".$table_2_field;
			$get_selected .= " and ".$table_1.".".$table_1_field."=".$on_this_field;
			$get_selected .= " order by ".$table_1.".".$table_1_field;
			$get_selected .= " desc limit 1";
			
			$selected_returned = $database->all_Queries($get_selected);
			return $selected_returned;
		}
		
		
		//private function has_attribute($table_field){
		protected function has_attribute($table_field){
			// get_object_vars returns an associative array with all attributes
			// (incl. private ones!) as the keys and their current values as the value
			
			$object_vars = $this->attributes();
			//$object_vars = static::attributes();
			
			// Does this table field "array_key_exists()" exist?
			return array_key_exists($table_field, $object_vars);
		}
		
		
		
		// escape sql objects table field name attributes and values
		// to be used that are received from database
		protected function sanitized_attributes(){
			global $database;
			$clean_attributes = array();
			// sanitize the values before submitting
			foreach($this->attributes() as $key => $value){
				$clean_attributes[$key] = $database->escape_value($value);
			}
			return $clean_attributes;
		}
		
		
		
		public function create(){
			global $database;
			$attributes = $this->sanitized_attributes();
			
			//$sql = "INSERT INTO ".self::$users_table." (";
			$sql = "INSERT INTO ".static::$table_name." (";
			$sql .= join(", ", array_keys($attributes));
			$sql .= ") VALUES ('";
			$sql .= join("', '", array_values($attributes));
			$sql .= "')";
			
			// $database->all_Queries("LOCK TABLES ".static::$table_name." WRITE");
			if($database->all_Queries($sql)){
				// get the new id
				//$this->id = $database->get_lastID();
				static::$new_id = $database->get_lastID();
				// $database->all_Queries("UNLOCK TABLES");
				return true;
			}else{
				return false;
			}
		}
		
		public function update($this_id, $db_field=""){
			global $database;
			$attributes = $this->sanitized_attributes();
			$table_fields_pairs = array();
			foreach($attributes as $key => $value){
				// $table_fields_pairs[] = "'{$key}'=>'{$value}'";
				// $table_fields_pairs["$key='{$value}'"] = "{$key}='{$value}'";
				$table_fields_pairs["{$key}='{$value}'"] = "{$key}='{$value}'";
			}
			
			//$sql = "UPDATE ".self::$users_table." SET ";
			$sql = "UPDATE ".static::$table_name." SET ";
			$sql .= join(", ", array_keys($table_fields_pairs));
			$sql .= " WHERE {$db_field}=".$database->escape_value($this_id);
			$database->all_Queries($sql);
			return($database->get_affectedRow() == 1) ? true : false;
		}
		
		public function update_multiple($table="", $change_field="", $new_value="", $where_this_field="", $this_id){
			global $database;
			
			$sql = "UPDATE ".$table." SET ";
			$sql .= "{$change_field}={$new_value} ";
			$sql .= "WHERE {$where_this_field}={$this_id}";
			$database->all_Queries($sql);
			return($database->get_affectedRow() >= 1) ? true : false;
		}
		
		public function delete($this_id=0, $db_field="", $multiple=false){
			global $database;
			
			$sql = "DELETE";
			$sql .= " FROM ".static::$table_name;
			$sql .= " WHERE {$db_field}=".$database->escape_value($this_id);
			if(!$multiple){
				$sql .= " LIMIT 1";
			}
			
			$database->all_Queries($sql);
			// return($database->get_affectedRow() == 1) ? true : false;
			return($database->get_affectedRow() >= 1) ? true : false;
		}
		
		
		public static function count_all_1(){
			global $database;
	
			// $sql = $database->all_Queries("SELECT COUNT(".static::$table_name.") FROM ".static::$table_name);
			$sql = $database->all_Queries("SELECT COUNT(".static::$table_name.") FROM ".static::$table_name." WHERE visible=1");
			$count_AllComment = $database->get_selectedResults($sql);
			for($i = 0; $i < count($sql); $i++) {
				if($count_AllComment[$i] == "1"){
					$suffix = "";
				}else{
					$suffix = "s";
				}
				echo "<span class=\"numOF_comments\">{$count_AllComment[$i]}</span> <span>comment{$suffix}.</span>";
			}
			
		}
		
		
		public static function count_all_2($this_table=""){
			global $database;
		
			// This will count all into a row
			$sql = "select count(*) from {$this_table}";
			$result_set = $database->all_Queries($sql);
			$row = $database->get_selectedResults($result_set);
			
			// array_shift() grab the first element/row
			return array_shift($row);
		}
		
		
		public static function count_all_3($this_table=""){
			global $database;
		
			// This will count all those with visibility into a row
			$sql = "select count(*) from {$this_table} where visible=1";
			$result_set = $database->all_Queries($sql);
			$row = $database->get_selectedResults($result_set);
			
			// array_shift() grab the first element/row
			return array_shift($row);
		}
		
	}
?>