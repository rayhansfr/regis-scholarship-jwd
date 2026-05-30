{{--
    Program    : Halaman pilihan beasiswa
    Deskripsi  : Menampilkan daftar jenis beasiswa dari array controller.
    Initial    : Controller mengirim array master beasiswa.
    Final      : User dapat memilih beasiswa dan lanjut ke halaman daftar.
    Author     : Rayhan Safar
    Versi/Tgl  : v1.0 / 2026-05-30
--}}
@extends('layouts.app', ['title' => 'Pilihan Beasiswa'])

@section('content')
<section class="mx-auto max-w-5xl space-y-6">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">Pilihan Beasiswa</h1>
        <p class="mt-2 max-w-2xl text-sm text-slate-600">Pilih jalur beasiswa yang paling sesuai, lalu lanjutkan ke form pendaftaran.</p>
    </div>

    <div class="grid gap-5 md:grid-cols-2">
        @foreach ($scholarships as $key => $scholarship)
        <div class="flex min-h-56 flex-col justify-between rounded-lg border border-slate-200 bg-white p-5 shadow-sm transition hover:border-blue-200 hover:shadow-md">
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-lg font-semibold text-slate-900">{{ $scholarship['name'] }}</h2>
                    <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">{{ strtoupper($key) }}</span>
                </div>

                <p class="text-sm leading-6 text-slate-600">{{ $scholarship['description'] }}</p>

                <div class="rounded-lg bg-slate-50 p-3">
                    <p class="text-xs font-medium uppercase text-slate-500">Syarat utama</p>
                    <p class="mt-1 text-sm font-medium text-slate-800">{{ $scholarship['requirements'][0] }}</p>
                </div>
            </div>

            <a href="{{ route('scholarships.create', ['type' => $key]) }}" class="mt-5 inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300">
                Pilih Beasiswa
            </a>
        </div>
        @endforeach
    </div>
</section>
@endsection
