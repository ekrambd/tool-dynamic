<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use App\Models\ToolConversion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ToolController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Tool::query()->select('tools.*');

            return DataTables::of($query)
                ->addColumn('status_badge', function (Tool $tool) {
                    return $tool->is_active
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-secondary">Inactive</span>';
                })
                ->addColumn('action', function (Tool $tool) {
                    $viewUrl = url('/' . $tool->slug);
                    $editUrl = route('admin.tools.edit', $tool->id);
                    $deleteUrl = route('admin.tools.destroy', $tool->id);

                    return '
                        <div class="d-flex gap-1">
                            <a href="' . $viewUrl . '" target="_blank" class="btn btn-sm btn-outline-info">View</a>
                            <a href="' . $editUrl . '" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="' . $deleteUrl . '" method="POST" onsubmit="return confirm(\'Delete this tool?\')">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </div>
                    ';
                })
                ->rawColumns(['status_badge', 'action'])
                ->make(true);
        }

        $stats = [
            'total_tools' => Tool::count(),
            'active_tools' => Tool::where('is_active', true)->count(),
            'total_conversions' => ToolConversion::count(),
            'total_usage' => Tool::sum('usage_count'),
        ];

        return view('admin.tools.index', compact('stats'));
    }

    public function conversions(Request $request)
    {
        if ($request->ajax()) {
            $query = ToolConversion::with('tool')->select('tool_conversions.*');

            return DataTables::of($query)
                ->addColumn('tool_name', fn (ToolConversion $c) => $c->tool?->name ?? 'N/A')
                ->addColumn('file_size_kb', fn (ToolConversion $c) => number_format($c->file_size / 1024, 2) . ' KB')
                ->editColumn('created_at', fn (ToolConversion $c) => $c->created_at?->format('Y-m-d H:i'))
                ->make(true);
        }

        return view('admin.tools.conversions');
    }

    public function create()
    {
        return view('admin.tools.form', ['tool' => new Tool()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateTool($request);
        Tool::create($data);

        return redirect()->route('admin.tools.index')->with('success', 'Tool created successfully.');
    }

    public function edit(Tool $tool)
    {
        return view('admin.tools.form', compact('tool'));
    }

    public function update(Request $request, Tool $tool)
    {
        $data = $this->validateTool($request, $tool->id);
        $tool->update($data);

        return redirect()->route('admin.tools.index')->with('success', 'Tool updated successfully.');
    }

    public function destroy(Tool $tool)
    {
        $tool->delete();

        return redirect()->route('admin.tools.index')->with('success', 'Tool deleted successfully.');
    }

    private function validateTool(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => 'required|string|max:191|unique:tools,slug,' . $ignoreId,
            'category' => 'required|string|max:191',
            'icon' => 'nullable|string|max:191',
            'short_description' => 'nullable|string',
            'meta_title' => 'required|string|max:191',
            'meta_description' => 'required|string',
            'primary_keyword' => 'required|string|max:191',
            'secondary_keyword' => 'nullable|string|max:191',
            'h1_title' => 'required|string|max:191',
            'h2_subtitle' => 'nullable|string|max:191',
            'aeo_paragraph' => 'nullable|string',
            'featured_image' => 'nullable|string|max:191',
            'featured_image_alt' => 'nullable|string|max:191',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['conversion_steps'] = json_decode($request->input('conversion_steps_json', '[]'), true) ?: [];
        $validated['faqs'] = json_decode($request->input('faqs_json', '[]'), true) ?: [];
        $validated['outbound_links'] = json_decode($request->input('outbound_links_json', '[]'), true) ?: [];

        return $validated;
    }
}
