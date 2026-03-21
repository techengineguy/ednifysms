<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Create Account – Ednify SMS</title>
  <link rel="icon" type="image/png" href="{{ asset('images/ednify_fav.png') }}"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800;900&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet"/>
  <style>
  :root{
    --ink:#000000;
    --primary:#E7A900;
    --primary2:#C98F00;
    --primary-rgb:231,169,0;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  html{scroll-behavior:smooth;}
  body{font-family:'DM Sans',sans-serif;color:var(--ink);background:#fff;}
  h1,h2,h3,h4,h5,h6{font-family:'Sora',sans-serif;}

  .bg-primary-grad{background:linear-gradient(135deg,var(--primary),var(--primary2));}
  .form-input{border:1.5px solid #e2e8f0;border-radius:10px;padding:12px 16px;width:100%;font-family:'DM Sans',sans-serif;font-size:14px;transition:border-color .2s,box-shadow .2s;outline:none;background:#fff;}
  .form-input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(var(--primary-rgb),.18);}
  </style>
</head>
<body class="bg-slate-50">

<div class="min-h-screen flex items-center justify-center px-6 py-12">
  <div class="w-full max-w-md">
    <!-- Logo -->
    <div class="flex justify-center mb-8">
      <img src="{{ asset('images/ednify_logo.png') }}" alt="Ednify SMS" class="h-12 w-auto"/>
    </div>

    <!-- Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
      <h1 class="text-2xl font-black text-slate-900 mb-2">Create Account</h1>
      <p class="text-slate-600 text-sm mb-8">Join Ednify SMS and start managing blogs</p>

      <!-- Errors -->
      @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
          @foreach ($errors->all() as $error)
            <p class="text-red-800 text-sm">{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <!-- Register Form -->
      <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
          <label class="block text-sm font-semibold text-slate-900 mb-2">Full Name</label>
          <input 
            type="text" 
            name="name" 
            value="{{ old('name') }}"
            required
            autocomplete="name"
            placeholder="John Doe"
            class="form-input @error('name') border-red-500 @enderror"
          />
          @error('name')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Email -->
        <div>
          <label class="block text-sm font-semibold text-slate-900 mb-2">Email Address</label>
          <input 
            type="email" 
            name="email" 
            value="{{ old('email') }}"
            required
            autocomplete="email"
            placeholder="you@example.com"
            class="form-input @error('email') border-red-500 @enderror"
          />
          @error('email')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Password -->
        <div>
          <label class="block text-sm font-semibold text-slate-900 mb-2">Password</label>
          <input 
            type="password" 
            name="password" 
            required
            autocomplete="new-password"
            placeholder="••••••••"
            class="form-input @error('password') border-red-500 @enderror"
          />
          @error('password')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
          @enderror
          <p class="text-xs text-slate-500 mt-1">At least 8 characters</p>
        </div>

        <!-- Confirm Password -->
        <div>
          <label class="block text-sm font-semibold text-slate-900 mb-2">Confirm Password</label>
          <input 
            type="password" 
            name="password_confirmation" 
            required
            autocomplete="new-password"
            placeholder="••••••••"
            class="form-input @error('password_confirmation') border-red-500 @enderror"
          />
          @error('password_confirmation')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Submit -->
        <button type="submit" class="w-full py-3 rounded-lg font-semibold text-black bg-primary-grad hover:opacity-90 transition">
          Create Account
        </button>
      </form>

      <!-- Sign In Link -->
      <p class="text-center text-sm text-slate-600 mt-6">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold" style="color: var(--primary)">Sign in</a>
      </p>
    </div>

    <!-- Info -->
    <p class="text-center text-xs text-slate-500 mt-8">
      By creating an account, you agree to our Terms of Service
    </p>
  </div>
</div>

</body>
</html>
