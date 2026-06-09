<div class="left_bar">
    <ul>
        <li class="text-center py-3 text-light">User Dashboard</li>
        <li class="py-2"><a href="{{ route('home') }}">Dashboard</a></li>
        <li class="py-2"><a href="{{ route('user.profile') }}">Profile</a></li>
        @if(Auth::user()->status == 1 && Auth::user()->role != 'student')
            <li class="py-2"><a href="{{ route('content.facts') }}">All Contents</a></li>
            <li class="py-2"><a href="{{ route('fact.blog') }}">All Blogs</a></li>
            <li class="py-2"><a href="{{ route('fact.poster') }}">All Poster</a></li>
            <li class="py-2"><a href="{{ route('video.facts') }}">All Videos</a></li>
        @endif
        @if(Auth::user()->role == 'student')
            <li class="py-2"><a href="{{ route('student.courses') }}">Your Courses</a></li>
            <li class="py-2"><a href="{{ url('start/exam/now') }}">Exam</a></li>
        @endif
        <li class="py-2"><a href="{{ route('logout') }}" onclick="event.preventDefault();
            document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</div>