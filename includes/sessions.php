<?php
	class Session{
	
		private $logged_in = false;
		private $admin_logged_in = false;
		
		public $user_id;
		public $username;
		public $page_name;
		public $profile_pic;
		public $visible;
		
		public $message;
		public $message_array_1 = array();
		public $message_array_2 = array();
		public $message_array_3 = array();
		// protected $multiple_mesages;
		
		public $values;
		
		public $admin_user_id;
		public $admin_username;
		public $admin_privilege;
	
		function __construct(){
			session_start();
			$this->check_message();
			$this->check_login();
			$this->check_admin_login();
			$this->check_profile_pic();
			$this->check_visibility();
			$this->check_multiple_values();
			if($this->logged_in){
				// actions to take right away if user is logged in
			}else{
				// actions to take right away if user is not logged in
			}
		}
	
		public function is_logged_in(){
			return $this->logged_in;
		}
		
		
		public function is_adminLogged_in(){
			return $this->admin_logged_in;
		}
	
		public function login($user_found){
			if($user_found){
				$this->user_id = $_SESSION['user_id'] = $user_found->userID;
				$this->username = $_SESSION['username'] = $user_found->username;
				$this->logged_in = true;
			}
		}
	
		public function admin_login($admin_user_found){
			if($admin_user_found){
				$this->admin_user_id = $_SESSION['admin_user_id'] = $admin_user_found->admin_id;
				$this->admin_username = $_SESSION['admin_username'] = $admin_user_found->username;
				$this->admin_privilege = $_SESSION['admin_privilege'] = $admin_user_found->privilege;
				$this->admin_logged_in = true;
			}
		}
	
		public function profile_pic($profilePic_found){
			if($profilePic_found){
				$this->profile_pic = $_SESSION['profile_pic'] = $profilePic_found->file_name;
				$this->visible = $_SESSION['visible'] = $profilePic_found->visible;
			}else{
					unset($_SESSION['profile_pic']);
					unset($this->profile_pic);
			}
		}
	
	
		
		public function admin_logout(){
			unset($_SESSION['admin_user_id']);
			unset($_SESSION['admin_username']);
			unset($_SESSION['admin_privilege']);
			unset($this->admin_user_id);
			unset($this->admin_username);
			unset($this->admin_privilege);
			$this->admin_logged_in = false;
		}
		public function logout(){
			unset($_SESSION['user_id']);
			unset($_SESSION['username']);
			unset($_SESSION['profile_pic']);
			unset($_SESSION['visible']);
			
			if(intval(@$_SESSION['multiple_mesages'])){
				for($i=0; $i<=$_SESSION['multiple_mesages']; $i++){
					unset($_SESSION['message_'.$i]);
				}
			}
			unset($_SESSION['multiple_mesages']);
			unset($_SESSION['message']);
			
			unset($_SESSION['values']);
			unset($this->user_id);
			unset($this->username);
			unset($this->profile_pic);
			unset($this->visible);
			
			foreach($this->message_array_1 as $message_array){
				unset($message_array);
			}
			unset($this->message);
			
			unset($this->values);
			$this->logged_in = false;
		}
		public function logout_values(){
			unset($_SESSION['values']);
			unset($this->values);
		}
		
		
		
		public function message($messages=array()){
			if(!empty($messages)){
				if(is_array($messages)){
					for($i=0; $i<=count($messages); $i++){
						$_SESSION['message_'.$i] = $messages[$i]."<br />";
					}
					$_SESSION['multiple_mesages'] = $i;
					// $_SESSION['multiple_mesages'] = "yes";
				}else{
					$_SESSION['message'] = $messages;
					$_SESSION['multiple_mesages'] = "no";
				}
			}else{
			
				if(intval(@$_SESSION['multiple_mesages'])){
					for($i=0; $i<=$_SESSION['multiple_mesages']; $i++){
						unset($_SESSION['message_'.$i]);
					}
				}
				unset($_SESSION['multiple_mesages']);
				unset($_SESSION['message']);
				
				if(!empty($this->message_array_1)){
					$output = "";
					foreach($this->message_array_1 as $message_array){
						$output .= $message_array;
					}
					return $output;
				}else{
					return $this->message;
				}
			}
			
			/* if(!empty($messages)){
				// then this is "set message"
				$_SESSION['message'] = $messages;
			}else{
				// then this is "get message"
				return $this->message;
			} */
		}
		
		public function edit_profilePic($profilePic="", $username=""){
			if(!empty($profilePic) || !empty($username)){
				if(!empty($profilePic)){
					$_SESSION['profile_pic'] = $profilePic;	
				}else{
					$_SESSION['username'] = $username;
				}
			}else{
				return @$this->profile_pic;
				return @$this->username;
			}
		}
		
		public function all_visible($visible=0){
			if($visible != ""){
				unset($_SESSION['visible']);
				unset($this->visible);
				$_SESSION['visible'] = $visible;
			}else{
				return $this->visible;
			}
		}
		
		public function multiple_values($values=0){
			if(!empty($values)){
				$_SESSION['values'] = $values;
			}else{
				return $this->values;
			}
		}
	
	
		//	**********************************************	//
		//	**********************************************	//
		private function check_login(){
			if(isset($_SESSION['user_id'], $_SESSION['username'])){
				$this->user_id = $_SESSION['user_id'];
				$this->username = $_SESSION['username'];
				$this->logged_in = true;
			}elseif(isset($_SESSION['username'])){
				unset($_SESSION['username']);
				unset($this->username);
				$this->username = $_SESSION['username'];
			}else{
				unset($this->user_id);
				unset($this->username);
				$this->logged_in = false;
			}
		}
		
		private function check_admin_login(){
			if(isset($_SESSION['admin_user_id'], $_SESSION['admin_username'], $_SESSION['admin_privilege'])){
				$this->admin_user_id = $_SESSION['admin_user_id'];
				$this->admin_username = $_SESSION['admin_username'];
				$this->admin_privilege = $_SESSION['admin_privilege'];
				$this->admin_logged_in = true;
			}elseif(isset($_SESSION['admin_username'])){
				unset($_SESSION['admin_username']);
				unset($this->admin_username);
				$this->admin_username = $_SESSION['admin_username'];
			}else{
				unset($this->admin_user_id);
				unset($this->admin_username);
				unset($this->admin_privilege);
				$this->admin_logged_in = false;
			}
		}
	
		private function check_profile_pic(){
			if(isset($_SESSION['profile_pic'])){
				$this->profile_pic = $_SESSION['profile_pic'];
			}else{
				unset($this->profile_pic);
			}
		}
	
		private function check_visibility(){
			if(isset($_SESSION['visible'])){
				$this->visible = $_SESSION['visible'];
			}else{
				//unset($this->visible);
			}
		}
		
		private function check_message(){
			@$multiple_mesages = $_SESSION['multiple_mesages'];
			if(isset($multiple_mesages)){
				if(intval($multiple_mesages)){
					for($i=0; $i<=$multiple_mesages; $i++){
						@$this->message_array_1[] = $_SESSION['message_'.$i];
					}
				}else{
					@$this->message = $_SESSION['message'];
				}
			}else{
				$this->message_array_1[] = "";
				$this->message = "";
			}
		
			// Is there a message stored in the session?
			/* if(isset($_SESSION['message'])){
				// Add it as an attribute and erase the stored version
				$this->message = $_SESSION['message'];
				unset($_SESSION['message']);
			}else{
				$this->message = "";
			} */
		}
		
		private function check_multiple_values(){
			if(isset($_SESSION['values'])){
				$this->values = $_SESSION['values'];
				//unset($_SESSION['values']);
			}else{
				$this->values = "";
			}
		}
		//	**********************************************	//
	}
	
	$session = new Session();
	// Where ever $message has been called
	// the value in this one will override them
	$profilePic			= $session->edit_profilePic();
	$make_visible		= $session->all_visible();
	$message			= $session->message();
	$multiple_values	= $session->multiple_values();
?>