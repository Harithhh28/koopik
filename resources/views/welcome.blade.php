@extends('layouts.app')

@section('title', 'Koopik — Modernising Your School Cooperative')
@section('meta_description', 'Koopik is a digital platform designed to simplify school cooperative management, student registration, product management, sales transactions and administrative operations in Malaysian schools.')

@section('content')

{{-- ═══════════════════════════════════════════════════════════
     SECTION 1 — HERO
═══════════════════════════════════════════════════════════ --}}
<section id="home" class="hero-bg pt-28 pb-20 md:pt-36 md:pb-28 overflow-hidden relative">

    {{-- Decorative blobs --}}
    <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full opacity-20 pointer-events-none" style="background: radial-gradient(circle, #a855f7, #5B2A86);"></div>
    <div class="absolute -bottom-20 -left-20 w-72 h-72 rounded-full opacity-10 pointer-events-none" style="background: radial-gradient(circle, #c084fc, #7c3aed);"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">

            {{-- Left: Copy --}}
            <div class="text-center lg:text-left">
                {{-- Badge --}}
                <div class="inline-flex items-center gap-2 bg-white border border-koopik-100 rounded-full px-4 py-1.5 mb-6 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-koopik-700 animate-pulse"></span>
                    <span class="text-xs font-semibold text-koopik-700 uppercase tracking-wider">Digital Cooperative Platform</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-5xl xl:text-6xl font-extrabold text-gray-900 leading-tight tracking-tight mb-6">
                    Modernising Your<br>
                    <span class="gradient-text">School Cooperative,</span><br>
                    One Transaction at a Time.
                </h1>

                <p class="text-lg text-gray-600 leading-relaxed mb-8 max-w-xl mx-auto lg:mx-0">
                    Koopik is a digital platform designed to simplify school cooperative management — from student registration and product management to sales transactions and administrative operations.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('login') }}" id="hero-get-started" class="btn-primary text-white font-semibold px-8 py-3.5 rounded-xl text-base inline-flex items-center justify-center gap-2">
                        Get Started
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                    <a href="#features" id="hero-explore-features" class="btn-ghost font-semibold px-8 py-3.5 rounded-xl text-base inline-flex items-center justify-center gap-2">
                        Explore Features
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                        </svg>
                    </a>
                </div>

                {{-- Trust indicators --}}
                <div class="flex items-center gap-6 mt-10 justify-center lg:justify-start">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-koopik-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm text-gray-600 font-medium">Easy Setup</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-koopik-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm text-gray-600 font-medium">Fully Digital</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-koopik-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm text-gray-600 font-medium">Secure</span>
                    </div>
                </div>
            </div>

            {{-- Right: Dashboard Mockup --}}
            <div class="flex items-center justify-center lg:justify-end relative">
                {{-- Glow --}}
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="w-72 h-72 rounded-full opacity-20" style="background: radial-gradient(circle, #a855f7, transparent); filter: blur(40px);"></div>
                </div>

                <div class="relative animate-float w-full max-w-2xl">
                    <div class="bg-white rounded-2xl overflow-hidden border border-gray-100" style="box-shadow: 0 25px 70px rgba(91,42,134,0.18);">

                        {{-- Dashboard topbar --}}
                        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between" style="background:#f8f7ff;">
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('images/logo.jpg') }}" alt="Koopik Logo" class="w-6 h-6 rounded-md object-contain">
                                <span class="text-xs font-bold text-gray-800">Koopik</span>
                            </div>
                            <span class="text-xs text-gray-400 font-medium">Admin Dashboard</span>
                            <div class="w-6 h-6 rounded-full bg-koopik-100 flex items-center justify-center text-xs font-bold text-koopik-700">A</div>
                        </div>

                        <div class="p-4 space-y-3">

                            {{-- Row 1: 3 stat cards --}}
                            <div class="grid grid-cols-3 gap-2.5">
                                {{-- Total Sale --}}
                                <div class="bg-white rounded-xl border border-gray-100 p-3" style="box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                                    <div class="flex items-center justify-between mb-2">
                                        <p class="text-xs text-gray-500 font-medium">Total Sale</p>
                                        <div class="w-6 h-6 rounded-md bg-gray-100 flex items-center justify-center">
                                            <svg class="w-3 h-3 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                    </div>
                                    <p class="text-sm font-extrabold text-gray-900 leading-tight">RM 546,936.50</p>
                                    <p class="text-xs text-red-500 font-medium mt-1">-14.7% from last month</p>
                                </div>
                                {{-- Total Order --}}
                                <div class="bg-white rounded-xl border border-gray-100 p-3" style="box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                                    <div class="flex items-center justify-between mb-2">
                                        <p class="text-xs text-gray-500 font-medium">Total Order</p>
                                        <div class="w-6 h-6 rounded-md bg-gray-100 flex items-center justify-center">
                                            <svg class="w-3 h-3 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>
                                        </div>
                                    </div>
                                    <p class="text-sm font-extrabold text-gray-900 leading-tight">176</p>
                                    <p class="text-xs text-green-600 font-medium mt-1">+1266.7% from last month</p>
                                </div>
                                {{-- Total Product --}}
                                <div class="bg-white rounded-xl border border-gray-100 p-3" style="box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                                    <div class="flex items-center justify-between mb-2">
                                        <p class="text-xs text-gray-500 font-medium">Total Product</p>
                                        <div class="w-6 h-6 rounded-md bg-gray-100 flex items-center justify-center">
                                            <svg class="w-3 h-3 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                                        </div>
                                    </div>
                                    <p class="text-sm font-extrabold text-gray-900 leading-tight">11</p>
                                    <p class="text-xs text-amber-500 font-medium mt-1">3 items out of stock</p>
                                </div>
                            </div>

                            {{-- Row 2: Sales Income chart + Attention Required --}}
                            <div class="grid grid-cols-5 gap-2.5">

                                {{-- Sales Income chart (3/5 width) --}}
                                <div class="col-span-3 bg-white rounded-xl border border-gray-100 p-3" style="box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                                    <p class="text-xs text-koopik-700 font-semibold mb-0.5">Sales Income</p>
                                    <p class="text-base font-extrabold text-gray-900">RM 3,589.50</p>
                                    <p class="text-xs text-gray-400 mb-3">18 Sep 2026 - 27 Sep 2026</p>
                                    {{-- Bar chart SVG --}}
                                    <svg viewBox="0 0 160 60" class="w-full" aria-label="Sales income bar chart" role="img">
                                        {{-- Y-axis guides --}}
                                        <line x1="0" y1="12" x2="160" y2="12" stroke="#f3f4f6" stroke-width="0.5"/>
                                        <line x1="0" y1="28" x2="160" y2="28" stroke="#f3f4f6" stroke-width="0.5"/>
                                        <line x1="0" y1="44" x2="160" y2="44" stroke="#f3f4f6" stroke-width="0.5"/>
                                        {{-- Bars — heights reflect the spike on 21 Sep --}}
                                        <rect x="4"   y="56" width="10" height="2"  rx="2" fill="#e9d5ff"/>
                                        <rect x="19"  y="54" width="10" height="4"  rx="2" fill="#e9d5ff"/>
                                        <rect x="34"  y="42" width="10" height="16" rx="2" fill="#c084fc"/>
                                        <rect x="49"  y="10" width="10" height="48" rx="2" fill="#5B2A86"/>
                                        <rect x="64"  y="52" width="10" height="6"  rx="2" fill="#e9d5ff"/>
                                        <rect x="79"  y="55" width="10" height="3"  rx="2" fill="#e9d5ff"/>
                                        <rect x="94"  y="54" width="10" height="4"  rx="2" fill="#e9d5ff"/>
                                        <rect x="109" y="48" width="10" height="10" rx="2" fill="#c084fc"/>
                                        <rect x="124" y="50" width="10" height="8"  rx="2" fill="#e9d5ff"/>
                                        <rect x="139" y="53" width="10" height="5"  rx="2" fill="#e9d5ff"/>
                                        {{-- X labels --}}
                                        <text x="9"   y="62" font-size="4" fill="#9ca3af" text-anchor="middle">18</text>
                                        <text x="54"  y="62" font-size="4" fill="#9ca3af" text-anchor="middle">21</text>
                                        <text x="144" y="62" font-size="4" fill="#9ca3af" text-anchor="middle">27</text>
                                    </svg>
                                </div>

                                {{-- Attention Required (2/5 width) --}}
                                <div class="col-span-2 bg-white rounded-xl border border-gray-100 p-3" style="box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                                    <div class="flex items-center gap-1.5 mb-2">
                                        <svg class="w-3 h-3 text-amber-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                                        <p class="text-xs font-bold text-gray-800 leading-tight">Attention Required</p>
                                    </div>
                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-1.5">
                                                <div class="w-1.5 h-1.5 rounded-full bg-amber-400 flex-shrink-0"></div>
                                                <p class="text-xs text-gray-600">Low Stock</p>
                                            </div>
                                            <span class="text-xs font-bold bg-gray-100 text-gray-700 px-1.5 py-0.5 rounded-md">1</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-1.5">
                                                <div class="w-1.5 h-1.5 rounded-full bg-red-500 flex-shrink-0"></div>
                                                <p class="text-xs text-gray-600">Out of Stock</p>
                                            </div>
                                            <span class="text-xs font-bold bg-gray-100 text-gray-700 px-1.5 py-0.5 rounded-md">3</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-1.5">
                                                <div class="w-1.5 h-1.5 rounded-full bg-gray-300 flex-shrink-0"></div>
                                                <p class="text-xs text-gray-600">Pending Orders</p>
                                            </div>
                                            <span class="text-xs font-bold bg-gray-100 text-gray-700 px-1.5 py-0.5 rounded-md">53</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-1.5">
                                                <div class="w-1.5 h-1.5 rounded-full bg-gray-300 flex-shrink-0"></div>
                                                <p class="text-xs text-gray-600">Cancelled</p>
                                            </div>
                                            <span class="text-xs font-bold bg-gray-100 text-gray-700 px-1.5 py-0.5 rounded-md">1</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-1.5">
                                                <div class="w-1.5 h-1.5 rounded-full bg-gray-300 flex-shrink-0"></div>
                                                <p class="text-xs text-gray-600">Refunds</p>
                                            </div>
                                            <span class="text-xs font-bold bg-gray-100 text-gray-700 px-1.5 py-0.5 rounded-md">0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Row 3: Latest Orders table --}}
                            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden" style="box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                                <div class="flex items-center justify-between px-3 py-2 border-b border-gray-50">
                                    <p class="text-xs font-bold text-gray-800">Latest Orders</p>
                                    <span class="text-xs font-semibold text-koopik-700 cursor-pointer">Manage all</span>
                                </div>
                                {{-- Table header --}}
                                <div class="grid grid-cols-4 gap-2 px-3 py-1.5 bg-gray-50">
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Order</p>
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Customer</p>
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Status</p>
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide text-right">Amount</p>
                                </div>
                                {{-- Table rows --}}
                                <div class="divide-y divide-gray-50">
                                    <div class="grid grid-cols-4 gap-2 px-3 py-2 items-center">
                                        <p class="text-xs text-gray-600 font-mono">#1042</p>
                                        <p class="text-xs text-gray-800 font-medium truncate">Ahmad Faris</p>
                                        <span class="text-xs bg-green-100 text-green-700 px-1.5 py-0.5 rounded-full font-semibold w-fit">Paid</span>
                                        <p class="text-xs font-bold text-gray-900 text-right">RM 4.50</p>
                                    </div>
                                    <div class="grid grid-cols-4 gap-2 px-3 py-2 items-center">
                                        <p class="text-xs text-gray-600 font-mono">#1041</p>
                                        <p class="text-xs text-gray-800 font-medium truncate">Nurul Ain</p>
                                        <span class="text-xs bg-green-100 text-green-700 px-1.5 py-0.5 rounded-full font-semibold w-fit">Paid</span>
                                        <p class="text-xs font-bold text-gray-900 text-right">RM 2.80</p>
                                    </div>
                                    <div class="grid grid-cols-4 gap-2 px-3 py-2 items-center">
                                        <p class="text-xs text-gray-600 font-mono">#1040</p>
                                        <p class="text-xs text-gray-800 font-medium truncate">Ravi Kumar</p>
                                        <span class="text-xs bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full font-semibold w-fit">Pending</span>
                                        <p class="text-xs font-bold text-gray-900 text-right">RM 1.20</p>
                                    </div>
                                </div>
                            </div>

                        </div>{{-- /p-4 --}}
                    </div>{{-- /card --}}
                </div>
            </div>
        </div>{{-- /grid --}}
    </div>{{-- /max-w-7xl --}}
