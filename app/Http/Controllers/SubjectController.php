<?php

namespace App\Http\Controllers;

use App\Models\Subjects;
use Illuminate\Http\Request;
use App\Models\Subject; // Ganti jadi Subjects jika nama file di app/Models/ adalah Subjects.php

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subjects::all(); // Sesuaikan juga di sini

        return view('admin.subject.index', compact('subjects'));
    }

    public function create()
    {
        return view('admin.subjects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:subjects,name',
        ], [
            'name.required' => 'Nama mata pelajaran wajib diisi.',
            'name.unique'   => 'Mata pelajaran sudah ada.',
        ]);

        Subjects::create($validated); // Sesuaikan juga di sini

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Data subject berhasil ditambahkan.');
    }
}