<?php
	//require_once(ROOT_FOLDER.DS."database.php");
	require_once(LIBRARY_PATH.DS."database.php");
	
	class Comments extends DatabaseObjects{
		
		protected static $table_name = "comment";
		
		protected static $comments_table_fields = array('c_id', 'user_id', 'comment', 'date', 'visible');
		public $c_id;
		public $user_id;
		public $comment;
		public $date;
		public $visible;
		
		public $comment_id;
		public $usersid;
		
		
			
		public function get_allComments($per_page, $offset, $public=false){
			global $database;
			
			$query = " select * from ";
			$query .= "users, comment where ";
			// This select gets us the username
			$query .= "users.userID=comment.user_id ";
			if($public){
				$query .= "and comment.visible=1 ";
			}
			$query .= "order by comment.c_id ";
			//$query .= "desc limit {$per_page} ";
			/*if($offset != -4){
				$query .= "offset {$offset} ";
			}*/
			 
			if( !empty($per_page) ){
				$query .= "desc limit {$per_page} ";
				$query .= "offset {$offset}";
			}
			//$query .= "offset 1 ";
			
			$comments_returned = $database->all_Queries($query);
			
			return $comments_returned;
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
			foreach(self::$comments_table_fields as $field){
				// If any of them exists in the database
				if(property_exists($this, $field)){
					// Make the field name already existing in the array "$attributes[]" index equal to array "$users_table_fields" that will be received from above
					$attributes[$field] = $this->$field;
				}
			}
			return $attributes;
		}
		
	}
	
	
	
	class replies extends DatabaseObjects{
		
		/*		***** REPLY TABLE ATTRIBUTES *****		*/
		protected static $table_name = "reply";
		
		protected static $reply_table_fields = array('reply_id', 'id4comment_tb', 'reply', 'guest_id', 'visible');
		public $reply_id;
		public $id4comment_tb;
		public $reply;
		public $guest_id;
		public $visible;
		/*		**********************************		*/
		
		
		public static function get_allReplies($onThis_commentID, $public=false){
			global $database;
			
			$query = " select * from reply, users, joincandr, comment where ";
			
			// Get all replies pointing to a particular comment
			$query .= "reply.reply_id=joincandr.reply_id and ";
			// and an associated link between reply & comment
			$query .= "reply.id4comment_tb=comment.c_id and ";
			// use that link to its corresponding returned comment.
			$query .= "reply.id4comment_tb='".$onThis_commentID."' and ";
			// Get the username of the replier
			$query .= "reply.guest_id=users.userID ";
			if($public){
				$query .= "and reply.visible=1 ";
			}
			$query .= " order by reply.reply_id desc limit 5 ";
			
			$replies_returned = $database->all_Queries($query);
			
			return $replies_returned;
		}
		
		
		function join_replyTo_comment(){
			global $database;

			//$database->all_Queries("LOCK TABLES joincandr WRITE");
			$joinReply_toComment = "insert into joincandr";
			$joinReply_toComment .= " set comment_id=".$this->id4comment_tb;
			$joinReply_toComment .= ", reply_id=".self::$new_id;
			//$database->all_Queries("UNLOCK TABLES");
			$database->all_Queries($joinReply_toComment);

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
			foreach(self::$reply_table_fields as $field){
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