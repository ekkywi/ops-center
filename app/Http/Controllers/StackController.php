<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DockerStack;

class StackController extends Controller
{
    public function index()
    {
        $stacks = DockerStack::latest()->get();
        return view('pages.stacks.index', compact('stacks'));
    }

    public function create()
    {
        return view('pages.stacks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label'        => 'required|string',
            'value'        => 'required|string|unique:docker_stacks,value',
            'image'        => 'required|string',
            'tags'         => 'required|string',
            'default_port' => 'required|integer',
            'env_keys'     => 'nullable|string',
        ]);

        $data['tags'] = array_map('trim', explode(',', $request->tags));

        if (!empty($request->env_keys)) {
            $data['env_keys'] = array_map('trim', explode(',', $request->env_keys));
        } else {
            $data['env_keys'] = null;
        }

        DockerStack::create($data);

        return redirect()->route('stacks.index')->with('success', 'Stack berhasil ditambahkan!');
    }

    public function edit(DockerStack $stack)
    {
        return view('pages.stacks.edit', compact('stack'));
    }

    public function update(Request $request, DockerStack $stack)
    {
        $data = $request->validate([
            'label'        => 'required|string',
            'value'        => 'required|string|unique:docker_stacks,value,' . $stack->id,
            'image'        => 'required|string',
            'tags'         => 'required|string',
            'default_port' => 'required|integer',
            'env_keys'     => 'nullable|string',
        ]);

        $data['tags'] = array_map('trim', explode(',', $request->tags));

        if (!empty($request->env_keys)) {
            $data['env_keys'] = array_map('trim', explode(',', $request->env_keys));
        } else {
            $data['env_keys'] = null;
        }

        $stack->update($data);

        return redirect()->route('stacks.index')->with('success', 'Stack berhasil diperbarui!');
    }

    public function destroy(DockerStack $stack)
    {
        $stack->delete();
        return redirect()->route('stacks.index')->with('success', 'Stack dihapus!');
    }
}
