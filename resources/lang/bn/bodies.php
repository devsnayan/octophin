<?php

use App\Models\Body;

$bodies = Body::select('body_slug','bn_title','octophin_body')->get();

$output = array();
foreach($bodies as $body){
      $output[$body->body_slug] = $body->bn_title;
}

return $output;