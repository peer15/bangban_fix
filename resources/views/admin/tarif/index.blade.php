@extends('layouts.admin')
@section('title', 'Manajemen Tarif Layanan')

@section('content')
<div class="mb-6">
    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Manajemen Tarif Layanan</h2>
    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Atur harga layanan, biaya panggil, dan biaya mitra platform secara dinamis tanpa perlu mengubah kode.</p>
</div>

<form method="POST" action="/admin/tarif">
    @csrf

    @php
        $groupLabels = [
            'tarif_layanan' => ['label' => 'Tarif Dasar Layanan', 'icon' => 'ti-tool', 'color' => 'emerald'],
            'biaya_panggil' => ['label' => 'Biaya Panggil Mitra', 'icon' => 'ti-motorcycle', 'color' => 'blue'],
            'biaya_mitra'   => ['label' => 'Biaya & Potongan Mitra', 'icon' => 'ti-wallet', 'color' => 'orange'],
        ];

        $colorMap = [
            'emerald' => ['bg' => 'bg-emerald-100 dark:bg-emerald-950/30', 'icon' => 'text-emerald-600 dark:text-emerald-400', 'border' => 'border-emerald-200 dark:border-emerald-800'],
            'blue'    => ['bg' => 'bg-blue-100 dark:bg-blue-950/30', 'icon' => 'text-blue-600 dark:text-blue-400', 'border' => 'border-blue-200 dark:border-blue-800'],
            'orange'  => ['bg' => 'bg-orange-100 dark:bg-orange-950/30', 'icon' => 'text-orange-600 dark:text-orange-400', 'border' => 'border-orange-200 dark:border-orange-800'],
        ];
    @endphp

    <div class="grid grid-cols-1 gap-6">
        @foreach($groupLabels as $groupKey => $groupMeta)
            @if(isset($settings[$groupKey]) && $settings[$groupKey]->count() > 0)
                @php
                    $colors = $colorMap[$groupMeta['color']];
                    $items  = $settings[$groupKey];
                @endphp
                <div class="bg-white dark:bg-slate-800 border border-gray-200/70 dark:border-slate-700 rounded-2xl overflow-hidden shadow-sm">
                    {{-- Card Header --}}
                    <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-100 dark:border-slate-700">
                        <div class="w-9 h-9 rounded-xl {{ $colors['bg'] }} {{ $colors['border'] }} border flex items-center justify-center shrink-0">
                            <i class="ti {{ $groupMeta['icon'] }} {{ $colors['icon'] }} text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">{{ $groupMeta['label'] }}</h3>
                            <p class="text-[11px] text-gray-400 dark:text-slate-500">{{ $items->count() }} parameter</p>
                        </div>
                    </div>

                    {{-- Settings Rows --}}
                    <div class="divide-y divide-gray-100 dark:divide-slate-700">
                        @foreach($items as $setting)
                            <div class="flex items-center gap-4 px-6 py-3.5">
                                <div class="flex-1 min-w-0">
                                    <label for="setting_{{ $setting->key }}" class="block text-[13px] font-medium text-gray-800 dark:text-slate-200">
                                        {{ $setting->label }}
                                    </label>
                                    <p class="text-[11px] text-gray-400 dark:text-slate-500 mt-0.5">
                                        Key: <code class="text-gray-500 dark:text-slate-400">{{ $setting->key }}</code>
                                        @if($setting->satuan) · Satuan: {{ $setting->satuan }} @endif
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    @if(str_contains($setting->key, 'persen'))
                                        <span class="text-[12px] text-gray-400 dark:text-slate-500">%</span>
                                        <input
                                            id="setting_{{ $setting->key }}"
                                            type="number"
                                            name="settings[{{ $setting->key }}]"
                                            value="{{ old('settings.' . $setting->key, (int) $setting->value) }}"
                                            min="0"
                                            max="100"
                                            step="0.1"
                                            class="w-24 text-right text-sm border border-gray-200 dark:border-slate-600 rounded-lg px-3 py-2 bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 @error('settings.' . $setting->key) border-red-400 @enderror"
                                        >
                                    @else
                                        <span class="text-[12px] text-gray-400 dark:text-slate-500">Rp</span>
                                        <input
                                            id="setting_{{ $setting->key }}"
                                            type="number"
                                            name="settings[{{ $setting->key }}]"
                                            value="{{ old('settings.' . $setting->key, (int) $setting->value) }}"
                                            min="0"
                                            max="9999999"
                                            step="500"
                                            class="w-36 text-right text-sm border border-gray-200 dark:border-slate-600 rounded-lg px-3 py-2 bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 @error('settings.' . $setting->key) border-red-400 @enderror"
                                        >
                                    @endif
                                </div>
                            </div>
                            @error('settings.' . $setting->key)
                                <p class="px-6 pb-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    {{-- Info box --}}
    <div class="mt-5 flex items-start gap-3 p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-xl">
        <i class="ti ti-info-circle text-amber-500 text-lg shrink-0 mt-0.5"></i>
        <div>
            <p class="text-sm font-medium text-amber-800 dark:text-amber-300">Perhatian</p>
            <p class="text-[12px] text-amber-700 dark:text-amber-400 mt-0.5 leading-relaxed">
                Perubahan tarif akan langsung berlaku pada pesanan baru setelah disimpan. Tarif yang sudah aktif pada pesanan berjalan tidak akan berubah.
            </p>
        </div>
    </div>

    {{-- Submit --}}
    <div class="mt-5 flex justify-end">
        <button type="submit" class="flex items-center gap-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-md hover:shadow-lg transition">
            <i class="ti ti-device-floppy text-base"></i>
            Simpan Pengaturan
        </button>
    </div>
</form>
@endsection
