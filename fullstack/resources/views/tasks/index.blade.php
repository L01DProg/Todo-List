@extends("layouts.app")

@section('content')
    <div class="card mt-5">
        <div class="card-header"><h4>Task List</h4></div>
        <div class="card-body">

            @session("success")
            <div class="alert alert-success">{{ $value }}</div>
            @endsession

            <a href="{{route('tasks.create')}}" class="btn btn-success btn-sm mb-3"><i class="fa fa-plus"></i> Create Task</a>
            <table class="table table-stripped table-bordered">
                <thead>
                    <tr>
                        <th width="50px">ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th width="250px">Action</th>
                    </tr>
                </thead>
                <tbody>
                        @foreach ($tasks as $task)
                            <tr>
                                <td>{{$task->id}}</td>
                                <td>{{$task->title}}</td>
                                <td>{{$task->description}}</td>
                                <td>
                                    <form action="{{route('tasks.delete', $task->id)}}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                    <a href="{{route('tasks.show', $task->id)}}" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i>View</a>
                                    <a href="{{route('tasks.edit', $task->id)}}" class="btn btn-info btn-sm"><i class="fa fa-pencil "></i>Edit</a>
                                    
                                        <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Delete</button>
                                    </form>
                                </td>
                            </tr>    
                        @endforeach
                    </tbody>
            </table>
            <form action="{{route('pages.logout')}}" method="POST">
                @csrf
                <button class="btn btn-success btn-sm"><i class="fa fa-arrow-left"></i>Logout</button>
            </form>
        </div>
    </div>
@endsection