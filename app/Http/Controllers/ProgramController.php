<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\UpdateProgramRequest;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    /**
     * Tampilan daftar program:
     * - Admin: Mengelola (tambah, edit, hapus)
     * - Pengasuh: Hanya memantau (read-only)
     */
    public function index(Request $request): View
    {
        $programs = Program::orderBy('id')->get();
        $isPengasuh = $request->user()->isPengasuh();

        return view('programs.index', compact('programs', 'isPengasuh'));
    }

    public function create(Request $request): View
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang mengelola data program.');
        }

        $isPengasuh = false;
        return view('programs.create', compact('isPengasuh'));
    }

    public function store(StoreProgramRequest $request): RedirectResponse
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang mengelola data program.');
        }

        $validated = $request->validated();
        $validated['aktif'] = $request->has('aktif');

        $program = Program::create($validated);

        return redirect()->route('admin.programs.index')
            ->with('success', "Program pondok [{$program->nama}] berhasil ditambahkan.");
    }

    public function edit(Request $request, Program $program): View
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang mengelola data program.');
        }

        $isPengasuh = false;
        return view('programs.edit', compact('program', 'isPengasuh'));
    }

    public function update(UpdateProgramRequest $request, Program $program): RedirectResponse
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang mengelola data program.');
        }

        $validated = $request->validated();
        $validated['aktif'] = $request->has('aktif');

        $program->update($validated);

        return redirect()->route('admin.programs.index')
            ->with('success', "Program pondok [{$program->nama}] berhasil diperbarui.");
    }

    public function destroy(Request $request, Program $program): RedirectResponse
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang mengelola data program.');
        }

        $nama = $program->nama;
        $program->delete();

        return redirect()->route('admin.programs.index')
            ->with('success', "Program pondok [{$nama}] berhasil dihapus.");
    }
}
