<?php
namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;
use App\Imports\AgentImport;
use Maatwebsite\Excel\Facades\Excel;

class AgentController extends Controller
{

public function create()
{
    return view('createagent');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|unique:agents,name',
    ], [
        'name.unique' => 'This agent name already exists.',
    ]);

    Agent::create([
        'name'=>$request->name,
        'city'=>$request->city
    ]);

    return redirect()->route('agents.list')
    ->with('success','Agent Added');
}

public function list(Request $request)
{

    $search = $request->search;
    $sortBy = in_array($request->sort_by, ['id', 'name', 'city'], true) ? $request->sort_by : 'id';
    $sortDir = $request->sort_dir === 'asc' ? 'asc' : 'desc';

    $agents = Agent::when($search,function($query) use ($search){
        $query->where('name','like',"%$search%")
      ->orWhere('city','like',"%$search%");
      })->orderBy($sortBy, $sortDir)->paginate(10)->withQueryString();
    
    return view('Agentlist',compact('agents'));
}

public function edit($id)
{

    $agent = Agent::findOrFail($id);

    return view('editagent',compact('agent'));

}

public function update(Request $request,$id)
{
    $request->validate([
        'name' => 'required|unique:agents,name,' . $id . ',id',
    ], [
        'name.unique' => 'This agent name already exists.',
    ]);

    $agent = Agent::findOrFail($id);

    $agent->update([
        'name'=>$request->name,
        'city'=>$request->city
]);

    return redirect()->route('agents.list')
        ->with('success','Agent Updated Successfully');

}

public function delete($id)
{

   Agent::findOrFail($id)->delete();

   return redirect()->route('agents.list')
      ->with('success','Agent Deleted Successfully');

}

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls'
    ]);

    try {
        Excel::import(new AgentImport, $request->file('file'));
        return redirect()->back()->with('success', 'Agent Excel Uploaded Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Upload Failed!');
        }
    
    
}

public function uploadPage()
{
    return view('agent_upload');
}

public function deleteSelected(Request $request)
{
    Agent::whereIn('id', $request->ids)->delete();

    return response()->json(['success' => true]);
}

}
