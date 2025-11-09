<?php
	require_once("all_includes.php");
?>
<?php
	/* THIS IS ONLY PROVIDING FIRST SCREEN DISPLAY */
	/* process_random_compInfo.php FILE FOUND IN includes associated with javascript takes care of the randomization. */

	// $business_info = new formalInfo();
	// $returned_set = $business_info->find_all($visible_field="", $order_field="formal_infoID", $public = false, $like_field="", $like="", $per_page="", $offset="", $ascORdesc="");
	
	function compInfo($align){	
		global $database;
		
		$sql = "select * from formal_info order by rand() limit 3";
		$returned_set = mysql_query($sql);
		echo "<aside class=\"";
		if($align == "vertical"){
			echo "randomInfo_vert";
		}elseif($align == "horizontal"){
			echo "randomInfo_horiz";
		}
		echo "\">";
			echo "<h3>Meet our partners.</h3>";
			$count_set = 1;
			while($get_set = $database->get_associativeResults($returned_set)):
				$user = Users::find_by_id($get_set['users_id'], $field_name="userID");
				$comp_image = formalInfo_compImg::find_by_id($get_set['formal_infoID'], $field_name="formal_info_id");
				$count_set++;
				if(!empty($get_set['company']) || !empty($get_set['website']) || !empty($get_set['phone'])){
					echo "<nav class=\"info_box\" pic=\"";
					echo (@$comp_image->visible == 1 ? @$comp_image->file_name : false);
					echo "\" desc=\"{$get_set['description']}\">";
						echo "<ul>";
						echo "<li><span>";
							if(!empty($get_set['company'])){
								echo $get_set['company'];
							}
						echo "</span></li>";
						echo "<li><span>";
							if(!empty($get_set['country'])){
								echo $get_set['country'];
							}
						echo "</span></li>";
						echo "<li>";
							if(!empty($get_set['website'])){
								echo "<a href=\"http://{$get_set['website']}\">{$get_set['website']}</a>";
							}
						echo "</li>";
						echo "<li><span>{$user->email}</span></li>";
						echo "<li><span>";
							if(!empty($get_set['phone'])){
								echo $get_set['phone'];
							}
						echo "</span></li>";
					echo "</ul>";
				echo "</nav>";
				}
			endwhile;
			echo "<div class=\"randomInfo_desc\">";
				echo "<span></span>";
				// echo $get_set['description'];
			echo "</div>";
		echo "</aside>";
	}
	?>