<x-guest-layout>

    <form method="POST" action="{{ route('password.confirm') }}" class="mb-16 max-w-xl mx-auto">
        @csrf

        <p class="mb-6 text-sm text-gray-600">
            セキュリティのため、続行するにはパスワードを再度入力してください。
        </p>

        <div class="mb-6">
            <label for="password" class="block">パスワード</label>
            <input type="password" name="password" id="password" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring focus:ring-indigo-200">
        </div>

        <div class="flex justify-center">
            <button type="submit"
                class="px-8 py-2 bg-indigo-600 text-white font-semibold rounded hover:bg-indigo-700 transition">
                確認
            </button>
        </div>
    </form>

</x-guest-layout>
