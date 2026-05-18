<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Panel')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">
</head>

<body class="min-h-screen flex flex-col bg-gray-100 text-gray-800 font-sans">

  <!-- 🔹 Sidebar -->
<!-- 🔹 Sidebar -->
<aside id="sidebar"
  class="fixed top-0 left-0 h-full w-64 bg-gray-800 text-white z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out overflow-y-auto">

  <!-- Sidebar Header -->
  <div class="p-4 flex justify-between items-center border-b border-gray-700">
    <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold tracking-wide">Admin Panel</a>
    <button id="closeSidebar" class="md:hidden text-gray-400 hover:text-white">✕</button>
  </div>

  <!-- Sidebar Content -->
  <nav class="mt-4 pb-16 space-y-1">

    <!-- 🟩 ADMIN SECTION -->
    <div class="border-b border-gray-700">
      <button class="w-full flex justify-between items-center px-6 py-2 text-left hover:bg-gray-700 focus:outline-none toggle-btn">
        🧩 Admin Section
        <svg class="w-4 h-4 ml-2 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
             d="M9 5l7 7-7 7" /></svg>
      </button>
      <div class="hidden submenu space-y-1 bg-gray-700">
        <a href="{{ route('users.index') }}" class="block px-10 py-2 hover:bg-gray-600">👥 All Users</a>
        <a href="{{ url('coupons') }}" class="block px-10 py-2 hover:bg-gray-600">🎟️ Coupon Add</a>
        <a href="{{ route('official_costs.index') }}" class="block px-10 py-2 hover:bg-gray-600">💰 Official Cost</a>
        <a href="{{ url('companies') }}" class="block px-10 py-2 hover:bg-gray-600">📋 User Template</a>
        <a href="{{ url('reviews') }}" class="block px-10 py-2 hover:bg-gray-600">⭐ Reviews</a>
        <a href="{{ url('replies') }}" class="block px-10 py-2 hover:bg-gray-600">💬 Comment Reply</a>
        <a href="{{ route('democlass.index') }}" class="block px-10 py-2 hover:bg-gray-600">🎓 Demo Class</a>
      </div>
    </div>

    <!-- 🟨 EXAM SECTION -->
    <div class="border-b border-gray-700">
      <button class="w-full flex justify-between items-center px-6 py-2 text-left hover:bg-gray-700 focus:outline-none toggle-btn">
        🧠 Course Exam Order
        <svg class="w-4 h-4 ml-2 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
             d="M9 5l7 7-7 7" /></svg>
      </button>
      <div class="hidden submenu space-y-1 bg-gray-700">
        <a href="{{ url('admin/user-courses') }}" class="block px-10 py-2 hover:bg-gray-600">💻 Online Course Request</a>
        <a href="{{ url('admin/orders') }}" class="block px-10 py-2 hover:bg-gray-600">📦 Order Product  Request</a>
        <a href="{{ url('exam-attempts') }}" class="block px-10 py-2 hover:bg-gray-600">🧾 Online Exam Request</a>
        <a href="{{ route('admin.payments.admitlist') }}" class="block px-10 py-2 hover:bg-gray-600">📝 Offline Exam Request</a>
        <a href="{{ url('offline-exams') }}" class="block px-10 py-2 hover:bg-gray-600">💸 Offline Exams Discount Page</a>
        <a href="{{ route('admin.guestexam.index') }}" class="block px-10 py-2 hover:bg-gray-600">👨‍🎓Offline Exam Participent List</a>
        {{-- <a href="{{ route('admin.guestexam.index') }}" class="block px-10 py-2 hover:bg-gray-600">👨‍🎓Online Attendant List</a> --}}
        <a href="{{ route('admin.offline.enroll.form') }}" class="block px-10 py-2 hover:bg-gray-600">➕ Add Offline EXam Enrol</a>

       
      </div>

       <!-- Student Nested Submenu -->
        <div class="relative">
          <button class="w-full flex justify-between items-center px-10 py-2 hover:bg-gray-600 focus:outline-none nested-btn">
            🧑‍🎓 Student
            <svg class="w-4 h-4 ml-2 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round"
                 stroke-width="2" d="M9 5l7 7-7 7" /></svg>
          </button>
          <div class="hidden nested-submenu bg-gray-600">
            <a href="{{ url('studentadmits/create') }}" class="block px-12 py-2 hover:bg-gray-500">➕ Add New</a>
            <a href="{{ url('studentadmits_pages') }}" class="block px-12 py-2 hover:bg-gray-500">📋 All Students</a>
            <a href="{{ url('studentreviews_pages') }}" class="block px-10 py-2 hover:bg-gray-600">🏆 Student Success</a>
          </div>
        </div>
    </div>

    <!-- 🟦 OTHERS SECTION -->
    <div class="border-b border-gray-700">
      <button class="w-full flex justify-between items-center px-6 py-2 text-left hover:bg-gray-700 focus:outline-none toggle-btn">
        ⚙️ Others Section
        <svg class="w-4 h-4 ml-2 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
             d="M9 5l7 7-7 7" /></svg>
      </button>
      <div class="hidden submenu space-y-1 bg-gray-700">
        <a href="{{ url('gallery_pages') }}" class="block px-10 py-2 hover:bg-gray-600">🖼️ Gallery</a>
        <a href="{{ url('members_pages') }}" class="block px-10 py-2 hover:bg-gray-600">👨‍👩‍👧 Members</a>
        <a href="{{ url('categories_pages') }}" class="block px-10 py-2 hover:bg-gray-600">📂 Category</a>
     
        <a href="{{ url('batches_pages') }}" class="block px-10 py-2 hover:bg-gray-600">📅 Batches</a>
        <a href="{{ url('courses_pages') }}" class="block px-10 py-2 hover:bg-gray-600">📘 Courses</a>
        <a href="{{ url('offers') }}" class="block px-10 py-2 hover:bg-gray-600">🎁 Offers</a>
        <a href="{{ url('products') }}" class="block px-10 py-2 hover:bg-gray-600">📚 Product / Book</a>
      </div>
    </div>

  </nav>
