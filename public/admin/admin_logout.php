<?php
	require_once("../../includes/all_includes.php");
?>
<?php	
    $session->admin_logout();
    redirect_to("login.php");
?>