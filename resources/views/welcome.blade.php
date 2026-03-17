<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Ednify SMS – Cloud-Based School Management System</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800;900&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet"/>
<style>
:root{
  --ink:#000000;
  --primary:#E7A900;
  --primary2:#C98F00;
  --primary-rgb:231,169,0;
  --surface:#FFF8E1;
  --success:#16a34a;
}
*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{font-family:'DM Sans',sans-serif;color:var(--ink);background:#fff;overflow-x:hidden;}
h1,h2,h3,h4,h5,h6{font-family:'Sora',sans-serif;}

#page{animation:pagein .35s cubic-bezier(.4,0,.2,1);}
@keyframes pagein{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:none;}}

/* Brand helpers */
.text-primary{color:var(--primary);}
.bg-primary{background:var(--primary);}
.bg-primary-grad{background:linear-gradient(135deg,var(--primary),var(--primary2));}
.ring-primary:focus{outline:none;box-shadow:0 0 0 3px rgba(var(--primary-rgb),.18);}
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
#mobile-menu.open{max-height:400px;}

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
    <a onclick="navigate('home')" class="flex items-center gap-2 cursor-pointer">
      <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-primary-grad">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M12 3L2 8l10 5 10-5-10-5zM2 16l10 5 10-5M2 12l10 5 10-5" stroke="#fff" stroke-width="2.2" stroke-linejoin="round"/></svg>
      </div>
      <span style="font-family:'Sora',sans-serif;font-weight:800;font-size:1.1rem;color:var(--ink)">ednify<span class="text-primary">SMS</span></span>
    </a>
    <div class="hidden md:flex items-center gap-7">
      <a onclick="navigate('home')" class="nav-link text-base font-medium text-slate-600 hover:text-slate-900 cursor-pointer" data-page="home">Home</a>
      <a onclick="navigate('features')" class="nav-link text-base font-medium text-slate-600 hover:text-slate-900 cursor-pointer" data-page="features">Features</a>
      <a onclick="navigate('pricing')" class="nav-link text-base font-medium text-slate-600 hover:text-slate-900 cursor-pointer" data-page="pricing">Pricing</a>
      <a onclick="navigate('contact')" class="nav-link text-base font-medium text-slate-600 hover:text-slate-900 cursor-pointer" data-page="contact">Contact</a>
    </div>
    <div class="flex items-center gap-3">
      <button onclick="navigate('pricing')" class="px-4 py-2 rounded-lg text-sm font-semibold text-black bg-primary-grad">Get Started</button>
      <button id="ham" class="md:hidden p-2 rounded-lg hover:bg-slate-100 transition" onclick="toggleMobile()">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><path d="M3 12h18M3 6h18M3 18h18" stroke="#334155" stroke-width="2" stroke-linecap="round"/></svg>
      </button>
    </div>
  </div>
  <div id="mobile-menu" class="md:hidden border-t border-slate-100 bg-white/95 backdrop-blur-sm">
    <div class="px-5 py-4 flex flex-col gap-1">
      <a onclick="navigate('home');toggleMobile()" class="text-base font-medium text-slate-700 py-2.5 px-3 rounded-lg hover:bg-slate-50 cursor-pointer">Home</a>
      <a onclick="navigate('features');toggleMobile()" class="text-base font-medium text-slate-700 py-2.5 px-3 rounded-lg hover:bg-slate-50 cursor-pointer">Features</a>
      <a onclick="navigate('pricing');toggleMobile()" class="text-base font-medium text-slate-700 py-2.5 px-3 rounded-lg hover:bg-slate-50 cursor-pointer">Pricing</a>
      <a onclick="navigate('contact');toggleMobile()" class="text-base font-medium text-slate-700 py-2.5 px-3 rounded-lg hover:bg-slate-50 cursor-pointer">Contact</a>
    </div>
  </div>
</nav>

<!-- ══════════ PAGES ══════════ -->
<div id="page" class="pt-16"></div>

<!-- ══════════ FOOTER ══════════ -->
<footer id="site-footer" class="bg-slate-900 text-white pt-14 pb-8" style="display:none">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid md:grid-cols-4 gap-10 mb-10">
      <div>
        <div class="flex items-center gap-2 mb-4">
          <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-primary-grad">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M12 3L2 8l10 5 10-5-10-5zM2 16l10 5 10-5M2 12l10 5 10-5" stroke="#fff" stroke-width="2.2" stroke-linejoin="round"/></svg>
          </div>
          <span style="font-family:'Sora',sans-serif;font-weight:800">ednify<span class="text-primary">SMS</span></span>
        </div>
        <p class="text-slate-400 text-sm leading-relaxed">Nigeria's cloud-based school management system — from nursery to university.</p>
      </div>
      <div>
        <h5 class="font-semibold text-xs mb-4 text-slate-300 uppercase tracking-wider">Learn More</h5>
        <ul class="space-y-2.5 text-sm text-slate-400">
          <li><a onclick="navigate('features')" class="hover:text-white transition cursor-pointer">Features</a></li>
          <li><a onclick="navigate('pricing')" class="hover:text-white transition cursor-pointer">Pricing</a></li>
          <li><a onclick="navigate('contact')" class="hover:text-white transition cursor-pointer">Contact Us</a></li>
        </ul>
      </div>
      <div>
        <h5 class="font-semibold text-xs mb-4 text-slate-300 uppercase tracking-wider">Get in Touch</h5>
        <ul class="space-y-2.5 text-sm text-slate-400">
          <li class="flex gap-2 items-start"><span>Suite 1 Grace, Gas House, Omobolanle, Osogbo</span></li>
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
          <button class="px-3 py-2 rounded-lg text-black text-sm font-semibold bg-primary">→</button>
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

<script>
// ═══════════════════════════════════════════
// STAR SVG helper
// ═══════════════════════════════════════════
const star = '<svg class="w-4 h-4 fill-yellow-400" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>';
const stars5 = star.repeat(5);

