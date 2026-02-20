<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;
use App\Models\Product;

use Maatwebsite\Excel\Excel as ExcelReader;

class ProductController extends Controller
{
    public function showUpload()
    {
        return view('upload-file');
    }

    public function uploadFile(Request $request)
{
    $request->validate([
        'file' => 'required|file'
    ]);

    Excel::import(new ProductsImport, $request->file('file'));

    return back()->with('success', 'File Uploaded Successfully!');
}

public function index()
{
    $products = Product::latest()->paginate(20);
    return view('products.index', compact('products'));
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
        'flag'       => $request->flag,
        'rate'       => $request->rate,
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

}
