<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function index(Request $request, string $locale = 'en')
    {
        $services = Service::active()->get();
        return view('pages.contact', compact('services', 'locale'));
    }

    public function submit(Request $request, string $locale = 'en')
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:150',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:5000',
            'attachment' => 'nullable|file|mimes:pdf,dwg,dxf,step,jpg,png,zip|max:10240', // 10MB
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $filePath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $filePath = $file->storeAs('attachments', $filename, 'public');
        }

        $message = ContactMessage::create([
            'type' => $request->input('type', 'contact'),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'company' => $request->input('company'),
            'subject' => $request->input('subject'),
            'message' => $request->input('message'),
            'service_id' => $request->input('service_id'),
            'attachment' => $filePath,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status' => 'new',
        ]);

        $successMsg = ui_trans('form_success_msg', 'Your enquiry has been received successfully. We will contact you shortly.');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'id' => $message->id,
            ]);
        }

        return back()->with('success', $successMsg);
    }
}
