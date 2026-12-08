<?php

namespace App\Http\Controllers\Security_Module\Master;

use App\Http\Controllers\Controller;
use App\Security_module\Customer;
use App\Security_module\customercontact;
use App\Security_module\Subregion;
use App\Security_module\Customercategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Facades\Datatables;
use Illuminate\Support\Facades\Gate;

class Customercontroller extends Controller
{
    public function index()
    {
        $permission = Auth::user()->can('customer-list');
        if (!$permission) {
            abort(403);
        }

        $subregions = Subregion::orderBy('id', 'asc')
        ->whereIn('subregions.status', [1, 2])
        ->where('subregions.approve_status', 1)
        ->get();

        $category = Customercategory::orderBy('id', 'asc')
        ->whereIn('customercategories.status', [1, 2])
        ->where('customercategories.approve_status', 1)
        ->get();

        return view('Security.Customers.customer' , compact('subregions' ,'category'));
    }

    public function insert(Request $request){

         $permission = Auth::user()->can('customer-create');
        if (!$permission) {
            abort(403);
        }
       

        $customer = new Customer();
        $customer->name = $request->input('cusname');
        $customer->address1 = $request->input('line_1');
        $customer->address2 = $request->input('line_2');
        $customer->city = $request->input('line_3');
        $customer->subregion_id = $request->input('subregion_id');
        $customer->category_id = $request->input('category_id');
        $customer->approve_01 = '0';
        $customer->approve_02 = '0';
        $customer->approve_03 = '0';
        $customer->status = '1';
        $customer->create_by = Auth::id();
        $customer->update_by = '0';
        $customer->save();
        return response()->json(['success' => 'Customer is successfully Inserted']);
    }


    public function edit(Request $request){
       
      $permission = Auth::user()->can('customer-edit');
        if (!$permission) {
            abort(403);
        }

        $id = Request('id');
        if (request()->ajax()){
        $data = DB::table('customers')
        ->select('customers.*')
        ->where('customers.id', $id)
        ->get(); 
        return response() ->json(['result'=> $data[0]]);
    }
    }




    public function update(Request $request){
      
         $permission = Auth::user()->can('customer-edit');
        if (!$permission) {
            abort(403);
        }
      
        $current_date_time = Carbon::now()->toDateTimeString();

        $id =  $request->hidden_id ;
        $form_data = array(
                'name' => $request->cusname,
                'address1' => $request->line_1,
                'address2' => $request->line_2,
                'city' => $request->line_3,
                'subregion_id' => $request->subregion_id,
                'category_id' => $request->category_id,
                'approve_status' =>  '0',
                'approve_01' =>  '0',
                'approve_02' =>  '0',
                'approve_03' =>  '0',
                'update_by' => Auth::id(),
                'updated_at' => $current_date_time,
            );

            Customer::findOrFail($id)
        ->update($form_data);
        
        return response()->json(['success' => 'Customer is Successfully Updated']);
    }




    public function delete(Request $request){

     $permission = Auth::user()->can('customer-delete');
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
        Customer::findOrFail($id)
        ->update($form_data);

        return response()->json(['success' => 'Customer is successfully Deleted']);

    }

    public function status($id,$statusid){
      
       $permission = Auth::user()->can('customer-status');
        if (!$permission) {
            abort(403);
        }

        if($statusid == 1){
            $form_data = array(
                'status' =>  '1',
                'update_by' => Auth::id(),
            );
            Customer::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('customers');
        } else{
            $form_data = array(
                'status' =>  '2',
                'update_by' => Auth::id(),
            );
            Customer::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('customers');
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
            Customer::findOrFail($id)
            ->update($form_data);

            // approve contact details
            customercontact::where('customer_id', $id)
            ->update([
                'approve_01' =>  '1',
                'approve_01_time' => $current_date_time,
                'approve_01_by' => Auth::id(),
            ]);

            return response()->json(['success' => 'Customer is successfully Approved']);

         }elseif($applevel == 2){
            $form_data = array(
                'approve_02' =>  '1',
                'approve_02_time' => $current_date_time,
                'approve_02_by' => Auth::id(),
            );
            Customer::findOrFail($id)
           ->update($form_data);

              // approve contact details
              customercontact::where('customer_id', $id)
              ->update([
                'approve_02' =>  '1',
                'approve_02_time' => $current_date_time,
                'approve_02_by' => Auth::id(),
              ]);
  
            return response()->json(['success' => 'Customer is successfully Approved']);

         }else{
            $form_data = array(
                'approve_status' =>  '1',
                'approve_03' =>  '1',
                'approve_03_time' => $current_date_time,
                'approve_03_by' => Auth::id(),
            );
            Customer::findOrFail($id)
            ->update($form_data);

               // approve contact details
               customercontact::where('customer_id', $id)
               ->update([
                'approve_status' =>  '1',
                'approve_03' =>  '1',
                'approve_03_time' => $current_date_time,
                'approve_03_by' => Auth::id(),
               ]);
   
           return response()->json(['success' => 'Customer is successfully Approved']);
          }


     }

}
