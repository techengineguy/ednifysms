@extends('layouts.marketing')

@section('title', 'Ednify SMS – Home')

@section('content')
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
        <a href="{{ route('marketing.features') }}" class="px-7 py-3.5 rounded-xl font-semibold text-white border border-white/20 hover:border-white/50 transition text-sm">Explore Features</a>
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
    <div class="flex flex-wrap justify-center items-center gap-x-10 gap-y-6">
      <img src="{{ asset('images/victory_montessori.jpg') }}" alt="Victory Montessori" class="h-10 w-auto opacity-70 grayscale hover:grayscale-0 hover:opacity-100 transition"/>
      <img src="{{ asset('images/adeleke_university.png') }}" alt="Adeleke University" class="h-10 w-auto opacity-70 grayscale hover:grayscale-0 hover:opacity-100 transition"/>
      <img src="{{ asset('images/first_foundation.png') }}" alt="First Foundation" class="h-10 w-auto opacity-70 grayscale hover:grayscale-0 hover:opacity-100 transition"/>
      <img src="{{ asset('images/precious_corner.png') }}" alt="Precious Corner" class="h-10 w-auto opacity-70 grayscale hover:grayscale-0 hover:opacity-100 transition"/>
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
@endsection

