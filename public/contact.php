<?php
	require_once("../includes/all_includes.php");
	
	$misceObjs->set_title("Contact");
?>

<?php
	require_once("_layouts/header.php");
	//include_layout_template('header.php');
?>

<?php 
	//require_once("_layouts/navigation.php");
	include_layout_template('navigation.php');
?>


<article class="contact_content">
    <section>
		<div id="address">
			<h2>To find us or get in touch.</h2>
			<p>
				North Ridge<br />
				Accra Ghana<br />
				Opposite Sunny fm<br />
				+233 302 661 322<br />
				+233 544 757 754<br />
			</p>
			<span><?php echo output_message($message); ?></span>
		</div>
        <form action="contact.php" method="post">
            <input type="text" name="contact_name" placeholder="Your name..." />
            <input type="email" name="contact_email" placeholder="me@example.com..."/>
            <textarea name="contact_message" rows="5" cols="15" placeholder="Your message here.."></textarea>
            <input type="submit" name="contact_Submit" value="Send Message" />
    	</form>
	</section>
</article>



<?php
	//require_once("_layouts/footer.php");
	include_layout_template('footer.php');
?>