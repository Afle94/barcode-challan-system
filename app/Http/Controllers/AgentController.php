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
    $agents = Agent::when($search,function($query) use ($search){
        $query->where('name','like',"%$search%")
      ->orWhere('city','like',"%$search%");
      })->paginate(10);
    
    return view('Agentlist',compact('agents'));
}

public function edit($id)
{

    $agent = Agent::findOrFail($id);

    return view('editagent',compact('agent'));

}

public function update(Request $request,$id)
{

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

}
