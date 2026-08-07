<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::check()) {

            $employees = Employee::latest()->simplePaginate(5);

            return view('employees.employees', [
                'pageTitle' => 'Employees',
                'employees' => $employees
            ]);
        }

        return redirect()->route('signin');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::check()) {
            return view('employees.add', [
                'pageTitle' => 'Add Employee'
            ]);
        }

        return redirect()->route('signin');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'gender' => 'required|in:Male,Female,Other',
            'start_date' => 'required|date',
            'status' => 'required|in:Active,Inactive,On Leave',
            'phone' => 'nullable|string|max:15',
            'location' => 'nullable|string|max:255',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('profile')) {
            $file = $request->file('profile');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('employees', $filename, 'public');
            $validated['profile'] = 'employees/' . $filename;
        }

        $lastEmployee = Employee::latest('id')->first();

        if ($lastEmployee) {
            $number = (int) substr($lastEmployee->employee_id, 3);
            $validated['employee_id'] = 'EMP' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $validated['employee_id'] = 'EMP001';
        }

        Employee::create($validated);

        return redirect()->route('employees')->with('success', 'Employee added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employees)
    {
        if (Auth::check()) {
            return view('employees.show', [
                'pageTitle' => 'Employee Details',
                'employee' => $employees
            ]);
        }

        return redirect()->route('signin');
    

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employees)
    {
        return view('employees.edit', compact('employees'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employees)
    {
       

        $request->validate([
           'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employees->id,
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'gender' => 'required|in:Male,Female,Other',
            'start_date' => 'required|date',
            'status' => 'required|in:Active,Inactive,On Leave',
            'phone' => 'nullable|string|max:15',
            'location' => 'nullable|string|max:255',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);


            $employees->name = $request->name;
            $employees->email = $request->email;
            $employees->position = $request->position;
            $employees->department = $request->department;
            $employees->salary = $request->salary;
            $employees->gender = $request->gender;
            $employees->start_date = $request->start_date;
            $employees->status = $request->status;
            $employees->phone = $request->phone;
            $employees->location = $request->location;
         

            if ($request->hasFile('profile')) {

                // Delete old image
                if ($employees->profile && Storage::disk('public')->exists($employees->profile)) {
                    Storage::disk('public')->delete($employees->profile);
                }

                // Store new image
                $employees->profile = $request->file('profile')->store('employees', 'public');
            }

            $employees->save();

            return redirect()->route('employees')
                            ->with('success', 'Employee updated successfully.');
            


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employees)
    {
        // Delete profile image if it exists
        if ($employees->profile && Storage::disk('public')->exists($employees->profile)) {
            Storage::disk('public')->delete($employees->profile);
        }

        // Delete employee record
        $employees->delete();

        return redirect()->route('employees')
                        ->with('success', 'Employee deleted successfully.');
    }
}
