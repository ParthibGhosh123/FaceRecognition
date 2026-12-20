<?php
namespace App\Http\Controllers;
use App\Models\GrantAuthority;
use App\Models\Leave;
use App\Models\User;
use Illuminate\Http\Request;

class GrantAuthorityController extends Controller
{
    public function index()
    {
        $orgId = auth()->user()->organisation_id;

        $authorities = GrantAuthority::where('organisation_id', $orgId)
            ->with(['user', 'grantedBy'])->latest()->get();

        // Leaves er ID Table er jonno
        $leaves = Leave::where('organisation_id', $orgId)
            ->with('user')->latest()->get();

        // Tomar project e roles() nei, tai direct role column
        $supervisors = User::where('organisation_id', $orgId)->where('role', 'supervisor')->get();
        $students = User::where('organisation_id', $orgId)->where('role', 'student')->get();

        if (auth()->user()->hasRole('supervisor')) {
            return view('supervisor.grant-authority', compact('authorities', 'leaves'));
        }

        return view('organisationadmin.grant-authority', compact('authorities', 'supervisors', 'students', 'leaves'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'authority_type' => 'required',
            'description' => 'nullable',
        ]);

        GrantAuthority::create([
            'organisation_id' => auth()->user()->organisation_id,
            'user_id' => $request->user_id,
            'authority_type' => $request->authority_type,
            'description' => $request->description,
            'granted_by' => auth()->id(),
            'status' => 'active',
        ]);

        return back()->with('success', 'Authority Granted Successfully! Ramesh can now approve leaves for 1 week.');
    }

    public function show($id)
    {
        $auth = GrantAuthority::where('id', $id)
            ->where('organisation_id', auth()->user()->organisation_id)
            ->with(['user', 'grantedBy'])->firstOrFail();
        return view('organisationadmin.grant-authority-show', compact('auth'));
    }

    public function revoke($id)
    {
        $auth = GrantAuthority::where('id', $id)
            ->where('organisation_id', auth()->user()->organisation_id)->firstOrFail();
        $auth->update(['status' => 'revoked']);
        return back()->with('success', 'Authority Revoked!');
    }
}