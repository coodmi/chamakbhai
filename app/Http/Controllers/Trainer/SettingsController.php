<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Exception;

class SettingsController extends Controller
{
    public function index()
    {
        $trainer = Auth::guard('trainer')->user();
        return view('frontend.userPanel.trainer.settings.index', compact('trainer'));
    }
    
    public function update(Request $request)
    {
        $trainer = Auth::guard('trainer')->user();
        
        $request->validate([
            'notification_email' => 'boolean',
            'notification_assignment' => 'boolean',
            'notification_enrollment' => 'boolean',
            'notification_message' => 'boolean',
            'timezone' => 'nullable|string|max:50',
            'language' => 'nullable|string|max:10',
        ]);
        
        try {
            $trainer->update([
                'notification_email' => $request->has('notification_email'),
                'notification_assignment' => $request->has('notification_assignment'),
                'notification_enrollment' => $request->has('notification_enrollment'),
                'notification_message' => $request->has('notification_message'),
                'timezone' => $request->timezone,
                'language' => $request->language,
            ]);
            
            return redirect()->route('trainer.settings.index')
                ->with('success', 'Settings updated successfully.');
                
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating settings: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function updatePassword(Request $request)
    {
        $trainer = Auth::guard('trainer')->user();
        
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);
        
        // Check if current password is correct
        if (!Hash::check($request->current_password, $trainer->password)) {
            return redirect()->back()
                ->with('error', 'Current password is incorrect.')
                ->withInput();
        }
        
        try {
            $trainer->update([
                'password' => Hash::make($request->new_password),
            ]);
            
            return redirect()->route('trainer.settings.index')
                ->with('success', 'Password updated successfully.');
                
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating password: ' . $e->getMessage());
        }
    }
}
