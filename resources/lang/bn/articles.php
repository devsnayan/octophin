<?php

use App\Models\Article;

$articles = Article::select('article_slug','title_bn','summery_bn')->get();
$output = array();

foreach($articles as $article){
      $output[$article->article_slug.'_title'] =  $article->title_bn;
      $output[$article->article_slug.'_sum'] =  $article->summery_bn;
}

$output['summery'] = 'সারাংশ';
$output['download_file'] = 'অনুচ্ছেদটি ডাউনলোড করুন';

return $output;