
            <?php
				global $pagination;
				
				if($pagination->total_pages() > 1){
		
					if($pagination->has_previous_page()){
						echo " <a href=\"index.php?comment_set=";
						echo $pagination->previous_page();
						echo "\" class=\"comments_lessORmore\"><strong>&laquo; Less</strong></a>";
					}else{
						echo " | ";
					}
					
					/*for($i=1; $i <= $pagination->total_pages(); $i++){
						if($i == $setOfcomments){
							echo " <span class=\"selected\">{$i}</span>";
						}else{
							echo " <a href=\"index.php?page={$i}\">{$i}</a> ";
						}
					}*/
					echo ($pagination->has_previous_page() && $pagination->has_next_page()) ? " | " : "";
		
					if(!$pagination->has_next_page()){
						echo " | ";
					}else{
						echo "<a href=\"index.php?comment_set=";
						echo $pagination->next_page();
						echo "\" class=\"comments_lessORmore\"><strong>More &raquo;</strong></a> ";
					}
				}
			?>