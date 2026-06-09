<?php

use App\Models\Article;

$articles = Article::select('article_slug','article_title','article_summery')->get();
$output = array();

foreach($articles as $article){
      $output[$article->article_slug.'_title'] =  $article->article_title;
      $output[$article->article_slug.'_sum'] =  $article->article_summery;
}

$output['summery'] = 'Article Summary';
$output['download_file'] = 'Download Article File';

return $output;