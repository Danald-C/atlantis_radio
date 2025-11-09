<?php
	/*************************************************************/
	/*FULL-PATH: 
	D:\PERSONALZ\Xampp\htdocs\atlantis_radio\includes*/
	/*************************************************************/
	
	// DIRECTORY_SEPARATOR returns the systems default /'forward slash' or \'backslash' into a directory
	defined('DS') ? null : define('DS', DIRECTORY_SEPARATOR);
	
	defined('ROOT_FOLDER') ? null : define('ROOT_FOLDER', 'D:'.DS.'PERSONALZ'.DS.'Xampp'.DS.'htdocs'.DS.'atlantis_radio');
	//defined('ROOT_FOLDER') ? null : define('ROOT_FOLDER', 'D:'.DS.'PERSONALS'.DS.'DAVID'.DS.'Xampp'.DS.'htdocs'.DS.'atlantis_radio');
	
	// Find the full path into this directory
	defined('LIBRARY_PATH') ? null : define('LIBRARY_PATH', dirname(__FILE__));
	//defined('LIBRARY_PATH') ? null : define('LIBRARY_PATH', ROOT_FOLDER.DS.'includes');
	
	//defined('LAYOUT_PATH') ? null : define('LAYOUT_PATH', ROOT_FOLDER.DS.'public'.DS.'_layouts');
	defined('LAYOUT_PATH') ? null : define('LAYOUT_PATH', dirname(__DIR__).'../public'.DS.'_layouts');
	
	
	// load connection file first
	require_once(LIBRARY_PATH.DS."db_conn.php");
	
	// load basic functions next so that everything after can use them
	require_once(LIBRARY_PATH.DS."functions.php");
	require_once(LIBRARY_PATH.DS."admin_navigation_functions.php");
	require_once(LIBRARY_PATH.DS."admin_slider_functions.php");
	require_once(LIBRARY_PATH.DS."admin_pages_functions.php");
	require_once(LIBRARY_PATH.DS."admin_members_functions.php");
	
	
	// Holds custom functions for admin navigation, sub-navigation & slider
	require_once(LIBRARY_PATH.DS."admin_functions_edit_1.php");
	
	// Holds custom functions for admin members, comments & replies
	require_once(LIBRARY_PATH.DS."admin_functions_edit_2.php");
	require_once(LIBRARY_PATH.DS."admin_functions_edit_3.php");
	
	// Holds custom functions for admin pages
	require_once(LIBRARY_PATH.DS."admin_functions_edit_4.php");
	
	// Holds custom functions for admin sub-pages
	require_once(LIBRARY_PATH.DS."admin_functions_edit_5.php");
	
	
	require_once(LIBRARY_PATH.DS."system_dir_funcs.php");
	// Holds custom functions for admin profile
	require_once(LIBRARY_PATH.DS."system_dir_funcs_edit_1.php");
	
	
	require_once(LIBRARY_PATH.DS."extra_funcs.php");
	// Holds custom functions for admin Log File
	require_once(LIBRARY_PATH.DS."extra_funcs_edit_1.php");
	
	
	// load core objects
	// Sessions next because unauthorised users cannot be allowed to make certain changes
	require_once(LIBRARY_PATH.DS."sessions.php");
	// Database next because it contains the database connection
	require_once(LIBRARY_PATH.DS."database.php");
	// Database objects next because mysql interaction will be needed after connection
	require_once(LIBRARY_PATH.DS."database_objects.php");
	require_once(LIBRARY_PATH.DS."paginate.php");
	

	// load database-related classes
	require_once(LIBRARY_PATH.DS."users.php");
	require_once(LIBRARY_PATH.DS."admin_user.php");
	require_once(LIBRARY_PATH.DS."admin_content_manager_1.php");
	require_once(LIBRARY_PATH.DS."admin_content_manager_2.php");
	require_once(LIBRARY_PATH.DS."admin_content_manager_3.php");
	require_once(LIBRARY_PATH.DS."admin_members_manager.php");
	require_once(LIBRARY_PATH.DS."classes.php");
	require_once(LIBRARY_PATH.DS."show_lessORmore.php");
	//require_once(LIBRARY_PATH.DS."admin_members_load.php");
	require_once(LIBRARY_PATH.DS."photos.php");
	require_once(LIBRARY_PATH.DS."comments.php");
	require_once(LIBRARY_PATH.DS."likes.php");
	
	require_once(LIBRARY_PATH.DS."show_comments.php");
	require_once(LIBRARY_PATH.DS."random_compInfo.php");
?>