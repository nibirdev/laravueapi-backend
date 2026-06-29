<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Http\Resources\TaskCollection;
use App\Models\Task;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class TaskController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request)
    {
        $query = Task::query()->with('user');

        if ($request->user()->isAdmin()) {
            // admin sees all
        } else {
            $query->where('user_id', $request->user()->id);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority') && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $sortBy  = in_array($request->sort_by, ['created_at', 'title', 'priority'])
            ? $request->sort_by : 'created_at';
        $sortDir = $request->sort_dir === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $sortDir);

        $tasks = $query->paginate($request->get('per_page', 5));

        return new TaskCollection($tasks);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'required|string|min:3|max:255',
            'status'     => 'in:pending,done',
            'priority'   => 'in:low,medium,high',
            'attachment' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt',
        ]);

        $data = [
            'title'    => $validated['title'],
            'status'   => $validated['status'] ?? 'pending',
            'priority' => $validated['priority'] ?? 'medium',
            'user_id'  => $request->user()->id,
        ];

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('attachments', 'public');
            $data['attachment']      = $path;
            $data['attachment_name'] = $file->getClientOriginalName();
            $data['attachment_type'] = $file->getMimeType();
            $data['attachment_size'] = $file->getSize();
        }

        $task = Task::create($data);

        return $this->created(
            new TaskResource($task->load('user')),
            'Task created successfully'
        );
    }

    public function show(Request $request, Task $task)
    {
        if ($request->user()->isUser() && $task->user_id !== $request->user()->id) {
            return $this->forbidden();
        }

        return $this->success(
            new TaskResource($task->load('user'))
        );
    }

    public function update(Request $request, Task $task)
    {
        if ($request->user()->isUser() && $task->user_id !== $request->user()->id) {
            return $this->forbidden();
        }

        $validated = $request->validate([
            'title'      => 'sometimes|string|min:3|max:255',
            'status'     => 'sometimes|in:pending,done',
            'priority'   => 'sometimes|in:low,medium,high',
            'attachment' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt',
        ]);

        $data = collect($validated)->except('attachment')->toArray();

        if ($request->hasFile('attachment')) {
            // Delete old file
            if ($task->attachment) {
                \Storage::disk('public')->delete($task->attachment);
            }

            $file = $request->file('attachment');
            $path = $file->store('attachments', 'public');

            $data['attachment']      = $path;
            $data['attachment_name'] = $file->getClientOriginalName();
            $data['attachment_type'] = $file->getMimeType();
            $data['attachment_size'] = $file->getSize();
        }

        // Remove attachment
        if ($request->input('remove_attachment') === 'true' && $task->attachment) {
            \Storage::disk('public')->delete($task->attachment);
            $data['attachment']      = null;
            $data['attachment_name'] = null;
            $data['attachment_type'] = null;
            $data['attachment_size'] = null;
        }

        $task->update($data);

        return $this->success(
            new TaskResource($task->load('user')),
            'Task updated successfully'
        );
    }

    public function destroy(Request $request, Task $task)
    {
        if ($request->user()->isUser() && $task->user_id !== $request->user()->id) {
            return $this->forbidden();
        }

        // Delete file from storage
        if ($task->attachment) {
            \Storage::disk('public')->delete($task->attachment);
        }

        $task->delete();

        return $this->success(null, 'Task deleted successfully');
    }
}
