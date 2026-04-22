@extends('layouts.app')

@section('header', 'Edit User')

@section('content')
<div class="max-w-2xl mx-auto backdrop-blur-xl bg-white/70 p-12 rounded-[48px] border border-slate-100 shadow-2xl">
    <div class="flex items-center space-x-6 mb-12 border-b border-slate-50 pb-8">
        <div class="w-20 h-20 rounded-[32px] bg-indigo-600 flex items-center justify-center text-white text-3xl font-black shadow-xl shadow-indigo-100">
            {{ substr($user->name, 0, 1) }}
        </div>
        <div>
            <h3 class="text-2xl font-black text-slate-800 tracking-tight">{{ $user->name }}</h3>
            <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">{{ $user->email }}</p>
        </div>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')

        <div class="space-y-2">
            <label for="role" class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] px-1">User Role</label>
            <select name="role" id="role" required class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-700 appearance-none">
                <option value="student" {{ $user->role === 'student' ? 'selected' : '' }}>Student</option>
                <option value="faculty" {{ $user->role === 'faculty' ? 'selected' : '' }}>Faculty</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrator</option>
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-2">
                <label for="department" class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] px-1">Department</label>
                <input type="text" name="department" id="department" value="{{ old('department', $user->department) }}" class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-700" placeholder="e.g. Computer Science">
            </div>

            <div class="space-y-2">
                <label for="employee_id" class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] px-1">ID Number</label>
                <input type="text" name="employee_id" id="employee_id" value="{{ old('employee_id', $user->employee_id) }}" class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-700" placeholder="e.g. EMP123 or STU456">
            </div>
        </div>

        <div class="pt-8">
            <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-3xl font-black text-sm uppercase tracking-[0.3em] shadow-xl hover:bg-slate-800 transition-all hover:-translate-y-1">
                Save Changes
            </button>
            <a href="{{ route('admin.users.index') }}" class="block text-center mt-6 text-xs font-bold text-slate-300 hover:text-slate-500 uppercase tracking-widest transition-colors underline decoration-dotted underline-offset-4">
                Back to User List
            </a>
        </div>
    </form>
</div>
@endsection
