<x-guest-layout>

    <form method="POST" action="{{ route('register') }}" class="mb-16 max-w-xl mx-auto">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <label for="name" class="block">お名前</label>
            <input type="text" name="name" id="name" required autofocus
                class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring focus:ring-indigo-200">
        </div>

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="block">メールアドレス</label>
            <input type="email" name="email" id="email" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring focus:ring-indigo-200">
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block">パスワード</label>
            <input type="password" name="password" id="password" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring focus:ring-indigo-200">
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block">パスワード（確認）</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring focus:ring-indigo-200">
        </div>

        <!-- Register Button -->
        <div class="flex justify-center">
            <button type="submit"
                class="px-8 py-2 bg-indigo-600 text-white font-semibold rounded hover:bg-indigo-700 transition">
                新規登録
            </button>
        </div>
    </form>

    <div class="mt-4 text-center">
        <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:underline">
            ログインはこちら
        </a>
    </div>

</x-guest-layout>
