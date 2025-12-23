<?php 

$classic_bakery_color_scheme_one = get_theme_mod('classic_bakery_color_scheme_one');
$classic_bakery_color_scheme_css = "";

/*------------------ Global First Color -----------*/

if ($classic_bakery_color_scheme_one) {
  $classic_bakery_color_scheme_css .= ':root {';
  $classic_bakery_color_scheme_css .= '--first-theme-color: ' . esc_attr($classic_bakery_color_scheme_one) . ' !important;';
  $classic_bakery_color_scheme_css .= '} ';
}

//---------------------------------Logo-Max-height--------- 
  $classic_bakery_logo_width = get_theme_mod('classic_bakery_logo_width');

  if($classic_bakery_logo_width != false){

    $classic_bakery_color_scheme_css .='.logo img{';

      $classic_bakery_color_scheme_css .='width: '.esc_html($classic_bakery_logo_width).'px;';

    $classic_bakery_color_scheme_css .='}';
  }

  // slider hide css
  $classic_bakery_hide_categorysec = get_theme_mod( 'classic_bakery_hide_categorysec', false);
    $classic_bakery_slidersection = get_theme_mod('classic_bakery_slidersection');
  if($classic_bakery_hide_categorysec != true || $classic_bakery_slidersection != true){
    $classic_bakery_color_scheme_css .='#product_cat_slider {';
      $classic_bakery_color_scheme_css .='margin-top:20px;';
    $classic_bakery_color_scheme_css .='}';
  }

  /*---------------------------Slider Height ------------*/

    $classic_bakery_slider_img_height = get_theme_mod('classic_bakery_slider_img_height');
    if($classic_bakery_slider_img_height != false){
        $classic_bakery_color_scheme_css .='.slidesection img{';
            $classic_bakery_color_scheme_css .='height: '.esc_attr($classic_bakery_slider_img_height).' !important;';
        $classic_bakery_color_scheme_css .='}';
    }

  /*--------------------------- Footer background image -------------------*/

    $classic_bakery_footer_bg_image = get_theme_mod('classic_bakery_footer_bg_image');
    if($classic_bakery_footer_bg_image != false){
        $classic_bakery_color_scheme_css .='#footer{';
            $classic_bakery_color_scheme_css .='background: url('.esc_attr($classic_bakery_footer_bg_image).');';
        $classic_bakery_color_scheme_css .='}';
    }

  /*--------------------------- Footer image position -------------------*/

  $classic_bakery_footer_img_position = get_theme_mod('classic_bakery_footer_img_position','center center');
  if($classic_bakery_footer_img_position != false){
      $classic_bakery_color_scheme_css .='#footer{';
          $classic_bakery_color_scheme_css .='background-position: '.esc_attr($classic_bakery_footer_img_position).';';
      $classic_bakery_color_scheme_css .='}';
  }	

  /*--------------------------- Scroll to top positions -------------------*/

    $classic_bakery_scroll_position = get_theme_mod( 'classic_bakery_scroll_position','Right');
    if($classic_bakery_scroll_position == 'Right'){
        $classic_bakery_color_scheme_css .='#button{';
            $classic_bakery_color_scheme_css .='right: 20px;';
        $classic_bakery_color_scheme_css .='}';
    }else if($classic_bakery_scroll_position == 'Left'){
        $classic_bakery_color_scheme_css .='#button{';
            $classic_bakery_color_scheme_css .='left: 20px;';
        $classic_bakery_color_scheme_css .='}';
    }else if($classic_bakery_scroll_position == 'Center'){
        $classic_bakery_color_scheme_css .='#button{';
            $classic_bakery_color_scheme_css .='right: 50%;left: 50%;';
        $classic_bakery_color_scheme_css .='}';
    }

    /*--------------------------- Footer Background Color -------------------*/

    $classic_bakery_footer_bg_color = get_theme_mod('classic_bakery_footer_bg_color');
    if($classic_bakery_footer_bg_color != false){
        $classic_bakery_color_scheme_css .='.footer-widget{';
            $classic_bakery_color_scheme_css .='background-color: '.esc_attr($classic_bakery_footer_bg_color).' !important;';
        $classic_bakery_color_scheme_css .='}';
    }

    /*--------------------------- Blog Post Page Image Box Shadow -------------------*/

    $classic_bakery_blog_post_page_image_box_shadow = get_theme_mod('classic_bakery_blog_post_page_image_box_shadow',0);
    if($classic_bakery_blog_post_page_image_box_shadow != false){
        $classic_bakery_color_scheme_css .='.post-thumb img{';
            $classic_bakery_color_scheme_css .='box-shadow: '.esc_attr($classic_bakery_blog_post_page_image_box_shadow).'px '.esc_attr($classic_bakery_blog_post_page_image_box_shadow).'px '.esc_attr($classic_bakery_blog_post_page_image_box_shadow).'px #cccccc;';
        $classic_bakery_color_scheme_css .='}';
    }

    /*--------------------------- Woocommerce Product Image Border Radius -------------------*/

    $classic_bakery_woo_product_img_border_radius = get_theme_mod('classic_bakery_woo_product_img_border_radius');
    if($classic_bakery_woo_product_img_border_radius != false){
        $classic_bakery_color_scheme_css .='.woocommerce ul.products li.product a img{';
            $classic_bakery_color_scheme_css .='border-radius: '.esc_attr($classic_bakery_woo_product_img_border_radius).'px;';
        $classic_bakery_color_scheme_css .='}';
    }