// ═══════════════════════════════════════════
// PAGES
// ═══════════════════════════════════════════
const pages = {

// ─────────── HOME ───────────
home: `
<section class="hero-bg min-h-screen flex items-center">
  <div class="hero-grid"></div>
  <div class="glow w-96 h-96 top-10 -left-24 opacity-20 bg-primary"></div>
  <div class="glow w-72 h-72 bottom-10 right-0 opacity-15" style="background:var(--lime)"></div>
  <div class="relative max-w-7xl mx-auto px-6 py-28 grid lg:grid-cols-2 gap-16 items-center w-full">
    <div>
      <h1 class="text-5xl lg:text-6xl font-black text-white leading-[1.08] mb-5">
        Revolutionize<br/>
        <span class="text-primary">Education</span><br/>
        with Ednify
      </h1>
      <p class="text-slate-300 text-lg leading-relaxed mb-10 max-w-lg">Ignite the future of learning. A cloud-based school management system that can be accessed via desktop, laptop, or mobile — anywhere, anytime.</p>
      <div class="flex flex-wrap gap-4">
        <a href="{{ route('marketing.pricing') }}" class="px-7 py-3.5 rounded-xl font-bold text-black shadow-lg text-sm bg-primary-grad">Get Started →</a>
        <button onclick="navigate('features')" class="px-7 py-3.5 rounded-xl font-semibold text-white border border-white/20 hover:border-white/50 transition text-sm">Explore Features</button>
      </div>
      <div class="flex flex-wrap gap-5 mt-12">
        <div class="chip rounded-xl px-5 py-3"><p class="text-2xl font-black text-white">100+</p><p class="text-xs text-slate-400 mt-0.5">Schools Onboarded</p></div>
        <div class="chip rounded-xl px-5 py-3"><p class="text-2xl font-black text-white">50k+</p><p class="text-xs text-slate-400 mt-0.5">Students Managed</p></div>
        <div class="chip rounded-xl px-5 py-3"><p class="text-2xl font-black text-white">99.9%</p><p class="text-xs text-slate-400 mt-0.5">Uptime SLA</p></div>
      </div>
    </div>
    <!-- Dashboard mockup -->
    <div class="relative hidden lg:block">
      <div class="absolute -inset-4 rounded-3xl blur-2xl opacity-25 bg-primary"></div>
      <div class="relative rounded-2xl overflow-hidden border border-white/10 shadow-2xl">
        <div class="bg-slate-800 px-4 py-3 flex items-center gap-2">
          <div class="w-3 h-3 rounded-full bg-red-400/80"></div>
          <div class="w-3 h-3 rounded-full dot-primary" style="opacity:.85"></div>
          <div class="w-3 h-3 rounded-full bg-green-400/80"></div>
          <div class="ml-3 flex-1 bg-slate-700/60 rounded text-xs text-slate-400 px-3 py-1">app.ednifysms.com/dashboard</div>
        </div>
        <div class="bg-slate-900 p-6">
          <div class="flex items-center justify-between mb-5">
            <div><p class="text-slate-400 text-xs">Welcome back,</p><p class="text-white font-semibold">Mrs. Adeyemi</p></div>
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-black text-xs font-bold bg-primary">A</div>
          </div>
          <div class="grid grid-cols-3 gap-3 mb-4">
            <div class="bg-slate-800/70 rounded-xl p-3"><p class="text-slate-400 text-xs mb-1">Students</p><p class="text-white font-black text-lg">482</p><p class="text-lime-400 text-xs">↑ 12 new</p></div>
            <div class="bg-slate-800/70 rounded-xl p-3"><p class="text-slate-400 text-xs mb-1">Staff</p><p class="text-white font-black text-lg">36</p><p class="text-primary text-xs">Active</p></div>
            <div class="bg-slate-800/70 rounded-xl p-3"><p class="text-slate-400 text-xs mb-1">Fees Paid</p><p class="text-white font-black text-lg">87%</p><p class="text-lime-400 text-xs">↑ 4%</p></div>
          </div>
          <div class="bg-slate-800/70 rounded-xl p-4">
            <p class="text-slate-400 text-xs mb-3 font-medium">Recent Activity</p>
            <div class="space-y-2.5">
              <div class="flex items-center gap-3"><div class="w-1.5 h-1.5 rounded-full bg-lime-400"></div><p class="text-white text-xs">JSS 2A results published</p><p class="text-slate-500 text-xs ml-auto">2m ago</p></div>
              <div class="flex items-center gap-3"><div class="w-1.5 h-1.5 rounded-full dot-primary"></div><p class="text-white text-xs">16 fee payments received</p><p class="text-slate-500 text-xs ml-auto">1h ago</p></div>
              <div class="flex items-center gap-3"><div class="w-1.5 h-1.5 rounded-full dot-primary"></div><p class="text-white text-xs">SMS sent to 420 parents</p><p class="text-slate-500 text-xs ml-auto">3h ago</p></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Trusted by -->
<section class="py-10 border-b border-slate-100 bg-slate-50">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-7">Schools Using Ednify</p>
    <div class="flex flex-wrap justify-center items-center gap-10 opacity-60">
      <span class="font-bold text-slate-600">Victory Montessori</span>
      <span class="font-bold text-slate-600">PCU School</span>
      <span class="font-bold text-slate-600">Adeleke Schools</span>
      <span class="font-bold text-slate-600">First Foundation</span>
      <span class="font-semibold text-primary">+ 96 more →</span>
    </div>
  </div>
</section>

<!-- Efficiently Manage section -->
<section class="py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">
    <div class="fu">
      <h2 class="text-4xl font-black text-slate-900 mb-5 leading-tight">Efficiently Manage Your School with <span class="text-primary">EDNIFY</span></h2>
      <p class="text-slate-500 text-lg leading-relaxed mb-8">EDNIFY can be customized to suit the unique needs of each educational institution, from small to large schools. It can be accessed via desktop, laptop, or mobile devices, allowing teachers, staff, and parents to access information and communicate with each other from anywhere, at any time.</p>
      <a href="{{ route('marketing.pricing') }}" class="inline-block px-7 py-3.5 rounded-xl font-bold text-black text-sm shadow-lg bg-primary-grad">Get Started →</a>
    </div>
    <div class="fu" style="transition-delay:.1s">
      <div class="grid grid-cols-3 gap-4">
        <div class="feat-card rounded-2xl p-5 text-center">
          <div class="w-10 h-10 rounded-xl mx-auto mb-3 flex items-center justify-center" style="background:rgba(var(--primary-rgb),.12)">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="var(--primary)" stroke-width="2" stroke-linecap="round"/><circle cx="9" cy="7" r="4" stroke="var(--primary)" stroke-width="2"/></svg>
          </div>
          <p class="font-bold text-xs text-slate-700">Student Management</p>
        </div>
        <div class="feat-card rounded-2xl p-5 text-center">
          <div class="w-10 h-10 rounded-xl mx-auto mb-3 flex items-center justify-center" style="background:rgba(132,204,22,.1)">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" stroke="#84cc16" stroke-width="2"/><path d="M8 21h8M12 17v4" stroke="#84cc16" stroke-width="2" stroke-linecap="round"/></svg>
          </div>
          <p class="font-bold text-xs text-slate-700">Staff Management</p>
        </div>
        <div class="feat-card rounded-2xl p-5 text-center">
          <div class="w-10 h-10 rounded-xl mx-auto mb-3 flex items-center justify-center" style="background:rgba(245,158,11,.1)">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/></svg>
          </div>
          <p class="font-bold text-xs text-slate-700">Result Management</p>
        </div>
        <div class="feat-card rounded-2xl p-5 text-center">
          <div class="w-10 h-10 rounded-xl mx-auto mb-3 flex items-center justify-center" style="background:rgba(139,92,246,.1)">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" stroke="#8b5cf6" stroke-width="2" stroke-linecap="round"/></svg>
          </div>
          <p class="font-bold text-xs text-slate-700">Payroll Management</p>
        </div>
        <div class="feat-card rounded-2xl p-5 text-center">
          <div class="w-10 h-10 rounded-xl mx-auto mb-3 flex items-center justify-center" style="background:rgba(236,72,153,.1)">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2" stroke="#ec4899" stroke-width="2"/><path d="M1 10h22" stroke="#ec4899" stroke-width="2"/></svg>
          </div>
          <p class="font-bold text-xs text-slate-700">Payment Channels</p>
        </div>
        <div class="feat-card rounded-2xl p-5 text-center">
          <div class="w-10 h-10 rounded-xl mx-auto mb-3 flex items-center justify-center" style="background:rgba(16,185,129,.1)">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" stroke="#10b981" stroke-width="2" stroke-linecap="round"/><rect x="9" y="3" width="6" height="4" rx="1" stroke="#10b981" stroke-width="2"/></svg>
          </div>
          <p class="font-bold text-xs text-slate-700">Attendance Tracker</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Us -->
<section class="py-20" style="background:var(--surface)">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-12 fu">
      <div class="inline-flex items-center gap-2 badge px-3 py-1 rounded-full text-xs font-semibold mb-4">Why Choose Us</div>
      <h2 class="text-3xl font-black text-slate-900">Three reasons schools love Ednify</h2>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
      <div class="bg-white rounded-2xl p-8 border border-slate-100 fu">
        <div class="w-12 h-12 rounded-xl mb-5 flex items-center justify-center bg-primary-grad"><span class="text-black font-black text-lg">1</span></div>
        <h3 class="font-bold text-lg text-slate-900 mb-3">Customizability</h3>
        <p class="text-slate-500 text-sm leading-relaxed">Ednify allows for customization to adapt to the specific needs and processes of each educational institution, ensuring a tailored experience.</p>
      </div>
      <div class="bg-white rounded-2xl p-8 border border-slate-100 fu" style="transition-delay:.1s">
        <div class="w-12 h-12 rounded-xl mb-5 flex items-center justify-center bg-primary-grad"><span class="text-black font-black text-lg">2</span></div>
        <h3 class="font-bold text-lg text-slate-900 mb-3">User-Friendly Interface</h3>
        <p class="text-slate-500 text-sm leading-relaxed">Ednify's user interface is intuitive and user-friendly, making it easy for administrators, teachers, parents, and students to navigate and use effectively.</p>
      </div>
      <div class="bg-white rounded-2xl p-8 border border-slate-100 fu" style="transition-delay:.2s">
        <div class="w-12 h-12 rounded-xl mb-5 flex items-center justify-center bg-primary-grad"><span class="text-black font-black text-lg">3</span></div>
        <h3 class="font-bold text-lg text-slate-900 mb-3">Scalability</h3>
        <p class="text-slate-500 text-sm leading-relaxed">Ednify can accommodate both small and large educational institutions, making it a versatile choice that can grow with the school's needs over time.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-bg py-24">
  <div class="relative z-10 max-w-3xl mx-auto px-6 text-center fu">
    <h2 class="text-4xl lg:text-5xl font-black text-white mb-5">Join Over 100+ Schools Using Ednify SMS</h2>
    <p class="text-slate-400 text-lg mb-10 max-w-2xl mx-auto">Embark on a journey to transform education. Together, we're building a brighter future for students, teachers, and administrators.</p>
    <a href="{{ route('marketing.pricing') }}" class="inline-block px-8 py-4 rounded-xl font-bold text-black shadow-xl text-base bg-primary-grad">GET STARTED TODAY →</a>
  </div>
</section>
`,

// ─────────── FEATURES ───────────
features: `
<!-- Page hero -->
<section class="hero-bg py-24 pt-28">
  <div class="hero-grid"></div>
  <div class="glow w-80 h-80 top-0 right-10 opacity-20 bg-primary"></div>
  <div class="relative max-w-7xl mx-auto px-6 text-center">
    <div class="inline-flex items-center gap-2 badge px-3 py-1 rounded-full text-xs font-semibold mb-5">Platform Features</div>
    <h1 class="text-5xl lg:text-6xl font-black text-white mb-4">Features</h1>
    <p class="text-slate-300 text-xl max-w-2xl mx-auto">Revolutionize Education with Ednify: Ignite the Future of Learning!</p>
  </div>
</section>

<!-- Core modules -->
<section class="py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-14 fu">
      <h2 class="text-3xl font-black text-slate-900 mb-3">The modules designed are specifically designed to meet your needs.</h2>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-7">

      <div class="feat-card rounded-2xl p-8 fu">
        <div class="w-12 h-12 rounded-xl mb-5 flex items-center justify-center" style="background:rgba(var(--primary-rgb),.12)">
          <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="var(--primary)" stroke-width="2" stroke-linecap="round"/><circle cx="9" cy="7" r="4" stroke="var(--primary)" stroke-width="2"/></svg>
        </div>
        <h3 class="font-bold text-lg text-slate-900 mb-3 uppercase tracking-wide text-sm" style="font-family:'DM Sans',sans-serif;color:#64748b;font-size:.7rem;letter-spacing:.08em">Student Management</h3>
        <p class="text-slate-600 text-sm leading-relaxed">Stores every data that's related to the student. Also handles the management of student information, Login profile, results and subject management.</p>
      </div>

      <div class="feat-card rounded-2xl p-8 fu" style="transition-delay:.05s">
        <div class="w-12 h-12 rounded-xl mb-5 flex items-center justify-center" style="background:rgba(245,158,11,.1)">
          <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/></svg>
        </div>
        <h3 class="font-bold text-slate-400 mb-3 uppercase tracking-wide text-xs" style="font-family:'DM Sans',sans-serif">Result Management</h3>
        <p class="text-slate-600 text-sm leading-relaxed">Computes students' results optimized with speed and accuracy. Parents can receive students' result by SMS, email, mobile app and on the parent portal.</p>
      </div>

      <div class="feat-card rounded-2xl p-8 fu" style="transition-delay:.1s">
        <div class="w-12 h-12 rounded-xl mb-5 flex items-center justify-center" style="background:rgba(236,72,153,.1)">
          <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2" stroke="#ec4899" stroke-width="2"/><path d="M1 10h22" stroke="#ec4899" stroke-width="2"/></svg>
        </div>
        <h3 class="font-bold text-slate-400 mb-3 uppercase tracking-wide text-xs" style="font-family:'DM Sans',sans-serif">Payment Channels</h3>
        <p class="text-slate-600 text-sm leading-relaxed">Payment is made possible either through Bank transfer, Debit Card, Bank Payment, or USSD. Payments updates are available on the portal with appropriate receipts.</p>
      </div>

      <div class="feat-card rounded-2xl p-8 fu" style="transition-delay:.15s">
        <div class="w-12 h-12 rounded-xl mb-5 flex items-center justify-center" style="background:rgba(132,204,22,.1)">
          <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" stroke="#84cc16" stroke-width="2"/><path d="M8 21h8M12 17v4" stroke="#84cc16" stroke-width="2" stroke-linecap="round"/></svg>
        </div>
        <h3 class="font-bold text-slate-400 mb-3 uppercase tracking-wide text-xs" style="font-family:'DM Sans',sans-serif">Staff Management</h3>
        <p class="text-slate-600 text-sm leading-relaxed">Keeps a comprehensive list of all school staff members and their information. Staff can be assigned to manage his/her class and subjects.</p>
      </div>

      <div class="feat-card rounded-2xl p-8 fu" style="transition-delay:.2s">
        <div class="w-12 h-12 rounded-xl mb-5 flex items-center justify-center" style="background:rgba(16,185,129,.1)">
          <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" stroke="#10b981" stroke-width="2" stroke-linecap="round"/><rect x="9" y="3" width="6" height="4" rx="1" stroke="#10b981" stroke-width="2"/></svg>
        </div>
        <h3 class="font-bold text-slate-400 mb-3 uppercase tracking-wide text-xs" style="font-family:'DM Sans',sans-serif">Attendance Tracker</h3>
        <p class="text-slate-600 text-sm leading-relaxed">Daily attendance can be ticked and attendance status communicated with parents to indicate lateness, and to ensure proper monitoring.</p>
      </div>

      <div class="feat-card rounded-2xl p-8 fu" style="transition-delay:.25s">
        <div class="w-12 h-12 rounded-xl mb-5 flex items-center justify-center" style="background:rgba(249,115,22,.1)">
          <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="#f97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <h3 class="font-bold text-slate-400 mb-3 uppercase tracking-wide text-xs" style="font-family:'DM Sans',sans-serif">Communication Channel</h3>
        <p class="text-slate-600 text-sm leading-relaxed">Provides a platform for parents to maintain a real-time daily/weekly conversation with the school on the conducts and academic progress of their wards.</p>
      </div>

      <div class="feat-card rounded-2xl p-8 fu" style="transition-delay:.3s">
        <div class="w-12 h-12 rounded-xl mb-5 flex items-center justify-center" style="background:rgba(139,92,246,.1)">
          <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" stroke="#8b5cf6" stroke-width="2" stroke-linecap="round"/></svg>
        </div>
        <h3 class="font-bold text-slate-400 mb-3 uppercase tracking-wide text-xs" style="font-family:'DM Sans',sans-serif">Payroll Management</h3>
        <p class="text-slate-600 text-sm leading-relaxed">The payroll module manages the computation, disbursement, and reporting of employees' salaries efficiently and entirely automating the entire process.</p>
      </div>

      <div class="feat-card rounded-2xl p-8 fu" style="transition-delay:.35s">
        <div class="w-12 h-12 rounded-xl mb-5 flex items-center justify-center" style="background:rgba(var(--primary-rgb),.12)">
          <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" stroke="var(--primary)" stroke-width="2"/><path d="M8 21h8M12 17v4" stroke="var(--primary)" stroke-width="2" stroke-linecap="round"/><path d="M7 8h4M7 11h2" stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <h3 class="font-bold text-slate-400 mb-3 uppercase tracking-wide text-xs" style="font-family:'DM Sans',sans-serif">Computer Based Test</h3>
        <p class="text-slate-600 text-sm leading-relaxed">This module will enable the school to be able to conduct all tests and exams via the use of computer sets and seamlessly synchronize the result.</p>
      </div>

      <div class="feat-card rounded-2xl p-8 fu" style="transition-delay:.4s">
        <div class="w-12 h-12 rounded-xl mb-5 flex items-center justify-center" style="background:rgba(132,204,22,.1)">
          <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12" stroke="#84cc16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <h3 class="font-bold text-slate-400 mb-3 uppercase tracking-wide text-xs" style="font-family:'DM Sans',sans-serif">Reports Management</h3>
        <p class="text-slate-600 text-sm leading-relaxed">This feature generates reports and analytics on various aspects of the school's operations, such as student performance, and financial performance.</p>
      </div>

    </div>
  </div>
</section>

<!-- Portal tabs -->
<section class="py-16" style="background:var(--surface)">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-10 fu">
      <h2 class="text-3xl font-black text-slate-900 mb-2">Dedicated Portals for Everyone</h2>
      <p class="text-slate-500">Purpose-built dashboards for parents, administrators, and teachers.</p>
    </div>
    <!-- Portal switcher tabs -->
    <div class="flex justify-center gap-3 mb-10 fu">
      <button onclick="switchPortal('parent')" id="tab-parent" class="tab-btn active px-5 py-2.5 rounded-xl text-sm font-semibold border border-slate-200 text-slate-600 cursor-pointer">Parent Portal</button>
      <button onclick="switchPortal('admin')" id="tab-admin" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold border border-slate-200 text-slate-600 cursor-pointer">Administrator's Portal</button>
      <button onclick="switchPortal('teacher')" id="tab-teacher" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold border border-slate-200 text-slate-600 cursor-pointer">Teacher's Portal</button>
    </div>

    <!-- Parent Portal -->
    <div id="portal-parent" class="portal-content active">
      <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 lg:p-10">
        <h3 class="text-2xl font-black text-slate-900 mb-2">Parent Portal</h3>
        <p class="text-slate-500 mb-8">The Parent Portal aims to bridge the gap between parents and schools.</p>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="flex gap-4"><div class="num-badge">1</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Real-time Progress Tracking</h4><p class="text-slate-500 text-xs leading-relaxed">Parents can access their child's academic progress, attendance records, and grades in real-time.</p></div></div>
          <div class="flex gap-4"><div class="num-badge">2</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Parent-Teacher Communication</h4><p class="text-slate-500 text-xs leading-relaxed">It makes it simple for parents to have good conversations with teachers, and stay updated with their child's activities.</p></div></div>
          <div class="flex gap-4"><div class="num-badge">3</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Wallet System</h4><p class="text-slate-500 text-xs leading-relaxed">Parents can use the parent wallet to make online payments for school fees, tuition fees, exam fees, and extracurricular activity charges.</p></div></div>
          <div class="flex gap-4"><div class="num-badge">4</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Homework and Assignment</h4><p class="text-slate-500 text-xs leading-relaxed">Access assignments, homework, and project details, making it easier for parents to assist their child with their studies at home.</p></div></div>
          <div class="flex gap-4"><div class="num-badge">5</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Fee and Payment Tracking</h4><p class="text-slate-500 text-xs leading-relaxed">Keep track of school fees, payments made, payment due dates, and receipts. Receive alerts for upcoming payments, reducing the chance of late fees.</p></div></div>
        </div>
      </div>
    </div>

    <!-- Admin Portal -->
    <div id="portal-admin" class="portal-content">
      <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 lg:p-10">
        <h3 class="text-2xl font-black text-slate-900 mb-2">Administrator's Portal</h3>
        <p class="text-slate-500 mb-8">The Administrative Dashboard empowers them to efficiently manage day-to-day operations.</p>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="flex gap-4"><div class="num-badge">1</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Data Analytics</h4><p class="text-slate-500 text-xs leading-relaxed">Gain deep insights into student performance, attendance trends, and other critical data points. Analyze this information to make informed decisions about curriculum improvements and resource allocation.</p></div></div>
          <div class="flex gap-4"><div class="num-badge">2</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Enrollment Management</h4><p class="text-slate-500 text-xs leading-relaxed">Easily manage student enrollment and admissions processes. Monitor application progress, track available seats, and ensure efficient onboarding of new students.</p></div></div>
          <div class="flex gap-4"><div class="num-badge">3</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Staff Management</h4><p class="text-slate-500 text-xs leading-relaxed">Simplify HR processes by maintaining digital records of staff information, contracts, and payroll. Streamline recruitment and onboarding procedures.</p></div></div>
          <div class="flex gap-4"><div class="num-badge">4</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Financial Tracking</h4><p class="text-slate-500 text-xs leading-relaxed">Keep a close eye on the school's financial health with budget management, expense tracking, and revenue reporting tools. Receive alerts for budget deviations.</p></div></div>
          <div class="flex gap-4"><div class="num-badge">5</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Custom Reporting</h4><p class="text-slate-500 text-xs leading-relaxed">Generate custom reports and dashboards tailored to the specific needs of your institution, providing valuable insights for strategic planning.</p></div></div>
        </div>
      </div>
    </div>

    <!-- Teacher Portal -->
    <div id="portal-teacher" class="portal-content">
      <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 lg:p-10">
        <h3 class="text-2xl font-black text-slate-900 mb-2">Teacher's Portal</h3>
        <p class="text-slate-500 mb-8">Everything a teacher needs to manage classes, track progress and communicate.</p>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="flex gap-4"><div class="num-badge">1</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Grading and Scoring of Exams</h4><p class="text-slate-500 text-xs leading-relaxed">Enables teachers to record and manage student grades and academic performances.</p></div></div>
          <div class="flex gap-4"><div class="num-badge">2</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Attendance Marking</h4><p class="text-slate-500 text-xs leading-relaxed">Allow teachers to record and manage student attendance, including the ability to mark students as present or absent. It also provides tools to generate attendance reports.</p></div></div>
          <div class="flex gap-4"><div class="num-badge">3</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Class Assignment</h4><p class="text-slate-500 text-xs leading-relaxed">Teachers can assign assignments for specific subjects and manage their schedule for the various classes assigned.</p></div></div>
          <div class="flex gap-4"><div class="num-badge">4</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">E-Lesson Notes</h4><p class="text-slate-500 text-xs leading-relaxed">Provide tools for teachers to create, manage and share lesson plans, curriculum materials, and teaching resources.</p></div></div>
          <div class="flex gap-4"><div class="num-badge">5</div><div><h4 class="font-bold text-slate-800 text-sm mb-1">Collaboration and Communication</h4><p class="text-slate-500 text-xs leading-relaxed">Promote collaboration among teachers by providing spaces to share ideas and resources. Also facilitates communication between parents, teachers and administrators.</p></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA strip -->
<section class="cta-bg py-20">
  <div class="relative z-10 max-w-3xl mx-auto px-6 text-center">
    <h2 class="text-3xl font-black text-white mb-4">Let's make something great together.</h2>
    <p class="text-slate-400 mb-8">If you have any questions, don't hesitate to contact us.</p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="{{ route('marketing.pricing') }}" class="px-7 py-3.5 rounded-xl font-bold text-black text-sm shadow-lg bg-primary-grad">Get Started</a>
      <button onclick="navigate('contact')" class="px-7 py-3.5 rounded-xl font-semibold text-white border border-white/20 hover:border-white/50 transition text-sm">Contact Us</button>
    </div>
  </div>
</section>
`,

// ─────────── PRICING ───────────
pricing: `
<section class="hero-bg py-24 pt-28">
  <div class="hero-grid"></div>
  <div class="glow w-80 h-80 bottom-0 left-10 opacity-20" style="background:var(--lime)"></div>
  <div class="relative max-w-7xl mx-auto px-6 text-center">
    <div class="inline-flex items-center gap-2 badge px-3 py-1 rounded-full text-xs font-semibold mb-5">Transparent Pricing</div>
    <h1 class="text-5xl lg:text-6xl font-black text-white mb-4">Pricing</h1>
    <p class="text-slate-300 text-xl max-w-xl mx-auto">Revolutionize Education with Ednify: Ignite the Future of Learning!</p>
  </div>
</section>

<section class="py-24 bg-white">
  <div class="max-w-6xl mx-auto px-6">
    <div class="text-center mb-5 fu">
      <h2 class="text-3xl font-black text-slate-900 mb-3">Our Prices</h2>
      <p class="text-slate-500 text-lg max-w-2xl mx-auto">With Ednify, you can unlock the power of efficient school management without breaking the bank.</p>
    </div>

    <!-- Billing toggle -->
    <div class="flex justify-center mb-12 fu">
      <div class="inline-flex bg-slate-100 rounded-xl p-1">
        <button id="toggle-term" onclick="setBilling('term')" class="tab-btn active px-6 py-2.5 rounded-lg text-sm font-semibold cursor-pointer">Termly</button>
        <button id="toggle-year" onclick="setBilling('year')" class="tab-btn px-6 py-2.5 rounded-lg text-sm font-semibold cursor-pointer text-slate-500">Yearly</button>
      </div>
    </div>

    <!-- Plans -->
    <div class="grid md:grid-cols-3 gap-7">

      <!-- Standard -->
      <div class="rounded-2xl border border-slate-200 p-8 fu">
        <div class="w-14 h-14 rounded-2xl mb-5 flex items-center justify-center" style="background:rgba(var(--primary-rgb),.12)">
          <svg width="26" height="26" fill="none" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" stroke="var(--primary)" stroke-width="1.8"/><path d="M8 21h8M12 17v4" stroke="var(--primary)" stroke-width="1.8" stroke-linecap="round"/></svg>
        </div>
        <h3 class="text-xl font-black text-slate-900 mb-1">Standard</h3>
        <div class="flex items-end gap-1 mb-1 mt-3">
          <span class="text-4xl font-black text-slate-900 price-amount" data-term="N700" data-year="N2,100">N700</span>
          <span class="text-slate-400 text-sm mb-1.5 price-period" data-term="/ Term" data-year="/ Year">/ Term</span>
        </div>
        <p class="text-slate-400 text-xs mb-6">Yearly: <span class="font-semibold text-slate-500" id="std-alt">N2,100/year</span></p>
        <a href="{{ route('marketing.pricing') }}" class="block text-center py-3 rounded-xl border border-amber-200 font-bold text-sm hover:bg-amber-50 transition mb-7" style="color:var(--primary)">Choose Plan</a>
        <ul class="space-y-3 text-sm text-slate-600">
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Student management</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Parent management</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Staff management</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> SMS and Email Notification</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Students Attendance</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> School Calendar</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Reports</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> 7/24 Support</li>
        </ul>
      </div>

      <!-- Premium -->
      <div class="rounded-2xl p-8 text-white relative fu" style="background:var(--ink);transition-delay:.1s">
        <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 text-black text-xs font-bold px-4 py-1.5 rounded-full shadow-lg whitespace-nowrap bg-primary">RECOMMENDED</div>
        <div class="w-14 h-14 rounded-2xl mb-5 flex items-center justify-center" style="background:rgba(var(--primary-rgb),.20)">
          <svg width="26" height="26" fill="none" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke="var(--primary)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <h3 class="text-xl font-black mb-1">Premium</h3>
        <div class="flex items-end gap-1 mb-1 mt-3">
          <span class="text-4xl font-black price-amount" data-term="N1,000" data-year="N3,000">N1,000</span>
          <span class="text-slate-400 text-sm mb-1.5 price-period" data-term="/ Term" data-year="/ Year">/ Term</span>
        </div>
        <p class="text-slate-500 text-xs mb-6">Yearly: <span class="font-semibold text-slate-400" id="pre-alt">N3,000/year</span></p>
        <a href="{{ route('marketing.pricing') }}" class="block text-center py-3 rounded-xl font-bold text-black text-sm mb-7 shadow-lg bg-primary-grad">Choose Plan</a>
        <ul class="space-y-3 text-sm text-slate-300">
          <li class="flex gap-2.5"><span class="text-lime-400 font-bold">✓</span> All Standard Features</li>
          <li class="flex gap-2.5"><span class="text-lime-400 font-bold">✓</span> Payroll</li>
          <li class="flex gap-2.5"><span class="text-lime-400 font-bold">✓</span> CBT Exam</li>
          <li class="flex gap-2.5"><span class="text-lime-400 font-bold">✓</span> Medical Records Reports</li>
          <li class="flex gap-2.5"><span class="text-lime-400 font-bold">✓</span> Payment Gateway Integration</li>
          <li class="flex gap-2.5"><span class="text-lime-400 font-bold">✓</span> Student Progress Report</li>
        </ul>
      </div>

      <!-- Corporate -->
      <div class="rounded-2xl border border-slate-200 p-8 fu" style="transition-delay:.2s">
        <div class="w-14 h-14 rounded-2xl mb-5 flex items-center justify-center" style="background:rgba(132,204,22,.1)">
          <svg width="26" height="26" fill="none" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" stroke="#84cc16" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><polyline points="9 22 9 12 15 12 15 22" stroke="#84cc16" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <h3 class="text-xl font-black text-slate-900 mb-1">Corporate Plan</h3>
        <div class="flex items-end gap-1 mb-1 mt-3">
          <span class="text-4xl font-black text-slate-900 price-amount" data-term="N1,500" data-year="N4,500">N1,500</span>
          <span class="text-slate-400 text-sm mb-1.5 price-period" data-term="/ Term" data-year="/ Year">/ Term</span>
        </div>
        <p class="text-slate-400 text-xs mb-6">Yearly: <span class="font-semibold text-slate-500" id="cor-alt">N4,500/year</span></p>
        <a href="{{ route('marketing.pricing') }}" class="block text-center py-3 rounded-xl border border-slate-200 text-slate-700 font-bold text-sm hover:bg-slate-50 transition mb-7">Choose Plan</a>
        <ul class="space-y-3 text-sm text-slate-600">
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> All Premium Features</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Hostel Management</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Admission Management</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Transport Management</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Account Management</li>
        </ul>
      </div>

    </div>

    <!-- Not sure block -->
    <div class="mt-14 bg-slate-50 rounded-2xl p-8 fu flex flex-col md:flex-row items-center justify-between gap-6">
      <div>
        <h3 class="font-black text-xl text-slate-900 mb-1">Not sure which plan fits your school?</h3>
        <p class="text-slate-500 text-sm">Our team is happy to help you pick the right plan — no pressure, just honest advice.</p>
      </div>
      <button onclick="navigate('contact')" class="flex-shrink-0 px-7 py-3 rounded-xl text-sm font-bold text-black whitespace-nowrap bg-primary-grad">Talk to Us →</button>
    </div>
  </div>
</section>
`,

// ─────────── CONTACT ───────────
contact: `
<section class="hero-bg py-24 pt-28">
  <div class="hero-grid"></div>
  <div class="glow w-72 h-72 top-0 right-0 opacity-20 bg-primary"></div>
  <div class="relative max-w-7xl mx-auto px-6 text-center">
    <div class="inline-flex items-center gap-2 badge px-3 py-1 rounded-full text-xs font-semibold mb-5">We'd love to hear from you</div>
    <h1 class="text-5xl lg:text-6xl font-black text-white mb-4">Contact Us</h1>
    <p class="text-slate-300 text-xl max-w-xl mx-auto">Have any questions? Reach out to us and we will get back to you shortly.</p>
  </div>
</section>

<section class="py-24 bg-white">
  <div class="max-w-6xl mx-auto px-6 grid lg:grid-cols-5 gap-14">

    <!-- Info -->
    <div class="lg:col-span-2 fu">
      <h2 class="text-2xl font-black text-slate-900 mb-8">Get in Touch</h2>
      <div class="space-y-6">
        <div class="flex gap-4 items-start">
          <div class="w-11 h-11 rounded-xl flex-shrink-0 flex items-center justify-center" style="background:rgba(var(--primary-rgb),.12)">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke="var(--primary)" stroke-width="2"/><circle cx="12" cy="10" r="3" stroke="var(--primary)" stroke-width="2"/></svg>
          </div>
          <div>
            <p class="font-bold text-slate-500 text-xs uppercase tracking-wider mb-1">Address</p>
            <p class="text-slate-700 text-sm leading-relaxed">Suite 1 Grace, Gas House, Omobolanle, Osogbo</p>
          </div>
        </div>
        <div class="flex gap-4 items-start">
          <div class="w-11 h-11 rounded-xl flex-shrink-0 flex items-center justify-center" style="background:rgba(132,204,22,.1)">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.27h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16l.19.92z" stroke="#84cc16" stroke-width="2"/></svg>
          </div>
          <div>
            <p class="font-bold text-slate-500 text-xs uppercase tracking-wider mb-1">Phone</p>
            <a href="tel:+2348037918201" class="block text-sm transition font-medium hover:opacity-90" style="color:var(--primary)">+234 803 791 8201</a>
            <a href="tel:+2348114557289" class="block text-sm transition font-medium hover:opacity-90" style="color:var(--primary)">+234 811 455 7289</a>
          </div>
        </div>
        <div class="flex gap-4 items-start">
          <div class="w-11 h-11 rounded-xl flex-shrink-0 flex items-center justify-center" style="background:rgba(245,158,11,.1)">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="#f59e0b" stroke-width="2"/><polyline points="22,6 12,13 2,6" stroke="#f59e0b" stroke-width="2"/></svg>
          </div>
          <div>
            <p class="font-bold text-slate-500 text-xs uppercase tracking-wider mb-1">E-mail</p>
            <a href="mailto:hello@ednifysms.com" class="block text-sm transition font-medium hover:opacity-90" style="color:var(--primary)">hello@ednifysms.com</a>
            <a href="mailto:sales@ednifysms.com" class="block text-sm transition font-medium hover:opacity-90" style="color:var(--primary)">sales@ednifysms.com</a>
          </div>
        </div>
      </div>
      <!-- Map placeholder -->
      <div class="mt-10 rounded-2xl overflow-hidden border border-slate-100 shadow-sm" style="height:180px;background:linear-gradient(135deg,#e0f2fe,#f0fdf4)">
        <div class="w-full h-full flex flex-col items-center justify-center gap-2">
          <svg width="28" height="28" fill="none" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke="var(--primary)" stroke-width="1.8"/><circle cx="12" cy="10" r="3" stroke="var(--primary)" stroke-width="1.8"/></svg>
          <p class="text-sm text-slate-500 font-medium">Osogbo, Osun State, Nigeria</p>
          <a href="https://maps.google.com/?q=Osogbo,Osun,Nigeria" target="_blank" class="text-xs font-semibold hover:underline" style="color:var(--primary)">Open in Google Maps →</a>
        </div>
      </div>
    </div>

    <!-- Form -->
    <div class="lg:col-span-3 fu" style="transition-delay:.1s">
      <div class="bg-white rounded-2xl border border-slate-100 shadow-lg p-8">
        <h2 class="text-2xl font-black text-slate-900 mb-2">Send Us a Message</h2>
        <p class="text-slate-500 text-sm mb-7">Fill out the form below and we'll get back to you shortly.</p>
        <form id="contact-form" onsubmit="submitForm(event)" class="space-y-5">
          <div class="grid sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">First Name *</label>
              <input required type="text" class="form-input" placeholder="John"/>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Last Name *</label>
              <input required type="text" class="form-input" placeholder="Adeyemi"/>
            </div>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Email Address *</label>
            <input required type="email" class="form-input" placeholder="principal@yourschool.edu.ng"/>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Phone Number</label>
            <input type="tel" class="form-input" placeholder="+234 800 000 0000"/>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">School Name</label>
            <input type="text" class="form-input" placeholder="Your School Name"/>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Message *</label>
            <textarea required rows="4" class="form-input resize-none" placeholder="Tell us about your school and what you need…"></textarea>
          </div>
          <button type="submit" id="submit-btn" class="w-full py-3.5 rounded-xl font-bold text-black text-sm shadow-lg transition hover:opacity-90 bg-primary-grad">
            Send Message →
          </button>
        </form>
        <div id="form-success" class="hidden text-center py-10">
          <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style="background:rgba(132,204,22,.1)">
            <svg width="28" height="28" fill="none" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke="#84cc16" stroke-width="2" stroke-linecap="round"/><polyline points="22 4 12 14.01 9 11.01" stroke="#84cc16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </div>
          <h3 class="font-black text-xl text-slate-900 mb-2">Message Sent!</h3>
          <p class="text-slate-500 text-sm">Thank you for reaching out. We'll get back to you shortly.</p>
        </div>
      </div>
    </div>
  </div>
</section>
`
};

