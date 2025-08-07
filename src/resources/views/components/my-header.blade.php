<header>
    <div class="mx-auto max-w-[1200px] bg-red-400 p-5" >
        <h1>俺のアプリ</h1>
        @auth()
            <div class="text-center"> {{ Auth::user()->name }} さん</div>
        @endauth
    </div>
    @f
</header>