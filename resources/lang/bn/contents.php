<?php

use App\Models\FactContent;

$contents = FactContent::select('content_slug','name_bn','contents_bn','user_id')->get();
$output = array();

foreach($contents as $content){
      $output['name_'.$content->content_slug] = $content->name_bn;
      $output['des_'.$content->content_slug] = $content->contents_bn;
}

return $output;