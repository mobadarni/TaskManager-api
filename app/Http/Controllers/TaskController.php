<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    // GET /api/tasks?search=&status=&page=
    public function index(Request $request)
    {
        $q = Task::query();

        if ($search = $request->string('search')->toString()) {
            $q->where(function($qq) use ($search) {
                $qq->where('title','like',"%{$search}%")
                   ->orWhere('description','like',"%{$search}%");
            });
        }

        if ($status = $request->string('status')->toString()) {
            $q->where('status', $status);
        }

        // Ordered for stable UI; paginated as required
        $tasks = $q->orderBy('order')
                   ->orderByDesc('created_at')
                   ->paginate(10)
                   ->withQueryString();

        return TaskResource::collection($tasks);
    }

    // POST /api/tasks
    public function store(StoreTaskRequest $request)
    {
        // Put new tasks at the end by default
        $max = Task::max('order') ?? 0;
        $data = $request->validated();
        $data['order'] = $data['order'] ?? ($max + 1);

        $task = Task::create($data);
        return (new TaskResource($task))->response()->setStatusCode(201);
    }

    // GET /api/tasks/{task}
    public function show(Task $task)
    {
        return new TaskResource($task);
    }

    // PUT /api/tasks/{task}
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());
        return new TaskResource($task);
    }

    // DELETE /api/tasks/{task}
    public function destroy(Task $task)
    {
        $task->delete();
        return response()->noContent();
    }

    // PATCH /api/tasks/reorder
    // body: { "order": [ {"id": 5, "order": 0}, {"id": 2, "order": 1}, ... ] }
    public function reorder(Request $request)
    {
        $data = $request->validate([
            'order' => ['required','array','min:1'],
            'order.*.id' => ['required','integer','exists:tasks,id'],
            'order.*.order' => ['required','integer','min:0'],
        ]);

        // Update in chunks for efficiency
        foreach ($data['order'] as $row) {
            Task::whereKey($row['id'])->update(['order' => $row['order']]);
        }

        // Return fresh ordered list (first page)
        $tasks = Task::orderBy('order')->orderByDesc('created_at')->paginate(10);
        return TaskResource::collection($tasks);
    }
}
