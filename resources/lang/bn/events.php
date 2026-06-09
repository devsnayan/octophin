<?php

use App\Models\Event;

$events = Event::select('title_bn','event_slug','description_bn')->get();
$output = array();

foreach($events as $event){
      $output[$event->event_slug.'_name'] = $event->title_bn;
      $output[$event->event_slug.'_des'] = $event->description_bn;
}
$output['title'] = 'আমাদের ইভেন্টগুলি';
$output['comimg'] = 'আসন্ন ইভেন্টগুলি';
$output['ongoing'] = 'চলমান ইভেন্টগুলি';
$output['recent'] = 'সাম্প্রতিক ইভেন্টগুলি';
$output['show'] = 'বিস্তারিত দেখুন';
$output['no_event'] = 'কোন ইভেন্ট নেই';
$output['view_events'] = 'সমস্ত ইভেন্ট দেখুন';
$output['all_events'] = 'সমস্ত ইভেন্ট';
$output['details'] = 'ইভেন্টের বিস্তারিত';
$output['register'] = 'এখন নিবন্ধন করুন';
$output['register_closed'] = 'নিবন্ধকরণ বন্ধ';
return $output;