/*--------------------------- Woocommerce Product Sale Position -------------------*/    

  $classic_bakery_product_sale_position = get_theme_mod( 'classic_bakery_product_sale_position','Left');
  if($classic_bakery_product_sale_position == 'Right'){
      $classic_bakery_color_scheme_css .='.woocommerce ul.products li.product .onsale{';
          $classic_bakery_color_scheme_css .='left:auto !important; right:.5em !important;';
      $classic_bakery_color_scheme_css .='}';
  }else if($classic_bakery_product_sale_position == 'Left'){
      $classic_bakery_color_scheme_css .='.woocommerce ul.products li.product .onsale {';
          $classic_bakery_color_scheme_css .='right:auto !important; left:.5em !important;';
      $classic_bakery_color_scheme_css .='}';
  }        

/*--------------------------- Shop page pagination -------------------*/

  $classic_bakery_wooproducts_nav = get_theme_mod('classic_bakery_wooproducts_nav', 'Yes');
  if($classic_bakery_wooproducts_nav == 'No'){
    $classic_bakery_color_scheme_css .='.woocommerce nav.woocommerce-pagination{';
      $classic_bakery_color_scheme_css .='display: none;';
    $classic_bakery_color_scheme_css .='}';
  }

/*--------------------------- Related Product -------------------*/

  $classic_bakery_related_product_enable = get_theme_mod('classic_bakery_related_product_enable',true);
  if($classic_bakery_related_product_enable == false){
    $classic_bakery_color_scheme_css .='.related.products{';
      $classic_bakery_color_scheme_css .='display: none;';
    $classic_bakery_color_scheme_css .='}';
  }    

/*--------------------------- Scroll to Top Button Shape -------------------*/

$classic_bakery_scroll_top_shape = get_theme_mod('classic_bakery_scroll_top_shape', 'circle');
if($classic_bakery_scroll_top_shape == 'box' ){
  $classic_bakery_color_scheme_css .='#button{';
    $classic_bakery_color_scheme_css .=' border-radius: 0%';
  $classic_bakery_color_scheme_css .='}';
}elseif($classic_bakery_scroll_top_shape == 'curved' ){
  $classic_bakery_color_scheme_css .='#button{';
    $classic_bakery_color_scheme_css .=' border-radius: 20%';
  $classic_bakery_color_scheme_css .='}';
}elseif($classic_bakery_scroll_top_shape == 'circle' ){
  $classic_bakery_color_scheme_css .='#button{';
    $classic_bakery_color_scheme_css .=' border-radius: 50%;';
  $classic_bakery_color_scheme_css .='}';
}