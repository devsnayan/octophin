<?php

use Illuminate\Support\Facades\DB;

$dos = DB::table('what_we_dos')->select('id','title_bn','description_bn')->get();
$output = array();

foreach($dos as $do){
      $output['do_title_'.$do->id] = $do->title_bn;
      $output['do_des_'.$do->id] = $do->description_bn;
}
$output['title'] = 'আমরা কি করি';
$output['no_data'] = 'কোন তথ্য নেই';
$output['close'] = 'কাটুন';
return $output;