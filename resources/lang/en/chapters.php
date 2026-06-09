<?php

use Illuminate\Support\Facades\DB;

$chapters = DB::table('chapters')->select('chapter_name','chapter_slug')->get();
$output = array();

foreach($chapters as $chapter){
      $output[$chapter->chapter_slug] = $chapter->chapter_name;
}

return $output;