
<?php
	function edit_slider(){
		global $database;
		global $misceObjs;
		global $slider_display;
		
		
		$confirm = "If you completely want to remove this slider then click yes or cancel.";
		
		$message = "<div class=\"zebra\" style=\"background: #dfdfdf; margin-top: 90px;\">";
			$message .= "<nav><ul>";
				$message .= "<li class=\"pieces\">Slider image</li>";
				$message .= "<li class=\"pieces\">Caption title</li>";
				$message .= "<li class=\"pieces\">Caption body</li>";
				$message .= "<li class=\"pieces\"><center>Caption image</center></li>";
				$message .= "<li class=\"pieces\"><center>Show?</center></li>";
				$message .= "<li class=\"pieces\">&nbsp;</li>";
				$message .= "<li class=\"pieces\">&nbsp;</li>";
				$message .= "<div class=\"clear\"></div>";
			$message .= "</ul>";
			while( $get_all_sliders = $database->get_selectedResults($slider_display) ){
				$message .= "<ul class=\"even\">";
				
					/* Slider image */
					$message .= "<li class=\"pieces\" style=\"background-image: url(";
					if(!empty($get_all_sliders['slider_image'])){
						$message .= $misceObjs->gen_srcAttr($subdir=1, $src="_images/slides/{$get_all_sliders['slider_image']}");
					}else{
						$message .= $misceObjs->gen_srcAttr($subdir=1, $src="_images/slides/No_Image.png");
					}
					$message .= ");\"></li>";
					
					/* Caption title */
					$message .= "<li class=\"pieces\">".substr($get_all_sliders['caption_title'], 0, 10)."....."."</li>";
					
					/* Caption body */
					$message .= "<li class=\"pieces\">".substr($get_all_sliders['caption_body'], 0, 30)."....."."</li>";
					
					/* Caption image */
					$message .= "<li class=\"pieces\" style=\"\"><center><img src=\"";
					if(!empty($get_all_sliders['caption_image'])){
						$message .= $misceObjs->gen_srcAttr($subdir=1, $src="_images/slides/{$get_all_sliders['caption_image']}");
					}else{
						$message .= $misceObjs->gen_srcAttr($subdir=1, $src="_images/slides/No_Image.png");
					}
					$message .= "\" /></center></li>";
					
					/* Show? */
					$message .= "<li class=\"pieces\"><center>".($get_all_sliders['visible'] == 1 ? "Yes" : "No")."</center></li>";
					
					/* Change */
					$message .= "<li class=\"\"><a href=\"".$_SERVER['PHP_SELF']."?slider={$get_all_sliders['id']}&action=slider\">Change</a>";
					
					$message .= "&nbsp;&nbsp;<strong>|</strong>&nbsp;&nbsp;";
					
					/* Delete */
					$message .= "<a href=\"".$_SERVER['PHP_SELF']."?delete_slider&slider={$get_all_sliders['id']}&action=slider\" alt=\"{$confirm}\" class=\"confirm\">Delete</a></li>";
					
				$message .= "<br class=\"clear\" />";
				$message .= "</ul>";
				$message .= "<br class=\"clear\" />";
			}
		$message .= "</nav></div>";
		
		return $message;
		
	}
	
	
	
	
	function display_for_slider(){
		global $database;
		global $session;
		global $message;
		
		
		$newSlider_link = "<a href=\"".$_SERVER['PHP_SELF']."?new_slider&action=slider\" class=\"goBack_link\">+ Add a new slider.</a>";
		if(isset($_GET['new_slider']) || isset($_GET['slider'])){
			echo "<a href=\"{$_SERVER['PHP_SELF']}?action=slider\" class=\"goBack_link\">&laquo; Go Back</a>";
		}else{
			echo $newSlider_link;
		}
		
		
		echo "<div class=\"handle_requests\">";
		
		$slider = ( isset($_REQUEST['slider']) || !empty($_REQUEST['slider'])) ? $database->escape_value($_REQUEST['slider']) : false;
		
		$caption_title = @$database->escape_value($_REQUEST['caption_title']);
		$caption_body = @$database->escape_value($_REQUEST['caption_body']);
		$visible = @$database->escape_value($_REQUEST['slider_visible']);
		$position = @$database->escape_value($_REQUEST['slider_position']);
		$slider_img = @$_FILES['slider_img'];
		$sliderTab_img = @$_FILES['sliderTab_img'];
		$caption_img = @$_FILES['caption_img'];
		
		// $newORchange_slider = new sliderManager();
		$newORchange_slider = ($slider ? sliderManager::find_by_id($slider, $field_name="id") : new sliderManager());
			// $newORchange_slider->id = @$slider;
			$newORchange_slider->caption_title = $caption_title;
			$newORchange_slider->caption_body = $caption_body;
			$newORchange_slider->visible = $visible;
			$newORchange_slider->position = $position;
		
		
		
			$slider_img_selected;
			$sliderTab_img_selected;
			$caption_img_selected;
			
			$fieldANDvalues_1 = array("temp_path_1"=>"tmp_name", "slider_image"=>"name");
			if(!empty($slider_img['tmp_name'])){
				// $newORchange_slider->attach_sliderImg($slider_img);
				$newORchange_slider->get_extension($slider_img, $fieldANDvalues_1);
				$slider_img_selected = 1;
			}else{
				$slider_img_selected = 0;
			}
			
			$fieldANDvalues_2 = array("temp_path_2"=>"tmp_name", "sliderTab_image"=>"name");
			if(!empty($sliderTab_img['tmp_name'])){
				// $newORchange_slider->attach_sliderTabImg($sliderTab_img);
				$newORchange_slider->get_extension($sliderTab_img, $fieldANDvalues_2);
				$sliderTab_img_selected = 1;
			}else{
				$sliderTab_img_selected = 0;
			}
			
			$fieldANDvalues_3 = array("temp_path_3"=>"tmp_name", "caption_image"=>"name");
			if(isset($_REQUEST['cImg_unshow'])){
				$cImg_unshow = $newORchange_slider->image_path_2($_REQUEST['cImg_unshow']);
				file_exists($cImg_unshow) ? unlink($cImg_unshow) : false;
				$newORchange_slider->caption_image = "";
				$caption_img_selected = 0;
			}else{
				if(!empty($caption_img['tmp_name'])){
					// $newORchange_slider->attach_captionImg($caption_img);
					$newORchange_slider->get_extension($caption_img, $fieldANDvalues_3);
					$caption_img_selected = 1;
				}else{
					// $newORchange_slider->caption_image = newORchange_slider->;
					$caption_img_selected = 0;
				}
			}
		// if(is_numeric($slider)){
		if($slider){
			$new = 0;
			$this_id = $slider;
		}else{
			$new = 1;
		}
		
		if(isset($_REQUEST['new_slider_btn'])){
			$newORchange_slider->save($new, $slider_img_selected, $sliderTab_img_selected, $caption_img_selected, $this_id);
			if($newORchange_slider->complete == 1){
				$session->message("New slider: A new slider has been added.");
				// $session->message(join("<br />", $newORchange_slider->success));
				log_file('New slider', "{$session->admin_username} added a new slider.");
				// redirect_to($_SERVER['PHP_SELF']."?action=slider&slider={$slider}&success");
				redirect_to($_SERVER['PHP_SELF']."?action=slider&success");
			}else{
				$session->message(join("<br />", $newORchange_slider->errors));
				redirect_to($_SERVER['PHP_SELF']."?action=slider&error");
			}
			
		// Change slider
		}elseif(isset($_REQUEST['change_slider_btn'])){
			$newORchange_slider->save($new, $slider_img_selected, $sliderTab_img_selected, $caption_img_selected, $this_id);
			if($newORchange_slider->complete == 1){
				$session->message("Slider changed: Changes has been made to this slider.");
				log_file('Slider changed', "{$session->admin_username} made some changes to a slider.");
				redirect_to($_SERVER['PHP_SELF']."?action=slider&slider={$slider}&success");
			}else{
				$session->message(join("<br />", $newORchange_slider->errors));
				redirect_to($_SERVER['PHP_SELF']."?action=slider&slider={$slider}&error");
			}
			
		}elseif(isset($_REQUEST['delete_slider'])){
			if($newORchange_slider->destroy($newORchange_slider->id, $db_field="id")){
				$session->message("This slider has successfully been deleted.");
				log_file('Delete', "{$session->admin_username} deleted a slider.");
				redirect_to($_SERVER['PHP_SELF']."?action=slider&success");
			}else{
				$session->message("Something must have went wrong somewhere.");
				redirect_to($_SERVER['PHP_SELF']."?action=slider&error");
			}
		}
		
		
		// new_slider is a value
		/* if(isset($_GET['new_slider'])){
			echo form_4_slider($slider="");
		}elseif($slider && !isset($_REQUEST['delete_slider'])){
			echo form_4_slider($slider);
		}else{
			echo edit_slider();
		} */
		if(($slider || isset($_GET['new_slider'])) && !isset($_REQUEST['delete_slider'])){
			echo form_4_slider($slider);
		}else{
			echo edit_slider();
		}
		
		echo "</div>";
	}
?>