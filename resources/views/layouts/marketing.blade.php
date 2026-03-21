<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'Ednify SMS – Cloud-Based School Management System')</title>
  <link rel="icon" type="image/png" href="{{ asset('images/ednify_fav.png') }}"/>
  <link rel="apple-touch-icon" href="{{ asset('images/ednify_fav.png') }}"/>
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

  /* Page in */
  #page{animation:pagein .35s cubic-bezier(.4,0,.2,1);}
  @keyframes pagein{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:none;}}

  /* Brand helpers */
  .text-primary{color:var(--primary);}
  .bg-primary{background:var(--primary);}
  .bg-primary-grad{background:linear-gradient(135deg,var(--primary),var(--primary2));}
  .dot-primary{background:var(--primary);}
  .newsletter-input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(var(--primary-rgb),.18);}

  /* Navbar */
  .nav-link{position:relative;transition:color .2s;}
  .nav-link::after{content:'';position:absolute;bottom:-3px;left:0;width:0;height:2px;background:var(--primary);border-radius:2px;transition:width .25s;}
  .nav-link:hover::after,.nav-link.active::after{width:100%;}
  .nav-link.active{color:var(--primary);}

  /* Hero */
  .hero-bg{background:linear-gradient(140deg,#000 0%,#111 55%,#000 100%);position:relative;overflow:hidden;}
  .hero-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.03) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.03) 1px,transparent 1px);background-size:52px 52px;}
  .glow{position:absolute;border-radius:50%;filter:blur(90px);pointer-events:none;}

  /* Cards */
  .feat-card{transition:transform .25s ease,box-shadow .25s ease;border:1.5px solid #e8f0fe;}
  .feat-card:hover{transform:translateY(-5px);box-shadow:0 20px 48px rgba(var(--primary-rgb),.12);}

  /* Fade-up */
  .fu{opacity:0;transform:translateY(22px);transition:opacity .55s ease,transform .55s ease;}
  .fu.vis{opacity:1;transform:none;}

  /* Badge */
  .badge{background:rgba(var(--primary-rgb),.12);color:#5a3d00;border:1px solid rgba(var(--primary-rgb),.30);}
  .chip{background:rgba(var(--primary-rgb),.10);border:1px solid rgba(var(--primary-rgb),.24);}

  /* CTA bg */
  .cta-bg{background:linear-gradient(140deg,#000,#111);position:relative;overflow:hidden;}
  .cta-bg::after{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 60% 80% at 50% 50%,rgba(var(--primary-rgb),.16) 0%,transparent 70%);}

  /* Tab toggle */
  .tab-btn{transition:all .25s;}
  .tab-btn.active{background:var(--ink);color:#fff;}

  /* Form */
  .form-input{border:1.5px solid #e2e8f0;border-radius:10px;padding:12px 16px;width:100%;font-family:'DM Sans',sans-serif;font-size:14px;transition:border-color .2s,box-shadow .2s;outline:none;background:#fff;}
  .form-input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(var(--primary-rgb),.18);}

  /* Mobile menu */
  #mobile-menu{max-height:0;overflow:hidden;transition:max-height .35s cubic-bezier(.4,0,.2,1);}
  #mobile-menu.open{max-height:420px;}

  /* Number badge */
  .num-badge{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Sora',sans-serif;font-weight:800;font-size:.8rem;flex-shrink:0;background:linear-gradient(135deg,var(--primary),var(--primary2));color:#000;}

  /* Portal tab content */
  .portal-content{display:none;}
  .portal-content.active{display:block;}
  </style>
</head>
<body>

<!-- ══════════ NAVBAR ══════════ -->
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-white/92 backdrop-blur-md border-b border-slate-100/80" style="transition:box-shadow .3s">
  <div class="max-w-7xl mx-auto px-5 flex items-center justify-between h-16">
    <a href="{{ route('marketing.home') }}" class="flex items-center gap-2 cursor-pointer">
      <img src="{{ asset('images/ednify_logo.png') }}" alt="Ednify SMS" class="h-9 w-auto"/>
    </a>

    <div class="hidden md:flex items-center gap-7">
      <a href="{{ route('marketing.home') }}" class="nav-link text-base font-medium text-slate-600 hover:text-slate-900 cursor-pointer {{ request()->routeIs('marketing.home') ? 'active' : '' }}">Home</a>
      <a href="{{ route('marketing.features') }}" class="nav-link text-base font-medium text-slate-600 hover:text-slate-900 cursor-pointer {{ request()->routeIs('marketing.features') ? 'active' : '' }}">Features</a>
      <a href="{{ route('marketing.pricing') }}" class="nav-link text-base font-medium text-slate-600 hover:text-slate-900 cursor-pointer {{ request()->routeIs('marketing.pricing') ? 'active' : '' }}">Pricing</a>
      <a href="{{ route('marketing.blogs.index') }}" class="nav-link text-base font-medium text-slate-600 hover:text-slate-900 cursor-pointer {{ request()->routeIs('marketing.blogs.*') ? 'active' : '' }}">Blog</a>
      <a href="{{ route('marketing.contact') }}" class="nav-link text-base font-medium text-slate-600 hover:text-slate-900 cursor-pointer {{ request()->routeIs('marketing.contact') ? 'active' : '' }}">Contact</a>
    </div>

    <div class="flex items-center gap-3">
      <a href="{{ route('marketing.pricing') }}" class="px-4 py-2 rounded-lg text-sm font-semibold text-black bg-primary-grad">Get Started</a>
      <button id="ham" class="md:hidden p-2 rounded-lg hover:bg-slate-100 transition" onclick="toggleMobile()" type="button">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><path d="M3 12h18M3 6h18M3 18h18" stroke="#334155" stroke-width="2" stroke-linecap="round"/></svg>
      </button>
    </div>
  </div>

  <div id="mobile-menu" class="md:hidden border-t border-slate-100 bg-white/95 backdrop-blur-sm">
    <div class="px-5 py-4 flex flex-col gap-1">
      <a href="{{ route('marketing.home') }}" class="text-base font-medium text-slate-700 py-2.5 px-3 rounded-lg hover:bg-slate-50 cursor-pointer">Home</a>
      <a href="{{ route('marketing.features') }}" class="text-base font-medium text-slate-700 py-2.5 px-3 rounded-lg hover:bg-slate-50 cursor-pointer">Features</a>
      <a href="{{ route('marketing.pricing') }}" class="text-base font-medium text-slate-700 py-2.5 px-3 rounded-lg hover:bg-slate-50 cursor-pointer">Pricing</a>
      <a href="{{ route('marketing.blogs.index') }}" class="text-base font-medium text-slate-700 py-2.5 px-3 rounded-lg hover:bg-slate-50 cursor-pointer">Blog</a>
      <a href="{{ route('marketing.contact') }}" class="text-base font-medium text-slate-700 py-2.5 px-3 rounded-lg hover:bg-slate-50 cursor-pointer">Contact</a>
    </div>
  </div>
</nav>

<!-- ══════════ PAGE ══════════ -->
<main id="page" class="pt-16">
  @yield('content')
</main>

<!-- ══════════ FOOTER ══════════ -->
<footer id="site-footer" class="bg-slate-900 text-white pt-14 pb-8">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid md:grid-cols-4 gap-10 mb-10">
      <div>
        <div class="flex items-center gap-2 mb-4">
          <img src="{{ asset('images/ednify_logo.png') }}" alt="Ednify SMS" class="h-9 w-auto"/>
        </div>
        <p class="text-slate-400 text-sm leading-relaxed">Nigeria's cloud-based school management system — from nursery to university.</p>
      </div>
      <div>
        <h5 class="font-semibold text-xs mb-4 text-slate-300 uppercase tracking-wider">Learn More</h5>
        <ul class="space-y-2.5 text-sm text-slate-400">
          <li><a href="{{ route('marketing.features') }}" class="hover:text-white transition">Features</a></li>
          <li><a href="{{ route('marketing.pricing') }}" class="hover:text-white transition">Pricing</a></li>
          <li><a href="{{ route('marketing.contact') }}" class="hover:text-white transition">Contact Us</a></li>
        </ul>
      </div>
      <div>
        <h5 class="font-semibold text-xs mb-4 text-slate-300 uppercase tracking-wider">Get in Touch</h5>
        <ul class="space-y-2.5 text-sm text-slate-400">
          <li><a href="mailto:hello@ednifysms.com" class="hover:text-white transition">hello@ednifysms.com</a></li>
          <li><a href="mailto:sales@ednifysms.com" class="hover:text-white transition">sales@ednifysms.com</a></li>
          <li><a href="tel:+2348037918201" class="hover:text-white transition">+234 803 791 8201</a></li>
          <li><a href="tel:+2348114557289" class="hover:text-white transition">+234 811 455 7289</a></li>
        </ul>
      </div>
      <div>
        <h5 class="font-semibold text-xs mb-4 text-slate-300 uppercase tracking-wider">Our Newsletter</h5>
        <p class="text-slate-400 text-sm mb-3">Subscribe to get our news delivered to your inbox.</p>
        <div class="flex gap-2">
          <input type="email" placeholder="Email address" class="newsletter-input flex-1 px-3 py-2 rounded-lg bg-slate-800 border border-slate-700 text-sm text-white placeholder-slate-500 outline-none"/>
          <button class="px-3 py-2 rounded-lg text-black text-sm font-semibold bg-primary" type="button">→</button>
        </div>
      </div>
    </div>
    <div class="border-t border-slate-800 pt-7 flex flex-col md:flex-row items-center justify-between gap-4">
      <p class="text-slate-500 text-sm">© 2023 EDNIFY SMS. All rights reserved.</p>
      <div class="flex gap-6 text-sm text-slate-500">
        <a href="#" class="hover:text-white transition">Privacy Policy</a>
        <a href="#" class="hover:text-white transition">Terms of Service</a>
      </div>
    </div>
  </div>
</footer>

<!-- WhatsApp floating action button -->
<a
  id="whatsapp-fab"
  href="https://wa.me/2348037918201?text=Hello%20Ednify%20SMS%2C%20I%20would%20like%20to%20make%20an%20enquiry."
  target="_blank"
  rel="noopener noreferrer"
  aria-label="Chat with us on WhatsApp"
  class="fixed bottom-6 right-6 z-50 w-14 h-14 rounded-full shadow-xl flex items-center justify-center"
  style="background:#25D366"
>
  <svg width="26" height="26" viewBox="0 0 32 32" fill="none" aria-hidden="true">
    <path fill="#fff" d="M19.11 17.44c-.28-.14-1.66-.82-1.92-.91-.26-.1-.45-.14-.64.14-.19.28-.73.91-.89 1.1-.16.19-.33.21-.6.07-.28-.14-1.16-.43-2.21-1.37-.82-.73-1.37-1.64-1.53-1.92-.16-.28-.02-.43.12-.57.12-.12.28-.33.42-.49.14-.16.19-.28.28-.47.09-.19.05-.35-.02-.49-.07-.14-.64-1.54-.87-2.11-.23-.55-.47-.48-.64-.49h-.55c-.19 0-.49.07-.75.35-.26.28-.98.96-.98 2.34s1 2.71 1.14 2.9c.14.19 1.97 3.01 4.77 4.22.66.28 1.17.45 1.57.58.66.21 1.26.18 1.73.11.53-.08 1.66-.68 1.89-1.34.23-.66.23-1.23.16-1.34-.07-.12-.26-.19-.54-.33Z"/>
    <path fill="#fff" d="M16.02 3C8.84 3 3 8.84 3 16.02c0 2.3.6 4.54 1.74 6.52L3 29l6.65-1.74a12.96 12.96 0 0 0 6.37 1.67h.01c7.18 0 13.02-5.84 13.02-13.02C29.05 8.84 23.2 3 16.02 3Zm0 23.66h-.01c-2.09 0-4.13-.56-5.9-1.62l-.42-.25-3.94 1.03 1.05-3.84-.27-.44a10.65 10.65 0 0 1-1.62-5.68c0-5.88 4.78-10.66 10.66-10.66 2.85 0 5.54 1.11 7.56 3.12a10.6 10.6 0 0 1 3.11 7.55c0 5.88-4.78 10.66-10.66 10.66Z"/>
  </svg>
</a>

<script>
function initFadeUps() {
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('vis');
        obs.unobserve(e.target);
      }
    });
  }, {threshold: 0.08});

  document.querySelectorAll('.fu').forEach(el => {
    el.classList.remove('vis');
    obs.observe(el);
  });
}

