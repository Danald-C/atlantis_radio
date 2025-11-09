// JavaScript Document



$(function(){
	/* $('article.content section.sub_content:nth-child(4n+4)').after('<div class=\"clear\"></div>'); */
});

// APPLY A CLASS ACCORDING TO THE NUMBER OF SUB CONTENTS
$(function(){
	$('article.content div.subCont_group').each(function(index){
		var each_subCont = $(this).find('.sub_content');
		var numOf_subCont = $(this).find('.sub_content').length;
		
		var this_class = "one";
		if(numOf_subCont == 6){
			this_class = "six";
		}else if(numOf_subCont == 5){
			this_class = "five";
		}else if(numOf_subCont == 4){
			this_class = "four";
		}else if(numOf_subCont == 3){
			this_class = "three";
		}else if(numOf_subCont == 2){
			this_class = "two";
		}else{
			this_class;
		}
		// each_subCont.removeClass(this_class);
		each_subCont.addClass(this_class);
	});
});



// APPLY A CLASS FOR ALL TEXTBOXES WITH MISSING CORRESPONDING IMAGES
$(function(){
	$('article.content div.subCont_group .sub_content').each(function(){
		var img_div = $(this).find('div.info_img');
		var info_div = $(this).find('div.info');
		
		var apply_to_subNum = info_div.closest('div.subCont_group').find('.sub_content').length;
		
		// When the number of subcontents are equal to this
		if(apply_to_subNum == 6){
			// An image does not exist? then stretch the container of the text
			if(img_div.size() == 0){
				// info_div.css( {height: '300px'} );
				info_div.addClass('infoMinus_img');
			}else{
				// info_div.css( {height: '100px'} );
				info_div.addClass('infoPlus_img');
			}
			
		}else if(apply_to_subNum == 5){
			// The closest div is serving all numbers & has little/no style rules
			// so apply this style only when the above number is true.
			info_div.closest('div.subCont_group').css( {background: '#fff', marginBottom: '50px', padding: '10px', border: '1px solid #ccc'} );
			if(img_div.size() == 0){
				// info_div.css( {height: '200px'} );
				info_div.addClass('infoMinus_img');
			}else{
				// info_div.css( {height: '100px'} );
				info_div.addClass('infoPlus_img');
			}
			
		}else if(apply_to_subNum == 4){
			if(img_div.size() == 0){
				// info_div.css( {width: '99%'} );
				info_div.addClass('infoMinus_img');
			}else{
				// info_div.css( {width: '48.8%'} );
				info_div.addClass('infoPlus_img');
			}
			
		}else if(apply_to_subNum == 3){
			// An image does not exist? then stretch the container of the text
			if(img_div.size() == 0){
				// info_div.css( {height: '300px'} );
				info_div.addClass('infoMinus_img');
			}else{
				// info_div.css( {height: '100px'} );
				info_div.addClass('infoPlus_img');
			}
			
		}else if(apply_to_subNum == 2){
			if(img_div.size() == 0){
				// info_div.css( {width: '99%'} );
				info_div.addClass('infoMinus_img');
			}else{
				// info_div.css( {width: '48.8%'} );
				info_div.addClass('infoPlus_img');
			}
			
		}else{
			if(img_div.size() == 0){
				// info_div.css( {width: '99%'} );
				info_div.addClass('infoMinus_img');
			}else{
				// info_div.css( {width: '48.8%'} );
				info_div.addClass('infoPlus_img');
			}
		}
	});
	
	
	$('article.content div.subCont_group a.sub_content').hover(function(){
		// $(this).css('textDecoration', 'underline');
	});
});