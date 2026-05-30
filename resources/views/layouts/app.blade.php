{{--
    Program    : Layout utama aplikasi beasiswa
    Deskripsi  : Layout utama yang digunakan untuk semua halaman aplikasi. Berisi header dengan navigasi dan area konten dinamis.
    Initial    : View child mengirim title dan content section.
    Final      : Halaman lengkap siap dirender ke browser.
    Author     : Rayhan Safar
    Versi/Tgl  : v1.0 / 2026-05-30
--}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Daftar Beasiswa' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-900">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-slate-200 bg-white">
            <nav class="mx-auto max-w-screen-xl border-gray-200 bg-white px-4 py-3 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-center justify-between">
                    <a href="{{ route('scholarships.index') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                        <span class="self-center whitespace-nowrap text-xl font-semibold text-slate-900">Asessment JWD</span>
                    </a>

                    <div class="flex items-center gap-3 md:order-2">

                        <button data-collapse-toggle="navbar-scholarship" type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-lg p-2 text-sm text-slate-500 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-slate-200 md:hidden" aria-controls="navbar-scholarship" aria-expanded="false">
                            <span class="sr-only">Buka menu utama</span>
                            <svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15" />
                            </svg>
                        </button>
                    </div>

                    <div class="hidden w-full md:order-1 md:block md:w-auto" id="navbar-scholarship">
                        <ul class="mt-4 flex flex-col rounded-lg border border-slate-100 bg-slate-50 p-4 font-medium md:mt-0 md:flex-row md:space-x-8 md:border-0 md:bg-white md:p-0 rtl:space-x-reverse">
                            <li>
                                <a href="{{ route('scholarships.index') }}" class="block rounded-sm px-3 py-2 {{ request()->routeIs('scholarships.index') ? 'bg-blue-700 text-white md:bg-transparent md:text-blue-700' : 'text-slate-900 hover:bg-slate-100 md:hover:bg-transparent md:hover:text-blue-700' }}" aria-current="{{ request()->routeIs('scholarships.index') ? 'page' : 'false' }}">
                                    Pilihan Beasiswa
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('scholarships.create') }}" class="block rounded-sm px-3 py-2 {{ request()->routeIs('scholarships.create') ? 'bg-blue-700 text-white md:bg-transparent md:text-blue-700' : 'text-slate-900 hover:bg-slate-100 md:hover:bg-transparent md:hover:text-blue-700' }}" aria-current="{{ request()->routeIs('scholarships.create') ? 'page' : 'false' }}">
                                    Daftar
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('scholarships.results') }}" class="block rounded-sm px-3 py-2 {{ request()->routeIs('scholarships.results') ? 'bg-blue-700 text-white md:bg-transparent md:text-blue-700' : 'text-slate-900 hover:bg-slate-100 md:hover:bg-transparent md:hover:text-blue-700' }}" aria-current="{{ request()->routeIs('scholarships.results') ? 'page' : 'false' }}">
                                    Hasil
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <main class="mx-auto w-full flex-1 px-4 py-8 sm:px-6 lg:px-8">
            @yield('content')
        </main>
    </div>
</body>

</html>