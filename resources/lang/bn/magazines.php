<?php

use App\Models\Magazine;

$magazines = Magazine::select('magazine_slug','title_bn','description_bn')->get();
$output = array();

foreach($magazines as $mag){
      $output[$mag->magazine_slug.'_title'] = $mag->title_bn;
      $output[$mag->magazine_slug.'_des'] = $mag->description_bn;
}

$output['all_mags'] = 'আমাদের ম্যাগাজিন সমুহ';
$output['no_mag'] = 'এখনও কোনও ম্যাগাজিন প্রকাশিত হয়নি';
$output['see_more'] = 'বিস্তারিত দেখুন';
$output['abs'] = 'সারাংশ';
$output['art_list'] = 'অনুচ্ছেদের তালিকা';
$output['no_arts'] = 'এখনও কোনো অনুচ্ছেদ প্রকাশিত হয় নি';
return $output;