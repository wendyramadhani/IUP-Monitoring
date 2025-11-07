<?php

namespace App\Http\Controllers;

use App\Models\RekapData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Department;

class RekapDataController extends Controller
{
    /**
     * Display a listing of rekap data based on user role.
     */
    public function index(Request $request)
    {
        $query = RekapData::with('department');
        $departmentList = Department::orderBy('name')->pluck('name', 'id'); // id sebagai value, name sebagai label


        // Filter berdasarkan role
        if (!Auth::user()->isSuperAdmin()) {
            $query->where('department_id', Auth::user()->department_id);
        }

        // Filter opsional
        if ($request->filled('jenis_program')) {
            $query->where('jenis_program', $request->jenis_program);
        }

        if ($request->filled('nama_program')) {
            $query->where('nama_program', $request->nama_program);
        }

        if ($request->filled('universitas_mitra')) {
            $query->where('universitas_mitra', $request->universitas_mitra);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }



        // Ambil data yang sudah difilter
        $rekapData = $query->get();

        // Buat dropdown dinamis dari isi database
        $jenisProgramList = RekapData::whereNotNull('jenis_program')->distinct()->orderBy('jenis_program')->pluck('jenis_program');
        $namaProgramList  = RekapData::whereNotNull('nama_program')->distinct()->orderBy('nama_program')->pluck('nama_program');
        $universitasMitraList = RekapData::whereNotNull('universitas_mitra')->distinct()->orderBy('universitas_mitra')->pluck('universitas_mitra');
        $departemen = RekapData::whereNotNull('universitas_mitra')->distinct()->orderBy('universitas_mitra')->pluck('universitas_mitra');

        return view('rekap', compact(
            'rekapData',
            'jenisProgramList',
            'namaProgramList',
            'universitasMitraList',
            'departmentList',
        ));
    }




    /**
     * Show the form for viewing the specified rekap data.
     */
    public function show($id)
    {
        // This is a dummy method for now
        // Will be implemented in future
        return back()->with('message', 'View functionality will be implemented soon');
    }

    /**
     * Show the form for editing the specified rekap data.
     */
    public function edit($id)
    {
        // This is a dummy method for now
        // Will be implemented in future
        return back()->with('message', 'Edit functionality will be implemented soon');
    }
}
