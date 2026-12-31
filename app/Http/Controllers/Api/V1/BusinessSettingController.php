<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\BusinessSettingResource;
use App\Modules\BusinessSetting\Models\BusinessSetting;
use Illuminate\Http\Request;

class BusinessSettingController extends PublicContentController
{
    public function index(Request $request)
    {
        $query = BusinessSetting::query()
            ->orderByDesc('id')
            ->where('status', 1);
        
        return $this->collection($request, $query, BusinessSettingResource::class);
    }

    public function show(string $ulid)
    {
        $setting = BusinessSetting::query()
            ->where('ulid', $ulid)
            ->where('status', 1)
            ->firstOrFail();

        return $this->item($setting, BusinessSettingResource::class);
    }
}
