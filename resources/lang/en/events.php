<?php

use App\Models\Event;

$events = Event::select('event_name','event_slug','event_description')->get();
$output = array();

foreach($events as $event){
      $output[$event->event_slug.'_name'] = $event->event_name;
      $output[$event->event_slug.'_des'] = $event->event_description;
}
$output['title'] = 'Events';
$output['comimg'] = 'upcoming events';
$output['ongoing'] = 'ongoing events';
$output['recent'] = 'recent events';
$output['show'] = 'Show Details';
$output['no_event'] = 'No Events';
$output['view_events'] = 'View All Events';
$output['all_events'] = 'All Events';
$output['details'] = 'Event Details';
$output['register'] = 'Register Now';
$output['register_closed'] = 'Registration Closed';
return $output;