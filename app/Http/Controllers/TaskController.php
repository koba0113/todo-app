<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
        /**
     * バリデーションルールとエラーメッセージ（追加・編集で共通）
     */
    private array $rules = [
        'name' => 'required|max:100',
    ];

    private array $messages = [
        'name.required' => 'タスク名を入力してください。',
        'name.max'      => 'タスク名は100文字以内で入力してください。',
    ];
    
        /**
     * GET /tasks  一覧表示
     */
        public function index()
    {
        $tasks = Task::where('status', false)
            ->orderBy('created_at', 'desc')
            ->get();

        $doneTasks = Task::where('status', true)
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('tasks.index', compact('tasks', 'doneTasks'));
    }


    /**
     * POST /tasks  新規登録
     */
    public function store(Request $request)
    {
               $validated = $request->validate([
            'name' => 'required|min:3|max:100|unique:tasks,name',
        ], [
            'name.required' => 'タスク名を入力してください。',
            'name.min'      => 'タスク名は3文字以上で入力してください。',
            'name.max'      => 'タスク名は100文字以内で入力してください。',
            'name.unique'   => 'そのタスクはすでに登録されています。',
        ]);

        Task::create([
            'name'   => $validated['name'],
            'status' => false,
        ]);

         return redirect()
            ->route('tasks.index')
            ->with('message', 'タスクを削除しました。')
            ->with('type', 'danger');
    }

    /**
     * GET /tasks/{task}/edit  編集フォーム表示
     */
    public function edit(Task $task): View
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * PUT /tasks/{id}  編集内容の保存
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
        ], [
            'name.required' => 'タスク名を入力してください。',
            'name.max'      => 'タスク名は100文字以内で入力してください。',
        ]);

        $task = Task::findOrFail($id);
        $task->name = $validated['name'];
        $task->save();

        return redirect()
        ->route('tasks.index')
        ->with('message', 'タスクを更新しました。');
    }

    /**
     * PATCH /tasks/{task}/complete  完了にする
     */
    public function complete(Task $task): RedirectResponse
    {
        $task->status = true;
        $task->save();

        return redirect()
        ->route('tasks.index')
        ->with('message', 'タスクを完了にしました。');
    }

    
    /**
     * DELETE /tasks/{id}  削除
     */
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()
        ->route('tasks.index')
        ->with('message', 'タスクを削除しました。');
    }

        /**
     * PATCH /tasks/{id}/undo  未完了に戻す
     */
    public function undo($id)
    {
        $task = Task::find($id);
        $task->status = false;
        $task->save();

        return redirect()
            ->route('tasks.index')
            ->with('message', 'タスクを未完了に戻しました。');
    }
    public function destroyCompleted()
    {
    $count = Task::deleteCompleted();

    return redirect()
        ->route('tasks.index')
        ->with('message', "完了済みタスクを {$count} 件削除しました。");
    }
}
