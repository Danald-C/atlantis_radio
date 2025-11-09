<?php
	require_once("../includes/all_includes.php");
	
	$misceObjs->set_title("Sign Up");
?>

<?php if ($session->is_logged_in()) { redirect_to("index.php"); } ?>

<?php 
	if(isset($_POST['signup_Submit'])){
		
		//$user = new Users();
		
		// initialize an array to hold our errors
		$error = array();
	
		// perform validations on the form data
		$required_fields = array('signup_firstname', 'signup_othername', 'signup_username', 'signup_password', 'signup_email');
		$errors = array_merge($error, check_required_fields($required_fields, $_POST));

		
		$signup_firstname = $database->escape_value($_POST['signup_firstname']);
		$signup_othername = $database->escape_value($_POST['signup_othername']);
		$signup_username = $database->escape_value($_POST['signup_username']);
		$signup_companyName = $database->escape_value($_POST['signup_companyName']);
		$signup_website = $_POST['signup_website'];
		$signup_Country = $database->escape_value($_POST['signup_Country']);
		$signup_Tel = $_POST['signup_Tel'];
		$signup_password_1 = $_POST['signup_password'];
		$signup_password_2 = sha1($signup_password_1);
		$signup_email = $_POST['signup_email'];

		
		if(empty($errors)) {
			//$message = "No field was left empty.";
			$signup_userExist = Users::authenticate($signup_username, $signup_password_2, $email=false, $active=false);
			$new_user = new Users();
			$new_formal_info = new formalInfo();
			
			if($signup_userExist){
				$session->message("<p class=\"user_already_exist\">Hello {$signup_userExist->username}, you seem to already have an account with us.<br />You may complete this with different details or login from the top.</p>");
				redirect_to("signup.php");
			}else{
				$new_user->username = $signup_username;
				$new_user->password = $signup_password_2;
				$new_user->email = $signup_email;
				$date = time();
				//$mysql_datetime = strftime("%Y-%m-%d %H:%M:%S", $dt);
				$mysql_date = strftime("%Y-%m-%d", $date);
				$new_user->dom = $mysql_date;
				$new_user->visible = 1;
				if($new_user->create()){
					$new_formal_info->users_id = $new_user::$new_id;
					
					(!empty($signup_firstname)) ? $new_formal_info->first_name=$signup_firstname : "" ;
					(!empty($signup_othername)) ? $new_formal_info->other_names=$signup_othername : "" ;
					(!empty($signup_companyName)) ? $new_formal_info->company=$signup_companyName : "" ;
					(!empty($signup_website)) ? $new_formal_info->website=$signup_website : "" ;
					(!empty($signup_Country)) ? $new_formal_info->country=$signup_Country : "" ;
					(!empty($signup_Tel)) ? $new_formal_info->phone=$signup_Tel : "" ;
					if($new_formal_info->create()){
						$session->message("<div class=\"signup_success\">You new account has been created successfully.</div>");
						redirect_to("index.php");
					}else{
						$session->message("<p class=\"required_fields\">Caution:<br />This process was not complete. Please <a href=\"contact.php\">report</a> this now.</p>");
						redirect_to("signup.php");
					}
				}
			}
		}else{
			$required_fields = "Caution:<br />";
			
			if (count($errors) == 1) {
				$required_fields .= "1 important field was left empty.";
				//$session->message("Caution:<br />1 important field was left empty.");
				//redirect_to("signup.php");
			} else {
				$required_fields .= count($errors) . " important fields were left empty.";
				//$count_errors = count($error);
				//$session->message("Caution:<br />{$count_errors}  important fields were left empty.");
				//redirect_to("signup.php");
			}
		}
	}
?>

<?php
	require_once("_layouts/header.php");
	//include_layout_template('header.php');
?>

<?php
	//require_once("_layouts/navigation.php");
	include_layout_template('navigation.php');
?>

