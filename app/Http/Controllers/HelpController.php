<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Schedule;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HelpController extends Controller
{
    /**
     * Tampilan Pusat Bantuan & FAQ
     */
    public function index()
    {
        return view('bantuan.index');
    }

    /**
     * Endpoint Chatbot AI Asisten Virtual Presensi & HRIS
     */
    public function chat(Request $request): JsonResponse
    {
        $message = trim((string) $request->input('message', ''));
        if ($message === '') {
            return response()->json([
                'success' => false,
                'reply' => 'Halo! Ada yang bisa saya bantu terkait absensi kantor, jam kerja, cuti, atau slip gaji?',
            ]);
        }

        $user = Auth::user();
        $employee = $user ? Employee::where('email', $user->email)->first() : null;
        $setting = Setting::first();

        $jamMasuk = $setting && $setting->jam_masuk ? substr($setting->jam_masuk, 0, 5) : '08:00';
        $jamPulang = $setting && $setting->jam_pulang ? substr($setting->jam_pulang, 0, 5) : '16:00';
        $namaKantor = $setting && $setting->nama_kantor ? $setting->nama_kantor : 'CV Akses Digital';
        $radius = $setting && $setting->radius_toleransi ? $setting->radius_toleransi : 500;
        $latKantor = $setting && $setting->kantor_lat ? $setting->kantor_lat : '-6.7103751';
        $lngKantor = $setting && $setting->kantor_lng ? $setting->kantor_lng : '108.5429418';

        // Deteksi Shift Pegawai jika ada
        $scheduleToday = $employee ? Schedule::with('shift')->where('employee_id', $employee->id)->where('date', Carbon::today()->toDateString())->first() : null;
        $activeShift = ($scheduleToday && $scheduleToday->shift) ? $scheduleToday->shift : ($employee && $employee->default_shift_id ? $employee->defaultShift : null);
        $shiftName = $activeShift ? $activeShift->nama_shift : 'Reguler Kantor';
        $toleransiMenit = $activeShift ? (int) $activeShift->toleransi_menit : 15;
        if ($activeShift) {
            $jamMasuk = substr($activeShift->jam_masuk, 0, 5);
            $jamPulang = substr($activeShift->jam_pulang, 0, 5);
        }

        $msgLower = strtolower($message);

        // 1. Sapaan / Salam
        if (preg_match('/\b(halo|hai|hi|hello|selamat pagi|selamat siang|selamat sore|pagi|siang|malam)\b/i', $msgLower)) {
            $nama = $employee ? explode(' ', $employee->full_name)[0] : ($user ? $user->nama : 'Rekan');
            $reply = "Halo Bapak/Ibu {$nama}, saya **Asisten Presensi & HRIS {$namaKantor}**.\n\n"
                .'Saya siap membantu Anda dengan informasi presensi kehadiran harian, jadwal shift kerja, toleransi keterlambatan, verifikasi wajah, radius GPS kantor, sisa cuti, dan slip gaji.';
            $suggestions = ['Aturan jam masuk & telat', 'Cara absen masuk', 'Kendala kamera wajah', 'Radius lokasi kantor'];
        }

        // 2. Cara Melakukan Absensi Masuk / Absen Pulang
        elseif (preg_match('/(cara.*absen|cara.*presensi|absen.*masuk|absen.*pulang|langkah.*absen|gimana.*absen|bagaimana.*absen|tutorial.*absen)/i', $msgLower)) {
            $reply = "**Panduan Melakukan Presensi Kehadiran**:\n\n"
                ."1. Buka menu **Absensi** pada bilah menu navigasi.\n"
                ."2. Berikan izin akses Kamera dan Lokasi (GPS) pada peramban.\n"
                ."3. Pastikan jarak posisi Anda berada dalam radius **{$radius} meter** dari kantor.\n"
                ."4. Hadapkan wajah ke area kamera dengan pencahayaan yang cukup hingga terverifikasi.\n"
                ."5. Klik tombol **Catat Masuk** (atau tombol pulang setelah jam shift Anda berakhir pukul **{$jamPulang} WIB**).\n"
                .'6. Kehadiran Anda berhasil tercatat di sistem.';
            $suggestions = ['Buka menu Absensi', 'Kendala kamera wajah', 'Aturan jam masuk & telat'];
        }

        // 3. Kapan Dihitung Terlambat / Jam Masuk / Shift
        elseif (preg_match('/(telat|terlambat|toleransi|kapan.*telat|batas.*jam|aturan.*jam|jam.*berapa.*telat|jam.*kerja|jadwal.*kerja|shift)/i', $msgLower)) {
            $overnightNote = ($activeShift && $activeShift->lintas_hari) ? "\n• **Shift Malam (Lintas Hari):** Jam pulang berada di hari berikutnya pukul {$jamPulang} WIB." : '';
            $reply = "**Informasi Jam Kerja & Ketentuan Keterlambatan ({$namaKantor})**:\n\n"
                ."• **Jadwal Shift Anda:** **{$shiftName}**.\n"
                ."• **Jam Masuk:** Pukul **{$jamMasuk} WIB** (Toleransi: **{$toleransiMenit} menit**).\n"
                ."• **Status Terlambat:** Jika presensi masuk dilakukan **lewat dari {$toleransiMenit} menit setelah jam {$jamMasuk} WIB**, sistem otomatis mencatat status **Terlambat** beserta selisih menitnya.\n"
                ."• **Presensi Pulang:** Tombol presensi pulang dibuka mulai pukul **{$jamPulang} WIB**."
                .$overnightNote."\n\n"
                .'Catatan: Disarankan melakukan presensi sebelum jam masuk agar kehadiran tercatat tepat waktu.';
            $suggestions = ['Cara absen masuk', 'Radius lokasi kantor', 'Kendala kamera wajah'];
        }

        // 4. Kenapa Kamera Gagal / Deteksi Wajah Error
        elseif (preg_match('/\b(wajah|muka|kamera|biometrik|gagal|error wajah|scan|tidak terdeteksi|gelap|blur)\b/i', $msgLower)) {
            $reply = "**Solusi Kendala Kamera & Deteksi Wajah**:\n\n"
                ."1. **Pencahayaan Terang:** Hadapkan wajah ke arah cahaya, hindari membelakangi jendela/lampu (backlight).\n"
                ."2. **Lepas Penghalang:** Buka masker, kacamata hitam, atau topi yang menutupi area alis dan mata.\n"
                ."3. **Izin Kamera Peramban:** Klik ikon setelan di bilah alamat peramban dan pastikan Kamera disetel ke Izinkan (Allow).\n"
                ."4. **Posisi Tegak:** Posisikan wajah tegak lurus di tengah bingkai kamera.\n"
                .'5. **Muat Ulang Halaman:** Lakukan refresh (F5) jika tampilan kamera sempat macet.';
            $suggestions = ['Tes di menu Absensi', 'Hubungi Dukungan IT'];
        }

        // 5. GPS / Radius Kantor / Lokasi
        elseif (preg_match('/\b(gps|lokasi|radius|jarak|kejauhan|koordinat|peta|maps|diluar radius|di luar radius)\b/i', $msgLower)) {
            $reply = "**Ketentuan Lokasi & Radius Presensi**:\n\n"
                ."• **Kantor Pusat:** {$namaKantor}.\n"
                ."• **Radius Toleransi:** Maksimal **{$radius} meter** dari titik koordinat kantor.\n"
                ."• Jika sistem menampilkan keterangan di luar radius:\n"
                ."  1. Pastikan GPS pada perangkat aktif dengan mode akurasi tinggi.\n"
                ."  2. Dekati area kantor utama hingga jarak di bawah {$radius} meter.\n"
                .'  3. Muat ulang halaman presensi untuk membaca GPS terkini.';
            $suggestions = ['Aturan jam masuk & telat', 'Cara absen masuk', 'Hubungi IT'];
        }

        // 6. Pertanyaan Cuti & Izin
        elseif (preg_match('/\b(cuti|izin|sakit|libur|kuota|sisa cuti|ajukan cuti|permohonan cuti)\b/i', $msgLower)) {
            $kuota = $employee ? ($employee->annual_leave_quota ?? 12) : 12;
            $used = $employee ? $employee->leaveRequests()->where('jenis_cuti', 'tahunan')->where('status', 'disetujui')->sum('jumlah_hari') : 0;
            $remaining = max(0, $kuota - $used);

            $reply = "**Informasi Kuota Cuti & Izin Pegawai**:\n\n"
                ."• Kuota Cuti Tahunan: **{$kuota} hari**.\n"
                .($employee ? "• Sisa Kuota Cuti Anda: **{$remaining} hari** (Terpakai: {$used} hari).\n" : '')
                ."• Jenis Pengajuan: Cuti Tahunan, Izin Sakit (lampiran surat dokter), Melahirkan, Menikah, dan Izin Khusus.\n\n"
                .'Buka menu **Pengajuan Cuti** untuk mengisi formulir permohonan.';
            $suggestions = ['Buka Pengajuan Cuti', 'Cara absen masuk', 'Aturan jam masuk & telat'];
        }

        // 7. Pertanyaan Slip Gaji & Payroll
        elseif (preg_match('/(gaji|slip|payroll|potongan|tunjangan|bpjs|take.*home.*pay|cetak.*slip|unduh.*slip|lihat.*penggajian|melihat.*penggajian|penggajian)/i', $msgLower)) {
            $reply = "**Informasi Slip Gaji & Payroll**:\n\n"
                ."• Slip gaji bulanan diterbitkan setelah rekap kehadiran ditutup oleh HRD.\n"
                ."• Rincian gaji pokok, tunjangan kehadiran, dan potongan BPJS dapat dilihat pada menu **Slip Gaji**.\n"
                .'• Dokumen PDF resmi (A4) dapat dicetak langsung melalui tombol cetak di halaman tersebut.';
            $suggestions = ['Buka Slip Gaji', 'Aturan jam masuk & telat'];
        }

        // 8. Bantuan Kontak Admin / IT
        elseif (preg_match('/\b(bantuan|kontak|hubungi|admin|it|hrd|whatsapp|wa|helpdesk|telepon)\b/i', $msgLower)) {
            $reply = "**Kontak Layanan Dukungan IT & HRD**:\n\n"
                ."• WhatsApp Support: +62 812-3456-7890\n"
                ."• Email IT Support: support@aksesdigital.co.id\n"
                ."• Jam Layanan: Senin - Jumat (08:00 - 17:00 WIB)\n\n"
                .'Tim dukungan siap membantu jika Anda mengalami kendala teknis atau perbaikan data presensi.';
            $suggestions = ['Cara absen masuk', 'Kendala kamera wajah'];
        }

        // 9. Jawaban Default
        else {
            $reply = "Saya adalah **Asisten Khusus Presensi & HRIS {$namaKantor}**.\n\n"
                ."Saya dapat membantu menjawab topik berikut:\n"
                ."• **Aturan Jam Kerja:** Jam masuk ({$jamMasuk}), pulang ({$jamPulang}), dan batas telat.\n"
                ."• **Presensi Harian:** Panduan absen, kendala kamera wajah, dan radius lokasi ({$radius}m).\n"
                ."• **Cuti & Izin:** Pengecekan sisa kuota dan permohonan izin.\n"
                ."• **Slip Gaji:** Rincian penghasilan dan unduh format PDF.\n\n"
                .'Silakan pilih salah satu pertanyaan cepat berikut:';
            $suggestions = ['Aturan jam masuk & telat', 'Cara absen masuk', 'Kendala kamera wajah', 'Radius lokasi kantor'];
        }

        return response()->json([
            'success' => true,
            'reply' => $reply,
            'suggestions' => $suggestions ?? [],
            'time' => Carbon::now()->format('H:i'),
        ]);
    }
}
