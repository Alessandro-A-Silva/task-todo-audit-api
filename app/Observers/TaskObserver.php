<?php

namespace App\Observers;

use App\Models\Task;
use AuditService;
use Illuminate\Support\Facades\Auth;

class TaskObserver
{   
    public function __construct(protected AuditService $auditService){}
    /**
     * Handle the Task "created" event.
     */
    public function created(Task $task): void
    {
        $this->auditService->log(
            user: Auth::user(),
            model: $task,
            action: 'created',
            new: $task->only(['title','status','priority','due_date','assigned_to',])
        );
    }

    /**
     * Handle the Task "updated" event.
     */
    public function updated(Task $task): void
    {
        $dirty = $task->getDirty();

        $oldValues = array_intersect_key($task->getRawOriginal(), $dirty);
        $newValues = $dirty;

        unset($oldValues['updated_at'], $newValues['updated_at']);

        if(!empty($newValues)) {
            $this->auditService->log(
                user: Auth::user(),
                model: $task,
                action: 'uptaded',
                old: $oldValues,
                new: $newValues
            );
        }
    }

    /**
     * Handle the Task "deleted" event.
     */
    public function deleted(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "restored" event.
     */
    public function restored(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "force deleted" event.
     */
    public function forceDeleted(Task $task): void
    {
        //
    }
}
