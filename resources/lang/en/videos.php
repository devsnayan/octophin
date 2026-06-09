<?php

use App\Models\FactVideo;
$videos = FactVideo::select('video_slug','video_title')->get();
$output = array();

foreach($videos as $video){
      $output['title'.$video->video_slug] = $video->video_title;
}

return $output;