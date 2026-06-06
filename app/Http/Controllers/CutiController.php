<?php

namespace App\Http\Controllers;

use App\Models\PengajuanCutiModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CutiController extends Controller
{
    public function formCuti(Request $request)
    {
        $rules = [
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'attachment' => 'required|file|mimes:pdf,jpg,png,jpeg|max:2048', // file_path nama kolom
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errMessage' => $validator->errors(),
            ], 422);
        }

        $user = $request->user();
        $idPelapor = $user->id;

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $requestedDays = $startDate->diffInDays($endDate) + 1;

        $tahunPengajuan = $startDate->year;

        $cutiApproved = PengajuanCutiModel::where('id_pelapor', $idPelapor)
            ->where('status', 'approved')
            ->whereYear('start_date', $tahunPengajuan)
            ->get();

        $usedDays = 0;
        foreach ($cutiApproved as $cuti) {
            $start = Carbon::parse($cuti->start_date);
            $end   = Carbon::parse($cuti->end_date);
            $usedDays += $start->diffInDays($end) + 1;
        }

        $limitTahunan = $user->jatah_cuti;
        $sisaCuti = $limitTahunan - $usedDays;

        if ($requestedDays > $sisaCuti) {
            return response()->json([
                'status' => false,
                'message' => "Pengajuan gagal. Sisa jatah cuti Anda tahun {$tahunPengajuan} adalah {$sisaCuti} hari. Anda mengajukan {$requestedDays} hari"
            ], 400);
        }

        $filePath = null;
        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('attachments', 'public');
        }

        $pengajuan = PengajuanCutiModel::create([
            'id_pelapor'  => $idPelapor,
            'status' => 'pending',
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'reason'      => $request->reason,
            'file_path'   => $filePath,
            'id_admin'    => null,
            'admin_reason' => null,
        ]);
        return response()->json([
            'status'  => true,
            'message' => 'Pengajuan cuti berhasil dibuat dan sedang menunggu persetujuan admin.',
            'data'    => $pengajuan
        ], 201);
    }

    public function allForm(Request $request)
    {
        $user = $request->user();

        // Admin dapat melihat seluruh pengajuan cuti dari semua karyawan
        if ($user->role === 'admin') {
            $tabelCuti = PengajuanCutiModel::with(['pelapor', 'verifikasiAdmin'])->get();
        } else {
            // Karyawan biasa hanya boleh melihat daftar pengajuannya sendiri
            $tabelCuti = PengajuanCutiModel::where('id_pelapor', $user->id)
                ->with(['verifikasiAdmin'])
                ->get();
        }

        return response()->json([
            'status' => true,
            'message' => 'Berikut list pengajuan cuti',
            'data' => $tabelCuti
        ]);
    }

    public function adminApproval(Request $request, $idLaporan)
    {
        $rules = [
            'status' => 'required|string|in:approved,declined',
            'admin_reason' => 'required|string'
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errMessage' => $validator->errors(),
            ], 422);
        }

        $admin = $request->user();

        if ($admin->role !== 'admin') {
            return response()->json([
                'status' => false,
                'message' => 'Akses ditolak. Hanya Admin yang diperbolehkan memproses pengajuan cuti.',
            ], 403);
        }

        $adminId = $admin->id;

        $check = PengajuanCutiModel::find($idLaporan);

        if (!$check) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        if ($check->status !== 'pending') {
            return response()->json([
                'status' => false,
                'message' => 'Pengajuan cuti ini sudah diproses sebelumnya dan tidak bisa diubah.'
            ], 400);
        }

        $check->update([
            'status' => $request->status,
            'admin_reason' => $request->admin_reason,
            'id_admin' => $adminId
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Berhasil memperbarui data laporan',
            'data' => $check
        ]);
    }
}
