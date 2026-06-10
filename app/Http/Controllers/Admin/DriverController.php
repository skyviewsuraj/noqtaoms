<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Driver\StoreDriverRequest;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DriverController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('driver.view'), 403);

        if ($request->ajax() && $request->has('draw')) {
            $query = Driver::withCount('orders')
                ->when($request->search['value'] ?? null, fn($q, $s) =>
                    $q->where(fn($q) => $q->where('name','like',"%$s%")->orWhere('mobile','like',"%$s%")->orWhere('email','like',"%$s%"))
                )
                ->orderByDesc('id');

            $total = $query->count();
            $data  = $query->skip($request->start ?? 0)->take($request->length ?? 10)->get();

            return response()->json([
                'draw'            => intval($request->draw),
                'recordsTotal'    => $total,
                'recordsFiltered' => $total,
                'data'            => $data->map(fn($d) => [
                    'id'          => $d->id,
                    'photo'       => '<img src="' . $d->photo_url . '" width="40" height="40" class="rounded-circle">',
                    'name'        => e($d->name),
                    'mobile'      => e($d->mobile),
                    'gender'      => ucfirst($d->gender),
                    'email'       => e($d->email ?? '-'),
                    'orders'      => $d->orders_count,
                    'status'      => $d->status === 'active'
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>',
                    'created_at'  => $d->created_at->format('d M Y'),
                    'actions'     => $this->renderActions($d),
                ]),
            ]);
        }

        return view('admin.drivers.index');
    }

    public function create()
    {
        abort_unless(auth()->user()->can('driver.create'), 403);
        return view('admin.drivers.create');
    }

    public function store(StoreDriverRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('drivers', 'public');
        }

        Driver::create($data);
        return redirect()->route('admin.drivers.index')->with('success', 'Driver added successfully.');
    }

    public function show(Driver $driver)
    {
        abort_unless(auth()->user()->can('driver.view'), 403);
        $driver->loadCount('orders')->load(['orders' => fn($q) => $q->latest()->limit(5)]);
        return view('admin.drivers.show', compact('driver'));
    }

    public function edit(Driver $driver)
    {
        abort_unless(auth()->user()->can('driver.edit'), 403);
        return view('admin.drivers.edit', compact('driver'));
    }

    public function update(StoreDriverRequest $request, Driver $driver)
    {
        $data = $request->validated();
        $data['updated_by'] = auth()->id();

        if ($request->hasFile('photo')) {
            if ($driver->photo) Storage::disk('public')->delete($driver->photo);
            $data['photo'] = $request->file('photo')->store('drivers', 'public');
        }

        $driver->update($data);
        return redirect()->route('admin.drivers.index')->with('success', 'Driver updated successfully.');
    }

    public function destroy(Driver $driver)
    {
        abort_unless(auth()->user()->can('driver.delete'), 403);
        $driver->delete();
        return response()->json(['message' => 'Driver deleted.']);
    }

    private function renderActions(Driver $driver): string
    {
        $html = '<div class="d-flex gap-1">';
        if (auth()->user()->can('driver.view'))
            $html .= '<a href="' . route('admin.drivers.show', $driver) . '" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>';
        if (auth()->user()->can('driver.edit'))
            $html .= '<a href="' . route('admin.drivers.edit', $driver) . '" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>';
        if (auth()->user()->can('driver.delete'))
            $html .= '<button class="btn btn-sm btn-danger btn-delete" data-url="' . route('admin.drivers.destroy', $driver) . '"><i class="bi bi-trash"></i></button>';
        $html .= '</div>';
        return $html;
    }
}
