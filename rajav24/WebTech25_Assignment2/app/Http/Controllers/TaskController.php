<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{

    // creates task 
    public function create(Request $request)
    {
        $data = $request->validate([
            'name'=>'required',
            'description'=>'required',
            'time'=>'nullable',
            'date'=>'nullable'
        ]);
        // "Task" is the model were using / adding the data 
            Task::create($data);
            return redirect(route('showcasepage'))->with('success','Entity added successfully');
    }

    // showcases all information in index page
    public function showcase()
    {
        $task = Task::all();
        return view('index',['tasks' =>$task]);
    }

    // edit view
    public function edit(Task $task){
        return view('editpage', ['task'=>$task]); // setting "task" to be equal the $task variable, and the task will be used in the view
    }

    // edit task
    public function update(Task $task, Request $request)
    {
         $data = $request->validate([
            'name'=>'required',
            'description'=>'required',
            'time'=>'nullable',
            'date'=>'nullable'
        ]);
        // the task will be updated with the new data information
        $task->update($data);
        return redirect(route('showcasepage'))->with('success','Entity updated successfully');
    }
    
    // delete task
    public function delete(Task $task){
        $task->delete();
        return redirect(route('showcasepage'))->with('success','Entity deleted successfully');
    }

    // show all information
    public function showmore(Task $task){
        return view('showmorepage',['task'=>$task]);
    }

}
