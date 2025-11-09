// JavaScript Document

onLoad(functionOne);
// onLoad(functionTwo);
// onLoad(functionThree);

// PREPARE THE DOCUMENT FOR WHICHEVER ACTIVE FUNCTION
function onLoad(newFunction){
	var win_Onload = window.onload;

	if(typeof win_Onload == "function"){
		window.onload = function(){
			if(win_Onload){
				win_Onload();
			}
			newFunction();
		}
	}else{
		window.onload = newFunction;
	}
}
	
	
// MAKE SURE THE BANNER DOES NOT ALWAYS HAVE ONE IMAGE AT FIRST LOAD
function functionOne(){
	var banner_Images = new Array("_images/banner_Images_1.png", "_images/banner_Images_2.png", "_images/banner_Images_3.png", "_images/banner_Images_4.png", "_images/banner_Images_5.png", "_images/banner_Images_6.png");
	
	var randomNum = Math.floor(Math.random() * banner_Images.length);
	// document.getElementById("banner").src = banner_Images[randomNum];

}