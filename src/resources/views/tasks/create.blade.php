<x-layouts.my-layout title="タスク作成" description="新しいタスクを追加します。">
    <h1 class="text-2xl font-bold mb-6">タスク作成</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium">タイトル</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                class="w-full border rounded px-3 py-2 mt-1" />
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">詳細</label>
            <textarea name="description" rows="4" class="w-full border rounded px-3 py-2 mt-1">{{ old('description') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="status" value="1" class="mr-2">
                完了済みにする
            </label>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">期限</label>
            <input type="date" name="due_date" value="{{ old('due_date') }}"
                class="w-full border rounded px-3 py-2 mt-1" />
        </div>

        <button type="submit"
            class="block mx-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-28 rounded">
            作成
        </button>
    </form>
</x-layouts.my-layout>