@extends('backend.layout.master')
@section('title', 'Membership Pricing')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Membership Pricings</h3>
                        </div>
                        <button type="button" style="float: right" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#createPricing">Create New</button>
                    </div>

                    @if(session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session()->get('success') }}
                        </div>
                    @endif

                    @if(session()->has('danger'))
                        <div class="alert alert-danger" role="alert">
                            {{ session()->get('danger') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th width="20%">Title</th>
                                <th>Price (BDT)</th>
                                <th>Duration</th>
                                <th width="35%">Facilities</th>
                                <th width="15%">Actions</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($pricings as $plan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $plan->price_table }}</td>
                                    <td>{{ $plan->price }}</td>
                                    <td>{{ 
                                        ($plan->duration == '15' ? 'Fifteen Days' : ($plan->duration == '30' ? 'One Month' : ($plan->duration == '91' ? 'Three Months' : ($plan->duration == '182' ? 'Six Months' : ($plan->duration == '365' ? 'One Year': ($plan->duration == '730' ? 'Two Year' : $plan->duration.' ForceInsert')))))) 
                                     }}</td>
                                    <td>{{ $plan->fecilities }}</td>
                                    <td>
                                        <a data-id={{ $plan->id }} class="btn btn-sm planEdit btn-flickr"><i class="fa fa-edit"></i></a>

                                        <a href="{{ route('delete.membership.plan',[$plan->id]) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center">No Data Found</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>

<!-- Insert Plan Modal -->
<div class="modal fade" id="createPricing" tabindex="-1" role="dialog" aria-labelledby="createPricingLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createPricingTitle">Membership Pricing</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ old('store.pricing') }}" method="post">
          @csrf
        <div class="modal-body">
            <div class="form-group">
                <label>Pricing Title</label>
                <input type="text" placeholder="" name="price_table" value="{{ old('price_table') }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Pricing</label>
                <input type="number" placeholder="30" name="price" value="{{ old('price') }}" class="form-control">
                <small>Pricing Amount Are Counting On BDT Currency</small>
            </div>
            <div class="form-group">
                <label>Duration</label>
                <select name="duration" style="width:100%; padding: 10px">
                    <option selected disabled>Select Pricing Duration</option>
                    <option value="15" {{ (old('duration') == '15') ? 'selected' : '' }}>Fifteen Days</option>
                    <option value="30" {{ (old('duration') == '30') ? 'selected' : '' }}>One Month</option>
                    <option value="91" {{ (old('duration') == '91') ? 'selected' : '' }}>Three Months</option>
                    <option value="182" {{ (old('duration') == '182') ? 'selected' : '' }}>Six Months</option>
                    <option value="365" {{ (old('duration') == '365') ? 'selected' : '' }}>One Year</option>
                    <option value="730" {{ (old('duration') == '730') ? 'selected' : '' }}>Two Years</option>
                </select>
            </div>

            <div class="form-group">
                <label>Facilities</label>
                <textarea class="form-control" name="fecilities" placeholder="Write Your Facilities for The Membership" maxlength="250">{{ old('fecilities') }}</textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Create</button>
        </div>

      </form>

      
    </div>
  </div>
</div>



<!-- Edit Plan Modal -->
<div class="modal fade" id="editPlanModal" tabindex="-1" role="dialog" aria-labelledby="editPlanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editPlanModalLabelTitle">Membership Plan Edit</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="{{ route('update.membership') }}" method="post">
            @csrf
        
        <input type="hidden" id="editablePlanID" name="id">

        <div class="modal-body">
            <div class="form-group">
                <label>Pricing Title</label>
                <input type="text" id="editablePlanName" placeholder="" name="price_table" value="" class="form-control">
            </div>
            <div class="form-group">
                <label>Pricing</label>
                <input type="number" id="editablePlanPrice" placeholder="30" name="price" value="" class="form-control">
                <small>Pricing Amount Are Counting On BDT Currency</small>
            </div>
            <div class="form-group">
                <label>Duration</label>
                <select id="editableDuration" name="duration" style="width:100%; padding: 10px">
                    <option value="15">Fifteen Days</option>
                    <option value="30">One Month</option>
                    <option value="91">Three Months</option>
                    <option value="182">Six Months</option>
                    <option value="365">One Year</option>
                    <option value="730">Two Years</option>
                </select>
            </div>

            <div class="form-group">
                <label>Facilities</label>
                <textarea class="form-control" id="editablePlanFacilities" name="fecilities" placeholder="Write Your Facilities for The Membership" maxlength="250"></textarea>
            </div>
        </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Update</button>
          </div>
  
        </form>
  
        
      </div>
    </div>
</div>

@endsection


@section('script')

<script>
    $(".planEdit").click(function(){
        var id = $(this).data("id");
        $('#editPlanModal').modal('show');
        $('#editablePlanID').val(id);
        editPlanData(id);
    })

    function editPlanData(id){
        axios.get('membership-plan-data/'+id)
        .then(function(response){
            var data = response.data;
            $('#editablePlanName').val(data.price_table);
            $('#editablePlanPrice').val(data.price);
            $('#editablePlanFacilities').html(data.fecilities);
            $('#editableDuration').find('option[value=' + data.duration + ']').attr("selected",true);
        })
        .catch(function(error){
            console.log('Something Went Wrong');
        })
    }
</script>

@endsection
