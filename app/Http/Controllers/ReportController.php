<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        if ($user->role == 'admin') {
            $totalLaporan = Report::count();
            $laporanPending = Report::where('status', 'pending')->count();
            $laporanDiproses = Report::where('status', 'diproses')->count();
            $laporanSelesai = Report::where('status', 'selesai')->count();
            $recentReports = Report::with('user')->latest()->take(5)->get();
        } else {
            $totalLaporan = Report::where('user_id', $user->id)->count();
            $laporanPending = Report::where('user_id', $user->id)->where('status', 'pending')->count();
            $laporanDiproses = Report::where('user_id', $user->id)->where('status', 'diproses')->count();
            $laporanSelesai = Report::where('user_id', $user->id)->where('status', 'selesai')->count();
            $recentReports = Report::where('user_id', $user->id)->latest()->take(5)->get();
        }

        return view('dashboard', compact('totalLaporan', 'laporanPending', 'laporanDiproses', 'laporanSelesai', 'recentReports'));
    }

    public function index()
    {
        $user = Auth::user();
        $reports = ($user->role == 'admin') 
            ? Report::with('user')->latest()->get() 
            : Report::where('user_id', $user->id)->latest()->get();
        return view('reports.index', compact('reports'));
    }

    public function create() 
    { 
        if(Auth::user()->role == 'admin') abort(403);
        return view('reports.create'); 
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required', 'category' => 'required', 'location' => 'required', 'description' => 'required']);
        $path = $request->file('image') ? $request->file('image')->store('reports', 'public') : null;
        Report::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'category' => $request->category,
            'location' => $request->location,
            'description' => $request->description,
            'image' => $path,
            'status' => 'pending'
        ]);
        return redirect()->route('reports.index')->with('success', 'Laporan berhasil dikirim!');
    }

    public function show(Report $report) { return view('reports.show', compact('report')); }
    
    public function edit(Report $report) { return view('reports.edit', compact('report')); }

    public function update(Request $request, Report $report)
    {
        if (Auth::user()->role == 'admin') {
            // Admin mengupdate STATUS dan memberikan TANGGAPAN
            $report->update([
                'status' => $request->status,
                'tanggapan' => $request->tanggapan
            ]);
        } else {
            // Mahasiswa hanya update isi laporan jika masih pending
            if($report->status != 'pending') return back();
            $report->update($request->only(['title', 'category', 'location', 'description']));
        }
        return redirect()->route('reports.index')->with('success', 'Perubahan berhasil disimpan!');
    }

    public function destroy(Report $report)
    {
        if ($report->image) Storage::disk('public')->delete($report->image);
        $report->delete();
        return back()->with('success', 'Data berhasil dihapus!');
    }

    public function exportPdf()
    {
        $reports = Report::with('user')->get();
        return Pdf::loadView('reports.pdf', compact('reports'))->download('Rekap_Kampus.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new ReportExport(), 'Rekap_Kampus.xlsx');
    }
}