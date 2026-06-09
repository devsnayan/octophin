<div class="nav-bg">
    <div class="container p-0">
        
        <nav class="navbar navbar-expand-md navbar-light wow fadeInUp">
        <a class="navbar-brand" href="{{ route('front.index') }}"><img src="{{ asset('frontend/layout/images/finaaaal-with-text-last.png') }}" class="img-fluid" alt=""></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ml-auto">
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">{{ __('navigation.library') }} <b class="caret"></b></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('front.magazine') }}">{{ __('navigation.megazine') }}</a></li>
                        <li><a href="{{ route('front.news') }}">{{ __('navigation.news') }}</a></li>
                        <li><a href="{{ route('front.courses') }}">{{ __('navigation.courses') }}</a></li>
                    </ul>
                </li>

                @if($countBody > 0)
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">{{ __('navigation.octbody') }} <b class="caret"></b></a>
                    <ul class="dropdown-menu">
                        @foreach($bodies as $body)
                            <li><a href="{{ route('front.body',[$body->body_slug]) }}">{{ __('bodies.'.$body->body_slug) }}</a></li>
                        @endforeach
                    </ul>
                </li>
                @endif

                @if($chapterCount > 0)
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">{{ __('navigation.chapters') }} <b class="caret"></b></a>
                    <ul class="dropdown-menu" style="width: 300px">
                        @foreach($chapters as $chapter)
                            <li><a href="{{ route("front.chapter",[$chapter->chapter_slug]) }}">{{ __('chapters.'.$chapter->chapter_slug) }}</a></li>
                        @endforeach
                    </ul>
                </li>
                @endif

                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">{{ __('navigation.facts') }} <b class="caret"></b></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('front.content') }}">{{ __('navigation.content') }}</a></li>
                        <li><a href="{{ route('front.video') }}">{{ __('navigation.video') }}</a></li>
                        <li><a href="{{ route('front.posters') }}">{{ __('navigation.poster') }}</a></li>
                        <li><a href="{{ route('front.blogs') }}">{{ __('navigation.blog') }}</a></li>
                    </ul>
                </li>

            {{-- <li class="nav-item">
                <a class="nav-link" href="#">Blue Climate</a>
            </li> --}}
            
            </ul>
        </div>
        </nav>

        
    </div>
</div>