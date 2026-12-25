<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->authorizeResource(Facility::class, 'facility');
    }

    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('cari', ''));

        $facilities = Facility::query()
            ->when($keyword !== '', fn ($query) => $query->whereLike('name', '%'.$keyword.'%'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.fasilitas.index', [
            'facilities' => $facilities,
            'keyword' => $keyword,
        ]);
    }

    public function create(): View
    {
        return view('admin.fasilitas.form', ['facility' => new Facility]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image_path'] = $this->storeImage($request);

        Facility::create($data);

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil dibuat.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.fasilitas.form', ['facility' => $facility]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $facility->deleteImageFile();
            $data['image_path'] = $this->storeImage($request);
        } else {
            unset($data['image_path']);
        }

        $facility->update($data);

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->deleteImageFile();
        $facility->delete();

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil dihapus.');
    }

    private function storeImage(FacilityRequest $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('facilities', config('filesystems.default'));
    }
}
