<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->get();
        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('campaigns.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_campaign'  => 'required|string|max:20|unique:campaigns,kode_campaign',
            'judul_campaign' => 'required|string|max:150',
            'kategori'       => 'required|in:Bencana Alam,Kesehatan,Pendidikan,Infrastruktur Sosial',
            'target_dana'    => 'required|numeric|min:0',
            'deskripsi'      => 'required|string',
            'status'         => 'required|in:Aktif,Selesai,Draft',
        ]);

        Campaign::create($validated);
        return redirect()->route('campaigns.index')->with('success', 'Program campaign berhasil ditambahkan!');
    }

    public function edit(Campaign $campaign)
    {
        return view('campaigns.form', compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $validated = $request->validate([
            'kode_campaign'  => 'required|string|max:20|unique:campaigns,kode_campaign,' . $campaign->id,
            'judul_campaign' => 'required|string|max:150',
            'kategori'       => 'required|in:Bencana Alam,Kesehatan,Pendidikan,Infrastruktur Sosial',
            'target_dana'    => 'required|numeric|min:0',
            'deskripsi'      => 'required|string',
            'status'         => 'required|in:Aktif,Selesai,Draft',
        ]);

        $campaign->update($validated);
        return redirect()->route('campaigns.index')->with('success', 'Program campaign berhasil diperbarui!');
    }

    public function destroy(Campaign $campaign)
    {
        $campaign->delete();
        return redirect()->route('campaigns.index')->with('success', 'Program campaign berhasil dihapus!');
    }
}