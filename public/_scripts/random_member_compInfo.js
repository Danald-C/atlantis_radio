// JavaScript Document

// Random Info
var play_RIBox_1 = true;
var play_RItimePassed_1 = 0;
var play_RItimeTo_change_1 = 10;
var play_RIBox_2 = true;
var play_RItimePassed_2 = 0;
var play_RItimeTo_change_2 = 10;
var play_RIBox_3 = true;
var play_RItimePassed_3 = 0;
var play_RItimeTo_change_3 = 10;
var box_1_id;
var box_2_id;
var box_3_id;

/* RANDOMIZATION OF ASIDE INFORMATION */
$(function(){
	setInterval(on_mouseOver(), 500);
	setInterval("random_info_1()", 1000);
	setInterval("random_info_2()", 1000);
	setInterval("random_info_3()", 1000);
	setInterval("animate_height()", 500);
});
function random_info_1(){
	if(window.play_RItimePassed_1 == window.play_RItimeTo_change_1){
		window.play_RItimePassed_1 = 0;
	}
	if(window.play_RIBox_1 == false){
		window.play_RItimePassed_1 = window.play_RItimePassed_1;
	}else{
		window.play_RItimePassed_1 += 1;
	}
	
	if(window.play_RItimePassed_1 == window.play_RItimeTo_change_1){
		$.post('../includes/process_random_compInfo.php', {shuffle: 'info_1'}).done(function(data){
			// console.log(data);
			if(data.formal_infoID == window.box_2_id || data.formal_infoID == window.box_3_id){
				window.play_RItimePassed_1 = window.play_RItimeTo_change_1;
			}else if(data.company == "" && data.country == "" && data.website == "" && data.email == "" && data.phone == ""  && data.description == ""){
				window.play_RItimePassed_1 = window.play_RItimeTo_change_1;
			}else{
				$('aside.randomInfo_vert nav.info_box:nth-child(2) li:nth-child(1)').fadeOut(function(){
					$(this).html(data.company).fadeIn();
				});
				$('aside.randomInfo_horiz nav.info_box:nth-child(2) li:nth-child(1)').fadeOut(function(){
					$(this).html('<span>'+data.company+'</span>').fadeIn();
				});
				
				$('aside.randomInfo_vert nav.info_box:nth-child(2) li:nth-child(2)').fadeOut(function(){
					$(this).html(data.country).fadeIn();
				});
				$('aside.randomInfo_horiz nav.info_box:nth-child(2) li:nth-child(2)').fadeOut(function(){
					$(this).html('<span>'+data.country+'</span>').fadeIn();
				});

				$('aside.randomInfo_vert nav.info_box:nth-child(2) li:nth-child(3) a, aside.randomInfo_horiz nav.info_box:nth-child(2) li:nth-child(3) a').fadeOut(function(){
					$(this).html(data.website).attr('href', 'http://'+data.website).fadeIn();
				});
				
				$('aside.randomInfo_vert nav.info_box:nth-child(2) li:nth-child(4)').fadeOut(function(){
					$(this).html(data.email).fadeIn();
				});
				$('aside.randomInfo_horiz nav.info_box:nth-child(2) li:nth-child(4)').fadeOut(function(){
					$(this).html('<span>'+data.email+'</span>').fadeIn();
				});
				
				$('aside.randomInfo_vert nav.info_box:nth-child(2) li:nth-child(5)').fadeOut(function(){
					$(this).html(data.phone).fadeIn();
				});
				$('aside.randomInfo_horiz nav.info_box:nth-child(2) li:nth-child(5)').fadeOut(function(){
					$(this).html('<span>'+data.phone+'</span>').fadeIn();
				});
				
				$('aside.randomInfo_vert nav.info_box:nth-child(2), aside.randomInfo_horiz nav.info_box:nth-child(2)').attr('desc', data.description);
				
				
				if(data.pic == ""){
					$('aside.randomInfo_vert nav.info_box:nth-child(2)').attr('pic', '');
					$('aside.randomInfo_horiz nav.info_box:nth-child(2)').css('backgroundImage', '');
				}else{
					$('aside.randomInfo_vert nav.info_box:nth-child(2)').attr('pic', data.pic);
					$('aside.randomInfo_horiz nav.info_box:nth-child(2)').css('backgroundImage', 'url(_images/pages/aside_membersInfo/'+data.pic+')');
				}
			}
			// window.box_1_id = data.id_1;
			window.box_1_id = data.formal_infoID;
		});
	}
	// var each_infoBox = $('aside#page2_aside nav.info_box:nth-child(2) ul').height();
	// $('aside#page2_aside nav.info_box:nth-child(2)').animate( {'height': each_infoBox} );
}
function random_info_2(){
	if(window.play_RItimePassed_2 == window.play_RItimeTo_change_2){
		window.play_RItimePassed_2 = 0;
	}
	if(window.play_RIBox_2 == false){
		window.play_RItimePassed_2 = window.play_RItimePassed_2;
	}else{
		window.play_RItimePassed_2 += 1;
	}
	
	if(window.play_RItimePassed_2 == window.play_RItimeTo_change_2){
		$.post('../includes/process_random_compInfo.php', {shuffle: 'info_2'}).done(function(data){
			// Either of them must not be the same as the other
			if(data.formal_infoID == window.box_1_id || data.formal_infoID == window.box_3_id){
				window.play_RItimePassed_2 = window.play_RItimeTo_change_2;
			}else if(data.company == "" && data.country == "" && data.website == "" && data.email == "" && data.phone == ""  && data.description == ""){
				window.play_RItimePassed_1 = window.play_RItimeTo_change_1;
			}else{
				$('aside.randomInfo_vert nav.info_box:nth-child(3) li:nth-child(1)').fadeOut(function(){
					$(this).html(data.company).fadeIn();
				});
				$('aside.randomInfo_horiz nav.info_box:nth-child(3) li:nth-child(1)').fadeOut(function(){
					$(this).html('<span>'+data.company+'</span>').fadeIn();
				});
				
				$('aside.randomInfo_vert nav.info_box:nth-child(3) li:nth-child(2)').fadeOut(function(){
					$(this).html(data.country).fadeIn();
				});
				$('aside.randomInfo_horiz nav.info_box:nth-child(3) li:nth-child(2)').fadeOut(function(){
					$(this).html('<span>'+data.country+'</span>').fadeIn();
				});

				$('aside.randomInfo_vert nav.info_box:nth-child(3) li:nth-child(3) a, aside.randomInfo_horiz nav.info_box:nth-child(3) li:nth-child(3) a').fadeOut(function(){
					$(this).html(data.website).attr('href', 'http://'+data.website).fadeIn();
				});
				
				$('aside.randomInfo_vert nav.info_box:nth-child(3) li:nth-child(4)').fadeOut(function(){
					$(this).html(data.email).fadeIn();
				});
				$('aside.randomInfo_horiz nav.info_box:nth-child(3) li:nth-child(4)').fadeOut(function(){
					$(this).html('<span>'+data.email+'</span>').fadeIn();
				});
				
				$('aside.randomInfo_vert nav.info_box:nth-child(3) li:nth-child(5)').fadeOut(function(){
					$(this).html(data.phone).fadeIn();
				});
				$('aside.randomInfo_horiz nav.info_box:nth-child(3) li:nth-child(5)').fadeOut(function(){
					$(this).html('<span>'+data.phone+'</span>').fadeIn();
				});
				
				$('aside.randomInfo_vert nav.info_box:nth-child(3), aside.randomInfo_horiz nav.info_box:nth-child(3)').attr('desc', data.description);
				
				if(data.pic == ""){
					$('aside.randomInfo_vert nav.info_box:nth-child(3)').attr('pic', '');
					$('aside.randomInfo_horiz nav.info_box:nth-child(3)').css('backgroundImage', '');
				}else{
					$('aside.randomInfo_vert nav.info_box:nth-child(3)').attr('pic', data.pic);
					$('aside.randomInfo_horiz nav.info_box:nth-child(3)').css('backgroundImage', 'url(_images/pages/aside_membersInfo/'+data.pic+')');
				}
			}
			window.box_2_id = data.formal_infoID;
		});
	}
}
function random_info_3(){
	if(window.play_RItimePassed_3 == window.play_RItimeTo_change_3){
		window.play_RItimePassed_3 = 0;
	}
	if(window.play_RIBox_3 == false){
		window.play_RItimePassed_3 = window.play_RItimePassed_3;
	}else{
		window.play_RItimePassed_3 += 1;
	}
	
	if(window.play_RItimePassed_3 == window.play_RItimeTo_change_3){
		$.post('../includes/process_random_compInfo.php', {shuffle: 'info_3'}).done(function(data){
			// Either of them must not be the same as the other
			if(data.formal_infoID == window.box_1_id || data.formal_infoID == window.box_2_id){
				window.play_RItimePassed_3 = window.play_RItimeTo_change_3;
			}else if(data.company == "" && data.country == "" && data.website == "" && data.email == "" && data.phone == ""  && data.description == ""){
				window.play_RItimePassed_1 = window.play_RItimeTo_change_1;
			}else{
				$('aside.randomInfo_vert nav.info_box:nth-child(4) li:nth-child(1)').fadeOut(function(){
					$(this).html(data.company).fadeIn();
				});
				$('aside.randomInfo_horiz nav.info_box:nth-child(4) li:nth-child(1)').fadeOut(function(){
					$(this).html('<span>'+data.company+'</span>').fadeIn();
				});
				
				$('aside.randomInfo_vert nav.info_box:nth-child(4) li:nth-child(2)').fadeOut(function(){
					$(this).html(data.country).fadeIn();
				});
				$('aside.randomInfo_horiz nav.info_box:nth-child(4) li:nth-child(2)').fadeOut(function(){
					$(this).html('<span>'+data.country+'</span>').fadeIn();
				});

				$('aside.randomInfo_vert nav.info_box:nth-child(4) li:nth-child(3) a, aside.randomInfo_horiz nav.info_box:nth-child(4) li:nth-child(3) a').fadeOut(function(){
					$(this).html(data.website).attr('href', 'http://'+data.website).fadeIn();
				});
				
				$('aside.randomInfo_vert nav.info_box:nth-child(4) li:nth-child(4)').fadeOut(function(){
					$(this).html(data.email).fadeIn();
				});
				$('aside.randomInfo_horiz nav.info_box:nth-child(4) li:nth-child(4)').fadeOut(function(){
					$(this).html('<span>'+data.email+'</span>').fadeIn();
				});
				
				$('aside.randomInfo_vert nav.info_box:nth-child(4) li:nth-child(5)').fadeOut(function(){
					$(this).html(data.phone).fadeIn();
				});
				$('aside.randomInfo_horiz nav.info_box:nth-child(4) li:nth-child(5)').fadeOut(function(){
					$(this).html('<span>'+data.phone+'</span>').fadeIn();
				});
				
				$('aside.randomInfo_vert nav.info_box:nth-child(4), aside.randomInfo_horiz nav.info_box:nth-child(4)').attr('desc', data.description);
				
				if(data.pic == ""){
					$('aside.randomInfo_vert nav.info_box:nth-child(4)').attr('pic', '');
					$('aside.randomInfo_horiz nav.info_box:nth-child(4)').css('backgroundImage', '');
				}else{
					$('aside.randomInfo_vert nav.info_box:nth-child(4)').attr('pic', data.pic);
					$('aside.randomInfo_horiz nav.info_box:nth-child(4)').css('backgroundImage', 'url(_images/pages/aside_membersInfo/'+data.pic+')');
				}
			}
			window.box_3_id = data.formal_infoID;
		});
	}
}
function on_mouseOver(){
	$('aside.randomInfo_horiz nav.info_box').each(function(){
		var picture = $(this).attr('pic');
		$(this).css('backgroundImage', 'url(_images/pages/aside_membersInfo/'+picture+')');
	});
	$('aside.randomInfo_vert nav.info_box, aside.randomInfo_horiz nav.info_box').each(function(e){
		$(this).hover(
			function(){
				var description = $(this).attr('desc');
				var picture = $(this).attr('pic');
				var vertical_desc_cont = $('aside.randomInfo_vert div.randomInfo_desc');
				var vertical_desc = $('aside.randomInfo_vert div.randomInfo_desc span');
				var horizontal_desc = $('aside.randomInfo_horiz div.randomInfo_desc');
				var curr_pos = $(this).position();
				
				// Or replace stop() fadeIn() with css property 'display', 'none'
				if(description == "" && picture == ""){
					vertical_desc_cont.css('display', 'none');
					horizontal_desc.css('display', 'none');
				}else if(description == "" && picture !== ""){
					// vertical_desc_cont.empty().css( {height: '100px', backgroundImage: 'url(_images/pages/aside_membersInfo/'+picture+')', backgroundSize: '100% 100%', padding: '10px'} ).stop().fadeIn();
					vertical_desc_cont.css( {backgroundImage: 'url(_images/pages/aside_membersInfo/'+picture+')', backgroundSize: '100% 130px', height: '130px', padding: '0 10px'} ).stop().fadeIn();
					vertical_desc.empty();
				}else if(description !== "" && picture == ""){
					// vertical_desc_cont.empty().html(description).css( {height: 'auto', padding: '10px', backgroundImage: ''} ).stop().fadeIn();
					vertical_desc_cont.css( {backgroundImage: '', height: 'auto', padding: '10px'} ).stop().fadeIn();
					vertical_desc.empty().html(description).css( {height: 'auto'} );
					horizontal_desc.empty().html(description).stop().fadeIn();
				}else{
					// vertical_desc_cont.empty().html(description).css( {height: 'auto', backgroundImage: 'url(_images/pages/aside_membersInfo/'+picture+')', backgroundSize: '100% 50%', padding: '90px 10px 10px 10px'} ).stop().fadeIn();
					vertical_desc_cont.css( {backgroundImage: 'url(_images/pages/aside_membersInfo/'+picture+')', backgroundSize: '100% 130px', height: 'auto', padding: '140px 10px 10px 10px'} ).stop().fadeIn();
					vertical_desc.empty().html(description).css( {height: 'auto'} );
					horizontal_desc.empty().html(description).stop().fadeIn();
				}
				
				vertical_desc_cont.css('top', curr_pos.top);
				horizontal_desc.css('left', Math.ceil(curr_pos.left)+250);
				// $('aside.randomInfo_vert div.randomInfo_desc').animate( {'top': curr_pos.top} );
				
				if(e == 0){
					window.play_RIBox_1 = false;
				}else if(e == 1){
					window.play_RIBox_2 = false;
				}else{
					window.play_RIBox_3 = false;
				}
			},
			function(){
				$('aside.randomInfo_vert div.randomInfo_desc, aside.randomInfo_horiz div.randomInfo_desc').stop().fadeOut();
				// $('aside.randomInfo_vert div.randomInfo_desc, aside.randomInfo_horiz div.randomInfo_desc').css('display', 'none');
				
				if(e == 0){
					window.play_RIBox_1 = true;
				}else if(e == 1){
					window.play_RIBox_2 = true;
				}else{
					window.play_RIBox_3 = true;
				}
			}
		);
	});
}
function animate_height(){
	$('aside.randomInfo_vert nav.info_box, aside.randomInfo_horiz nav.info_box').each(function(){
		var new_height = $(this).find('ul').height();
		$(this).animate( {'height': new_height} );
	});
}