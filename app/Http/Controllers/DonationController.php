<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;

class DonationController extends Controller
{
    /**
     * Simpan donasi dari frontend
     */
    public function store(Request $request)
    {
        $request->validate([
            'program_id' => 'required|exists:programs,id',
            'donor_name' => 'required|string|max:255',
            'email'      => 'nullable|email',
            'phone'      => 'nullable|string|max:20',
            'message'    => 'nullable|string|max:500',
            'amount'     => 'required|numeric|min:1000',
        ]);

        Donation::create([
            'program_id' => $request->program_id,
            'donor_name' => $request->donor_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'message'    => $request->message,
            'amount'     => $request->amount,
            'status'     => 'pending',
        ]);

        return redirect()->back()->with('success', 'Terima kasih 🙏 Donasi berhasil diproses.');
    }
}
