<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Challan;

use App\Models\Product;

use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\Party;

use App\Models\Agent;


class ChallanController extends Controller
{
    public function create()

    {
        $parties = Party::all('name','id');
        $agents  = Agent::all('name','id');
        $last = Challan::latest()->first();
        $nextChallanNo = $last ? $last->challan_no + 1 : 1;
        return view('challan.create', compact('nextChallanNo','parties','agents'));
    }

    public function fetchProduct($barcode)
    {
        // $cleanBarcode = ltrim($barcode, 'Y');
        $product = \App\Models\Product::where('batch_no', $barcode)->first();
        if (!$product) {
        return response()->json([
            'status' => false,
            'message' => 'This barcode detail not found'

        ]);
        }
         $remaining = $product->meter - $product->used_meter;
         if ($remaining <= 0) {
        return response()->json([
            'status' => false,
            'message' => 'All material of this batch has been finished'
        ]);
    }
        return response()->json([
        'status'=>true,
        'batch_no'   => $product->batch_no,
        'quality_no' => $product->quality_no,
        'gross_qty'  => $product->gross_qty,
        'w_flg_q'    => $product->w_flg_q,
        'r_flg_q'    => $product->r_flg_q,
        'meter'      => $remaining,
        'rate'       => $product->rate,
        'mat_desc'  =>$product->mat_desc,
        'Bail_no'  =>$product->bale_no,
        'mrp'        => $product->mrp,
    ]);

        // return Product::where('batch_no', $barcode)->first();
    }

    public function store(Request $request)
    {
        
    // 🔍 Check Duplicate Challan No
    $exists = \App\Models\Challan::where('challan_no', $request->challan_no)
              ->where('party', $request->party)
              ->exists();
   


    if($exists){
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'This challan no is already saved');
    }


        if (!$request->has('items') || empty($request->items)) {

        return redirect()
        ->route('challan.create')   // agar ye route hai
        ->with('success', 'Challan Saved Successfully!');
    }

     // ✅ Auto Generate Challan No
    $lastChallan = Challan::latest()->first();
    $nextChallanNo = $lastChallan ? $lastChallan->challan_no + 1 : 1;
    $party = Party::where('name', $request->party)->first();
    
    // dd($request->items);

        $challan =          Challan::create([
            'challan_no' => $request->challan_no,
            'date'       => now(),
            'party'      => $request->party,
            'gst_no'     => $party->gst_no,
            'agent'      => $request->agent,
        ]);
        
        foreach ($request->items as $item){
            $product = Product::where('batch_no', $item['batch_no'])->first();
            if($product){
                $remaining = $product->meter - $product->used_meter;
                if($item['meter'] > $remaining){
                    return back()->with('error','Meter exceeded for batch '.$item['batch_no']);
                }
                $product->used_meter += $item['meter'];
                $product->save();
            }

            $challan->items()->create([
            'batch_no'   => $item['batch_no'] ?? 0,
            'quality_no' => $item['quality_no'] ?? 0,
            'gross_qty'  => $item['gross_qty'] ?? 0,
            'w_flg_q'    => $item['w_flg_q'] ?? 0,
            'r_flg_q'    => $item['r_flg_q'] ?? 0,
            'meter'      => $item['meter'] ?? 0,
            'rate'       => $item['rate'] ?? 0,
            'mrp'        =>$item['mrp'] ?? 0,
            'bale_no'   => $item['bale_no'] ?? '',
            'mat_desc'  => $item['mat_desc'] ?? '',
        ]);

        }
        return redirect()->back()->with('success','Challan Created');
    }

    public function index(){
        $challans = Challan::with('items')
                ->latest()
                ->paginate(10);   // 
        return view('challan-list', compact('challans'));
    }

    public function edit($id){
        $challan = Challan::with('items')->findOrFail($id);
        $parties = Party::all('name','id');
        $agents  = Agent::all('name','id');
        return view('challan-edit', compact('challan','parties','agents'));
    }

    public function update(Request $request, $id){
         $exists = Challan::where('challan_no', $request->challan_no)
        ->where('party', $request->party)
        ->where('id','!=',$id)
        ->exists();

        if($exists){
        return back()->with('error','This party & challan no already exist');
    }

       $party = Party::where('name', $request->party)->first();



        $challan = Challan::findOrFail($id);

    // Update challan basic info
      $challan->update([
        'party' => $request->party,
        'agent' => $request->agent,
        'gst_no' => $party->gst_no
    ]);

    // Update existing items
    if($request->items){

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
                'mrp'        => $item['mrp']
            ]);
        }

    }

    // Add new scanned items
    if($request->new_items){

        foreach($request->new_items as $item){

            $challan->items()->create([
                'batch_no'   => $item['batch_no'],
                'quality_no' => $item['quality_no'],
                'gross_qty'  => $item['gross_qty'],
                'w_flg_q'    => $item['w_flg_q'],
                'r_flg_q'    => $item['r_flg_q'],
                'meter'      => $item['meter'],
                'rate'       => $item['rate'],
                'mrp'        => $item['mrp']
            ]);

        }

    }

    return redirect()->route('challans')
        ->with('success','Challan Updated Successfully');
}
    public function challan_list(){
        $challan = Challan::with('items')
                ->orderBy('id','desc')
                ->paginate(10);
        foreach($challan as $c){
            $c->gst_no = Party::where('name', $c->party)->value('gst_no');
        }
        return view('challans',compact('challan'));

    }


    public function show_challan($id){
        $challan = Challan::findorFail($id);
        return view ('show',compact('challan'));

    }

    public function download_pdf($id){
        $challan = Challan::with('items')->findorFail($id);
        $pdf = Pdf::loadView('pdf_view',compact('challan'));
        return $pdf->download('challan.pdf');
    }


    public function printView($id)
{
        $challan = Challan::with('items')->findOrFail($id);

        return view('pdf_view', compact('challan'));
}

public function destroy($id){
        $challan = Challan::findOrFail($id);
        foreach($challan->items as $item){
            $product = Product::where('batch_no', $item->batch_no)->first();
            if($product){
                $product->used_meter -= $item->meter;
                if($product->used_meter < 0){
                    $product->used_meter = 0;
                }
                $product->save();
            }
        }




        $challan->items()->delete();
        $challan->delete();

        return redirect()->back()
        ->with('success', 'Challan Deleted Successfully');
    }



    


   

    
}
