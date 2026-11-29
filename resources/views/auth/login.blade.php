@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 bg-surface-container-lowest rounded-xl overflow-hidden soft-medical-shadow min-h-[700px]">
    {{-- The panel colour matches the artwork's background; its top and bottom edges fade so no seam shows. --}}
    <div class="hidden lg:flex flex-col justify-center items-center bg-[#d9effa] py-lg overflow-hidden">
        <img src="{{ asset('images/login-mother-baby.webp') }}" alt="A mother holding her sleeping newborn beside a health monitor" width="1200" height="872"
             class="w-full h-auto select-none pointer-events-none [mask-image:linear-gradient(to_bottom,transparent,black_12%,black_82%,transparent)]">
        <div class="text-center max-w-md px-xl">
            <div class="mb-md flex justify-center items-center gap-3 select-none">
                <img src="{{ asset('icons/icon-192.png') }}" alt="" class="w-10 h-10 rounded-xl shadow-sm">
                <span class="font-label-md text-label-md text-on-surface-variant">Barangay Bicao Health Station</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-primary mb-sm">Maternal Health Hub</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant">Dedicated to the well-being of mothers and children in our community with professional, modern care.</p>
            <div class="mt-lg flex flex-wrap justify-center gap-sm">
                <div class="flex items-center gap-xs px-sm py-xs bg-surface-container-lowest rounded-full border border-outline-variant/30 text-primary">
                    <span class="material-symbols-outlined text-[18px]">verified_user</span>
                    <span class="font-label-sm text-label-sm">Secure Data</span>
                </div>
                <div class="flex items-center gap-xs px-sm py-xs bg-surface-container-lowest rounded-full border border-outline-variant/30 text-secondary">
                    <span class="material-symbols-outlined text-[18px]">favorite</span>
                    <span class="font-label-sm text-label-sm">Community Focus</span>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col justify-center p-md md:p-xl lg:px-xl">
        <div class="mb-lg lg:hidden flex flex-col items-center text-center">
            <img src="{{ asset('icons/icon-192.png') }}" alt="Maternal Health Hub" class="w-14 h-14 rounded-2xl soft-medical-shadow mb-sm select-none">
            <h2 class="font-headline-md text-headline-md text-primary">Maternal Health Hub</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-xs">Barangay Bicao Health Station</p>
        </div>
        <div class="max-w-md w-full mx-auto">
            <header class="mb-xl text-left">
                <h2 class="font-headline-md text-headline-md text-on-surface mb-xs">Welcome Back</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Please sign in to access the Monitoring System</p>
            </header>

            @if ($errors->any())
                <div class="mb-md p-sm bg-error-container text-on-error-container rounded-lg font-body-sm text-body-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-md">
                @csrf

                <div class="space-y-xs">
                    <label class="block font-label-md text-label-md text-on-surface" for="role">Select Your Role</label>
                    <div class="relative">
                        <select class="w-full h-12 pl-10 pr-md bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary focus:border-primary transition-all appearance-none cursor-pointer" id="role" name="role" required>
                            <option value="admin">Healthcare Worker</option>
                            <option value="user">Patient</option>
                        </select>
                        <span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-on-surface-variant">badge</span>
                        <span class="material-symbols-outlined absolute right-sm top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant">expand_more</span>
                    </div>
                </div>

                <div class="space-y-xs">
                    <label class="block font-label-md text-label-md text-on-surface" for="email">Email Address</label>
                    <div class="relative">
                        <input class="w-full h-12 pl-10 pr-md bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary focus:border-primary transition-all" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" autocomplete="username" required autofocus>
                        <span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-on-surface-variant">person</span>
                    </div>
                </div>

                <div class="space-y-xs">
                    <div class="flex justify-between items-center">
                        <label class="block font-label-md text-label-md text-on-surface" for="password">Password</label>
                    </div>
                    <div class="relative">
                        <input class="w-full h-12 pl-10 pr-12 bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary focus:border-primary transition-all" id="password" type="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
                        <span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-on-surface-variant">lock</span>
                        <button class="absolute right-sm top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors" type="button" onclick="togglePassword()">
                            <span class="material-symbols-outlined" id="toggleIcon">visibility</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-xs cursor-pointer group">
                        <input class="w-5 h-5 border-2 border-outline rounded focus:ring-2 focus:ring-primary checked:bg-primary checked:border-primary transition-all" type="checkbox" name="remember" id="remember">
                        <span class="font-body-sm text-body-sm text-on-surface-variant group-hover:text-on-surface">Remember me</span>
                    </label>
                    <button type="button" class="font-label-md text-label-md text-secondary hover:underline transition-all" onclick="document.getElementById('forgot-help').classList.toggle('hidden')" aria-controls="forgot-help">Forgot password?</button>
                </div>
                <p id="forgot-help" class="hidden font-body-sm text-body-sm text-on-surface-variant bg-surface-container-low rounded-lg p-sm">Ask the staff at Barangay Bicao Health Station to reset it. They will give you a temporary password that you can change after signing in.</p>

                <button class="w-full h-12 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 active:scale-[0.98] transition-all flex items-center justify-center gap-sm" type="submit">
                    Sign In to Portal
                    <span class="material-symbols-outlined">login</span>
                </button>
            </form>

            <footer class="mt-xl text-center space-y-md">
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Need an account? Ask the staff at <span class="text-primary font-bold">Barangay Bicao Health Station</span>.
                </p>
                <div class="pt-lg border-t border-outline-variant/30">
                    <p class="font-label-sm text-label-sm text-outline flex items-center justify-center gap-xs">
                        <span class="material-symbols-outlined text-[14px]">copyright</span>
                        {{ date('Y') }} Maternal Health Hub. All rights reserved.
                    </p>
                </div>
            </footer>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword() {
        const passInput = document.querySelector('#password');
        const icon = document.querySelector('#toggleIcon');
        if (passInput.type === 'password') {
            passInput.type = 'text';
            icon.textContent = 'visibility_off';
        } else {
            passInput.type = 'password';
            icon.textContent = 'visibility';
        }
    }

    const formInputs = document.querySelectorAll('input, select');
    const mainCard = document.querySelector('.soft-medical-shadow');
    formInputs.forEach(input => {
        input.addEventListener('focus', () => {
            mainCard.style.boxShadow = '0px 10px 40px rgba(0, 71, 141, 0.1)';
        });
        input.addEventListener('blur', () => {
            mainCard.style.boxShadow = '0px 4px 20px rgba(145, 158, 171, 0.15)';
        });
    });
</script>
@endpush
