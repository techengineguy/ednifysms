<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'Admin Dashboard – Ednify SMS')</title>
  <link rel="icon" type="image/png" href="{{ asset('images/ednify_fav.png') }}"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800;900&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet"/>
  <style>
  :root{
    --ink:#000000;
    --primary:#E7A900;
    --primary2:#C98F00;
    --primary-rgb:231,169,0;
    --surface:#FFF8E1;
    --lime:#22c55e;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  html{scroll-behavior:smooth;}
  body{font-family:'DM Sans',sans-serif;color:var(--ink);background:#fff;overflow-x:hidden;}
  h1,h2,h3,h4,h5,h6{font-family:'Sora',sans-serif;}

  .text-primary{color:var(--primary);}
  .bg-primary{background:var(--primary);}
  .bg-primary-grad{background:linear-gradient(135deg,var(--primary),var(--primary2));}

  .form-input{border:1.5px solid #e2e8f0;border-radius:10px;padding:12px 16px;width:100%;font-family:'DM Sans',sans-serif;font-size:14px;transition:border-color .2s,box-shadow .2s;outline:none;background:#fff;}
  .form-input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(var(--primary-rgb),.18);}
  </style>
</head>
<body class="bg-slate-50">

<!-- ══════════ NAVBAR ══════════ -->
<nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-6 flex items-center justify-between h-16">
    <a href="{{ route('admin.blogs.index') }}" class="flex items-center gap-2">
      <img src="{{ asset('images/ednify_logo.png') }}" alt="Ednify SMS" class="h-9 w-auto"/>
      <span class="text-xs font-semibold text-slate-500 ml-2">ADMIN</span>
    </a>

    <div class="flex items-center gap-6">
      <div class="flex items-center gap-6">
        @auth
          @if (auth()->user()?->is_admin)
            <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Users</a>
          @endif
          <a href="{{ route('admin.blogs.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Blogs</a>
        @endauth
      </div>
      <a href="/" class="text-sm font-medium text-slate-600 hover:text-slate-900">← Back to Site</a>
      @auth
        <form action="{{ route('logout') }}" method="POST" class="inline">
          @csrf
          <button type="submit" class="text-sm font-medium text-slate-600 hover:text-red-600">Logout</button>
        </form>
      @endauth
    </div>
  </div>
</nav>

<!-- ══════════ MAIN CONTENT ══════════ -->
<main class="pt-16">
  @yield('content')
</main>

</body>
</html>
