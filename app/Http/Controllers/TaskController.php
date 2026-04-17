<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator; // Import Validator

class TaskController extends Controller
{
    /**
     * Display a listing of the tasks.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tasks = Task::orderBy('created_at', 'desc')->get(); // Order by creation date
        return response(view('tasks.index', compact('tasks')));
    }

    /**
     * Show the form for creating a new task.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return response(view('tasks.create'));
    }

    /**
     * Store a newly created task in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'title' => 'required|max:255',
            'due_date' => 'nullable|date', // Added validation for due_date
        ]);

        if ($validator->fails()) {
            return response(redirect()->back()->withErrors($validator)->withInput());
        }

        // Create a new task
        $task = new Task();
        $task->title = $request->input('title');
        $task->due_date = $request->input('due_date'); // Save due_date
        $task->is_completed = false;
        $task->save();

        // Set a flash message for success
        Session::flash('success', 'Task created successfully!');

        // Redirect to the index page
        return redirect()->route('tasks.index');
    }

    /**
     * Show the form for editing the specified task.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return response(view('tasks.edit', compact('task')));
    }

    /**
     * Update the specified task in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Validate the request data
         $validator = Validator::make($request->all(), [
            'title' => 'required|max:255',
             'due_date' => 'nullable|date', // Added validation for due_date
        ]);

        if ($validator->fails()) {
            return response(redirect()->back()->withErrors($validator)->withInput());
        }
        // Find the task
        $task = Task::findOrFail($id);
        $task->title = $request->input('title');
         $task->due_date = $request->input('due_date'); // Update due_date
        $task->save();

        // Set a flash message for success
        Session::flash('success', 'Task updated successfully!');

        // Redirect to the index page
        return redirect()->route('tasks.index');
    }

    /**
     * Remove the specified task from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Find the task
        $task = Task::findOrFail($id);
        $task->delete();

        // Set a flash message for success
        Session::flash('success', 'Task deleted successfully!');

        // Redirect to the index page
        return redirect()->route('tasks.index');
    }

    /**
     * Mark the specified task as completed.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function complete($id)
    {
        $task = Task::findOrFail($id);
        $task->is_completed = true;
        $task->save();

         // Set a flash message for success
        Session::flash('success', 'Task completed successfully!');
        return redirect()->route('tasks.index');
    }
}
