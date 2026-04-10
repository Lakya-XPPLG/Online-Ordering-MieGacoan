<div class="container">
                <style>
                    .dropdown-item:hover {
                        background: rgba(255, 255, 255, 0.12) !important;
                        color: #ffffff !important;
                    }

                    .navbar.sticky-top {
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    }

                    .nav-link.active {
                        border-bottom: 2px solid #ffffff !important;
                    }

                    .gacoan-nav-pill {
                        border-radius: 999px;
                        transition: background-color 0.2s ease, transform 0.2s ease;
                    }

                    .gacoan-nav-pill:hover {
                        background: rgba(255, 255, 255, 0.12);
                        transform: translateY(-1px);
                    }

                    .gacoan-nav-pill.active {
                        background: rgba(255, 255, 255, 0.12);
                    }
                </style>
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ session('customer_id') ? url('/menu') : url('/home') }}" style="color: #ffffff !important; font-weight: 700; font-size: 1rem; line-height: 1; padding: 5px 10px; border-radius: 999px; background: rgba(214, 18, 104, 0.18); box-shadow: inset 0 0 0 1px rgba(255,255,255,0.05);">
                    @php
                        $gacoanLogoPath = public_path('images/mie-gacoan-logo.png');
                    @endphp
                    @if (file_exists($gacoanLogoPath))
                        <span style="display:inline-flex; width: 74px; height: 74px; border-radius: 999px; align-items:center; justify-content:center; padding: 0;">
                            <img src="{{ asset('images/mie-gacoan-logo.png') }}" alt="Logo Mie Gacoan" style="max-width: 100%; max-height: 100%; object-fit: contain; filter: drop-shadow(0 1px 1.5px rgba(255,255,255,0.12)) drop-shadow(0 1px 1px rgba(0,0,0,0.08));">
                        </span>
                    @endif
                    <span style="font-size: 0.98rem; font-weight: 700; letter-spacing: -0.01em;">Mie Gacoan</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto" style="width: 100%; justify-content: center; flex-wrap: wrap; gap: 8px; padding: 10px 0;">
                        <!-- Customer Session -->
                        @if (session('customer_id'))
                            <li class="nav-item" style="flex: 0 1 calc(33.333% - 8px); min-width: 100px;">
                                <a class="nav-link gacoan-nav-pill {{ request('kategori') == 'makanan' || !request('kategori') ? 'active fw-bold' : '' }}"
                                   href="{{ url('/menu?kategori=makanan') }}"
                                   style="color: #ffffff !important; font-weight: 600; padding: 8px 12px; text-align: center;">🍜 Makanan</a>
                            </li>
                            <li class="nav-item" style="flex: 0 1 calc(33.333% - 8px); min-width: 100px;">
                                <a class="nav-link gacoan-nav-pill {{ request('kategori') == 'minuman' ? 'active fw-bold' : '' }}"
                                   href="{{ url('/menu?kategori=minuman') }}"
                                   style="color: #ffffff !important; font-weight: 600; padding: 8px 12px; text-align: center;">🥤 Minuman</a>
                            </li>
                            <li class="nav-item" style="flex: 0 1 calc(33.333% - 8px); min-width: 100px;">
                                <a class="nav-link gacoan-nav-pill {{ request('kategori') == 'snack' ? 'active fw-bold' : '' }}"
                                   href="{{ url('/menu?kategori=snack') }}"
                                   style="color: #ffffff !important; font-weight: 600; padding: 8px 12px; text-align: center;">🍿 Snack</a>
                            </li>

                            <li class="nav-item dropdown" style="flex: 0 1 auto; width: 100%;">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle gacoan-nav-pill" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre style="color: #ffffff !important; font-weight: 600;">
                                    @php
                                        $customer = \App\Models\Customer::find(session('customer_id'));
                                        echo $customer ? $customer->name . ' (Meja ' . $customer->table->table_number . ')' : 'Pelanggan';
                                    @endphp
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown" style="background: rgba(255, 31, 122, 0.9); border: none; border-radius: 16px;">
                                    <a class="dropdown-item" href="{{ route('customer.logout') }}" style="color: #ffffff !important; font-weight: 600;"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('customer.logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        <!-- Admin Authentication -->
                        @elseif (Auth::check())
                            <li class="nav-item">
                                <a class="nav-link gacoan-nav-pill" href="{{ route('admin.menus.index') }}" style="color: #ffffff !important; font-weight: 600;">Kelola Menu</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link gacoan-nav-pill" href="{{ route('admin.orders.index') }}" style="color: #ffffff !important; font-weight: 600;">📊 Daftar Pesanan</a>
                            </li>

                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle gacoan-nav-pill" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre style="color: #ffffff !important; font-weight: 600;">
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown" style="background: rgba(255, 31, 122, 0.9); border: none; border-radius: 16px;">
                                    <a class="dropdown-item" href="{{ route('logout') }}" style="color: #ffffff !important; font-weight: 600;"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endif
                    </ul>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var dropdown = document.querySelector('.nav-item.dropdown');
                        if (!dropdown) return;
                        var toggle = dropdown.querySelector('.dropdown-toggle');
                        var menu = dropdown.querySelector('.dropdown-menu');

                        dropdown.addEventListener('mouseenter', function () {
                            menu.classList.add('show');
                            dropdown.classList.add('show');
                            toggle.setAttribute('aria-expanded', 'true');
                        });

                        dropdown.addEventListener('mouseleave', function () {
                            menu.classList.remove('show');
                            dropdown.classList.remove('show');
                            toggle.setAttribute('aria-expanded', 'false');
                        });
                    });
                </script>
            </div>
