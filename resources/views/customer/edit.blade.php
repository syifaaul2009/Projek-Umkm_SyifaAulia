@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-black py-12 px-4 relative overflow-hidden">

    {{-- Background Glow --}}
    <div class="absolute top-0 left-0 w-96 h-96 bg-lime-400/10 blur-[120px] rounded-full"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-lime-500/10 blur-[120px] rounded-full"></div>

    <div class="max-w-2xl mx-auto relative z-10">

        {{-- Header Section --}}
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-black italic text-white uppercase tracking-tighter">
                    Edit <span class="text-lime-400">Profile</span>
                </h1>

                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">
                    Update your operative credentials
                </p>
            </div>

            <a href="{{ route('customer.profile') }}"
               class="flex items-center gap-2 text-slate-400 hover:text-lime-400 font-black uppercase italic text-xs transition group">

                <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>

                Back to Base
            </a>
        </div>

        {{-- Card --}}
        <div class="bg-slate-900/80 backdrop-blur-2xl rounded-[2.5rem] shadow-[0_0_50px_rgba(132,204,22,0.08)] border border-slate-800 overflow-hidden">

            <div class="h-2 bg-gradient-to-r from-lime-400 to-lime-600 w-full"></div>

            {{-- Form --}}
            <form action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="p-10">

                @csrf
                @method('PATCH')

                <div class="space-y-10">

                    {{-- PHOTO SECTION --}}
                    <div class="flex flex-col items-center">

                        <div class="relative group">

                            {{-- Preview --}}
                            <div class="w-36 h-36 rounded-[2.5rem] border-4 border-lime-400 overflow-hidden bg-slate-950 shadow-2xl shadow-lime-400/10">

                                @if(Auth::user()->foto)

                                    <img id="preview"
                                         src="{{ asset('storage/profile_photos/' . Auth::user()->foto) }}"
                                         class="w-full h-full object-cover">

                                @else

                                    <img id="preview"
                                         src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama) }}&background=84cc16&color=000"
                                         class="w-full h-full object-cover opacity-70">

                                @endif

                            </div>

                            {{-- Camera Button --}}
                            <label for="foto_input"
                                   class="absolute -bottom-2 -right-2 bg-lime-400 p-4 rounded-2xl cursor-pointer hover:bg-white transition shadow-lg group-hover:scale-110 duration-300">

                                <svg class="w-5 h-5 text-black"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>

                                <input type="file"
                                       name="foto"
                                       id="foto_input"
                                       class="hidden"
                                       onchange="previewImage(this)"
                                       accept="image/*">
                            </label>

                            {{-- Online Dot --}}
                            <div class="absolute bottom-3 left-3 w-5 h-5 bg-lime-400 rounded-full border-4 border-slate-950 animate-pulse"></div>

                        </div>

                        <p class="text-[9px] text-slate-500 mt-5 uppercase font-black tracking-[0.2em] italic text-center">
                            Change Mission Avatar
                            <br>
                            <span class="text-slate-700 text-[8px]">(JPG, PNG, MAX 2MB)</span>
                        </p>

                        @error('foto')
                            <p class="text-red-500 text-[10px] font-bold mt-2 italic uppercase tracking-tight">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- IDENTITY SECTION --}}
                    <div>

                        <div class="flex items-center gap-3 mb-8">

                            <div class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center border border-slate-700 text-lime-400">
                                <svg class="w-5 h-5"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>

                            <h2 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] italic">
                                Identity Data
                            </h2>

                        </div>

                        <div class="space-y-6">

                            {{-- EMAIL --}}
                            <div>

                                <label class="block text-[10px] font-black text-slate-600 uppercase tracking-widest mb-2 ml-1">
                                    Email Access (Static)
                                </label>

                                <div class="relative">

                                    <input type="hidden"
                                           name="email"
                                           value="{{ Auth::user()->email }}">

                                    <input type="email"
                                           value="{{ Auth::user()->email }}"
                                           disabled
                                           class="w-full bg-slate-950/50 border border-slate-800/50 rounded-2xl px-5 py-4 text-slate-600 font-bold italic cursor-not-allowed">

                                    <div class="absolute right-4 top-1/2 -translate-y-1/2">

                                        <svg class="w-4 h-4 text-slate-700"
                                             fill="currentColor"
                                             viewBox="0 0 20 20">

                                            <path fill-rule="evenodd"
                                                  d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                                  clip-rule="evenodd"/>
                                        </svg>

                                    </div>

                                </div>

                            </div>

                            {{-- NAMA & USERNAME --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                {{-- NAMA --}}
                                <div>

                                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">
                                        Display Name
                                    </label>

                                    <input type="text"
                                           name="nama"
                                           value="{{ old('nama', Auth::user()->nama) }}"
                                           class="w-full bg-slate-950 border @error('nama') border-red-500 @else border-slate-800 @enderror rounded-2xl px-5 py-4 text-white font-bold focus:outline-none focus:border-lime-400 transition italic shadow-inner">

                                    @error('nama')
                                        <p class="text-red-500 text-[10px] font-bold mt-2 italic uppercase tracking-tight">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- USERNAME --}}
                                <div>

                                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">
                                        Operative Username
                                    </label>

                                    <input type="text"
                                           name="username"
                                           value="{{ old('username', Auth::user()->username) }}"
                                           class="w-full bg-slate-950 border @error('username') border-red-500 @else border-slate-800 @enderror rounded-2xl px-5 py-4 text-white font-bold focus:outline-none focus:border-lime-400 transition italic shadow-inner">

                                    @error('username')
                                        <p class="text-red-500 text-[10px] font-bold mt-2 italic uppercase tracking-tight">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                            </div>

                       {{-- PHONE --}}
