<?php
	global $database;
	global $misceObjs;
	global $url;
			
	// $menu_1 = navigationManager::find_by_id(1, $field_name="id");
	// $menu_2 = navigationManager::find_by_id(2, $field_name="id");
	// $menu_3 = navigationManager::find_by_id(3, $field_name="id");
	// $menu_4 = navigationManager::find_by_id(4, $field_name="id");
	// $menu_5 = navigationManager::find_by_id(5, $field_name="id");
	// $menu_6 = navigationManager::find_by_id(6, $field_name="id");
	// $menu_7 = navigationManager::find_by_id(7, $field_name="id");
	// $menu_8 = navigationManager::find_by_id(8, $field_name="id");
	for($i=1; $i<9; $i++){
		$menu_{$i} = navigationManager::find_by_id($i, $field_name="id");
	}
	
	
	
	
	
	$set_1 = sub_navigationManager::findMultiple_by_id($visible_field="sub_menu_visible", $order_field="id", $menu_{3}->id, $field_name="page_menu_id", $public=true);
	
	$set_2 = sub_navigationManager::findMultiple_by_id($visible_field="sub_menu_visible", $order_field="id", $menu_{5}->id, $field_name="page_menu_id", $public=true);
	
	$set_3 = sub_navigationManager::findMultiple_by_id($visible_field="sub_menu_visible", $order_field="id", $menu_{6}->id, $field_name="page_menu_id", $public=true);
	
	
	$one = "1";
	$store_set_{$one} = array();
	$store_setID_{$one} = array();
	if(!empty($set_1)){
		while($submenu_1 = $database->get_selectedResults($set_1)){
			if(!empty($submenu_1["sub_menu_name"])){
				$store_set_{$one}[] = $submenu_1["sub_menu_name"];
				$store_setID_{$one}[] = $submenu_1["id"];
			}
		}
	}
	
	$two = "2";
	$store_set_{$two} = array();
	$store_setID_{$two} = array();
	if(!empty($set_2)){
		while($submenu_2 = $database->get_selectedResults($set_2)){
			if(!empty($submenu_2["sub_menu_name"])){
				$store_set_{$two}[] = $submenu_2["sub_menu_name"];
				$store_setID_{$two}[] = $submenu_2["id"];
			}
		}
	}
	
	$three = "3";
	$store_set_{$three} = array();
	$store_setID_{$three} = array();
	if(!empty($set_3)){
		while($submenu_3 = $database->get_selectedResults($set_3)){
			if(!empty($submenu_3["sub_menu_name"])){
				$store_set_{$three}[] = $submenu_3["sub_menu_name"];
				$store_setID_{$three}[] = $submenu_3["id"];
			}
		}
	}
	
	// EXTRA ARRAY FOR FUTURE ADDITION
	$four = "4";
	$store_set_{$four} = array();
	$store_setID_{$four} = array();
	if(!empty($set_4)){
		while($submenu_4 = $database->get_selectedResults($set_4)){
			if(!empty($submenu_4["sub_menu_name"])){
				$store_set_{$four}[] = $submenu_4["sub_menu_name"];
				$store_setID_{$four}[] = $submenu_4["id"];
			}
		}
	}
?>


<nav id="mainNav" role="navigation" class="cf">

    <!-- THIS IS THE NAVIGATION FOR MOBILE SCREEN -->
    <section class="top_Menu">
		<?php
			/* for($g=1; $g<9; $g++){
				if($menu_{$g}->menu_visible == 1){
				}
			} */
		?>
    
        <h2>Navigation</h2>
        <div>
        	<a href="#" class="current">Option 1</a>
        	<a href="#" class="menu_right">Option 2</a>
        </div>
        
        <div>
        	<h3>Option 3</h3>
        	<a href="#" class="menu_right">Option 4</a>
        </div>
        <ul class="submenu">
            <li><a href="#">Sub Option 1</a></li>
            <li><a href="#">Sub Option 2</a></li>
            <li><a href="#">Sub Option 3</a></li>
            <li><a href="#">Sub Option 4</a></li>
            <li><a href="#">Sub Option 5</a></li>
        </ul>
        
        <div>
        	<h3>Option 5</h3>
        </div>
        <ul class="submenu">
            <li><a href="#">Sub Option 1</a></li>
            <li><a href="#">Sub Option 2</a></li>
            <li><a href="#">Sub Option 3</a></li>
            <li><a href="#">Sub Option 4</a></li>
            <li><a href="#">Sub Option 5</a></li>
        </ul>
    
    </section>
    
    
    <!-- THIS IS THE NAVIGTION FOR DESKTOP & IPAD SCREEN SIZE -->
    <ul class="top_Menu">
        
        <?php
			for($g=1; $g<9; $g++){
				if($menu_{$g}->menu_visible == 1){
					echo "<li class=\"hide\">";
						if($g == 3 || $g == 5 || $g == 6){
							echo "<h3 class=\"";
								if($g == 3){
									echo "menu submenu_set_1";
								}elseif($g == 5){
									echo "menu submenu_set_2";
								}else{
									echo "menu submenu_set_3";
								}
							echo "\">";
						}else{
							echo "<a href=\"".$url;
							echo ($g == 1 ? "index" : "page{$g}");
							echo ".php?page_name={$menu_{$g}->menu_name}&page_id={$menu_{$g}->id}\" class=\"menu ";
							echo ($g == 1 ? "index" : "page{$g}");
							echo "\">";
						}
						
						echo $menu_{$g}->menu_name;
						
						if($g == 3 || $g == 5 || $g == 6){
							echo "</h3>";
								echo "<ul class=\"submenu\">";
									$this_submenuSet;
									if($g == 3){
										$this_submenuSet = "1";
									}elseif($g == 5){
										$this_submenuSet = "2";
									}else{
										$this_submenuSet = "3";
									}
									for($h=0; $h<count($store_set_{$this_submenuSet}); $h++){
										// $h begins from 0
										// We need the sub to start counting from 1
										// sub={$count_sub}&
										$count_sub = $h+1;
										if(!empty($store_set_{$this_submenuSet}[$h])){
											echo "<li><a href=\"";
											echo $misceObjs->basic_url("sub_pages/submenu_set_{$this_submenuSet}.php", $custom_path=false);
											echo "?page_name={$store_set_{$this_submenuSet}[$h]}&subpage_id={$store_setID_{$this_submenuSet}[$h]}&subdir=1\">{$store_set_{$this_submenuSet}[$h]}</a></li>";
										}else{ echo ""; }
									}
								echo "</ul>";
						}else{
							echo "</a>";
						}
					echo "</li>";
				}else{ echo ""; }
			}
		?>
    
	<br class="clear" />
    </ul>
