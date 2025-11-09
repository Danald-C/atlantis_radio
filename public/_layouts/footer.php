    
    <article id="footer">
    
        <section class="sect_1">
            <h3>Atlantis<br /> Radio</h3>
            <p>Your Adult Alternative Station.</p>
        </section>
        
        <section class="sect_2">
        </section>
        
        <section class="sect_3"><b>Lorem ipsum dolor</b> sit amet consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</section>
        
        <section class="sect_4">
            <a href="#">
                <!--<img src="_images/icon_facebook.png" />-->
                <span>follow us.</span>
            </a>
            <a href="#">
                <!--<img src="_images/icon_twitter.png" />-->
                <span>tweet @ us.</span>
            </a>
        </section>
        
    </article>
    
    
    <article id="copy_right">
        <section>Copy Right&copy; Atlantis Radio <?php echo date("Y", time()); ?>. All Rights Reserved.&reg;</section>
    </article>
    
    
    <script>
    
        // Assigning current window size to this variable
        var ScreenSize = 'desktop';
        
        
        // Call the appropriate function depending on the
		// current document width
        $(function(){
                   
            // Grab the documents current width into the variable
            var screenWidth = document.body.clientWidth;
			
            if(screenWidth < 480){
                mobileWidth();
            }
            
            if(screenWidth > 480 && screenWidth < 769){
                tabletWidth();
            }
            
            if(screenWidth > 768){
                desktopWidth();
            }
            
        });
    
    
        // Call the appropriate function when resizing is happening.
        $(window).resize(function(){
                                  
            // Grab the documents current width into the variable
            var screenWidth = document.body.clientWidth;
            
            // If resizing goes below 480
			// and ScreenSize'variable' isn't mobile
            if( screenWidth < 480 && (ScreenSize == 'tablet' || ScreenSize == 'desktop') ){
                // call this function
                mobileWidth();
            }
            
            // If resizing goes between 480 & 769
			// and ScreenSize isn't tablet
            if( screenWidth > 480 && screenWidth < 769 && (ScreenSize == 'mobile' || ScreenSize == 'desktop') ){
                // call this function
                tabletWidth();
            }
            
            // If resizing goes beyond 769
			// and ScreenSize'variable' isn't desktop
            if( screenWidth > 768 && (ScreenSize == 'mobile' || ScreenSize == 'tablet') ){
                // call this function
                desktopWidth();
            }
            
        });
    
    
    
        function mobileWidth(){
			
			$('.randomInfo_vert').css('display', 'none');
            
			$('#scrollNav, article#Banner, div.slider_panels').css( {display: 'none'} );
            
            ScreenSize = "mobile";
            
        }
        
        
        function tabletWidth(){
		
			$('.randomInfo_vert').css('display', 'none');
			
			$('.slider_panel').each(function(){
				var tablet_size = $(this).find('img.slider_panel_photo').attr('data-tip-source');
				$(this).find('img.slider_panel_photo').attr( {src: tablet_size} );
			});
			
            
            $(function(){
                $(window).scroll(function(){
                    if($(this).scrollTop()>200){
                        //$('#mainNav').addClass('scroll');
                        $('#scrollNav').fadeIn(200);
                    }else{
                        //$('#mainNav').removeClass('scroll');
                        $('#scrollNav').fadeOut(100);
                    }
                });
            });
            
            ScreenSize = "tablet";
            
        }
        
        
        function desktopWidth(){
			
            $(function(){
                $(window).scroll(function(){
                    if($(this).scrollTop()>200){
                        //$('#mainNav').addClass('scroll');
                        $('#scrollNav').fadeIn(200);
                    }else{
                        //$('#mainNav').removeClass('scroll');
                        $('#scrollNav').fadeOut(100);
                    }
                });
            });
        
            ScreenSize = "desktop";
            
        }
    </script>
    
    </body>
</html>
<?php ob_end_flush(); ?>