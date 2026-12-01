<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Requests\CompleteTaskRequest;
use App\Http\Controllers\Controller;
use App\Models\Task;

class CompleteTaskController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(CompleteTaskRequest $request, Task $task)
    {
        $task->is_completed= $request->is_completed;
        $task->save();

        return $task->toResource();
    }
}
