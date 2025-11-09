<?php
	function admin_logFile(){
		
		$logfile = ROOT_FOLDER.DS.'logs'.DS.'last_log.txt';
		
		// Does the file exist, is it readable & can we open it?
		if(file_exists($logfile) && is_readable($logfile) && $handle = fopen($logfile, 'r')){ // read
				$output = "<div id=\"view_lastLog\">";
					$output .= "<ul class=\"log_entries\">";
					// While we're not equal to the end of the file
					while(!feof($handle)){
						// Get every information line by line
						$entry = fgets($handle);
						// Is there a new line empty with nothing?
						// Then clear it
						if(trim($entry) != ""){
							$output .= "<li>{$entry}</li>";
						}
					}
					$output .= "</ul>";
				$output .= "</div>";
			$output .= "<iframe name=print_frame width=0 height=0 frameborder=0 src=about:blank></iframe>";
			fclose($handle);
		}else{
			$output .= "Cannot read from or find {$logfile}.";
		}
		
		return $output;
		
	}
?>