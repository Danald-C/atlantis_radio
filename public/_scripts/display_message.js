// JavaScript Document

var play_messageBox = true;
var play_timePassed = 0;
var play_timeTo_slideUp = 5;

$(document).ready(function(){
	
	var message = $('div.message_box').html();
	// When no message has been sent yet empty spaces exists in the element.
	// Trim those spaces & find values. If no values found or values equals empty
	if($.trim(message) == ""){
		// alert("Empty element.");
	}else{
		setInterval(delay_messageBox, 1000);
	}
	// Found on header.php right after div.message_box
	$('div.show_timer').html(window.play_timePassed);
	
});
function delay_messageBox(){
	
	var message		= $('div.message_box');
	
	var get_loginSuccess	= $('div.message_box').find('div').hasClass('login_success');
	var get_loginFailed		= $('div.message_box').find('div').hasClass('login_failed');
	var get_commentPosted	= $('div.message_box').find('div').hasClass('comment_posted');
	var get_replySuccess	= $('div.message_box').find('div').hasClass('reply_success');
	var get_replyFailed		= $('div.message_box').find('div').hasClass('reply_failed');
	var get_signup_success		= $('div.message_box').find('div').hasClass('signup_success');
	
	if(window.play_timePassed == window.play_timeTo_slideUp){
		window.play_timePassed = 0;
	}else{
		if(window.play_timePassed != 0 && window.play_messageBox == false){
			window.play_timePassed = window.play_timePassed;
		}else{
			window.play_timePassed += 1;
			
			if(document.title == "Edit Profile" || document.title == "Sign Up"){
				// Show nothing.
			}else{
				if(get_loginSuccess){
					no_hover(message);
				}else if(get_loginFailed){
					on_hover(message);
				}else if(get_commentPosted){
					no_hover(message);
				}else if(get_replySuccess){
					no_hover(message);
				}else if(get_replyFailed){
					on_hover(message);
				}else if(get_commentPosted){
					no_hover(message);
				}else if(get_signup_success){
					no_hover(message);
				}
			}
		}
	}
	$('div.show_timer').html(window.play_timePassed);
}
function no_hover(message_box){
	message_box.slideDown().delay(2000).slideUp(
		function(){
			// $(this).removeClass('message_box');
			$(this).hide();
			$(this).empty();
		}
	);
}
function on_hover(message_box){
	message_box.slideDown(
		function(){
			if(window.play_messageBox == true && window.play_timePassed == 5){
				$(this).slideUp(function(){
					// $(this).removeClass('message_box');
					$(this).hide();
					$(this).empty();
				});
			}
		}
	).hover(
		function(){
			window.play_messageBox = false;
		},
		function(){
			window.play_messageBox = true;
		}
	);
}