<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller {
    public function index(){
        $setting = Setting::first();
        $title = 'All Settings | ' . setting()->site_name;
        return view('Backend.Pages.Settings-View', compact('setting', 'title'));
    }

    public function update(SettingRequest $request){
        try{
            DB::beginTransaction();
            $validatedData = $request->validated();

            $setting = Setting::first();

            if($logoName = $this->handleFileUpload($request, 'logo', $setting?->logo)) {
                $validatedData['logo'] = $logoName;
            }

            if($faviconName = $this->handleFileUpload($request, 'favicon', $setting?->favicon)) {
                $validatedData['favicon'] = $faviconName;
            }

            Setting::updateOrCreate(
                ['id' => 1],
                $validatedData
            );

            DB::commit();

            return redirect()->route('admin.settings.index')->with('success', 'Settings saved successfully.');

        }
        catch(\Exception $e){
            DB::rollBack();
            Log::error('Setting update failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    private function handleFileUpload($request, $field, $oldFile){
        if($request->hasFile($field)) {

            if ($oldFile && Storage::disk('public')->exists('branding/' . $oldFile)) {
                Storage::disk('public')->delete('branding/' . $oldFile);
            }

            $file = $request->file($field);
            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('branding', $fileName, 'public');
            return $fileName;
        }
        return null;
    }
}
