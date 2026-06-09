<div class="sub-section ssm-section">
  <section class="what-we-do">
    <div class="line">
      <span></span>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-md-12 wow fadeInUp heading text-center">
          <h1>{{ __('what_we_do.title') }}</h1>
        </div>
      </div>
      <div class="row pt-5">

        @forelse($weDos as $do)
        <div class="col-md-4 col-sm-6 mb-4 img-cover animate">
            <div class="work" data-toggle="modal" data-target="#weDo{{ $do->id }}">
              <img src="{{ $do->cover_image }}" class="img-fluid w-100" alt="">
              <div class="work-heading">
                <h1>{{ __('what_we_do.do_title_'.$do->id) }}</h1>
              </div>
            </div>
        </div>

        @empty
          <div class="col-12 animate">{{ __('what_we_do.no_data') }}</div>
        @endforelse
    </div>

  </section>
</div>



<!-- Modal -->
@foreach($weDos as $do)
<div class="modal fade" id="weDo{{ $do->id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="weDo{{ $do->id }}Label" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="weDo{{ $do->id }}Label">{{ __('what_we_do.do_title_'.$do->id) }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>{{ __('what_we_do.do_des_'.$do->id) }}</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-involved" data-dismiss="modal">{{ __('what_we_do.close') }}</button>
        </div>
      </div>
    </div>
</div>
@endforeach
  