// JavaScript Document

var box_value = "";


$(document).ready(function(){
	$(window).scroll(function(){
							  
		if($(this).scrollTop()>500){
			$('.scrollToTop').fadeIn(1000);
		}else{
			$('.scrollToTop').fadeOut(1000);
		}
		
	});
		
	$('.scrollToTop').click(function(){
		//$('html, body').scrollTop(0);
		$('html, body').animate({scrollTop: 0}, 2000);
		return false;
	});
});



/*	*** SHOW LESS OR MORE COMMENTS ***	*/
/*$(function(){
	var show_lessORmore_value = $('#show_lessORmore_counter').val().length;
	//var show_lessORmore_value = $('#searchEngine_results').text();
	var show_lessORmore = 0;
		show_lessORmore_value = show_lessORmore;
	
	$('.show_less').hide();
	$('.show_less').click(function(){
		if(!show_lessORmore <= 0){
			show_lessORmore = show_lessORmore-1;
		}else{
			$('.show_less').hide();
		}
		get_allcomments(show_lessORmore);
		//alert("Show more.");
		return false;
	});
	$('.show_more').click(function(){
		if(show_lessORmore_value >= 0){
			show_lessORmore = show_lessORmore+1;
		}
		$('.show_less').show();
		get_allcomments(show_lessORmore);
		//alert("Show more.");
		return false;
	});
	
});
function get_allcomments(show_lessORmore){
	
	$.post('../includes/show_comments.php', { show_lessORmore: show_lessORmore, action: 'show_allComments' }, function(data){
		if(data == ""){
			$('.show_more').hide();
		}else{
			$('.show_more').show();
			$(".all_comments").html(data);
		}
	});
	
}*/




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



$(window).load(function(){
	if($('#notAuser').text() != ""){
		//$('html, body').animate({scrollTop: $('#notAuser').offset().top - 5}, 1000);
		$('html, body').animate({scrollTop: $('#notAuser').offset().top - 65}, 1000);
	}else if($('#postAfter_login').text() != ""){
		//$('html, body').animate({scrollTop: $('#postAfter_login').offset().top - 300}, 1000);
		$('html, body').animate({scrollTop: $('#postAfter_login').offset().top - 75}, 1000);
	}
});



$(window).load(function(){
	if(document.title == "Edit Profile"){
		$('.login').hide();
	}
});



$(window).load(function(){
	var lessORmore_comments = getLast_URL()["comment_set"];
	//var page_name = getPage_name();
	if(lessORmore_comments){
		window.location = "#sect_2";
		//window.location = page_name + ".php#sect_2";
	}
});
function getLast_URL(){
	// Empty array
	var vars = [], hash;
	// First: get the url separator
	// second: look for a '?'question mark in the url
	// Third: find any text that comes after
	// Fourth: keep going until you find '&'ampersand and split each time
	var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
	// Count the number of pieces
	for(var i=0; i<hashes.length; i++){
		// Get each piece and split where you find '='equal sign to get
		// a key and a value
		hash = hashes[i].split('=');
		// Push the key into the array
		vars.push(hash[0]);
		// Assign the value to its corresponding key in the array
		// to make an associative array
		vars[hash[0]] = hash[1];
    }
    return vars;
}



$(function(){
	var page_name = getPage_name();
	if(page_name){
		$('#mainNav ul li a.' + page_name + ', #scrollNav ul li a.' + page_name).addClass('current');
		$('#mainNav ul li h3.' + page_name + ', #scrollNav ul li h3.' + page_name).addClass('current');
		
		$('#mainNav ul li a.current, #mainNav ul li a.current:active, #mainNav ul li h3.current').css( { backgroundColor: '#915a0b', color: '#fff' } );
		$('#scrollNav ul li a.current, #scrollNav ul li a.current:active, #scrollNav ul li h3.current').css( { backgroundColor: '#915a0b', color: '#fff' } );
		
		$('#mainNav ul li a.current:hover, #mainNav ul li h3.current:hover').css( { background: '#915a0b', cursor: 'default' } );
		$('#scrollNav ul li a.current:hover, #scrollNav ul li h3.current:hover').css( { background: '#915a0b', cursor: 'default' } );
	}else{
		//$('#show_pageName').text("More work..");
	}
});
function getPage_name(){
	/*var vars = Array();
	var hashes = window.location.href.slice(window.location.href.lastIndexOf('/') + 1).split('php');
	for(var i=0; i<hashes.length; i++){
		hash = hashes[i].split('.');
		vars.push(hash[0]);
		vars[hash[0]];
    }
    return vars;*/
	var after_forwardSlash = window.location.href.lastIndexOf("/")+1;
	var before_period = window.location.href.lastIndexOf(".");
	var thisMenuName = window.location.href.substring(after_forwardSlash, before_period);
	return thisMenuName;
}





