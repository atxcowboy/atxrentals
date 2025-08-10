<?php
add_shortcode('wpems','wpmmscode');
add_filter('widget_text', 'do_shortcode');

function wpmmscode($attr, $content){
/* The default values for the shortcode */    
$wpmms_frame_defaults = array(
'width' => '100%',
'height' => '400px',
'header' => 0
);

$wpmms_frame_options = shortcode_atts($wpmms_frame_defaults, $attr);

/* Automatically add 'px', if user forgot to add px or % at the end of width or height attribute. */
if(strpos($wpmms_frame_options['width'],"px")===false && strpos($wpmms_frame_options['width'],"%")===false) $wpmms_frame_options['width']=$wpmms_frame_options['width']."px";
if(strpos($wpmms_frame_options['height'],"px")===false && strpos($wpmms_frame_options['height'],"%")===false) $wpmms_frame_options['height']=$wpmms_frame_options['height']."px";
if($wpmms_frame_options['header']==0){
    if (strpos($content,'?') !== false) $content=$content."&hideheader=1";
    else $content=$content."?hideheader=1";
}

$wpmms_data='<div id="wpmmsparent" style="width:'.$wpmms_frame_options['width'].'; height:'.$wpmms_frame_options['height'].'" >
     <iframe id="wpmmsframe" frameborder="0" src="'.$content.'" width="100%" height="'.$wpmms_frame_options['height'].'"></iframe><br />
     <div id="wpmmsbuttons" style="position:relative; text-align:right; bottom:45px; right:230px;">   
     <a href="#" id="wpmmsexpand"><img src="'.RAV_WMMS_IMAGE_PATH.'/expand1.png" /></a>  
     <div id="wpmmsshrink" style="display:none;position:relative;  text-align:right; bottom:45px; "><a href="#" id="wpmmsresize"><img src="'.RAV_WMMS_IMAGE_PATH.'/shrink3.png" /></a></div>
     </div>
    </div>';
return $wpmms_data;
}


?>