@extends('layouts.admin')

@section('title', 'Edit User – Ednify SMS')

@section('content')
<div class="min-h-screen bg-slate-50">
  <div class="max-w-3xl mx-auto px-6 py-8">
    <!-- Header -->
    <div class="mb-8">
      <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-primary hover:opacity-80 transition mb-4">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Back to Users
      </a>
      <h1 class="text-3xl font-black text-slate-900">Edit User</h1>
      <p class="text-slate-600 mt-2">Update user information and permissions</p>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
      @csrf
      @method('PUT')

      <!-- Name -->
      <div class="mb-6">
        <label class="block text-sm font-semibold text-slate-900 mb-2">Full Name *</label>
        <input 
          type="text" 
          name="name" 
          required
          value="{{ old('name', $user->name) }}"
          placeholder="John Doe"
          class="form-input @error('name') border-red-500 @enderror"
        />
        @error('name')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Email -->
      <div class="mb-6">
        <label class="block text-sm font-semibold text-slate-900 mb-2">Email Address *</label>
        <input 
          type="email" 
          name="email" 
          required
          value="{{ old('email', $user->email) }}"
          placeholder="user@example.com"
          class="form-input @error('email') border-red-500 @enderror"
        />
        @error('email')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="p-4 rounded-lg bg-slate-50 mb-6">
        <p class="text-sm text-slate-600"><strong>Joined:</strong> {{ $user->created_at->format('F d, Y \a\t g:i A') }}</p>
      </div>

      <!-- Password -->
      <div class="mb-6">
        <label class="block text-sm font-semibold text-slate-900 mb-2">Password</label>
        <input 
          type="password" 
          name="password" 
          placeholder="Leave blank to keep current password"
          class="form-input @error('password') border-red-500 @enderror"
        />
        @error('password')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
        <p class="text-xs text-slate-500 mt-2">Leave blank to keep the current password. If changing, must be at least 8 characters.</p>
      </div>

      <!-- Confirm Password -->
      <div class="mb-6">
        <label class="block text-sm font-semibold text-slate-900 mb-2">Confirm Password</label>
        <input 
          type="password" 
          name="password_confirmation" 
          placeholder="Confirm new password"
          class="form-input @error('password_confirmation') border-red-500 @enderror"
        />
        @error('password_confirmation')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Admin Checkbox -->
      <div class="mb-6 p-4 rounded-lg bg-amber-50 border border-amber-200">
        <label class="flex items-center gap-3 cursor-pointer">
          <input 
            type="checkbox" 
            name="is_admin" 
            value="1"
            {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}
            class="w-5 h-5 rounded border-amber-300 text-amber-600"
          />
          <div>
            <p class="font-semibold text-slate-900">System Administrator</p>
            <p class="text-xs text-slate-600">System admins can create and manage other users, and manage blogs</p>
          </div>
        </label>
      </div>

      <!-- Actions -->
      <div class="flex gap-3 pt-6 border-t border-slate-200">
        <a href="{{ route('admin.users.index') }}" class="px-6 py-3 rounded-lg font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
          Cancel
        </a>
        <button type="submit" class="px-6 py-3 rounded-lg font-semibold text-black bg-primary-grad hover:opacity-90 transition">
          Save Changes
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
