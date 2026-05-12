<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DocumentRequest;
use App\Models\Incident;
use App\Models\User;
use App\Models\Official;

class AdminController extends Controller
{
    

    public function dashboard()
    {
        $documentRequests = DocumentRequest::where('status', '!=', 'Awaiting Payment')->latest()->get();
        $residents = User::where('role', '!=', 'admin')->latest()->get();
        $incidents = Incident::latest()->get();
        $officials = Official::orderBy('order', 'asc')->get();

        return view('admin.dashboard', compact('documentRequests', 'residents', 'incidents', 'officials'));
    }

  
   public function updateCertificateStatus(Request $request, $id)
{
    $docRequest = DocumentRequest::findOrFail($id);
    $docRequest->status = $request->status; 
    $docRequest->save();

    return back()->with('success', 'Status updated successfully!');
}
    public function resolveIncident($id)
    {
        $incident = Incident::findOrFail($id);
        $incident->status = 'resolved';
        $incident->save();

        return back()->with('success', 'Incident marked as resolved.');
    }

    public function information() { return view('admin.information'); }
    public function officials() { return view('admin.officials'); }
    
    public function residents()
    {
        $residents = User::where('role', '!=', 'admin')->latest()->get();
        return view('admin.residents', compact('residents'));
    }

    public function blotter()
    {
        $incidents = Incident::latest()->get();
        return view('admin.blotter', compact('incidents'));
    }

    public function certificates()
    {
        $documentRequests = DocumentRequest::where('status', '!=', 'Awaiting Payment')->latest()->get();
        return view('admin.certificates', compact('documentRequests'));
    }

    public function reports() { return view('admin.reports'); }
}