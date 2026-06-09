@extends('frontend.layout.master')
@section('title','Article')

@section('content')

<style>

</style>

  @includeIf('frontend.layout.navigation')

<!-- Magazine breadcumb part start here -->
<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>{{ __('articles.'.$article->article_slug.'_title') }}</h2>
</nav>
<!-- Magazine breadcumb part end here -->

<div class="container py-5 my-5">
    <div class="row">
        <div class="col-md-5">
          <div class="events_tumbnail">
              <img src="{{ $article->magazine->cover_image }}" height="350px" alt="" class="img-fluid">
          </div>
        </div>
        <div class="col-md-6 megazine-details">
          <h1>{{ __('magazines.'.$article->magazine->magazine_slug.'_title') }}</h1>
          {{-- <h2>Editorial Board</h2>
          <ul>
            <li>Jhon Smith,</li>
            <li>Adam Clacrk,</li>
            <li>Oblak</li>
          </ul> --}}
        </div>
        <div class="col-md-12 py-5 megazine-description">
            <h2 class="text-light">{{ __('articles.summery') }}</h2>
            <!-- events description -->
            <p>{{ __('articles.'.$article->article_slug.'_sum') }}</p>

            <a href="{{ url("article/download/".$article->article_slug) }}">{{ __('articles.download_file') }}</a>
      </div>
    </div>
</div>





@endsection