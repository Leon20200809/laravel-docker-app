{{-- resources/views/tasks/index.blade.php --}}
<x-layouts.my-layout title="タスク一覧" description="タスクの確認をします。">

    {{-- メインコンテンツ（$slotに入る部分） --}}
    <div class="max-w-4xl mx-auto mt-10 px-4">

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">タイトル</th>
                    <th class="border px-4 py-2">期限</th>
                    <th class="border px-4 py-2">状態</th>
                    <th class="border px-4 py-2">操作</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td class="border px-4 py-2">{{ $task->title }}</td>
                        <td class="border px-4 py-2">{{ $task->due_date }}</td>
                        <td class="border px-4 py-2">
                            {{-- トグルボタン --}}
                            <form action="{{ route('tasks.toggle', $task->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-sm px-2 py-1 rounded 
                                    {{ $task->status ? 'bg-green-600 text-white' : 'bg-red-500 text-white' }}">
                                    {{ $task->status ? '完了 ☑' : '未完了 ☐' }}
                                </button>
                            </form>

                        </td>
                        <td class="border px-4 py-2 space-x-2">
                            <a href="{{ route('tasks.edit', $task->id) }}" class="text-blue-600 hover:underline">編集</a>

                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline-block" onsubmit="return confirm('本当に削除しますか？')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">削除</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-gray-500">タスクはありません。</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-layouts.my-layout>
