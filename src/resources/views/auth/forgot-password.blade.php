<x-guest-layout>
    <x-slot name="logo">
        <h1 class="text-xl font-bold">パスワード再設定</h1>
    </x-slot>

    <div class="mb-4 text-sm text-gray-600">
        登録メールアドレスを入力してください。パスワード再設定リンクをお送りします。
    </div>

    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="メールアドレス" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <button class="px-8 py-2 bg-indigo-600 text-white font-semibold rounded hover:bg-indigo-700 transition">
                再設定メールを送信
            </button>
        </div>
    </form>
</x-guest-layout>
