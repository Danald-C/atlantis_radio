<?php
	// function slider_banner(){
		global $database;
		global $misceObjs;
		
		@$subdir = $_REQUEST['subdir'];
		
		$all_set = sliderManager::find_all($visible_field="visible", $order_field="position", $public=true, $like_field="", $like="", $per_page="", $offset="", $ascORdesc="");
?>



		<!-- THIS IS THE BANNER -->
		<article id="Banner" class="slider_container autoplay" role="Banner">

			<div class="slider_container">
				<div class="slider_photos"></div>
			</div>
				
			<section id="caption_container">
				<div class="caption_content"></div>
				<div class="slider_thumbnails"></div>
			</section>
			
		</article>



		<div class="slider_panels">

			<?php
				
				while($get_all_set = $database->get_selectedResults($all_set)):
					//echo "<img src=\"_images/slides/".$get_all_set['slider_image']."\" /><br />";
					echo "<div class=\"slider_panel\">";
						echo "<img src=\"";
						echo $misceObjs->gen_srcAttr($subdir, $src="_images/slides/{$get_all_set['slider_image']}");
						echo "\" class=\"slider_panel_photo\" data-tip-type=\"text\" data-tip-source=\"";
						echo $misceObjs->gen_srcAttr($subdir, $src="_images/slides/{$get_all_set['sliderTab_image']}");
						echo "\" />";
						echo "<div class=\"slider_panel_caption\">";
							echo "<h2>{$get_all_set['caption_title']}</h2>";
							if(!empty($get_all_set['caption_image'])){
								echo "<div style=\"float: left; background-image: url(";
								echo $misceObjs->gen_srcAttr($subdir, $src="_images/slides/{$get_all_set['caption_image']}");
								echo "); width: 100px; height: 100px; margin: 10px;\"></div>";
							}
							echo $get_all_set['caption_body']."<br />";
							// echo "Click <a href=\"#\">here</a> to read more....";
						echo "</div>";
					echo "</div>";
				endwhile;
			// }
			/* echo "<img src=\"";
			echo $misceObjs->gen_srcAttr($subdir, $src="_images/slides/{$get_all_set['caption_image']}");
			echo "\" /> */
			?>
			
		</div>

<!-- style="width: 100px; height: 100px; background: url(<?php //echo "_images/slides/{$get_all_set['caption_image']}"; ?>) no-repeat 0 0;"-->