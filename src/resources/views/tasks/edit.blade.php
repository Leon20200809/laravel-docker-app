<x-layouts.my-layout title="タスク作成" description="新しいタスクを追加します。">
    <h1 class="text-2xl font-bold mb-6">タスク編集</h1>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block font-bold">タイトル</label>
            <input type="text" name="title" id="title"
                class="w-full border rounded p-2"
                value="{{ old('title', $task->title) }}">
        </div>

        <div>
            <label for="description" class="block font-bold">詳細</label>
            <textarea name="description" id="description"
                class="w-full border rounded p-2">{{ old('description', $task->description) }}</textarea>
        </div>

        <div>
            <label class="inline-flex items-center">
                <input type="checkbox" name="status" value="1"
                    class="mr-2"
                    {{ old('status', $task->status) ? 'checked' : '' }}>
                完了
            </label>
        </div>

        <div>
            <label for="due_date" class="block font-bold">期限日</label>
            <input type="date" name="due_date" id="due_date"
                class="w-full border rounded p-2"
                value="{{ old('due_date', \Carbon\Carbon::parse($task->due_date)->format('Y-m-d')) }}">
        </div>

        <div>
            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                更新する
            </button>
        </div>
    </form>
</x-layouts.my-layout>