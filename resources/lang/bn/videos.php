<?php

use App\Models\FactVideo;

$videos = FactVideo::select('video_slug','title_bn')->get();
$output = array();

foreach($videos as $video){
      $output['title'.$video->video_slug] = $video->title_bn;
}

return $output;