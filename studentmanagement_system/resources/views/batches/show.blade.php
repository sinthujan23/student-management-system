@extends('layout')
@section('content')
<div class="card">
<div class="card-header">Batches Page</div>
  <div class="card-body">
        <h5 class="card-title">Batch_Name : {{ $batch->name }}</h5>
        <p class="card-text">course_name : {{ $batch->course_id }}</p>
        <p class="card-text">start_date : {{ $batch->start_date }}</p>
  </div>
       
    </hr>
  
  </div>
</div>
@endsection
