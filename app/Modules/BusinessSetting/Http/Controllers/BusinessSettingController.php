<?php

namespace App\Modules\BusinessSetting\Http\Controllers;

use App\Http\Controllers\BackOffice\BaseModuleController;
use App\Modules\BusinessSetting\Http\Requests\BusinessSettingRequest;
use App\Modules\BusinessSetting\Models\BusinessSetting;
use App\Modules\BusinessSetting\Repositories\Contracts\BusinessSettingContract;
use Exception;
use Illuminate\Support\Facades\DB;

class BusinessSettingController extends BaseModuleController
{
    public function __construct(
        protected BusinessSettingContract $businessSettingRepo
    ){
        // Initialize common module variables automatically
        $this->autoInit();
    }

    public function index()
    {
        $businessSettings = $this->businessSettingRepo->getAll()
            ->orderBy('category')
            ->orderBy('key')
            ->get();

        $settingsByCategory = $businessSettings->groupBy(fn ($setting) => $setting->category ?: 'General');
        $total_count = $businessSettings->count();

        return view(strtolower($this->pathInitialize.'.index'), $this->viewWithVars(get_defined_vars()));
    }

    public function edit(BusinessSetting $business)
    {
        $model = $this->businessSettingRepo->showModel($business);
        return (string) view($this->pathInitialize.'.edit_content', get_defined_vars());
    }

    public function update(BusinessSettingRequest $request, BusinessSetting $businessSetting)
    {
        try {
            DB::transaction(function () use ($request, $businessSetting) {
                $payload = $request->validated();
                $payload['status'] = $request->boolean('status');
                $this->businessSettingRepo->updateModel($businessSetting, $payload);
            });

            return redirect()
                ->route($this->routePrefix.'.index')
                ->with('success', $businessSetting->key.' updated successfully.');
        } catch (Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(BusinessSetting $business)
    {
        $model = $this->businessSettingRepo->showModel($business);
        return (string) view($this->pathInitialize.'.show_content', get_defined_vars());
    }
}
