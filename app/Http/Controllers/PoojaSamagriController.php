<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Samagri;
use App\Models\SamagriPackage;
use Yajra\DataTables\DataTables;

class PoojaSamagriController extends Controller
{
    public function index(Request $request){
		$filter = [
			'status' => $request->status,
		];
		$auth_user = authSession();
		$pageTitle = "Puja Samagri";//trans('messages.list_form_title',['form' => trans('messages.puja_samagri')] );
		$assets = ['datatable'];
		return view('samagri.index', compact('pageTitle','auth_user', 'assets', 'filter'));
    }
	
    public function index_datas(DataTables $datatable, Request $request)
    {
        $query = Samagri::query()->list();
        $filter = $request->filter;

        if (isset($filter)) {
            if (isset($filter['column_status'])) {
                $query->where('status', $filter['column_status']);
            }
        }

        return $datatable->eloquent($query)
            ->addColumn('check', function ($row) {
                return '<input type="checkbox" class="form-check-input select-table-row"  id="datatable-row-'.$row->id.'"  name="datatable_ids[]" value="'.$row->id.'" data-type="Samagri" onclick="dataTableRowCheck('.$row->id.',this)">';
            })
            ->addColumn('action', function ($data) {
                return view('samagri.index', compact('data'))->render();
            })
			->addIndexColumn()
            ->rawColumns(['action', 'check'])
            ->toJson();
    }
	
	 public function index_data(DataTables $datatable,Request $request)
    {
        $query = Samagri::query();
        $filter = $request->filter;

        if (isset($filter)) {
            if (isset($filter['column_status'])) {
                $query->where('status', $filter['column_status']);
            }
        }
        
        return $datatable->eloquent($query)
            ->addColumn('check', function ($row) {
                return '<input type="checkbox" class="form-check-input select-table-row"  id="datatable-row-'.$row->id.'"  name="datatable_ids[]" value="'.$row->id.'" data-type="samagri" onclick="dataTableRowCheck('.$row->id.',this)">';
            })
            ->addColumn('action', function($samagri){
				$editUrl =  route('samagri.edit', $samagri->id);//route('samagri.edit', $samagri->id); // Placeholder route
				$deleteUrl = route('samagri.destroy', $samagri->id);//route('samagri.destroy', $samagri->id); // Placeholder route

				return '
					<a href="' . $editUrl . '" class="btn btn-sm btn-primary" title="Edit">
						<i class="fa fa-edit"></i>
					</a>
					<form action="' . $deleteUrl . '" method="POST" style="display:inline;">
						' . csrf_field() . '
						' . method_field('DELETE') . '
						<button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm(\'Are you sure you want to delete this samagri?\');">
							<i class="fa fa-trash"></i>
						</button>
					</form>';
			})
            ->addIndexColumn()
            ->rawColumns(['action','check'])
            ->toJson();
    }
    public function editSamagri($id){
		$auth_user = authSession();
		$pageTitle = "Puja Samagri";
        $samagri=Samagri::find($id);

        return view('samagri.edit',compact('auth_user','pageTitle','samagri'));
    }
    public function updateSamagri($id, Request $request){
        $auth_user = authSession();
        $samagri= Samagri::find($id);
        $samagri->name = $request->name;
        $samagri->save();
        return redirect()->route('samagri_list');
    }

    public function addSamagri(){
        $auth_user = authSession();
		$pageTitle = "Puja Samagri";
        $samagri=Samagri::all();
        return view('samagri.create',compact('pageTitle','auth_user','samagri'));
    }
    public function saveSamagri(Request $request){
        $pageTitle = "Puja Samagri";
        $Samagri= new Samagri();
        $Samagri->name=$request->name;
        $Samagri->save();        
        return redirect()->route('samagri_list');
    }


    public function destroy($id)
    {
        $samagri = Samagri::find($id);
        $msg = __('messages.msg_fail_to_delete',['item' => __('messages.samagri')] );

        if($samagri!='') {
            $samagri->delete();
            $msg = __('messages.msg_deleted',['name' => __('messages.samagri')] );
        }
        return comman_custom_response(['message'=> $msg, 'status' => true]);
    }

    public function SamagriPackageIndex(Request $request){
        $samagries=SamagriPackage::all();
        $filter = [
			'status' => $request->status,
		];
		$auth_user = authSession();
		$pageTitle = "Samagri Package";//trans('messages.list_form_title',['form' => trans('messages.puja_samagri')] );
		
		return view('samagripackage.index', compact('pageTitle','auth_user',  'filter','samagries'));
        
    }

	public function createSamagriPackage(){
		$samagries=Samagri::all();
		return view('samagripackage.create',compact('samagries'));
	}

    public function saveSamagriPackage(Request $request)
    {
		      $validatedData = $request->validate([
            'name' => 'required',
            'amount' => 'required',
            'samagri_id' => 'required|array',
            
        ]);

        
        $samagriIds = json_encode($validatedData['samagri_id']);

        
        $samagriPackage = SamagriPackage::create([
            'name' => $validatedData['name'],
            'amount' => $validatedData['amount'],
            'samagri_id' => $samagriIds 
        ]);

       
		$samagriPackage->samagri_id = $validatedData['samagri_id']; 
        $samagriPackage->save();

        return redirect()->route('samagripackage')->with('success', 'Samagri Package created successfully!');
    }

    
    public function destroySamagriPackage($id){
        $samagries=SamagriPackage::findorfail($id);
        $samagries->delete();
		return redirect()->back();
	}
    public function editSamagriPackage($id)
    {
        $samagriPackage = SamagriPackage::findOrFail($id);
        $samagries=Samagri::all();
    
        
        $samagriPackage->samagri_id = json_decode($samagriPackage->samagri_id);
    
        return view('samagripackage.edit', compact('samagriPackage','samagries'));
    }
    
    public function updateSamagriPackage(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'amount' => 'required',
            'samagri_id' => 'required|array',
        ]);
    
        $samagriIds = json_encode($validatedData['samagri_id']);
    
        $samagriPackage = SamagriPackage::findOrFail($id);
        $samagriPackage->name = $validatedData['name'];
        $samagriPackage->amount = $validatedData['amount'];
        $samagriPackage->samagri_id = $samagriIds;
        $samagriPackage->save();
    
        return redirect()->route('samagripackage')->with('success', 'Samagri Package updated successfully!');
    }
    
}
