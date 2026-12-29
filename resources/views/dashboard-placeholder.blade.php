@extends('layouts.guest')

@section('title', $title . ' — PetPals')

@section('content')
<div class="max-w-xl mx-auto rounded-3xl bg-white p-8 shadow-sm border border-slate-100 text-center space-y-5">
    <span class="inline-block px-3.5 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-bold">
        Peran Aktif: {{ auth()->user()->role }}
    </span>

    <h1 class="text-2xl font-extrabold text-slate-900">{{ $title }}</h1>

    <p class="text-sm text-slate-600">
        Halo, <strong>{{ auth()->user()->nama }}</strong> ({{ auth()->user()->email }}). Sistem autentikasi dan RBAC PetPals sudah berfungsi dengan baik.
    </p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="px-6 py-2.5 rounded-full bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-bold cursor-pointer">
            Keluar (Logout)
        </button>
    </form>
</div>
@endsection