@includeIf('backend.layout.header')

@includeIf('backend.layout.topmenubar')

@includeIf('backend.layout.leftbar')

            <div class="page-inner">

                @includeIf('backend.layout.breadcrumb')

                @yield('main')
                <!-- Main Wrapper -->

                @includeIf('backend.layout.copyright')
            </div><!-- Page Inner -->




@includeIf('backend.layout.footer')

@yield('script')