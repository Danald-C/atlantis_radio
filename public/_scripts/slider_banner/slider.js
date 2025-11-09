// JavaScript Document


var currentPanel = 1;
var totalPanels = 0;
var autoPlay = true;
var timePassed = 0;
var timeToChange = 5;

var get_firstSlide;
var get_first_tabSlide;
var get_firstCaption;

var substitute_slide;
var substitute_tabslide;
var substitute_caption;

var storePrev_slideNum;
	
function autoAdvance(){
	
	// If timePassed grows to be equal to timeToChange
	if(window.timePassed == window.timeToChange){
		// reset timePassed to 0
		window.timePassed = 0;
		
		// If the currentPanel number is equal
		// to totalPanels'all panels number'
		if(window.currentPanel == window.totalPanels){
			// reset currentPanel back to 0
			currentPanel = 0;
		}
		
		if(window.storePrev_slideNum+1 == window.currentPanel){
			window.storePrev_slideNum = "";
		}
		
		// autoPlay is set to true
		if(autoPlay == true){
			// Automatic click
			// get the number of the current item & add 1 to it
			$('div.slider_thumbnails a.thumbnail:nth-child('+(window.currentPanel+1)+')').trigger('click');
		}
	}else{
		// Take the current value & add 1 to it
		window.timePassed += 1;
	}
}




$(function(){
		   
	//var numOf_img = $('.slider_panel').length;
	var numOf_img = $('.slider_panel').size();
	// Get random number & add 1
	var rand_num = Math.floor(Math.random() * numOf_img)+1;
	
	// Save first slide's original photo
	window.get_firstSlide = $('.slider_panel:first img.slider_panel_photo').attr('src');
	window.get_first_tabSlide = $('.slider_panel:first img.slider_panel_photo').attr('data-tip-source');
	// Save first slide's original caption
	window.get_firstCaption = $('.slider_panel:first div.slider_panel_caption').html();
	
	
	// Save substitute slide's original photo
	window.substitute_slide = $('.slider_panel:nth-child('+rand_num+') img.slider_panel_photo').attr('src');
	window.substitute_tabslide = $('.slider_panel:nth-child('+rand_num+') img.slider_panel_photo').attr('data-tip-source');
	// Save substitute slide's original caption
	window.substitute_caption = $('.slider_panel:nth-child('+rand_num+') div.slider_panel_caption').html();
	
	
	// Apply substitute slide's original photo to first slide
	$('.slider_panel:first img.slider_panel_photo').removeAttr('src');
	$('.slider_panel:first img.slider_panel_photo').attr( {src: window.substitute_slide} );
	$('.slider_panel:first img.slider_panel_photo').removeAttr('data-tip-source');
	$('.slider_panel:first img.slider_panel_photo').attr( {'data-tip-source': window.substitute_tabslide} );
	
	
	// Apply first slide's original photo to substitute slide
	$('.slider_panel:nth-child('+rand_num+') img.slider_panel_photo').removeAttr('src');
	$('.slider_panel:nth-child('+rand_num+') img.slider_panel_photo').attr( {src: window.get_firstSlide} );
	$('.slider_panel:nth-child('+rand_num+') img.slider_panel_photo').removeAttr('data-tip-source');
	$('.slider_panel:nth-child('+rand_num+') img.slider_panel_photo').attr( {'data-tip-source': window.get_first_tabSlide} );
	
	
	// Apply substitute slider's original caption to first slide's caption
	$('.slider_panel:first div.slider_panel_caption').html(window.substitute_caption);
	// Apply first slider's original caption to substitute slide's caption
	$('.slider_panel:nth-child('+rand_num+') div.slider_panel_caption').html(window.get_firstCaption);
	
});


