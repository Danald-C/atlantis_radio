// JavaScript Document


var commentORreply_memberID = "";
var commentORreply_section = "";
var commentORreply_this_radioVal = "";
var reply_visibility = "";



// APPLIES ONLY TO THE ALL COMMENTS OR REPLIES
var all_commentORreply_memberID = "";
var all_commentORreply_section = "";
var all_commentORreply_this_radioVal = "";
var all_reply_visibility = "";





/*	***	THIS BLOCK OF CODE MUST ALWAYS REMAIN AT THE TOP	***	*/
/*	************************************************************	*/
$(function(){
	$('.output').addClass('correct');
	$('.correct').css({ opacity: 0.0 }).animate( { opacity: 1.0 }, 1000)
	$('.correct').delay(4000).css({ opacity: 1.0 }).animate( { opacity: 0.0 }, 1000, function(){ $('.output').removeClass('correct'); });
});
/*	************************************************************	*/
/*	************************************************************	*/





$(document).ready(function(){
	$(function(){
		$('input').each(function(){
			if($(this).hasClass('required')){
				$(this).after('<span class="astericks">*</span>');
				$('.astericks').css( {fontStyle: 'italic', color: 'red', marginLeft: '10px'} );
			}
		});
	});
});




$(function(){
	$('div.additionalOpts_to_subConts').each(function(){
		$(this).find('h3 input[type=radio]:checked').closest('h3').find('span.overlay').slideUp("slow");
	});
	$('div.additionalOpts_to_subConts h3 input[type=radio]').click(function(){
		$(this).closest('div.additionalOpts_to_subConts').find('span.overlay').slideDown("slow");
		$(this).closest('h3').find('span.overlay').slideUp("slow");
	});
});





// This applies to clearing of texts in the textarea on the admin page
$(function(){
	$('a.admin_clearText').click(function(){
		$(this).closest('span').find('textarea').empty().attr('placeholder', 'Empty...');
		$(this).hide();
		//alert("I'm right over here!");
		return false;
	});
	
	$('.admin_clearCaption').click(function(){
		$(this).closest('form').find('input[type=text]').val('');
		$(this).hide();
		return false;
	});
});





$(document).ready(function(){
	var actionPerformer_div = $('article.right_pane div.content div.handle_requests').innerHeight();
	if(actionPerformer_div > "405"){
		$('article.right_pane div.content div.handle_requests').css( {overflow: 'auto'} ).animate({ height: '405px' }, 500);
	}
});





$(function(){
	$('nav').has('li').find('.has_submenu').addClass('indicator');
});




$(function(){
	$('a.confirm').click(function(){
		var message = $(this).attr('alt');
		var proceed = confirm(message);
		if(proceed){
			return true;
		}else{
			return false;
		}
	});
});





// LIVE MEMBERS SEARCH IN THE MEMBERS PAGE
$(function(){
	
	$('#member_search').keyup(function(){
		var member = $(this).val(), by_this = $('#main_content article.right_pane div.content ul.members input[type=radio]:checked').val();
		if(member != ''){
			$.post('../../includes/admin_members_load.php', { member_search: member, by_usernameORfirstname: by_this }, function(data){
				$('#main_content article.right_pane div.content div.handle_requests').html(data);
			});
		}else{
			/* $.get('../../includes/admin_members_load.php', function(data){
				$('#main_content article.right_pane div.content div.handle_requests').html(data);
			}); */
		}
	});
	
});
// LIVE COMMENTS SEARCH IN THE MEMBERS PAGE
$(function(){
	
	//	STORE SOME VARIABLES TO USE.
	var get_memberID = $('.comments').attr('id'), commentORreply = $('.comments').attr('title'), init_value = $('div.content span.comments input[type=radio]:checked').val();
	window.commentORreply_memberID = get_memberID;
	window.commentORreply_section = commentORreply;
	window.commentORreply_this_radioVal = init_value;
	//	%%%%%%%%%%%%%%%%%%%%%%%%%%%
	
	// Disable the search field
	disable_thisField(window.commentORreply_this_radioVal);
	
	// Set the initial state
	if(window.commentORreply_this_radioVal == "comment_by_visibility"){
		comment_request( {commentORreply: window.commentORreply_section, by_dateORvisibility: window.commentORreply_this_radioVal, this_id: window.commentORreply_memberID} );
	}
	
	
	$('div.content span.comments input[type=radio]').change(function(){
		
		var radio_value = $(this).val();
		
		disable_thisField(radio_value);
		
		// Set value for keyup() method
		window.commentORreply_this_radioVal = radio_value;
		
		var values = {commentORreply: window.commentORreply_section, by_dateORvisibility: window.commentORreply_this_radioVal, this_id: window.commentORreply_memberID};
		
		comment_request(values);
	});
	
	$('#comment_search').keyup(function(){
		var commentORreply_search = $(this).val();
		
		var values = {commentORreply: window.commentORreply_section, comment_search: commentORreply_search, by_dateORvisibility: window.commentORreply_this_radioVal, this_id: window.commentORreply_memberID};
		//if(window.commentORreply_this_radioVal == "by_date"){
			comment_request(values);
		//}
		
	});
	
});

