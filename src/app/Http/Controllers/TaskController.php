<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // 一覧表示
    public function index(){
        // $tasks = Task::all();
        $tasks = Task::where('user_id', Auth::id())->get();
        return view('tasks.index', compact('tasks'));
    }

    // 作成フォーム
    public function create() {
        return view('tasks.create');
    }

    // 新規保存
    public function store(Request $request){
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'boolean',
            'due_date' => 'nullable|date',
        ]);

        $validated['user_id'] = Auth::id();

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'タスクを追加しました！');
    }

    // 編集フォーム
    public function edit(Task $task){
        return view('tasks.edit', compact('task'));
    }

    // 更新
    // 特定のタスクのデータを取得し、それを編集フォームのビューに渡す役割
    public function update(Request $request, Task $task){
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'boolean',
            'due_date' => 'nullable|date',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'タスクを更新しました');

    }

    // タスク完了のトグルボタン
    public function toggleStatus(Task $task){

        // ログインユーザのタスク以外ははじく
        if($task->user_id !== Auth::id()){
            abort(403);
        }
        
        $task->status = !$task->status;
        $task->save();

        return redirect()->route('tasks.index')->with('success', 'タスクの状態を更新しました');

    }

    // 削除
    public function destroy(Task $task){
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'タスクを削除しました');
    }

}
