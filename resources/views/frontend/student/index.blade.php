@extends('layouts.app')
@section('title','Student Profile')
@section('content')

<div class="container">
	<div class="row">
		<div class="col-md-2 col-lg-2 col-12">
			<ul>
				{{-- <li><a href="">Update Profile</a></li> --}}
				<li><a href="{{ url('start/exam/now') }}" style="color: red; font-size: 20px">Exam Link</a></li>
			</ul>
		</div>

		<div class="col-md-10 col-lg-10 col-12">
			<h2>Student Profile Info</h2>
			<table class="table table-bordered">
				<tr>
					<th>Student Name</th>
					<th>Email Address</th>
					<th>Phone Number</th>
				</tr>

				<tr>
					<td>{{ Auth::user()->name }}</td>
					<td>{{ Auth::user()->email }}</td>
					<td>{{ Auth::user()->phone_number }}</td>
				</tr>
			</table>
		</div>
	</div>
</div>

@endsection