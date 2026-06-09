<?php

use App\Models\FactContent;

$contents = FactContent::select('content_name','content_slug','contents','user_id')->get();
$output = array();

foreach($contents as $content){
      $output['name_'.$content->content_slug] = $content->content_name;
      $output['des_'.$content->content_slug] = $content->contents;
      $output['auth_'.$content->content_slug] = $content->user->name;
}

return $output;