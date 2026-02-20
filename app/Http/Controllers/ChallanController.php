<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Challan;

use App\Models\Product;


class ChallanController extends Controller
{
    public function create()
    {
        $last = Challan::latest()->first();
        $nextChallanNo = $last ? $last->challan_no + 1 : 1;
        return view('challan.create', compact('nextChallanNo'));
    }

    public function fetchProduct($barcode)
    {
        // $cleanBarcode = ltrim($barcode, 'Y');
        $product = \App\Models\Product::where('batch_no', $barcode)->first();
        if (!$product) {
        return response()->json(null);
        }
        return response()->json([
        'batch_no'   => $product->batch_no,
        'quality_no' => $product->quality_no,
        'gross_qty'  => $product->gross_qty,
        'w_flg_q'    => $product->w_flg_q,
        'r_flg_q'    => $product->r_flg_q,
        'meter'      => $product->meter,
        'rate'       => $product->rate,
    ]);

        // return Product::where('batch_no', $barcode)->first();
    }

    public function store(Request $request)
    {
        if (!$request->has('items') || empty($request->items)) {

        return redirect()
        ->route('challan.create')   // agar ye route hai
        ->with('success', 'Challan Saved Successfully!');
    }

     // ✅ Auto Generate Challan No
    $lastChallan = Challan::latest()->first();
    $nextChallanNo = $lastChallan ? $lastChallan->challan_no + 1 : 1;


        $challan =          Challan::create([
            'challan_no' => $request->challan_no,
            'date'       => now(),
            'party'      => $request->party,
            'agent'      => $request->agent,
        ]);
        foreach ($request->items as $item){
            $challan->items()->create([
            'batch_no'   => $item['batch_no'] ?? null,
            'quality_no' => $item['quality_no'] ?? null,
            'gross_qty'  => $item['gross_qty'] ?? 0,
            'w_flg_q'    => $item['w_flg_q'] ?? 0,
            'r_flg_q'    => $item['r_flg_q'] ?? 0,
            'meter'      => $item['meter'] ?? 0,
            'rate'       => $item['rate'] ?? 0,
        ]);
        }
        return redirect()->back()->with('success','Challan Created');
    }

    public function index(){
        $challans = Challan::with('items')->latest()->get();
        return view('challan-list', compact('challans'));
    }

    public function edit($id){
        $challan = Challan::with('items')->findOrFail($id);
        return view('challan-edit', compact('challan'));
    }

    public function update(Request $request, $id){
        $challan = Challan::findOrFail($id);

        $challan->update([
        'party' => $request->party,
        'agent' => $request->agent,
    ]);

        foreach ($request->items as $itemId => $item) {
        $challan->items()
            ->where('id', $itemId)
            ->update([
                'batch_no'   => $item['batch_no'],
                'quality_no' => $item['quality_no'],
                'gross_qty'  => $item['gross_qty'],
                'w_flg_q'    => $item['w_flg_q'],
                'r_flg_q'    => $item['r_flg_q'],
                'meter'      => $item['meter'],
                'rate'       => $item['rate'],
            ]);
    }

        return redirect()->route('challan.index')
        ->with('success', 'Challan Updated Successfully');
    }

    public function destroy($id){
        $challan = Challan::findOrFail($id);
        $challan->items()->delete();
        $challan->delete();

        return redirect()->back()
        ->with('success', 'Challan Deleted Successfully');
    }

    
}
