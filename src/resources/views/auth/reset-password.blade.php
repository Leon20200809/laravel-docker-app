<x-guest-layout>

    <form method="POST" action="{{ route('password.store') }}" class="mb-16 max-w-xl mx-auto">
        @csrf

        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <div class="mb-4">
            <label for="email" class="block">メールアドレス</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring focus:ring-indigo-200">
        </div>

        <div class="mb-4">
            <label for="password" class="block">新しいパスワード</label>
            <input type="password" name="password" id="password" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring focus:ring-indigo-200">
        </div>

        <div class="mb-6">
            <label for="password_confirmation" class="block">パスワード再入力</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring focus:ring-indigo-200">
        </div>

        <div class="flex justify-center">
            <button type="submit"
                class="px-8 py-2 bg-indigo-600 text-white font-semibold rounded hover:bg-indigo-700 transition">
                パスワードをリセット
            </button>
        </div>
    </form>

</x-guest-layout>