</nav>





<nav id="scrollNav" role="navigation" class="cf">

    <!-- THIS IS THE NAVIGATION FOR MOBILE SCREEN -->
    <section class="top_Menu">
    	<h2>Navigation</h2>
        <div>
            <a href="#" class="current">Option 1</a>
            <a href="#" class="menu_right">Option 2</a>
        </div>
        
        <div>
        	<h3>Option 3</h3>
        	<a href="#" class="menu_right">Option 4</a>
        </div>
        <ul class="submenu">
            <li><a href="#">Sub Option 1</a></li>
            <li><a href="#">Sub Option 2</a></li>
            <li><a href="#">Sub Option 3</a></li>
            <li><a href="#">Sub Option 4</a></li>
            <li><a href="#">Sub Option 5</a></li>
        </ul>
        
        <div>
        	<h3>Option 5</h3>
        </div>
        <ul class="submenu">
            <li><a href="#">Sub Option 1</a></li>
            <li><a href="#">Sub Option 2</a></li>
            <li><a href="#">Sub Option 3</a></li>
            <li><a href="#">Sub Option 4</a></li>
            <li><a href="#">Sub Option 5</a></li>
        </ul>
    
    </section>
    
    
    <!-- THIS IS THE SCROLL NAV FOR DESKTOP & IPAD SCREEN SIZE -->
    <ul class="top_Menu">
    
        <?php
			for($g=1; $g<9; $g++){
				if($menu_{$g}->menu_visible == 1){
					echo "<li class=\"hide\">";
						if($g == 3 || $g == 5 || $g == 6){
							echo "<h3 class=\"";
								if($g == 3){
									echo "menu submenu_set_1";
								}elseif($g == 5){
									echo "menu submenu_set_2";
								}else{
									echo "menu submenu_set_3";
								}
							echo "\">";
						}else{
							echo "<a href=\"".$url;
							echo ($g == 1 ? "index" : "page{$g}");
							echo ".php?page_name={$menu_{$g}->menu_name}&page_id={$menu_{$g}->id}\" class=\"menu ";
							echo ($g == 1 ? "index" : "page{$g}");
							echo "\">";
						}
						
						echo $menu_{$g}->menu_name;
						
						if($g == 3 || $g == 5 || $g == 6){
							echo "</h3>";
								echo "<ul class=\"submenu\">";
									$this_submenuSet;
									if($g == 3){
										$this_submenuSet = "1";
									}elseif($g == 5){
										$this_submenuSet = "2";
									}else{
										$this_submenuSet = "3";
									}
									for($h=0; $h<count($store_set_{$this_submenuSet}); $h++){
										// $h begins from 0
										// We need the sub to start counting from 1
										// sub={$count_sub}&
										$count_sub = $h+1;
										if(!empty($store_set_{$this_submenuSet}[$h])){
											echo "<li><a href=\"";
											echo $misceObjs->basic_url("sub_pages/submenu_set_{$this_submenuSet}.php", $custom_path=false);
											echo "?page_name={$store_set_{$this_submenuSet}[$h]}&subpage_id={$store_setID_{$this_submenuSet}[$h]}&subdir=1\">{$store_set_{$this_submenuSet}[$h]}</a></li>";
										}else{ echo ""; }
									}
								echo "</ul>";
						}else{
							echo "</a>";
						}
					echo "</li>";
				}else{ echo ""; }
			}
		?>
    
	<br class="clear" />
    </ul>
</nav>



