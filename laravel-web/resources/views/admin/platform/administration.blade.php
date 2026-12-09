@extends('layouts.admin')
@section('title', 'Platform Administration')
@section('breadcrumb', 'Platform Administration')

@section('content')
<div class="tbl-card overflow-hidden">
    <div class="p-4 border-b border-[#263547] flex items-center justify-between">
        <div>
            <h2 class="text-sm font-semibold text-white">System Users &amp; Roles</h2>
            <p class="text-xs text-slate-400 mt-0.5">Role-Based Access Control: Super Admin, Sales/CS, Editor.</p>
        </div>
        <span class="text-xs text-slate-400 font-mono">PHP {{ PHP_VERSION }} • Laravel {{ app()->version() }}</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-[#1d2b3a] text-slate-300 uppercase text-[11px] border-b border-[#263547]">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#243244]">
                @foreach($users as $user)
                    <tr class="hover:bg-[#1c2938]">
                        <td class="px-4 py-3 font-mono text-slate-400">{{ $user->id }}</td>
                        <td class="px-4 py-3 font-semibold text-white">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded bg-[#206bc4]/20 text-[#4299e1] uppercase text-[10px] font-semibold">{{ $user->role }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded border text-[11px] {{ $user->is_active ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30' : 'bg-rose-500/15 text-rose-300 border-rose-500/30' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