function disable_thisField(value){

	if(value == "comment_by_visibility"){
		//$('#comment_search').hide();
		$('#comment_search').attr('disabled', 'disabled');
	}else{
		//$('#comment_search').show();
		$('#comment_search').removeAttr('disabled');
	}
	
}

function comment_request(request_vars){
	
	$.get('../../includes/admin_members_commentsORreplies_load.php', request_vars, function(data){
		$('div.content div.handle_requests section#commentsANDreplies').html(data);
	});
	
}


// LIVE REPLIES SEARCH IN THE MEMBERS PAGE
$(function(){

	//	STORE SOME VARIABLES TO USE.
	var get_memberID = $('.comments').attr('id'), commentORreply = $('.comments').attr('title');
	if(commentORreply == "replies"){
		window.commentORreply_memberID = get_memberID;
		window.commentORreply_section = commentORreply;
	}
	//	%%%%%%%%%%%%%%%%%%%%%%%%%%%
	
	
	
	// Hide one checkbox & leave just one
	var hide_this = $('div.content span.comments input#no_date');
	hide_this.hide();
	// Hide the label for #no_date
	hide_this.closest('.no_date').hide();
	// Disable the search field box
	$('#reply_search').attr('disabled', 'disabled');	
	
	// checkboxes don't checked state. Add a value attribute to set
	// the checked state.
	var attribute = $('div.content span.comments input#reply_by_visibility').attr('value', 'checked');
	window.reply_visibility = attribute;
	
	// Get the checked checkbox
	var checkbox_state = $('div.content span.comments input[type=checkbox]:checked');
	
	// Set the initial state
	if(checkbox_state.val()){
		//checkbox_state.attr('value', window.reply_visibility);
		checkbox_state.removeAttr('value');
		
		reply_request( {by_dateORvisibility: checkbox_state.attr('name'), this_id: window.commentORreply_memberID, commentORreply: window.commentORreply_section} );
		
	}
	
	
	$('div.content span.comments input#reply_by_visibility').change(function(){
		
		var this_value = $(this).attr('name');
		//var this_value = ($(this).val() == "on" ? $(this).attr('name') : false);
		
		// Get the checked version & perform this action on it
		if($(this).attr('value')){
			$(this).removeAttr('value');
			
			var requests_1 = {by_dateORvisibility: this_value, this_id: window.commentORreply_memberID, commentORreply: window.commentORreply_section};
			
			reply_request(requests_1);
			
		// Get the unchecked version & perform an action on it
		}else{
			$(this).attr('value', window.reply_visibility);
			
			var requests_2 = {by_dateORvisibility: "by_all", this_id: window.commentORreply_memberID, commentORreply: window.commentORreply_section};
			
			reply_request(requests_2);
		}
	});
	
});

function reply_request(requests){
	
	$.get('../../includes/admin_members_commentsORreplies_load.php', requests, function(data){
		$('div.content div.handle_requests section#commentsANDreplies').html(data);
	});

}









