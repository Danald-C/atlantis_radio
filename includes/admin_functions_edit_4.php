<?php
	
	//	///////////////////////////////	//
	/*	***	PAGES FORM FUNCTIONS	***	*/
	//	///////////////////////////////	//
	function form_4_pagesMenu($page_id){
		global $database;
		global $session;
		
		$get_caption = pages_captionManager::findMultiple_by_id($visible_field="", $order_field="cap_id", $page_id, $field_name="page_id", $public=false, $per_page="", $offset="", $ascORdesc="asc");
		
		
		// The first equal needs to remain out for concats in the while loop to work.
		$output = "";
		
		// Count number of content to number the captions
		$count_caption = 0;
		while( $caption = $database->get_associativeResults($get_caption) ):
			
			$get_body = pages_bodyManager::findMultiple_by_id($visible_field="", $order_field="id", $caption['cap_id'], $field_name="captionID", $public=false, $per_page="", $offset="", $ascORdesc="asc");
			
			
			$count_caption++;
			$output .= "<div class=\"view_pages\">";
				$output .= "<h3>Content #No. {$count_caption}.<span>Edit Page</span></h3>";
				$output .= "<form class=\"caption_form\" action=\"".$_SERVER['PHP_SELF'];
				$output .= "?menu={$caption['page_id']}&caption_id={$caption['cap_id']}&action=pages\"";
				$output .= " method=\"post\"><strong>Caption: &nbsp;&nbsp;&nbsp;</strong>";
					$output .= "<input type=\"text\" name=\"caption\" value=\"{$caption['caption']}\" placeholder=\"Empty...\" />&nbsp;&nbsp;";
					$output .= "<input type=\"submit\" name=\"save_pageCaption\" value=\"Go\" />";
					$output .= (!empty($caption['caption']) ? "<a class=\"admin_clearCaption\" href=\"#\">Empty this?</a>" : false);
				$output .= "</form>";
				
				$output .= "<div class=\"sub_contentCont\">";
					$count_body = 0;
					while( $selected_results = $database->get_associativeResults($get_body) ):
						
						$get_image = pages_imageManager::find_by_id($selected_results['id'], $field_name="page_bodyID");
			
						$count_body++;
						$output .= "<h4>Sub-content #No. {$count_body}</h4>";
						if($selected_results['captionID'] == $caption['cap_id']){
							$output .= "<form action=\"".$_SERVER['PHP_SELF'];
							$output .= "?menu={$caption['page_id']}&caption_id={$caption['cap_id']}&body_id={$selected_results['id']}&action=pages\"";
							$output .= " enctype=\"multipart/form-data\" method=\"post\">";
								// Show the textareas to contain all texts
								$output .= "<div class=\"group_row\">";
									// Loop through the number of
									// fields with texts in each table
									for($n=1; $n<7; $n++){
										
										//$n++;
										if(!empty($selected_results['text_'.$n])){
											$img_num = "image_$n";
											
											// Show the images
											$output .= "<span class=\"txt_img\" title=\"";
											$output .= (!empty($get_image->$img_num) ? "Change picture" : "Select picture");
											$output .= "\" style=\"background-image: url(../_images/pages/{$get_image->$img_num});\">";
												$output .= "<input type=\"file\" name=\"{$img_num}\" />";
												// In case a new image is not selected, send old records
												@$output .= "<input type=\"hidden\" name=\"txt_imageID\" value=\"{$get_image->id}\" />";
											$output .= "</span>";
											
											// Show the text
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
											$output .= "<input type=\"submit\" name=\"save_pageContent\" value=\"Save\" />";
										$output .= "</span>";
										$output .= "<div class=\"clear\"></div>";
									}
									
									
									// Make the images and the text of the sub-content visible
									$output .= "<div class=\"additionalOpts_to_subConts\">Make these <strong>Active?</strong> &nbsp;&nbsp;&nbsp;&nbsp;";
										$output .= "<strong>Images</strong> <label for=\"contImage_{$selected_results['id']}_yes\">Yes</label>";
										$output .= "<input type=\"radio\" id=\"contImage_{$selected_results['id']}_yes\" name=\"contImage_visibilty\" value=\"1\"";
										@$output .= ($get_image->visible == 1 ? " checked" : false);
										$output .= " />&nbsp;<label for=\"contImage_{$selected_results['id']}_no\">No</label>";
										$output .= " <input type=\"radio\" id=\"contImage_{$selected_results['id']}_no\" name=\"contImage_visibilty\" value=\"0\"";
										@$output .= ($get_image->visible == 0 ? " checked" : false);
										$output .= " />&nbsp;&nbsp;&nbsp;&nbsp;<strong>|</strong>&nbsp;&nbsp;&nbsp;&nbsp;";
										$output .= "<strong>Textboxes</strong> <label for=\"contText_{$selected_results['id']}_yes\">Yes</label>";
										$output .= "<input type=\"radio\" id=\"contText_{$selected_results['id']}_yes\" name=\"contText_visibilty\" value=\"1\"";
										$output .= ($selected_results['visible'] == 1 ? " checked" : false);
										$output .= " />&nbsp;";
										$output .= "<label for=\"contText_{$selected_results['id']}_no\">No</label>";
										$output .= " <input type=\"radio\" id=\"contText_{$selected_results['id']}_no\" name=\"contText_visibilty\" value=\"0\"";
										$output .= ($selected_results['visible'] == 0 ? " checked" : false);
										$output .= " />";
									$output .= "</div>";
									
									
									///////////////////////////////////////////////////////
									// Link the sub-content to a sub-page
									$this_menu = navigationManager::findMultiple_by_id($visible_field="", $order_field="id", $this_id=1, $field_name="has_submenu", $public=false, $per_page="", $offset="", $ascORdesc="");
									
									$output .= "<div class=\"additionalOpts_to_subConts\" style=\"margin-bottom: 15px;\">";
										$output .= "Link this <strong>sub content</strong> to a <strong>sub page</strong><br />";
										
										$count_link = 0;
										while($menu_set = $database->get_selectedResults($this_menu)):
										
											// Grab all sub-menus corresponding to the menu id
											$this_submenu = sub_navigationManager::findMultiple_by_id($visible_field="", $order_field="id", $menu_set['id'], $field_name="page_menu_id", $public=false, $per_page="", $offset="", $ascORdesc="");
									
											// Return existing link records for each sub-content
											// to be used for validation
											$link_to_pages;
											$link_exist = pages_linkConts_toSubconts::findOne_by_twoIDs($selected_results['id'], $field_1_name="subpage_id", $menu_set['id'], $field_2_name="menu_id");
											if(!empty($link_exist->id)){
												$link_to_pages = $link_exist;
											}
											
											$count_link++;
											$random_num = rand();
											$output .= "<h3>";
												$output .= "<label for=\"this_nav_{$random_num}\">";
												$output .= "<input type=\"radio\" id=\"this_nav_{$random_num}\" name=\"link_to_thisMenu\" value=\"{$menu_set['id']}\"";
												if(@$link_to_pages->subpage_id == $selected_results['id'] && $menu_set['id'] == @$link_to_pages->menu_id){
													$output .= " checked";
												}else{
													if($count_link == 1){
														$output .= " checked";
													}
												}
												$output .= " />";
												$output .= $menu_set['menu_name'];
												$output .= "</label>";
												
												$output .= "<select name=\"submenu_id_{$count_link}\">";
													$output .= "<option value=\"\">";
														$output .= "Select the sub page";
													$output .= "</option>";
													while($submenu_set = $database->get_selectedResults($this_submenu)):
													
														$which_sub = "submenu_id_{$count_link}";
														$subpageLink_alreadyTaken = pages_linkConts_toSubconts::find_by_id($submenu_set['id'], $field_name=$which_sub);
													
														// When a sub-menu has already been taken
														if(!empty($subpageLink_alreadyTaken->$which_sub) && $subpageLink_alreadyTaken->subpage_id != $selected_results['id']){
															$output .= "<option value=\"\" class=\"unavailable\">";
																$output .= "Sorry, link already taken";
															$output .= "</option>";
														
														// Otherwise do this, the default
														}else{
															$output .= "<option value=\"{$submenu_set['id']}\"";
															if( (@$link_to_pages->subpage_id == $selected_results['id'] && $menu_set['id'] == @$link_to_pages->menu_id) && $submenu_set['id'] == @$link_to_pages->$which_sub ){
																$output .= " class=\"available\" selected";
																/* replace or add "" */
															}
															$output .= ">";
																$output .= $submenu_set['sub_menu_name'];
															$output .= "</option>";
														}
													endwhile;
												$output .= "</select>";
												
												$output .= "<textarea name=\"name_link_{$count_link}\" placeholder=\"Name of the link\">";
													$which_linkName = "link_name_{$count_link}";
													if(@$link_to_pages->subpage_id == $selected_results['id'] && !is_null(@$link_to_pages->$which_linkName)){
														$output .= $link_to_pages->$which_linkName;
													}
												$output .= "</textarea>";
												
												$output .= "<span class=\"overlay\"></span>";
											$output .= "</h3>";
										endwhile;
										
										$output .= "<div class=\"clear\"></div>";
										
										/* Show a link if there's any connection at all */
										$theres_a_link = pages_linkConts_toSubconts::find_by_id($selected_results['id'], $field_name="subpage_id");
										if(!empty($theres_a_link->subpage_id)){
											$output .= "<a href=\"";
											$output .= $_SERVER['PHP_SELF'];
											$output .= "?unlinkTo_subpage&menu={$caption['page_id']}&caption_id={$caption['cap_id']}&body_id={$selected_results['id']}&action=pages\"";
											$output .= " class=\"\">";
												$output .= "Remove the connection between this sub-content and any subpage.";
											$output .= "</a>";
										}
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