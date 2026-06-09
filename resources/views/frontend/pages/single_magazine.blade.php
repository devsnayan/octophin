@extends('frontend.layout.master')
@section('title','Magazine')

@section('content')

<style>

</style>

  @includeIf('frontend.layout.navigation')


<!-- Magazine breadcumb part end here -->
<div class="container pt-5 my-5">
    <div class="row">
        <div class="col-md-4 wow fadeInUp">
          <div class="events_tumbnail">
              <img src="{{ $magazine->cover_image }}" class="img-fluid" alt="{{ $magazine->magazine_title }}">
          </div>
        </div>
        <div class="col-md-6 megazine-details">
          <h1>{{ __('magazines.'.$magazine->magazine_slug.'_title') }}</h1>
          {{-- <h2>Editorial Board</h2>
          <ul>
            <li>Jhon Smith,</li>
            <li>Adam Clacrk,</li>
            <li>Oblak</li>
          </ul> --}}
        </div>
        <div class="col-md-12 py-5 wow fadeInUp megazine-description">
            <h1>{{ __('magazines.abs') }}</h1>
            <p>{{ __('magazines.'.$magazine->magazine_slug.'_des') }}</p>
      </div>
    </div>
</div>

<!-- article section -->
<section class="article-list">
    <div class="container">
        <div class="row pb-5">
            <div class="col-md-8 wow fadeInUp">
              <h3>{{ __('magazines.art_list') }}</h3>
              <ul class="list-group">
                @forelse($magazine->articles as $article)
                    @if($article->status == 'published')
                    <li class="list-group-item"><a href="{{ url("article/".$article->article_slug) }}">{{ __('articles.'.$article->article_slug.'_title') }}</a></li>
                    @else
                        <li>{{ __('magazines.no_arts') }}</li>
                    @endif
                @empty
                    <li style="list-style: none; padding-top: 15px; color: #fff">{{ __('magazines.no_arts') }}</li>
                @endforelse
                </ul>
            </div>
        </div>
    </div>
</section>

@endsection