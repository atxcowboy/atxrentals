jQuery(document).ready(function($) {
        
       var topMargin=jQuery('body').css('margin-top');
       var rightMargin=jQuery('body').css('margin-right');
       var bottomtMargin=jQuery('body').css('margin-bottom');
       var leftMargin=jQuery('body').css('margin-left');
       var oWidth=jQuery("#wpmmsparent").width();
       var oHeight=jQuery("#wpmmsparent").height();
       var screenWidth=jQuery(window).width();
       var screenHeight=jQuery(window).height();
       
        jQuery('#wpmmsexpand').click(function(){
            jQuery('body').css('margin','0'); 
            jQuery("#wpmmsparent").css("position", 'fixed');
            jQuery("#wpmmsparent").css("top", '0');
            jQuery("#wpmmsparent").css("left", '0');
            jQuery("#wpmmsparent").css("z-index", '10000');
            jQuery("#wpmmsparent").width(screenWidth);   
            jQuery("#wpmmsparent, #wpmmsframe").css("height", screenHeight+'px'); 
            jQuery('body').css('overflow','hidden');      
            jQuery(this).hide();
            jQuery("#wpmmsshrink").show();
            
        });
        
        jQuery('#wpmmsshrink').click(function(){ 
            jQuery(this).hide(); 
            jQuery("#wpmmsparent").css("position", 'relative');
            jQuery("#wpmmsparent").css("width", oWidth+"px");
            jQuery("#wpmmsparent, #wpmmsframe").css("height", oHeight+"px"); 
            jQuery('body').css('margin-top',topMargin);
            jQuery('body').css('margin-right',rightMargin);
            jQuery('body').css('margin-bottom',bottomtMargin);
            jQuery('body').css('margin-left',leftMargin);
            jQuery('body').css('overflow','auto');
            jQuery("#wpmmsexpand").show();
        });
        
    });
    