</section>




{{-- ═══════════════════════════════════════════════════════════
     SECTION 2 — PROBLEM / SOLUTION
═══════════════════════════════════════════════════════════ --}}
<section class="py-20 md:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section header --}}
        <div class="text-center max-w-2xl mx-auto mb-16 reveal">
            <span class="text-koopik-700 text-sm font-semibold uppercase tracking-wider">The Challenge</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-2 mb-4">
                Traditional Cooperative Management Is <span class="gradient-text">Holding Schools Back</span>
            </h2>
            <p class="text-gray-500 leading-relaxed">
                Managing a school cooperative manually is complex, time-consuming, and prone to errors. Koopik changes that.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            {{-- Problem side --}}
            <div class="space-y-5 reveal">
                <h3 class="text-xl font-bold text-gray-800 mb-6">Without Koopik…</h3>
                @php
                    $problems = [
                        ['icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z', 'title' => 'Manual Paper Records', 'desc' => 'Handwritten ledgers and paper forms are slow to update, easy to lose, and difficult to audit.'],
                        ['icon' => 'M20.25 6.375c0 8.485-7.5 11.625-7.5 11.625S5.25 14.86 5.25 6.375a7.5 7.5 0 1115 0z M12 6.75a.75.75 0 110 1.5.75.75 0 010-1.5z', 'title' => 'Difficult Product Tracking', 'desc' => 'Monitoring stock levels, pricing and product availability manually leads to shortages and confusion.'],
                        ['icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Time-Consuming Transactions', 'desc' => 'Long queues and slow manual processing disrupt students and reduce cooperative efficiency.'],
                        ['icon' => 'M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016 2.993 2.993 0 002.25-1.016 3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z', 'title' => 'Disconnected Administration', 'desc' => 'Reports, inventory and student data are siloed across different books and people with no unified view.'],
                    ];
                @endphp

                @foreach($problems as $problem)
                <div class="flex items-start gap-4 p-5 bg-red-50 border border-red-100 rounded-2xl">
                    <div class="w-10 h-10 flex-shrink-0 rounded-xl bg-red-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $problem['icon'] }}"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm mb-1">{{ $problem['title'] }}</h4>
                        <p class="text-sm text-gray-500">{{ $problem['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Solution side --}}
            <div class="reveal reveal-delay-2">
                <div class="bg-gradient-to-br from-koopik-700 to-purple-600 rounded-3xl p-8 text-white relative overflow-hidden" style="box-shadow: 0 20px 60px rgba(91,42,134,0.3);">
                    {{-- Decorative --}}
                    <div class="absolute top-0 right-0 w-40 h-40 rounded-full opacity-10" style="background: white; transform: translate(30%, -30%);"></div>
                    <div class="absolute bottom-0 left-0 w-32 h-32 rounded-full opacity-10" style="background: white; transform: translate(-30%, 30%);"></div>

                    <div class="relative z-10">
                        <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center mb-6 backdrop-blur-sm">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>

                        <h3 class="text-2xl font-extrabold mb-4">With Koopik, everything changes.</h3>
                        <p class="text-white/80 leading-relaxed mb-8">
                            Koopik brings your cooperative into the digital age — a single, centralised platform where students, products, sales and administration all work together seamlessly.
                        </p>

                        <ul class="space-y-3">
                            @foreach(['Centralised digital records, always up to date', 'Real-time stock and product tracking', 'Fast, accurate digital transactions', 'Unified dashboard for administrators', 'NFC-enabled student interactions'] as $benefit)
                            <li class="flex items-center gap-3 text-sm text-white/90">
                                <svg class="w-5 h-5 text-green-300 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $benefit }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
     SECTION 3 — FEATURES
═══════════════════════════════════════════════════════════ --}}
<section id="features" class="py-20 md:py-28" style="background: linear-gradient(180deg, #faf8ff 0%, #f5f0fb 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-2xl mx-auto mb-16 reveal">
            <span class="text-koopik-700 text-sm font-semibold uppercase tracking-wider">Platform Features</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-2 mb-4">
                Everything Your Cooperative Needs, <span class="gradient-text">All in One Place</span>
            </h2>
            <p class="text-gray-500 leading-relaxed">
                Koopik is packed with tools built specifically for school cooperatives in Malaysia.
            </p>
        </div>

        @php
            $features = [
                [
                    'id' => 'feature-student-mgmt',
                    'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
                    'title' => 'Student Management',
                    'desc' => 'Register, manage and track all student profiles and cooperative memberships from a single dashboard.',
                    'color' => 'from-blue-500 to-indigo-600',
                    'bg' => 'bg-blue-50',
                    'delay' => '',
                ],
                [
                    'id' => 'feature-product-mgmt',
                    'icon' => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z',
                    'title' => 'Product Management',
                    'desc' => 'Add, edit and organise your cooperative\'s product catalogue with real-time inventory tracking and pricing.',
                    'color' => 'from-orange-500 to-amber-500',
                    'bg' => 'bg-orange-50',
                    'delay' => 'reveal-delay-1',
                ],
                [
                    'id' => 'feature-sales',
                    'icon' => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z',
                    'title' => 'Sales & Transactions',
                    'desc' => 'Process purchases quickly and accurately. Every transaction is logged and traceable in real time.',
                    'color' => 'from-green-500 to-emerald-600',
                    'bg' => 'bg-green-50',
                    'delay' => 'reveal-delay-2',
                ],
                [
                    'id' => 'feature-digital-payment',
                    'icon' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z',
                    'title' => 'Digital Payment',
                    'desc' => 'Support cashless transactions with integrated digital payment options, making purchases faster and safer.',
                    'color' => 'from-koopik-600 to-purple-600',
                    'bg' => 'bg-koopik-50',
                    'delay' => 'reveal-delay-3',
                ],
                [
                    'id' => 'feature-dashboard',
                    'icon' => 'M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6',
                    'title' => 'Administrative Dashboard',
                    'desc' => 'Get a bird\'s-eye view of all cooperative activities — sales, inventory, students and reports in one place.',
                    'color' => 'from-rose-500 to-pink-600',
                    'bg' => 'bg-rose-50',
                    'delay' => 'reveal-delay-4',
                ],
                [
                    'id' => 'feature-nfc',
                    'icon' => 'M9.348 14.651a3.75 3.75 0 010-5.303m5.304 0a3.75 3.75 0 010 5.303m-7.425 2.122a6.75 6.75 0 010-9.546m9.546 0a6.75 6.75 0 010 9.546M5.106 18.894c-3.808-3.808-3.808-9.98 0-13.789m13.788 0c3.808 3.808 3.808 9.981 0 13.79M12 12h.008v.007H12V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
                    'title' => 'NFC / Digital Interaction',
                    'desc' => 'Enable tap-and-go student identification and purchases with NFC card support for a modern cooperative experience.',
                    'color' => 'from-teal-500 to-cyan-600',
                    'bg' => 'bg-teal-50',
                    'delay' => 'reveal-delay-5',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($features as $feature)
            <article id="{{ $feature['id'] }}" class="feature-card bg-white rounded-2xl p-6 border border-gray-100 reveal {{ $feature['delay'] }}" style="box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center mb-5 bg-gradient-to-br {{ $feature['color'] }}">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature['icon'] }}"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-2">{{ $feature['title'] }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $feature['desc'] }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
     SECTION 4 — HOW IT WORKS
═══════════════════════════════════════════════════════════ --}}
<section id="how-it-works" class="py-20 md:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-2xl mx-auto mb-16 reveal">
            <span class="text-koopik-700 text-sm font-semibold uppercase tracking-wider">How It Works</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-2 mb-4">
                Get Started in <span class="gradient-text">Three Simple Steps</span>
            </h2>
            <p class="text-gray-500 leading-relaxed">
                Koopik is built to be simple for everyone — students, teachers, and administrators alike.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
            {{-- Connector lines (hidden on mobile) --}}
            <div class="hidden md:block absolute top-16 left-1/3 right-1/3 h-0.5 bg-gradient-to-r from-koopik-200 to-purple-200" aria-hidden="true"></div>

            @php
                $steps = [
                    [
                        'num' => '01',
                        'title' => 'Register',
                        'desc' => 'Administrators set up the cooperative account. Students are registered digitally, receiving their unique cooperative profile in seconds.',
                        'icon' => 'M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766z',
                        'delay' => '',
                    ],
                    [
                        'num' => '02',
                        'title' => 'Shop',
                        'desc' => 'Students browse available products and make purchases digitally. Transactions are recorded instantly — no more manual receipts.',
                        'icon' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z',
                        'delay' => 'reveal-delay-2',
                    ],
                    [
                        'num' => '03',
                        'title' => 'Manage',
                        'desc' => 'Administrators monitor all activities, manage products and inventory, generate reports, and keep the cooperative running smoothly.',
                        'icon' => 'M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5',
                        'delay' => 'reveal-delay-4',
                    ],
                ];
            @endphp

            @foreach($steps as $step)
            <div class="text-center reveal {{ $step['delay'] }}">
                <div class="flex justify-center mb-6">
                    <div class="relative">
                        <div class="w-16 h-16 step-number rounded-2xl flex items-center justify-center text-white font-black text-lg shadow-lg">
                            {{ $step['num'] }}
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-8 h-8 rounded-xl bg-white shadow border border-gray-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-koopik-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $step['icon'] }}"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <h3 class="text-xl font-extrabold text-gray-900 mb-3">{{ $step['title'] }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed max-w-xs mx-auto">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
     SECTION 5 — FOR STUDENTS / ADMINISTRATORS
