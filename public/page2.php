<?php require_once("../includes/all_includes.php"); ?>

<?php
	require_once("_layouts/header.php");
	//include_layout_template('header.php');
?>

<?php
	//require_once("_layouts/navigation.php");
	include_layout_template('navigation.php');
?>

<?php
	require_once("_layouts/slider_banner.php");
	// include_layout_template('slider_banner.php');
	// slider_banner();
?>



<?php
	
	@$page_id = (isset($_REQUEST['page_id']) ? $_REQUEST['page_id'] : 2);
	
	$caption_set	= pages_captionManager::findMultiple_by_id($visible_field="", $order_field="cap_id", $page_id, $field_name="page_id", $public=false, $per_page="", $offset="", $ascORdesc="");
	
	echo "<div id=\"page2_content\">";
		$count_caption = 0;
		while($get_caption = $database->get_associativeResults($caption_set)):
			
			$body_set = pages_bodyManager::findMultiple_by_id($visible_field="visible", $order_field="id", $get_caption['cap_id'], $field_name="captionID", $public=true, $per_page="", $offset="", $ascORdesc="");
			
			$count_caption++;
			echo "<div class=\"subCont_group\">";
				echo (!empty($get_caption['caption']) ? "<h3>{$get_caption['caption']}</h3>" : "<div class=\"clear\"></div>");

				$count_body = 0;
				while($get_body = $database->get_associativeResults($body_set)):
				
					$image_set = pages_imageManager::findMultiple_by_id($visible_field="visible", $order_field="id", $get_body['id'], $field_name="page_bodyID", $public=true, $per_page="", $offset="", $ascORdesc="");
				
					$get_link = pages_linkConts_toSubconts::find_by_id($get_body['id'], $field_name="subpage_id");
					$this_id;
					if(@$get_link->submenu_id_3 > 0){
						$this_id = $get_link->submenu_id_3;
					}elseif(@$get_link->submenu_id_2 > 0){
						$this_id = $get_link->submenu_id_2;
					}elseif(@$get_link->submenu_id_1 > 0){
						$this_id = $get_link->submenu_id_1;
					}
					@$subnav = ($this_id > 0 ? sub_navigationManager::find_by_id($this_id, $field_name="id") : false);
					$nav = (!empty($subnav->id) ? navigationManager::find_by_id($subnav->page_menu_id, $field_name="id") : false);
					@$url_requests = "page_name={$subnav->sub_menu_name}&subpage_id={$subnav->id}&subdir=1";
				
					$get_image = $database->get_selectedResults($image_set);
					
					$count_body++;
					for($i=0; $i<7; $i++){
						if(!empty($get_body['text_'.$i])){
							echo "<";
							if(@$get_link->subpage_id == $get_body['id'] && $subnav->sub_menu_visible == 1 && $nav->menu_visible == 1){
								echo "a href=\"";
								if($get_link->menu_id == 5){
									echo $misceObjs->basic_url("sub_pages/submenu_set_2.php?{$url_requests}", $custom_path=false);
								}elseif($get_link->menu_id == 6){
									echo $misceObjs->basic_url("sub_pages/submenu_set_3.php?{$url_requests}", $custom_path=false);
								}else{
									echo $misceObjs->basic_url("sub_pages/submenu_set_1.php?{$url_requests}", $custom_path=false);
								}
								echo "\"";
							}else{
								echo "section";
							}
							echo " class=\"subCont\">";
								echo "<div class=\"info tabscreen mobscreen ";
								echo (!empty($get_image['image_'.$i]) ? "infoPlus_img" : "infoMinus_img");
								echo "\">";
									echo $get_body['text_'.$i];
								echo "</div>";
								// The image could be empty
								if(!empty($get_image['image_'.$i])){
									echo "<div class=\"info_img\" style=\"background-image: url(_images/pages/".$get_image['image_'.$i].");\" alt=\"\"></div>";
								}
								echo "<br class=\"clear\" />";
							echo "</";
							if(@$get_link->subpage_id == $get_body['id'] && $subnav->sub_menu_visible == 1){
								echo "a";
							}else{
								echo "section";
							}
							echo ">";
						}
					}
					echo "<div class=\"clear\"></div>";
					
					// Show links
					if(!empty($get_link->id)){
						echo $get_link->call_link($get_link, $nav->menu_visible, $subnav->sub_menu_visible, $url_requests, $outer_a=true);
					}
					
					echo "<div class=\"clear\"></div>";
				endwhile;
			echo "</div>";
		endwhile;
	echo "</div>";
	
?>


<?php
	compInfo($align="horizontal");
	// require_once("_layouts/randomize_memberInfo_1.php");
	// include_layout_template('randomize_memberInfo_1.php');
?>


<div class="clear"></div>



<?php
	require_once("_layouts/comment_section.php");
	// include_layout_template('comment_section.php');
?>



<?php require_once("_layouts/footer.php"); ?>