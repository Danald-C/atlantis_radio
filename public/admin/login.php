		<?php
			require_once("../../includes/all_includes.php");
		
			if($session->is_adminLogged_in()){ redirect_to("index.php"); }
		?>
        
        <?php
        	if(isset($_POST['adminlogin_submit'])){
				$username = trim($_POST['admin_Uname']);
				$password = trim($_POST['admin_pass']);
				
				$found_admin = admin_Users::authenticate($username, $password);
				
				if($found_admin){
					if($found_admin->suspend == 1){
						$session->message("Sorry, this account has been suspended.");
						redirect_to($_SERVER['PHP_SELF']);
					}else{
						$session->admin_login($found_admin);
						//$profilePic_found = $user_found->user_profilePic();
						//$session->profile_pic($profilePic_found);
						$session->message("Log in was successful.");
						
						log_file('Login', "{$found_admin->username} logged in.");
						(!empty($multiple_values)) ? $session->logout_values(): false;
						redirect_to("index.php?success&default_page");
						// $max_time = ini_get('max_execution_time');
						// header("Refresh: {$max_time}; URL=index.php?success&default_page");
						
						//header("Refresh: 3; URL=http://localhost/churchofpentecost/adminenglishservicepage.php?adminsess=".$adminsession);
					}
					
				}else{
					
					(!empty($multiple_values)) ? $session->logout_values(): false;
					$session->message("Incorrect login details.");
					
					$multiple_values = array();
					$multiple_values[0] = $_POST['admin_Uname'];
					$multiple_values[1] = $_POST['admin_pass'];
					$session->multiple_values($multiple_values);
					redirect_to($_SERVER['PHP_SELF']);
				}
				
			}else{
				$username = "";
				$password = "";
			}
		?>
        
		<?php
			require_once("../_layouts/admin_header.php");
			// include_layout_template('admin_header.php');
		?>
		
		<section id="container">
        	<article>
                <div class="left_div"></div>
                <div class="admin_Login">
                    <h4>Enter your username and password.</h4>
                    <form method="post" action="<?php $_SERVER['PHP_SELF']; ?>">
                        <input type="text" name="admin_Uname" placeholder="Username" value="<?php echo (!empty($multiple_values)) ? $multiple_values[0] : ""; ?>" autocomplete="off" required autofocus />
                        <input type="password" name="admin_pass" class="required" placeholder="Password" value="<?php echo (!empty($multiple_values)) ? $multiple_values[1] : ""; ?>" />
                        <input type="submit" name="adminlogin_submit" value="Log in" />
                    </form>
                    <span class="incorrect"><?php echo @output_message($message); ?></span>
                </div>
			</article>
			<?php
				if(isset($_POST['adminlogin_submit'])){ ?>
					<div id='preloader'>
						 <div id='block_1' class='facebook_block'></div>
						 <div id='block_2' class='facebook_block'></div>
						 <div id='block_3' class='facebook_block'></div>
					</div>
			<?	}
			?>
		</section>
		
		
<?php
	//require_once("_layouts/footer.php");
	include_layout_template('admin_footer.php');
?>
<?php if(isset($database)){ $database->close_connection(); } ?>