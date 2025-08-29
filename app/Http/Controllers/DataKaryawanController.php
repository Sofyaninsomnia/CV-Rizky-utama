<?php

namespace App\Http\Controllers;

use App\Models\Data_karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class DataKaryawanController extends Controller
{
    public function index()
    {
        // dd(session()->all());
        $data = Data_karyawan::all();
        return view('index', compact('data'));
    }

    public function add_karyawan(Request $request)
    {
        // dd($request->all());
        $rules = [
            'nama'          => 'required|string|min:4|max:150',
            'ttl'           => 'required|min:10|max:100',
            'alamat'        => 'required|string',
            'jabatan'       => 'required|string',
            'awal_kontrak'  => 'required|date',
            'akhir_kontrak' => 'required|date',
            'scan_spk'      => 'required|mimes:pdf|max:20048',
            'foto'          => 'required|image|mimes:jpg,jpeg,png,webp|max:5048'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $scan = $request->file('scan_spk')->store('dokumen', 'public');
        $foto = $request->file('foto')->store('pas_foto', 'public');

        Data_karyawan::create([
            'nama'          => $request->nama,
            'ttl'           => $request->ttl,
            'alamat'        => $request->alamat,
            'jabatan'       => $request->jabatan,
            'awal_kontrak'  => $request->awal_kontrak,
            'akhir_kontrak' => $request->akhir_kontrak,
            'scan_spk'      => $scan,
            'foto'          => $foto
        ]);

        return redirect()->back()->with('success', 'Data berhasil di tambahkan!');
    }

    public function update(Request $request, $id)
    {
        $data = Data_karyawan::findOrFail($id);
        $rules = [
            'nama'          => 'string|min:4|max:150',
            'ttl'           => 'min:10|max:100',
            'alamat'        => 'string',
            'jabatan'       => 'string',
            'awal_kontrak'  => 'date',
            'akhir_kontrak' => 'date',
            'scan_spk'      => 'nullable|mimes:pdf|max:20048',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5048'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $fotopath = $data->foto;
        $scan_spkpath = $data->scan_spk;

        if ($request->hasFile('foto')) {
            if ($data->foto && Storage::disk('public')->exists($data->foto)) {
                Storage::disk('public')->delete($data->foto);
            }
            $fotopath = $request->file('foto')->store('pas_foto', 'public');
            $data->foto = $fotopath;
        }

        if ($request->hasFile('scan_spk')) {
            if ($data->scan_spk && Storage::disk('public')->exists($data->scan_spk)) {
                Storage::disk('public')->delete($data->scan_spk);
            }
            $scan_spkpath = $request->file('scan_spk')->store('dokumen', 'public');
            $data->foto = $scan_spkpath;
        }

        $data->update([
            'nama'          => $request->nama,
            'ttl'           => $request->ttl,
            'alamat'        => $request->alamat,
            'jabatan'       => $request->jabatan,
            'awal_kontrak'  => $request->awal_kontrak,
            'akhir_kontrak' => $request->akhir_kontrak,
            'foto'          => $fotopath,
            'scan_spk'      => $scan_spkpath
        ]);

        return redirect()->back()->with('success', 'Data berhasil di perbarui!');
    }

    public function show($id)
    {
        $data = Data_karyawan::findOrFail($id);
        return view('show', compact('data'));
    }

    public function delete($id){
        $data = Data_karyawan::findOrFail($id);

        $data->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }

    public function reportPdf($id){
        $data = Data_karyawan::findOrFail($id);
        return view('rekap', compact('data'));
    }
}
