{{--
    Program    : Halaman form pendaftaran beasiswa
    Deskripsi  : Menampilkan form daftar, validasi visual IPK, dan upload berkas.
    Initial    : Controller mengirim pilihan beasiswa, IPK awal, dan batas minimum IPK.
    Final      : User bisa submit data valid ke route POST /daftar.
    Author     : Rayhan Safar
    Versi/Tgl  : v1.0 / 2026-05-30
--}}
@extends('layouts.app', ['title' => 'Daftar Beasiswa'])

@section('content')
<section class="mx-auto max-w-3xl">

    <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700">
            Registrasi Beasiswa
        </div>

        <form action="{{ route('scholarships.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 p-5">
            @csrf

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-slate-900"> Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="block w-full rounded-lg border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-500" required>
                @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-slate-900"> Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="block w-full rounded-lg border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-500" required>
                @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="mb-2 block text-sm font-medium text-slate-900">Nomor HP</label>
                <input type="text" inputmode="numeric" pattern="[0-9]*" id="phone" name="phone" value="{{ old('phone') }}" class="block w-full rounded-lg border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-500" required>
                <p id="phone-alert" class="mt-2 hidden rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">Nomor HP hanya boleh berisi angka.</p>
                @error('phone') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="semester" class="mb-2 block text-sm font-medium text-slate-900">Semester Saat Ini</label>
                    <select id="semester" name="semester" class="block w-full rounded-lg border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">Pilih</option>
                        @for ($semester = 1; $semester <= 8; $semester++)
                            <option value="{{ $semester }}" @selected(old('semester')==$semester)>Semester {{ $semester }}</option>
                            @endfor
                    </select>
                    @error('semester') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="last_ipk" class="mb-2 block text-sm font-medium text-slate-900">IPK Terakhir</label>
                    <input type="number" step="0.01" min="0" max="4" id="last_ipk" name="last_ipk" value="{{ old('last_ipk', number_format($initialIpk, 2)) }}" class="block w-full rounded-lg border border-slate-300 bg-slate-100 p-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-500" readonly required>
                    @error('last_ipk') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div id="ipk-alert" class="hidden rounded-lg border p-4 text-sm" role="alert"></div>

            <div>
                <label for="scholarship_type" class="mb-2 block text-sm font-medium text-slate-900">Pilihan Beasiswa</label>
                <select id="scholarship_type" name="scholarship_type" class="block w-full rounded-lg border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">Pilihan Beasiswa</option>
                    @foreach ($scholarships as $key => $scholarship)
                    <option value="{{ $key }}" @selected(old('scholarship_type', request('type'))===$key)>{{ $scholarship['name'] }}</option>
                    @endforeach
                </select>
                @error('scholarship_type') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="document" class="mb-2 block text-sm font-medium text-slate-900">Upload Berkas Syarat</label>
                <input id="document" name="document" type="file" accept=".pdf,.jpg,.jpeg,.png" class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-slate-50 text-sm text-slate-900 file:mr-4 file:border-0 file:bg-slate-200 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-300" required>
                <p class="mt-1 text-xs text-slate-500">Format PDF, JPG, JPEG, atau PNG. Maksimal 2 MB.</p>
                @error('document') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <a href="{{ route('scholarships.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-slate-200">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300">
                    Daftar
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    /*
    |--------------------------------------------------------------------------
    | Program: Script Form Pendaftaran Beasiswa
    |--------------------------------------------------------------------------
    | Deskripsi   : Mengatur IPK otomatis, alert kelayakan IPK, dan filter nomor HP.
    | Initial     : Halaman daftar sudah terbuka, form masih menunggu input user.
    | Final       : Form hanya bisa lanjut jika IPK memenuhi syarat dan HP berisi angka.
    | Author      : Rayhan Safar
    | Versi/Tgl   : v1.0 / 2026-05-30
    */

    const initialIpk = Number(@json($initialIpk));
    const minimumIpk = Number(@json($minimumIpk));
    const phoneInput = document.getElementById('phone');
    const phoneAlert = document.getElementById('phone-alert');
    const ipkInput = document.getElementById('last_ipk');
    const scholarshipInput = document.getElementById('scholarship_type');
    const documentInput = document.getElementById('document');
    const submitButton = document.querySelector('button[type="submit"]');
    const ipkAlert = document.getElementById('ipk-alert');

    /**
     * Deskripsi : Mengaktifkan atau menonaktifkan pilihan beasiswa, upload, dan submit.
     * Initial   : Status kelayakan IPK sudah diketahui.
     * Final     : Field lanjutan mengikuti status boleh/tidaknya user mendaftar.
     * Author    : Rayhan Safar
     * Versi/Tgl : v1.0 / 2026-05-30
     */
    function setScholarshipEnabled(isEnabled) {
        scholarshipInput.disabled = !isEnabled;
        documentInput.disabled = !isEnabled;
        submitButton.disabled = !isEnabled;

        // Tambah visual disabled supaya user paham field-nya memang sedang terkunci.
        [scholarshipInput, documentInput].forEach((input) => {
            input.classList.toggle('cursor-not-allowed', !isEnabled);
            input.classList.toggle('opacity-60', !isEnabled);
        });

        submitButton.classList.toggle('cursor-not-allowed', !isEnabled);
        submitButton.classList.toggle('opacity-60', !isEnabled);
    }

    /**
     * Deskripsi : Mengisi IPK otomatis dan menampilkan alert kelayakan.
     * Initial   : Nilai IPK awal dikirim dari controller.
     * Final     : Alert tampil, lalu field lanjutan aktif/nonaktif sesuai IPK.
     * Author    : Rayhan Safar
     * Versi/Tgl : v1.0 / 2026-05-30
     */
    function updateIpkState() {
        ipkInput.value = initialIpk.toFixed(2);
        ipkAlert.classList.remove('hidden');

        // Jika IPK di bawah minimum, tampilkan alert merah dan nonaktifkan pilihan beasiswa, upload, dan submit.
        if (initialIpk < minimumIpk) {
            scholarshipInput.value = '';
            documentInput.value = '';
            ipkAlert.className = 'rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800';
            ipkAlert.textContent = 'IPK kamu ' + initialIpk.toFixed(2) + '. IPK di bawah 3.00 belum dapat memilih beasiswa.';
            setScholarshipEnabled(false);
            return;
        }

        ipkAlert.className = 'rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800';
        ipkAlert.textContent = 'IPK kamu ' + initialIpk.toFixed(2) + '. Kamu bisa lanjut memilih beasiswa dan mengunggah berkas.';
        setScholarshipEnabled(true);
    }

    // Bersihkan karakter selain angka ketika user mengetik nomor HP.
    phoneInput.addEventListener('input', () => {
        const cleanedValue = phoneInput.value.replace(/\D/g, '');
        const hasInvalidCharacter = phoneInput.value !== cleanedValue;
        phoneInput.value = cleanedValue;
        phoneAlert.classList.toggle('hidden', !hasInvalidCharacter);
    });

    updateIpkState();
</script>
@endsection