// LIVE ALL COMMENTS SEARCH IN THE MEMBERS PAGE
$(function(){
	
	//	STORE SOME VARIABLES TO USE.
	var /*get_memberID = $('.all_comments').attr('id'), */commentORreply = $('.all_comments').attr('title'), init_value = $('div.content span.all_comments input[type=radio]:checked').val();
	//window.member_id = get_memberID;
	window.all_commentORreply_section = commentORreply;
	window.all_commentORreply_this_radioVal = init_value;
	//	%%%%%%%%%%%%%%%%%%%%%%%%%%%
	//alert(commentORreply);
	
	
	all_cORr_disable_thisField(window.all_commentORreply_this_radioVal);
	
	// Set the initial state
	if(window.all_commentORreply_this_radioVal == "allComments_by_visibility"){
		allComments_request( {commentORreply: window.all_commentORreply_section, by_dateORvisibility: window.all_commentORreply_this_radioVal} );
	}
	
	
	$('div.content span.all_comments input[type=radio]').change(function(){
		
		var radio_value = $(this).val();
		
		all_cORr_disable_thisField(radio_value);
		
		// Set value for keyup() method
		window.all_commentORreply_this_radioVal = radio_value;
		
		var values = {commentORreply: window.all_commentORreply_section, by_dateORvisibility: window.all_commentORreply_this_radioVal};
		
		allComments_request(values);
		
	});
	
	$('#all_comment_search').keyup(function(){
											
		var commentORreply_search = $(this).val();
		
		var values = {commentORreply: window.all_commentORreply_section, comment_search: commentORreply_search, by_dateORvisibility: window.all_commentORreply_this_radioVal};
		
		//if(window.this_radioVal == "by_date"){
			allComments_request(values);
		//}
		
	});
	
});

function all_cORr_disable_thisField(value){

	if(value == "allComments_by_visibility"){
		//$('#comment_search').hide();
		$('#all_comment_search').attr('disabled', 'disabled');
	}else{
		//$('#comment_search').show();
		$('#all_comment_search').removeAttr('disabled');
	}
	
}

function allComments_request(request_vars){
	
	$.get('../../includes/admin_members_ALL_commentsORreplies_load.php', request_vars, function(data){
		$('div.content div.handle_requests section#all_commentsANDreplies').html(data);
	});
	
}


// LIVE ALL REPLIES SEARCH IN THE MEMBERS PAGE
$(function(){
	
	//	STORE SOME VARIABLES TO USE.
	var /*get_memberID = $('.all_comments').attr('id'), */commentORreply = $('.all_comments').attr('title');
	if(commentORreply == "replies"){
		//window.member_id = get_memberID;
		window.all_commentORreply_section = commentORreply;
	}
	//	%%%%%%%%%%%%%%%%%%%%%%%%%%%
	
	// Hide one checkbox & leave just one
	var hide_this = $('div.content span.all_comments input#all_no_date');
	hide_this.hide();
	// Hide the label for #no_date
	hide_this.closest('.all_no_date').hide();
	// Disable the search field box
	$('#allReply_search').attr('disabled', 'disabled');
	
	// checkboxes don't have checked state. Add a value attribute to set
	// the checked state.
	var attribute = $('div.content span.all_comments input#allReplies_by_visibility').attr('value', 'checked');
	window.all_reply_visibility = attribute;
	
	// Get the checked checkbox
	var checkbox_state = $('div.content span.all_comments input[type=checkbox]:checked');
	// Set the initial state
	if(checkbox_state.val()){
		//checkbox_state.attr('value', window.reply_visibility);
		checkbox_state.removeAttr('value');
		
		allReply_request( {by_dateORvisibility: checkbox_state.attr('name'), commentORreply: window.all_commentORreply_section} );
		
	}
	
	$('div.content span.all_comments input#allReplies_by_visibility').change(function(){
		
		var this_value = $(this).attr('name');
		//var this_value = ($(this).val() == "on" ? $(this).attr('name') : false);
		
		// Get the checked version & perform this action on it
		if($(this).attr('value')){
			$(this).removeAttr('value');
			
			var requests_1 = {by_dateORvisibility: this_value, commentORreply: window.all_commentORreply_section};
			
			allReply_request(requests_1);
			
		// Get the unchecked version & perform an action on it
		}else{
			$(this).attr('value', window.reply_visibility);
			
			var requests_2 = {by_dateORvisibility: "by_all", commentORreply: window.all_commentORreply_section};
			
			allReply_request(requests_2);
		}
		
	});
	
});

function allReply_request(requests){
	
	$.get('../../includes/admin_members_ALL_commentsORreplies_load.php', requests, function(data){
		$('div.content div.handle_requests section#all_commentsANDreplies').html(data);
	});

}



function printDiv(div_id, footer){
	var printHeader = "<h1>Atlantis Radio</h1>";
	var printContents = document.getElementById(div_id).innerHTML;
	var printFooter = document.getElementById(footer).innerHTML;
	var originalContents = document.body.innerHTML;

	document.body.innerHTML = printHeader+printContents+printFooter;
	window.print();
	document.body.innerHTML = originalContents
}
// Print the whole window
/* function myFunction(){
	window.print();
	return false;
} */
