<!-- resources/views/components/task-header.blade.php -->
<header class="bg-blue-500 text-white p-4">
    <h1 class="text-2xl font-bold text-center">
        <a href="{{ route('tasks.index') }}">
            Laravelで作ったタスク管理アプリ
        </a>
    </h1>

    @auth()
        <div class="text-center my-5">
            ようこそ、<span class=""> {{Auth::user()->name}} </span>さん
            <span class="ml-4">メールアドレス： {{Auth::user()->email}} </span>
        </div>

        <nav class="flex justify-around m-5">
            {{-- タスク作成ボタン --}}
            <a href="{{ route('tasks.create') }}"
                class="text-sm px-3 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                タスク作成
            </a>

            {{-- ログアウトボタン --}}
            <form action="{{ route('logout')}}" method="post">
                @csrf
                <button type="submit" class="text-sm px-3 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                    ログアウト
                </button>
            </form>
        </nav>
        
    @endauth
</header>