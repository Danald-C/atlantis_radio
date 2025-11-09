<?php
	
	//	///////////////////////////////	//
	/*	***	SUBPAGES FORM FUNCTIONS	***	*/
	//	///////////////////////////////	//
	function form_4_sub_pagesMenu($subPage_id, $page_id){
		global $database;
		global $session;
		
		$get_caption = subPages_captionManager::findMultiple_by_id($visible_field="", $order_field="cap_id", $subPage_id, $field_name="subPage_id", $public=false, $per_page="", $offset="", $ascORdesc="asc");
		
		
		// The first equal needs to remain out for concats in the while loop to work.
		$output = "";
		
		// Count number of content to number the captions
		$count_caption = 0;
		while( $caption = $database->get_associativeResults($get_caption) ):
			
			$get_body = subPages_bodyManager::findMultiple_by_id($visible_field="", $order_field="id", $caption['cap_id'], $field_name="captionID", $public=false, $per_page="", $offset="", $ascORdesc="asc");
			
			
			$count_caption++;
			$output .= "<div class=\"view_pages\">";
				$output .= "<h3>Content #No. {$count_caption}.<span>Edit Sub-Page</span></h3>";
				$output .= "<form class=\"caption_form\" action=\"".$_SERVER['PHP_SELF'];
				$output .= "?menu={$page_id}&submenu={$subPage_id}&caption_id={$caption['cap_id']}&action=pages\"";
				$output .= " method=\"post\"><strong>Caption: &nbsp;&nbsp;&nbsp;</strong>";
					$output .= "<input type=\"text\" name=\"caption\" value=\"{$caption['caption']}\" placeholder=\"Empty...\" />&nbsp;&nbsp;";
					$output .= "<input type=\"submit\" name=\"save_subPage_caption\" value=\"Go\" />";
					$output .= (!empty($caption['caption']) ? "<a class=\"admin_clearCaption\" href=\"#\">Empty this?</a>" : false);
				$output .= "</form>";
				
				$output .= "<div class=\"sub_contentCont\">";
					$count_body = 0;
					while( $selected_results = $database->get_associativeResults($get_body) ):
						
						$get_image = subPages_imageManager::find_by_id($selected_results['id'], $field_name="subpage_bodyID");
			
						$count_body++;
						$output .= "<h4>Sub-content #No. {$count_body}</h4>";
						if($selected_results['captionID'] == $caption['cap_id']){
							$output .= "<form action=\"".$_SERVER['PHP_SELF'];
							$output .= "?menu={$page_id}&submenu={$subPage_id}&caption_id={$caption['cap_id']}&body_id={$selected_results['id']}&action=pages\"";
							$output .= " enctype=\"multipart/form-data\" method=\"post\">";
								// Show the textareas to contain all texts
								$output .= "<div class=\"group_row\">";
									// Loop through the number of
									// fields with texts in each table
									//$n = 0;
									//while($n<6){
									for($n=1; $n<7; $n++){
										
										//$n++;
										if(!empty($selected_results['text_'.$n])){
											$img_num = "image_$n";
											//$path_1 = new subPages_imageManager();
											
											// Show the images
											@$output .= "<span class=\"txt_img\" title=\"";
											$output .= (!empty($get_image->$img_num) ? "Change picture" : "Select picture");
											@$output .= "\" style=\"background-image: url(../_images/pages/subpages/{$get_image->$img_num});\">";
												$output .= "<input type=\"file\" name=\"{$img_num}\" />";
												@$output .= "<input type=\"hidden\" name=\"txt_imageID\" value=\"{$get_image->id}\" />";
											$output .= "</span>";
											
											// Show the texts
											$output .= "<span class=\"txt_body\">";
												$output .= "<textarea name=\"text_".$n."\">".$selected_results['text_'.$n];
												$output .= "</textarea>";
												$output .= "<a class=\"admin_clearText\" href=\"#\">Empty this?</a>";
											$output .= "</span>";
										}else{
											// Else show it's empty
											$output .= "<span>";
												$output .= "<textarea name=\"text_".$n."\" placeholder=\"Empty...\">";
												$output .= "</textarea>";
											$output .= "</span>";
										}
										$output .= "<span>";
											$output .= "<input type=\"submit\" name=\"save_subPage_content\" value=\"Save\" />";
										$output .= "</span>";
										$output .= "<div class=\"clear\"></div>";
									}
									
									$output .= "<div class=\"additionalOpts_to_subConts\">Active?: ";
										$output .= "<strong>Image</strong> <label for=\"contImage_{$selected_results['id']}_yes\">Yes</label>";
										$output .= " <input type=\"radio\" id=\"contImage_{$selected_results['id']}_yes\" name=\"contImage_visibilty\" value=\"1\"";
										@$output .= ($get_image->visible == 1 ? " checked" : false);
										$output .= " />&nbsp;<label for=\"contImage_{$selected_results['id']}_no\">No</label>";
										$output .= " <input type=\"radio\" id=\"contImage_{$selected_results['id']}_no\" name=\"contImage_visibilty\" value=\"0\"";
										@$output .= ($get_image->visible == 0 ? " checked" : false);
										$output .= " />&nbsp;&nbsp;&nbsp;&nbsp;<strong>|</strong>&nbsp;&nbsp;&nbsp;&nbsp;";
										$output .= "<strong>Text</strong> <label for=\"contText_{$selected_results['id']}_yes\">Yes</label>";
										$output .= " <input type=\"radio\" id=\"contText_{$selected_results['id']}_yes\" name=\"contText_visibilty\" value=\"1\"";
										$output .= ($selected_results['visible'] == 1 ? " checked" : false);
										$output .= " />&nbsp;";
										$output .= "<label for=\"contText_{$selected_results['id']}_no\">No</label>";
										$output .= " <input type=\"radio\" id=\"contText_{$selected_results['id']}_no\" name=\"contText_visibilty\" value=\"0\"";
										$output .= ($selected_results['visible'] == 0 ? " checked" : false);
										$output .= " />";
									$output .= "</div>";
								
								$output .= "</div>";
							$output .= "</form>";
							
							$output .= "<div class=\"clear\"></div>";
						}
					endwhile;
				$output .= "</div>";
			
			$output .= "</div>";
			
		endwhile;
		
		return $output;
		
	}
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//
	//	/////////////////////////////////	//