<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SpeakingMaterial;

class SpeakingController extends Controller
{
    //API

    // ===========================
    // API LIST MATERI
    // ===========================
    public function index()
    {
        $materials = SpeakingMaterial::all();

        foreach ($materials as $item) {
            $item->video_url = asset('storage/' . $item->video);
            $item->pdf_url = asset('storage/' . $item->pdf);
        }

        return response()->json($materials);
    }

    // ===========================
    // API UPLOAD MATERI
    // ===========================
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'video' => 'required|mimes:mp4,mov,avi',
            'pdf' => 'nullable|mimes:pdf'
        ]);

        // ================= VIDEO =================
        $video = $request->file('video')
            ->store('videos', 'public');

        // ================= PDF =================
        $pdf = null;

        if ($request->hasFile('pdf')) {
            $pdf = $request->file('pdf')
                ->store('pdfs', 'public');
        }

        // ================= DATABASE =================
        $material = SpeakingMaterial::create([
            'title' => $request->title,
            'description' => $request->description,
            'video' => $video,
            'pdf' => $pdf,
        ]);

        return response()->json([
            'message' => 'Materi berhasil upload',
            'data' => $material
        ]);
    }

    // ===========================
    // API SAVE PROGRESS
    // ===========================
    public function saveProgress(Request $request)
    {
        return response()->json([
            'message' => 'Progress berhasil disimpan'
        ]);
    }

    // Web

    // ===========================
    // DASHBOARD ADMIN
    // ===========================
    public function dashboard()
    {
        $totalMaterials = SpeakingMaterial::count();
        $totalVideos = SpeakingMaterial::whereNotNull('video')->count();
        $totalPdfs = SpeakingMaterial::whereNotNull('pdf')->count();
        $recentMaterials = SpeakingMaterial::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalMaterials',
            'totalVideos',
            'totalPdfs',
            'recentMaterials'
        ));
    }

    // ===========================
    // HALAMAN FORM UPLOAD
    // ===========================
    public function create()
    {
        return view('upload-speaking');
    }

    //API

    // ===========================
    // UPLOAD DARI WEB
    // ===========================
    public function storeWeb(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'video' => 'required|mimes:mp4,mov,avi',
            'pdf' => 'nullable|mimes:pdf'
        ]);

        // ================= VIDEO =================
        $video = $request->file('video')
            ->store('videos', 'public');

        // ================= PDF =================
        $pdf = null;

        if ($request->hasFile('pdf')) {
            $pdf = $request->file('pdf')
                ->store('pdfs', 'public');
        }

        // ================= DATABASE =================
        SpeakingMaterial::create([
            'title' => $request->title,
            'description' => $request->description,
            'video' => $video,
            'pdf' => $pdf,
        ]);

        return back()->with(
            'success',
            'Materi berhasil upload'
        );
    }

    // ===========================
    // LIST MATERIAL WEB
    // ===========================
    public function materials()
    {
        $materials = SpeakingMaterial::latest()->get();

        return view(
            'materials',
            compact('materials')
        );
    }
}
