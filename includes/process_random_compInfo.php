<?php
	require_once("all_includes.php");
	
	header('Content-type: application/json');
	
	function fetch_randomInfo_1(){
	
		// $sql = "select * from formal_info order by rand() limit 3";
		$sql = "select * from formal_info order by rand() limit 1";
		$returned_set = mysql_query($sql);
		
		$get_set = mysql_fetch_assoc($returned_set);
		
		$user = Users::find_by_id($get_set['users_id'], $field_name="userID");
		$comp_image = formalInfo_compImg::find_by_id($get_set['formal_infoID'], $field_name="formal_info_id");
		
		$fields = array("formal_infoID", "company", "country", "website", "phone", "description");
		$empty_vals = array();
		
		$out_vals = array();
		foreach($fields as $field){
			if(!empty($get_set[$field])){
				$out_vals[$field] = $get_set[$field];
				$empty_vals[] = 1;
			}else{
				$out_vals[$field] = "";
				$empty_vals[] = 0;
			}
		}
		
		for($i=0; $i<count($empty_vals); $i++){
			if($empty_vals[$i] == 1){
				$out_vals['email'] = $user->email;
			}else{
				$out_vals['email'] = "";
			}
		}
		
		if(@$comp_image->visible == 1){
			$out_vals['pic'] = @$comp_image->file_name;
		}else{
			$out_vals['pic'] = "";
		}
		// $out_vals["name"] = "No name company limited.";
		
		$values = array_merge($out_vals);
			
		echo json_encode($values);
		
	}
	
	function fetch_randomInfo_2(){
		
		$sql = "select * from formal_info order by rand() limit 1";
		$returned_set = mysql_query($sql);
		
		$get_set = mysql_fetch_assoc($returned_set);
		
		$user = Users::find_by_id($get_set['users_id'], $field_name="userID");
		$comp_image = formalInfo_compImg::find_by_id($get_set['formal_infoID'], $field_name="formal_info_id");
		
		$fields = array("formal_infoID", "company", "country", "website", "phone", "description");
		$empty_vals = array();
		
		$out_vals = array();
		foreach($fields as $field){
			if(!empty($get_set[$field])){
				$out_vals[$field] = $get_set[$field];
				$empty_vals[] = 1;
			}else{
				$out_vals[$field] = "";
				$empty_vals[] = 0;
			}
		}
		
		for($i=0; $i<count($empty_vals); $i++){
			if($empty_vals[$i] == 1){
				$out_vals['email'] = $user->email;
			}else{
				$out_vals['email'] = "";
			}
		}
		
		if(@$comp_image->visible == 1){
			$out_vals['pic'] = @$comp_image->file_name;
		}else{
			$out_vals['pic'] = "";
		}
		// $out_vals["name"] = "No name company limited.";
		
		$values = array_merge($out_vals);
			
		echo json_encode($values);
		
	}
	
	function fetch_randomInfo_3(){
		
		$sql = "select * from formal_info order by rand() limit 1";
		$returned_set = mysql_query($sql);
		
		$get_set = mysql_fetch_assoc($returned_set);
		
		$user = Users::find_by_id($get_set['users_id'], $field_name="userID");
		$comp_image = formalInfo_compImg::find_by_id($get_set['formal_infoID'], $field_name="formal_info_id");
		
		$fields = array("formal_infoID", "company", "country", "website", "phone", "description");
		$empty_vals = array();
		
		$out_vals = array();
		foreach($fields as $field){
			if(!empty($get_set[$field])){
				$out_vals[$field] = $get_set[$field];
				$empty_vals[] = 1;
			}else{
				$out_vals[$field] = "";
				$empty_vals[] = 0;
			}
		}
		
		for($i=0; $i<count($empty_vals); $i++){
			if($empty_vals[$i] == 1){
				$out_vals['email'] = $user->email;
			}else{
				$out_vals['email'] = "";
			}
		}
		
		if(@$comp_image->visible == 1){
			$out_vals['pic'] = @$comp_image->file_name;
		}else{
			$out_vals['pic'] = "";
		}
		// $out_vals["name"] = "No name company limited.";
		
		$values = array_merge($out_vals);
			
		echo json_encode($values);
		
	}

	$shuffle = $_POST['shuffle'];
	if(isset($shuffle)){
		if($shuffle == "info_1"){
			fetch_randomInfo_1();
		}elseif($shuffle == "info_2"){
			fetch_randomInfo_2();
		}else{
			fetch_randomInfo_3();
		}
	}
?>