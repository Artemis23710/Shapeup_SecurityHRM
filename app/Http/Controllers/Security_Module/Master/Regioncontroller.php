<?php

namespace App\Http\Controllers\Security_Module\Master;

use App\Http\Controllers\Controller;
use App\Security_module\Region;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Facades\Datatables;
use Illuminate\Support\Facades\Gate;

class Regioncontroller extends Controller
{
    
    public function index()
    {
         $permission = Auth::user()->can('Region-list');
        if (!$permission) {
            abort(403);
        }
        return view('Security.Customers.region', compact('employees') );
      

    }

    public function insert(Request $request){
       
         $permission = Auth::user()->can('Region-create');
        if (!$permission) {
            abort(403);
        }

        $user = Auth::user();

        $region = new Region();
        $region->region = $request->input('region');
        $region->status = '1';
        $region->approve_status = '0';
        $region->approve_01 = '0';
        $region->approve_02 = '0';
        $region->approve_03 = '0';
        $region->create_by = Auth::id();
        $region->update_by = '0';
        $region->save();
        return response()->json(['success' => 'Region is successfully Inserted']);
    }


    public function typelist()
    {
        $permission = Auth::user()->can('Region-list');
        if (!$permission) {
            abort(403);
        }

        $types = DB::table('regions')
            ->select('regions.*')
            ->whereIn('regions.status', [1, 2])
            ->get();

            return Datatables::of($types)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '';
                
                
                            if($row->approve_01 == 0){
                                $btn .= ' <button name="appL1" id="'.$row->id.'" class="appL1 btn btn-danger btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                            }
                      
                            if($row->approve_01 == 1 && $row->approve_02 == 0){
                                $btn .= ' <button name="appL2" id="'.$row->id.'" class="appL2 btn btn-warning btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                            }
                      
                            if($row->approve_02 == 1 && $row->approve_03 == 0 ){
                                $btn .= ' <button name="appL3" id="'.$row->id.'" class="appL3 btn btn-info btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                            }
                       
                        $btn .= ' <a href="'.route('regionalmanger',['id' => $row->id]) .'" target="_self" class="btn btn-info btn-sm mr-1 "><i class="fas fa-user"></i></a>';
                       
                       
                            $btn .= ' <button name="edit" id="'.$row->id.'" class="edit btn btn-primary btn-sm" type="submit"><i class="fas fa-pencil-alt"></i></button>';
                        
                        
                            if($row->status == 1){
                                $btn .= ' <a href="'.route('regionstatus', ['id' => $row->id, 'stasus' => 2]) .'" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1 "><i class="fas fa-check"></i></a>';
                            }else{
                                $btn .= '&nbsp;<a href="'.route('regionstatus', ['id' => $row->id, 'stasus' => 1]) .'" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1 "><i class="fas fa-times"></i></a>';
                            }
                       
                            $btn .= ' <button name="delete" id="'.$row->id.'" class="delete btn btn-danger btn-sm"><i class="far fa-trash-alt"></i></button>';
                        
              
                return $btn;
            })
           
            ->rawColumns(['action'])
            ->make(true);
    }

    public function edit(Request $request){
       
       $permission = Auth::user()->can('Region-edit');
        if (!$permission) {
            abort(403);
        }

        $id = Request('id');
        if (request()->ajax()){
        $data = DB::table('regions')
        ->select('regions.*')
        ->where('regions.id', $id)
        ->get(); 
        return response() ->json(['result'=> $data[0]]);
       }
    }

    public function update(Request $request){

     $permission = Auth::user()->can('Region-edit');
        if (!$permission) {
            abort(403);
        }

       
        $current_date_time = Carbon::now()->toDateTimeString();

        $id =  $request->hidden_id ;
        $form_data = array(
                'region' => $request->region,
                'approve_status' =>  '0',
                'approve_01' =>  '0',
                'approve_02' =>  '0',
                'approve_03' =>  '0',
                'update_by' => Auth::id(),
                'updated_at' => $current_date_time,
            );

            Region::findOrFail($id)
        ->update($form_data);
        
        return response()->json(['success' => 'Region is Successfully Updated']);
    }

    public function delete(Request $request){

      $permission = Auth::user()->can('Region-delete');
        if (!$permission) {
            abort(403);
        }
        
            $id = Request('id');
        $current_date_time = Carbon::now()->toDateTimeString();
        $form_data = array(
            'status' =>  '3',
            'update_by' => Auth::id(),
            'updated_at' => $current_date_time,
        );
        Region::findOrFail($id)
        ->update($form_data);

        return response()->json(['success' => 'Region is successfully Deleted']);

    }

    public function status($id,$statusid){
       
        $permission = Auth::user()->can('Region-status');
        if (!$permission) {
            abort(403);
        }

        if($statusid == 1){
            $form_data = array(
                'status' =>  '1',
                'update_by' => Auth::id(),
            );
            Region::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('regions');
        } else{
            $form_data = array(
                'status' =>  '2',
                'update_by' => Auth::id(),
            );
            Region::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('regions');
        }

    }

    
    public function approve(Request $request){

        $user = Auth::user();
       
       
       
       
        $id = Request('id');
         $applevel = Request('applevel');
         $current_date_time = Carbon::now()->toDateTimeString();

         if($applevel == 1){
            
            $form_data = array(
                'approve_01' =>  '1',
                'approve_01_time' => $current_date_time,
                'approve_01_by' => Auth::id(),
            );
            Region::findOrFail($id)
            ->update($form_data);

            return response()->json(['success' => 'Region is successfully Approved']);

         }elseif($applevel == 2){
            $form_data = array(
                'approve_02' =>  '1',
                'approve_02_time' => $current_date_time,
                'approve_02_by' => Auth::id(),
            );
            Region::findOrFail($id)
           ->update($form_data);

            return response()->json(['success' => 'Region is successfully Approved']);

         }else{
            $form_data = array(
                'approve_status' =>  '1',
                'approve_03' =>  '1',
                'approve_03_time' => $current_date_time,
                'approve_03_by' => Auth::id(),
            );
            Region::findOrFail($id)
            ->update($form_data);

           return response()->json(['success' => 'Region is successfully Approved']);
          }
    }
}
