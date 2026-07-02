<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;
use App\Models\Product;

use Maatwebsite\Excel\Excel as ExcelReader;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Facades\DB;
use App\Exports\ProductsExport;
class ProductController extends Controller
{
    public function showUpload()
    {
        return view('upload-file');
    }

    public function create(){
        $qualities = Product::select('quality_no')
                    ->distinct()
                    ->pluck('quality_no');

        $batches = Product::select('batch_no')
                    ->distinct()
                    ->pluck('batch_no');

        $materials = Product::select('mat_desc')
                    ->distinct()
                    ->pluck('mat_desc');
        return view('products.createproduct',compact('qualities','materials','batches'));
}

    public function store(Request $request){
        $request->validate([
            'batch_no' => 'required|unique:products,batch_no',
            'quality_no' => 'required',
            'gross_qty' => 'required|numeric',
            'meter' => 'required|numeric'
        ]);

        Product::create([
            'batch_no'   => $request->batch_no,
            'quality_no' => $request->quality_no,
            'mrp'        => $request->mrp ?? 0,
            'buyer_no'   => $request->buyer_no ?? '',
            'gross_qty'  => $request->gross_qty,
            'meter'      => $request->meter,
            'invoice_no' =>$request->invoice_no,
            'invoice_date' =>$request->invoice_date,
            'used_meter' => 0, // default
            'w_flg_q'    => $request->w_flg_q ?? 0,
            'r_flg_q'    => $request->r_flg_q ?? 0,
            'rate'       => $request->rate ?? 0,
            'mat_desc'   => $request->mat_desc ?? '',
            'bale_no'    => $request->bale_no ?? '',
            'created_at' => now(),
        ]);
        return redirect()->back()->with('success','Product Added Successfully');
        }

    public function uploadFile(Request $request)
{

    set_time_limit(0);
    ini_set('max_execution_time', 300);
    ini_set('memory_limit', '512M');

    $request->validate([
        'file' => 'required|file|mimes:xls,xlsx,csv|max:51200'
    ]);

    try{

// Detect used_meter column from Excel headers (row 2)
        $tempPath = $request->file('file')->store('temp');
        $sheets = Excel::toArray([], $tempPath);
        $headers = $sheets[0][1] ?? []; // First sheet, row index 1 (row 2)
        $usedMeterColIndex = null;
        foreach ($headers as $colIndex => $header) {
            if (strtolower(trim((string)$header)) === 'used_meter') {
                $usedMeterColIndex = $colIndex;
                break;
            }
        }
        $import = new ProductsImport($usedMeterColIndex);

        Excel::import($import, $tempPath);

        return back()->with('success',
            "Total Rows: {$import->total}, Uploaded: {$import->uploaded}, Skipped: {$import->skipped}"
        );

    }catch(\Exception $e){

        // return back()->with('error','File format not supported or file is corrupted');
        return back()->with('error', $e->getMessage());

    }

}



public function index(Request $request)
{
    
    $search = $request->search;
    $batch  = $request->batch;
    $date   = $request->date;
    $sortBy = in_array($request->sort_by, ['id', 'batch_no', 'quality_no', 'invoice_date', 'created_at', 'meter', 'used_meter', 'rate'], true) ? $request->sort_by : 'id';
    $sortDir = $request->sort_dir === 'asc' ? 'asc' : 'desc';
    $query = Product::query(); 

    if($request->search){
         $query->where(function($q) use ($request){
            $q->where('batch_no','like','%'.$request->search.'%')
              ->orWhere('quality_no','like','%'.$request->search.'%')
              ->orWhere('mrp','like','%'.$request->search.'%')
              ->orWhere('gross_qty','like','%'.$request->search.'%')
              ->orWhere('w_flg_q','like','%'.$request->search.'%')
              ->orWhere('r_flg_q','like','%'.$request->search.'%')
              ->orWhere('meter','like','%'.$request->search.'%')
              ->orWhere('invoice_no','like','%'.$request->search.'%')
              ->orWhere('invoice_date','like','%'.$request->search.'%')
              ->orWhere('Buyer_no','like','%'.$request->search.'%')
              ->orWhere('bale_no','like','%'.$request->search.'%')
              ->orWhere('mat_desc','like','%'.$request->search.'%')
              ->orWhere('used_meter','like','%'.$request->search.'%')
              ->orWhere('rate','like','%'.$request->search.'%');


    
    });
    }

    // Batch filter
    if($batch){
        $query->where('batch_no',$batch);
    }

    

    // Date filter
    if($date){
        $query->whereDate('created_at',$date);
    }

     // Total Batch count
    $totalBatch = Product::distinct('batch_no')->count('batch_no');

    $products = $query->orderBy($sortBy, $sortDir)->paginate(15)->withQueryString();

    $dateBatchCount = 0;
    if($date){
        $dateBatchCount = Product::whereDate('created_at',$date)
                    ->distinct('batch_no')
                    ->count('batch_no');
    }
    // Batch dropdown
    $batches = Product::select('batch_no')
                ->distinct()
                ->pluck('batch_no');
    
    return view('products.index', compact('products','totalBatch','batches','dateBatchCount'));
}

public function edit($id)
{
    $product = Product::findOrFail($id);
    return view('products.edit', compact('product'));
}

public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $product->update([
        'batch_no'   => $request->batch_no,
        'quality_no' => $request->quality_no,
        'shade'      => $request->shade,
        'mrp'        => $request->mrp,
        'meter'      => $request->meter,
        'invoice_no' => $request->invoice_no,
        'invoice_date' =>$request->invoice_date,
        'flag'       => $request->flag,
        'rate'       => $request->rate,
        'mat_desc'   => $request->mat_desc,
        'bale_no'   => $request->bale_no,
        'buyer_no'   => $request->buyer_no,
        'remarks'    => $request->remarks,
    ]);

    return redirect()->route('products.index')
        ->with('success', 'Product Updated Successfully');
}

public function destroy($id)
{
    Product::findOrFail($id)->delete();

    return redirect()->route('products.index')
        ->with('success', 'Product Deleted Successfully');
}

public function deleteAll(Request $request)
{
    $date = $request->date;

    if($date){
        Product::whereDate('created_at',$date)->delete();
    }else{
        Product::truncate();
        // Auto increment reset
        DB::statement('ALTER TABLE products AUTO_INCREMENT = 1');
    }

   

    return redirect()->route('products.index')
    ->with('success',"All entries deleted successfully");
}

public function deleteSelected(Request $request)
{
    $ids = explode(',', $request->ids);

    \App\Models\Product::whereIn('id', $ids)->delete();

    return redirect()->back()->with('success', 'Selected items deleted successfully!');
}

public function export(Request $request)
{
    return Excel::download(new ProductsExport($request->theme, $request->all()), 'products.xlsx');
}

}
