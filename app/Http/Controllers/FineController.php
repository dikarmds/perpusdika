<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use Illuminate\Http\Request;

class FineController extends Controller
{
    /**
     * Display all fines for admin
     */
    public function index()
    {
        $fines = Fine::with(['user', 'loan.book'])
            ->latest()
            ->paginate(15);

        return view('fines.index', compact('fines'));
    }

    /**
     * Show fines for current user
     */
    public function userFines()
    {
        $fines = auth()->user()->fines()
            ->with('loan.book')
            ->latest()
            ->paginate(10);

        return view('fines.user', compact('fines'));
    }

    /**
     * Mark fine as paid (admin)
     */
    public function markAsPaid(Fine $fine)
    {
        $fine->markAsPaid();

        return redirect()->back()
            ->with('success', 'Denda berhasil ditandai sebagai lunas!');
    }

    /**
     * Waive fine (admin only)
     */
    public function waive(Request $request, Fine $fine)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $fine->markAsWaived($validated['notes'] ?? null);

        return redirect()->back()
            ->with('success', 'Denda berhasil dihapuskan!');
    }

    /**
     * Show payment form for user
     */
    public function payment(Fine $fine)
    {
        if ($fine->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('fines.payment', compact('fine'));
    }

    /**
     * Process fine payment
     */
    public function processPayment(Request $request, Fine $fine)
    {
        if ($fine->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Here you can integrate with payment gateway like Midtrans
        // For now, we'll just mark as paid
        $fine->markAsPaid();

        return redirect()->route('fines.user')
            ->with('success', 'Pembayaran denda berhasil dicatat!');
    }
}
