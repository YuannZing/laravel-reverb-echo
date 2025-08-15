<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Events\MessageUpdated;

class DebugController extends Controller
{
    /**
     * Menampilkan halaman debug.
     * Akan ambil 1 data Message pertama,
     * kalau belum ada akan dibuat dengan text default.
     */
    public function index()
    {
        $message = Message::firstOrCreate([], [
            'text' => 'Hello World'
        ]);

        return view('debug', compact('message'));
    }

    /**
     * Update text lalu broadcast event ke channel debug-message.
     */
    public function update(Request $request)
    {
        $message = Message::first();

        if (! $message) {
            return response()->json(['error' => 'Message not found'], 404);
        }

        $message->update([
            'text' => $request->input('text')
        ]);

        // Broadcast event supaya browser lain tahu perubahan
        broadcast(new MessageUpdated($message))->toOthers();

        return response()->json(['ok' => true]);
    }
}
