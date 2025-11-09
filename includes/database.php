<?php
	//require_once(LIBRARY_PATH.DS."db_conn.php");
	
	class MySQLDatabase{
		
		private $connection;
		public $last_query;
		
		// Escape special characters
		private $magic_quotes_active;
		private $mysql_real_escape_string_exist;
		
		// Run the following first automatically
		function __construct(){
			// Run the connection
			$this->open_connection();
			
			// Turn on Magic Quotes
			$this->magic_quotes_active = get_magic_quotes_gpc();
			
			// Only if this function exists in this version of PHP
			$this->mysql_real_escape_string_exist = function_exists( "mysql_real_escape_string" );
		}
		
		public function open_connection(){
			$this->connection = mysql_pconnect(SERVER, USER, PASS);
			if(!$this->connection){
				die("Failed to connect to the database.".mysql_error());
			}else{
				$db = mysql_select_db(DATABASE, $this->connection);
				if(!$db){
					die("Database not selected.".mysql_error());
				}
			}
		}
		
		public function close_connection(){
			if(isset($this->connection)){
				mysql_close($this->connection);
				unset($this->connection);
			}
		}
		
		
		
		//**********************************************//
		//**********************************************//
		// Common Database Methods
		public function all_Queries($query){
			$this->last_query = $query;
			$result = mysql_query($query, $this->connection);
			
			// Was this query successfull?
			$this->query_status($result);
			
			return $result;
		}
		
		private function query_status($result){
			if(!$result){
				$output = "<strong>Sorry, this request has failed:</strong> ".mysql_error()."<br /><br />";
				$output .= "<strong>You requested for:</strong> ".$this->last_query;
				die($output);
			}
		}
		
		public function escape_value( $value ){
			if( $this->mysql_real_escape_string_exist ){
				// PHP v4.3.0 or higher
				// Undo any magic quote effects so mysql_real_escape_string can do the work
				if( $this->magic_quotes_active ){
					$value = stripslashes( $value );
				}
				// Get the stripped slashes value into mysql_real_escape_string()
				$value = mysql_real_escape_string( $value );
			}else{
				// before PHP v4.3.0
				// If magic quotes aren't already on then add slashes manually
				if( !$this->magic_quotes_active ){
					$value = addslashes( $value );
				}
				// If magic quotes are active, then the slashes already exist
			}
			return $value;
		}
		
		public function get_lastID(){
			return mysql_insert_id($this->connection);
		}
		
		public function get_numOFrows($result_set){
			return mysql_num_rows($result_set);
		}
		
		public function get_selectedResults($result_set){
			return mysql_fetch_array($result_set);
		}
		
		public function get_associativeResults($result_set){
			return mysql_fetch_assoc($result_set);
		}
		
		public function get_affectedRow(){
			return mysql_affected_rows($this->connection);
		}
	}
	$database = new MySQLDatabase();
?>