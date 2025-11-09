<?php
	
	/*	*** THESE ONLY CONTAINS MANY DIRRERENT KINDS OF OBJECTS FOR THE PUBLIC ***	*/
	// ***************************************************** //
	/* class forHeader extends DatabaseObjects{ */
	class miscellaneousObjs extends DatabaseObjects{
		
		private $title = "Welcome to 87.9 fm";
		
		public function get_title(){
			return $this->title;
		}
		public function set_title($titleValue){
			$this->title = $titleValue;
		}
		
		
		public function basic_url($dir="", $custom_path=false){
			if($custom_path){
				return "http://localhost".$dir;
			}else{
				if(!empty($dir)){
					return "http://localhost/atlantis_radio/public/".$dir;
				}else{
					return "http://localhost/atlantis_radio/public/";
				}
			}
		}
		
		
		/* public function gen_srcAttr($dir_num=0, $src="", $traverse=""){ */
		public function gen_srcAttr($dir_num=0, $src=""){
			$this_val;
			for($i=0; $i<=$dir_num; $i++){
				if($i == 0){
					// $sub = "";
					$this_val = $src;
				}else{
					$sub = "../";
					$this_val = $sub.$src;
				}
			}
			return $this_val;
		}
	}
	// $pageTitle	= new miscellaneousObjs();
	$misceObjs	= new miscellaneousObjs();
	$url		= $misceObjs->basic_url();
	// ***************************************************** //
?>