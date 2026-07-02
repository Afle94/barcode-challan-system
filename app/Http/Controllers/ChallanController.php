<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Challan;

use App\Models\Product;

use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\Party;

use App\Models\Agent;

use Maatwebsite\Excel\Facades\Excel;

use App\Exports\ChallanMontlyReports;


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
        'bale_no'  =>$product->bale_no,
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
            'remaining_meter'      => $item['remaining_meter'] ?? 0,
            'rate'       => $item['rate'] ?? 0,
            'mrp'        =>$item['mrp'] ?? 0,
            'bale_no'   => $item['bale_no'] ?? '',
            'mat_desc'  => $item['mat_desc'] ?? '',
        ]);

        }
        return redirect()->back()->with('success','Challan Created');
    }

    public function index(Request $request){
        $search = $request->search;
        $sortBy = in_array($request->sort_by, ['id', 'challan_no', 'date', 'party', 'agent'], true) ? $request->sort_by : 'id';
        $sortDir = $request->sort_dir === 'asc' ? 'asc' : 'desc';

        $challans = Challan::with('items')
                ->when($search, function($query) use ($search) {
                    $query->where(function($searchQuery) use ($search) {
                        $searchQuery->where('challan_no', 'like', "%$search%")
                            ->orWhere('date', 'like', "%$search%")
                            ->orWhere('party', 'like', "%$search%")
                            ->orWhere('agent', 'like', "%$search%")
                            ->orWhereHas('items', function($itemQuery) use ($search) {
                                $itemQuery->where('batch_no', 'like', "%$search%")
                                    ->orWhere('quality_no', 'like', "%$search%")
                                    ->orWhere('bale_no', 'like', "%$search%")
                                    ->orWhere('mat_desc', 'like', "%$search%");
                            });
                    });
                })
                ->when($request->party, function($query) use ($request) {
                    $query->where('party', $request->party);
                })
                ->when($request->agent, function($query) use ($request) {
                    $query->where('agent', $request->agent);
                })
                ->when($request->from_date, function($query) use ($request) {
                    $query->whereDate('date', '>=', $request->from_date);
                })
                ->when($request->to_date, function($query) use ($request) {
                    $query->whereDate('date', '<=', $request->to_date);
                })
                ->orderBy($sortBy, $sortDir)
                ->paginate(10)
                ->withQueryString();   // 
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
                // 'remaining_meter' => $item['remaining_meter'],
                'rate'       => $item['rate'],
                'mrp'        => $item['mrp']
            ]);

        }

    }

    return redirect()->route('challans')
        ->with('success','Challan Updated Successfully');
}
    public function challan_list(Request $request){
        $search = $request->search;
        $sortBy = in_array($request->sort_by, ['id', 'challan_no', 'date', 'party', 'agent', 'gst_no'], true) ? $request->sort_by : 'id';
        $sortDir = $request->sort_dir === 'asc' ? 'asc' : 'desc';

        $challan = Challan::with('items')
                ->when($search, function($query) use ($search) {
                    $query->where(function($searchQuery) use ($search) {
                        $searchQuery->where('challan_no', 'like', "%$search%")
                            ->orWhere('date', 'like', "%$search%")
                            ->orWhere('party', 'like', "%$search%")
                            ->orWhere('agent', 'like', "%$search%")
                            ->orWhere('gst_no', 'like', "%$search%");
                    });
                })
                ->when($request->party, function($query) use ($request) {
                    $query->where('party', $request->party);
                })
                ->when($request->agent, function($query) use ($request) {
                    $query->where('agent', $request->agent);
                })
                ->when($request->from_date, function($query) use ($request) {
                    $query->whereDate('date', '>=', $request->from_date);
                })
                ->when($request->to_date, function($query) use ($request) {
                    $query->whereDate('date', '<=', $request->to_date);
                })
                ->orderBy($sortBy, $sortDir)
                ->paginate(10)
                ->withQueryString();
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
        $themePalette = \App\Support\ThemePalette::for(request('theme'), request()->all());
        $pdf = Pdf::loadView('pdf_view',compact('challan', 'themePalette'));
        return $pdf->download('challan.pdf');
    }


public function printView($id)
{
        $challan = Challan::with('items')->findOrFail($id);
        $themePalette = \App\Support\ThemePalette::for(request('theme'), request()->all());

        return view('pdf_view', compact('challan', 'themePalette'));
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

public function deleteSelected(Request $request)
{
    $ids = $request->ids;

    if($ids){
        foreach($ids as $id){

            $challan = Challan::find($id);

            if($challan){
                // 🔥 IMPORTANT (used_meter wapas karo)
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
            }

        }
    }

    return response()->json(['success'=>true]);
}

public function printSelected(Request $request)
{
    $ids = explode(',', $request->ids);

    $challans = Challan::with(['items', 'party', 'agent'])
        ->whereIn('id', $ids)
        ->get();
    $themePalette = \App\Support\ThemePalette::for($request->theme, $request->all());

    return view('challan.print-multiple', compact('challans', 'themePalette'));
}

public function fetchByBale($bale_no)
{
    $products = Product::where('bale_no', $bale_no)->get();

    if($products->isEmpty()){
        return response()->json([
            'status' => false,
            'message' => 'No products found for this Bale No'
        ]);
    }

    $result = [];

    foreach($products as $product){

        $remaining = $product->meter - $product->used_meter;

        if($remaining <= 0) continue;

        $result[] = [
            'batch_no'   => $product->batch_no,
            'quality_no' => $product->quality_no,
            'gross_qty'  => $product->gross_qty,
            'w_flg_q'    => $product->w_flg_q,
            'r_flg_q'    => $product->r_flg_q,
            'meter'      => $remaining,
            'rate'       => $product->rate,
            'mat_desc'   => $product->mat_desc,
            'bale_no'    => $product->bale_no,
            'mrp'        => $product->mrp,
        ];
    }

    return response()->json([
        'status' => true,
        'data' => $result
    ]);
}

public function exportReport(Request $request)
{
    $from = $request->from_date;
    $to = $request->to_date;

    return Excel::download(new ChallanMontlyReports($from, $to, $request->theme, $request->all()), 'challan_Monthly_report.xlsx');
}








    


   

    
}
