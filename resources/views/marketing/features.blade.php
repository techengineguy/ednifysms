@extends('layouts.marketing')

@section('title', 'Ednify SMS – Features')

@section('content')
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
        <h3 class="font-bold text-slate-400 mb-3 uppercase tracking-wide text-xs" style="font-family:'DM Sans',sans-serif">Student Management</h3>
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
    <div class="flex justify-center gap-3 mb-10 fu">
      <button onclick="switchPortal('parent')" id="tab-parent" class="tab-btn active px-5 py-2.5 rounded-xl text-sm font-semibold border border-slate-200 text-slate-600 cursor-pointer" type="button">Parent Portal</button>
      <button onclick="switchPortal('admin')" id="tab-admin" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold border border-slate-200 text-slate-600 cursor-pointer" type="button">Administrator's Portal</button>
      <button onclick="switchPortal('teacher')" id="tab-teacher" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold border border-slate-200 text-slate-600 cursor-pointer" type="button">Teacher's Portal</button>
    </div>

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
      <a href="{{ route('marketing.contact') }}" class="px-7 py-3.5 rounded-xl font-semibold text-white border border-white/20 hover:border-white/50 transition text-sm">Contact Us</a>
    </div>
  </div>
</section>
@endsection

