@extends('frontend.layout.master')
@section('title','Octophin Body')

@section('content')

@includeIf('frontend.layout.navigation')

<nav aria-label="breadcrumb" class="breadcrumb">
    @if(!empty($members[0]))
        <h2>{{ __('bodies.'.$members[0]->body->body_slug) }}</h2>
    @else
        <h2>{{ __('body_members.body') }}</h2>
    @endif
</nav>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="heading-title text-center">
                <h3 class="text-uppercase">{{ __('body_members.professions') }}</h3>
                
            </div>
        </div>
        
    </div>
    <div class="row">
        @foreach ($members as $member)
        <div class="col-md-4 col-12">
            <div class="team-member">
                <div class="team-img">
                    <img src="{{ $member->member_photo }}" alt="team member" class="img-fluid w-100" style="height:250px">
                </div>
                <div class="team-hover">
                    <div class="desk">
                        {{--  <h4>Hi There !</h4>  --}}
                        <p>{{ __('body_members.member_'.$member->id) }}</p>
                        <ul>
                        @if(!empty($member->fb_link))
                            <li><a href="{{ $member->fb_link }}" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                        @endif

                        @if(!empty($member->insta_link))
                            <li><a href="{{ $member->insta_link }}" target="_blank"><i class="fab fa-instagram"></i></a></li>
                        @endif

                        @if(!empty($member->twt_link))
                            <li><a href="{{ $member->twt_link }}" target="_blank"><i class="fab fa-twitter"></i></a></li>
                        @endif

                        @if(!empty($member->in_link))
                            <li><a href="{{ $member->in_link }}" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                        @endif

                        @if(!empty($member->skype_id))
                            <li><a href="{{ $member->skype_id }}" target="_blank"><i class="fab fa-skype"></i></a></li>
                        @endif
                        @if(!empty($member->phone_number))
                            <li><a href="tel:{{ $member->phone_number }}"><i class="fab fa-whatsapp"></i></a></li>
                        @endif
                        
                        </ul>
                    </div>
                </div>
            </div>
            <div class="team-title">
                <h5>{{ __('body_members.member_'.$member->id) }}</h5>
                <span>{{ __('body_members.des_'.$member->id) }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection