@extends('layouts.marketing')

@section('title', 'Ednify SMS – Pricing')

@section('content')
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

    <div class="flex justify-center mb-12 fu">
      <div class="inline-flex bg-slate-100 rounded-xl p-1">
        <button id="toggle-term" onclick="setBilling('term')" class="tab-btn active px-6 py-2.5 rounded-lg text-sm font-semibold cursor-pointer" type="button">Termly</button>
        <button id="toggle-year" onclick="setBilling('year')" class="tab-btn px-6 py-2.5 rounded-lg text-sm font-semibold cursor-pointer text-slate-500" type="button">Yearly</button>
      </div>
    </div>

    <div class="grid md:grid-cols-3 gap-7">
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
        <a href="{{ route('marketing.contact', ['plan' => 'standard']) }}#contact-form" class="block text-center py-3 rounded-xl border border-amber-200 font-bold text-sm hover:bg-amber-50 transition mb-7" style="color:var(--primary)">Choose Plan</a>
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
        <a href="{{ route('marketing.contact', ['plan' => 'premium']) }}#contact-form" class="block text-center py-3 rounded-xl font-bold text-black text-sm mb-7 shadow-lg bg-primary-grad">Choose Plan</a>
        <ul class="space-y-3 text-sm text-slate-300">
          <li class="flex gap-2.5"><span class="text-lime-400 font-bold">✓</span> All Standard Features</li>
          <li class="flex gap-2.5"><span class="text-lime-400 font-bold">✓</span> Payroll</li>
          <li class="flex gap-2.5"><span class="text-lime-400 font-bold">✓</span> CBT Exam</li>
          <li class="flex gap-2.5"><span class="text-lime-400 font-bold">✓</span> Medical Records Reports</li>
          <li class="flex gap-2.5"><span class="text-lime-400 font-bold">✓</span> Payment Gateway Integration</li>
          <li class="flex gap-2.5"><span class="text-lime-400 font-bold">✓</span> Student Progress Report</li>
        </ul>
      </div>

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
        <a href="{{ route('marketing.contact', ['plan' => 'corporate']) }}#contact-form" class="block text-center py-3 rounded-xl border border-slate-200 text-slate-700 font-bold text-sm hover:bg-slate-50 transition mb-7">Choose Plan</a>
        <ul class="space-y-3 text-sm text-slate-600">
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> All Premium Features</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Hostel Management</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Admission Management</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Transport Management</li>
          <li class="flex gap-2.5"><span class="text-lime-500 font-bold">✓</span> Account Management</li>
        </ul>
      </div>
    </div>

    <div class="mt-14 bg-slate-50 rounded-2xl p-8 fu flex flex-col md:flex-row items-center justify-between gap-6">
      <div>
        <h3 class="font-black text-xl text-slate-900 mb-1">Not sure which plan fits your school?</h3>
        <p class="text-slate-500 text-sm">Our team is happy to help you pick the right plan — no pressure, just honest advice.</p>
      </div>
      <a href="{{ route('marketing.contact') }}" class="shrink-0 px-7 py-3 rounded-xl text-sm font-bold text-black whitespace-nowrap bg-primary-grad">Talk to Us →</a>
    </div>
  </div>
</section>
@endsection

