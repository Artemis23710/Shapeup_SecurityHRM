<?php

namespace App\Http\Controllers\Settings;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Auth;

class GeneralsettingController extends Controller
{
     const SETTINGS_PASSWORD = 'shapeuphrm2026@'; 
     const UNLOCK_MINUTES = 5;

     public function index()
    {
        $user = Auth::user();
        $permission = $user->can('Admin-Settings-list');
        if (!$permission) {
            return response()->json(['error' => 'UnAuthorized'], 401);
        }

         $unlockedAt = session('settings_unlocked_at');

        if (!$unlockedAt || (time() - $unlockedAt) > (self::UNLOCK_MINUTES * 60)) {
            session()->forget('settings_unlocked_at');
            return view('Settings.Password_Gate');
        }

        return view('Settings.General_Setting');
    }

      public function store(Request $request)
    {
        $user = Auth::user();
        $permission = $user->can('Admin-Settings-list');
        if (!$permission) {
            return response()->json(['error' => 'UnAuthorized'], 401);
        }

        $current_date_time = Carbon::now()->toDateTimeString();

        $this->validate($request, [
            'leave_config' => 'required',
            'salary_adj' => 'required',
            'audit_att' => 'required',
            'company' => 'required',
            'location' => 'nullable',
        ]);

        $keyListCount = DB::table('hrm_general_settings_key_list')->count();

        if ($keyListCount == 0) {
            // Table is empty - build array of keys to insert
            $keys = [
                ['config_key' => 'LEAVE', 'created_at' => $current_date_time, 'updated_at' =>$current_date_time],
                ['config_key' => 'SAL_ADJ', 'created_at' => $current_date_time, 'updated_at' => $current_date_time],
                ['config_key' => 'AUDIT_ATT', 'created_at' => $current_date_time, 'updated_at' => $current_date_time],
            ];
            DB::table('hrm_general_settings_key_list')->insert($keys);
        }

             // Leave settings apply
            $this->saveGeneralSetting('LEAVE', $request->leave_config, $request->company, $request->location, $current_date_time);

            // Salary adjustment settings apply
            $this->saveGeneralSetting('SAL_ADJ', $request->salary_adj, $request->company, $request->location, $current_date_time);

            // Audit attendance settings apply
            $this->saveGeneralSetting('AUDIT_ATT', $request->audit_att, $request->company, $request->location, $current_date_time);


        return response()->json(['success' => 'Settings saved successfully']);
    }

    private function saveGeneralSetting($configKey, $configValue, $companyId, $branchId, $currentDateTime)
    {
        // Get or insert the key_id
        $key = DB::table('hrm_general_settings_key_list')
            ->where('config_key', $configKey)
            ->first();

        if (!$key) {
            $keyId = DB::table('hrm_general_settings_key_list')->insertGetId([
                'config_key' => $configKey,
                'created_at' => $currentDateTime,
                'updated_at' => $currentDateTime,
            ]);
        } else {
            $keyId = $key->id;
        }

        // Check if a setting already exists for this key + company + branch
        $existingSetting = DB::table('hrm_general_settings')
            ->where('key_id', $keyId)
            ->where('company_id', $companyId)
            ->where('branch_id', $branchId)
            ->first();

        if ($existingSetting) {
            // Update existing record
            DB::table('hrm_general_settings')
                ->where('id', $existingSetting->id)
                ->update([
                    'config_value' => $configValue,
                    'status' => 1,
                    'updated_by' => Auth::id(),
                    'updated_at' => $currentDateTime,
                ]);
        } else {
            // Insert new record
            DB::table('hrm_general_settings')->insert([
                'key_id' => $keyId,
                'config_value' => $configValue,
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'status' => 1,
                'created_by' => Auth::id(),
                'created_at' => $currentDateTime,
                'updated_at' => $currentDateTime,
            ]);
        }
    }

    public function getSettings(Request $request)
    {
        $user = Auth::user();
        if (!$user->can('Admin-Settings-list')) {
            return response()->json(['error' => 'UnAuthorized'], 401);
        }

        $companyId = $request->company;
        $branchId  = $request->location;

        $settings = [];

        if ($companyId) {
            $query = DB::table('hrm_general_settings as gs')
                ->join('hrm_general_settings_key_list as k', 'k.id', '=', 'gs.key_id')
                ->where('gs.company_id', $companyId)
                ->where('gs.status', 1)
                ->select('k.config_key', 'gs.config_value');

            foreach ($query->get() as $row) {
                $settings[$row->config_key] = $row->config_value;
            }
        }

        return response()->json(['settings' => $settings]);
    }

    public function verify(Request $request)
    {
        $user = Auth::user();
        if (!$user->can('Admin-Settings-list')) {
            return response()->json(['error' => 'UnAuthorized'], 401);
        }

        $input = (string) $request->input('password');

        if (hash_equals(self::SETTINGS_PASSWORD, $input)) {
            // unlock wela inna time eka save karanawa
            session(['settings_unlocked_at' => time()]);
            return redirect()->route('settings');
        }

        return redirect()->route('home')
            ->with('error', 'Incorrect settings password.');
    }
}
