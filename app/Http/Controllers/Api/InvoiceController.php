<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Item;
use Illuminate\Support\Facades\Validator;

class InvoiceController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'no_nota' => 'required|string',
            'tanggal' => 'required|date',
            'total_harga' => 'required|numeric',
            'items' => 'required|array',
            'items.*.kode' => 'required|exists:items,kode',
            'items.*.jumlah' => 'required|numeric',
        ]);
        if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

        $invoice = Invoice::create([
            'no_nota' => $request->no_nota,
            'tanggal' => $request->tanggal,
            'total_harga' => $request->total_harga,
        ]);

        foreach ($request->items as $item) {
            $itemData = Item::findOrFail($item['kode']);
            $invoice->items()->attach($itemData->kode, [
                'jumlah' => $item['jumlah'],
                'total_harga' => $itemData->harga * $item['jumlah'],
            ]);
        }

        return response()->json($invoice, 201);
    }

    public function show($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);
        return response()->json($invoice);
    }
}
