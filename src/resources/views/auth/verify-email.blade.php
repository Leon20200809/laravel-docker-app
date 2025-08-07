<x-guest-layout>

    <div class="max-w-xl mx-auto mb-16">
        <p class="mb-6 text-sm text-gray-600">
            登録を完了するには、メールアドレスの確認が必要です。<br>
            確認メールを受信していない場合は、下のボタンから再送信できます。
        </p>

        @if (session('status') === 'verification-link-sent')
            <div class="mb-6 text-green-600">
                確認メールを再送信しました。
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="flex justify-center mb-6">
            @csrf
            <button type="submit"
                class="px-8 py-2 bg-indigo-600 text-white font-semibold rounded hover:bg-indigo-700 transition">
                確認メールを再送信
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="flex justify-center">
            @csrf
            <button type="submit" class="text-sm text-gray-600 hover:underline">
                ログアウト
            </button>
        </form>
    </div>

</x-guest-layout>
