@extends('layouts.marketing')

@section('title', 'Ednify SMS – Contact')

@section('content')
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
    <div class="lg:col-span-2 fu">
      <h2 class="text-2xl font-black text-slate-900 mb-8">Get in Touch</h2>
      <div class="space-y-6">
        <div class="flex gap-4 items-start">
          <div class="w-11 h-11 rounded-xl shrink-0 flex items-center justify-center" style="background:rgba(132,204,22,.1)">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.27h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16l.19.92z" stroke="#84cc16" stroke-width="2"/></svg>
          </div>
          <div>
            <p class="font-bold text-slate-500 text-xs uppercase tracking-wider mb-1">Phone</p>
            <a href="tel:+2348037918201" class="block text-sm transition font-medium hover:opacity-90" style="color:var(--primary)">+234 803 791 8201</a>
            <a href="tel:+2348114557289" class="block text-sm transition font-medium hover:opacity-90" style="color:var(--primary)">+234 811 455 7289</a>
          </div>
        </div>
        <div class="flex gap-4 items-start">
          <div class="w-11 h-11 rounded-xl shrink-0 flex items-center justify-center" style="background:rgba(245,158,11,.1)">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="#f59e0b" stroke-width="2"/><polyline points="22,6 12,13 2,6" stroke="#f59e0b" stroke-width="2"/></svg>
          </div>
          <div>
            <p class="font-bold text-slate-500 text-xs uppercase tracking-wider mb-1">E-mail</p>
            <a href="mailto:hello@ednifysms.com" class="block text-sm transition font-medium hover:opacity-90" style="color:var(--primary)">hello@ednifysms.com</a>
            <a href="mailto:sales@ednifysms.com" class="block text-sm transition font-medium hover:opacity-90" style="color:var(--primary)">sales@ednifysms.com</a>
          </div>
        </div>
      </div>
    </div>

    <div class="lg:col-span-3 fu" style="transition-delay:.1s">
      <div class="bg-white rounded-2xl border border-slate-100 shadow-lg p-8">
        <h2 class="text-2xl font-black text-slate-900 mb-2">Send Us a Message</h2>
        <p class="text-slate-500 text-sm mb-7">Fill out the form below and we'll get back to you shortly.</p>

        @if (session('contact_success'))
          <div class="mb-6 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            Message received. We’ll get back to you shortly.
          </div>
        @endif

        <form id="contact-form" method="POST" action="{{ route('marketing.contact.store') }}" class="space-y-5">
          @csrf
          <div class="grid sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">First Name *</label>
              <input required type="text" class="form-input" id="first_name" name="first_name" placeholder="John"/>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Last Name *</label>
              <input required type="text" class="form-input" id="last_name" name="last_name" placeholder="Adeyemi"/>
            </div>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Email Address *</label>
            <input required type="email" class="form-input" id="email" name="email" placeholder="principal@yourschool.edu.ng"/>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Who you are *</label>
            <select required class="form-input" id="user_kind" name="user_kind">
              <option value="" disabled selected>Select one</option>
              <option value="school_admin">School Admin</option>
              <option value="school_owner">School Owner</option>
              <option value="teacher">Teacher</option>
              <option value="parent">Parent</option>
              <option value="student">Student</option>
            </select>
          </div>
          <div class="grid sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Plan Type *</label>
              <select required class="form-input" id="plan_type" name="plan_type">
                <option value="" disabled selected>Select a plan</option>
                <option value="standard">Standard Plan</option>
                <option value="premium">Premium Plan</option>
                <option value="corporate">Corporate Plan</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">School Type *</label>
              <select required class="form-input" id="school_type" name="school_type">
                <option value="" disabled selected>Select a school type</option>
                <option value="nursery">Nursery</option>
                <option value="primary">Primary</option>
                <option value="secondary">Secondary</option>
                <option value="tertiary">Tertiary</option>
              </select>
            </div>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Phone Number</label>
            <input type="tel" class="form-input" id="phone" name="phone" placeholder="+234 800 000 0000" required />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">School Name</label>
            <input type="text" class="form-input" id="school_name" name="school_name" placeholder="Your School Name"/>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Message *</label>
            <textarea required rows="4" class="form-input resize-none" id="message" name="message" placeholder="Tell us about your school and what you need…"></textarea>
          </div>
          <button type="submit" id="submit-btn" class="w-full py-3.5 rounded-xl font-bold text-black text-sm shadow-lg transition hover:opacity-90 bg-primary-grad">
            Send Message
          </button>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection

