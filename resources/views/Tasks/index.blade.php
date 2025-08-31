@extends('layouts.app')
@extends('layouts.navigation')

@section('title')
    Index    
@endsection

@section('content')
        <h3 class="text-center mb-4">
          <i class="fa-solid fa-square-check text-primary"></i>
          <a href="http://127.0.0.1:8000" class="text-decoration-none text-primary">My Todo-s</a>
        </h3>
      <form action="{{route('tasks.store')}}" method="post">
        @csrf
        <!-- Add new -->
        <div class="input-group mb-4 shadow-sm">
          <input type="text" style="border-radius: 5px" class="form-control" placeholder="Add new..." name="task">
          <input type="date" style="width: 145px; border-radius:5px;" class="btn btn-outline-secondary" name="date">
          <button type="submit" class="btn btn-primary" style="border-radius: 5px">ADD</button>
        </div>
      </form>

      <!-- Filter + Sort -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <form action="{{route('tasks.filter')}}" method="post">
          @csrf
          <div>
            {{-- <label class="me-2">Filter</label> --}}
            <select class="form-select d-inline-block w-auto" name="status" onchange="this.form.submit()">
              <option disabled selected>Filter by</option>
              <option value="all">All</option>
              <option value="completed">Completed</option>
              <option value="pending">Pending</option>
            </select>
          </div>
        </form>
        <form action="{{route('tasks.sort')}}" method="get">
          <div>
            {{-- <label class="me-2">Sort</label> --}}
            <select class="form-select d-inline-block w-auto" name="sort" onchange="this.form.submit()">
              <option disabled selected>Sort by</option>
              <option value="asc">Deadline asccending</option>
              <option value="desc">Deadline descending</option>
            </select>
            {{-- <button class="btn btn-outline-success ms-2"><i class="fa-solid fa-arrow-down-wide-short"></i></button> --}}
          </div>
        </form>
      </div>

      @foreach ($tasks as $task)  
      <!-- Todo list -->
      <div class="todo-item">
        <form action="{{route('tasks.update' , $task->id)}}" method="post">
          @csrf
          @method('PUT')
          @if($task->status !== 'completed')
            <input style="margin-top: 17px;" type="checkbox" name="status" onchange=" this.style.visibility = 'hidden'; alert('Congrats! Task completed successfully!'); this.form.submit();">
          @else
            <input type="checkbox" style= "visibility:hidden;">
            
          @endif
        </form>
        <div class="todo-text">{{$task->task_name}}</div>
        <div class="todo-text">{{$task->status}}</div>
        <div class="todo-date"><i class="fa-regular fa-circle-info me-1"></i>{{$task->deadline}}</div>
        <a href="{{route('tasks.edit' , $task->id)}}" class="icon-btn text-primary me-2"><i class="fa-solid fa-pen"></i></a>
        <form action="{{route('tasks.destroy' , $task->id)}}" method="post">
          @csrf
          @method('DELETE')
          <button type="submit" class="icon-btn text-danger" style="border: none; background: none; margin-top: 15px;"><i class="fa-solid fa-trash"></i></button>
        </form>
      </div>
      @endforeach

@endsection

  
  