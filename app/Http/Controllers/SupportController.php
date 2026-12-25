<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SupportController extends Controller
{
    public function help()
    {
        return view('pages.help.index');
    }

    public function contact()
    {
        return view('pages.support.contact');
    }

    public function storeTicket(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'category' => ['required', Rule::in(['asesmen', 'evidence', 'kurikulum', 'akun', 'lainnya'])],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
        ], [
            'message.min' => 'Tuliskan rincian kendala minimal 10 karakter agar tim dapat menindaklanjuti.',
        ]);

        SupportTicket::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'category' => $validated['category'],
            'message' => $validated['message'],
            'status' => 'open',
        ]);

        return redirect()->route('support')->with('success', 'Tiket bantuan Anda berhasil tersimpan di sistem dan masuk antrean admin.');
    }

    public function about()
    {
        return view('pages.about.index');
    }

    public function flow()
    {
        return view('pages.flow.overview');
    }
}
