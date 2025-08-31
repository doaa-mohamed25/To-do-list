<?php

namespace App\Http\Controllers;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(){
        // Logic to retrieve tasks from the database
        $tasks = Task::where('user_id' , Auth::id())->get();

        // Return the view with tasks data
        return view('tasks.index')->with('tasks', $tasks);
    }

    public function store(){
        //1- get data
        $task = request()->task;
        $date = request()->date;

        //2- store in database
        Task::create([
            'task_name' => $task,
            'status' => 'pending',
            'deadline' => $date,
            'user_id' => Auth::id()
        ]);

        //3- redirect to home
        return to_route('tasks.index');
    }

    public function edit(Task $task){
        return view('tasks.edit')->with('task', $task);
    }

    public function update(Request $request , $task){
        session()->put('task_selected_' . $task , $request->has('status'));

        $updated_task = Task::findorfail($task);
        //1- get data & update in the database
        if(isset(request()->new_task) ){
            $updated_task->update(['task_name' => request()->new_task]);
        }
        if(isset(request()->new_date) ){
            $updated_task->update(['deadline' => request()->new_date]);
        }
        if(isset(request()->status)){
            $updated_task->update(['status' => 'completed']);

        }
        
        //2- redirect to home
        return to_route('tasks.index');
    }

    public function destroy($task){
        //1- delete from database
        $task = Task::find($task);
        $task->delete();

        //2- redirect to home
        return to_route('tasks.index');
    }

    public function filter(){
        $status = request()->status;
        if($status == 'all'){
            $tasks = Task::where('user_id' , Auth::id())->get();
            return view('Tasks.index')->with('tasks' , $tasks);
        }
        $tasks = Task::where('status' , $status)->where('user_id' , Auth::id())->get();
        return view('Tasks.index')->with('tasks' , $tasks);
    }

    public function sort(Request $request){
        $type = request()->input('sort');
        if($type == 'asc'){
            $tasks = Task::orderBy('deadline' , 'asc')->where('user_id' , Auth::id())->get();
        }
        elseif($type == 'desc'){
            $tasks = Task::orderBy('deadline' , 'desc')->where('user_id' , Auth::id())->get();
        }
        else{
            $tasks = Task::where('user_id' , Auth::id())->get();
        }
        return view('Tasks.index')->with('tasks' , $tasks);
    }
}
