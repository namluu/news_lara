<?php
namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Admin;

class AdminController extends Controller
{
    public function index(): View
    {
        $admins = Admin::all();

        return view('backend.admin.index', ['admins' => $admins]);
    }

    public function create(): View
    {
        return view('backend.admin.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->all();
        Admin::create($data);

        return redirect()->route('backend.admin.index')->with('success', 'Admin created successfully.');
    }

    public function edit($id): View
    {
        $admin = Admin::find($id);

        return view('backend.admin.edit', ['admin' => $admin]);
    }

    public function update($id): RedirectResponse
    {
        $admin = Admin::find($id);
        $data = request()->all();
        if (!$data['password']) {
            unset($data['password']);
        }
        $admin->update($data);

        return redirect()->route('backend.admin.index')->with('success', 'Admin updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        $admin = Admin::find($id);
        $admin->delete();

        return redirect()->route('backend.admin.index')->with('success', 'Admin deleted successfully.');
    }
}
