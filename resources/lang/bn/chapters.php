<?php

use Illuminate\Support\Facades\DB;

$chapters = DB::table('chapters')->select('chapter_slug','chapter_bn')->get();
$output = array();

foreach($chapters as $chapter){
      $output[$chapter->chapter_slug] = $chapter->chapter_bn;
}

return $output;