<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminCrudController extends Controller
{
    protected $config;

    public function __construct($config)
    {
        $this->config = $config;
    }

    public function index()
    {
        $model = $this->config['model'];
        $items = $model::with('media')->paginate(15);

        $config = $this->config;
        $config['route'] = $this->config['route_name'];

        return view('admin.generic.index', compact('items', 'config'));
    }

    public function create()
    {
        $config = $this->config;
        $config['route'] = $this->config['route_name'];

        return view('admin.generic.create', compact('config'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->config['validation_rules']);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $model = $this->config['model'];
        $model::create($request->all());

        return redirect()->route('admin.' . $this->config['route_name'])
            ->with('success', $this->config['success_messages']['created']);
    }

    public function show($id)
    {
        $model = $this->config['model'];
        $item = $model::with('media')->findOrFail($id);

        $config = $this->config;
        $config['route'] = $this->config['route_name'];

        $variableName = $this->config['model_variable'];
        $data = [
            $variableName => $item,
            'config' => $config
        ];
        return view('admin.generic.show', $data);
    }

    public function edit($id)
    {
        $model = $this->config['model'];
        $item = $model::findOrFail($id);

        $config = $this->config;
        $config['route'] = $this->config['route_name'];

        $variableName = $this->config['model_variable'];
        $data = [
            $variableName => $item,
            'config' => $config
        ];
        return view('admin.generic.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $model = $this->config['model'];
        $item = $model::findOrFail($id);

        $rules = $this->config['validation_rules'];
        // Update unique rules for update
        if (isset($rules['email'])) {
            $rules['email'] .= ',' . $item->id;
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $item->update($request->all());

        return redirect()->route('admin.' . $this->config['route_name'])
            ->with('success', $this->config['success_messages']['updated']);
    }

    public function destroy($id)
    {
        $model = $this->config['model'];
        $item = $model::findOrFail($id);
        $item->delete();

        return redirect()->route('admin.' . $this->config['route_name'])
            ->with('success', $this->config['success_messages']['deleted']);
    }
}