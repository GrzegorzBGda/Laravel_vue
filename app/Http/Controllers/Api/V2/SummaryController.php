<?php
namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskSummaryResource;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    public function __invoke(Request $request)
    {
        $dueDate = $request->query('due_date');

        $tasks = $request->user()->tasksSummary(is_string($dueDate) ? $dueDate : null);

        return $tasks->mapToGroups(function ($item) {
            return [
                $item->is_completed ? 'completed' : 'uncompleted' => TaskSummaryResource::make($item),
            ];
        });
    }
}
