@extends('layouts.app')

@section('content')
    <div class="card mt-5">
        <div class="card-header"><h4>Task Show</h4></div>
        <div class="card-body">
            <a href="{{route('tasks.index')}}" class="btn btn-info btn-sm mb-3"><i class="fa fa-arrow-left"></i>Back</a>
            
            <div class="mt-4">
                <p><Strong>Title:</Strong>{{ $task->title }}</p>
                <p><Strong>Description:</Strong>{{ $task->description }}</p>
            </div>
            
        </div>
    </div>
@endsection