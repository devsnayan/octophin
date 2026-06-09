
        </main><!-- Page Content -->

        <div class="cd-overlay"></div>
        <!-- Javascripts -->
        <script src="{{ asset('backend/assets/plugins/jquery/jquery-3.1.0.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/pace-master/pace.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/jquery-blockui/jquery.blockui.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/switchery/switchery.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/uniform/js/jquery.uniform.standalone.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/offcanvasmenueffects/js/classie.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/waves/waves.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/3d-bold-navigation/js/main.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/waypoints/jquery.waypoints.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/toastr/toastr.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/flot/jquery.flot.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/flot/jquery.flot.time.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/flot/jquery.flot.symbol.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/flot/jquery.flot.resize.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/flot/jquery.flot.tooltip.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/summernote-master/summernote.min.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/curvedlines/curvedLines.js') }}"></script>
        <script src="{{ asset('backend/assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.min.js') }}"></script>
        <script src="{{ asset('backend/assets/js/meteor.min.js') }}"></script>
        <script src="{{ asset('backend/assets/js/pages/dashboard.js') }}"></script>

        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.min.js"></script>

        <script>
            @if(Session::has('messege'))
            var type="{{Session::get('alert-type','info')}}"
            switch(type){
                case 'info':
                    toastr.info("{{ Session::get('messege') }}");
                    break;
                case 'success':
                    toastr.success("{{ Session::get('messege') }}");
                    break;
                case 'warning':
                    toastr.warning("{{ Session::get('messege') }}");
                    break;
                case 'error':
                    toastr.error("{{ Session::get('messege') }}");
                    break;
            }
            @endif
        </script>

        <script>
            $(document).on("click", "#delete", function(e){
                e.preventDefault();
                var link = $(this).attr("href");
                swal({
                    title: "Are you Want to delete?",
                    text: "Once Delete, This will be Permanently Delete!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                    .then((willDelete) => {
                        if (willDelete) {
                            window.location.href = link;
                        } else {
                            swal("Safe Data!");
                        }
                    });
            });
        </script>

    </body>
</html>
