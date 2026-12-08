<?php

namespace App\Http\Controllers\Security_Module\Master;

use App\Http\Controllers\Controller;
use App\Security_module\Customercategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Facades\Datatables;
use Illuminate\Support\Facades\Gate;

class Customercategorycontroller extends Controller
{
    public function index()
    {
         $permission = Auth::user()->can('customercategory-list');
        if (!$permission) {
            abort(403);
        }
        return view('Security.Customers.customercategory');

    }

    public function insert(Request $request){
       
        $permission = Auth::user()->can('customercategory-create');
        if (!$permission) {
            abort(403);
        }
       
    
        $user = Auth::user();

        $category = new Customercategory();
        $category->category = $request->input('category');
        $category->status = '1';
        $category->approve_status = '0';
        $category->approve_01 = '0';
        $category->approve_02 = '0';
        $category->approve_03 = '0';
        $category->create_by = Auth::id();
        $category->update_by = '0';
        $category->save();
        return response()->json(['success' => 'Customer Category is successfully Inserted']);
    }


    public function list()
    {
         $permission = Auth::user()->can('customercategory-list');
        if (!$permission) {
            abort(403);
        }

        $types = DB::table('customercategories')
            ->select('customercategories.*')
            ->whereIn('customercategories.status', [1, 2])
            ->get();

            return Datatables::of($types)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '';
                // $commen= new Commen();
                // $userPermissions = $commen->Allpermission();

                        
                            if($row->approve_01 == 0){
                                $btn .= ' <button name="appL1" id="'.$row->id.'" class="appL1 btn btn-danger btn-sm" type="submit" data-toggle="tooltip" title="Approve 01"><i class="fas fa-level-up-alt"></i></button>';
                            }
                        
                            if($row->approve_01 == 1 && $row->approve_02 == 0){
                                $btn .= ' <button name="appL2" id="'.$row->id.'" class="appL2 btn btn-warning btn-sm" type="submit" data-toggle="tooltip" title="Approve 02"><i class="fas fa-level-up-alt"></i></button>';
                            }
                      
                            if($row->approve_02 == 1 && $row->approve_03 == 0 ){
                                $btn .= ' <button name="appL3" id="'.$row->id.'" class="appL3 btn btn-info btn-sm" type="submit" data-toggle="tooltip" title="Approve 03"><i class="fas fa-level-up-alt"></i></button>';
                            }
                       
                            $btn .= ' <button name="edit" id="'.$row->id.'" class="edit btn btn-primary btn-sm" type="submit"><i class="fas fa-pencil-alt"></i></button>';
                       
                            if($row->status == 1){
                                $btn .= ' <a href="'.route('cuscatstatus', ['id' => $row->id, 'stasus' => 2]) .'" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1 " data-toggle="tooltip" title="Activate"><i class="fas fa-check"></i></a>';
                            }else{
                                $btn .= '&nbsp;<a href="'.route('cuscatstatus', ['id' => $row->id, 'stasus' => 1]) .'" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1 " data-toggle="tooltip" title="Deactivate"><i class="fas fa-times"></i></a>';
                            }
                       
                            $btn .= ' <button name="delete" id="'.$row->id.'" class="delete btn btn-danger btn-sm" data-toggle="tooltip" title="Delete"><i class="far fa-trash-alt"></i></button>';
                        
              
                return $btn;
            })
           
            ->rawColumns(['action'])
            ->make(true);
    }

    public function edit(Request $request){

        $permission = Auth::user()->can('customercategory-edit');
        if (!$permission) {
            abort(403);
        }

        $id = Request('id');
        if (request()->ajax()){
        $data = DB::table('customercategories')
        ->select('customercategories.*')
        ->where('customercategories.id', $id)
        ->get(); 
        return response() ->json(['result'=> $data[0]]);
     }
    }
    
    public function update(Request $request){
        $permission = Auth::user()->can('customercategory-edit');
        if (!$permission) {
            abort(403);
        }
       
        $current_date_time = Carbon::now()->toDateTimeString();

        $id =  $request->hidden_id ;
        $form_data = array(
                'category' => $request->category,
                'approve_status' =>  '0',
                'approve_01' =>  '0',
                'approve_02' =>  '0',
                'approve_03' =>  '0',
                'update_by' => Auth::id(),
                'updated_at' => $current_date_time,
            );

            Customercategory::findOrFail($id)
        ->update($form_data);
        
        return response()->json(['success' => 'Customer Category is Successfully Updated']);
    }

    public function delete(Request $request){
        
     $permission = Auth::user()->can('customercategory-delete');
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
        Customercategory::findOrFail($id)
        ->update($form_data);

        return response()->json(['success' => 'Customer Category is successfully Deleted']);

    }

    public function status($id,$statusid){

     $permission = Auth::user()->can('customercategory-status');
        if (!$permission) {
            abort(403);
        }
        if($statusid == 1){
            $form_data = array(
                'status' =>  '1',
                'update_by' => Auth::id(),
            );
            Customercategory::findOrFail($id)
            ->update($form_data);
    
            return view('Security.Customers.customercategory');
        } else{
            $form_data = array(
                'status' =>  '2',
                'update_by' => Auth::id(),
            );
            Customercategory::findOrFail($id)
            ->update($form_data);
    
            return view('Security.Customers.customercategory');
        }

    }

    public function approve(Request $request){
       
         $id = Request('id');
         $applevel = Request('applevel');
         $current_date_time = Carbon::now()->toDateTimeString();

         if($applevel == 1){
            
            $form_data = array(
                'approve_01' =>  '1',
                'approve_01_time' => $current_date_time,
                'approve_01_by' => Auth::id(),
            );
            Customercategory::findOrFail($id)
            ->update($form_data);

            return response()->json(['success' => 'Customer Category is successfully Approved']);

         }elseif($applevel == 2){
            $form_data = array(
                'approve_02' =>  '1',
                'approve_02_time' => $current_date_time,
                'approve_02_by' => Auth::id(),
            );
            Customercategory::findOrFail($id)
           ->update($form_data);

            return response()->json(['success' => 'Customer Category is successfully Approved']);

         }else{
            $form_data = array(
                'approve_status' =>  '1',
                'approve_03' =>  '1',
                'approve_03_time' => $current_date_time,
                'approve_03_by' => Auth::id(),
            );
            Customercategory::findOrFail($id)
            ->update($form_data);

           return response()->json(['success' => 'Customer Category is successfully Approved']);
          }
        

    }
}
