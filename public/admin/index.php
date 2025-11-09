<?php
	require_once("../../includes/all_includes.php");

	if(!$session->is_adminLogged_in()){ redirect_to("login.php"); }

	// Value must not be 0
	//if(intval($_REQUEST['menu']) == 0){ redirect_to("../index.php"); }
?>

<?php
	//$action = @$_GET['action'];
	//$_GET['system_dir'];
	// @$action = (isset($_GET['action']) ? $_GET['action'] : $_GET['system_dir']);
	$action;
	if(isset($_GET['action'])){
		@$action = $_GET['action'];
	}elseif(isset($_GET['system_dir'])){
		@$action = $_GET['system_dir'];
	}else{
		@$action = $_GET['extra_funcs'];
	}
	
	
	// Initialize the navigation
	$first_menu_display = navigationManager::find_all($visible_field="menu_visible", $order_field="id", $public = false, $per_page=0, $offset=0);
	$other_menu_display = navigationManager::find_all($visible_field="menu_visible", $order_field="id", $public = false, $per_page=0, $offset=0);
	/*	****************************************************	*/
	/*	****************************************************	*/
	$sub_menu_display = sub_navigationManager::find_all($visible_field="sub_menu_visible", $order_field="id", $public = false, $per_page=0, $offset=0);
	
	// Initialize the slider
	$slider_display = sliderManager::find_all($visible_field="visible", $order_field="position", $public = false, $per_page=0, $offset=0);

	// Get administrators info
	$get_name = admin_formalInfo::find_by_id($session->admin_user_id, $uni_id="admin_userID");
	
?>
<?php
	require_once("../_layouts/admin_header.php");
	// include_layout_template('admin_header.php');
?>

<div class="message_box_1">Hello <strong><em><?php echo $get_name->admin_fullName(); ?></em></strong> welcome to the administrators page.&nbsp;&nbsp;&nbsp; You are currently logged in as <strong><em><?php echo $session->admin_username; ?></em></strong></div>

<section id="main_content">
	<article class="left_pane">
		<span class="empty_space"></span>
		<nav id="menu">
			<ul>
				<li>
					<a href="<?php $_SERVER['PHP_SELF']; ?>?action=header" <?php echo ($action == "header") ? "class=\"leftPane_activeMenu\"" : false; ?>>HEADER
					</a>
				</li>
				<li>
					<?php $first_row = $database->get_selectedResults($first_menu_display); ?>
					<a href="<?php $_SERVER['PHP_SELF']; ?>?action=navigation&menu=<?php echo ( isset($_REQUEST['menu']) && is_numeric($_REQUEST['menu']) ) ? $_REQUEST['menu'] : $first_row['id']; ?>" <?php echo ($action == "navigation") ? "class=\"leftPane_activeMenu\"" : false; ?>>NAVIGATION
					</a>
				</li>
				<li>
					<a href="<?php $_SERVER['PHP_SELF']; ?>?action=slider" <?php echo ($action == "slider") ? "class=\"leftPane_activeMenu\"" : false; ?>>SLIDER
					</a>
				</li>
				<li>
					<a href="<?php $_SERVER['PHP_SELF']; ?>?action=footer" <?php echo ($action == "footer") ? "class=\"leftPane_activeMenu\"" : false; ?>>FOOTER
					</a>
				</li>
				<li>
					<a href="<?php $_SERVER['PHP_SELF']; ?>?action=pages&menu=<?php echo ( isset($_REQUEST['menu']) && is_numeric($_REQUEST['menu']) ) ? $_REQUEST['menu'] : $first_row['id']; ?>" <?php echo ($action == "pages") ? "class=\"leftPane_activeMenu\"" : false; ?>>PAGES
					</a>
				</li>
				<li>
					<a href="<?php $_SERVER['PHP_SELF']; ?>?action=members" <?php echo ($action == "members") ? "class=\"leftPane_activeMenu\"" : false; ?>>MEMBERS
					</a>
				</li>
			</ul>
		</nav>
        
		<!--This is feeding the above <a> class attribute to javascript to apply the pre-created .selected style.-->
		<span class="getMenu_clicked">
			<?php echo @$action; ?>
        </span>
		
		<article class="clear"></article>
		
		
		<nav id="system_dir">
			<ul>
				<li>
					<a href="<?php if($session->admin_privilege == 1){ $_SERVER['PHP_SELF']; ?>?system_dir=admin_profile&perform=new_profile<?php }else{ echo "#"; }?>" title="Admin Profile">
						<img src="../_images/user_icon.png" width="60" height="60" />
					</a>
				</li>
				<li>
					<a href="<?php $_SERVER['PHP_SELF']; ?>?system_dir=settings" title="Settings">
						<img src="../_images/settings.png" width="60" height="60" />
					</a>
				</li>
				<li>
					<a href="<?php $_SERVER['PHP_SELF']; ?>?system_dir=S_and_M" title="Statements & Manuals">
						<img src="../_images/ST_and_Manual.png" width="60" height="60" />
					</a>
				</li>
			</ul>
		</nav>
		
	</article>
	
	<article class="right_pane">
        
		<div class="content">
			
            <?php
				if(!isset($_REQUEST['default_page'])):
			?>
					<div id="finish_manager">Have you finished? &nbsp;&nbsp;&nbsp;
						<a href="<?php echo $_SERVER['PHP_SELF']."?default_page"; ?>">Yes</a>
					</div>
            <?php
				endif;
			?>
			<h3 id="content_caption">
				<?php
					if(!empty($action)){
						echo "Manage ";
						echo strtoupper($action);
					}else{
						echo "Default Page";	
					}
				?>
			</h3>
			<?php
				switch($action){
					default;
						//echo "<span class=\"output correct\">".output_message($message)."</span>";
						echo "<h3>This is the default page</h3>.<br /><p>You are allowed to manage contents of Atlantis Radio official website. <br /><strong><em>Note:</em></strong> Manage with caution. For any help click on the statements & manual icon on the lower left of this page.</p>";
					break;
					
					case"header";
						echo "<h4>Sorry, this feature is not available.</h4>";
						//edit_header();
					break;
					
					case"navigation";
						display_for_navigation();
					break;
					
					case"slider";
						display_for_slider();
					break;
					
					case"footer";
						echo "<h4>Sorry, this feature is not available.</h4>";
						//edit_footer();
					break;
					
					case"pages";
						display_for_pages();
					break;
					
					case"members";
						display_for_members();
					break;
					
					case"admin_profile";
						display_for_adminProfile();
						//echo "<h2>{$session->admin_privilege} your privilege status.</h2>";
					break;
					
					case"view_log";
						display_for_adminLog_file();
					break;
					
					case"members";
						// Not yet
					break;
					}
					
					


		// If none of the functions was successful, call this error.
		echo (isset($_GET['error'])) ? "<span class=\"incorrect\">".output_message($message)."</span>" : "" ;
		
				?>
		</div>
		
	</article>
	
	<article class="clear"></article>
		
	<div class="footer">
		<a href="<?php $_SERVER['PHP_SELF']; ?>?extra_funcs=view_log">View Log file</a> | 
		<a href="admin_logout.php">Logout</a>
	</div>
		
</section>

	<?php
		// If the process was successful, call this success
		echo (isset($_GET['success']) && !empty($message)) ? "<span class=\"output correct\"><p>".output_message($message)."</p></span>" : false;
	?>
  	
<?php
	include_layout_template('admin_footer.php');
?>