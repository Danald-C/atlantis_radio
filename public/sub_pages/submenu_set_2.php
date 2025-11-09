<?php
	require_once("../../includes/all_includes.php");
?>

<?php require_once("../_layouts/header.php"); ?>
<?php require_once("../_layouts/navigation.php"); ?>
<?php
	require_once("../_layouts/slider_banner.php");
	// include_layout_template('slider_banner.php');
	// slider_banner();
?>


<?php

	@$subpage_id = $_REQUEST['subpage_id'];
	
	$new_subpage = new pages_linkConts_toSubconts();
	
	echo "<div id=\"subpage_content\">";
		echo $new_subpage->subpage_contents($subpage_id);
	echo "</div>";
	
?>

<br class="clear" />

<?php
	// require_once("../_layouts/footer.php");
	require_once($misceObjs->gen_srcAttr($subdir, $src="_layouts/footer.php"));
?>