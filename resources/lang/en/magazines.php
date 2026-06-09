<?php

use App\Models\Magazine;

$magazines = Magazine::select('magazine_slug','magazine_title','short_description')->get();
$output = array();

foreach($magazines as $mag){
      $output[$mag->magazine_slug.'_title'] = $mag->magazine_title;
      $output[$mag->magazine_slug.'_des'] = $mag->short_description;
}

$output['all_mags'] = 'All Magazines';
$output['no_mag'] = 'No Magazine Published Yet';
$output['see_more'] = 'See More';
$output['abs'] = 'Abstract';
$output['art_list'] = 'Article List';
$output['no_arts'] = 'No Article Published Yet';
return $output;