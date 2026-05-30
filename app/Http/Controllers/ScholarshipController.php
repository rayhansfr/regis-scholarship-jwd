<?php

/*
| Deskripsi   : Mengatur halaman pilihan beasiswa, form pendaftaran,
|               penyimpanan data ke session array, dan view berkas upload.
| Initial     : Request masuk dari route beasiswa dengan data/session browser.
| Final       : View ditampilkan, data session diperbarui, atau file dikirim.
| Author      : Rayhan Safar
| Versi/Tgl   : v1.0 / 2026-05-30
*/

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class ScholarshipController extends Controller
{
    // Key utama untuk menyimpan semua pendaftaran dalam session browser.
    private const SESSION_KEY = 'scholarship_registrations';

    // Nilai IPK const.
    private const INITIAL_IPK = 3.40;
    private const MINIMUM_IPK = 3.00;

    // Master data beasiswa array associative
    private array $scholarships = [
        'akademik' => [
            'name' => 'Beasiswa Akademik',
            'description' => 'Untuk mahasiswa dengan capaian akademik dan IPK yang kuat.',
            'requirements' => ['IPK terakhir minimal 3.00', 'Aktif kuliah semester 1 sampai 8', 'Melampirkan berkas pendukung'],
        ],
        'non-akademik' => [
            'name' => 'Beasiswa Non-Akademik',
            'description' => 'Untuk mahasiswa dengan prestasi organisasi, lomba, olahraga, atau seni.',
            'requirements' => ['Memiliki prestasi non-akademik', 'Aktif kuliah semester 1 sampai 8', 'Melampirkan bukti prestasi'],
        ],
    ];

    /**
     * Deskripsi : Menampilkan halaman pilihan beasiswa.
     * Initial   : Array master beasiswa sudah tersedia di controller.
     * Final     : View pilihan beasiswa menerima data beasiswa.
     * Author    : Rayhan Safar
     * Versi/Tgl : v1.0 / 2026-05-30
     */
    public function index()
    {
        return view('scholarships.index', [
            'scholarships' => $this->scholarships,
        ]);
    }

    /**
     * Deskripsi : Menampilkan form pendaftaran beasiswa.
     * Initial   : User membuka halaman daftar, belum ada submit form.
     * Final     : View form menerima pilihan beasiswa dan nilai IPK awal.
     * Author    : Rayhan Safar
     * Versi/Tgl : v1.0 / 2026-05-30
     */
    public function create()
    {
        return view('scholarships.create', [
            'scholarships' => $this->scholarships,
            'initialIpk' => self::INITIAL_IPK,
            'minimumIpk' => self::MINIMUM_IPK,
        ]);
    }

    /**
     * Deskripsi : Memvalidasi form, menyimpan berkas, lalu menyimpan data ke session array.
     * Initial   : Request POST membawa data form dan file berkas syarat.
     * Final     : Data pendaftaran masuk session, lalu user diarahkan ke halaman hasil.
     * Author    : Rayhan Safar
     * Versi/Tgl : v1.0 / 2026-05-30
     */
    public function store(Request $request)
    {
        // Validasi utama tetap di server supaya input tidak bisa diakali dari browser.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'regex:/^[0-9]+$/', 'max:15'],
            'semester' => ['required', 'integer', 'between:1,8'],
            'last_ipk' => ['required', 'numeric', 'between:0,4'],
            'scholarship_type' => ['required', Rule::in(array_keys($this->scholarships))],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $semester = (int) $validated['semester'];
        $expectedIpk = self::INITIAL_IPK;

        // IPK readonly.
        if (abs((float) $validated['last_ipk'] - $expectedIpk) > 0.001) {
            return back()
                ->withErrors(['last_ipk' => 'IPK harus sesuai dengan nilai yang terisi otomatis.'])
                ->withInput();
        }

        // IPK di bawah 3 tidak boleh lanjut memilih beasiswa.
        if ($expectedIpk < self::MINIMUM_IPK) {
            return back()
                ->withErrors(['last_ipk' => 'IPK di bawah 3.00 belum dapat memilih beasiswa.'])
                ->withInput();
        }

        // File disimpan di storage public
        $file = $request->file('document');
        $filename = now()->format('YmdHis') . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $documentPath = $file->storeAs('scholarship-documents', $filename, 'public');

        // Menambahkan pendaftaran baru ke session.
        $registrations = $request->session()->get(self::SESSION_KEY, []);
        $registrations[] = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'semester' => $semester,
            'last_ipk' => number_format($expectedIpk, 2),
            'scholarship_type' => $validated['scholarship_type'],
            'scholarship_name' => $this->scholarships[$validated['scholarship_type']]['name'],
            'document_name' => $file->getClientOriginalName(),
            'document_path' => $documentPath,
            'document_url' => route('scholarships.documents.show', ['filename' => basename($documentPath)]),
            'submission_status' => 'belum diverifikasi',
        ];

        $request->session()->put(self::SESSION_KEY, $registrations);

        return redirect()
            ->route('scholarships.results')
            ->with('success', 'Pendaftaran beasiswa berhasil disimpan.');
    }

    /**
     * Deskripsi : Menampilkan daftar hasil pendaftaran dari session array.
     * Initial   : Session browser mungkin punya data pendaftaran atau masih kosong.
     * Final     : View hasil menerima array pendaftaran.
     * Author    : Rayhan Safar
     * Versi/Tgl : v1.0 / 2026-05-30
     */
    public function results(Request $request)
    {
        return view('scholarships.results', [
            'registrations' => $request->session()->get(self::SESSION_KEY, []),
        ]);
    }

    /**
     * Deskripsi : Membuka berkas syarat yang sudah diupload.
     * Initial   : Route menerima nama file dari link "Lihat Berkas".
     * Final     : File dikirim ke browser, atau 404 jika file tidak ada.
     * Author    : Rayhan Safar
     * Versi/Tgl : v1.0 / 2026-05-30
     */
    public function showDocument(string $filename)
    {
        $path = 'scholarship-documents/' . $filename;

        // Batasi akses hanya ke file yang benar-benar ada di folder upload public.
        abort_unless(Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path);
    }
}
