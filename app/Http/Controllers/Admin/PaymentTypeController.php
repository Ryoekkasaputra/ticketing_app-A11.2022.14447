<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentType;
use Illuminate\Http\Request;

class PaymentTypeController extends Controller
{
    public function index()
    {
        $paymentTypes = PaymentType::latest()->get();
        return view('admin.payment-types.index', compact('paymentTypes'));
    }

    public function create()
    {
        return view('admin.payment-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100'
        ]);

        PaymentType::create($request->only('nama'));

        return redirect()->route('admin.payment-types.index')
            ->with('success', 'Tipe pembayaran berhasil ditambahkan');
    }

    public function edit(PaymentType $paymentType)
    {
        return view('admin.payment-types.edit', compact('paymentType'));
    }

    public function update(Request $request, PaymentType $paymentType)
    {
        $request->validate([
            'nama' => 'required|string|max:100'
        ]);

        $paymentType->update($request->only('nama'));

        return redirect()->route('admin.payment-types.index')
            ->with('success', 'Tipe pembayaran berhasil diperbarui');
    }

    public function destroy(PaymentType $paymentType)
    {
        $paymentType->delete();

        return back()->with('success', 'Tipe pembayaran berhasil dihapus');
    }
}
