<?php

namespace App\Http\Controllers;

use App\Models\ServiceTariff;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceTariffController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceTariff::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $tariffs = $query
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalTariffs = ServiceTariff::count();

        $activeCount = ServiceTariff::where('is_active', true)->count();

        return view('admin.service-tariffs.index', compact(
            'tariffs',
            'totalTariffs',
            'activeCount'
        ));
    }

    public function create()
    {
        return view('admin.service-tariffs.form', [
            'tariff' => new ServiceTariff(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:service_tariffs,code'],
            'name' => ['required', 'string', 'max:255'],
            'category' => [
                'required',
                Rule::in([
                    'konsultasi',
                    'tindakan',
                    'administrasi',
                    'lainnya',
                ]),
            ],
            'description' => ['nullable', 'string', 'max:3000'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        ServiceTariff::create($validated);

        return redirect()
            ->route('admin.service-tariffs.index')
            ->with('success', 'Tarif layanan berhasil ditambahkan.');
    }

    public function edit(ServiceTariff $serviceTariff)
    {
        return view('admin.service-tariffs.form', [
            'tariff' => $serviceTariff,
            'isEdit' => true,
        ]);
    }

    public function update(
        Request $request,
        ServiceTariff $serviceTariff
    ) {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('service_tariffs', 'code')
                    ->ignore($serviceTariff->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'category' => [
                'required',
                Rule::in([
                    'konsultasi',
                    'tindakan',
                    'administrasi',
                    'lainnya',
                ]),
            ],
            'description' => ['nullable', 'string', 'max:3000'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        $serviceTariff->update($validated);

        return redirect()
            ->route('admin.service-tariffs.index')
            ->with('success', 'Tarif layanan berhasil diperbarui.');
    }

    public function destroy(ServiceTariff $serviceTariff)
    {
        // Nonaktifkan, jangan menghapus tarif yang mungkin sudah
        // digunakan pada transaksi sebelumnya.
        $serviceTariff->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.service-tariffs.index')
            ->with('success', 'Tarif layanan berhasil dinonaktifkan.');
    }
}