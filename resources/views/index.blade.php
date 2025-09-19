@extends('index_layout')
@include('components.navbar')

@php
use Carbon\Carbon;
@endphp

<!-- Page loading -->
<div
    class="page-loading fixed top-0 bottom-0 left-0 right-0 z-[99999] flex items-center justify-center bg-primary-light-1 dark:bg-primary-dark-1 opacity-100 visible pointer-events-auto"
    role="status"
    aria-live="polite"
    aria-atomic="true"
    aria-label="Loading..."
>
    <div class="grid-loader">
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    </div>
</div>

<main class="main relative">

    <!-- Hero section -->
    <section
    id="home"
    class="relative overflow-hidden bg-primary-dark-2 text-primary-color ]"   
    >
    <img
        src="./assets/img/gubernurku.webp"
        alt="Hero image"
        class="mx-auto max-w-full rounded-t-xl rounded-tr-xl pt-[42px] md:pt-[42px] lg:pt-[80px]"
    />
    <div class="container">
        <div class="-mx-5 flex flex-wrap items-center">
        <div class="w-full px-5">
            <div class="scroll-revealed mx-auto max-w-[900px] text-center">
                <!-- Title -->
                <h1 class="mb-2 text-3xl font-bold leading-snug text-primary-color sm:text-4xl sm:leading-snug lg:text-5xl lg:leading-tight">
                    {{ __('messages.hero_title') }}
                </h1>
                <h2 class="mb-8 text-2xl font-semibold text-primary-color sm:text-3xl lg:text-4xl">
                    {{ __('messages.hero_subtitle') }}
                </h2>

                <!-- Search Form -->
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 sm:p-8 mb-8 shadow-xl">
                    <form class="space-y-4 sm:space-y-6">
                        <!-- Document Type Dropdown -->
                        <div class="flex flex-col sm:flex-row gap-4 sm:gap-6">
                            <div class="flex-1">
                                <select class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">{{ __('messages.document_type') }}</option>
                                    @foreach($kategori as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Document Number -->
                            <div class="flex-1">
                                <input 
                                    type="text" 
                                    placeholder="{{ __('messages.document_number') }}" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                >
                            </div>
                            
                            <!-- Year Dropdown -->
                            <div class="flex-1">
                                <select class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">{{ __('messages.select_year') }}</option>
                                    @for($year = date('Y'); $year >= 2000; $year--)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <!-- Search Input -->
                        <div class="relative">
                            <input 
                                type="text" 
                                placeholder="{{ __('messages.search_placeholder') }}" 
                                class="w-full px-4 py-4 pr-12 rounded-lg border border-gray-300 bg-white text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg"
                            >
                            <div class="absolute right-3 top-1/2 transform -translate-y-1/2">
                            </div>
                        </div>

                        <!-- Search Button -->
                        <div class="flex justify-center">
                            <button 
                                type="submit" 
                                class="inline-flex items-center justify-center px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                {{ __('messages.search_document') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="w-full px-5">
            <div class="scroll-revealed relative z-10 mx-auto max-w-[845px]">
                <!-- Welcome Section -->
                <div class="text-center mb-8">
                    <h1 class="text-4xl font-bold text-white mb-4">Selamat Datang</h1>
                    <p class="text-lg text-white-600 leading-relaxed max-w-3xl mx-auto">
                        JDIH Jawa Tengah merupakan portal resmi yang menyediakan akses mudah dan terpadu terhadap informasi hukum di wilayah Jawa Tengah.
                    </p>
                </div>
                
                <figure class="mt-16">
                    <div class="relative overflow-hidden rounded-xl aspect-video">
                        @if($slider && $slider->count() > 0)
                            @php $firstSlider = $slider->first(); @endphp
                            @if($firstSlider->video_link)
                                <iframe 
                                    src="{{ $firstSlider->video_link }}" 
                                    title="{{ $firstSlider->judul ?? 'Video JDIH' }}" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                    allowfullscreen
                                    class="absolute inset-0 w-full h-full">
                                </iframe>
                            @else
                                <iframe 
                                    src="https://www.youtube.com/embed/p0De9zIVNyg" 
                                    title="YouTube video player" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                    allowfullscreen
                                    class="absolute inset-0 w-full h-full">
                                </iframe>
                            @endif
                        @else
                            <iframe 
                                src="https://www.youtube.com/embed/p0De9zIVNyg" 
                                title="YouTube video player" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                allowfullscreen
                                class="absolute inset-0 w-full h-full">
                            </iframe>
                        @endif
                    </div>
                </figure>

                <div class="absolute -left-9 bottom-0 z-[-1]">
                    <img
                    src="./assets/img/dots.svg"
                    alt
                    class="w-[120px] opacity-75"
                    />
                </div>

            </div>
        </div>
        </div>
    </div>
    </section>

    <!-- Produk Hukum Section -->
    <section class="relative overflow-hidden bg-gray-900 py-16 lg:py-24">
        <div class="container">
            <div class="row justify-content-center mb-12">
                <div class="col-lg-8 text-center">
                    <div class="scroll-revealed">
                        <h2 class="mb-4 text-3xl font-bold text-white sm:text-4xl lg:text-5xl">
                            Produk Hukum
                        </h2>
                        <p class="text-lg text-gray-300 leading-relaxed max-w-2xl mx-auto">
                            Daftar Peraturan sesuai keterkaitan dengan produk hukum
                        </p>
                    </div>
                </div>
            </div>

            <!-- Slider Container -->
            <div class="scroll-revealed">
                <!-- Mobile Slider (1 item) -->
                <div class="block lg:hidden">
                    <div class="slider-container overflow-hidden">
                        <div class="slider-track flex transition-transform duration-500 ease-in-out" id="mobile-slider">
                            @foreach($produk_hukum as $index => $item)
                            <!-- Card {{ $index + 1 }} -->
                            <div class="slider-item w-full flex-shrink-0 px-2">
                                <div class="bg-gray-800/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-700">
                                    <div class="text-center">
                                        <div class="mb-4">
                                            <i class="fas fa-book text-4xl text-red-400"></i>
                                        </div>
                                        <h3 class="text-xl font-semibold text-white mb-4">
                                            {{ $item->nama }}
                                        </h3>
                                        <div class="text-sm text-gray-300 mb-4">
                                            Jumlah: {{ $item->jumlah }} dokumen
                                        </div>
                                        <a href="{{ $item->link }}" class="inline-flex items-center justify-center px-6 py-2 bg-transparent border-2 border-red-400 text-red-400 hover:bg-red-400 hover:text-white rounded-lg transition-all duration-300">
                                            Cari Dokumen
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Desktop Slider (3 items) -->
                <div class="hidden lg:block">
                    <div class="slider-container overflow-hidden">
                        <div class="slider-track flex transition-transform duration-500 ease-in-out" id="desktop-slider">
                            @php
                                $chunks = $produk_hukum->chunk(3);
                            @endphp
                            
                            @foreach($chunks as $chunk)
                            <!-- Row {{ $loop->iteration }} -->
                            <div class="slider-item w-full flex-shrink-0 grid grid-cols-3 gap-6 px-4">
                                @foreach($chunk as $item)
                                <div class="bg-gray-800/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-700">
                                    <div class="text-center">
                                        <div class="mb-4">
                                            <i class="fas fa-book text-4xl text-red-400"></i>
                                        </div>
                                        <h3 class="text-xl font-semibold text-white mb-4">
                                            {{ $item->nama }}
                                        </h3>
                                        <div class="text-sm text-gray-300 mb-4">
                                            Jumlah: {{ $item->jumlah }} dokumen
                                        </div>
                                        <a href="{{ $item->link }}" class="inline-flex items-center justify-center px-6 py-2 bg-transparent border-2 border-red-400 text-red-400 hover:bg-red-400 hover:text-white rounded-lg transition-all duration-300">
                                            Cari Dokumen
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                                
                                @if($chunk->count() < 3)
                                    @for($i = $chunk->count(); $i < 3; $i++)
                                    <div class="bg-gray-800/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-700 opacity-50">
                                        <div class="text-center">
                                            <div class="mb-4">
                                                <i class="fas fa-book text-4xl text-gray-500"></i>
                                            </div>
                                            <h3 class="text-xl font-semibold text-gray-400 mb-4">
                                                Tidak ada data
                                            </h3>
                                        </div>
                                    </div>
                                    @endfor
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Navigation Dots -->
                <div class="flex justify-center mt-8 space-x-2">
                    @php
                        $totalSlides = max(ceil($produk_hukum->count() / 3), 1);
                    @endphp
                    @for($i = 0; $i < $totalSlides; $i++)
                        <button class="slider-dot w-3 h-3 rounded-full bg-white/30 transition-all duration-300 {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}"></button>
                    @endfor
                </div>
            </div>
        </div>
        
        <!-- Background Decoration -->
        <div class="absolute -left-4 bottom-0 z-0 opacity-20">
            <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="6" cy="6" r="2" fill="currentColor"/>
                <circle cx="18" cy="6" r="2" fill="currentColor"/>
                <circle cx="30" cy="6" r="2" fill="currentColor"/>
                <circle cx="42" cy="6" r="2" fill="currentColor"/>
                <circle cx="54" cy="6" r="2" fill="currentColor"/>
                <circle cx="66" cy="6" r="2" fill="currentColor"/>
                <circle cx="78" cy="6" r="2" fill="currentColor"/>
                <circle cx="90" cy="6" r="2" fill="currentColor"/>
                <circle cx="102" cy="6" r="2" fill="currentColor"/>
                <circle cx="114" cy="6" r="2" fill="currentColor"/>
                <circle cx="6" cy="18" r="2" fill="currentColor"/>
                <circle cx="18" cy="18" r="2" fill="currentColor"/>
                <circle cx="30" cy="18" r="2" fill="currentColor"/>
                <circle cx="42" cy="18" r="2" fill="currentColor"/>
                <circle cx="54" cy="18" r="2" fill="currentColor"/>
                <circle cx="66" cy="18" r="2" fill="currentColor"/>
                <circle cx="78" cy="18" r="2" fill="currentColor"/>
                <circle cx="90" cy="18" r="2" fill="currentColor"/>
                <circle cx="102" cy="18" r="2" fill="currentColor"/>
                <circle cx="114" cy="18" r="2" fill="currentColor"/>
            </svg>
        </div>
    </section>

    @if($pelayanan_hukum && $pelayanan_hukum->count() > 0)
    <!-- Pelayanan Hukum Section -->
    <section class="relative overflow-hidden bg-gray-600 py-16 lg:py-24">
        <div class="container">
            <div class="header text-white">
                <h2>Pelayanan Hukum</h2>
                <a href="#" class="lihat-link">Lihat Semua Layanan ➞</a>
            </div>
            <p class="text-lg text-gray-300 leading-relaxed mb-8">
                Berbagai layanan hukum yang tersedia untuk masyarakat
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($pelayanan_hukum as $layanan)
                <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600">
                    <div class="text-center">
                        <div class="mb-4">
                            <svg class="w-12 h-12 mx-auto text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-4">
                            {{ $layanan->nama_layanan ?? $layanan->judul ?? 'Layanan Hukum' }}
                        </h3>
                        @if(isset($layanan->deskripsi))
                            <p class="text-sm text-gray-300 mb-4">
                                {{ Str::limit(strip_tags($layanan->deskripsi), 100) }}
                            </p>
                        @endif
                        @if(isset($layanan->link))
                            <a href="{{ $layanan->link }}" class="inline-flex items-center justify-center px-6 py-2 bg-transparent border-2 border-blue-400 text-blue-400 hover:bg-blue-400 hover:text-white rounded-lg transition-all duration-300">
                                Akses Layanan
                            </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Bidang Section -->
    <section class="relative overflow-hidden bg-gray-800 py-16 lg:py-24">
        <div class="container">
            <div class="row justify-content-center mb-12">
                <div class="col-lg-8 text-center">
                    <div class="scroll-revealed">
                        <h2 class="mb-4 text-3xl font-bold text-white sm:text-4xl lg:text-5xl">
                            Bidang
                        </h2>
                        <p class="text-lg text-gray-300 leading-relaxed max-w-2xl mx-auto">
                            Daftar bidang yang berkaitan dengan produk hukum
                        </p>
                    </div>
                </div>
            </div>

            <!-- Grid Container -->
            <div class="scroll-revealed">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 px-4">
                    <!-- BUMD -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
                            <svg fill="#ffffff" width=40 height=40 height="200px" width="200px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> <path d="M501.551,303.02h-52.253V48.065c0-5.771-4.679-10.449-10.449-10.449H373.03V10.449C373.03,4.678,368.351,0,362.581,0 c-5.77,0-10.449,4.678-10.449,10.449v27.167h-65.818c-5.77,0-10.449,4.678-10.449,10.449v121.208H169.273V89.905 c0-5.771-4.679-10.449-10.449-10.449H10.449C4.679,79.456,0,84.134,0,89.905v411.646C0,507.322,4.679,512,10.449,512h491.102 c5.77,0,10.449-4.678,10.449-10.449V313.469C512,307.698,507.321,303.02,501.551,303.02z M148.376,179.722v311.38H20.898v-13.584 h57.321c5.77,0,10.449-4.678,10.449-10.449s-4.679-10.449-10.449-10.449H20.898v-25.962h57.321c5.77,0,10.449-4.678,10.449-10.449 c0-5.771-4.679-10.449-10.449-10.449H20.898v-25.962h57.321c5.77,0,10.449-4.678,10.449-10.449 c0-5.771-4.679-10.449-10.449-10.449H20.898V336.94h57.321c5.77,0,10.449-4.678,10.449-10.449c0-5.771-4.679-10.449-10.449-10.449 H20.898V290.08h57.321c5.77,0,10.449-4.678,10.449-10.449c0-5.771-4.679-10.449-10.449-10.449H20.898v-25.962h57.321 c5.77,0,10.449-4.678,10.449-10.449c0-5.771-4.679-10.449-10.449-10.449H20.898v-25.961h57.321c5.77,0,10.449-4.678,10.449-10.449 c0-5.771-4.679-10.449-10.449-10.449H20.898v-25.962h57.321c5.77,0,10.449-4.678,10.449-10.449 c0-5.771-4.679-10.449-10.449-10.449H20.898v-28.25h127.478V179.722z M296.763,58.514H428.4V303.02h-79.404V179.722 c0-5.771-4.679-10.449-10.449-10.449h-41.784V58.514z M277.943,422.03h-77.095v-8.337h77.095V422.03z M277.943,357.366h-77.311 v-8.337h77.311V357.366z M277.943,313.469v14.661h-87.76c-5.77,0-10.449,4.678-10.449,10.449v29.235 c0,5.771,4.679,10.449,10.449,10.449h87.76v14.53h-87.544c-5.77,0-10.449,4.678-10.449,10.449v29.235 c0,5.771,4.679,10.449,10.449,10.449h87.544v48.175H169.273V190.171h158.824V303.02h-39.706 C282.622,303.02,277.943,307.698,277.943,313.469z M368.86,491.102h-30.314h-5.257v-35.437h35.57V491.102z M467.047,491.102 h-35.57v-35.437h35.57V491.102z M491.102,491.102h-3.157v-45.886c0-5.771-4.679-10.449-10.449-10.449h-56.468 c-5.77,0-10.449,4.678-10.449,10.449v45.886h-20.822v-45.886c0-5.771-4.679-10.449-10.449-10.449H322.84 c-5.77,0-10.449,4.678-10.449,10.449v45.886h-13.55V323.918h192.261V491.102z"></path> </g> </g> <g> <g> <path d="M379.309,341.747h-56.468c-5.77,0-10.449,4.678-10.449,10.449v56.511c0,5.771,4.679,10.449,10.449,10.449 c5.77,0,10.449-4.678,10.449-10.449v-46.062h35.57v11.609c0,5.771,4.679,10.449,10.449,10.449c5.77,0,10.449-4.678,10.449-10.449 v-22.058C389.758,346.425,385.079,341.747,379.309,341.747z"></path> </g> </g> <g> <g> <path d="M378.068,397.967c-5.77,0-10.449,4.678-10.449,10.449v0.292c0,5.771,4.679,10.449,10.449,10.449 c5.77,0,10.449-4.678,10.449-10.449v-0.292C388.517,402.645,383.839,397.967,378.068,397.967z"></path> </g> </g> <g> <g> <path d="M477.497,341.747h-56.468c-5.771,0-10.449,4.678-10.449,10.449v56.511c0,5.771,4.679,10.449,10.449,10.449 c5.77,0,10.449-4.678,10.449-10.449v-46.062h35.57v11.609c0,5.771,4.679,10.449,10.449,10.449c5.77,0,10.449-4.678,10.449-10.449 v-22.058C487.946,346.425,483.267,341.747,477.497,341.747z"></path> </g> </g> <g> <g> <path d="M476.256,397.967c-5.77,0-10.449,4.678-10.449,10.449v0.292c0,5.771,4.679,10.449,10.449,10.449 c5.77,0,10.449-4.678,10.449-10.449v-0.292C486.705,402.645,482.026,397.967,476.256,397.967z"></path> </g> </g> <g> <g> <path d="M326.009,88.303c-5.77,0-10.449,4.678-10.449,10.449v16.718c0,5.771,4.679,10.449,10.449,10.449 s10.449-4.678,10.449-10.449V98.752C336.458,92.981,331.779,88.303,326.009,88.303z"></path> </g> </g> <g> <g> <path d="M362.581,88.303c-5.77,0-10.449,4.678-10.449,10.449v16.718c0,5.771,4.679,10.449,10.449,10.449 c5.77,0,10.449-4.678,10.449-10.449V98.752C373.03,92.981,368.351,88.303,362.581,88.303z"></path> </g> </g> <g> <g> <path d="M399.152,88.303c-5.77,0-10.449,4.678-10.449,10.449v16.718c0,5.771,4.679,10.449,10.449,10.449 c5.77,0,10.449-4.678,10.449-10.449V98.752C409.601,92.981,404.922,88.303,399.152,88.303z"></path> </g> </g> <g> <g> <path d="M399.152,152.555c-5.77,0-10.449,4.678-10.449,10.449v16.718c0,5.771,4.679,10.449,10.449,10.449 c5.77,0,10.449-4.678,10.449-10.449v-16.718C409.601,157.233,404.922,152.555,399.152,152.555z"></path> </g> </g> <g> <g> <path d="M399.152,218.384c-5.77,0-10.449,4.678-10.449,10.449v16.718c0,5.771,4.679,10.449,10.449,10.449 c5.77,0,10.449-4.678,10.449-10.449v-16.718C409.601,223.062,404.922,218.384,399.152,218.384z"></path> </g> </g> <g> <g> <path d="M307.19,197.508H190.183c-5.77,0-10.449,4.678-10.449,10.449v29.235c0,5.771,4.678,10.449,10.449,10.449H307.19 c5.77,0,10.449-4.678,10.449-10.449v-29.235C317.639,202.186,312.959,197.508,307.19,197.508z M296.741,226.743h-96.109v-8.337 h96.109V226.743z"></path> </g> </g> <g> <g> <path d="M307.19,262.531H190.183c-5.77,0-10.449,4.678-10.449,10.449v29.235c0,5.771,4.678,10.449,10.449,10.449h61.985 c5.77,0,10.449-4.678,10.449-10.449s-4.679-10.449-10.449-10.449h-51.536v-8.337h96.109v0.958c0,5.771,4.679,10.449,10.449,10.449 s10.449-4.678,10.449-10.449V272.98C317.639,267.209,312.96,262.531,307.19,262.531z"></path> </g> </g> </g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">BUMD</span>
                    </div>

                    <!-- Desa -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg width=40 height=40 viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6 15.5002H7M6 18.5002H7M17 18.5002H18M17 15.5002H18M10 22.0002V18.0002C10 16.8956 10.8954 16.0002 12 16.0002C13.1046 16.0002 14 16.8956 14 18.0002V22.0002M12 5H16.84C16.896 5 16.924 5 16.9454 4.9891C16.9642 4.97951 16.9795 4.96422 16.9891 4.9454C17 4.92401 17 4.89601 17 4.84V2.16C17 2.10399 17 2.07599 16.9891 2.0546C16.9795 2.03578 16.9642 2.02049 16.9454 2.0109C16.924 2 16.896 2 16.84 2H12.16C12.104 2 12.076 2 12.0546 2.0109C12.0358 2.02049 12.0205 2.03578 12.0109 2.0546C12 2.07599 12 2.10399 12 2.16V5ZM12 5V7.69092M12.03 12.25H12.0375M12 7.69092C12.1947 7.69092 12.3895 7.71935 12.5779 7.77623C13.0057 7.90536 13.3841 8.24585 14.1407 8.92681L17 11.5002L18.5761 11.8942C19.4428 12.1109 19.8761 12.2192 20.1988 12.4608C20.4834 12.674 20.7061 12.9592 20.8439 13.2871C21 13.6587 21 14.1053 21 14.9987V18.8002C21 19.9203 21 20.4804 20.782 20.9082C20.5903 21.2845 20.2843 21.5905 19.908 21.7822C19.4802 22.0002 18.9201 22.0002 17.8 22.0002H6.2C5.0799 22.0002 4.51984 22.0002 4.09202 21.7822C3.71569 21.5905 3.40973 21.2845 3.21799 20.9082C3 20.4804 3 19.9203 3 18.8002V14.9987C3 14.1053 3 13.6587 3.15613 13.2871C3.29388 12.9592 3.51657 12.674 3.80124 12.4608C4.12389 12.2192 4.55722 12.1109 5.42388 11.8942L7 11.5002L9.85931 8.92681C10.6159 8.24584 10.9943 7.90536 11.4221 7.77623C11.6105 7.71935 11.8053 7.69092 12 7.69092ZM12.03 13C11.6158 13 11.28 12.6642 11.28 12.25C11.28 11.8358 11.6158 11.5 12.03 11.5C12.4442 11.5 12.78 11.8358 12.78 12.25C12.78 12.6642 12.4442 13 12.03 13Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Desa</span>
                    </div>

                    <!-- Infrastruktur -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg fill="#ffffff" width=40 height=40 version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 245 256" enable-background="new 0 0 245 256" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M94.338,47.137c0,0,0,1.603,0,2.452c0,15.611,12.654,28.265,28.265,28.265s28.265-12.654,28.265-28.265 c0-0.849,0-2.452,0-2.452S94.338,47.137,94.338,47.137z M161.906,33.326v7.881H83.094v-7.881h5.517 c1.058-13.06,9.469-24.039,21.088-28.794v16.972h4.926V2.942C117.184,2.328,119.855,2,122.603,2c2.678,0,5.282,0.315,7.782,0.898 v18.606h4.926V4.448c11.722,4.711,20.221,15.743,21.285,28.878H161.906z M236.606,134.036c-3.92-3.75-9.073-5.689-14.507-5.445 c-10.552,0.466-18.817,9.328-18.817,20.177v11.643h-9.852v-39.406c0-19.443-16.309-35.016-35.676-35.016h-7.659l-20.7,34.031 l-2.955-25.936l2.955-8.171h-13.792l2.955,8.171l-2.955,25.936L94.915,85.988h-7.67c-19.443,0-35.676,15.649-35.676,35.016v39.406 h-9.852V148.76c0-10.849-8.265-19.712-18.816-20.177c-5.43-0.236-10.586,1.694-14.507,5.446c-3.923,3.753-6.083,8.81-6.083,14.238 v85.469h0.008c-0.15,5.308,1.776,10.327,5.445,14.169c3.755,3.931,8.815,6.096,14.25,6.096h200.971 c5.435,0,10.496-2.165,14.25-6.097c3.668-3.841,5.594-8.858,5.446-14.164l0.007-85.466 C242.688,142.845,240.528,137.79,236.606,134.036z M164.861,127.9c1.632,0,2.955,1.323,2.955,2.955v29.555h-5.911v-29.555 C161.906,129.224,163.229,127.9,164.861,127.9z M77.183,130.856c0-1.632,1.323-2.955,2.955-2.955c1.632,0,2.955,1.323,2.955,2.955 v29.555h-5.911V130.856z M10.192,148.266c0-3.257,1.296-6.291,3.651-8.543c2.221-2.126,5.052-3.449,8.711-3.267 c6.22,0.309,11.282,5.794,11.282,12.304v69.77c-3.648-2.751-8.099-4.129-12.748-3.916c-4.058,0.187-7.821,1.641-10.896,3.969 V148.266z M231.536,242.46c-2.253,2.359-5.289,3.659-8.551,3.659H22.014c-3.261,0-6.298-1.299-8.551-3.659 c-2.251-2.357-3.409-5.457-3.259-8.727c0.278-6.028,5.217-10.968,11.246-11.246c3.276-0.146,6.37,1.006,8.727,3.259 c2.359,2.253,3.659,5.289,3.659,8.551h7.881v-66.005h9.852v26.599c0,6.81,5.997,11.822,12.807,11.822s12.807-5.012,12.807-11.822 v-26.599h90.634v26.599c0,6.81,5.997,12.807,12.807,12.807c6.81,0,12.807-5.997,12.807-12.807v-26.599h9.852v66.005h7.881 c0-3.261,1.3-6.298,3.659-8.551c2.357-2.252,5.442-3.412,8.727-3.259c6.028,0.277,10.968,5.217,11.246,11.246 C234.946,237.003,233.788,240.103,231.536,242.46z M234.807,218.584c-3.075-2.328-6.445-3.991-11.834-3.991 c-4.31,0-8.407,1.372-11.809,3.937v-69.762c0-6.51,5.061-12.03,11.282-12.304c3.261-0.143,6.358,1.015,8.711,3.266 c2.354,2.252,3.65,5.287,3.65,8.543V218.584z"></path> </g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Infrastruktur</span>
                    </div>

                    <!-- Kelautan -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center flex items-center justify-center">
<svg viewBox="0 0 24 24" width=40 height=40 fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M19 16L21 12L17 11.1111M12 10V15M12 10L7 11.1111M12 10L17 11.1111M5 16L3 12L7 11.1111M7 11.1111L6 6H10M17 11.1111L18 6H14M14 6V3H10V6M14 6H10M3 20L4.24491 19.502C5.0306 19.1878 5.92065 19.2804 6.62474 19.7498V19.7498C7.6978 20.4652 9.13488 20.2744 9.98413 19.3039L10.0197 19.2632C11.0681 18.0651 12.9319 18.0651 13.9803 19.2632L14.0159 19.3039C14.8651 20.2744 16.3022 20.4652 17.3753 19.7498V19.7498C18.0794 19.2804 18.9694 19.1878 19.7551 19.502L21 20" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Kelautan</span>
                    </div>

                    <!-- Kesehatan -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center flex items-center justify-center">
                            <svg viewBox="0 0 24 24" width=40 height=40 fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M7 6H5.2C4.0799 6 3.51984 6 3.09202 6.21799C2.71569 6.40973 2.40973 6.71569 2.21799 7.09202C2 7.51984 2 8.0799 2 9.2V17.8C2 18.9201 2 19.4802 2.21799 19.908C2.40973 20.2843 2.71569 20.5903 3.09202 20.782C3.51984 21 4.0799 21 5.2 21H18.8C19.9201 21 20.4802 21 20.908 20.782C21.2843 20.5903 21.5903 20.2843 21.782 19.908C22 19.4802 22 18.9201 22 17.8V9.2C22 8.07989 22 7.51984 21.782 7.09202C21.5903 6.71569 21.2843 6.40973 20.908 6.21799C20.4802 6 19.9201 6 18.8 6H17M2 10H4M20 10H22M2 14H4M20 14H22M12 6V10M10 8H14M17 21V6.2C17 5.0799 17 4.51984 16.782 4.09202C16.5903 3.71569 16.2843 3.40973 15.908 3.21799C15.4802 3 14.9201 3 13.8 3H10.2C9.07989 3 8.51984 3 8.09202 3.21799C7.71569 3.40973 7.40973 3.71569 7.21799 4.09202C7 4.51984 7 5.0799 7 6.2V21H17ZM14 21V17C14 15.8954 13.1046 15 12 15C10.8954 15 10 15.8954 10 17V21H14Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Kesehatan</span>
                    </div>

                    <!-- Ketenagakerjaan -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg width=40 height=40 version="1.1" id="_x32_" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <style type="text/css"> .st0{fill:#ffffff;} </style> <g> <path class="st0" d="M353.793,123.39l-59.228,59.22l-59.228-59.22c-17.226,8.114-31.823,26.963-31.823,44.665V296.56 c0,7.294,3.696,13.727,9.318,17.529l-13.276,62.376l-41.444-8.835c-3.483-0.738-6.884,1.467-7.622,4.958l-23.963,112.564 c-0.738,3.467,1.467,6.884,4.95,7.622l20.693,4.401c0.082-1.286,0.148-2.581,0.426-3.876c3.049-14.366,17.169-23.52,31.527-20.463 c4.172,0.893,7.828,2.786,10.949,5.278l19.563-91.88l14.588-68.53c1.311,0,3.852,0,10.203,0l8.04,171.792 c0,12.425,10.08,22.504,22.512,22.504c5.245,0,14.916,0,24.586,0c9.679,0,19.35,0,24.595,0c12.424,0,22.513-10.08,22.513-22.504 l8.04-171.792c14.76,0,9.015,0,14.76,0c11.687,0,21.144-9.474,21.144-21.144V168.055 C385.624,150.353,371.028,131.504,353.793,123.39z"></path> <path class="st0" d="M295.065,96.427c26.635,0,48.214-21.587,48.214-48.205C343.279,21.57,321.7,0,295.065,0 c-26.643,0-48.222,21.57-48.222,48.222C246.843,74.84,268.421,96.427,295.065,96.427z"></path> <polygon class="st0" points="281.591,116.752 281.591,154.631 294.565,171.989 307.546,154.631 307.546,116.752 294.565,116.752 "></polygon> <path class="st0" d="M181.328,485.955c-7.113-1.524-14.104,3.016-15.62,10.13c-1.508,7.113,3.025,14.104,10.146,15.62 c7.106,1.524,14.096-3.025,15.62-10.138C192.982,494.462,188.442,487.463,181.328,485.955z"></path> </g> </g></svg>                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Ketenagakerjaan</span>
                    </div>

                    <!-- Keuangan -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg fill="#ffffff" width=40 height=40 version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> <path d="M501.55,446.146v-23.014c0-5.77-4.679-10.449-10.449-10.449h-11.494v-25.077c0-5.77-4.679-10.449-10.449-10.449h-2.09 V271.675h2.09c5.77,0,10.449-4.679,10.449-10.449v-25.077h10.449c5.77,0,10.449-4.679,10.449-10.449v-23.014h1.045 c4.569,0,8.608-2.969,9.972-7.33c1.365-4.36-0.263-9.102-4.018-11.705L261.955,13.357c-3.582-2.484-8.329-2.484-11.91,0 L4.495,183.651c-3.754,2.603-5.382,7.345-4.018,11.705c1.365,4.361,5.403,7.33,9.972,7.33h1.045V225.7 c0,5.77,4.679,10.449,10.449,10.449h10.449v25.077c0,5.77,4.679,10.449,10.449,10.449h2.09v105.481h-2.09 c-5.77,0-10.449,4.679-10.449,10.449v25.077H20.899c-5.77,0-10.449,4.679-10.449,10.449v23.014 c-5.771,0-10.449,4.679-10.449,10.449v33.463c0,5.77,4.678,10.449,10.449,10.449h491.1c5.77,0,10.449-4.679,10.449-10.449v-33.463 C511.999,450.824,507.32,446.146,501.55,446.146z M256,34.659l212.148,147.129H43.852L256,34.659z M42.842,215.251H32.393v-12.565 h447.214v12.565h-10.449H42.842z M456.62,398.055h2.09v14.629h-43.885v-14.629h2.09H456.62z M427.363,377.157V271.675h18.808 v105.482H427.363z M414.824,250.777v-14.628h43.885v14.628H414.824z M320.086,254.954H191.913c-5.77,0-10.449,4.679-10.449,10.449 v147.28h-63.391v-25.077c0-5.77-4.679-10.449-10.449-10.449h-2.09V271.675h2.09c5.77,0,10.449-4.679,10.449-10.449v-25.077 h275.852v25.077c0,5.77,4.679,10.449,10.449,10.449h2.09v105.481h-2.09c-5.77,0-10.449,4.679-10.449,10.449v25.077h-63.391 v-147.28C330.535,259.633,325.856,254.954,320.086,254.954z M256,328.098c-5.77,0-10.449,4.679-10.449,10.449v74.136h-43.189 V275.852h107.275v136.831h-43.189v-74.136C266.449,332.777,261.77,328.098,256,328.098z M95.086,398.055h2.09v14.629H53.291 v-14.629h2.09H95.086z M65.829,377.156V271.675h18.808v105.481H65.829z M53.291,250.777v-14.628h43.885v14.628H53.291z M480.652,433.582v12.565H31.348c0,0,0-12.565,0-12.565H480.652z M491.101,479.609H20.899v-12.565h470.202V479.609z"></path> </g> </g> <g> <g> <path d="M255.999,294.156c-5.77,0-10.449,4.679-10.449,10.449v0.138c0,5.77,4.679,10.449,10.449,10.449 s10.449-4.679,10.449-10.449v-0.138C266.448,298.834,261.769,294.156,255.999,294.156z"></path> </g> </g> <g> <g> <path d="M266.449,99.936V76.93c2.76,2.284,4.477,5.46,4.477,8.968c0,5.77,4.679,10.449,10.449,10.449s10.449-4.679,10.449-10.449 c0-15.064-10.703-27.833-25.375-32.022v-0.587c0-5.77-4.679-10.449-10.449-10.449s-10.449,4.679-10.449,10.449v0.587 c-14.672,4.189-25.375,16.958-25.375,32.022s10.703,27.833,25.375,32.022v23.005c-2.76-2.284-4.477-5.46-4.477-8.968 c0-5.77-4.679-10.449-10.449-10.449s-10.449,4.679-10.449,10.449c0,15.064,10.703,27.833,25.375,32.022v1.469 c0,5.77,4.679,10.449,10.449,10.449s10.449-4.679,10.449-10.449v-1.469c14.672-4.189,25.375-16.958,25.375-32.022 C291.824,116.893,281.121,104.126,266.449,99.936z M245.551,94.868c-2.76-2.284-4.477-5.46-4.477-8.969 c0-3.51,1.718-6.684,4.477-8.968V94.868z M266.449,140.927v-17.938c2.76,2.284,4.477,5.46,4.477,8.968 C270.926,135.467,269.208,138.643,266.449,140.927z"></path> </g> </g> </g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Keuangan</span>
                    </div>

                    <!-- Komunikasi -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg viewBox="0 0 24 24" width=40 height=40 fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M8 9H16" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"></path> <path d="M8 12.5H13.5" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"></path> <path d="M13.0867 21.3877L13.7321 21.7697L13.0867 21.3877ZM13.6288 20.4718L12.9833 20.0898L13.6288 20.4718ZM10.3712 20.4718L9.72579 20.8539H9.72579L10.3712 20.4718ZM10.9133 21.3877L11.5587 21.0057L10.9133 21.3877ZM1.25 10.5C1.25 10.9142 1.58579 11.25 2 11.25C2.41421 11.25 2.75 10.9142 2.75 10.5H1.25ZM3.07351 15.6264C2.915 15.2437 2.47627 15.062 2.09359 15.2205C1.71091 15.379 1.52918 15.8177 1.68769 16.2004L3.07351 15.6264ZM7.78958 18.9915L7.77666 19.7413L7.78958 18.9915ZM5.08658 18.6194L4.79957 19.3123H4.79957L5.08658 18.6194ZM21.6194 15.9134L22.3123 16.2004V16.2004L21.6194 15.9134ZM16.2104 18.9915L16.1975 18.2416L16.2104 18.9915ZM18.9134 18.6194L19.2004 19.3123H19.2004L18.9134 18.6194ZM19.6125 2.7368L19.2206 3.37628L19.6125 2.7368ZM21.2632 4.38751L21.9027 3.99563V3.99563L21.2632 4.38751ZM4.38751 2.7368L3.99563 2.09732V2.09732L4.38751 2.7368ZM2.7368 4.38751L2.09732 3.99563H2.09732L2.7368 4.38751ZM9.40279 19.2098L9.77986 18.5615L9.77986 18.5615L9.40279 19.2098ZM13.7321 21.7697L14.2742 20.8539L12.9833 20.0898L12.4412 21.0057L13.7321 21.7697ZM9.72579 20.8539L10.2679 21.7697L11.5587 21.0057L11.0166 20.0898L9.72579 20.8539ZM12.4412 21.0057C12.2485 21.3313 11.7515 21.3313 11.5587 21.0057L10.2679 21.7697C11.0415 23.0767 12.9585 23.0767 13.7321 21.7697L12.4412 21.0057ZM10.5 2.75H13.5V1.25H10.5V2.75ZM21.25 10.5V11.5H22.75V10.5H21.25ZM7.8025 18.2416C6.54706 18.2199 5.88923 18.1401 5.37359 17.9265L4.79957 19.3123C5.60454 19.6457 6.52138 19.7197 7.77666 19.7413L7.8025 18.2416ZM1.68769 16.2004C2.27128 17.6093 3.39066 18.7287 4.79957 19.3123L5.3736 17.9265C4.33223 17.4951 3.50486 16.6678 3.07351 15.6264L1.68769 16.2004ZM21.25 11.5C21.25 12.6751 21.2496 13.5189 21.2042 14.1847C21.1592 14.8438 21.0726 15.2736 20.9265 15.6264L22.3123 16.2004C22.5468 15.6344 22.6505 15.0223 22.7007 14.2868C22.7504 13.5581 22.75 12.6546 22.75 11.5H21.25ZM16.2233 19.7413C17.4786 19.7197 18.3955 19.6457 19.2004 19.3123L18.6264 17.9265C18.1108 18.1401 17.4529 18.2199 16.1975 18.2416L16.2233 19.7413ZM20.9265 15.6264C20.4951 16.6678 19.6678 17.4951 18.6264 17.9265L19.2004 19.3123C20.6093 18.7287 21.7287 17.6093 22.3123 16.2004L20.9265 15.6264ZM13.5 2.75C15.1512 2.75 16.337 2.75079 17.2619 2.83873C18.1757 2.92561 18.7571 3.09223 19.2206 3.37628L20.0044 2.09732C19.2655 1.64457 18.4274 1.44279 17.4039 1.34547C16.3915 1.24921 15.1222 1.25 13.5 1.25V2.75ZM22.75 10.5C22.75 8.87781 22.7508 7.6085 22.6545 6.59611C22.5572 5.57256 22.3554 4.73445 21.9027 3.99563L20.6237 4.77938C20.9078 5.24291 21.0744 5.82434 21.1613 6.73809C21.2492 7.663 21.25 8.84876 21.25 10.5H22.75ZM19.2206 3.37628C19.7925 3.72672 20.2733 4.20752 20.6237 4.77938L21.9027 3.99563C21.4286 3.22194 20.7781 2.57144 20.0044 2.09732L19.2206 3.37628ZM10.5 1.25C8.87781 1.25 7.6085 1.24921 6.59611 1.34547C5.57256 1.44279 4.73445 1.64457 3.99563 2.09732L4.77938 3.37628C5.24291 3.09223 5.82434 2.92561 6.73809 2.83873C7.663 2.75079 8.84876 2.75 10.5 2.75V1.25ZM2.75 10.5C2.75 8.84876 2.75079 7.663 2.83873 6.73809C2.92561 5.82434 3.09223 5.24291 3.37628 4.77938L2.09732 3.99563C1.64457 4.73445 1.44279 5.57256 1.34547 6.59611C1.24921 7.6085 1.25 8.87781 1.25 10.5H2.75ZM3.99563 2.09732C3.22194 2.57144 2.57144 3.22194 2.09732 3.99563L3.37628 4.77938C3.72672 4.20752 4.20752 3.72672 4.77938 3.37628L3.99563 2.09732ZM11.0166 20.0898C10.8136 19.7468 10.6354 19.4441 10.4621 19.2063C10.2795 18.9559 10.0702 18.7304 9.77986 18.5615L9.02572 19.8582C9.07313 19.8857 9.13772 19.936 9.24985 20.0898C9.37122 20.2564 9.50835 20.4865 9.72579 20.8539L11.0166 20.0898ZM7.77666 19.7413C8.21575 19.7489 8.49387 19.7545 8.70588 19.7779C8.90399 19.7999 8.98078 19.832 9.02572 19.8582L9.77986 18.5615C9.4871 18.3912 9.18246 18.3215 8.87097 18.287C8.57339 18.2541 8.21375 18.2487 7.8025 18.2416L7.77666 19.7413ZM14.2742 20.8539C14.4916 20.4865 14.6287 20.2564 14.7501 20.0898C14.8622 19.936 14.9268 19.8857 14.9742 19.8582L14.2201 18.5615C13.9298 18.7304 13.7204 18.9559 13.5379 19.2063C13.3646 19.4441 13.1864 19.7468 12.9833 20.0898L14.2742 20.8539ZM16.1975 18.2416C15.7862 18.2487 15.4266 18.2541 15.129 18.287C14.8175 18.3215 14.5129 18.3912 14.2201 18.5615L14.9742 19.8582C15.0192 19.832 15.096 19.7999 15.2941 19.7779C15.5061 19.7545 15.7842 19.7489 16.2233 19.7413L16.1975 18.2416Z" fill="#ffffff"></path> </g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Komunikasi</span>
                    </div>

                    <!-- Lingkungan -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg fill="#ffffff" width=40 height=40 viewBox="0 0 32 32" id="OBJECT" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><title></title><path d="M15.94,9.67h6.67A7.68,7.68,0,0,0,30.27,2a1,1,0,0,0-1-1H25.94a7.67,7.67,0,0,0-6.67,3.89A7.65,7.65,0,0,0,12.61,1H9.27a1,1,0,0,0-1,1A7.68,7.68,0,0,0,15.94,9.67Z"></path><path d="M30.86,24A2.48,2.48,0,0,0,28,22.45l-4,.82a5.72,5.72,0,0,0,0-.58,3,3,0,0,0-3.1-2.92h0a8.08,8.08,0,0,1-3.76-.8l-1.89-.83A2.56,2.56,0,0,0,13.64,18a.66.66,0,0,0-.2.06l-1.24.56a6,6,0,0,1,.28,3.11L11.3,28.07c0,.15-.08.29-.12.44l5.35,2.06a6.09,6.09,0,0,0,2.26.43,6.17,6.17,0,0,0,2.31-.45l8.29-3.36A2.57,2.57,0,0,0,30.86,24Z"></path><path d="M8,17.29l-5.82-.88A1,1,0,0,0,1,17.4v12a1,1,0,0,0,1,1H6.4a3.08,3.08,0,0,0,2.93-2.69l1.18-6.35a3.76,3.76,0,0,0-.61-2.84A2.88,2.88,0,0,0,8,17.29Z"></path><path d="M28,21.64A5,5,0,0,0,24,18.26a5,5,0,0,0-3.69-3.14V11.67h-2v3.45a5.06,5.06,0,0,0-2.94,1.81,2.88,2.88,0,0,1,.9.21l1.89.83a8.36,8.36,0,0,0,3.41.81h.35A3,3,0,0,1,25,21.69a5.72,5.72,0,0,1,0,.58Z"></path></g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Lingkungan</span>
                    </div>

                    <!-- Pariwisata -->
                    <!-- <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
                            <svg class="w-10 h-10 mx-auto text-blue-400 group-hover:text-blue-300 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V6.618a1 1 0 01.553-.894L9 3m0 0l6 3m0 0l6-3m-6 3v14m0 0l-6-3"></path>
                            </svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Pariwisata</span>
                    </div> -->

                    <!-- Pemerintahan -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg fill="#ffffff" width=40 height=40 viewBox="0 -8 72 72" id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><title>white-house</title><path d="M69.44,43V28.86l.28-.44v-.23h-.14V27.5l1.26-1v-.27h-.78v-1h-.29v-1.2l.29-.19v-.21h-15v-.4h-.51v-.41H52.82V21l.51-.41V20.1H50.64v.48l.52.41v1.86H49.39v.41h-.51v.4h-.29l.33-.46v-.43h.21v-.29l-1-.39-.4-1.34v-.66l.53-.59H41.87l-5.74-2.36V13.89H38.7v-1.8H36.13v-.42h-.26v5.47L30.13,19.5H23.69l.53.59v.66l-.4,1.34-.95.39v.29h.21v.43l.33.46h-.29v-.4h-.51v-.41H20.84V21l.52-.41V20.1H18.67v.48l.51.41v1.86H17.42v.41h-.51v.4h-15v.21l.29.19v1.2H1.94v1H1.16v.27l1.26,1v.69H2.28v.23l.28.44V43H0v1.35H72V43Zm-17-14.3V32.9h-2.6V28.68Zm-2.6,6.72h2.6v4.22h-2.6Zm14.41-6.72h2.59V32.9H64.27Zm0,6.72h2.59v4.22H64.27Zm-7.2-6.72h2.59V32.9H57.07Zm0,6.72h2.59v4.22H57.07ZM22.14,28.68V32.9h-2.6V28.68Zm-2.6,6.72h2.6v4.22h-2.6Zm-7.2-6.72h2.59V32.9H12.34Zm0,6.72h2.59v4.22H12.34Zm-7.2-6.72H7.73V32.9H5.14Zm0,6.72H7.73v4.22H5.14Z"></path></g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Pemerintahan</span>
                    </div>

                    <!-- Pendidikan -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg width=40 height=40 viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M21 10L12 5L3 10L6 11.6667M21 10L18 11.6667M21 10V10C21.6129 10.3064 22 10.9328 22 11.618V16.9998M6 11.6667L12 15L18 11.6667M6 11.6667V17.6667L12 21L18 17.6667L18 11.6667" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Pendidikan</span>
                    </div>

                    <!-- Perdagangan -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg version="1.1" width=40 height=40 id="_x32_" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" fill="#ffffff" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <style type="text/css"> .st0{fill:#ffffff;} </style> <g> <rect x="0" y="161.669" class="st0" width="104.756" height="314.266"></rect> <path class="st0" d="M313.498,245.524c-5.555,7.438-8.593,16.45-8.593,25.872c0,11.632,4.502,22.425,12.676,30.588 c8.173,8.174,19.068,12.675,30.588,12.675c11.529,0,22.424-4.501,30.588-12.562c15.406-15.406,16.767-39.601,3.98-56.572H313.498z"></path> <path class="st0" d="M293.274,408.836v67.15H398.03v-65.268c-15.816,5.658-32.675,8.593-49.861,8.593 C329.11,419.312,310.46,415.65,293.274,408.836z"></path> <path class="st0" d="M200.365,271.396c0-39.488,15.284-76.571,43.252-104.541c2.517-2.516,5.034-4.931,7.755-7.13V36.014H146.617 v439.973h104.755v-92.818c-2.721-2.199-5.238-4.603-7.755-7.119C215.648,348.08,200.365,310.997,200.365,271.396z"></path> <path class="st0" d="M502.509,389.604l-56.521-55.058c12.051-18.638,18.577-40.346,18.577-63.109 c0-31.14-12.102-60.377-34.066-82.341c-21.964-21.964-51.201-34.066-82.342-34.066c-31.14,0-60.388,12.102-82.341,34.066 c-21.974,21.964-34.066,51.201-34.066,82.341c0,31.141,12.092,60.388,34.056,82.352c21.964,21.963,51.212,34.066,82.352,34.066 c22.762,0,44.48-6.537,63.119-18.588l55.038,56.501c10.26,12.368,25.401,13.104,37.104,1.401 C515.133,415.476,514.877,399.834,502.509,389.604z M348.158,333.912c-16.686,0-32.378-6.506-44.184-18.302 c-11.794-11.794-18.291-27.488-18.291-44.173c0-16.684,6.497-32.367,18.291-44.163c11.806-11.796,27.489-18.302,44.184-18.302 c16.675,0,32.368,6.506,44.163,18.302c24.358,24.358,24.358,63.989,0,88.346C380.526,327.416,364.843,333.912,348.158,333.912z"></path> </g> </g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Perdagangan</span>
                    </div>

                    <!-- Perizinan -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg fill="#000000" width=40 height=40 viewBox="0 0 24 24" id="note-check" data-name="Line Color" xmlns="http://www.w3.org/2000/svg" class="icon line-color"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><rect id="secondary" x="9" y="3" width="6" height="3" rx="1" style="fill: none; stroke: #ffffff; stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></rect><polyline id="secondary-2" data-name="secondary" points="9 13 11 15 15 11" style="fill: none; stroke: #ffffff; stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></polyline><path id="primary" d="M18,4a1,1,0,0,1,1,1V20a1,1,0,0,1-1,1H6a1,1,0,0,1-1-1V5A1,1,0,0,1,6,4" style="fill: none; stroke: #ffffff; stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></path></g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Perizinan</span>
                    </div>

                    <!-- Perpustakaan -->
                    <!-- <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
                            <svg class="w-10 h-10 mx-auto text-blue-400 group-hover:text-blue-300 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20l-4-2V4l4 2 4-2v14l-4 2z"></path>
                            </svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Perpustakaan</span>
                    </div> -->

                    <!-- Politik -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg fill="#ffffff" width=40 height=40 height="200px" width="200px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> <path d="M419.404,130.723h-78.979V86.007c12.558-3.567,21.787-15.13,21.787-28.816V29.957C362.213,13.438,348.773,0,332.255,0 c-16.518,0-29.957,13.438-29.957,29.957v27.234c0,13.686,9.229,25.249,21.787,28.816v44.716H264.17V86.007 c12.558-3.567,21.787-15.13,21.787-28.816V29.957C285.957,13.438,272.518,0,256,0s-29.957,13.438-29.957,29.957v27.234 c0,13.686,9.229,25.249,21.787,28.816v44.716h-59.915V86.007c12.558-3.567,21.787-15.13,21.787-28.816V29.957 C209.702,13.438,196.263,0,179.745,0s-29.957,13.438-29.957,29.957v27.234c0,13.686,9.229,25.249,21.787,28.816v44.716H92.596 c-4.513,0-8.17,3.658-8.17,8.17v32.681c0,4.512,3.657,8.17,8.17,8.17h24.511v57.191c0,4.512,3.657,8.17,8.17,8.17H128v217.872 h-2.723c-4.513,0-8.17,3.658-8.17,8.17v24.511h-2.723c-4.513,0-8.17,3.658-8.17,8.17s3.657,8.17,8.17,8.17h283.234 c4.513,0,8.17-3.658,8.17-8.17s-3.657-8.17-8.17-8.17h-2.723v-24.511c0-4.512-3.657-8.17-8.17-8.17H384V245.106h2.723 c4.513,0,8.17-3.658,8.17-8.17v-57.191h24.511c4.513,0,8.17-3.658,8.17-8.17v-32.681 C427.574,134.381,423.917,130.723,419.404,130.723z M318.638,57.192V29.957c0-7.509,6.108-13.617,13.617-13.617 s13.617,6.108,13.617,13.617v27.234c0,7.509-6.108,13.617-13.617,13.617S318.638,64.7,318.638,57.192z M242.383,57.192V29.957 c0-7.509,6.108-13.617,13.617-13.617s13.617,6.108,13.617,13.617v27.234c0,7.509-6.108,13.617-13.617,13.617 S242.383,64.7,242.383,57.192z M166.128,57.192V29.957c0-7.509,6.108-13.617,13.617-13.617s13.617,6.108,13.617,13.617v27.234 c0,7.509-6.108,13.617-13.617,13.617S166.128,64.7,166.128,57.192z M378.553,495.66H133.447v-16.34h177.021 c4.513,0,8.17-3.658,8.17-8.17s-3.657-8.17-8.17-8.17H144.34V245.106H367.66v217.872h-24.511c-4.513,0-8.17,3.658-8.17,8.17 s3.657,8.17,8.17,8.17h35.404V495.66z M378.553,228.766H133.447v-49.021h245.106V228.766z M411.234,163.404H100.766v-16.34 h310.468V163.404z"></path> </g> </g> <g> <g> <path d="M354.043,196.085H157.957c-4.513,0-8.17,3.658-8.17,8.17s3.657,8.17,8.17,8.17h196.085c4.513,0,8.17-3.658,8.17-8.17 S358.556,196.085,354.043,196.085z"></path> </g> </g> <g> <g> <path d="M343.149,261.447H168.851c-4.513,0-8.17,3.658-8.17,8.17v68.085c0,4.512,3.657,8.17,8.17,8.17s8.17-3.658,8.17-8.17 v-59.915h157.957v152.511H177.021v-59.915c0-4.512-3.657-8.17-8.17-8.17s-8.17,3.658-8.17,8.17v68.085 c0,4.512,3.657,8.17,8.17,8.17h174.298c4.513,0,8.17-3.658,8.17-8.17V269.617C351.319,265.105,347.662,261.447,343.149,261.447z"></path> </g> </g> </g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Politik</span>
                    </div>

                    <!-- Retribusi -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg fill="#ffffff" width=40 height=40 viewBox="0 -64 640 640" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M519.2 127.9l-47.6-47.6A56.252 56.252 0 0 0 432 64H205.2c-14.8 0-29.1 5.9-39.6 16.3L118 127.9H0v255.7h64c17.6 0 31.8-14.2 31.9-31.7h9.1l84.6 76.4c30.9 25.1 73.8 25.7 105.6 3.8 12.5 10.8 26 15.9 41.1 15.9 18.2 0 35.3-7.4 48.8-24 22.1 8.7 48.2 2.6 64-16.8l26.2-32.3c5.6-6.9 9.1-14.8 10.9-23h57.9c.1 17.5 14.4 31.7 31.9 31.7h64V127.9H519.2zM48 351.6c-8.8 0-16-7.2-16-16s7.2-16 16-16 16 7.2 16 16c0 8.9-7.2 16-16 16zm390-6.9l-26.1 32.2c-2.8 3.4-7.8 4-11.3 1.2l-23.9-19.4-30 36.5c-6 7.3-15 4.8-18 2.4l-36.8-31.5-15.6 19.2c-13.9 17.1-39.2 19.7-55.3 6.6l-97.3-88H96V175.8h41.9l61.7-61.6c2-.8 3.7-1.5 5.7-2.3H262l-38.7 35.5c-29.4 26.9-31.1 72.3-4.4 101.3 14.8 16.2 61.2 41.2 101.5 4.4l8.2-7.5 108.2 87.8c3.4 2.8 3.9 7.9 1.2 11.3zm106-40.8h-69.2c-2.3-2.8-4.9-5.4-7.7-7.7l-102.7-83.4 12.5-11.4c6.5-6 7-16.1 1-22.6L367 167.1c-6-6.5-16.1-6.9-22.6-1l-55.2 50.6c-9.5 8.7-25.7 9.4-34.6 0-9.3-9.9-8.5-25.1 1.2-33.9l65.6-60.1c7.4-6.8 17-10.5 27-10.5l83.7-.2c2.1 0 4.1.8 5.5 2.3l61.7 61.6H544v128zm48 47.7c-8.8 0-16-7.2-16-16s7.2-16 16-16 16 7.2 16 16c0 8.9-7.2 16-16 16z"></path></g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Retribusi</span>
                    </div>

                    <!-- Sosial -->
                    <div class="bg-gray-700/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600 text-center group">
                        <div class="mb-4 flex items-center justify-center">
<svg width=40 height=40 xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:cc="http://creativecommons.org/ns#" xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#" xmlns:svg="http://www.w3.org/2000/svg" xmlns="http://www.w3.org/2000/svg" xmlns:sodipodi="http://sodipodi.sourceforge.net/DTD/sodipodi-0.dtd" xmlns:inkscape="http://www.inkscape.org/namespaces/inkscape" viewBox="0 0 400 400.00001" id="svg2" version="1.1" inkscape:version="0.91 r13725" sodipodi:docname="social-management.svg" fill="#000000" stroke="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <defs id="defs4"></defs> <sodipodi:namedview id="base" pagecolor="#ffffff" bordercolor="#666666" borderopacity="1.0" inkscape:pageopacity="0.0" inkscape:pageshadow="2" inkscape:zoom="0.79991455" inkscape:cx="278.47716" inkscape:cy="218.57183" inkscape:document-units="px" inkscape:current-layer="layer1" showgrid="false" units="px" showguides="true" inkscape:guide-bbox="true" inkscape:window-width="1920" inkscape:window-height="1056" inkscape:window-x="1920" inkscape:window-y="24" inkscape:window-maximized="1"> <sodipodi:guide position="200.71429,121.42857" orientation="1,0" id="guide23298"></sodipodi:guide> </sodipodi:namedview> <metadata id="metadata7"> <rdf:rdf> <cc:work rdf:about=""> <dc:format>image/svg+xml</dc:format> <dc:type rdf:resource="http://purl.org/dc/dcmitype/StillImage"></dc:type> <dc:title> </dc:title> </cc:work> </rdf:rdf> </metadata> <g inkscape:label="Capa 1" inkscape:groupmode="layer" id="layer1" transform="translate(0,-652.36216)"> <path style="color:#ffffff;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#ffffff;letter-spacing:normal;word-spacing:normal;text-transform:none;direction:ltr;block-progression:tb;writing-mode:lr-tb;baseline-shift:baseline;text-anchor:start;white-space:normal;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#ffffff;solid-opacity:1;fill:#ffffff;fill-opacity:1;fill-rule:nonzero;stroke:none;stroke-width:25;stroke-linecap:butt;stroke-linejoin:miter;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate" d="m 55.925394,652.36218 c -30.393352,0 -55.29942992,24.90804 -55.29942994,55.30138 2e-8,30.39336 24.90607794,55.29943 55.29942994,55.29943 5.173306,0 10.181454,-0.73848 14.941042,-2.08588 l 13.444984,22.57367 c -29.876428,22.0478 -49.30739,57.48755 -49.30739,97.35113 0,66.64002 54.290612,120.93059 120.93065,120.93059 34.5698,0 65.811,-14.61461 87.87871,-37.97949 l 20.46044,15.44103 c -1.93494,5.6137 -3.00189,11.62111 -3.00189,17.86675 0,30.39331 24.90608,55.30131 55.29943,55.30131 30.39336,0 55.30139,-24.908 55.30139,-55.30131 0,-30.39336 -24.90803,-55.29943 -55.30139,-55.29943 -15.15619,0 -28.94669,6.19466 -38.96584,16.17344 l -18.57767,-14.02115 c 11.30496,-18.38831 17.8355,-40.00592 17.8355,-63.11174 0,-19.44442 -4.62952,-37.8337 -12.83171,-54.13344 l 45.97152,-33.68277 c 9.41166,7.40845 21.24826,11.85518 34.07144,11.85518 30.39336,0 55.29943,-24.90609 55.29943,-55.29943 0,-30.39336 -24.90607,-55.30139 -55.29943,-55.30139 -30.39336,0 -55.30139,24.90803 -55.30138,55.30139 0,8.57289 1.9821,16.7081 5.50963,23.97207 l -43.76065,32.06172 c -22.18189,-27.82655 -56.34936,-45.70397 -94.58753,-45.70397 -17.8512,0 -34.81398,3.89923 -50.08667,10.8845 l -13.081719,-21.9643 c 11.307989,-10.14693 18.458539,-24.84746 18.458539,-41.12791 0,-30.39334 -24.906082,-55.30138 -55.299436,-55.30138 z m 0,24.99939 c 16.88268,0 30.300042,13.41932 30.300042,30.30199 0,16.88268 -13.417362,30.30004 -30.300042,30.30004 -16.882678,0 -30.300041,-13.41736 -30.300041,-30.30004 0,-16.88267 13.417363,-30.30199 30.300041,-30.30199 z m 288.149216,41.87788 c 16.88268,0 30.30004,13.41932 30.30004,30.302 0,16.88267 -13.41736,30.30004 -30.30004,30.30004 -16.88268,0 -30.30199,-13.41737 -30.30199,-30.30004 0,-16.88268 13.41931,-30.302 30.30199,-30.302 z m -188.13993,65.63121 c 53.12935,0 95.92929,42.8019 95.92929,95.93125 0,53.12935 -42.79994,95.93126 -95.92929,95.93126 -53.12936,0 -95.93126,-42.80191 -95.93126,-95.93126 0,-53.12935 42.8019,-95.93125 95.93126,-95.93125 z m -0.83006,25.24744 c -25.44286,-0.3999 -45.66106,29.20262 -35.43859,52.66472 2.89454,7.52249 8.26285,14.01893 14.95081,18.48588 -23.02566,10.11073 -36.703153,35.46616 -36.337011,60.07275 -0.05902,4.80544 -0.511373,9.75352 4.099511,9.6111 34.32375,-0.69828 76.17032,0.1505 110.49731,-0.0762 4.49067,-27.31468 -9.21096,-58.03472 -35.11048,-69.52369 18.1538,-12.01297 23.32449,-40.37216 8.3455,-56.90876 -7.48953,-9.09402 -19.19064,-14.64784 -31.00705,-14.32582 z m 0.65428,23.65371 c 0.53101,-0.007 1.06852,0.0172 1.60933,0.0742 13.02643,0.59668 19.17674,20.56949 7.50177,27.56768 -9.21009,6.54539 -24.95129,-0.23815 -23.88027,-12.38055 0.11879,-8.0054 6.80405,-15.15142 14.76917,-15.26135 z m 1.00388,66.78743 c 14.92636,0.23653 27.49301,12.78709 31.24923,26.5306 -21.27876,-0.0222 -42.55775,0.0588 -63.83633,-0.0605 3.92221,-13.76741 16.13183,-26.32073 31.13596,-26.45443 0.48619,-0.0184 0.96965,-0.0233 1.45114,-0.0156 z m 159.80859,66.20151 c 16.88268,0 30.302,13.41736 30.302,30.30004 0,16.88271 -13.41932,30.30201 -30.302,30.30201 -16.88268,0 -30.30004,-13.4193 -30.30004,-30.30201 0,-16.88268 13.41736,-30.30004 30.30004,-30.30004 z" id="path4292" inkscape:connector-curvature="0"></path> </g> </g></svg>
                        </div>
                        <span class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-300">Sosial</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-gray-800 py-16 lg:py-24">
        <div class="container">
            <div class="header text-white">
            <h2>Pengumuman / Berita</h2>
            <a href="#">Lihat Berita Lainnya ➞</a>
            </div>

            <div class="grid">
            @foreach($data as $berita)
            <!-- Card {{ $loop->iteration }} -->
            <a href="{{ url('details/' . encrypt($berita->id)) }}" class="card block">
                @if(isset($berita->images) && $berita->images && file_exists(public_path('berita/' . $berita->images)))
                    <img src="{{ asset('berita/' . $berita->images) }}" alt="{{ $berita->nama ?? $berita->title ?? 'Berita' }}">
                @else
                    <img src="https://via.placeholder.com/400x200?text=Foto+Berita" alt="{{ $berita->nama ?? $berita->title ?? 'Berita' }}">
                @endif
                <div class="card-content">
                    <h3>{{ $berita->nama ?? $berita->title ?? 'Judul Berita' }}</h3>
                    <p>{{ Str::limit(strip_tags($berita->isi ?? $berita->content ?? 'Tidak ada deskripsi'), 150) }}</p>
                </div>
                <div class="card-footer">
                    <span>📅 {{ \Carbon\Carbon::parse($berita->tgl_publish ?? $berita->tgl ?? now())->format('d M Y') }}</span>
                    <span>✍️ {{ $berita->penulis ?? 'Admin' }}</span>
                </div>
            </a>
            @endforeach
            
            @if($data->isEmpty())
            <div class="text-center text-white py-8">
                <p>Belum ada berita tersedia.</p>
            </div>
            @endif
            </div>
        </div>
    </section>    <style>
    .section-title {
      margin-bottom: 20px;
    }
    .chart-container {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }
    .chart-box {
      flex: 1;
      min-width: 450px;
      background: rgba(55, 65, 81, 0.9);
      backdrop-filter: blur(4px);
      border: 1px solid rgba(75, 85, 99, 0.6);
      border-radius: 16px;
      padding: 24px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }
    .chart-box:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
    }
    .chart-title {
      font-weight: bold;
      font-size: 18px;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      color: #ffffff;
    }
    .chart-title i {
      color: #60a5fa;
      margin-right: 8px;
    }
    #chartStatus, #chartKategori {
      width: 100%;
      height: 400px;
    }
    a.lihat-link {
      color: #ffffff;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    a.lihat-link:hover {
      color: #60a5fa;
    }
    
    /* News Grid Styling */
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }
    .header h2 {
      font-size: 2rem;
      font-weight: 700;
      margin: 0;
    }
    .header a {
      color: #60a5fa;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }
    .header a:hover {
      color: #93c5fd;
    }
    
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    
    .card {
      background: rgba(55, 65, 81, 0.9);
      backdrop-filter: blur(4px);
      border: 1px solid rgba(75, 85, 99, 0.6);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
      cursor: pointer;
      text-decoration: none;
      color: inherit;
    }
    
    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
      text-decoration: none;
      color: inherit;
    }
    
    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    
    .card-content {
      padding: 20px;
    }
    
    .card-content h3 {
      font-size: 1.25rem;
      font-weight: 600;
      color: #ffffff;
      margin-bottom: 10px;
      line-height: 1.4;
    }
    
    .card-content p {
      color: #d1d5db;
      line-height: 1.6;
      margin-bottom: 0;
    }
    
    .card-footer {
      padding: 15px 20px;
      border-top: 1px solid rgba(75, 85, 99, 0.3);
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 0.875rem;
      color: #9ca3af;
    }
    
    .tab-content {
      animation: fadeIn 0.3s ease-in-out;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    </style>
  <script src="https://cdn.amcharts.com/lib/4/core.js"></script>
  <script src="https://cdn.amcharts.com/lib/4/charts.js"></script>
  <script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>

  <section class="relative overflow-hidden bg-gray-800 py-16 lg:py-24">
        <div class="container">
            <div class="header text-white">
                <h2>Statistik Produk Hukum</h2>
                <a href="#" class="lihat-link">Lihat Grafik Lainnya ➞</a>
            </div>
            <p class="text-lg text-gray-300 leading-relaxed mb-8">
                Menyajikan Data JDIH Provinsi Jawa Tengah Dalam Bentuk Grafik
            </p>

            <div class="chart-container">
                <div class="chart-box">
                    <div class="chart-title"><i class="fas fa-chart-bar"></i> Grafik Status Produk Hukum</div>
                    <div id="chartStatus"></div>
                </div>
                <div class="chart-box">
                    <div class="chart-title"><i class="fas fa-users"></i> Grafik Kategori Produk Hukum</div>
                    <div id="chartKategori"></div>
                </div>
            </div>
        </div>
    </section>

  <script>
    am4core.ready(function () {
      am4core.useTheme(am4themes_animated);

      // Grafik Status Produk Hukum
      var chart1 = am4core.create("chartStatus", am4charts.XYChart);
      
      // Data dari controller
      var tahunData = {!! $tahunberlakutakberlaku !!};
      var berlakuData = {!! $berlaku !!};
      var tidakBerlakuData = {!! $tidakberlaku !!};
      
      // Gabungkan data
      var chartData = [];
      for(var i = 0; i < tahunData.length; i++) {
        chartData.push({
          year: tahunData[i].toString(),
          berlaku: berlakuData[i] || 0,
          tidakBerlaku: tidakBerlakuData[i] || 0
        });
      }
      
      chart1.data = chartData;

      var categoryAxis1 = chart1.xAxes.push(new am4charts.CategoryAxis());
      categoryAxis1.dataFields.category = "year";
      categoryAxis1.title.text = "Tahun";

      var valueAxis1 = chart1.yAxes.push(new am4charts.ValueAxis());
      valueAxis1.title.text = "Jumlah Produk";

      // Series untuk Berlaku
      var series1 = chart1.series.push(new am4charts.ColumnSeries());
      series1.dataFields.valueY = "berlaku";
      series1.dataFields.categoryX = "year";
      series1.name = "Berlaku";
      series1.columns.template.fill = am4core.color("#4CAF50");
      series1.columns.template.tooltipText = "{categoryX} - Berlaku: [bold]{valueY}[/]";

      // Series untuk Tidak Berlaku
      var series2 = chart1.series.push(new am4charts.ColumnSeries());
      series2.dataFields.valueY = "tidakBerlaku";
      series2.dataFields.categoryX = "year";
      series2.name = "Tidak Berlaku";
      series2.columns.template.fill = am4core.color("#F44336");
      series2.columns.template.tooltipText = "{categoryX} - Tidak Berlaku: [bold]{valueY}[/]";

      // Grafik Kategori Produk Hukum
      var chart2 = am4core.create("chartKategori", am4charts.XYChart);
      
      // Data kategori dari controller
      var kategoriData = [];
      @foreach($produk_hukum as $item)
        kategoriData.push({
          kategori: "{{ $item->nama }}",
          jumlah: {{ $item->jumlah }}
        });
      @endforeach
      
      chart2.data = kategoriData;

      var categoryAxis2 = chart2.xAxes.push(new am4charts.CategoryAxis());
      categoryAxis2.dataFields.category = "kategori";
      categoryAxis2.renderer.labels.template.rotation = -30;
      categoryAxis2.renderer.labels.template.horizontalCenter = "right";
      categoryAxis2.renderer.labels.template.verticalCenter = "middle";
      categoryAxis2.title.text = "Kategori Produk Hukum";

      var valueAxis2 = chart2.yAxes.push(new am4charts.ValueAxis());
      valueAxis2.title.text = "Jumlah Kategori";

      var series3 = chart2.series.push(new am4charts.ColumnSeries());
      series3.dataFields.valueY = "jumlah";
      series3.dataFields.categoryX = "kategori";
      series3.name = "Jumlah";
      series3.columns.template.fill = am4core.color("#90CAF9");
      series3.columns.template.tooltipText = "{categoryX}: [bold]{valueY}[/]";

    }); // end am4core.ready()
  </script>

  <!-- Tambahkan FontAwesome jika ingin ikon -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  @if($dataVideo && $dataVideo->count() > 0)
  <!-- Video Section -->
  <section class="relative overflow-hidden bg-gray-700 py-16 lg:py-24">
      <div class="container">
          <div class="header text-white">
              <h2>Video JDIH</h2>
              <a href="#" class="lihat-link">Lihat Video Lainnya ➞</a>
          </div>
          <p class="text-lg text-gray-300 leading-relaxed mb-8">
              Koleksi video edukasi dan informasi terkait produk hukum
          </p>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              @foreach($dataVideo as $video)
              <div class="bg-gray-800/90 backdrop-blur-sm rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-600">
                  <div class="relative">
                      @if(isset($video->thumbnail_video) && $video->thumbnail_video)
                          <img src="{{ asset('video/' . $video->thumbnail_video) }}" alt="{{ $video->judul_video }}" class="w-full h-48 object-cover">
                      @else
                          <div class="w-full h-48 bg-gray-600 flex items-center justify-center">
                              <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path>
                              </svg>
                          </div>
                      @endif
                      <div class="absolute inset-0 flex items-center justify-center">
                          @if(isset($video->link_youtube_video) && $video->link_youtube_video)
                              <a href="{{ $video->link_youtube_video }}" target="_blank" class="bg-red-600 hover:bg-red-700 text-white rounded-full p-3 transition-colors duration-300">
                                  <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path>
                                  </svg>
                              </a>
                          @else
                              <button class="bg-red-600 hover:bg-red-700 text-white rounded-full p-3 transition-colors duration-300">
                                  <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path>
                                  </svg>
                              </button>
                          @endif
                      </div>
                  </div>
                  <div class="p-4">
                      <h3 class="text-lg font-semibold text-white mb-2">{{ $video->judul_video ?? 'Video Tanpa Judul' }}</h3>
                      @if(isset($video->deskripsi_video) && $video->deskripsi_video)
                          <p class="text-sm text-gray-300 mb-3">{{ Str::limit(strip_tags($video->deskripsi_video), 100) }}</p>
                      @endif
                      <div class="text-xs text-gray-400">
                          Dipublikasikan: {{ Carbon::parse($video->created_at)->format('d M Y') }}
                      </div>
                  </div>
              </div>
              @endforeach
          </div>
      </div>
  </section>
  @endif

<!-- Daftar Produk Hukum -->
    <section class="bg-gray-900 font-sans px-4 py-6">

    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-white">Daftar Produk Hukum</h2>
        <p class="text-sm text-gray-300">Daftar Peraturan sesuai keterkaitan dengan produk hukum</p>
    </div>

    <!-- Tabs -->
    <div class="flex justify-center space-x-5 mb-6">
        <button class="px-6 py-2 bg-pink-600 text-white rounded-md font-semibold border tab-button" data-tab="populer">Populer</button>
        <button class="px-6 py-2 bg-pink-100 text-pink-600 rounded-md font-semibold border tab-button" data-tab="terbaru">Terbaru</button>
    </div>

    <!-- Content for Populer Tab -->
    <div id="populer-content" class="tab-content">
        @foreach($terpopuler as $item)
        <!-- Kartu {{ $loop->iteration }} -->
        <div class="bg-gray-700 rounded-lg p-4 shadow-sm relative mb-4">
            <div class="text-xs uppercase text-white mb-1">{{ $item->nama ?? 'SUBJEK: ' . strtoupper($item->tajuk_entri_utama ?? $item->bid_hukum ?? 'PRODUK HUKUM') }}</div>
            <div class="flex flex-wrap items-center gap-2 font-bold text-white text-lg">
                {{ $item->content ?? $item->no_peraturan ?? 'Dokumen Hukum' }}
                @if(isset($item->file) && $item->file)
                    <a href="{{ asset('produk_hukum/' . $item->file) }}" target="_blank" class="border border-blue-500 text-blue-500 text-sm px-2 py-0.5 rounded-md">Dokumen</a>
                @endif
            </div>
            <p class="text-sm text-white mt-1">
                {{ Str::limit($item->abstrak ?? $item->content ?? 'Tidak ada deskripsi tersedia', 200) }}
            </p>
            <div class="absolute right-4 top-1/2 transform -translate-y-1/2 text-white text-lg">❯</div>
            <div class="text-xs text-gray-400 mt-2">Views: {{ $item->view ?? 0 }}</div>
        </div>
        @endforeach
        
        @if($terpopuler->isEmpty())
        <div class="text-center text-white py-8">
            <p>Belum ada dokumen populer tersedia.</p>
        </div>
        @endif
    </div>

    <!-- Content for Terbaru Tab -->
    <div id="terbaru-content" class="tab-content" style="display: none;">
        @foreach($terbaru as $item)
        <!-- Kartu {{ $loop->iteration }} -->
        <div class="bg-gray-700 rounded-lg p-4 shadow-sm relative mb-4">
            <div class="text-xs uppercase text-white mb-1">{{ $item->nama ?? 'SUBJEK: ' . strtoupper($item->tajuk_entri_utama ?? $item->bid_hukum ?? 'PRODUK HUKUM') }}</div>
            <div class="flex flex-wrap items-center gap-2 font-bold text-white text-lg">
                {{ $item->content ?? $item->no_peraturan ?? 'Dokumen Hukum' }}
                @if(isset($item->file) && $item->file)
                    <a href="{{ asset('produk_hukum/' . $item->file) }}" target="_blank" class="border border-blue-500 text-blue-500 text-sm px-2 py-0.5 rounded-md">Dokumen</a>
                @endif
            </div>
            <p class="text-sm text-white mt-1">
                {{ Str::limit($item->abstrak ?? $item->content ?? 'Tidak ada deskripsi tersedia', 200) }}
            </p>
            <div class="absolute right-4 top-1/2 transform -translate-y-1/2 text-white text-lg">❯</div>
            <div class="text-xs text-gray-400 mt-2">Dibuat: {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</div>
        </div>
        @endforeach
        
        @if($terbaru->isEmpty())
        <div class="text-center text-white py-8">
            <p>Belum ada dokumen terbaru tersedia.</p>
        </div>
        @endif
    </div>

    </section>

</main>

@include('components.footer')

<style>
    .slider-dot.active {
        background-color: rgba(239, 68, 68, 1) !important;
        transform: scale(1.2);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tab functionality
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const tabName = this.getAttribute('data-tab');
                
                // Update button styles
                tabButtons.forEach(btn => {
                    btn.classList.remove('bg-pink-600', 'text-white');
                    btn.classList.add('bg-pink-100', 'text-pink-600');
                });
                this.classList.remove('bg-pink-100', 'text-pink-600');
                this.classList.add('bg-pink-600', 'text-white');
                
                // Show/hide content
                tabContents.forEach(content => {
                    content.style.display = 'none';
                });
                document.getElementById(tabName + '-content').style.display = 'block';
            });
        });
        
        // Initialize sliders
        let mobileCurrentSlide = 0;
        let desktopCurrentSlide = 0;
        const mobileSlider = document.getElementById('mobile-slider');
        const desktopSlider = document.getElementById('desktop-slider');
        const dots = document.querySelectorAll('.slider-dot');
        
        // Calculate total slides based on data
        const totalItems = {{ $produk_hukum->count() }};
        const mobileSlides = totalItems; // Mobile shows 1 item per slide
        const desktopSlides = Math.ceil(totalItems / 3); // Desktop shows 3 items per slide
        
        function updateDots(activeIndex) {
            dots.forEach((dot, index) => {
                if (index === activeIndex) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        }
        
        function moveToSlide(slideIndex) {
            // For mobile (1 item per slide)
            mobileCurrentSlide = slideIndex;
            // For desktop (3 items per slide)
            desktopCurrentSlide = slideIndex;
            
            if (mobileSlider) {
                mobileSlider.style.transform = `translateX(-${slideIndex * 100}%)`;
            }
            
            if (desktopSlider) {
                desktopSlider.style.transform = `translateX(-${slideIndex * 100}%)`;
            }
            
            updateDots(slideIndex);
        }
        
        // Auto-play functionality
        function nextSlide() {
            const maxSlides = Math.max(mobileSlides, desktopSlides);
            const nextIndex = (desktopCurrentSlide + 1) % maxSlides;
            moveToSlide(nextIndex);
        }
        
        // Set up auto-play only if there are multiple slides
        let autoPlayInterval;
        if (desktopSlides > 1) {
            autoPlayInterval = setInterval(nextSlide, 4000);
        }
        
        // Dot navigation
        dots.forEach((dot, index) => {
            dot.addEventListener('click', function() {
                if (autoPlayInterval) {
                    clearInterval(autoPlayInterval);
                }
                moveToSlide(index);
                // Restart auto-play after manual navigation
                if (desktopSlides > 1) {
                    autoPlayInterval = setInterval(nextSlide, 4000);
                }
            });
        });
        
        // Touch/swipe support for mobile
        let startX = 0;
        let currentX = 0;
        let isDragging = false;
        
        function handleTouchStart(e) {
            startX = e.touches[0].clientX;
            isDragging = true;
            if (autoPlayInterval) {
                clearInterval(autoPlayInterval);
            }
        }
        
        function handleTouchMove(e) {
            if (!isDragging) return;
            currentX = e.touches[0].clientX;
        }
        
        function handleTouchEnd() {
            if (!isDragging) return;
            isDragging = false;
            
            const deltaX = startX - currentX;
            const threshold = 50;
            
            if (Math.abs(deltaX) > threshold) {
                if (deltaX > 0) {
                    // Swipe left - next slide
                    const nextIndex = (mobileCurrentSlide + 1) % mobileSlides;
                    moveToSlide(nextIndex);
                } else {
                    // Swipe right - previous slide
                    const prevIndex = (mobileCurrentSlide - 1 + mobileSlides) % mobileSlides;
                    moveToSlide(prevIndex);
                }
            }
            
            // Restart auto-play
            if (desktopSlides > 1) {
                autoPlayInterval = setInterval(nextSlide, 4000);
            }
        }
        
        // Add touch event listeners
        if (mobileSlider) {
            mobileSlider.addEventListener('touchstart', handleTouchStart, { passive: true });
            mobileSlider.addEventListener('touchmove', handleTouchMove, { passive: true });
            mobileSlider.addEventListener('touchend', handleTouchEnd, { passive: true });
        }
        
        if (desktopSlider) {
            desktopSlider.addEventListener('touchstart', handleTouchStart, { passive: true });
            desktopSlider.addEventListener('touchmove', handleTouchMove, { passive: true });
            desktopSlider.addEventListener('touchend', handleTouchEnd, { passive: true });
        }
        
        // Pause auto-play on hover
        const sliderSection = document.querySelector('.slider-container');
        if (sliderSection && autoPlayInterval) {
            sliderSection.addEventListener('mouseenter', () => {
                clearInterval(autoPlayInterval);
            });
            
            sliderSection.addEventListener('mouseleave', () => {
                if (desktopSlides > 1) {
                    autoPlayInterval = setInterval(nextSlide, 4000);
                }
            });
        }
    });
</script>