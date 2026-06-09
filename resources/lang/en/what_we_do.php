<?php

use Illuminate\Support\Facades\DB;

$dos = DB::table('what_we_dos')->select('id','we_do_title','we_do_description')->get();
$output = array();

foreach($dos as $do){
      $output['do_title_'.$do->id] = $do->we_do_title;
      $output['do_des_'.$do->id] = $do->we_do_description;
}
$output['title'] = 'what we do';
$output['no_data'] = 'No Data Available';
$output['close'] = 'Close';
return $output;