@extends('layouts.admin')

@section('title', 'User Management – Ednify SMS')

@section('content')
<div class="min-h-screen bg-slate-50">
  <div class="max-w-7xl mx-auto px-6 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-3xl font-black text-slate-900">User Management</h1>
        <p class="text-slate-600 mt-2">Manage system administrators and users</p>
      </div>
      <a href="{{ route('admin.users.create') }}" class="px-6 py-3 rounded-lg font-semibold text-black bg-primary-grad hover:opacity-90 transition inline-flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Add New User
      </a>
    </div>

    <!-- Messages -->
    @if (session('success'))
      <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        {{ session('success') }}
      </div>
    @endif

    @if (session('error'))
      <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        {{ session('error') }}
      </div>
    @endif

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
      @forelse ($users as $user)
        @if ($loop->first)
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="border-b border-slate-200 bg-slate-50">
                <tr>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">Name</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">Email</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">Role</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">Joined</th>
                  <th class="px-6 py-4 text-right text-xs font-semibold text-slate-700 uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody>
        @endif

        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
          <td class="px-6 py-4">
            <p class="font-medium text-slate-900">{{ $user->name }}</p>
          </td>
          <td class="px-6 py-4">
            <span class="text-sm text-slate-600">{{ $user->email }}</span>
          </td>
          <td class="px-6 py-4">
            @if ($user->is_admin)
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                System Admin
              </span>
            @else
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                User
              </span>
            @endif
          </td>
          <td class="px-6 py-4">
            <span class="text-sm text-slate-600">{{ $user->created_at->format('M d, Y') }}</span>
          </td>
          <td class="px-6 py-4 text-right">
            <div class="flex items-center justify-end gap-2">
              <a href="{{ route('admin.users.edit', $user) }}" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition" title="Edit">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
              </a>

              @if (!($user->is_admin && $adminCount === 1))
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="p-2 rounded-lg text-red-600 hover:bg-red-50 transition" title="Delete">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </form>
              @endif
            </div>
          </td>
        </tr>

        @if ($loop->last)
              </tbody>
            </table>
          </div>
        @endif
      @empty
        <div class="p-12 text-center">
          <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 12H9m6 0a6 6 0 11-12 0 6 6 0 0112 0z" />
          </svg>
          <p class="text-slate-600 text-lg font-medium">No users yet</p>
          <a href="{{ route('admin.users.create') }}" class="mt-4 inline-block px-6 py-2 rounded-lg font-semibold text-black bg-primary-grad hover:opacity-90 transition">
            Add First User
          </a>
        </div>
      @endforelse
    </div>

    <!-- Pagination -->
    @if ($users->hasPages())
      <div class="mt-8">
        {{ $users->links() }}
      </div>
    @endif
  </div>
</div>
@endsection
