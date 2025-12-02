<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DASAR SALUYU')</title>

    @vite('resources/css/app.css')
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        /* ======= Existing Styles ======= */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0ece6;
            color: #5b4b3a;
        }

        a:hover {
            color: #a67c52;
            transition: color 0.3s ease;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        .parallax {
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
        }

        #navbar {
            transition: all 0.35s ease;
        }

        #navbar.shrink {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 0.3rem 0;
        }

        /* ======= Modal Tab Style ======= */
        .tab-active {
            color: #a67c52;
            border-bottom: 2px solid #a67c52;
            padding-bottom: 4px;
            transition: 0.3s;
        }

        /* Fade + Scale animation */
        .animate-fadeIn {
            animation: fadeIn 0.35s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Swipe Animations */
        .slide-left {
            animation: slideLeft 0.35s ease-out;
        }

        @keyframes slideLeft {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .slide-right {
            animation: slideRight 0.35s ease-out;
        }

        @keyframes slideRight {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Eye Icon */
        .eye-toggle {
            position: absolute;
            right: 10px;
            top: 32px;
            cursor: pointer;
            opacity: 0.6;
        }

        .eye-toggle:hover {
            opacity: 1;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav id="navbar"
        class="bg-white bg-opacity-80 backdrop-blur-md shadow-md fixed w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
            <a href="{{ route('home') }}">
                <span class="text-3xl font-semibold tracking-wide" style="font-family: 'Playfair Display', serif;">
                    DASAR SALUYU
                </span>
            </a>

            <ul class="flex space-x-6 font-medium text-lg">
                <li><a href="{{ route('home') }}" class="underline decoration-2 decoration-black">Home</a></li>
                <li><a href="{{ route('products') }}">Products</a></li>
                <li><a href="{{ route('location') }}">Location</a></li>
            </ul>

            <div>
                @auth
                    <div class="relative inline-block text-left">
                        <button type="button" class="inline-flex items-center font-semibold hover:text-[#a67c52]"
                            id="profileMenuButton">
                            <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-full mr-2" alt="avatar">
                            {{ auth()->user()->name }}
                            <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="profileDropdown"
                            class="hidden absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                            <div class="py-1">
                                <a href="{{ route('profile') }}"
                                    class="block px-4 py-2 text-sm hover:bg-gray-100">Profile</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <button id="openLoginModal" class="font-semibold hover:text-[#a67c52]"></button>
                @endauth

            </div>
        </div>
    </nav>

    <!-- ======= Modal Login/Register (2 TAB) ======= -->
    <div id="loginModal"
        class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-[999] hidden backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl p-8 w-96 relative animate-fadeIn">

            <!-- Close Button -->
            <button id="closeLoginModal"
                class="absolute top-3 right-4 text-gray-500 hover:text-black text-2xl">&times;</button>

            <!-- TAB Buttons -->
            <div class="flex justify-center mb-6 space-x-6 font-semibold text-lg">
                <button id="tabLogin" class="tab-active hover:text-[#a67c52]">Login</button>
                <button id="tabRegister" class="hover:text-[#a67c52]">Register</button>
            </div>

            <!-- LOGIN FORM -->
            <div id="loginContent" class="slide-right">
                <h2 class="text-xl font-semibold mb-4 text-center">Login</h2>

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm mb-1">Email</label>
                        <input name="email" type="email" required
                            class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#a67c52]">
                    </div>

                    <div class="mb-4 relative">
                        <label class="block text-sm mb-1">Password</label>
                        <input id="loginPassword" name="password" type="password" required
                            class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#a67c52]">
                        <span class="eye-toggle" data-target="loginPassword">👁️</span>
                    </div>

                    <button
                        class="w-full bg-[#a67c52] text-white py-2 rounded-lg font-semibold hover:bg-[#8c6239] transition">
                        Login
                    </button>
                </form>
            </div>

            <!-- REGISTER FORM -->
            <div id="registerContent" class="hidden">
                <h2 class="text-xl font-semibold mb-4 text-center">Register</h2>

                <form method="POST" action="{{ route('register.post') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm mb-1">Name</label>
                        <input name="name" type="text" required
                            class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#a67c52]">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm mb-1">Email</label>
                        <input name="email" type="email" required
                            class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#a67c52]">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm mb-1">Phone</label>
                        <input name="phone" type="text" required
                            class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#a67c52]">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm mb-1">Address</label>
                        <textarea name="address" required class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#a67c52]"></textarea>
                    </div>

                    <div class="mb-4 relative">
                        <label class="block text-sm mb-1">Password</label>
                        <input id="registerPassword" name="password" type="password" required
                            class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#a67c52]">
                        <span class="eye-toggle" data-target="registerPassword">👁️</span>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm mb-1">Confirm Password</label>
                        <input name="password_confirmation" type="password" required
                            class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#a67c52]">
                    </div>

                    <button
                        class="w-full bg-[#a67c52] text-white py-2 rounded-lg font-semibold hover:bg-[#8c6239] transition">
                        Register
                    </button>
                </form>

            </div>

        </div>
    </div>

    <!-- Main Content -->
    <div class="pt-20">@yield('content')</div>

    <!-- Footer -->
    <footer class="bg-[#f0ede6] p-10 mt-20">
        <div class="max-w-7xl mx-auto grid grid-cols-3 gap-10">
            <div>
                <img src="{{ asset('images/logo.png') }}" style="width: 110px; opacity: 0.95;">
                <p class="font-semibold mt-4">Customer Service</p>
                <p>Phone: +62 813-1618-1139</p>
                <p>Email: dasarsaluyu9@gmail.com</p>
                <a href="{{ route('location') }}" class="underline hover:text-[#a67c52]">Location</a>
            </div>

            <div>
                <p class="font-semibold mb-1">Info</p>
                <ul class="space-y-1">
                    <li><a href="{{ route('terms') }}" class="underline hover:text-[#a67c52]">Terms</a></li>
                    <li><a href="{{ route('privacy') }}" class="underline hover:text-[#a67c52]">Privacy</a></li>
                    <li><a href="{{ route('information') }}" class="underline hover:text-[#a67c52]">Information
                            Use</a></li>
                </ul>
            </div>

           
        <div class="border-t border-[#b9b1a8] mt-10 pt-4 text-center text-sm text-[#6a5e55]">
            © {{ date('Y') }} <strong>DASAR SALUYU</strong> — All Rights Reserved.
        </div>
    </footer>


    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            easing: 'ease-out-cubic',
            once: true,
            offset: 80
        });

        document.addEventListener('DOMContentLoaded', function() {

            /* ===== Modal Toggle ===== */
            const openBtn = document.getElementById('openLoginModal');
            const closeBtn = document.getElementById('closeLoginModal');
            const modal = document.getElementById('loginModal');

            if (openBtn) openBtn.addEventListener('click', () => modal.classList.remove('hidden'));
            if (closeBtn) closeBtn.addEventListener('click', () => modal.classList.add('hidden'));
            modal.addEventListener('click', e => {
                if (e.target === modal) modal.classList.add('hidden');
            });

            /* ===== Navbar Shrink ===== */
            const navbar = document.getElementById('navbar');
            window.addEventListener('scroll', () => {
                navbar.classList.toggle('shrink', window.scrollY > 50);
            });

            /* ===== Profile Dropdown ===== */
            const menuButton = document.getElementById('profileMenuButton');
            const dropdown = document.getElementById('profileDropdown');
            if (menuButton) {
                menuButton.addEventListener('click', e => {
                    e.stopPropagation();
                    dropdown.classList.toggle('hidden');
                });
                document.addEventListener('click', () => dropdown.classList.add('hidden'));
            }


            /* ===== TAB SWITCH ===== */
            const tabLogin = document.getElementById("tabLogin");
            const tabRegister = document.getElementById("tabRegister");

            const loginContent = document.getElementById("loginContent");
            const registerContent = document.getElementById("registerContent");

            function switchTab(type) {
                if (type === "login") {
                    registerContent.classList.add("hidden");
                    loginContent.classList.remove("hidden");
                    loginContent.classList.add("slide-right");

                    tabLogin.classList.add("tab-active");
                    tabRegister.classList.remove("tab-active");
                } else {
                    loginContent.classList.add("hidden");
                    registerContent.classList.remove("hidden");
                    registerContent.classList.add("slide-left");

                    tabRegister.classList.add("tab-active");
                    tabLogin.classList.remove("tab-active");
                }
            }

            tabLogin.addEventListener("click", () => switchTab("login"));
            tabRegister.addEventListener("click", () => switchTab("register"));

            /* ===== Show/Hide Password ===== */
            document.querySelectorAll(".eye-toggle").forEach(icon => {
                icon.addEventListener("click", () => {
                    const target = document.getElementById(icon.dataset.target);
                    target.type = target.type === "password" ? "text" : "password";
                });
            });

            /* ===== Swipe Gesture (Mobile) ===== */
            let touchStartX = 0;
            const modalBox = document.querySelector("#loginModal > div");

            modalBox.addEventListener("touchstart", e => {
                touchStartX = e.changedTouches[0].screenX;
            });

            modalBox.addEventListener("touchend", e => {
                let dx = e.changedTouches[0].screenX - touchStartX;

                if (dx > 80) {
                    switchTab("login");
                } else if (dx < -80) {
                    switchTab("register");
                }
            });

        });
    </script>

</body>

</html>
