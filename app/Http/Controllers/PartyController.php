<?php
namespace App\Http\Controllers;

use App\Models\Party;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PartyImport;   // ✅ sahi

class PartyController extends Controller
{

public function create()
{
    return view('createparty');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|unique:parties,name',
        'gst_no' => 'nullable|unique:parties,gst_no',
    ], [
        'name.unique' => 'This party name already exists.',
        'gst_no.unique' => 'This GST number already exists.',
    ]);


    Party::create([
        'name'=>$request->name,
        'city'=>$request->city,
        'gst_no'=>$request->gst_no
    ]);

    return redirect()->route('parties.list')
    ->with('success','Party Added');
}

public function list(Request $request)
{
    $search = $request->search;
    $sortBy = in_array($request->sort_by, ['id', 'name', 'city', 'gst_no'], true) ? $request->sort_by : 'id';
    $sortDir = $request->sort_dir === 'asc' ? 'asc' : 'desc';
    
    $parties = Party::when($search,function($query) use ($search){
        $query->where('name','like',"%$search%")
      ->orWhere('city','like',"%$search%")
      ->orWhere('gst_no','like',"%$search%");
    })->orderBy($sortBy, $sortDir)->paginate(10)->withQueryString();
    return view('Partylist',compact('parties'));
}

public function edit($id){
    $party = Party::findOrFail($id);
    return view('editparty',compact('party'));

}

public function update(Request $request,$id){
   $request->validate([
    'name' => 'required|unique:parties,name,' . $id . ',id',
    'gst_no' => 'nullable|unique:parties,gst_no,' . $id . ',id',
], [
    'name.unique' => 'This party name already exists.',
    'gst_no.unique' => 'This GST number already exists.',
]);





    $party = Party::findOrFail($id);
    $party->update([
    'name'=>$request->name,
    'city'=>$request->city,
    'gst_no'=>$request->gst_no
]);
    return redirect()->route('parties.list')
->with('success','Party Updated Successfully');
}

public function delete($id){
    Party::findorFail($id)->delete();
    return redirect()->route('parties.list')
    ->with('success','Party Deleted Successfully');
}

 public function uploadPage()
{
    return view('party_upload');
}

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls'
    ]);

    try {
        $import = new PartyImport();

        Excel::import($import, $request->file('file'));

        return back()->with('success',
            "Total: {$import->total} | Uploaded: {$import->uploaded} | Skipped: {$import->skipped}"
        );

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}

public function deleteSelected(Request $request)
{
    Party::whereIn('id', $request->ids)->delete();

    return response()->json(['success' => true]);
}

}
