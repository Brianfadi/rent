<x-admin-layout>
    <x-slot:header>Properties</x-slot:header>

    <style>
        .prop-hero {
            background: linear-gradient(135deg, #4f46e5 0%, #2563eb 50%, #0ea5e9 100%);
            border-radius: 20px;
            padding: 32px;
            margin-bottom: 32px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(79,70,229,0.35);
        }
        .prop-hero::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 220px; height: 220px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }
        .prop-hero::after {
            content: '';
            position: absolute;
            bottom: -40px; left: 30%;
            width: 280px; height: 280px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.06);
            border: 1px solid #f1f5f9;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(0,0,0,0.1); }
        .stat-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .prop-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06), 0 0 0 1px rgba(0,0,0,0.04);
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .prop-card:hover { transform: translateY(-5px); box-shadow: 0 20px 50px rgba(0,0,0,0.14); }
        .prop-img-wrap { position: relative; height: 200px; overflow: hidden; }
        .prop-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .prop-card:hover .prop-img-wrap img { transform: scale(1.08); }
        .prop-no-img {
            width: 100%; height: 100%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: 8px;
        }
        .prop-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.55) 0%, transparent 55%); pointer-events: none; }
        .badge-status { position: absolute; top: 14px; right: 14px; display: flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; letter-spacing: 0.3px; box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
        .badge-code { position: absolute; bottom: 14px; left: 14px; background: rgba(0,0,0,0.55); backdrop-filter: blur(8px); color: #fff; font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 8px; letter-spacing: 0.5px; }
        .badge-type { position: absolute; bottom: 14px; right: 14px; background: rgba(255,255,255,0.92); backdrop-filter: blur(8px); color: #4f46e5; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 8px; }
        .mini-stat { border-radius: 12px; padding: 10px 14px; display: flex; align-items: center; gap: 10px; }
        .amenity-chip { font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 999px; }
        .btn-view {
            flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            background: linear-gradient(135deg, #4f46e5, #2563eb);
            color: #fff; font-size: 13px; font-weight: 600;
            padding: 10px; border-radius: 12px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
            transition: opacity 0.15s, box-shadow 0.15s;
        }
        .btn-view:hover { opacity: 0.9; box-shadow: 0 6px 18px rgba(79,70,229,0.4); }
        .btn-icon {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 10px; border-radius: 12px; border: 1px solid #e5e7eb;
            background: #f9fafb; color: #9ca3af;
            transition: background 0.15s, color 0.15s, border-color 0.15s;
            cursor: pointer;
        }
        .btn-icon:hover { background: #eef2ff; color: #4f46e5; border-color: #c7d2fe; }
        .btn-icon.del:hover { background: #fff1f2; color: #e11d48; border-color: #fecdd3; }
        .pulse-dot { width: 7px; height: 7px; border-radius: 50%; background: #fff; animation: pulse-anim 1.5s infinite; }
        @keyframes pulse-anim { 0%,100%{opacity:1} 50%{opacity:0.4} }
        .section-divider { border: none; border-top: 1px solid #f1f5f9; margin: 0 0 16px 0; }
    </style>

    {{-- ══════════════════════════════════════════
         HERO HEADER
    ══════════════════════════════════════════ --}}
    <div class="prop-hero">
        <div style="position:relative;z-index:1;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:20px;">
            <div>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                    <div style="background:rgba(255,255,255,0.2);border-radius:10px;padding:7px;display:flex;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-7 9 7v10a1 1 0 01-1 1H4a1 1 0 01-1-1V10z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
                        </svg>
                    </div>
                    <span style="color:rgba(255,255,255,0.75);font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;">Property Management</span>
                </div>
                <h1 style="color:#fff;font-size:30px;font-weight:800;line-height:1.2;margin:0;">Your Properties</h1>
                <p style="color:rgba(255,255,255,0.72);font-size:14px;margin-top:6px;">Manage, track, and organise all your rental properties in one place.</p>
            </div>
            <a href="{{ route('admin.properties.create') }}"
               style="display:inline-flex;align-items:center;gap:8px;background:#fff;color:#4f46e5;font-size:13px;font-weight:700;padding:11px 22px;border-radius:12px;text-decoration:none;box-shadow:0 4px 20px rgba(0,0,0,0.15);transition:all 0.15s;">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add Property
            </a>
        </div>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div style="display:flex;align-items:center;gap:12px;background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:13px 18px;border-radius:12px;margin-bottom:24px;font-size:14px;font-weight:500;">
            <div style="background:#dcfce7;border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="#16a34a" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            {{ session('success') }}
        </div>
    @endif

    {{-- ══════════════════════════════════════════
         STATS ROW
    ══════════════════════════════════════════ --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:32px;">

        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#4f46e5,#818cf8);">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-7 9 7v10a1 1 0 01-1 1H4a1 1 0 01-1-1V10z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
                </svg>
            </div>
            <div>
                <p style="font-size:11px;font-weight:700;color:#94a3b8;letter-spacing:1px;text-transform:uppercase;margin:0 0 2px;">Total</p>
                <p style="font-size:28px;font-weight:800;color:#1e293b;line-height:1;margin:0;">{{ $properties->total() }}</p>
                <p style="font-size:12px;color:#94a3b8;margin:2px 0 0;">Properties</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#10b981,#34d399);">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p style="font-size:11px;font-weight:700;color:#94a3b8;letter-spacing:1px;text-transform:uppercase;margin:0 0 2px;">Active</p>
                <p style="font-size:28px;font-weight:800;color:#1e293b;line-height:1;margin:0;">{{ $properties->getCollection()->where('status','active')->count() }}</p>
                <p style="font-size:12px;color:#94a3b8;margin:2px 0 0;">Properties</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#f43f5e,#fb7185);">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
            <div>
                <p style="font-size:11px;font-weight:700;color:#94a3b8;letter-spacing:1px;text-transform:uppercase;margin:0 0 2px;">Inactive</p>
                <p style="font-size:28px;font-weight:800;color:#1e293b;line-height:1;margin:0;">{{ $properties->getCollection()->where('status','inactive')->count() }}</p>
                <p style="font-size:12px;color:#94a3b8;margin:2px 0 0;">Properties</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#8b5cf6,#a78bfa);">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <p style="font-size:11px;font-weight:700;color:#94a3b8;letter-spacing:1px;text-transform:uppercase;margin:0 0 2px;">Units</p>
                <p style="font-size:28px;font-weight:800;color:#1e293b;line-height:1;margin:0;">{{ $properties->getCollection()->sum('units_count') }}</p>
                <p style="font-size:12px;color:#94a3b8;margin:2px 0 0;">Total units</p>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════
         SECTION HEADER
    ══════════════════════════════════════════ --}}
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
        <div>
            <h2 style="font-size:18px;font-weight:800;color:#1e293b;margin:0;">All Properties</h2>
            <p style="font-size:12px;color:#94a3b8;margin:3px 0 0;">
                Showing {{ $properties->firstItem() ?? 0 }}–{{ $properties->lastItem() ?? 0 }} of {{ $properties->total() }} results
            </p>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
            <span style="font-size:12px;color:#94a3b8;">Sort by:</span>
            <span style="font-size:12px;font-weight:700;color:#4f46e5;background:#eef2ff;border:1px solid #c7d2fe;padding:4px 12px;border-radius:999px;">Newest first</span>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         EMPTY STATE
    ══════════════════════════════════════════ --}}
    @if ($properties->isEmpty())
        <div style="background:#fff;border-radius:20px;border:2px dashed #e2e8f0;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:80px 40px;text-align:center;">
            <div style="width:80px;height:80px;background:linear-gradient(135deg,#eef2ff,#e0e7ff);border-radius:20px;display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" fill="none" viewBox="0 0 24 24" stroke="#a5b4fc" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-7 9 7v10a1 1 0 01-1 1H4a1 1 0 01-1-1V10z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
                </svg>
            </div>
            <h3 style="font-size:18px;font-weight:800;color:#1e293b;margin:0 0 8px;">No properties yet</h3>
            <p style="font-size:14px;color:#94a3b8;max-width:300px;margin:0 0 24px;">Start building your portfolio by adding your first rental property.</p>
            <a href="{{ route('admin.properties.create') }}"
               style="display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#4f46e5,#2563eb);color:#fff;font-size:13px;font-weight:700;padding:12px 24px;border-radius:12px;text-decoration:none;box-shadow:0 4px 18px rgba(79,70,229,0.35);">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add Your First Property
            </a>
        </div>
    @else

        {{-- PROPERTY CARDS GRID --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:24px;">
            @foreach ($properties as $property)
                <div class="prop-card">

                    {{-- Image --}}
                    <div class="prop-img-wrap">
                        @if ($property->image)
                            <img src="{{ asset('storage/' . $property->image) }}" alt="{{ $property->name }}">
                        @else
                            <div class="prop-no-img" style="background:linear-gradient(135deg,#f1f5f9 0%,#e0e7ff 100%);">
                                <div style="width:60px;height:60px;background:rgba(255,255,255,0.7);border-radius:16px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 12px rgba(79,70,229,0.1);">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none" viewBox="0 0 24 24" stroke="#a5b4fc" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-7 9 7v10a1 1 0 01-1 1H4a1 1 0 01-1-1V10z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
                                    </svg>
                                </div>
                                <span style="font-size:11px;color:#a5b4fc;font-weight:600;">No image uploaded</span>
                            </div>
                        @endif

                        <div class="prop-overlay"></div>

                        {{-- Status badge --}}
                        @if ($property->status === 'active')
                            <div class="badge-status" style="background:linear-gradient(135deg,#10b981,#059669);">
                                <span class="pulse-dot"></span>
                                <span style="color:#fff;">Active</span>
                            </div>
                        @else
                            <div class="badge-status" style="background:linear-gradient(135deg,#f43f5e,#e11d48);">
                                <span style="width:7px;height:7px;border-radius:50%;background:#fff;display:inline-block;"></span>
                                <span style="color:#fff;">Inactive</span>
                            </div>
                        @endif

                        {{-- Property code --}}
                        <div class="badge-code">{{ $property->property_code ?? 'N/A' }}</div>

                        {{-- Property type --}}
                        @if ($property->property_type)
                            <div class="badge-type">{{ ucfirst($property->property_type) }}</div>
                        @endif
                    </div>

                    {{-- Card Body --}}
                    <div style="padding:20px;display:flex;flex-direction:column;flex:1;">

                        {{-- Name --}}
                        <h3 style="font-size:16px;font-weight:800;color:#1e293b;margin:0 0 6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            {{ $property->name }}
                        </h3>

                        {{-- Address --}}
                        <div style="display:flex;align-items:flex-start;gap:5px;margin-bottom:16px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="#94a3b8" stroke-width="2" style="flex-shrink:0;margin-top:2px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span style="font-size:13px;color:#64748b;overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;">
                                {{ $property->address }}{{ $property->city ? ', '.$property->city : '' }}{{ $property->state ? ', '.$property->state : '' }}
                            </span>
                        </div>

                        {{-- Mini stats --}}
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px;">
                            <div class="mini-stat" style="background:#f5f3ff;">
                                <div style="width:34px;height:34px;background:#ede9fe;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#7c3aed" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <div>
                                    <p style="font-size:10px;font-weight:700;color:#7c3aed;text-transform:uppercase;letter-spacing:0.5px;margin:0;">Units</p>
                                    <p style="font-size:20px;font-weight:800;color:#5b21b6;line-height:1;margin:0;">{{ $property->units_count }}</p>
                                </div>
                            </div>
                            <div class="mini-stat" style="background:#fffbeb;">
                                <div style="width:34px;height:34px;background:#fef3c7;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#d97706" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5l4.586 4.586a2 2 0 010 2.828L13.414 19a2 2 0 01-2.828 0L2 10.586A2 2 0 012 8V4a1 1 0 011-1h4z"/>
                                    </svg>
                                </div>
                                <div style="overflow:hidden;">
                                    <p style="font-size:10px;font-weight:700;color:#d97706;text-transform:uppercase;letter-spacing:0.5px;margin:0;">Category</p>
                                    <p style="font-size:13px;font-weight:700;color:#92400e;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $property->category ?? '—' }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Amenity chips --}}
                        @if (!empty($property->amenities) && count($property->amenities) > 0)
                            <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px;">
                                @foreach (array_slice($property->amenities, 0, 3) as $amenity)
                                    <span class="amenity-chip" style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;">{{ $amenity }}</span>
                                @endforeach
                                @if (count($property->amenities) > 3)
                                    <span class="amenity-chip" style="background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0;">+{{ count($property->amenities) - 3 }} more</span>
                                @endif
                            </div>
                        @endif

                        {{-- Action Buttons --}}
                        <hr class="section-divider">
                        <div style="display:flex;align-items:center;gap:8px;margin-top:auto;">
                            <a href="{{ route('admin.properties.show', $property) }}" class="btn-view">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                View Details
                            </a>
                            <a href="{{ route('admin.properties.edit', $property) }}" class="btn-icon" title="Edit property">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form action="{{ route('admin.properties.destroy', $property) }}" method="POST"
                                  onsubmit="return confirm('Delete \'{{ addslashes($property->name) }}\'? This cannot be undone.');" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon del" title="Delete property" style="background:#f9fafb;border:1px solid #e5e7eb;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div style="margin-top:40px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
            <p style="font-size:13px;color:#64748b;margin:0;">
                Showing <strong style="color:#1e293b;">{{ $properties->firstItem() }}</strong>–<strong style="color:#1e293b;">{{ $properties->lastItem() }}</strong>
                of <strong style="color:#1e293b;">{{ $properties->total() }}</strong> properties
            </p>
            {{ $properties->links() }}
        </div>
    @endif

</x-admin-layout>