</aside>



  <!-- 🔹 Overlay (for mobile) -->
  <div id="sidebarBackdrop" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden md:hidden"></div>

  <!-- 🔹 Main Layout -->
  <div class="flex flex-col md:flex-row flex-1 min-h-screen">
    <div class="flex-1 flex flex-col md:ml-64 transition-all duration-300 ease-in-out">

      <!-- Header -->
      <header class="flex justify-between items-center bg-white shadow px-4 py-3 sticky top-0 z-20">
        <div class="flex items-center gap-3">
          <button id="openSidebar" class="md:hidden text-gray-700 text-xl">☰</button>
          <h1 class="text-base sm:text-xl md:text-2xl font-bold">@yield('page-title', 'Dashboard')</h1>
        </div>

        <div class="relative">
          <button id="profileButton"
            class="flex items-center gap-2 border rounded px-3 py-1 text-sm bg-white hover:bg-gray-50">
            Admin
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div id="profileMenu"
            class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg hidden ring-1 ring-black ring-opacity-5">
            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">My Profile</a>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
            </form>
          </div>
        </div>
      </header>

      <!-- Main Page Content -->
      <main class="flex-1 p-3 sm:p-4 md:p-6 bg-gray-50 overflow-y-auto">
        @yield('content')
      </main>

    </div>
  </div>

  <!-- 🔹 JS -->
  <script>
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const openSidebar = document.getElementById('openSidebar');
    const closeSidebar = document.getElementById('closeSidebar');
    const profileButton = document.getElementById('profileButton');
    const profileMenu = document.getElementById('profileMenu');

    // Sidebar toggle (mobile)
    openSidebar?.addEventListener('click', () => {
      sidebar.classList.remove('-translate-x-full');
      backdrop.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
    });
    closeSidebar?.addEventListener('click', () => {
      sidebar.classList.add('-translate-x-full');
      backdrop.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    });
    backdrop?.addEventListener('click', () => {
      sidebar.classList.add('-translate-x-full');
      backdrop.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    });

    // Profile dropdown
    profileButton?.addEventListener('click', () => profileMenu.classList.toggle('hidden'));
    window.addEventListener('click', (e) => {
      if (!profileButton.contains(e.target) && !profileMenu.contains(e.target))
        profileMenu.classList.add('hidden');
    });
  </script>
<!-- JS for Dropdowns -->
<script>
  // Main section toggle
  document.querySelectorAll('.toggle-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const submenu = btn.nextElementSibling;
      const icon = btn.querySelector('svg');
      submenu.classList.toggle('hidden');
      icon.classList.toggle('rotate-90');
    });
  });

  // Nested student submenu toggle
  document.querySelectorAll('.nested-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const submenu = btn.nextElementSibling;
      const icon = btn.querySelector('svg');
      submenu.classList.toggle('hidden');
      icon.classList.toggle('rotate-90');
    });
  });
</script>
</body>
</html>
