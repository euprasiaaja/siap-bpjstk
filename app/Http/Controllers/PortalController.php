<?php

namespace App\Http\Controllers;

use App\Services\PortalDataService;
use Illuminate\View\View;

/**
 * Controller halaman portal informasi publik (GET saja, tanpa formulir publik).
 */
class PortalController extends Controller
{
    public function __construct(
        private readonly PortalDataService $portalData
    ) {}

    public function tentang(): View
    {
        $data = $this->portalData->dataUmum();
        $data['gedungFoto'] = collect(
            $this->portalData->resolveGaleri([$data['kantor']['aset']['gedung'] ?? []])
        )->first();
        $data['galeri'] = collect(
            $this->portalData->resolveGaleri($data['portal']['galeri'] ?? [])
        )->where('tersedia', true)->values()->all();

        return view('portal.tentang', $data);
    }

    public function program(): View
    {
        $data = $this->portalData->dataUmum();
        $data['program'] = array_values(array_filter(
            $data['portal']['program'] ?? [],
            static fn ($item) => is_array($item) && ! empty($item['nama'])
        ));

        return view('portal.program', $data);
    }

    public function pengumuman(): View
    {
        $data = $this->portalData->dataUmum();
        $data['pengumuman'] = array_values(array_filter(
            $data['portal']['pengumuman'] ?? [],
            static fn ($item) => is_array($item) && ! empty($item['judul'])
        ));

        return view('portal.pengumuman', $data);
    }

    public function kontak(): View
    {
        return view('portal.kontak', $this->portalData->dataUmum());
    }
}
