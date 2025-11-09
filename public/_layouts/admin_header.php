<?php ob_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" type="image/png" href="../_images/atl_logo.png">
        
        <!--********Put this in a function to interchange it********-->
        <!--<title>Welcome to 87.9 fm</title>
        -->
        <title>
            Admin
        </title>
        <!--********************************************************-->
        
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        
        <link href="../_css_main/all_pages.css" rel="stylesheet" type="text/css">
        <link href="../_css_main/admin/print_css_1.css" rel="stylesheet" type="text/css" media="all">
        <link href="../_css_main/all_pages_heading.css" rel="stylesheet" type="text/css">
        <link href="../_css_main/admin/admin_page.css" rel="stylesheet" type="text/css">
        <link href="../_css_main/all_pages_footer.css" rel="stylesheet" type="text/css">
        
        <!--[if lt IE 9]>
            <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
            <link href="_css_main/main_ie.css" rel="stylesheet" type="text/css" />
        <![endif]-->
        
        <script type="text/javascript" src="<?php echo $misceObjs->gen_srcAttr($subdir=1, $src="_scripts/jquery-1.9.1.min.js"); ?>"></script>
        <script type="text/javascript" src="<?php echo $misceObjs->gen_srcAttr($subdir=1, $src="_scripts/admin/jQuery.js"); ?>"></script>
    
    </head>

    <body>
        <span class="scrollToTop">Top</span>
        <span class="login_message">
            <?php
            /*if(!$message == ""){
                echo output_message($message);
            }else{
                echo output_message();
            }*/
            ?>
        </span>
        
        <header id="header">
            <section id="logo_box"></section>
            <h1>Atlantis Radio</h1>
            <nav id="search_box" role="navigation">
                <h3>Administration Page</h3>
            </nav>
        </header>
    
    
