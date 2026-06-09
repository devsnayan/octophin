@if(Auth::user()->role == 'admin' && Auth::user()->user_type == 'admin')

<div class="page-sidebar sidebar">
    <div class="page-sidebar-inner slimscroll">
        <ul class="menu accordion-menu">
            <li class="active"><a href="{{ route('home') }}" class="waves-effect waves-button"><span class="menu-icon icon-home"></span><p>Dashboard</p><span class="active-page"></span></a></li>

            <li class="droplink"><a href="#" class="waves-effect waves-button"><span class="menu-icon icon-book-open"></span><p>Library</p><span class="arrow"></span></a>
                <ul class="sub-menu">
                    <li><a href="{{ route('library.magazine') }}">Magazines</a></li>
                    <li><a href="{{ route('magazine.article') }}">Articles</a></li>
                    <li><a href="{{ route('library.paper') }}">Research Paper</a></li>
                    <li><a href="{{ route('library.news') }}">News</a></li>
                    <li><a href="{{ route('library.courses') }}">Courses</a></li>
                    <li><a href="{{ route('course.classes') }}">Classes</a></li>
                </ul>
            </li>

            <li><a href="{{ route('events') }}" class="waves-effect waves-button"><span class="menu-icon icon-game-controller"></span><p>Events</p></a></li>

            <li class="droplink"><a href="#" class="waves-effect waves-button"><span class="menu-icon icon-magnet"></span><p>Facts</p><span class="arrow"></span></a>
                <ul class="sub-menu">
                    <li><a href="{{ route('content.facts') }}">Contents</a></li>
                    <li><a href="{{ route('video.facts') }}">Videos</a></li>
                    <li><a href="{{ route('fact.poster') }}">Posters</a></li>
                    <li><a href="{{ route('fact.blog') }}">Blogs</a></li>
                </ul>
            </li>
            <li class="droplink"><a href="#" class="waves-effect waves-button"><span class="menu-icon icon-users"></span><p>Members</p><span class="arrow"></span></a>
                <ul class="sub-menu">
                    <li><a href="{{ route('all.users') }}">All Members</a></li>
                    <li><a href="{{ route('new.users') }}">Request Members</a></li>
                </ul>
            </li>

            <li class="droplink"><a href="#" class="waves-effect waves-button"><span class="menu-icon icon-note"></span><p>Chapters</p><span class="arrow"></span></a>
                <ul class="sub-menu">
                    <li><a href="{{ route('chapters') }}">Chapters</a></li>
                    <li><a href="{{ route('member.chapters') }}">Members</a></li>
                </ul>
            </li>

            <li class="droplink"><a href="#" class="waves-effect waves-button"><span class="menu-icon icon-note"></span><p>Exam</p><span class="arrow"></span></a>
                <ul class="sub-menu">
                    <li><a href="{{ route('exams') }}">Exams</a></li>
                    <li><a href="{{ route('create.exam') }}">Create Exam</a></li>
                    <li><a href="{{ route('exam.result') }}">Exam's Result</a></li>
                    <li><a href="{{ route('manage.certificate') }}">Manage Certificate</a></li>
                </ul>
            </li>

            <li><a href="{{ route('we.dos') }}" class="waves-effect waves-button"><span class="menu-icon icon-layers"></span><p>What We Do</p></a></li>

            <li class="droplink"><a href="#" class="waves-effect waves-button"><span class="menu-icon icon-note"></span><p>Gallery</p><span class="arrow"></span></a>
                <ul class="sub-menu">
                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    <li><a href="{{ route('add.image') }}">Add Image</a></li>
                </ul>
            </li>

            <li class="droplink"><a href="#" class="waves-effect waves-button"><span class="menu-icon icon-note"></span><p>Octophin Body</p><span class="arrow"></span></a>
                <ul class="sub-menu">
                    <li><a href="{{ route('body.categories') }}">Body Category</a></li>
                    <li><a href="{{ route('body.members') }}">Members</a></li>
                </ul>
            </li>

            <li class="droplink"><a href="#" class="waves-effect waves-button"><span class="menu-icon icon-note"></span><p>Membership</p><span class="arrow"></span></a>
                <ul class="sub-menu">
                    <li><a href="{{ route('membership.pricing') }}">Pricings</a></li>
                </ul>
            </li>


            {{--  <li><a href="{{ route('mass.email') }}" class="waves-effect waves-button"><span class="menu-icon icon-envelope"></span><p>Mass Mail</p></a></li>  --}}

        </ul>
    </div><!-- Page Sidebar Inner -->
</div><!-- Page Sidebar -->


@elseif(Auth::user()->role == 'admin' && Auth::user()->user_type == 'next' )


<div class="page-sidebar sidebar">
    <div class="page-sidebar-inner slimscroll">
        <ul class="menu accordion-menu">
            
            <li class="active"><a href="{{ route('home') }}" class="waves-effect waves-button"><span class="menu-icon icon-home"></span><p>Dashboard</p><span class="active-page"></span></a></li>

            <li><a href="#" class="waves-effect waves-button"><span class="menu-icon icon-user"></span><p>Profile</p></a></li>

            
            <li class="droplink"><a href="#" class="waves-effect waves-button"><span class="menu-icon icon-note"></span><p>Exam</p><span class="arrow"></span></a>
                <ul class="sub-menu">
                    <li><a href="{{ route('exams') }}">Exams</a></li>
                    <li><a href="{{ route('create.exam') }}">Create Exam</a></li>
                    <li><a href="{{ route('exam.result') }}">Exam's Result</a></li>
                </ul>
            </li>


            <li><a href="{{ route('mass.email') }}" class="waves-effect waves-button"><span class="menu-icon icon-envelope"></span><p>Mass Mail</p></a></li>

        </ul>
    </div><!-- Page Sidebar Inner -->
</div><!-- Page Sidebar -->

@endif