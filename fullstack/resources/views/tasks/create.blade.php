@extends('layouts.app')

@section('content')
        <div class="card mt-5">
            <div class="card-header"><h4>Task Create</h4></div>
           
               
            <div class="card-body">
                <a href="{{route('tasks.index')}}" class="btn btn-info btn-sm mb-3"><i class="fa fa-arrow-left"></i>Back</a>

                
                <form action="{{route('tasks.store')}}" method="POST">
                    @csrf 

                    @auth('user')
                    <div class="mt-2">
                        <label for="">Title</label>
                        <input type="text" name="title" placeholder="title" class="form-control">
                        @error("title")
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mt-2">
                        <label for="">Description</label>
                        <input type="text" name="description" placeholder="description" class="form-control">
                        @error("description")
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mt-2">
                        <button class="btn btn-success btn-sm" type="submit"><i class="fa fa-save"></i>Submit</button>
                    </div>
                </form>

                @endauth

        </div>
    </div>
@endsection