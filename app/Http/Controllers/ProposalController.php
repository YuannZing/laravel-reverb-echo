<?php

namespace App\Http\Controllers;

use App\Events\ProposalPatched;
use App\Events\ProposalUpdated;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProposalController extends Controller
{
    public function edit($id)
    {
        $proposal = Proposal::findOrFail($id);

        // 🔍 Cek draft dari cache
        $draft = Cache::get("proposal:{$id}:draft");
        if ($draft) {
            $proposal->title = $draft['title'] ?? $proposal->title;
            $proposal->content = $draft['content'] ?? $proposal->content;
            $proposal->closing = $draft['closing'] ?? $proposal->closing;
        }

        return view('proposals.edit', compact('proposal'));
    }

    // 🔔 Realtime broadcast TANPA simpan DB
    public function broadcast(Request $request, $id)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'closing' => ['nullable', 'string'],
            'editorId' => ['required', 'string'],
        ]);

        // 💾 Simpan draft ke cache (expire 2 menit)
        Cache::put("proposal:{$id}:draft", $data, now()->addMinutes(2));

        // Kirim ke semua listener
        broadcast(new ProposalUpdated(
            proposalId: (int) $id,
            title: $data['title'] ?? null,
            content: $data['content'] ?? null,
            closing: $data['closing'] ?? null,
            editorId: $data['editorId']
        ));

        return response()->json(['ok' => true]);
    }
    // Di ProposalController
    // public function broadcast(Request $request, $id)
    // {
    //     $data = $request->validate([
    //         'field' => ['required', 'string'], // title, content, closing
    //         'pos' => ['required', 'integer'],  // posisi perubahan
    //         'text' => ['nullable', 'string'],  // teks yang disisipkan
    //         'del' => ['nullable', 'integer'],  // jumlah karakter yang dihapus
    //         'editorId' => ['required', 'string'],
    //     ]);

    //     // Simpan patch di cache (kalau mau history bisa append array)
    //     $cacheKey = "proposal:{$id}:patches";
    //     $patches = Cache::get($cacheKey, []);
    //     $patches[] = $data;
    //     Cache::put($cacheKey, $patches, now()->addMinutes(2));

    //     // Broadcast patch ke semua user lain
    //     broadcast(new ProposalPatched(
    //         proposalId: (int) $id,
    //         patch: $data
    //     ))->toOthers();

    //     return response()->json(['ok' => true]);
    // }


    // 💾 Autosave ke DB (dipanggil tiap ±1 menit)
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => ['required', 'string'],
            'content' => ['required', 'string'],
            'closing' => ['nullable', 'string'],
            'editorId' => ['required', 'string'],
        ]);

        $proposal = Proposal::findOrFail($id);
        $proposal->update([
            'title' => $data['title'],
            'content' => $data['content'],
            'closing' => $data['closing'] ?? null,
        ]);

        // ❌ Hapus draft di cache
        Cache::forget("proposal:{$id}:draft");

        // Broadcast versi final dari DB (optional)
        broadcast(new ProposalUpdated(
            proposalId: $proposal->id,
            title: $proposal->title,
            content: $proposal->content,
            closing: $proposal->closing,
            editorId: $data['editorId']
        ))->toOthers();

        return response()->json(['saved' => true]);
    }
    public function getCache(Proposal $proposal)
    {
        $cacheKey = "proposal-{$proposal->id}";
        return response()->json(Cache::get($cacheKey, [
            'title' => $proposal->title,
            'content' => $proposal->content,
            'closing' => $proposal->closing,
        ]));
    }

    public function setCache(Request $request, Proposal $proposal)
    {
        $cacheKey = "proposal-{$proposal->id}";

        $data = $request->only(['title', 'content', 'closing']);
        Cache::put($cacheKey, $data, now()->addMinutes(1)); // TTL 1 menit

        return response()->json(['status' => 'ok']);
    }

}
