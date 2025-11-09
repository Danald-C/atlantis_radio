<?php
	require_once("all_includes.php");
?>
<?php

function showComments(){	
	global $database;	
	global $session;
	$comments = new Comments();
	//$comment_profilePic = new Photographs();
	$replies = new replies();
	
	global $pagination;
	global $page;
	global $listNumbers;
	global $scrollTo_setOf_list;
	
	
	// 1. the current page number ($current_page)
	$page = !empty($_GET['page']) ? (int)$_GET['page'] : 1;
	//$setOfcomments = $show_lessORmore_link;
	
	// 2. records per page ($per_page)
	$per_page = 4;
	
	// 3. total record count ($total_count)
	//	&&&&&&	SELECT ALL FROM TABLE WHERE VISIBLE = 1	&&&&&&&&
	$total_count = $comments->count_all_3($this_table="comment");
	
	// 4. Show number list
	$listNumbers = false;
	
	$scrollTo_setOf_list = "sect_3";
	
	$pagination = new Paginate($page, $per_page, $total_count);
	
	$returned_comments = $comments->get_allComments($per_page, $pagination->offset(), $public=true); ?>
		
	
            
	<script type="text/javascript">
		var objects = new Array();
	</script>
<?php
	while($all_comments = $database->get_selectedResults($returned_comments)):
		$user = htmlspecialchars($all_comments['username']);
		//$email = htmlspecialchars($all_comments['email']);
		//$user_Pimage = htmlspecialchars($all_comments['file_name']);
		$visible = htmlspecialchars($all_comments['visible']);
		
		$comment = htmlspecialchars($all_comments['comment']);
		$date = $all_comments['date'];

		//*******************************//
		// Current date
		@$curr_date = new DateTime(date());
		// Existing date
		$existing_date = new DateTime($date);
		// Subtract existing from current date
		$difference = $curr_date->diff($existing_date);
		//*******************************//
	 
		// From users table
		//$comments->usersid = $all_comments['id'];
		$comments->user_id = $all_comments['userID'];
		
		// From comments table
		$comments->comment_id = $all_comments['c_id'];
		//$comments::$comment_id = $all_comments['c_id'];
		
		
		// Get the profile picture of every comment's member only if they exist
		$comment_profilePic = Photographs::find_by_id($all_comments['userID'], $field_name="users_id");
		//$comment_profilePic->find_by_id($all_comments['userID'], $field_name="users_id");
	
?>
<ul>
	<li class="profile_pic">
		<?php if( @$comment_profilePic->visible == 1 && !empty($comment_profilePic->file_name) ){ ?>
		<img src="_userprofileimages/<?php echo $comment_profilePic->file_name; ?>" style="height:40px; width:45px;" />
		<?	}else{ ?>
		<img src="../public/_images/user_icon.png" style="height:40px; width:45px;" />
		<?	}	?>
    </li>
    
    
    <li class="group_commentANDreply">
    	<article class="username">
    		<span><?php echo $user; ?></span>
			<span class="likes_container">
				<p class="comment_id"><?php echo @$comments->comment_id; ?></p>
				<p class="user_id"><?php echo @$session->user_id; ?></p>
				<p class="num_of_likes"></p>
				<?php
					//echo $likes;
				?>
				<?php
					if($session->is_logged_in()){
				?>
						<p class="likes likes_icon" onClick="return comment_like(<?php echo $comments->comment_id; ?>, <?php echo $session->user_id; ?>)"></p>
				<?php
					}
				?>
			</span>
        </article>
        <article class="date_posted">
        	<span style="font-style: italic; font-size: .8em;">posted this:</span>&nbsp;
            <?php numbering_date($existing_date, $date, $difference); ?>
        </article>
        
        <!-- *********Comments message********* -->
        <article class="comment">
        	<h4><?php echo $comment; ?></h4>
            
            <!--************	REPLIES	************-->
            <!--**********************************-->
			<?php
            	$comments_replies = $replies->get_allReplies($comments->comment_id, $public=true);
			?>
            
            <ul>
      <?php while($all_replies = $database->get_selectedResults($comments_replies)):
                $all_Replies_reply = $all_replies['reply'];
                $all_Replies_Gid = $all_replies['guest_id'];
                $all_Replies_Uid = htmlspecialchars($all_replies['userID']);
                $all_Replies_Uname = htmlspecialchars($all_replies['username']);
                //$all_Replies_Uprofile = htmlspecialchars($all_replies['file_name']);
                $all_Replies_visible = htmlspecialchars($all_replies['visible']);
				
				// Get the profile picture of every reply's member only if they exist
				$reply_ProfilePic = Photographs::find_by_id($all_Replies_Gid, $field_name="users_id");
            ?>
                <li>
                    <div>
						<?php
                            if( @$reply_ProfilePic->visible == 1 && !empty($reply_ProfilePic->file_name) ){
                        ?>
                                <img src="_userprofileimages/<?php echo $reply_ProfilePic->file_name; ?>" style="height:25px; width:30px;" />
                        <?php
                            }else{
                        ?>
                                <img src="../public/_images/user_icon.png" style="height:25px; width:30px;" />
                        <?php	}	?>
                        <strong><?php echo $all_Replies_Uname; ?></strong>
                    </div>
                    <div class="reply">
						<?php echo $all_replies['reply']; ?>
                    </div>
                </li>
            <?php endwhile; ?>
            </ul>
            <!--**********************************-->
            <!--**********************************-->
            
			<script type="text/javascript">
                var item = new Object();
                item.itemName = '<?php echo json_encode($comments->comment_id); ?>'
                objects.push(item);
            </script>
            <form action="<?php echo $_SERVER['PHP_SELF']."?page={$page}"; ?>" method="post">
            	<?php
                	echo (!$session->is_logged_in()) ? "" : "<a href=\"#\" class=\"reply_link\">Reply..</a>";
				?>
                <input type="text" name="reply_message" class="reply_box" placeholder="Type here..." style="display: none;" />
                <input type="submit" name="post_reply" value="Post" style="display: none;" />
                <input type="hidden" name="replyTo_commentID" class="comment_id" value="<?php echo $comments->comment_id; ?>" />
            </form>
            
        </article>
	</li>
</ul>
<?php	endwhile;	?>

<script typ="text/javascript">
	/*$('.group_commentANDreply').on('click', function(){
		selected_comment($(this).find('.reply_box').toggle());
		return false;
	});*/
	$('.reply_link').on('click', function(){
		selected_comment($(this).nextAll().toggle());
		$(this).nextAll().attr('autofocus', 'autofocus');
		return false;
	});
	function selected_comment(reply_link){
		for(var i=0; i<objects.length; i++){
			if(objects[i].itemName == reply_link){
				//$(this).toggle();
			}
		}
	}
</script>
<?php } ?>