<div>

    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">
        Phone Number
    </label>

    {{-- Hidden input biar value tetap terkirim --}}
    <input type="hidden" name="hp" value="{{ Auth::user()->hp }}">

    <div class="relative">

        <input 
            type="text"
            value="{{ Auth::user()->hp ?? 'No Number Added' }}"
            disabled
            class="w-full bg-slate-950/50 border border-slate-800/50 rounded-2xl px-5 py-4 text-slate-600 font-bold italic cursor-not-allowed"
        >

        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-700">

            <svg class="w-5 h-5"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M8 11V7a4 4 0 118 0v4m-9 0h10a2 2 0 012 2v5a2 2 0 01-2 2H7a2 2 0 01-2-2v-5a2 2 0 012-2z"/>
            </svg>

        </div>

    </div>

    <p class="text-[9px] text-slate-600 mt-2 italic uppercase">
        * Phone number cannot be changed
    </p>

</div>

                            {{-- ALAMAT --}}
                            <div>

                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">
                                    Current Base (Address)
                                </label>

                                <textarea name="alamat"
                                          rows="3"
                                          class="w-full bg-slate-950 border @error('alamat') border-red-500 @else border-slate-800 @enderror rounded-2xl px-5 py-4 text-white font-bold focus:outline-none focus:border-lime-400 transition italic shadow-inner">{{ old('alamat', Auth::user()->alamat) }}</textarea>

                                @error('alamat')
                                    <p class="text-red-500 text-[10px] font-bold mt-2 italic uppercase tracking-tight">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                    </div>

                    {{-- DIVIDER --}}
                    <div class="border-t border-slate-800/50 border-dashed"></div>

                    {{-- PASSWORD SECTION --}}
                    <div>

                        <div class="flex items-center gap-3 mb-8">

                            <div class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center border border-slate-700 text-lime-400">

                                <svg class="w-5 h-5"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>

                            </div>

                            <h2 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] italic">
                                Encryption Upgrade
                            </h2>

                        </div>

                        <div class="space-y-6">

                            {{-- PASSWORD --}}
                            <div>

                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">
                                    New Password
                                </label>

                                <input type="password"
                                       name="password"
                                       placeholder="MIN 8 CHARACTERS"
                                       class="w-full bg-slate-950 border @error('password') border-red-500 @else border-slate-800 @enderror rounded-2xl px-5 py-4 text-white font-bold focus:outline-none focus:border-lime-400 transition italic shadow-inner">

                                <p class="text-[9px] text-slate-600 mt-2 italic uppercase">
                                    * Leave blank if no changes
                                </p>

                                @error('password')
                                    <p class="text-red-500 text-[10px] font-bold mt-2 italic uppercase tracking-tight">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- CONFIRM --}}
                            <div>

                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">
                                    Verify Password
                                </label>

                                <input type="password"
                                       name="password_confirmation"
                                       placeholder="RE-TYPE TO CONFIRM"
                                       class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white font-bold focus:outline-none focus:border-lime-400 transition italic shadow-inner">

                            </div>

                        </div>

                    </div>

                    {{-- SUBMIT --}}
                    <div class="pt-4">

                        <button type="submit"
                                class="w-full bg-lime-400 hover:bg-white text-black font-black py-5 rounded-2xl shadow-lg shadow-lime-400/10 transition duration-300 flex items-center justify-center gap-3 uppercase italic hover:scale-[1.01]">

                            <span>Update Profile Base</span>

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

{{-- Preview Script --}}
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {

            var reader = new FileReader();

            reader.onload = function(e) {

                const preview = document.getElementById('preview');

                preview.src = e.target.result;

                preview.classList.remove('opacity-70');
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection