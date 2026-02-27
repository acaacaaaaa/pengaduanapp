<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class AdminPengaduanController extends Controller
{
    // ================= LIST DATA =================
    public function index(Request $request)
    {
        $query = Pengaduan::with('user');

        // SORTING (Tambahan tanpa merusak inti)
        if ($request->sort == 'nama_asc') {
            $query->join('users', 'pengaduans.user_id', '=', 'users.id')
                  ->orderBy('users.name', 'asc')
                  ->select('pengaduans.*');
        }
        elseif ($request->sort == 'nama_desc') {
            $query->join('users', 'pengaduans.user_id', '=', 'users.id')
                  ->orderBy('users.name', 'desc')
                  ->select('pengaduans.*');
        }
        elseif ($request->sort == 'tanggal_terlama') {
            $query->orderBy('created_at', 'asc');
        }
        else {
            // Default tetap latest (seperti codingan kamu)
            $query->latest();
        }

        $data = $query->get();

        return view('admin.pengaduan.index', compact('data'));
    }

    // ================= DETAIL =================
    public function show($id)
    {
        $pengaduan = Pengaduan::with('user')
            ->findOrFail($id);

        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $request->validate([
            'status'           => 'required',
            'tanggapan_admin'  => 'nullable'
        ]);

        $pengaduan = Pengaduan::findOrFail($id);

        $pengaduan->update([
            'status'          => $request->status,
            'tanggapan_admin' => $request->tanggapan_admin
        ]);

        return redirect('/admin/pengaduan/' . $id)
            ->with('success', 'Pengaduan berhasil diperbarui');
    }

    // ================= DELETE =================
    public function delete($id)
    {
        $data = Pengaduan::findOrFail($id);
        $data->delete();

        return redirect('/admin/pengaduan')
            ->with('success', 'Data berhasil dihapus');
    }
}