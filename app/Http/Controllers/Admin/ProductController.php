<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('product.view'), 403);

        if ($request->ajax() && $request->has('draw')) {
            $query = Product::with('category')
                ->when($request->search['value'] ?? null, fn($q, $s) =>
                    $q->where(fn($q) => $q->where('name','like',"%$s%")->orWhere('code','like',"%$s%"))
                )
                ->when($request->status, fn($q, $s) => $q->where('status', $s))
                ->when($request->category_id, fn($q, $c) => $q->where('category_id', $c))
                ->orderByDesc('id');

            $total = $query->count();
            $data  = $query->skip($request->start ?? 0)->take($request->length ?? 10)->get();

            return response()->json([
                'draw'            => intval($request->draw),
                'recordsTotal'    => $total,
                'recordsFiltered' => $total,
                'data'            => $data->map(fn($p) => [
                    'id'          => $p->id,
                    'image'       => '<img src="' . $p->image_url . '" width="50" height="50" class="rounded object-fit-cover">',
                    'name'        => e($p->name),
                    'code'        => '<code>' . e($p->code) . '</code>',
                    'category'    => e($p->category?->name ?? '-'),
                    'price'       => '₹' . number_format($p->price, 2),
                    'status'      => $p->status === 'active'
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>',
                    'actions'     => $this->renderActions($p),
                ]),
            ]);
        }

        $categories = ProductCategory::where('status', 'active')->orderBy('name')->get();
        return view('admin.products.index', compact('categories'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can('product.create'), 403);
        $categories = ProductCategory::where('status', 'active')->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        abort_unless(auth()->user()->can('product.view'), 403);
        $product->load('category');
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        abort_unless(auth()->user()->can('product.edit'), 403);
        $categories = ProductCategory::where('status', 'active')->orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(StoreProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['updated_by'] = auth()->id();

        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        abort_unless(auth()->user()->can('product.delete'), 403);
        $product->delete();
        return response()->json(['message' => 'Product deleted.']);
    }

    public function search(Request $request)
    {
        $products = Product::active()
            ->when($request->q, fn($q, $s) => $q->where('name','like',"%$s%")->orWhere('code','like',"%$s%"))
            ->limit(20)->get(['id','name','code','price']);

        return response()->json($products);
    }

    private function renderActions(Product $product): string
    {
        $html = '<div class="d-flex gap-1">';
        if (auth()->user()->can('product.view'))
            $html .= '<a href="' . route('admin.products.show', $product) . '" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>';
        if (auth()->user()->can('product.edit'))
            $html .= '<a href="' . route('admin.products.edit', $product) . '" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>';
        if (auth()->user()->can('product.delete'))
            $html .= '<button class="btn btn-sm btn-danger btn-delete" data-url="' . route('admin.products.destroy', $product) . '"><i class="bi bi-trash"></i></button>';
        $html .= '</div>';
        return $html;
    }
}
