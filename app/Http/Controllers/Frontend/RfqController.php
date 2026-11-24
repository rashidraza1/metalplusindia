<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RfqController extends Controller
{
    public function index(Request $request, string $locale = 'en')
    {
        $services = Service::active()->with('category')->get();
        $categories = ServiceCategory::active()->get();
        $selectedService = $request->query('service');

        return view('pages.rfq', compact('services', 'categories', 'selectedService', 'locale'));
    }

    public function submit(Request $request, string $locale = 'en')
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:50',
            'company' => 'nullable|string|max:150',
            'service_id' => 'nullable|exists:services,id',
            'requirements' => 'required|string|max:5000',
            'attachment' => 'nullable|file|mimes:pdf,dwg,dxf,step,jpg,png,zip|max:10240',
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
            $filePath = $file->storeAs('rfq_attachments', $filename, 'public');
        }

        $rfq = ContactMessage::create([
            'type' => 'rfq',
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'company' => $request->input('company'),
            'subject' => 'RFQ for: ' . ($request->input('service_name') ?? 'General Engineering'),
            'message' => $request->input('requirements'),
            'service_id' => $request->input('service_id'),
            'attachment' => $filePath,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status' => 'new',
        ]);

        $successMsg = ui_trans('form_success_msg', 'Your Technical RFQ has been submitted. Our engineering desk will review and contact you within 2-4 business hours.');

        // Build WhatsApp redirect link if user requested
        $whatsappNumber = setting('whatsapp', '+919302455550');
        $whatsappMsg = urlencode("New RFQ Submitted by {$rfq->name} ({$rfq->phone}): " . substr($rfq->message, 0, 150));
        $whatsappUrl = "https://wa.me/" . preg_replace('/[^0-9]/', '', $whatsappNumber) . "?text=" . $whatsappMsg;

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'id' => $rfq->id,
                'whatsapp_url' => $whatsappUrl,
            ]);
        }

        return back()->with('success', $successMsg);
    }
}
