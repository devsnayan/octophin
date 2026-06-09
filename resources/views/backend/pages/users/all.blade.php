@extends('backend.layout.master')

@section('title', 'Octophin Users')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>All Users</h3>
                        </div>
                        
                    </div>

                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>User Type</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->user_type.' '.$user->role }}</td>
                                    <td>
                                        @if(App\Models\UserInfo::where('user_id',$user->id)->count() > 0)
                                            <a href="{{ route('view.user_details',[$user->id]) }}" class="btn btn-sm btn-flickr"><i class="fa fa-eye"></i></a>
                                            <a href="{{ route('change.role',[$user->id]) }}" class="btn btn-sm btn-facebook"><i class="fa fa-edit"></i></a>
                                        @endif
                                        
                                        <a href="{{ route('remove.user',[$user->id]) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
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

@endsection
