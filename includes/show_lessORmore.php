
<?php
	
	function lessORmore(){
		// Make a copy of these two globals on
		// each page that's calling this function
		global $misceObjs;
		
		global $pagination;
		global $page;
		global $listNumbers;
		global $url_stringName;
		global $scrollTo_setOf_list;
		
		
		if($pagination->total_pages() > 1){

			if($pagination->has_previous_page()){
				// echo " <a class=\"prevORnext\" title=\"".$pagination->previous_page()."\" href=\"".$_SERVER['PHP_SELF'];
				echo " <a class=\"prevORnext\" title=\"".$pagination->previous_page()."\" href=\"";
				echo $misceObjs->basic_url($_SERVER['PHP_SELF'], $custom_path=true);
				
				echo "?page=";
				echo $pagination->previous_page();
				echo "".(isset($url_stringName) ? "&".$url_stringName : false).(isset($scrollTo_setOf_list) ? "#".$scrollTo_setOf_list : false )."\">&laquo; Prev</a>";
			}
			
			if($listNumbers == true){
				for($i=1; $i <= $pagination->total_pages(); $i++){
					if($i == $page){
						echo " <span class=\"lessORmore_selected\">{$i}</span>";
					}else{
						// echo " <a class=\"prevORnext\" title=\"".$i."\" href=\"".$_SERVER['PHP_SELF'];
						echo " <a class=\"prevORnext\" title=\"".$i."\" href=\"";
						echo $misceObjs->basic_url($_SERVER['PHP_SELF'], $custom_path=true);
						
						echo "?page={$i}".(isset($url_stringName) ? "&".$url_stringName : false).(isset($scrollTo_setOf_list) ? "#".$scrollTo_setOf_list : false )."\">{$i}</a> ";
					}
				}
			}else{
				echo "<strong class=\"next_prev_sep\">&nbsp;&nbsp;|&nbsp;&nbsp;</strong>";
			}

			if($pagination->has_next_page()){
				// echo " <a class=\"prevORnext\" title=\"".$pagination->next_page()."\" href=\"".$_SERVER['PHP_SELF'];
				echo " <a class=\"prevORnext\" title=\"".$pagination->next_page()."\" href=\"";
				echo $misceObjs->basic_url($_SERVER['PHP_SELF'], $custom_path=true);
				
				echo "?page=";
				echo $pagination->next_page();
				echo "".(isset($url_stringName) ? "&".$url_stringName : false).(isset($scrollTo_setOf_list) ? "#".$scrollTo_setOf_list : false )."\">Next &raquo;</a> ";
			}
		}
	}
?>