<article class="signup_content">
	<section>
        <h4>Enter your sign up details.</h4>
        <?php if(!empty($required_fields)){ ?>
        <span class="required_fields"><?php echo output_message(@$required_fields); display_errors($errors); ?></span>
        <?php }else{ ?>
            <span><?php echo output_message($message); ?></span>
        <?php } ?>
        <script>
            /*$(function(){
                var important = $('form').find($('.important'));
                $('form').submit(function(event){
                    important.each(function(){
                        var this_field = $(this).val();
                        if(this_field == ""){
                            $(this).css('border', 'solid 1px red');
                            event.preventDefault();
                        }
                        $(this).keyup(function(){
                            $(this).css('border', '');
                        });
                    });
                });
            });*/
            $(function(){
                var important = $('form').find($('.important'));
                var error_box = $('.required_fields').text();
                if(error_box != ""){
                    important.each(function(){
                        var this_field = $(this).val();
                        if(this_field == ""){
                            empty_fields($(this));
                        }
                    });
                }
                function empty_fields(thisField){
                    thisField.css('border', 'solid 1px red');
                    thisField.keyup(function(){
                        $(this).css('border', '');
                    });
                }
            });
        </script>
        <form action="signup.php" method="post">
        <?php //echo "<h2>".date("y-m-d H:i:s")."</h2>"; ?>
            <fieldset>
                <legend>Personal Info</legend>
                <input type="text" class="important" name="signup_firstname" placeholder="Firstname..." value="<?php echo (!empty($signup_firstname)) ? $signup_firstname : ""; ?>" autofocus />
                <input type="text" class="important" name="signup_othername" value="<?php echo (!empty($signup_othername)) ? $signup_othername : ""; ?>" placeholder="Other names..."/>
                <input type="text" class="important" name="signup_username" value="<?php echo (!empty($signup_username)) ? $signup_username : ""; ?>" placeholder="Username..." />
                <input type="password" class="important" name="signup_password" value="<?php echo (!empty($signup_password_1)) ? $signup_password_1 : ""; ?>" placeholder="password..." autocomplete="off" />
            </fieldset>
            
            <fieldset>
                <legend>Professional Info</legend>
                <input type="text" name="signup_companyName" value="<?php echo (!empty($signup_website)) ? $signup_website : ""; ?>" placeholder="Your company's name..." />
                <input type="text" name="signup_website" value="<?php echo (!empty($signup_website)) ? $signup_website : ""; ?>" placeholder="www.yourcompany.com" />
            </fieldset>
            
            <fieldset>
                <legend>Other Info</legend>
                <input type="text" name="signup_Country" value="<?php echo (!empty($signup_Country)) ? $signup_Country : ""; ?>" placeholder="Country..." />
                <input type="tel" name="signup_Tel" value="<?php echo (!empty($signup_Tel)) ? $signup_Tel : ""; ?>" placeholder="Phone number" />
                <input type="email" class="important" name="signup_email" value="<?php echo (!empty($signup_email)) ? $signup_email : ""; ?>" placeholder="me@example.com..."  autocomplete="off" />
            </fieldset>
            
            <label for="signup_Checkbox" title="Please check this box in order to complete the signup process." style="cursor:pointer; margin:0; display:block; padding:0;">
            <p style="color:#000; font-weight:bold; margin:0; padding:0;">
            I agree<input type="checkbox" name="signup_Checkbox" id="signup_Checkbox" class="signup_Checkbox" onClick="signup_Checked()"  required/>
            </p>
            <i>to the terms and conditions of this entity. See <a href="#" title="See Terms & Agreement."><b>terms</b></a></i>
            </label>
            <div id="signupBTN_Container" style="display:none;">
                <input type="submit" name="signup_Submit" class="signup_Submit" value="Sign up" />
            </div>
        </form>
        <script type="text/javascript">
            function signup_Checked(){
               var CheckboxID = "signup_Checkbox";
               var SubmitButtonContainerID = "signupBTN_Container";
               if( document.getElementById(CheckboxID).checked ) { document.getElementById(SubmitButtonContainerID).style.display = "block"; }
               else { document.getElementById(SubmitButtonContainerID).style.display = "none"; }
            }
            signup_Checked();
        </script>
	</section>
</article>


<?php
	//require_once("_layouts/footer.php");
	include_layout_template('footer.php');
?>