<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::latest()->paginate(10);

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        Department::create($this->validateDepartment($request));

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department created successfully!');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $department->update($this->validateDepartment($request, $department->id));

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department updated successfully!');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->exists()) {
            return redirect()
                ->route('departments.index')
                ->with('error', 'Cannot delete a department that has employees.');
        }

        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department deleted successfully!');
    }

    private function validateDepartment(Request $request, ?int $departmentId = null): array
    {
        $nameRule = 'required|string|max:255|unique:departments,name';
        if ($departmentId !== null) {
            $nameRule .= ',' . $departmentId;
        }

        return $request->validate([
            'name' => $nameRule,
            'description' => 'nullable|string|max:1000',
        ]);
    }
}
