<?php

use Illuminate\Support\Facades\DB;

$bodies = DB::table('bodies')->select('octophin_body','body_slug')->get();
$output = array();

foreach($bodies as $body){
      $output[$body->body_slug] = $body->octophin_body;
}

return $output;