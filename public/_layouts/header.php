<?php ob_start(); ?>

<?php
	// SET THE PAGE NAME FOR THE REQUESTED PAGE
	@$page_name = $_REQUEST['page_name'];
	if(isset($page_name)){
		if($page_name == "edit_profile"){
			$misceObjs->set_title("Edit Profile");
		}elseif($page_name == "signUp"){
			$misceObjs->set_title("Sign Up");
		}elseif($page_name == "contact"){
			$misceObjs->set_title("Contact");
		}else{
			// $misceObjs->set_title($_REQUEST['page_name']);
			$misceObjs->set_title($page_name);
		}
	}
?>

<?php
	$username_OR_email = @trim($_POST['username_OR_email']);
	$password = @sha1(trim($_POST['password']));
	$email = @trim($_POST['email']);
	
	@$subdir = $_REQUEST['subdir'];
	// echo $_REQUEST['page_name'];
	$curr_page = "";
	if(!empty($_REQUEST['page_name'])){
		$curr_page .= "page_name={$_REQUEST['page_name']}";
	}
	if(!empty($_REQUEST['page_id'])){
		$curr_page .= "&page_id={$_REQUEST['page_id']}";
	}
	if(!empty($_REQUEST['subpage_id'])){
		$curr_page .= "&subpage_id={$_REQUEST['subpage_id']}";
	}
	if(!empty($subdir)){
		$curr_page .= "&subdir={$subdir}";
	}
	
	@$curr_commentSet = (!is_null($_REQUEST['page'])) ? "page={$_REQUEST['page']}" : false;
	
	
	if(isset($_POST['submit_login'])){
		$user_found = Users::authenticate($username_OR_email, $password, $email/* , $active=false */);
		if($user_found){
			if($user_found->visible == 1){
				$session->login($user_found);
				$profilePic_found = $user_found->user_profilePic();
				$session->profile_pic($profilePic_found);
				$session->message("<div class=\"login_success\">You have successfully logged in.</div>");
			}else{
				$session->message("<div class=\"login_failed\">Sorry! You seem to have subscription issues.<br />Please renew or talk to our <a href=\"contact.php\">customer care</a></div>");
			}
			
			$session->logout_values();
			redirect_to($_SERVER['PHP_SELF']."?{$curr_page}");
		}else{
			$session->message("<div class=\"login_failed\">Sorry! Your login details are incorrect.<br /><a href=\"#\">forgot your password?</a> or <a href=\"signup.php\">sign up</a>?</div>");
			
			$session->logout_values();
			redirect_to($_SERVER['PHP_SELF']."?{$curr_page}");
		}
		
	}elseif(isset($_POST['submit_postComment'])){
		// authenticate() method because posting a comment requires
		// verification of an existing user
		$user_exist = Users::authenticate($username_OR_email, $password, $email);
		
		//$profilePic_exist = $user_exist->user_profilePic();
		
		$new_comment = new Comments();
		$user_id;
		if(!empty($multiple_values)){
			$user_id = $multiple_values[0];
		}elseif($session->is_logged_in()){
			$user_id = $session->user_id;
		}else{
			$user_id = $user_exist->userID;
		}
		// $new_comment->user_id = (!empty($multiple_values)) ? $multiple_values[0] : $user_exist->userID;
		$new_comment->user_id = $user_id;
		//$new_comment->profilePic_id = $profilePic_exist->users_id;
		$new_comment->comment = (!empty($multiple_values)) ? $multiple_values[1] : $_POST['comment'];
		$new_comment->date = date("y-m-d H:i:s");
		$new_comment->visible = 1;
		
		$comment_posted = "<div class=\"comment_posted\">Your comment has been posted.</div>";
		
		// If a user is found & true login already exist
		// if( $user_exist || $session->is_logged_in() ){
		if( $session->is_logged_in() ){
			$new_comment->create();
			$session->message($comment_posted);
			(!empty($multiple_values)) ? $session->logout_values(): false;
			//redirect_to("index.php");
			// redirect_to($_SERVER['PHP_SELF']."#sect_3");
			redirect_to($_SERVER['PHP_SELF']);
		}else{
			if(!$user_exist){
				(!empty($multiple_values)) ? $session->logout_values(): false;
				//index.php?notAuser
				redirect_to($_SERVER['PHP_SELF']."?notAuser");
			}else{
				if(!empty($multiple_values)){
					$new_comment->create();
					$session->message($comment_posted);
					$session->logout_values();
					// redirect_to($_SERVER['PHP_SELF']."#sect_3");
					redirect_to($_SERVER['PHP_SELF']);
				}else{
					$multiple_values = array();
					$multiple_values[0] = $new_comment->user_id;
					$multiple_values[1] = $new_comment->comment;
					//$multiple_values[2] = $new_comment->likes;
					$multiple_values[2] = $new_comment->date_of_comment;
					
					$multiple_values[3] .= $user_exist->username;
					
					$multiple_values[4] = "<h4>Is this you? &nbsp;<em>(Please enter password to verify, if this is you!)</em></h4>";
					$multiple_values[4] .= "<div><strong>{$user_exist->username}</strong></div>";
					$multiple_values[4] .= " <input type=\"password\" name=\"password\" id=\"password\" placeholder=\"Password\" required autofocus /><br />";
					$multiple_values[4] .= " <input type=\"submit\" name=\"submit_postComment\" value=\" Yes!\" />";
					
					// Store these into the session & send them back to the user for verification
					$session->multiple_values($multiple_values);
					
					redirect_to($_SERVER['PHP_SELF']."?postAfter_login");
				}
			}
		}
		
	// Receiving this from 'includes/show_comments.php'
	}elseif(isset($_POST['post_reply'])){
		$new_reply = new replies();
		$new_reply->guest_id = $session->user_id;
		
		$new_reply->id4comment_tb = $_POST['replyTo_commentID'];
		//$new_reply->comment_id = $_POST['replyTo_commentID'];
		
		$new_reply->reply = $_POST['reply_message'];
		$new_reply->visible = 1;
		if($new_reply->create()){
			$new_reply->join_replyTo_comment();
			$session->message("<div class=\"reply_success\">Your reply was successful.</div>");
			// echo $_GET['page'];
			// redirect_to($_SERVER['PHP_SELF']."?page={$_GET['page']}#sect_3");
			redirect_to($_SERVER['PHP_SELF']."?".$curr_commentSet);
		}else{
			$session->message("<div class=\"reply_failed\">This reply has failed. Something must have went wrong.<br /><a href=\"#\">Report this</a>.</div>");
			redirect_to($_SERVER['PHP_SELF']."?".$curr_commentSet);
		}
		
	}elseif(isset($_GET['logout'])){
		$session->logout();
		redirect_to($_SERVER['PHP_SELF']."?{$curr_page}");
	}else{
		// Anything goes here!
		//$message = "";
	}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" type="image/png" href="_images/atl_logo.png">
        
        <title><?php echo $misceObjs->get_title(); ?></title>
        <!--********************************************************-->
        
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        
        <link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/all_pages.css"); ?>" rel="stylesheet" type="text/css">
		
        <link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/all_pages_heading.css"); ?>" rel="stylesheet" type="text/css">
        
		<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/all_pages_navigation.css"); ?>" rel="stylesheet" type="text/css">
        
		<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/all_pages_sliderBanner.css"); ?>" rel="stylesheet" type="text/css">
		<!--<link href="_css_main/all_pages_sliderBanner.css" rel="stylesheet" type="text/css">-->
        
		<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/all_pages_comments.css"); ?>" rel="stylesheet" type="text/css">
        
		<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/all_pages_footer.css"); ?>" rel="stylesheet" type="text/css">
				
				
		<!--CSS FOR SUB-PAGES-->
		<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/sub_pages/all_submenu_set.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				
        
        <?php
            if($misceObjs->get_title() == "Edit Profile"){ ?>
                <link href="_css_main/page_templates/editProfile_content_mobile.css" rel="stylesheet" type="text/css" media="screen, projection">
                <link href="_css_main/page_templates/editProfile_content_tablet.css" rel="stylesheet" type="text/css" media="screen, projection">
                <link href="_css_main/page_templates/editProfile_content_desktop.css" rel="stylesheet" type="text/css" media="screen, projection">
        <?php
			}elseif($misceObjs->get_title() == "Sign Up"){
		?>
                <link href="_css_main/signup/signup_content_mobile.css" rel="stylesheet" type="text/css" media="screen, projection">
                <link href="_css_main/signup/signup_content_tablet.css" rel="stylesheet" type="text/css" media="screen, projection">
                <link href="_css_main/signup/signup_content_desktop.css" rel="stylesheet" type="text/css" media="screen, projection">
        <?php
			}elseif($misceObjs->get_title() == "Contact"){
		?>
                <link href="_css_main/contact/contact_content_mobile.css" rel="stylesheet" type="text/css" media="screen, projection">
                <link href="_css_main/contact/contact_content_tablet.css" rel="stylesheet" type="text/css" media="screen, projection">
                <link href="_css_main/contact/contact_content_desktop.css" rel="stylesheet" type="text/css" media="screen, projection">
        <?php
			}else{
		?>
				<!--CSS FOR INDEX PAGE-->
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/index/home_content_mobile.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/index/home_content_tablet.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/index/home_content_desktop.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				
				<!--CSS FOR PAGE 2-->
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/page_2/page_content_mobile.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/page_2/page_content_tablet.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/page_2/page_content_desktop.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				
				<!-- PAGE 3 DOES NOT EXIST -->
				
				<!--CSS FOR PAGE 4-->
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/page_4/page_content_mobile.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/page_4/page_content_tablet.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/page_4/page_content_desktop.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				
				<!-- PAGE 5 DOES NOT EXIST -->
				
				<!-- PAGE 6 DOES NOT EXIST -->
				
				<!--CSS FOR PAGE 7-->
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/page_7/page_content_mobile.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/page_7/page_content_tablet.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/page_7/page_content_desktop.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				
				<!--CSS FOR PAGE 8-->
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/page_8/page_content_mobile.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/page_8/page_content_tablet.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
				<link href="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_css_main/page_8/page_content_desktop.css"); ?>" rel="stylesheet" type="text/css" media="screen, projection">
        <?php
			}
		?>
        
        
        <!--[if lt IE 9]>
            <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
            <link href="_css_main/main_ie.css" rel="stylesheet" type="text/css" />
        <![endif]-->
        
        <script type="text/javascript" src="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_scripts/jquery-1.9.1.min.js"); ?>"></script>
        <!--<script type="text/javascript" src="<?php //echo $misceObjs->gen_srcAttr($subdir, $src="_scripts/javascript_home/farinspace_1/jquery.imgpreload.min.js"); ?>"></script>-->
        
        <script type="text/javascript" src="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_scripts/main.js"); ?>"></script>
        <script type="text/javascript" src="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_scripts/random_member_compInfo.js"); ?>"></script>
        <script type="text/javascript" src="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_scripts/display_message.js"); ?>"></script>
        
        <script type="text/javascript" src="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_scripts/index/index.js"); ?>"></script>

        <script type="text/javascript" src="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_scripts/slider_banner/slider.js"); ?>"></script>
        
        <script type="text/javascript" src="<?php echo $misceObjs->gen_srcAttr($subdir, $src="_scripts/onLoad_funcs.js"); ?>"></script>


	</head>

    <body>
        <span class="scrollToTop">Top</span>
        <div class="message_box">
            <?php
				if(!$message == ""){
					echo output_message($message);
				}else{
					echo output_message();
				}
            ?>
        </div>
		<!--<div class="show_timer"></div>-->
        
        <header>
            <section id="logo_box"></section>
            <h1>Atlantis Radio</h1>
            <nav id="search_box" role="navigation">
                <table class="users_profileLargeScreen"><tr>
					<td>
						<ul>
							<li>
								<?php 
									if(!$session->is_logged_in() || empty($session->username)){
										echo "<a href=\"".$misceObjs->basic_url("signup.php?page_name=signUp", $custom_path=false)."\" title=\"Join Us\">Sign up</a>|";
									}else{
										echo "<a href=\"#\">".$session->username."</a>";
								?>
										<ul class="login">
											<li><!--edit_profile&-->
												<a href="<?php echo $misceObjs->basic_url("edit_profile.php?page_name=edit_profile", $custom_path=false); ?>" title="Edit Your Profile" class="desktop_editProfile">
													<img src="<?php echo ($make_visible == 1) ? $misceObjs->gen_srcAttr($subdir, $src="_userprofileimages/{$profilePic}") : $misceObjs->gen_srcAttr($subdir, $src="_images/user_icon_BGcolor.png"); ?>" width="100px" height="80px" />
												</a>
											</li>
										</ul> |
								<?php
									}
								?>
							</li>
							<li>
								<a href="<?php echo $misceObjs->basic_url("contact.php?page_name=contact", $custom_path=false); ?>" title="Personally find us">
									Contact us
								</a>|
							</li>
							<li>
								<?php
									if(!empty($session->username)){
										echo "<a href=\"".$_SERVER['PHP_SELF']."?{$curr_page}&logout\">Logout</a>";
									}else{
								?>
										<a href="#" title="Already a member?">Log in</a>
										<ul class="login">
											<li>
												<form method="post" action="<?php $_SERVER['PHP_SELF']."?{$curr_page}" ?>">
													<input type="text" name="username_OR_email" id="username_OR_email" placeholder="Username or Email" />
													<input type="password" name="password" id="password" placeholder="Password" />
													<input type="submit" name="submit_login" value="Log in" />
													<a href="#" class="desktop_forgotPW">Password forgotten?</a>
												</form>
											</li>
										</ul>
								<?php
									}
								?>
							</li>
						</ul>
					</td>
					<td>
						<form action="<?php echo $misceObjs->basic_url("index.php", $custom_path=false); ?>" class="form-wrapper">
							<span id="searchfeild">
								<input type="text" placeholder="Search here..." required>
							</span>
							<span id="searchBTN">
								<input type="submit" class="sb-search-submit" value="Search">
								<input type="submit" class="sb-search-submit_main" value="">
								<span class="BTNleftarrow"></span>
								<span class="sb-icon-search"></span>
							</span>
						</form>
					</td></tr>
				</table>
                
                <table class="users_profile"><tr>
					<td>
						<ul>
							<li>
								<?php 
									if(!$session->is_logged_in() || empty($session->username)){
										echo "<a href=\"".$misceObjs->basic_url("signup.php?page_name=signUp", $custom_path=false)."\" class=\"interact\" title=\"Join Us\">Sign up &nbsp; <span style=\"color:#fff;\">|</span></a>";
									}else{
										echo "<a href=\"#\">".$session->username." &nbsp; <span style=\"color: #fff;\">|</span></a>";
								?>
										<ul class="login">
											<li><!--e_p=edit_profile-->
												<a href="<?php echo $misceObjs->basic_url("edit_profile.php?page_name=edit_profile", $custom_path=false); ?>" title="Edit Your Profile">
													<img src="<?php echo ($make_visible == 1) ? $misceObjs->gen_srcAttr($subdir, $src="_userprofileimages/{$profilePic}") : $misceObjs->gen_srcAttr($subdir, $src="_images/user_icon_BGcolor.png"); ?>" />
													<p>Edit your Profile</p>
												</a>
											</li>
										</ul>
								<?php
									}
								?>
							</li>
							<li>
								<a href="<?php echo $misceObjs->basic_url("contact.php?page_name=contact", $custom_path=false); ?>" class="interact" title="Personally find us">Contact us &nbsp; <span style="color:#fff;">|</span></a>
							</li>
							<li>
								<?php
									if(!empty($session->username)){
										echo "<a href=\"".$_SERVER['PHP_SELF']."?{$curr_page}&logout\">Logout</a>";
									}else{
								?>
										<a href="#" class="interact" title="Already a member?">Log in</a>
										<ul class="login">
											<li>
												<form method="post" action="<?php $_SERVER['PHP_SELF']."?{$curr_page}" ?>">
													<input type="text" name="username_OR_email" id="username_OR_email" placeholder="Username or Email" />
													<input type="password" name="password" id="password" placeholder="Password" />
													<input type="submit" name="submit_login" value="Log in" />
													<a href="#">Password forgotten?</a>
												</form>
											</li>
										</ul>
								<?php
									}
								?>
                    </li>
                </ul></td></tr>
                <tr><td>
                    <form action="<?php echo $misceObjs->basic_url("index.php", $custom_path=false); ?>" class="form-wrapper">
                        <span id="searchfeild">
                        <input type="text" placeholder="Search here..." required>
                        </span>
                        <span id="searchBTN">
                        <input type="submit" class="sb-search-submit" value="Search">
                        <input type="submit" class="sb-search-submit_main" value="">
                        <span class="BTNleftarrow"></span>
                        <span class="sb-icon-search"></span>
                        </span>
                    </form>
                </td></tr></table>
            </nav>
        </header>