// ═══════════════════════════════════
// ROUTING
// ═══════════════════════════════════
function navigate(page) {
  if (!pages[page]) return;
  const container = document.getElementById('page');
  container.style.animation = 'none';
  container.offsetHeight;
  container.style.animation = '';
  container.innerHTML = pages[page];

  document.querySelectorAll('.nav-link[data-page]').forEach(el => {
    el.classList.toggle('active', el.dataset.page === page);
  });
  document.getElementById('site-footer').style.display = 'block';
  window.scrollTo({top: 0, behavior: 'instant'});
  setTimeout(initFadeUps, 50);
}

function initFadeUps() {
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('vis'); obs.unobserve(e.target); } });
  }, {threshold: 0.08});
  document.querySelectorAll('.fu').forEach(el => { el.classList.remove('vis'); obs.observe(el); });
}

// ═══════════════════════════════════
// FEATURES portal tabs
// ═══════════════════════════════════
function switchPortal(name) {
  ['parent','admin','teacher'].forEach(p => {
    document.getElementById('portal-' + p)?.classList.toggle('active', p === name);
    document.getElementById('tab-' + p)?.classList.toggle('active', p === name);
  });
}

// ═══════════════════════════════════
// PRICING billing toggle
// ═══════════════════════════════════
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
  // flip the "alt" displays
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

// ═══════════════════════════════════
// CONTACT FORM
// ═══════════════════════════════════
function submitForm(e) {
  e.preventDefault();
  const btn = document.getElementById('submit-btn');
  btn.textContent = 'Sending…';
  btn.disabled = true;
  setTimeout(() => {
    document.getElementById('contact-form').style.display = 'none';
    document.getElementById('form-success').classList.remove('hidden');
  }, 1200);
}

// ═══════════════════════════════════
// MOBILE MENU
// ═══════════════════════════════════
function toggleMobile() {
  document.getElementById('mobile-menu').classList.toggle('open');
}

// ═══════════════════════════════════
// NAVBAR SCROLL
// ═══════════════════════════════════
window.addEventListener('scroll', () => {
  document.getElementById('navbar').style.boxShadow = window.scrollY > 10
    ? '0 2px 20px rgba(0,0,0,0.07)' : '';
});

// ═══════════════════════════════════
// INIT
// ═══════════════════════════════════
navigate('home');
</script>
</body>
</html>
