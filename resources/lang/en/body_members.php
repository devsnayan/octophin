<?php

use App\Models\BodyMember;

$members = BodyMember::select('id','member_name','short_description')->get();
$output = array();

foreach ($members as $member){
      $output['member_'.$member->id] = $member->member_name;
      $output['des_'.$member->id] = $member->short_description;
}

$output['professions'] = 'Our professionals';
$output['body'] = 'Octophin Body';
return $output;