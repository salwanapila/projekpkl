<?php

namespace App\Http\Controllers;

use App\Models\PdfLog;
use App\Models\Pengaliran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PengaliranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaliran::query();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qry) use ($q) {
                $qry->where('nomor_pelanggan', 'like', "%{$q}%")
                    ->orWhere('nama', 'like', "%{$q}%");
            });
        }

        if ($request->filled('keluhan')) {
            $query->where('keluhan', $request->keluhan);
        }

        if ($request->filled('petugas')) {
            $query->where('petugas', $request->petugas);
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal_order', '>=', $request->tanggal_awal);
        }
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_order', '<=', $request->tanggal_akhir);
        }

        $sort = $request->get('sort', 'tanggal_order');
        // Default: dari tanggal paling awal ke paling akhir
        $dir = $request->get('dir', 'asc');
        if (in_array($sort, ['tanggal_order', 'nomor_pelanggan', 'nama', 'keluhan', 'petugas', 'created_at'])) {
            $query->orderBy($sort, $dir === 'asc' ? 'asc' : 'desc');
        }

        $pengalirans = $query->paginate(7)->withQueryString();

        return view('pengaliran.index', compact('pengalirans'));
    }

    public function create()
    {
        return view('pengaliran.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_order' => 'required|date',
            'nomor_pelanggan' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'keluhan' => 'required|string|max:255',
            'realisasi' => 'nullable|string',
            'petugas' => 'required|in:HOL,IRM,DAL',
        ], [
            'tanggal_order.required' => 'Tanggal Order wajib diisi.',
            'tanggal_order.date' => 'Tanggal Order harus tanggal yang valid.',
            'nomor_pelanggan.required' => 'Nomor Pelanggan wajib diisi.',
            'nama.required' => 'Nama wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'keluhan.required' => 'Keluhan wajib dipilih.',
            'keluhan.in' => 'Pilih salah satu keluhan yang valid.',
            'petugas.required' => 'Petugas wajib dipilih.',
            'petugas.in' => 'Pilih salah satu petugas: HOL, IRM, atau DAL.',
        ]);

        Pengaliran::create($validated);

        return redirect()->route('pengaliran.index')
            ->with('success', 'Data berhasil disimpan.');
    }

    public function show(Pengaliran $pengaliran)
    {
        return view('pengaliran.show', compact('pengaliran'));
    }

    public function cursor(Request $request)
    {
        $query = Pengaliran::query()->orderBy('tanggal_order', 'asc')->orderBy('id', 'asc');
        $total = $query->count();
        $current = (int) $request->get('pos', 1);
        $current = max(1, min($current, $total ?: 1));
        $pengaliran = $query->skip($current - 1)->first();
        return view('pengaliran.cursor', [
            'pengaliran' => $pengaliran,
            'current' => $current,
            'total' => $total,
        ]);
    }

    public function edit(Pengaliran $pengaliran)
    {
        return view('pengaliran.edit', compact('pengaliran'));
    }

    public function update(Request $request, Pengaliran $pengaliran)
    {
        $validated = $request->validate([
            'tanggal_order' => 'required|date',
            'nomor_pelanggan' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'keluhan' => 'required|string|max:255',
            'realisasi' => 'nullable|string',
            'petugas' => 'required|in:HOL,IRM,DAL',
        ], [
            'tanggal_order.required' => 'Tanggal Order wajib diisi.',
            'tanggal_order.date' => 'Tanggal Order harus tanggal yang valid.',
            'nomor_pelanggan.required' => 'Nomor Pelanggan wajib diisi.',
            'nama.required' => 'Nama wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'keluhan.required' => 'Keluhan wajib dipilih.',
            'keluhan.in' => 'Pilih salah satu keluhan yang valid.',
            'petugas.required' => 'Petugas wajib dipilih.',
            'petugas.in' => 'Pilih salah satu petugas: HOL, IRM, atau DAL.',
        ]);

        $pengaliran->update($validated);

        return redirect()->route('pengaliran.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Pengaliran $pengaliran)
    {
        $pengaliran->delete();
        return redirect()->route('pengaliran.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    public function pdfSingle(Pengaliran $pengaliran)
    {
        $pdf = Pdf::loadView('pengaliran.pdf-single', compact('pengaliran'));
        $pdf->setPaper('a4', 'portrait');

        PdfLog::create([
            'type' => 'single',
            'pengaliran_id' => $pengaliran->id,
            'user_identifier' => request()->ip() ?: 'guest',
            'printed_at' => now(),
        ]);

        return $pdf->stream('pengaliran-' . $pengaliran->id . '.pdf');
    }

    public function pdfAll(Request $request)
    {
        $query = Pengaliran::query()->orderBy('tanggal_order', 'asc')->orderBy('id', 'asc');

        if ($request->filled('keluhan')) {
            $query->where('keluhan', $request->keluhan);
        }
        if ($request->filled('petugas')) {
            $query->where('petugas', $request->petugas);
        }
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal_order', '>=', $request->tanggal_awal);
        }
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_order', '<=', $request->tanggal_akhir);
        }

        $pengalirans = $query->get();

        PdfLog::create([
            'type' => 'all',
            'pengaliran_id' => null,
            'user_identifier' => request()->ip() ?: 'guest',
            'printed_at' => now(),
        ]);

        $pdf = Pdf::loadView('pengaliran.pdf-all', compact('pengalirans'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->stream('pengaliran-semua.pdf');
    }

    public function pdfPage()
    {
        return view('pengaliran.pdf-page');
    }
}
