<?php
	
	function output_message($message=""){
		if(!empty($message)){
			return "{$message}";
		}else{
			return "";
		}
	}
	
	
	function redirect_to($location = NULL){
		if($location != NULL){
			header("Location: {$location}");
			exit;
		}
	}
	
	
	// __autoload() grabs instantiated class that is missing its corresponding file
	function __autoload($class_name){
		// $class_name is the name of the instantiated class on the index page
		// The class name & the file name must correspond together
		$class_name = strtolower($class_name);
		$path = LIBRARY_PATH.DS."{$class_name}.php";
		if(file_exists($path)){
			require_once($path);
		}else{
			die("The file {$class_name}.php could not be found.");
		}
	}
	
	
	function include_layout_template($template=""){
		//include(ROOT_FOLDER.DS.'public'.DS.'_layouts'.DS.$template);
		include(LAYOUT_PATH.DS.$template);
	}
	
	
	function check_required_fields($required_array) {
		$field_errors = array();
		foreach($required_array as $fieldname) {
			// The third condition applies to fields returning numeric
			// values 0/1 e.g radio/checkbox fields
			if (!isset($_POST[$fieldname]) || (empty($_POST[$fieldname])/* && $_POST[$fieldname] != 0*/)) { 
				$field_errors[] = $fieldname; 
			}
		}
		return $field_errors;
	}
	
	
	function display_errors($error_array) {
		echo "<p class=\"incorrect\">";
		echo "Please review the following fields:<br />";
		if(is_array($error_array)){
			foreach($error_array as $error) {
				echo " - " . $error . "<br />";
			}
		}else{
			echo " - " . $error_array;
		}
		echo "</p>";
	}
	
	
	function log_file($action, $message=""){
		$logfile = ROOT_FOLDER.DS.'logs'.DS.'last_log.txt';
		$new = file_exists($logfile) ? false : true;
		if($handle = fopen($logfile, 'a')){ // append
			$timestamp = strftime("%Y-%m-%d %H:%M:%S", time());
			$content = "On {$timestamp} | {$action}: {$message}\n";
			fwrite($handle, $content);
			fclose($handle);
			if($new){ chmod($logfile, 0755); }
		}else{
			echo "Cannot find the last log file.";
		}
	}
	
	
	function strip_zeros_from_date($marked_string=""){
		// remove the marked zeros
		$no_zeros = str_replace('*0', '', $marked_string);
		// remove any remaining marks
		$cleaned_string = str_replace('*', '', $no_zeros);
		return $cleaned_string;
	}
	
	
	// Because this relates to the database, could go into the database{} class & also have series of methods to convert it any how
	function datetime_to_text($datetime="") {
		// convert from string to timestamp
		$unixdatetime = strtotime($datetime);
		// format it
		return strftime("%B %d, %Y at %I:%M %p", $unixdatetime);
	}
	
	
	function successANDfailed_messages($success="", $failed=""){
		if(!empty($success)){
			return "<span class=\"success_message\">".$success."</span>";
		}
		if(!empty($failed)){
			return "<span class=\"fail_message\">".$failed."</span>";
		}
	}
	
	
	function numbering_date($existing_date, $existing_time, $difference){
		$existing_date->format('y');
		$unixdatetime = strtotime($existing_time);
		$time = strftime("at %I:%M %p", $unixdatetime);
		if($existing_date != date('y')){
			if($difference->y == "1"){
				echo $difference->y.' year, ';
			}elseif($difference->y == "0"){
				//
			}else{
				echo $difference->y.' years, ';
			}
		}
			
		if($difference->m == "01"){
			echo $difference->m.' month, ';
		}elseif($difference->m == "00"){
			//
		}else{
			echo $difference->m.' months, ';
		}
			
		if($difference->d == "01"){
			//echo $difference->d." <span style=\"font-style: italic; font-size: .8em;\">day ago.</span";
			echo "yesterday ".$time;
		}elseif($difference->d == "00"){
			echo "Moments <span style=\"font-style: italic; font-size: .8em;\">ago, &nbsp;</span>".$time;
		}else{
			echo $difference->d." days <span style=\"font-style: italic; font-size: .8em;\">ago, &nbsp;</span>".$time;
		}
	}
	
	
	function admin_live_searchForm($check_type, $radio_1, $radio_1_text, $radio_2, $radio_2_text, $radio_2_checked, $input_type, $searchBox_id, $searchBox_value){
		
		// ALL ID's ONLY WORK WITH THE LABEL TAGS
		$output = "<label for=\"".$radio_1."\" class=\"".$radio_1."\">";
		$output .= "<input type=\"".($check_type == "checkbox" ? "checkbox" : "radio")."\" id=\"".$radio_1."\" ";
		if($check_type == "radio"){
			$output .= "name=\"switch_search\" ";
			$output .= "value=\"".$radio_1."\" ";
		}else{
			$output .= "name=\"".$radio_1."\" ";
		}
		$output .= ($check_type == "radio" ? "checked" : false)." />".$radio_1_text."</label> &nbsp; ";
		
		
		$output .= "<label for=\"".$radio_2."\" class=\"".$radio_2."\">";
		$output .= "<input type=\"".($check_type == "checkbox" ? "checkbox" : "radio")."\" id=\"".$radio_2."\" ";
		if($check_type == "radio"){
			$output .= "name=\"switch_search\" ";
			$output .= "value=\"".$radio_2."\"";
		}else{
			$output .= "name=\"".$radio_2."\" ";
		}
		// If this value is returned & is the same as the one already here
		// check this instead
		$output .= ($radio_2_checked == $radio_2 ? "checked" : false);
		$output .= " />".$radio_2_text."</label> &nbsp;";
		
		$output .= "<input type=\"".$input_type."\" id=\"".$searchBox_id."\" value=\"".(!empty($searchBox_value) ? $searchBox_value : false )."\" style=\"background: url(../_images/Search_icon.png) no-repeat #fff right; width: 200px;\" placeholder=\"Search here...\" autofocus />";
			
		return $output;
	}
	
?>