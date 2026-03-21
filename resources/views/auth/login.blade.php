<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login – Ednify SMS</title>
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
      <h1 class="text-2xl font-black text-slate-900 mb-2">Welcome Back</h1>
      <p class="text-slate-600 text-sm mb-8">Sign in to your Ednify SMS account</p>

      <!-- Errors -->
      @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
          @foreach ($errors->all() as $error)
            <p class="text-red-800 text-sm">{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <!-- Login Form -->
      <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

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
        </div>

        <!-- Password -->
        <div>
          <label class="block text-sm font-semibold text-slate-900 mb-2">Password</label>
          <input 
            type="password" 
            name="password" 
            required
            autocomplete="current-password"
            placeholder="••••••••"
            class="form-input @error('password') border-red-500 @enderror"
          />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center gap-2">
          <input 
            type="checkbox" 
            name="remember" 
            id="remember"
            class="w-4 h-4 rounded border-slate-300"
          />
          <label for="remember" class="text-sm text-slate-600">Remember me</label>
        </div>

        <!-- Submit -->
        <button type="submit" class="w-full py-3 rounded-lg font-semibold text-black bg-primary-grad hover:opacity-90 transition">
          Sign In
        </button>
      </form>

      <!-- Sign Up Link -->
      {{-- <p class="text-center text-sm text-slate-600 mt-6">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold" style="color: var(--primary)">Create one</a>
      </p> --}}
    </div>

    <!-- Info -->
    <p class="text-center text-xs text-slate-500 mt-8">
      Admin access only. Contact support if you need assistance.
    </p>
  </div>
</div>

</body>
</html>
