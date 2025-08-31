@extends('layouts.app')
@extends('layouts.navigation')

@section('title')
    Edit    
@endsection

@section('content')

    <h3 class="text-center mb-4">
        <i class="fa-solid fa-square-check text-primary"></i>
        <a href="http://127.0.0.1:8000" class="text-decoration-none text-primary">My Todo-s</a>
    </h3>

    <form action="{{route('tasks.update' , $task->id)}}" method="post">
        @csrf
        @method('PUT')
        <!-- Add new -->
        <div class="input-group mb-4 shadow-sm">
            <input type="text" style="border-radius: 5px" class="form-control" placeholder = "{{$task->task_name}}" name="new_task">
            <input type="date" style="width: 145px; border-radius:5px;" class="btn btn-outline-secondary" name="new_date">
            <button type="submit" class="btn btn-primary" style="border-radius: 5px">Update</button>
        </div>
    </form>
    
    
@endsection