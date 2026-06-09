<?php

use App\Models\BodyMember;

$members = BodyMember::select('id','name_bn','description_bn')->get();
$output = array();

foreach ($members as $member){
      $output['member_'.$member->id] = $member->name_bn;
      $output['des_'.$member->id] = $member->description_bn;
}
$output['professions'] = 'আমাদের পেশাদার';
$output['body'] = 'অক্টোফিন বডি';
return $output;