═══════════════════════════════════════════════════════════ --}}
<section class="py-20 md:py-28" style="background: linear-gradient(180deg, #faf8ff 0%, #f0ebff 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-2xl mx-auto mb-16 reveal">
            <span class="text-koopik-700 text-sm font-semibold uppercase tracking-wider">Built For Everyone</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-2">
                Designed for <span class="gradient-text">Students & Administrators</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- For Students --}}
            <div id="students" class="reveal">
                <div class="bg-white rounded-3xl p-8 border border-gray-100 h-full" style="box-shadow: 0 8px 40px rgba(91,42,134,0.08);">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-14 h-14 rounded-2xl icon-wrapper flex items-center justify-center">
                            <svg class="w-7 h-7 text-koopik-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-koopik-600 uppercase tracking-wider">Students</span>
                            <h3 class="text-2xl font-extrabold text-gray-900">For Students</h3>
                        </div>
                    </div>

                    <div class="space-y-5">
                        @php
                            $studentBenefits = [
                                ['icon' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z', 'title' => 'Easy Registration', 'desc' => 'Join the school cooperative quickly with a simple digital registration process.'],
                                ['icon' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z', 'title' => 'Convenient Product Browsing', 'desc' => 'Browse all available products and make purchases without long queues or confusion.'],
                                ['icon' => 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z', 'title' => 'Faster Transactions', 'desc' => 'Digital payments mean faster checkouts — spend less time queuing, more time learning.'],
                                ['icon' => 'M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 8.25h3m-3 3.75h3m-6 3.75h6', 'title' => 'Digital Cooperative Experience', 'desc' => 'Carry your cooperative card digitally — your transaction history is always available.'],
                            ];
                        @endphp
                        @foreach($studentBenefits as $benefit)
                        <div class="flex items-start gap-4">
                            <div class="w-9 h-9 rounded-xl icon-wrapper flex items-center justify-center flex-shrink-0">
                                <svg class="w-4.5 h-4.5 text-koopik-700" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $benefit['icon'] }}"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm mb-0.5">{{ $benefit['title'] }}</h4>
                                <p class="text-sm text-gray-500 leading-relaxed">{{ $benefit['desc'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- For Administrators --}}
            <div id="administrators" class="reveal reveal-delay-2">
                <div class="bg-gradient-to-br from-koopik-700 to-purple-700 rounded-3xl p-8 h-full text-white relative overflow-hidden" style="box-shadow: 0 8px 40px rgba(91,42,134,0.3);">
                    {{-- Decorative circles --}}
                    <div class="absolute -top-10 -right-10 w-48 h-48 rounded-full opacity-10 bg-white"></div>
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 rounded-full opacity-10 bg-white"></div>

                    <div class="relative z-10">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center backdrop-blur-sm">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="text-xs font-semibold text-white/70 uppercase tracking-wider">Administrators</span>
                                <h3 class="text-2xl font-extrabold text-white">For Administrators</h3>
                            </div>
                        </div>

                        <div class="space-y-5">
                            @php
                                $adminBenefits = [
                                    ['icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z', 'title' => 'Manage Students', 'desc' => 'Add, update and oversee all student registrations and cooperative memberships with ease.'],
                                    ['icon' => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z', 'title' => 'Manage Products', 'desc' => 'Control your full product catalogue, set prices, track stock and manage categories effortlessly.'],
                                    ['icon' => 'M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185z', 'title' => 'Track Transactions', 'desc' => 'View detailed, real-time transaction history. Know who bought what, when and how much.'],
                                    ['icon' => 'M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5', 'title' => 'Centralised Operations', 'desc' => 'Everything in one dashboard — no more juggling spreadsheets, books or manual reports.'],
                                ];
                            @endphp
                            @foreach($adminBenefits as $benefit)
                            <div class="flex items-start gap-4">
                                <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0 backdrop-blur-sm">
                                    <svg class="text-white" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $benefit['icon'] }}"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-white text-sm mb-0.5">{{ $benefit['title'] }}</h4>
                                    <p class="text-sm text-white/70 leading-relaxed">{{ $benefit['desc'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
     SECTION 6 — CTA
═══════════════════════════════════════════════════════════ --}}
<section class="py-20 md:py-28 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
        <div class="relative rounded-3xl overflow-hidden p-12 md:p-16" style="background: linear-gradient(135deg, #5B2A86 0%, #7c3aed 50%, #a855f7 100%); box-shadow: 0 30px 80px rgba(91,42,134,0.4);">
            {{-- Decorative elements --}}
            <div class="absolute top-0 right-0 w-64 h-64 rounded-full opacity-10 bg-white" style="transform: translate(30%, -30%);"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 rounded-full opacity-10 bg-white" style="transform: translate(-30%, 30%);"></div>

            <div class="relative z-10">
                {{-- Icon --}}
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-6 backdrop-blur-sm">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                    </svg>
                </div>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-4">
                    Ready to Go Digital?
                </h2>
                <p class="text-white/80 text-lg leading-relaxed max-w-2xl mx-auto mb-8">
                    Bring your school cooperative into a more organised and connected digital environment with Koopik. It's time to leave the paperwork behind.
                </p>

                <a href="{{ route('login') }}" id="cta-get-started" class="inline-flex items-center gap-2 bg-white text-koopik-700 font-bold px-10 py-4 rounded-2xl text-base hover:bg-gray-50 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                    Get Started Today
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>

                <p class="text-white/50 text-sm mt-6">No credit card required · Set up in minutes</p>
            </div>
        </div>
    </div>
</section>

@endsection