$(function() {
		   
	setInterval(autoAdvance, 1000);
	
	$('article#Banner').hover(
		// Mouse Over
		function(){
			window.autoPlay = false;
			$(this).removeClass('autoplay');
			window.storePrev_slideNum = window.currentPanel;
		},
		// Mouse Out
		function(){
			window.autoPlay = true;
			window.timePassed = 0;
			$(this).addClass('autoplay');
		}
	);
	
	
	// GENERATE SLIDER THUMBNAILS DEPENDING ON NUMBER OF IMAGES
	$(".slider_panel").each(function(index){
		$('article section#caption_container div.slider_thumbnails').append('<a class="thumbnail"></a>');
		// Add 1 to the current panel
		// because index begins from 0
		window.totalPanels = index + 1;
	});
	
	
	// ALWAYS WHEN THERE'S A CLICK
	$('section#caption_container div.slider_thumbnails a.thumbnail').click(function(){
		
		$('div.slider_thumbnails a.thumbnail').removeClass('selected');
		$(this).addClass('selected');
		
		var navClicked = $(this).index();
		// Get caption with index equal to navClicked
		var newCaption = $('.slider_panel_caption').get(navClicked);
		
		// The initial index of navClicked is always 0
		// so always add 1
		window.currentPanel = navClicked + 1;
		
		
		// Get previous slide
		var get_prevImg = $('.slider_panel:nth-child('+navClicked+') img.slider_panel_photo');
		// Get next slide
		var get_currImg = $('.slider_panel:nth-child('+window.currentPanel+') img.slider_panel_photo');
		
		
		if(navClicked == 0){
			// Force the previous slide to be the last image
			get_prevImg = $('.slider_panel:last img.slider_panel_photo');
			// Force the current slide to be the first image
			get_currImg = $('.slider_panel:first img.slider_panel_photo');
		}
		
		
		/*	****************************************************	*/
		/*	****************************************************	*/
		// The current slide's index is below the next slide-click
		// with 2 or more slides between.
		// And the current slide's index is immediately the next slide-click
		// with no slides between.
		if((window.storePrev_slideNum != "" && window.storePrev_slideNum+1 < window.currentPanel) || window.storePrev_slideNum != "" && window.storePrev_slideNum-1 > window.currentPanel){
			get_prevImg = $('.slider_panel:nth-child('+window.storePrev_slideNum+') img.slider_panel_photo');
			window.storePrev_slideNum = window.currentPanel;
			
		// The current slide's index is immediately the next slide-click
		// with no slides between.
		}else if(window.storePrev_slideNum != "" && window.storePrev_slideNum-1 == window.currentPanel){
			get_prevImg = $('.slider_panel:nth-child('+window.storePrev_slideNum+') img.slider_panel_photo');
			window.storePrev_slideNum = window.currentPanel;
		
		// Default.
		}else{
			window.storePrev_slideNum = window.currentPanel;
		}
		/*	****************************************************	*/
		/*	****************************************************	*/
		
		
		// Prepare previous slide
		$('.slider_photos').html('<img class="slider_photo" style="" src="'+get_prevImg.attr('src')+'" alt="'+get_prevImg.attr('alt')+'" />');
		// Prepare next slide
		$('.slider_photos').append('<img class="slider_photo" style="" src="'+get_currImg.attr('src')+'" alt="'+get_currImg.attr('alt')+'" />');
		
		// Only 2 slides are children of .slider_photos
		// prev & next
		/*Previous*/ var prevSlide = $('.slider_photos img:first');
		/*Next*/ var currSlide = $('.slider_photos img:last');
	
		
		prevSlide.addClass('prev_slide');
		currSlide.css({ opacity: 0.0 }).addClass('curr_slide').animate({ opacity: 1.0 }, 1000);
		// alert(get_currImg.attr('src'));
		
		// Prepare the caption for desktop & tablet sizes
		if($('.slider_container').width() < 800){
			/* bottom: '-115px' */
			$('.caption_content').animate( { bottom: '-425px' }, 500, function(){
				var newHTML = $(newCaption).html();
				$('.caption_content').html(newHTML);
				setCaption();
			} );
		}else{
			$('.caption_content').slideUp("slow", function(){
				var newHTML = $(newCaption).html();
				$('.caption_content').html(newHTML);
				setCaption();
			});
		}
																					
	});
		   
	// Preload
	/* $('.slider_panels img').imgpreload(function(){
		initializeSlider();
	}); */
	initializeSlider();
	
});


// WHEN THE PAGE FIRST LOADS DO THIS
function initializeSlider(){
	
	$('article section#caption_container .caption_content').html(
		$('.slider_panel:first .slider_panel_caption').html()
	);
	
	var get_img = $('.slider_panel:nth-child('+window.currentPanel+') img.slider_panel_photo');
	// alert(get_img.attr('src'));
	// var get_img = $('.slider_panel:nth-child(1) img.slider_panel_photo');
	$('.slider_photos').html('<img class="slider_photo" style="" src="'+get_img.attr('src')+'" alt="'+get_img.attr('alt')+'" />');
	
	$('.slider_thumbnails a.thumbnail:first').addClass('selected');
	$('.slider_photos').fadeIn("slow");
	setCaption();
	
}


function setCaption(){
	
	var slider_contHeight = $('.slider_container').height();
	var caption_contHeight = $('.caption_container').height();
	// var newCaptionHeight = slider_contHeight - captionHeight - 270;
	var newCaptionHeight = slider_contHeight - caption_contHeight - 600;
	
	// Prepare the caption for desktop & tablet sizes
	if($('.slider_container').width() < 800){
		$('.caption_content').delay(500).animate( { bottom: newCaptionHeight }, "slow" );
	}else{
		$('.caption_content').slideDown("slow");
	}
	
}