function switchPortal(name) {
  ['parent', 'admin', 'teacher'].forEach(p => {
    document.getElementById('portal-' + p)?.classList.toggle('active', p === name);
    document.getElementById('tab-' + p)?.classList.toggle('active', p === name);
  });
}

let billing = 'term';
function setBilling(mode) {
  billing = mode;
  document.getElementById('toggle-term')?.classList.toggle('active', mode === 'term');
  document.getElementById('toggle-year')?.classList.toggle('active', mode === 'year');

  document.querySelectorAll('.price-amount').forEach(el => {
    el.textContent = mode === 'year' ? el.dataset.year : el.dataset.term;
  });
  document.querySelectorAll('.price-period').forEach(el => {
    el.textContent = mode === 'year' ? el.dataset.year : el.dataset.term;
  });

  const altMap = {
    'std-alt': {term: 'N2,100/year', year: 'N700/term'},
    'pre-alt': {term: 'N3,000/year', year: 'N1,000/term'},
    'cor-alt': {term: 'N4,500/year', year: 'N1,500/term'},
  };
  Object.entries(altMap).forEach(([id, vals]) => {
    const el = document.getElementById(id);
    if (el) el.textContent = vals[mode];
  });
}

function toggleMobile() {
  document.getElementById('mobile-menu')?.classList.toggle('open');
}

window.addEventListener('scroll', () => {
  const navbar = document.getElementById('navbar');
  if (!navbar) return;
  navbar.style.boxShadow = window.scrollY > 10 ? '0 2px 20px rgba(0,0,0,0.07)' : '';
});

document.addEventListener('DOMContentLoaded', () => {
  initFadeUps();
  setBilling(billing);

  const params = new URLSearchParams(window.location.search);
  const plan = params.get('plan');
  const planSelect = document.getElementById('plan_type');
  if (plan && planSelect) {
    planSelect.value = plan;
  }

  if (plan && window.location.hash !== '#contact-form') {
    history.replaceState(null, '', `${window.location.pathname}${window.location.search}#contact-form`);
  }

  if (plan || window.location.hash === '#contact-form') {
    document.getElementById('contact-form')?.scrollIntoView({behavior: 'smooth', block: 'start'});
  }
});
</script>
</body>
</html>
