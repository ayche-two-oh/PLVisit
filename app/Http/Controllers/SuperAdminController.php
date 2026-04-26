<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\User;
use App\Models\EmergencyRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class SuperAdminController extends Controller
{
    private array $buildingChoices = [
        'Student Center Building',
        'College of Engineering and Information Technology Building',
        'College of Accountancy and Business Administration Building',
        'Education Technology Building',
    ];

    private array $floorChoices = [
        'Ground Floor',
        '2nd Floor',
        '3rd Floor',
        '4th Floor',
        '5th Floor',
        '6th Floor',
    ];

    public function index()
    {
        $admins = User::where('role', 'admin')
            ->where('is_core_admin', 0)
            ->latest()
            ->paginate(7)
            ->withQueryString();

        $allAdmins = User::where('role', 'admin')
            ->where('is_core_admin', 0)
            ->get();

        $offices = Office::orderBy('building')
            ->orderBy('floor_level')
            ->orderBy('office_name')
            ->get();

        $officesByCode = $offices->keyBy('assigned_office');

        $totalAdmins = $allAdmins->count();
        $activeAccounts = $allAdmins->where('visitation_enabled', true)->count();
        $buildingsCovered = $offices->pluck('building')->filter()->unique()->count();

        return view('admin.add-admin', [
            'admins' => $admins,
            'offices' => $offices,
            'officesByCode' => $officesByCode,
            'totalAdmins' => $totalAdmins,
            'activeAccounts' => $activeAccounts,
            'buildingsCovered' => $buildingsCovered,
            'buildingChoices' => $this->buildingChoices,
            'floorChoices' => $this->floorChoices,
        ]);
    }

    public function storeOffice(Request $request)
    {
        $validated = $request->validate([
            'building_mode' => ['required', Rule::in(['existing', 'new'])],
            'building' => ['nullable', 'string', 'max:255'],
            'new_building_name' => ['nullable', 'string', 'max:255'],
            'floor_level' => ['required', 'string', Rule::in($this->floorChoices)],
            'office_name' => ['required', 'string', 'max:255'],
        ], [
            'building_mode.required' => 'Please choose whether to use an existing building or create a new one.',
            'floor_level.required' => 'Please select a floor level.',
            'office_name.required' => 'Please enter the office name.',
        ]);

        $buildingName = $this->resolveBuildingName($request, $validated);

        $officeCode = $this->generateUniqueOfficeCode($validated['office_name']);

        Office::create([
            'building' => $buildingName,
            'floor_level' => $validated['floor_level'],
            'office_name' => trim($validated['office_name']),
            'assigned_office' => $officeCode,
        ]);

        return redirect()
            ->route('admin.superadmin')
            ->with('swal', [
                'icon' => 'success',
                'title' => 'Office created',
                'text' => 'The office was added successfully.',
            ]);
    }

    public function storeAdmin(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],

            'building_mode' => ['required', Rule::in(['existing', 'new'])],
            'building' => ['nullable', 'string', 'max:255'],
            'new_building_name' => ['nullable', 'string', 'max:255'],

            'floor_level' => ['required', 'string', Rule::in($this->floorChoices)],

            'office_mode' => ['required', Rule::in(['existing', 'new'])],
            'existing_office' => ['nullable', 'string', 'exists:offices,assigned_office'],
            'new_office_name' => ['nullable', 'string', 'max:255'],

            'visitation_enabled' => ['nullable', Rule::in(['0', '1'])],
        ], [
            'name.required' => 'Please enter the admin name.',
            'email.required' => 'Please enter the admin email.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already used.',
            'password.required' => 'Please enter the password.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',

            'building_mode.required' => 'Please choose whether to use an existing building or create a new one.',
            'floor_level.required' => 'Please select a floor level.',

            'office_mode.required' => 'Please choose whether to use an existing office or create a new one.',
        ]);

        $buildingName = $this->resolveBuildingName($request, $validated);
        $assignedOfficeCode = $this->resolveAssignedOfficeCode($request, $validated, $buildingName);

        User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
            'is_core_admin' => 0,
            'assigned_office' => $assignedOfficeCode,
            'visitation_enabled' => (int) ($validated['visitation_enabled'] ?? 1),
        ]);

        return redirect()
            ->route('admin.superadmin')
            ->with('swal', [
                'icon' => 'success',
                'title' => 'Admin created',
                'text' => 'The admin account was created successfully.',
            ]);
    }

    public function updateAdmin(Request $request, User $admin)
    {
        if ($admin->is_core_admin || $admin->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $admin->id],
            'visitation_enabled' => ['required', 'in:0,1'],

            'building_mode' => ['required', Rule::in(['existing', 'new'])],
            'building' => ['nullable', 'string', 'max:255'],
            'new_building_name' => ['nullable', 'string', 'max:255'],

            'floor_level' => ['required', 'string', Rule::in($this->floorChoices)],

            'office_mode' => ['required', Rule::in(['existing', 'new'])],
            'existing_office' => ['nullable', 'string', 'exists:offices,assigned_office'],
            'new_office_name' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Please enter the admin name.',
            'email.required' => 'Please enter the admin email.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already used.',

            'building_mode.required' => 'Please choose whether to use an existing building or create a new one.',
            'floor_level.required' => 'Please select a floor level.',

            'office_mode.required' => 'Please choose whether to use an existing office or create a new one.',
        ]);

        $buildingName = $this->resolveBuildingName($request, $validated);
        $assignedOfficeCode = $this->resolveAssignedOfficeCode($request, $validated, $buildingName);

        $admin->update([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'assigned_office' => $assignedOfficeCode,
            'visitation_enabled' => (int) $validated['visitation_enabled'],
        ]);

        return redirect()
            ->route('admin.superadmin')
            ->with('swal', [
                'icon' => 'success',
                'title' => 'Admin updated',
                'text' => 'The admin account was updated successfully.',
            ]);
    }

    public function deleteAdmin(User $admin)
    {
        if ($admin->is_core_admin || $admin->role !== 'admin') {
            abort(403);
        }

        $admin->delete();

        return redirect()
            ->route('admin.superadmin')
            ->with('swal', [
                'icon' => 'success',
                'title' => 'Admin deleted',
                'text' => 'The admin account was deleted successfully.',
            ]);
    }

    private function resolveBuildingName(Request $request, array $validated): string
    {
        $buildingMode = $validated['building_mode'] ?? 'existing';

        if ($buildingMode === 'new') {
            $newBuildingName = trim((string) $request->input('new_building_name'));

            if ($newBuildingName === '') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'new_building_name' => 'Please enter the new building name.',
                ]);
            }

            return $newBuildingName;
        }

        $existingBuilding = trim((string) ($validated['building'] ?? ''));

        if ($existingBuilding === '') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'building' => 'Please select an existing building.',
            ]);
        }

        return $existingBuilding;
    }

    private function resolveAssignedOfficeCode(Request $request, array $validated, string $buildingName): string
    {
        if ($validated['office_mode'] === 'existing') {
            $existingOfficeCode = trim((string) ($validated['existing_office'] ?? ''));

            if ($existingOfficeCode === '') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'existing_office' => 'Please select an existing office.',
                ]);
            }

            $office = Office::where('assigned_office', $existingOfficeCode)->first();

            if (!$office) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'existing_office' => 'Selected office does not exist.',
                ]);
            }

            if (
                $office->building !== $buildingName ||
                $office->floor_level !== $validated['floor_level']
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'existing_office' => 'Selected office does not match the chosen building and floor.',
                ]);
            }

            return $office->assigned_office;
        }

        $newOfficeName = trim((string) ($validated['new_office_name'] ?? ''));

        if ($newOfficeName === '') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'new_office_name' => 'Please enter the new office name.',
            ]);
        }

        $existingOffice = Office::where('building', $buildingName)
            ->where('floor_level', $validated['floor_level'])
            ->where('office_name', $newOfficeName)
            ->first();

        if ($existingOffice) {
            return $existingOffice->assigned_office;
        }

        $newCode = $this->generateUniqueOfficeCode($newOfficeName);

        $newOffice = Office::create([
            'building' => $buildingName,
            'floor_level' => $validated['floor_level'],
            'office_name' => $newOfficeName,
            'assigned_office' => $newCode,
        ]);

        return $newOffice->assigned_office;
    }

    private function generateUniqueOfficeCode(string $officeName): string
    {
        $base = Str::slug($officeName, '_');
        $code = $base;
        $counter = 1;

        while (Office::where('assigned_office', $code)->exists()) {
            $code = $base . '_' . $counter;
            $counter++;
        }

        return $code;
    }

    // EMERGENCY ROUTES MANAGEMENT
    public function indexEmergencyRoutes()
    {
        $routes = EmergencyRoute::orderBy('building')
            ->orderByRaw("
                CASE floor
                    WHEN 'Ground' THEN 1
                    WHEN '1st' THEN 2
                    WHEN '2nd' THEN 3
                    WHEN '3rd' THEN 4
                    WHEN '4th' THEN 5
                    WHEN '5th' THEN 6
                    WHEN '6th' THEN 7
                    ELSE 99
                END
            ")
            ->paginate(10)
            ->withQueryString();

        $allRoutes = EmergencyRoute::orderBy('building')
            ->orderByRaw("
                CASE floor
                    WHEN 'Ground' THEN 1
                    WHEN '1st' THEN 2
                    WHEN '2nd' THEN 3
                    WHEN '3rd' THEN 4
                    WHEN '4th' THEN 5
                    WHEN '5th' THEN 6
                    WHEN '6th' THEN 7
                    ELSE 99
                END
            ")
            ->get();

        $totalRoutes = $allRoutes->count();
        $buildingsCovered = $allRoutes->pluck('building')->filter()->unique()->count();
        $floorsMapped = $allRoutes->pluck('floor')->filter()->unique()->count();

        $existingBuildings = $allRoutes->pluck('building')->filter()->unique()->values();
        $existingFloors = $allRoutes->pluck('floor')->filter()->unique()->values();

        $defaultFloors = collect(['Ground', '1st', '2nd', '3rd', '4th', '5th', '6th']);

        return view('admin.edit-emergency-routes', compact(
            'routes',
            'totalRoutes',
            'buildingsCovered',
            'floorsMapped',
            'existingBuildings',
            'existingFloors',
            'defaultFloors'
        ));
    }

    public function storeEmergencyRoute(Request $request)
    {
        $validated = $request->validate([
            'building_mode' => ['required', Rule::in(['existing', 'new'])],
            'building' => ['nullable', 'string', 'max:255'],
            'new_building' => ['nullable', 'string', 'max:255'],

            'floor_mode' => ['required', Rule::in(['existing', 'new'])],
            'floor' => ['nullable', 'string', 'max:50'],
            'new_floor' => ['nullable', 'string', 'max:50'],

            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $building = $validated['building_mode'] === 'new'
            ? trim((string) $request->input('new_building'))
            : trim((string) $request->input('building'));

        $floor = $validated['floor_mode'] === 'new'
            ? trim((string) $request->input('new_floor'))
            : trim((string) $request->input('floor'));

        if ($building === '') {
            return back()->withInput()->with('swal', [
                'icon' => 'error',
                'title' => 'Missing building',
                'text' => 'Please select or enter a building.',
            ]);
        }

        if ($floor === '') {
            return back()->withInput()->with('swal', [
                'icon' => 'error',
                'title' => 'Missing floor',
                'text' => 'Please select or enter a floor.',
            ]);
        }

        $duplicate = EmergencyRoute::where('building', $building)
            ->where('floor', $floor)
            ->exists();

        if ($duplicate) {
            return back()->withInput()->with('swal', [
                'icon' => 'error',
                'title' => 'Duplicate route',
                'text' => 'This building and floor combination already exists.',
            ]);
        }

        $imagePath = $request->file('image')->store('emergency-routes', 'public');

        EmergencyRoute::create([
            'building' => $building,
            'floor' => $floor,
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('superadmin.emergency')
            ->with('swal', [
                'icon' => 'success',
                'title' => 'Route added',
                'text' => 'Emergency route was added successfully.',
            ]);
    }

    public function updateEmergencyRoute(Request $request, EmergencyRoute $emergencyRoute)
    {
        $validated = $request->validate([
            'building_mode' => ['required', Rule::in(['existing', 'new'])],
            'building' => ['nullable', 'string', 'max:255'],
            'new_building' => ['nullable', 'string', 'max:255'],

            'floor_mode' => ['required', Rule::in(['existing', 'new'])],
            'floor' => ['nullable', 'string', 'max:50'],
            'new_floor' => ['nullable', 'string', 'max:50'],

            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $building = $validated['building_mode'] === 'new'
            ? trim((string) $request->input('new_building'))
            : trim((string) $request->input('building'));

        $floor = $validated['floor_mode'] === 'new'
            ? trim((string) $request->input('new_floor'))
            : trim((string) $request->input('floor'));

        if ($building === '') {
            return back()->withInput()->with('swal', [
                'icon' => 'error',
                'title' => 'Missing building',
                'text' => 'Please select or enter a building.',
            ]);
        }

        if ($floor === '') {
            return back()->withInput()->with('swal', [
                'icon' => 'error',
                'title' => 'Missing floor',
                'text' => 'Please select or enter a floor.',
            ]);
        }

        $duplicate = EmergencyRoute::where('building', $building)
            ->where('floor', $floor)
            ->where('id', '!=', $emergencyRoute->id)
            ->exists();

        if ($duplicate) {
            return back()->withInput()->with('swal', [
                'icon' => 'error',
                'title' => 'Duplicate route',
                'text' => 'This building and floor combination already exists.',
            ]);
        }

        $data = [
            'building' => $building,
            'floor' => $floor,
        ];

        if ($request->hasFile('image')) {
            if ($emergencyRoute->image && Storage::disk('public')->exists($emergencyRoute->image)) {
                Storage::disk('public')->delete($emergencyRoute->image);
            }

            $data['image'] = $request->file('image')->store('emergency-routes', 'public');
        }

        $emergencyRoute->update($data);

        return redirect()
            ->route('superadmin.emergency')
            ->with('swal', [
                'icon' => 'success',
                'title' => 'Route updated',
                'text' => 'Emergency route was updated successfully.',
            ]);
    }

    public function deleteEmergencyRoute(EmergencyRoute $emergencyRoute)
    {
        if ($emergencyRoute->image && Storage::disk('public')->exists($emergencyRoute->image)) {
            Storage::disk('public')->delete($emergencyRoute->image);
        }

        $emergencyRoute->delete();

        return redirect()
            ->route('superadmin.emergency')
            ->with('swal', [
                'icon' => 'success',
                'title' => 'Route deleted',
                'text' => 'Emergency route was deleted successfully.',
            ]);
    }
}