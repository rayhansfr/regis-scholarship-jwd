{{--
    Program    : Halaman hasil pendaftaran
    Deskripsi  : Menampilkan data session array dalam tabel DataTables.
    Initial    : Controller mengirim array pendaftaran dari session browser.
    Final      : User dapat mencari, mengurutkan, dan membuka berkas pendaftaran.
    Author     : Rayhan Safar
    Versi/Tgl  : v1.0 / 2026-05-30
--}}
@extends('layouts.app', ['title' => 'Hasil Pendaftaran'])

@section('content')
<section class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Hasil Pendaftaran</h1>
            <p class="mt-2 text-sm text-slate-600">Data berikut diambil dari array session browser saat ini.</p>
        </div>
        <a href="{{ route('scholarships.create') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300">
            Tambah Pendaftar
        </a>
    </div>

    @if (session('success'))
    <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="alert">
        {{ session('success') }}
    </div>
    @endif

    @if (count($registrations) === 0)
    <div class="rounded-lg border border-slate-200 bg-white p-8 text-center shadow-sm">
        <h2 class="text-lg font-semibold text-slate-900">Belum ada pendaftaran</h2>
        <p class="mt-2 text-sm text-slate-600">Silakan isi form daftar beasiswa untuk menampilkan hasil di sini.</p>
    </div>
    @else
    <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
        <table id="registrations-table" class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-100 text-xs uppercase text-slate-700">
                <tr>
                    <th scope="col">
                        <span class="flex items-center">Nama</span>
                    </th>
                    <th scope="col">
                        <span class="flex items-center">Email</span>
                    </th>
                    <th scope="col">
                        <span class="flex items-center">HP</span>
                    </th>
                    <th scope="col">
                        <span class="flex items-center">Semester</span>
                    </th>
                    <th scope="col">
                        <span class="flex items-center">IPK</span>
                    </th>
                    <th scope="col">
                        <span class="flex items-center">Beasiswa</span>
                    </th>
                    <th scope="col">
                        <span class="flex items-center">Berkas</span>
                    </th>
                    <th scope="col">
                        <span class="flex items-center">Status</span>
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($registrations as $registration)
                <tr class="border-b border-slate-200 bg-white hover:bg-slate-50">
                    <td class="whitespace-nowrap font-medium text-slate-900">{{ $registration['name'] }}</td>
                    <td>{{ $registration['email'] }}</td>
                    <td>{{ $registration['phone'] }}</td>
                    <td>{{ $registration['semester'] }}</td>
                    <td>{{ $registration['last_ipk'] ?? '-' }}</td>
                    <td>{{ $registration['scholarship_name'] }}</td>
                    <td>
                        <a href="{{ $registration['document_url'] }}" target="_blank" rel="noopener" class="font-medium text-blue-600 hover:underline">
                            Lihat Berkas
                        </a>
                        <div class="mt-1 max-w-40 truncate text-xs text-slate-500">{{ $registration['document_name'] }}</div>
                    </td>
                    <td>
                        <span class="rounded-md bg-yellow-100 px-2.5 py-1 text-xs font-medium text-yellow-800">
                            {{ $registration['submission_status'] }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</section>
@endsection