/* $(function(){
	$('p.comment_id').hide();
	$('p.user_id').hide();
	$('a.likes').click(function(){
		var c_id = $(this).closest('span').find('p.comment_id').text();
		var u_id = $(this).closest('span').find('p.user_id').text();
		
		$(this).toggleClass('likes_color');
		$.post('../../includes/likes_processor.php', { comment_id: c_id, user_id: u_id }, function(data){
			// $('#main_content article.right_pane div.content div.handle_requests').html(data);
		});
		// alert(c_id + ' ' + u_id);
		return false;
	});
}); */
$(function(){
	
	$('p.comment_id').hide();
	$('p.user_id').hide();
	setInterval(function(){
		$('span.likes_container').each(function(index){
			var c_id			= $(this).find('p.comment_id').text();
			var each_comment	= $(this);
			var u_id			= $(this).find('p.user_id').text();

			$.post('../includes/likes_processor.php', { comment_id: c_id, action: 'return' }, function(data){
				// each_comment.find('p.num_of_likes').text(data);
				var suffix = (data != 1 ? "s" : "");
				each_comment.find('p.num_of_likes').html('<p class="like_num">' + data +'</p>');
				each_comment.find('p.num_of_likes p').after('<p class="like_word">like'+suffix+'</p>');
			});
			
			$.post('../includes/likes_processor.php', { comment_id: c_id, user_id: u_id, action: 'commentLikded_byUser' }, function(data){
				if(data == 1){
					// each_comment.find('p.likes').addClass('likes_color');
					each_comment.find('p.likes_icon').css('backgroundImage', 'url(_images/like.png)');
				}else{
					// each_comment.find('p.likes').removeClass('likes_color');
					each_comment.find('p.likes_icon').css('backgroundImage', 'url(_images/like_border.png)');
				}
			});
		});
	}, 500);
	
});
function comment_like(c_id, u_id){
	$.post('../includes/likes_processor.php', { comment_id: c_id, user_id: u_id, action: 'like' }, function(data){
		// $('').html(data);
		// alert(data);
	});
	// return false;
}




/* EDIT PROFILE PIC PAGE, EDIT & DELETE CHECKBOXES */
$(function(){

	$('span.optional').each(function(){
		var checkbox = $('div#custom_checkbox').html();
		var box = $(this).find('input[type=text], input[type=email], input[type=tel], textarea');
		var box_placeH = box.attr('placeholder');
		var default_txt = box.attr('alt');
		if(box_placeH == ""){
			box.attr('placeholder', default_txt);
		}
		
		$(this).hover(
			function(){
				var check_exist = $(this).find('div.group_checkbox').length;
				// Only show when there's info
				if(box_placeH == ""){
				}else{
					// Check if a checkbox is already existing.
					if($(this).find('input:checked').val()){
						// Do nothing
					}else{
						$(this).prepend(checkbox);
					}
					window.box_value = box_placeH;
				}
				
				$(this).find('input[id=change]').change(function(){
					var wrapper = $(this).closest('span.optional');
					var this_field = wrapper.find('input[type=text], input[type=email], input[type=tel], textarea');
					var sibling_checkbox = wrapper.find('label.checkbox_container:first');
					
					// $(this).is(":checked");
					// Do this when checked
					if($(this).prop("checked")){
						this_field.val(box_placeH).focus();
						sibling_checkbox.css('display', 'none');
					// Do this when unchecked
					}else{
						this_field.val('');
						sibling_checkbox.css('display', 'block');
					}
				});
				
				
				$(this).find('input[id=delete]').change(function(){
					var wrapper = $(this).closest('span.optional');
					var txt_box = wrapper.find('input[type=text], input[type=email], input[type=tel], textarea');
					var sibling_checkbox = wrapper.find('label.checkbox_container:nth-child(2)');
					// Do this when checked
					if($(this).prop("checked")){
						sibling_checkbox.css('display', 'none');
						txt_box.attr('placeholder', default_txt);
						wrapper.find('input[type=hidden]').val('1');
					// Do this when unchecked
					}else{
						sibling_checkbox.css('display', 'block');
						txt_box.attr('placeholder', window.box_value);
						wrapper.find('input[type=hidden]').val('0');
					}
				});
			},
			function(){
				// Don't remove if the user clicked a checkbox
				if($(this).find('input:checked').val()){
					// Do nothing
				}else{
					$(this).find('div.group_checkbox').remove();
				}
			}
		);
	});
	
});