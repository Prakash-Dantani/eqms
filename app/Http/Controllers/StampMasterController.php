<?php

namespace App\Http\Controllers;

use App\Models\StampMaster;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class StampMasterController extends Controller
{
    /**
     * Display Stamp Master listing.
     */
    public function index()
    {
        $stamps = StampMaster::with('department')
            ->orderByDesc('stamp_id')
            ->get();

        return view('dms.stamps.index', compact('stamps'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $departments = Department::where('status', 1)
            ->orderBy('department_name')
            ->get();

        return view('dms.stamps.create', compact('departments'));
    }

    /**
     * Store new stamp.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'stamp_name'    => 'required|string|max:150',
            'department_id' => 'required|exists:departments,id',
            'stamp_image'   => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'is_active'     => 'required|boolean',
        ]);

        $image = $request->file('stamp_image');

        $base64Image = 'data:' . $image->getMimeType() . ';base64,' .
            base64_encode(file_get_contents($image->getRealPath()));

        StampMaster::create([
            'stamp_name'    => $validated['stamp_name'],
            'department_id' => $validated['department_id'],
            'stamp_image'   => $base64Image,
            'is_active'     => $validated['is_active'],
            'owner_id'      => Auth::id(),
        ]);

        return redirect()
            ->route('stamps.index')
            ->with('success', 'Stamp created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        $stamp = StampMaster::findOrFail($id);

        $departments = Department::where('status', 1)
            ->orderBy('department_name')
            ->get();

        return view('dms.stamps.edit', compact('stamp', 'departments'));
    }

    /**
     * Update existing stamp.
     */
    public function update(Request $request, $id)
    {
        $stamp = StampMaster::findOrFail($id);

        $validated = $request->validate([
            'stamp_name'    => 'required|string|max:150',
            'department_id' => 'required|exists:departments,id',
            'stamp_image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_active'     => 'required|boolean',
        ]);

        $data = [
            'stamp_name'    => $validated['stamp_name'],
            'department_id' => $validated['department_id'],
            'is_active'     => $validated['is_active'],
        ];

        if ($request->hasFile('stamp_image')) {
            $image = $request->file('stamp_image');

            $data['stamp_image'] = 'data:' . $image->getMimeType() . ';base64,' .
                base64_encode(file_get_contents($image->getRealPath()));
        }

        $stamp->update($data);

        return redirect()
            ->route('stamps.index')
            ->with('success', 'Stamp updated successfully.');
    }

    /**
     * Delete stamp.
     */
    public function destroy($id)
    {
        $stamp = StampMaster::findOrFail($id);

        $stamp->delete();

        return redirect()
            ->route('stamps.index')
            ->with('success', 'Stamp deleted successfully.');
    }
}
