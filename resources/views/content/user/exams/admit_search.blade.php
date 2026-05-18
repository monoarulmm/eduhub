@extends('layouts.main')
@section('title', 'Download Admit Card')

@section('content')

    <div class="bg-slate-50 dark:bg-dark-body min-h-screen py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto">

                {{-- Header Section --}}
                <div class="text-center mb-10">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-primary-600/10 rounded-3xl mb-4">
                        <i class="fas fa-id-card text-4xl text-primary-600"></i>
                    </div>
                    <h2 class="text-3xl font-black text-slate-800 dark:text-white uppercase tracking-tight">Download Admit
                        Card</h2>
                    <p class="text-slate-500 dark:text-slate-400 font-bold mt-2">আপনার গ্রিন কার্ড আইডি দিয়ে সার্চ করুন</p>
                </div>

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div
                        class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/20 border-l-4 border-emerald-500 rounded-xl flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-emerald-500"></i>
                            <p class="text-emerald-700 dark:text-emerald-400 font-bold text-sm">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif
                @if (session('error'))
                    <div
                        class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-xl flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-exclamation-triangle text-red-500"></i>
                            <p class="text-red-700 dark:text-red-400 font-bold text-sm">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                {{-- Download Form Card --}}
                <div
                    class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-2xl shadow-primary-600/5 border border-slate-100 dark:border-dark-border overflow-hidden mb-10">
                    <div class="p-8 md:p-10">
                        <form action="{{ route('guest.admit.download') }}" method="POST" class="space-y-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-widest">Username</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-user text-slate-400 text-sm"></i>
                                        </div>
                                        <input type="text" name="name" required
                                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl pl-11 pr-4 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all placeholder:text-slate-400"
                                            placeholder="Enter your username">
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-widest">Admit
                                        Code</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-key text-slate-400 text-sm"></i>
                                        </div>
                                        <input type="text" name="admit_code" required
                                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl pl-11 pr-4 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all placeholder:text-slate-400"
                                            placeholder="e.g. HEA105">
                                    </div>
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full bg-primary-600 hover:bg-primary-700 text-white font-black py-5 rounded-2xl shadow-xl shadow-primary-600/20 transition-all active:scale-95 uppercase tracking-[0.2em] text-sm flex items-center justify-center gap-3">
                                <i class="fas fa-cloud-download-alt"></i> Download Admit
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Admit List Section --}}
                @if (isset($admits) && count($admits) > 0)
                    <div
                        class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-xl border border-slate-100 dark:border-dark-border overflow-hidden">
                        <div
                            class="bg-slate-50 dark:bg-slate-900/50 px-8 py-5 border-b border-slate-100 dark:border-dark-border">
                            <h5 class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">
                                Your Admit Records</h5>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr
                                        class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 dark:border-dark-border">
                                        <th class="px-8 py-4">#</th>
                                        <th class="px-6 py-4">Name & Dept</th>
                                        <th class="px-6 py-4">Code</th>
                                        <th class="px-6 py-4">Status</th>
                                        <th class="px-8 py-4 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50 dark:divide-dark-border">
                                    @foreach ($admits as $key => $admit)
                                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors group">
                                            <td class="px-8 py-5 text-xs font-bold text-slate-400">{{ $key + 1 }}</td>
                                            <td class="px-6 py-5">
                                                <p class="font-black text-slate-700 dark:text-slate-200">{{ $admit->name }}
                                                </p>
                                                <p class="text-[10px] font-bold text-slate-400 uppercase">
                                                    {{ $admit->dept }}</p>
                                            </td>
                                            <td class="px-6 py-5">
                                                <span
                                                    class="px-3 py-1 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-[10px] font-black rounded-lg border border-indigo-100 dark:border-indigo-800">
                                                    {{ $admit->admit_code }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-5">
                                                @if ($admit->status == 'paid')
                                                    <span
                                                        class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-[10px] font-black uppercase rounded-full">
                                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span> Paid
                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 text-[10px] font-black uppercase rounded-full">
                                                        <span
                                                            class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                                                        Pending
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-8 py-5 text-right">
                                                @if ($admit->status == 'paid')
                                                    <a href="{{ route('guest.admit.pdf', ['code' => $admit->admit_code]) }}"
                                                        class="inline-flex items-center gap-2 bg-slate-800 hover:bg-black text-white text-[10px] font-black px-4 py-2 rounded-xl transition-all active:scale-95 uppercase tracking-widest shadow-lg shadow-black/10">
                                                        <i class="fas fa-file-pdf"></i> PDF
                                                    </a>
                                                @else
                                                    <button disabled
                                                        class="inline-flex items-center gap-2 bg-slate-100 dark:bg-slate-800 text-slate-400 text-[10px] font-black px-4 py-2 rounded-xl uppercase tracking-widest cursor-not-allowed">
                                                        <i class="fas fa-hourglass-half"></i> Wait
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div
                        class="text-center py-12 bg-white dark:bg-dark-card rounded-[2.5rem] border border-dashed border-slate-200 dark:border-dark-border">
                        <div class="text-slate-300 dark:text-slate-700 mb-3">
                            <i class="fas fa-folder-open text-5xl"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-[0.2em]">No admit records found yet
                        </p>
                    </div>
                @endif

                <p class="text-center mt-10 text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">
                    Registry Admit Management System
                </p>
            </div>
        </div>
    </div>
@endsection
