<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">
    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-white transform -translate-x-full lg:translate-x-0 lg:static lg:inset-0 sidebar-transition shadow-xl">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-800">
                <div class="flex items-center space-x-3">
                    <div class="bg-slate-500 p-2 rounded-lg">
                        <i class="fas fa-network-wired text-white" aria-hidden="true"></i>
                    </div>
                    <span class="text-lg font-bold tracking-tight">Optic System</span>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-200 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <nav class="mt-6 px-4 space-y-1">
                <a href="/"
                    class="flex items-center px-4 py-3 text-sm font-medium bg-slate-800 rounded-lg group transition-colors">
                    <i class="fas fa-th-large w-5 text-slate-400 group-hover:text-white mr-3"></i>
                    Dashboard
                </a>

                <!-- Dropdown: User Managerment -->
                <div class="space-y-1">
                    <button onclick="toggleDropdown('dropdown-User Managerment')"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-slate-800 rounded-lg group transition-colors">
                        <div class="flex items-center">
                            <i class="fas fa-users w-5 text-slate-400 group-hover:text-white mr-3"></i>
                            User
                        </div>
                        <i id="chevron-dropdown-User Managerment"
                            class="fas fa-chevron-down text-[10px] text-slate-400 group-hover:text-white transition-transform duration-200"></i>
                    </button>
                    <div id="dropdown-User Managerment"
                        class="max-h-0 opacity-0 pl-12 space-y-1 overflow-hidden transition-all duration-300 ease-in-out">
                        <a href="{{ url('user/index') }}" class="block py-2 text-sm text-slate-300 hover:text-white">All
                            Users
                            Records</a>
                        <a href="{{ url('user/create') }}"
                            class="block py-2 text-sm text-slate-300 hover:text-white">Add User Record</a>
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">User Card
                            Records</a>
                    </div>
                </div>

                <!-- Dropdown: Entity Management -->
                <div class="space-y-1">
                    <button onclick="toggleDropdown('dropdown-Entity Management')"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-slate-800 rounded-lg group transition-colors">
                        <div class="flex items-center">
                            <i class="fas fa-network-wired w-5 text-slate-400 group-hover:text-white mr-3"></i>
                            Entity Management
                        </div>
                        <i id="chevron-dropdown-Entity Management"
                            class="fas fa-chevron-down text-[10px] text-slate-400 group-hover:text-white transition-transform duration-200"></i>
                    </button>
                    <div id="dropdown-Entity Management"
                        class="max-h-0 opacity-0 pl-12 space-y-1 overflow-hidden transition-all duration-300 ease-in-out">
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">All Records Entity
                            Management
                        </a>
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">Add New Record
                            Entity Management</a>
                        </a>

                    </div>
                </div>

                <!-- Dropdown: Route Gateway -->
                <div class="space-y-1">
                    <button onclick="toggleDropdown('dropdown-Route Gateway')"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-slate-800 rounded-lg group transition-colors">
                        <div class="flex items-center">
                            <i class="fas fa-route w-5 text-slate-400 group-hover:text-white mr-3"></i>
                            Route Gateway
                        </div>
                        <i id="chevron-dropdown-Route Gateway"
                            class="fas fa-chevron-down text-[10px] text-slate-400 group-hover:text-white transition-transform duration-200"></i>
                    </button>
                    <div id="dropdown-Route Gateway"
                        class="max-h-0 opacity-0 pl-12 space-y-1 overflow-hidden transition-all duration-300 ease-in-out">
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">All Records Route
                            Gateway</a>
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">Add Records Route
                            Gateway</a>
                        </a>

                    </div>
                </div>


                <!-- Dropdown: Route Path -->
                <div class="space-y-1">
                    <button onclick="toggleDropdown('dropdown-Route Path')"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-slate-800 rounded-lg group transition-colors">
                        <div class="flex items-center">
                            <i class="fas fa-route w-5 text-slate-400 group-hover:text-white mr-3"></i>
                            Route Path
                        </div>
                        <i id="chevron-dropdown-Route Path"
                            class="fas fa-chevron-down text-[10px] text-slate-400 group-hover:text-white transition-transform duration-200"></i>
                    </button>
                    <div id="dropdown-Route Path"
                        class="max-h-0 opacity-0 pl-12 space-y-1 overflow-hidden transition-all duration-300 ease-in-out">
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">All Records Route
                            Path</a>
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">Add Records Route
                            Path</a>

                    </div>
                </div>
                <!-- Dropdown:Location box-->
                <div class="space-y-1">
                    <button onclick="toggleDropdown('dropdown-Location-Box')"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-slate-800 rounded-lg group transition-colors">
                        <div class="flex items-center">
                            <i class="fas fa-location w-5 text-slate-400 group-hover:text-white mr-3"></i>
                            Location Box
                        </div>
                        <i id="chevron-dropdown-Location-Box"
                            class="fas fa-chevron-down text-[10px] text-slate-400 group-hover:text-white transition-transform duration-200"></i>
                    </button>
                    <div id="dropdown-Location-Box"
                        class="max-h-0 opacity-0 pl-12 space-y-1 overflow-hidden transition-all duration-300 ease-in-out">
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">All Records
                            Location Box</a>
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">Add Records
                            Location Box</a>

                    </div>
                </div>

                <!-- Dropdown:Terminal box-->
                <div class="space-y-1">
                    <button onclick="toggleDropdown('dropdown-Terminal-Box')"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-slate-800 rounded-lg group transition-colors">
                        <div class="flex items-center">
                            <i class="fas fa-box w-5 text-slate-400 group-hover:text-white mr-3"></i>
                            Terminal Box
                        </div>
                        <i id="chevron-dropdown-Terminal-Box"
                            class="fas fa-chevron-down text-[10px] text-slate-400 group-hover:text-white transition-transform duration-200"></i>
                    </button>
                    <div id="dropdown-Terminal-Box"
                        class="max-h-0 opacity-0 pl-12 space-y-1 overflow-hidden transition-all duration-300 ease-in-out">
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">All Records
                            Terminal Box</a>
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">Add Records
                            Terminal Box</a>

                    </div>
                </div>

                <!-- Dropdown:Project box-->
                <div class="space-y-1">
                    <button onclick="toggleDropdown('dropdown-Project-Box')"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-slate-800 rounded-lg group transition-colors">
                        <div class="flex items-center">
                            <i class="fas fa-folder w-5 text-slate-400 group-hover:text-white mr-3"></i>
                            Project
                        </div>
                        <i id="chevron-dropdown-products"
                            class="fas fa-chevron-down text-[10px] text-slate-400 group-hover:text-white transition-transform duration-200"></i>
                    </button>
                    <div id="dropdown-Project-Box"
                        class="max-h-0 opacity-0 pl-12 space-y-1 overflow-hidden transition-all duration-300 ease-in-out">
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">All Records
                            Project Box</a>
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">Add Records
                            Project Box</a>

                    </div>
                </div>
                <!-- Dropdown:Switch Info-->
                <div class="space-y-1">
                    <button onclick="toggleDropdown('dropdown-Switch-Info')"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-slate-800 rounded-lg group transition-colors">
                        <div class="flex items-center">
                            <i class="fas fa-network-wired w-5 text-slate-400 group-hover:text-white mr-3"></i>
                            Switch Info
                        </div>
                        <i id="chevron-dropdown-products"
                            class="fas fa-chevron-down text-[10px] text-slate-400 group-hover:text-white transition-transform duration-200"></i>
                    </button>
                    <div id="dropdown-Switch-Info"
                        class="max-h-0 opacity-0 pl-12 space-y-1 overflow-hidden transition-all duration-300 ease-in-out">
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">All Records
                            Switch Info</a>
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">Add Records
                            Switch Info</a>

                    </div>
                </div>
                <!-- Dropdown:CCTV Management-->
                <div class="space-y-1">
                    <button onclick="toggleDropdown('dropdown-CCTV-Management')"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-slate-800 rounded-lg group transition-colors">
                        <div class="flex items-center">
                            <i class="fas fa-camera w-5 text-slate-400 group-hover:text-white mr-3"></i>
                            CCTV Management
                        </div>
                        <i id="chevron-dropdown-products"
                            class="fas fa-chevron-down text-[10px] text-slate-400 group-hover:text-white transition-transform duration-200"></i>
                    </button>
                    <div id="dropdown-CCTV-Management"
                        class="max-h-0 opacity-0 pl-12 space-y-1 overflow-hidden transition-all duration-300 ease-in-out">
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">All Records CCTV
                            Management</a>
                        <a href="#" class="block py-2 text-sm text-slate-300 hover:text-white">Add Records CCTV
                            Management</a>

                    </div>
                </div>
                <div class="pt-4 pb-2">
                    <span class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Reports
                        Managerment</span>
                </div>
                <a href="#"
                    class="flex items-center px-4 py-3 text-sm font-medium hover:bg-slate-800 rounded-lg group transition-colors">
                    <i class="fas fa-file-invoice-dollar w-5 text-slate-400 group-hover:text-white mr-3"></i>
                    Reports
                </a>
                <a href="#"
                    class="flex items-center px-4 py-3 text-sm font-medium hover:bg-slate-800 rounded-lg group transition-colors">
                    <i class="fas fa-chart-pie w-5 text-slate-400 group-hover:text-white mr-3"></i>
                    Analytics
                </a>
                <div class="pt-4 pb-2 border-t border-slate-800">
                    <a href="#"
                        class="flex items-center px-4 py-3 text-sm font-medium hover:bg-slate-800 rounded-lg group transition-colors">
                        <i class="fas fa-cog w-5 text-slate-400 group-hover:text-white mr-3"></i>
                        Settings
                    </a>
                </div>
            </nav>

            <div class="absolute bottom-0 w-full p-4 border-t border-slate-800">
                <div class="flex items-center p-2 rounded-lg hover:bg-slate-800 cursor-pointer group">
                    <img class="h-8 w-8 rounded-full object-cover ring-2 ring-slate-500 group-hover:ring-white transition-all"
                        src="Image/vuth.jpg" alt="Avatar">
                    <div class="ml-3">
                        <p class="text-sm font-medium text-white">Mrr.Saravuth</p>
                        <p class="text-xs text-slate-300">Administrator</p>
                    </div>
                    <i class="fas fa-sign-out-alt ml-auto text-slate-400 hover:text-white"></i>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 bg-gray-50 overflow-hidden">

            <!-- Top Header -->
            <header class="bg-white border-b border-gray-200 z-30">
                <div class="px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
                    <div class="flex items-center">
                        <button onclick="toggleSidebar()"
                            class="lg:hidden p-2 rounded-md text-gray-500 hover:text-gray-900 hover:bg-gray-100">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <div class="ml-4 lg:ml-0 relative w-64 md:w-96">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" placeholder="Search data, reports..."
                                class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-gray-50 placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-slate-500 focus:border-slate-500 sm:text-sm transition-all">
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <button class="p-2 rounded-full text-gray-400 hover:text-slate-600 hover:bg-slate-50 relative">
                            <i class="fas fa-bell"></i>
                            <span
                                class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                        </button>
                        <div
                            class="flex items-center space-x-2 p-1 pr-3 rounded-full bg-gray-50 border border-gray-200">
                            <img class="h-8 w-8 rounded-full border border-white" src="Image/vuth.jpg"
                                alt="User">
                            <span class="hidden md:block text-sm font-medium text-gray-700">Mrr.Saravuth</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Scrollable Body Content -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">



                @yield('Main-Content')


            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 py-4 px-6 text-center">
                <p class="text-md text-black font-bold">Fiber Optic Route Managerment system</p>
            </footer>
        </div>
    </div>
    <script>
        // Sidebar Toggle Logic
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');

        }

        // Dropdown Toggle Logic
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            const chevron = document.getElementById(`chevron-${id}`);

            // Toggle animation classes
            if (dropdown.classList.contains('max-h-0')) {
                dropdown.classList.remove('max-h-0', 'opacity-0');
                dropdown.classList.add('max-h-40', 'opacity-100');
            } else {
                dropdown.classList.add('max-h-0', 'opacity-0');
                dropdown.classList.remove('max-h-40', 'opacity-100');
            }

            if (chevron) {
                chevron.classList.toggle('rotate-180');
            }
        }
    </script>

    <!-- Scripts -->

</body>

</html>
