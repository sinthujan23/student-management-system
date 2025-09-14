@extends('layout')
@section('content')
<div class="card">
<div class="card-header">Enrollment Page</div>
  <div class="card-body">
        <h5 class="card-title">Enrollment Number: {{ $batch->enroll_no }}</h5>
        <p class="card-text">Batch : {{ $batch->batch_id }}</p>
        <p class="card-text">Student : {{ $batch->student_id }}</p>
        <p class="card-text">Join Date : {{ $batch->join_date }}</p>
        <p class="card-text">Fee : {{ $batch->fee }}</p>
  </div>
       
    </hr>
  
  </div>
</div>
@endsection
