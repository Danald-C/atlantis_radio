<?php
	
	function edit_log_file(){
		global $session;
		
		@$perform = $_GET['perform'];
		
		$output = "<div id=\"admin_logs_menu\">";
			$output .= "<a href=\"";
			if($session->admin_privilege == 1){
				$output .= $_SERVER['PHP_SELF'];
				$output .= "?extra_funcs=view_log&clear=true";
			}
			$output .= "\">Clear Logs</a>";
			// Print the whole window
			// $output .= "<a href=\"#\" onClick=\"myFunction()\">Print</a>";
			$output .= "<a href=\"#\" onClick=\"printDiv('view_lastLog', 'copy_right')\">Print</a>";
		$output .= "</div>";
		
		return $output;
		
	}
	
	
	function display_for_adminLog_file(){
		global $database;
		global $session;
	
		// $perform	= $_GET['perform'];
	
		echo edit_log_file();
		
		echo "<div class=\"handle_requests\">";
		
			$logfile = ROOT_FOLDER.DS.'logs'.DS.'last_log.txt';

			if(@$_GET['clear'] == 'true'){
				file_put_contents($logfile, '');
				// Add the first log entry
				// redirect to this same page so that the URL won't
				// have "clear-true" anymore
				$session->message("Logs: {$session->admin_username} has successfully cleared logs.");
				log_file('Logs were Cleared', "by {$session->admin_username}");
				redirect_to($_SERVER['PHP_SELF']."?extra_funcs=view_log&success");
			}
		
			echo admin_logFile();
			
		echo "</div>";
	
	}
	
?>