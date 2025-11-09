<article id="comment">
	<section class="sect_1"  id="sect_1">
    	<h2>Leave your comments here.</h2>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
			<?php
				$floating_username = "<input type=\"hidden\" name=\"username_OR_email\" id=\"username_OR_email\" value=\"";
				@$floating_username .= (!empty($multiple_values) ? $multiple_values[3] : $session->username); 
				$floating_username .= "\" />";
				
				// Comment box
				$commentBox_AND_submitBtn = "<textarea name=\"comment\" rows=\"5\" cols=\"15\" placeholder=\"Your comments here..\"></textarea><br />";
				// Submit button
				$commentBox_AND_submitBtn .= "<input type=\"submit\" name=\"submit_postComment\" value=\"Post your comment\" />";
				
				// Whenever there's an active user, we need both variables above
				if($session->is_logged_in()){
					echo $floating_username;
					echo $commentBox_AND_submitBtn;
				
				// But when multiple values array isn't empty then we need only floating username
				}elseif(!empty($multiple_values)){
					echo $floating_username;
					
				// Otherwise show them all
				}else{
			?>
					 Already a member?<br /><br />
					<input type="text" name="username_OR_email" placeholder="Username.." required /><br />
					<input type="text" name="email" title="email" placeholder="me@example.com.." required /><br />
			<?php
					echo $commentBox_AND_submitBtn;
				}
			?>
		
			<?php
				if(isset($_GET['notAuser'])){
			?>
					<div class="notAuser">
						It seems you're not a member yet!<a href="signup.php" id="notAuser">Sign up</a>
					</div>
				
			<?php
				}elseif(isset($_GET['postAfter_login'])){
					// Restore comment into session & post them after user verification
					$session->multiple_values($multiple_values);
					echo $floating_username;
			?>
					<!-- Password field & submit button -->
					<span id="postAfter_login"><?php echo @$multiple_values[4]; ?></span>
					<!-- <a href="#">Password forgotten?</a> -->
			<?php
				}
			?>
        </form>
    </section>
    <section class="sect_2" id="sect_2" style="text-align: right; padding-right: 7%;">
        <?php
			// NUMBER OF COMMENTS IN THE DATABASE
			echo Comments::count_all_1();
		?>
    </section>
	<section class="all_comments sect_3" id="sect_3">
        <?php
			//require_once("../includes/show_comments_new.php");
			echo showComments();
		?>
	</section>
	<?php
		if(Comments::count_all_3($this_table="comment") > 4){
	?>
		<section id="sect_4">
			<?php
				echo lessORmore();
				//require_once("../logs/moreORless_comments.php");
			?>
			<div class="clear"></div>
		</section>
	<?php
		
		}
		// echo Comments::count_all_3($this_table="comment");
	?>
</article>