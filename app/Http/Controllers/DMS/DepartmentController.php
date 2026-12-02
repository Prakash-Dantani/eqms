<?php

namespace App\Http\Controllers\DMS;

use App\Http\Controllers\Controller;
use App\Http\Requests\DMS\DepartmentRequest;
use App\Services\DMS\DepartmentService;

class DepartmentController extends Controller
{
    protected DepartmentService $service;

    public function __construct(DepartmentService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $departments = $this->service->getAll();

        return view('dms.department.index', compact('departments'));
    }

    public function create()
    {
        return view('dms.department.create');
    }

    public function store(DepartmentRequest $request)
    {
        $this->service->store($request);

        return redirect()
            ->route('department.index')
            ->with('success', 'Department created successfully.');
    }

    public function edit($id)
    {
        $department = $this->service->find($id);

        return view('dms.department.edit', compact('department'));
    }

    public function update(DepartmentRequest $request, $id)
    {
        $this->service->update($request, $id);

        return redirect()
            ->route('department.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy($id)
    {
        $this->service->destroy($id);

        return redirect()
            ->route('department.index')
            ->with('success', 'Department deleted successfully.');
    }
}
