<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Settings\CompanyMobileAppConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MobilesettingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $permission = $user->can('Admin-Settings-list');
        if (!$permission) {
            return response()->json(['error' => 'UnAuthorized'], 401);
        }

        $roles = DB::table('roles')->select('id', 'name')->get();

        // Menu titles - already existing menu config eken distinct widiyata load karanawa
        $menus = CompanyMobileAppConfig::select('menu_title')
            ->whereNotNull('menu_title')
            ->distinct()
            ->orderBy('menu_title')
            ->pluck('menu_title');

        return view('Settings.mobile_Setting', compact('roles', 'menus'));
    }

    // DataTable data - filtered by company, role name join karala
    public function list(Request $request)
    {
        $companyId = $request->get('company');

        $config = CompanyMobileAppConfig::leftJoin('roles', 'roles.id', '=', 'company_mobile_app_config.role_id')
            ->when($companyId, function ($q) use ($companyId) {
                return $q->where('company_mobile_app_config.company_id', $companyId);
            })
            ->select('company_mobile_app_config.*', 'roles.name as role_name')
            ->orderBy('company_mobile_app_config.id', 'desc')
            ->get();

        return response()->json(['data' => $config]);
    }
    // Add new record
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_id' => 'required|integer',
            'role_id'    => 'required|integer',
            'menu_title' => 'required|string|max:191',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        CompanyMobileAppConfig::create([
            'company_id'        => $request->company_id,
            'role_id'           => $request->role_id,
            'menu_title'        => $request->menu_title,
            'permission_status' => 1,
        ]);

        return response()->json(['success' => 'Record Added Successfully']);
    }

    // Fetch single record for edit modal
    public function edit($id)
    {
        $result = CompanyMobileAppConfig::find($id);

        return response()->json(['result' => $result]);
    }

    // Update existing record
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hidden_id'  => 'required|integer',
            'role_id'    => 'required|integer',
            'menu_title' => 'required|string|max:191',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        $record = CompanyMobileAppConfig::find($request->hidden_id);

        if (!$record) {
            return response()->json(['errors' => ['Record not found']]);
        }

        $record->role_id    = $request->role_id;
        $record->menu_title = $request->menu_title;
        $record->save();

        return response()->json(['success' => 'Record Updated Successfully']);
    }

    // Status change (Active <-> Inactive)
    public function statusChange($id)
    {
        $record = CompanyMobileAppConfig::find($id);

        if (!$record) {
            return response()->json(['errors' => ['Record not found']]);
        }

        $record->permission_status = $record->permission_status == 1 ? 2 : 1;
        $record->save();

        return response()->json(['success' => 'Status Changed Successfully']);
    }
}