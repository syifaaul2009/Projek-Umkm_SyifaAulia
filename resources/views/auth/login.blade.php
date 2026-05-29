@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950 flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8 selection:bg-lime-400 selection:text-black relative overflow-hidden py-12">
    
    <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-lime-400/5 rounded-full blur-[120px] pointer-events-none"></div>
    
    <div class="w-full max-w-md bg-slate-900/40 backdrop-blur-xl border border-slate-900 rounded-3xl p-8 shadow-[0_20px_50px_rgba(0,0,0,0.6)] space-y-8 relative z-10">
        
        <div class="text-center">
            <h1 class="text-3xl font-black text-white italic uppercase tracking-tighter">
                Access <span class="text-lime-400">Terminal</span>
            </h1>
            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.2em] mt-1">
                Identify yourself to access the arsenal
            </p>
        </div>

        @if (session('status'))
            <div class="p-4 bg-lime-400/10 border border-lime-400/20 text-lime-400 text-xs font-semibold rounded-xl text-center">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div class="space-y-1.5">
                <label for="email" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">
                    Security Email
                </label>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus 
                       autocomplete="username"
                       placeholder="name@domain.com"
                       class="w-full px-4 py-3.5 bg-slate-950 border border-slate-800 rounded-xl text-sm font-semibold text-white placeholder-slate-700 outline-none focus:border-lime-400/60 focus:ring-1 focus:ring-lime-400/20 transition duration-300">
                
                @if ($errors->get('email'))
                    <div class="text-xs text-rose-500 font-bold tracking-wide mt-1">
                        {{ $errors->first('email') }}
                    </div>
                @endif
            </div>

            <div class="space-y-1.5">
                <div class="flex justify-between items-center">
                    <label for="password" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">
                        Passcode
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-[10px] font-bold text-slate-500 hover:text-lime-400 transition uppercase tracking-wider" href="{{ route('password.request') }}">
                            {{ __('Forgot passcode?') }}
                        </a>
                    @endif
                </div>
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       placeholder="••••••••"
                       autocomplete="current-password"
                       class="w-full px-4 py-3.5 bg-slate-950 border border-slate-800 rounded-xl text-sm font-semibold text-white placeholder-slate-700 outline-none focus:border-lime-400/60 focus:ring-1 focus:ring-lime-400/20 transition duration-300">
                
                @if ($errors->get('password'))
                    <div class="text-xs text-rose-500 font-bold tracking-wide mt-1">
                        {{ $errors->first('password') }}
                    </div>
                @endif
            </div>

            <div class="flex items-center">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" 
                           type="checkbox" 
                           name="remember"
                           class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-lime-400 focus:ring-0 focus:ring-offset-0 focus:outline-none transition cursor-pointer checked:bg-lime-400 checked:border-lime-400">
                    <span class="ms-2 text-xs font-bold text-slate-500 group-hover:text-slate-300 transition select-none">
                        Keep session active
                    </span>
                </label>
            </div>

            <div class="pt-2">
                <button type="submit" 
                        class="w-full bg-lime-400 text-black py-4 rounded-xl font-black uppercase italic text-sm tracking-wider hover:bg-white hover:shadow-[0_0_30px_rgba(163,230,53,0.25)] transition duration-300 transform active:scale-98">
                    {{ __('Initialize Login') }}
                </button>
            </div>
        </form>

        <div class="relative flex py-2 items-center">
            <div class="flex-grow border-t border-slate-800/60"></div>
            <span class="flex-shrink mx-4 text-slate-600 text-[9px] font-black uppercase tracking-widest">New Operative?</span>
            <div class="flex-grow border-t border-slate-800/60"></div>
        </div>

        <div class="text-center">
            <p class="text-xs text-slate-500 font-medium">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-lime-400 font-black hover:text-white transition uppercase tracking-wider text-xs block sm:inline sm:ms-1 mt-1 sm:mt-0">
                    Create Account —>
                </a>
            </p>
        </div>

    </div>
</div>
@endsection