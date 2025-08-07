<x-guest-layout>

    <form method="POST" action="{{ route('login') }}" class="mb-16 max-w-xl mx-auto">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="block">メールアドレス</label>
            <input type="email" name="email" id="email" required autofocus 
            class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring focus:ring-indigo-200">
        </div>

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block">パスワード</label>
            <input type="password" name="password" id="password" required
            class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring focus:ring-indigo-200">
        </div>

        <!-- Login button -->
        <div class="flex justify-center">
            <button type="submit"
            class="px-8 py-2 bg-indigo-600 text-white font-semibold rounded hover:bg-indigo-700 transition">ログイン</button>
        </div>
    </form>

    <div class="mt-4 flex justify-between">
        <a href="{{ route('register') }}" class="text-sm text-blue-600 hover:underline">
            新規登録はこちら
        </a>

        <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">
            パスワードを忘れた方はこちら
        </a>
    </div>

</x-guest-layout>
