<?php
	
	require_once("all_includes.php");
	// require_once("show_lessORmore.php");
	
	
	// function edit_members(){
	
	global $database;
	
	// Collaborates with pagination
	global $pagination;
	global $page;
	global $listNumbers;
	global $url_stringName;
	

	// 1. the current page number ($_GET['page'])
	$page = !empty($_GET['page']) ? (int)$_GET['page'] : 1;
	
	// 2. records per page ($per_page)
	$per_page = 5;
	
	// 3. total record count
	$total_count = Users::count_all_2($this_table="users");
	
	// 4. Show number list
	$listNumbers = true;
	
	// 5. The string to pass as a url name
	$url_stringName = "action=members";
	
	$pagination = new Paginate($page, $per_page, $total_count);
	
	@$search_4_this = $_REQUEST['member_search'];
	@$search_by_this = $_REQUEST['by_usernameORfirstname'];
	//@$search_4_this = mysql_real_escape_string(htmlentities($_REQUEST['member_search']));
	
	
	// DEFAULT MEMBER-LIST DISPLAY
	$members_display = Users::find_all($visible_field="visible", $order_field="userID", $public=false, $like_field="", $like="", $per_page, $pagination->offset(), $ascORdesc="asc");
	
	// LIVE SEARCH FOR A MEMBER-LIST
	$searched_members_display_1 = Users::find_all($visible_field="visible", $order_field="userID", $public=false, $like_field="username", $search_4_this, $per_page="", $offset="", $ascORdesc="asc");
	$searched_members_display_2 = formalInfo::find_all($visible_field="visible", $order_field="formal_infoID", $public=false, $like_field="first_name", $search_4_this, $per_page="", $offset="", $ascORdesc="asc");
		
	$display_these;
	if(isset($search_4_this)){
		if($search_by_this == "by_firstname"){
			$returned_results = $searched_members_display_2;
		}else{
			$returned_results = $searched_members_display_1;
		}
		//echo lessORmore();
		$numOFresults = $database->get_numOFrows($returned_results);
		$suffix = ($numOFresults != 1 ? 's' : '');
		echo "<p>";
		echo "Your search for <strong>".$search_4_this."</strong> returned <strong>".$numOFresults."</strong> result".$suffix;
		echo ".<strong>&nbsp;&nbsp;<strong>!&nbsp;&nbsp;";
		
		// echo "<a href=\"../admin/index.php";
		echo "<a href=\"";
		echo $misceObjs->basic_url("admin/index.php", $custom_path=false);
		echo "?action=members";
		
		echo "\">&laquo; Reset</a></strong></p>";
		$display_these = $returned_results;
			
	}else{
		@$display_these = $members_display;
		echo lessORmore();
	}
	
	// $last_page = (!empty($_GET['page']) ? "&page=".(int)$_GET['page'] : false).(!empty($search_4_this) ? "&member_search=".$search_4_this : false).(!empty($search_by_this) ? "&by_usernameORfirstname=".$search_by_this : false );
	$last_page = "";
	if(!empty($_GET['page'])){
		$last_page .= "&page=".(int)$_GET['page'];
	}
	if(!empty($search_4_this)){
		$last_page .= "&member_search=".$search_4_this;
	}
	if(!empty($search_by_this)){
		$last_page .= "&by_usernameORfirstname=".$search_by_this;
	}
	 /* width: 725px; */
	$output = "<table class=\"zebra\" style=\"\">";
	while( $get_user = @$database->get_selectedResults($display_these) ):
	
		// By Username or Firstname
		@$search_type = !empty($get_user['userID']) ? $get_user['userID'] : @$get_user['users_id'];
		
		$output .= "<tr><td class=\"small\">";
		@$output .= !empty($get_user['username']) ? $get_user['username'] : $get_user['first_name'];"</td>";
		
		$output .= "<td class=\"small\"><a href=\"#\" class=\"send_mail\">send email.</a></td>";
		
		$confirm = "If you completely want to remove this member then click yes or cancel.";
		$output .= "<td class=\"large\">";
		
		// The prompt message on this does not work on live search
		// so only show when there's no active search
		// This is because, javascript makes the search request & php only displays
		if(!isset($search_4_this)){
			// $output .= "<a href=\"../admin/index.php";
			$output .= "<a href=\"";
			$output .= $misceObjs->basic_url("admin/index.php", $custom_path=false);
			$output .= "?delete_member&member=".$search_type."&action=members".$last_page."\" class=\"delete confirm\" alt=\"{$confirm}\">delete member</a> &nbsp;|&nbsp; ";
		}
		
		// $output .= "<a href=\"../admin/index.php";
		$output .= "<a href=\"";
		$output .= $misceObjs->basic_url("admin/index.php", $custom_path=false);
		$output .= "?action=members&member=".$search_type."&view_more".$last_page."\" class=\"view_more\">view more..</a></td></tr>";
		
	endwhile;
	$output .= "</table>";
	
	echo $output;
		
	// }
	
?>