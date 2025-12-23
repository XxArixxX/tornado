<?php 

$juice_center_color_scheme_one = get_theme_mod('juice_center_color_scheme_one');
$juice_center_color_scheme_css = "";

/*------------------ Global First Color -----------*/

if ($juice_center_color_scheme_one) {
  $juice_center_color_scheme_css .= ':root {';
  $juice_center_color_scheme_css .= '--first-theme-color: ' . esc_attr($juice_center_color_scheme_one) . ' !important;';
  $juice_center_color_scheme_css .= '} ';
}