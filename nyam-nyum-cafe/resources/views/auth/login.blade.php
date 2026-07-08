<x-guest-layout>

<div class="glass-login p-10">

    <!-- Logo -->

    <div class="flex justify-center mb-5">

        <img
            src="{{ asset('images/logo.png') }}"
            alt="Nyam Nyum Cafe"
            class="w-44 drop-shadow-[0_10px_30px_rgba(0,0,0,.45)]">

    </div>

    <!-- Judul -->

    <div class="text-center mb-8 pt-4">

        <h1 class="text-4xl font-black text-white">

            Selamat Datang

        </h1>

    </div>

    <x-auth-session-status
        class="mb-5 text-center text-green-300"
        :status="session('status')" />

    <form
        method="POST"
        action="{{ route('login') }}">

        @csrf

        <!-- EMAIL -->

        <div class="mb-6">

            <label class="block text-white font-semibold mb-2">

                Alamat Email

            </label>

            <div class="relative">

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-cyan-300"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M16 12H8m8-4H8m8 8H8M5 5h14v14H5z"/>

                </svg>

                <input

                    type="email"

                    name="email"

                    value="{{ old('email') }}"

                    required

                    autofocus

                    class="w-full rounded-2xl
                    border border-cyan-400/30
                    bg-white/10
                    py-4
                    pl-12
                    pr-4
                    text-white
                    placeholder:text-slate-300
                    outline-none
                    focus:border-cyan-400
                    focus:ring-2
                    focus:ring-cyan-400"

                    placeholder="Masukkan email">

            </div>

        </div>

                <!-- PASSWORD -->

                <div class="mb-6">

<label class="block text-white font-semibold mb-2">

    Kata Sandi

</label>

<div class="relative">

    <svg
        xmlns="http://www.w3.org/2000/svg"
        class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-cyan-300"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor">

        <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2h-1V9a5 5 0 10-10 0v2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>

    </svg>

    <input

        id="password"

        type="password"

        name="password"

        required

        class="w-full rounded-2xl
        border border-white/20
        bg-white/10
        py-4
        pl-12
        pr-12
        text-white
        placeholder:text-slate-300
        outline-none
        focus:border-cyan-400
        focus:ring-2
        focus:ring-cyan-400"

        placeholder="Masukkan kata sandi">

    <button

        type="button"

        onclick="togglePassword()"

        class="absolute right-4 top-1/2 -translate-y-1/2 text-cyan-300 hover:text-white">

        👁

    </button>

</div>

</div>

<!-- REMEMBER -->

<div class="flex items-center justify-between mb-8">

<label class="flex items-center gap-2 text-white">

    <input

        type="checkbox"

        name="remember"

        class="rounded border-slate-300">

    <span class="text-sm">

        Ingat Saya

    </span>

</label>

@if (Route::has('password.request'))

    <a

        href="{{ route('password.request') }}"

        class="text-sm text-cyan-300 hover:text-white transition">

        Lupa Kata Sandi?

    </a>

@endif

</div>

<!-- BUTTON -->

<button

type="submit"

class="w-full py-4 rounded-2xl
bg-gradient-to-r
from-cyan-500
via-blue-500
to-indigo-600
text-white
font-bold
text-lg
shadow-xl
transition
duration-300
hover:scale-105
hover:shadow-cyan-500/50">

Masuk

</button>
</form>

</div>

<style>

.glass-login{

    width:100%;
    max-width:440px;

    background:rgba(255,255,255,.10);

    border:1px solid rgba(255,255,255,.18);

    backdrop-filter:blur(22px);

    -webkit-backdrop-filter:blur(22px);

    border-radius:32px;

    box-shadow:
        0 25px 60px rgba(0,0,0,.45),
        inset 0 1px 1px rgba(255,255,255,.15);

}

</style>

<script>

function togglePassword(){

    const input=document.getElementById('password');

    if(input.type==="password"){

        input.type="text";

    }else{

        input.type="password";

    }

}

</script>

</x-guest-layout>