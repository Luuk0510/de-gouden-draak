<header>
<div class="flex items-center h-20">
    <div class="flex-shrink-0">
        <img src="/images/goodpay.png" class="h-20" alt="goodpay logo">
    </div>

    <div class="flex-grow flex justify-center space-x-4">
        <x-header-button routeName="register-index" buttonName="register.register"/>
        <x-header-button routeName="register-dishes" buttonName="register.dishes"/>
        <x-header-button routeName="register-sales" buttonName="register.sales"/>
    </div>

    <div class="flex-shrink-0">
        <form method="POST" action="{{ route('logout') }}" class="flex">
            @csrf
            <button type="submit" class="w-56 py-2 inline-flex items-center justify-center gap-x-2 text-xl font-bold rounded-lg border border-transparent bg-blue-100 text-blue-800 hover:bg-blue-200 focus:outline-none focus:bg-blue-200 disabled:opacity-50 disabled:pointer-events-none transition">
                {{ __('register.log_out') }}
            </button>
        </form>
    </div>
</div>
<hr class="mt-1 border-blue-500 border-2 rounded">
</header>
