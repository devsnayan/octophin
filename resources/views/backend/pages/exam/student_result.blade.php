@extends('backend.layout.master')

@section('title', 'Exam Result - Octophin')

@section('main')

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.22/datatables.min.css"/>
    
    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Exam Title: {{ $results[0]->exam_title }}</h3>
                        </div>
                        <a href="{{ route('exam.result') }}" style="float: right" class="btn btn-sm btn-warning">Back</a>
                    </div>

                    <div class="panel-body" style="margin-top: 25px;">
                        <div style="margin-bottom: 25px">
                            <h4>Exam Marks: {{ $results[0]->exam_mark }}</h4>
                            <h4>Pass Marks: {{ $exam->pass_mark }}</h4>
                            @if($passRatio >= 50)
                                <h4 style="color: green">Pass Ratio: {{ number_format($passRatio,2,'.',',').'%' }}</h4>
                            @else
                                <h4 style="color: red">Pass Ratio: {{ number_format($passRatio,2,'.',',').'%' }}</h4>
                            @endif
                                 
                        </div>
                        
                        <table class="table table-bordered text-center">
                            <thead>
                            <tr>
                                <th class="text-center">#SL</th>
                                <th class="text-center">Student Code</th>
                                <th class="text-center">Student Name</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Mark</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">View Certificate</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($results as $result)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $result->unique_id }}</td>
                                    <td>{{ $result->student_name }}</td>
                                    <td>{{ $result->student_in_result->email ?? '' }}</td>
                                    <td>{{ $result->marks }}</td>
                                    <td>{{ $result->status }}</td>
                                    <td>
                                        @if($result->status == 'PASS')
                                            <a href="{{ url('certificate/'.$result->unique_id) }}" target="_blank" class="btn btn-success">Certificate</a>
                                        @else
                                            <span style="color:red">---</span>   
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="text-align: center">No Data Found</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>

                       {{--  <div style="float:right">
                            {{ $results->links() }}
                        </div> --}}

                    </div>
                </div>

            </div>

        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>

<script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.22/datatables.min.js"></script>
    <script>
        $('table').dataTable();

    </script>    

@endsection
