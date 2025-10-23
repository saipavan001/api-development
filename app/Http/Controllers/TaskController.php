<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class TaskController extends Controller
{
    // 🟢 GET /tasks — fetch all tasks
    public function index()
    {
        try {
            $tasks = Task::all();
            return response()->json($tasks, 200);
        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to fetch tasks.'], 500);
        }
    }

    // 🟢 POST /tasks — create a new task
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'nullable|string',
            ]);

            $task = Task::create($validated);

            return response()->json([
                'message' => 'Task created successfully!',
                'data' => $task
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'details' => $e->errors()
            ], 422);

        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to create task.'], 500);
        }
    }

    // 🟢 GET /tasks/{id} — fetch a single task
    public function show($id)
    {
        try {
            $task = Task::findOrFail($id);
            return response()->json($task, 200);

        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Task not found.'], 404);

        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to fetch task.'], 500);
        }
    }

    // 🟢 PUT /tasks/{id} — update a task
    public function update(Request $request, $id)
    {
        try {
            $task = Task::findOrFail($id);

            $validated = $request->validate([
                'title' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'nullable|string',
            ]);

            $task->update($validated);

            return response()->json([
                'message' => 'Task updated successfully!',
                'data' => $task
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Task not found.'], 404);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'details' => $e->errors()
            ], 422);

        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to update task.'], 500);
        }
    }

    // 🟢 DELETE /tasks/{id} — delete a task
    public function destroy($id)
    {
        try {
            $task = Task::findOrFail($id);
            $task->delete();

            return response()->json(['message' => 'Task deleted successfully!'], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Task not found.'], 404);

        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to delete task.'], 500);
        }
    }
}
