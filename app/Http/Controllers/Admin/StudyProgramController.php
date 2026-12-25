<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->authorizeResource(StudyProgram::class, 'studyProgram');
    }

    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('cari', ''));

        $programs = StudyProgram::query()
            ->when($keyword !== '', fn ($query) => $query->whereLike('name', '%'.$keyword.'%'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.program-studi.index', [
            'programs' => $programs,
            'keyword' => $keyword,
        ]);
    }

    public function create(): View
    {
        return view('admin.program-studi.form', ['program' => new StudyProgram]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image_path'] = $this->storeImage($request);

        StudyProgram::create($data);

        return redirect()->route('admin.program-studi.index')->with('success', 'Program studi berhasil dibuat.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.program-studi.form', ['program' => $studyProgram]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $studyProgram->deleteImageFile();
            $data['image_path'] = $this->storeImage($request);
        } else {
            unset($data['image_path']);
        }

        $studyProgram->update($data);

        return redirect()->route('admin.program-studi.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->deleteImageFile();
        $studyProgram->delete();

        return redirect()->route('admin.program-studi.index')->with('success', 'Program studi berhasil dihapus.');
    }

    private function storeImage(StudyProgramRequest $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('study-programs', config('filesystems.default'));
    }
}
