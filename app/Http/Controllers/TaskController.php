<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    //
    public function index()
    {
        $task = Task::all();
        return response()->json($task);
    }
    public function show($id)
    {
        $task = Task::findOrfail($id);
        return response()->json($task);
    }
    public function store(StoreTaskRequest $request)
    {

        $task = Task::create($request->validated());
        return response()->json($task, 200);
    }
    public function update(UpdateTaskRequest $request, $id)
    {
        $task = Task::findorfail($id);

        $task->update($request->validated());
        return response()->json($task);
    }
    public function destroy(Request $request, $id)
    {
        $task = Task::find($id);
        $task->delete($request->all());
        return response()->json($task, 203);
    }
    public function task_get_user($id){
        $user=Task::findOrfail($id)->user;
        return response()->json($user);
    }
    public function addCategoryToTask(Request $request,$task_id){
      $task=  Task::findOrfail($task_id);
      $task->categories()->attach($request->category_id);
      $categ=Task::findorfail($task_id)->categories;
      return response()->json([
        'message'=>'success',
        'data'=>$task,
        'categ'=>$categ
      ],200);
    }
}
