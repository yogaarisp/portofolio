@extends('layouts.app')
@section('content')

<x-navbar />

{{-- HERO --}}
<section id="hero" class="hero-section" style="padding:2.5rem 0 3rem;background:#f5faf8;min-height:calc(100vh - 80px);display:flex;align-items:flex-start;">
    <div style="max-width:1200px;margin:0 auto;padding:0 2rem;width:100%;">
        <div class="hero-grid" style="display:grid;grid-template-columns:1fr;gap:3rem;align-items:center;">

            {{-- LEFT --}}
            <div class="hero-text" style="order:1;">
                {{-- Mobile photo --}}
                <div class="hero-mob-photo">
                    <div style="border-radius:2.5rem;overflow:hidden;aspect-ratio:4/5;max-width:240px;margin:0 auto 2rem;box-shadow:0 25px 50px rgba(13,148,136,0.2);position:relative;">
                        <div style="width:100%;height:100%;background:linear-gradient(135deg,#0d9488,#14b8a6,#0ea5e9);display:flex;align-items:center;justify-content:center;">
                            @if(!empty($settings['hero_image_path']))
                                <img src="{{ Storage::url($settings['hero_image_path']) }}" style="width:100%;height:100%;object-fit:cover;">
                            @else
                                <svg style="width:90px;height:90px;color:rgba(255,255,255,0.55);" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            @endif
                        </div>
                        <div style="position:absolute;bottom:1rem;left:0;right:0;display:flex;flex-wrap:wrap;justify-content:center;gap:0.4rem;padding:0 0.75rem;">
                            @foreach(['Linux','Cisco','Laravel','Docker'] as $t)
                            <span style="background:rgba(255,255,255,0.9);color:#1e293b;font-weight:700;font-size:0.68rem;padding:0.3rem 0.75rem;border-radius:9999px;box-shadow:0 2px 6px rgba(0,0,0,0.1);">{{ $t }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Badge --}}
                <div style="display:inline-flex;align-items:center;gap:0.6rem;padding:0.45rem 1rem;border-radius:9999px;background:#fff;border:1.5px solid #e2e8f0;box-shadow:0 1px 6px rgba(0,0,0,0.06);margin-bottom:1.5rem;">
                    <span style="width:10px;height:10px;border-radius:50%;background:#10b981;display:inline-block;animation:blink 2s infinite;flex-shrink:0;"></span>
                    <span style="font-size:0.85rem;font-weight:600;color:#475569;">{{ __('Available for new opportunities') }}</span>
                </div>

                {{-- Name --}}
                <h1 style="font-family:'Manrope',sans-serif;font-size:clamp(2.2rem,5vw,3.75rem);font-weight:800;color:#0f172a;line-height:1.25;letter-spacing:-0.02em;margin:0 0 0.6rem;">{{ $settings['site_name'] ?? 'Yoga Aris Purwanto' }}</h1>

                {{-- Role --}}
                <h2 style="font-family:'Manrope',sans-serif;font-size:clamp(1.2rem,3vw,1.9rem);font-weight:700;color:#0d9488;margin:0 0 0.35rem;">{{ __($settings['site_role'] ?? 'IT Specialist') }}</h2>
                <p style="font-size:0.95rem;font-weight:500;color:#64748b;margin:0 0 1.5rem;">{{ __($settings['site_subrole'] ?? '') }}</p>

                {{-- Description --}}
                <p style="font-size:1.05rem;color:#475569;line-height:1.75;max-width:560px;margin:0 0 2rem;">
                    {{ __($settings['site_description'] ?? '') }}
                </p>

                {{-- CTAs --}}
                <div style="display:flex;flex-wrap:wrap;gap:0.85rem;margin-bottom:2.5rem;">
                    <a href="#portfolio" style="display:inline-flex;align-items:center;gap:0.5rem;background:#0d9488;color:#fff;font-weight:700;font-size:0.95rem;padding:0.85rem 1.75rem;border-radius:9999px;text-decoration:none;box-shadow:0 8px 20px rgba(13,148,136,0.35);transition:background 0.2s,transform 0.2s;" onmouseover="this.style.background='#0f766e';this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#0d9488';this.style.transform='none'">
                        {{ __('View Projects') }}
                        <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                    @if(!empty($settings['cv_file_path']) && Storage::disk('public')->exists($settings['cv_file_path']))
                    <a href="{{ Storage::url($settings['cv_file_path']) }}" download target="_blank" style="display:inline-flex;align-items:center;gap:0.5rem;background:#fff;color:#334155;font-weight:700;font-size:0.95rem;padding:0.85rem 1.75rem;border-radius:9999px;text-decoration:none;border:2px solid #e2e8f0;transition:border-color 0.2s,color 0.2s,transform 0.2s;" onmouseover="this.style.borderColor='#0d9488';this.style.color='#0d9488';this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#334155';this.style.transform='none'">
                        {{ __('Download CV') }}
                        <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                    </a>
                    @else
                    <a href="#" onclick="event.preventDefault();" style="display:inline-flex;align-items:center;gap:0.5rem;background:#f8fafc;color:#94a3b8;font-weight:700;font-size:0.95rem;padding:0.85rem 1.75rem;border-radius:9999px;text-decoration:none;border:2px solid #f1f5f9;cursor:not-allowed;">
                        {{ __('Download CV') }}
                        <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                    </a>
                    @endif
                </div>

                {{-- Stats --}}
                <div class="hero-stats" style="padding-top:1.75rem;border-top:1.5px solid #e2e8f0;display:grid;gap:0.85rem;max-width:480px;">
                    @foreach([($settings['years_experience'] ?? '8+')=>__('Years Experience'),($settings['projects_count'] ?? '50+')=>__('Projects Delivered'),($settings['client_satisfaction'] ?? '100%')=>__('Client Satisfaction')] as $n=>$l)
                    <div style="background:#fff;border:1.5px solid #d1fae5;border-radius:1rem;padding:1rem 0.85rem;box-shadow:0 1px 4px rgba(0,0,0,0.04);">
                        <div style="font-family:'Manrope',sans-serif;font-size:1.6rem;font-weight:800;color:#0d9488;line-height:1;">{{ $n }}</div>
                        <div style="font-size:0.78rem;font-weight:600;color:#64748b;margin-top:0.3rem;line-height:1.3;">{{ $l }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- RIGHT: Photo --}}
            <div class="hero-desk-photo" style="order:2;display:flex;justify-content:center;align-items:center;position:relative;">
                <div style="position:absolute;inset:-2rem;background:radial-gradient(ellipse at center,rgba(13,148,136,0.1) 0%,transparent 70%);border-radius:3rem;pointer-events:none;"></div>
                <div style="position:relative;width:100%;max-width:450px;aspect-ratio:4/5;border-radius:2.5rem;overflow:hidden;box-shadow:0 30px 60px -10px rgba(13,148,136,0.25),0 0 0 1.5px rgba(255,255,255,0.7);">
                    <div style="position:absolute;inset:0;background:linear-gradient(180deg,transparent 55%,rgba(15,23,42,0.55) 100%);z-index:1;pointer-events:none;"></div>
                    <div style="width:100%;height:100%;background:linear-gradient(135deg,#0d9488 0%,#14b8a6 45%,#0ea5e9 100%);transition:transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);" onmouseover="this.style.transform='scale(1.04)'" onmouseout="this.style.transform='scale(1)'">
                        @if(!empty($settings['hero_image_path']))
                            <img src="{{ Storage::url($settings['hero_image_path']) }}" style="width:100%;height:100%;object-fit:cover;object-position:center top;">
                        @else
                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                                <svg style="width:110px;height:110px;color:rgba(255,255,255,0.5);" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div style="position:absolute;bottom:1.5rem;left:0;right:0;display:flex;flex-wrap:wrap;justify-content:center;gap:0.5rem;padding:0 1rem;z-index:2;">
                        @foreach(['Linux','Cisco','Laravel','Docker'] as $t)
                        <span style="background:rgba(255,255,255,0.92);backdrop-filter:blur(8px);color:#1e293b;font-weight:700;font-size:0.71rem;padding:0.33rem 0.85rem;border-radius:9999px;box-shadow:0 2px 8px rgba(0,0,0,0.12);border:1px solid rgba(255,255,255,0.5);">{{ $t }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
@keyframes blink{0%,100%{opacity:1}50%{opacity:0.6;transform:scale(1.2)}}

/* Mobile UI Fixes */
.hero-stats { grid-template-columns: 1fr; }
@media(min-width: 480px) { .hero-stats { grid-template-columns: repeat(2, 1fr); } }
@media(min-width: 600px) { .hero-stats { grid-template-columns: repeat(3, 1fr); } }

.pad-section { padding: 2.5rem 0 !important; }
.skill-card { padding: 1.5rem !important; }
@media(min-width:768px){
    .pad-section { padding: 4rem 0 !important; }
    .skill-card { padding: 2.75rem !important; }
}

@media(min-width:900px){
    .hero-section{
        min-height:auto!important;
        padding-bottom:2.5rem!important;
    }
    .hero-grid{grid-template-columns:1fr 1fr!important;gap:4rem!important;}
    .hero-text{order:1!important;}
    .hero-text h1{white-space:nowrap!important;}
    .hero-desk-photo{order:2!important;display:flex!important;}
    .hero-mob-photo{display:none!important;}
}
@media(max-width:899px){
    .hero-desk-photo{display:none!important;}
    .hero-mob-photo{display:block!important;}
}
</style>

{{-- SKILLS (3D INTERACTIVE EXPERIENCE) --}}
<section id="skills" class="pad-section" style="background: radial-gradient(circle at 50% 0%, #f0fdfa 0%, #ffffff 45%, #f8fafc 100%); position: relative; overflow: hidden;" x-data="{ activeFilter: 'all' }">
    {{-- 3D Interactive Canvas Background --}}
    <canvas id="skills-3d-canvas" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 1; opacity: 0.65;"></canvas>

    {{-- Subtle Ambient Glows & 3D Lighting --}}
    <div style="position: absolute; top: -10%; left: 15%; width: 520px; height: 520px; background: radial-gradient(circle, rgba(13,148,136,0.14) 0%, transparent 70%); pointer-events: none; filter: blur(50px); z-index: 0;"></div>
    <div style="position: absolute; bottom: 5%; right: 10%; width: 480px; height: 480px; background: radial-gradient(circle, rgba(99,102,241,0.12) 0%, transparent 70%); pointer-events: none; filter: blur(60px); z-index: 0;"></div>

    <div style="max-width: 1240px; margin: 0 auto; padding: 0 2rem; position: relative; z-index: 2;">
        {{-- Section Header --}}
        <div style="text-align: center; max-width: 780px; margin: 0 auto 3.5rem;">
            <div style="display: inline-flex; align-items: center; gap: 0.6rem; padding: 0.45rem 1.15rem; border-radius: 9999px; background: rgba(255,255,255,0.9); border: 1.5px solid #ccfbf1; box-shadow: 0 4px 15px rgba(13,148,136,0.12); backdrop-filter: blur(10px); margin-bottom: 1.25rem;">
                <span style="width: 8px; height: 8px; border-radius: 50%; background: #0d9488; display: inline-block; box-shadow: 0 0 10px #0d9488; animation: blink 2s infinite;"></span>
                <span style="font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em; color: #0d9488;">{{ __('Interactive 3D Competencies') }}</span>
            </div>
            <h2 style="font-family: 'Manrope', sans-serif; font-size: clamp(2.3rem, 5vw, 3.5rem); font-weight: 900; color: #0f172a; line-height: 1.15; letter-spacing: -0.02em; margin-bottom: 1.25rem;">
                {{ __('Core Competencies & Expertise') }}
            </h2>
            <p style="color: #64748b; font-size: 1.12rem; line-height: 1.8; margin-bottom: 2rem;">
                {{ __('IT comprehensive skills that blend robust infrastructure management with modern software innovation.') }}
            </p>

            {{-- Interactive Category Filter Pills --}}
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.65rem; margin-top: 1.5rem;">
                <button type="button" 
                    @click="activeFilter = 'all'" 
                    :style="activeFilter === 'all' ? 'background:#0d9488; color:#fff; border-color:#0d9488; box-shadow:0 8px 20px rgba(13,148,136,0.3); transform:translateY(-2px);' : 'background:#fff; color:#475569; border-color:#e2e8f0;'"
                    style="font-family:'Manrope',sans-serif; font-size: 0.85rem; font-weight: 700; padding: 0.6rem 1.35rem; border-radius: 9999px; border: 1.5px solid; cursor: pointer; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); display: inline-flex; align-items: center; gap: 0.5rem;">
                    <span>⚡ {{ __('All Skills') }}</span>
                    <span :style="activeFilter === 'all' ? 'background:rgba(255,255,255,0.25); color:#fff;' : 'background:#f1f5f9; color:#64748b;'" style="font-size: 0.72rem; padding: 0.15rem 0.55rem; border-radius: 9999px; font-weight: 800;">15</span>
                </button>

                @foreach($skills as $category => $items)
                @php 
                    $catSlug = Str::slug($category); 
                    $catFirst = $items->first();
                @endphp
                <button type="button" 
                    @click="activeFilter = '{{ $catSlug }}'" 
                    :style="activeFilter === '{{ $catSlug }}' ? 'background:{{ $catFirst->color }}; color:#fff; border-color:{{ $catFirst->color }}; box-shadow:0 8px 20px {{ $catFirst->color }}40; transform:translateY(-2px);' : 'background:#fff; color:#475569; border-color:#e2e8f0;'"
                    style="font-family:'Manrope',sans-serif; font-size: 0.85rem; font-weight: 700; padding: 0.6rem 1.35rem; border-radius: 9999px; border: 1.5px solid; cursor: pointer; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); display: inline-flex; align-items: center; gap: 0.5rem;">
                    <span>{{ __($category) }}</span>
                    <span :style="activeFilter === '{{ $catSlug }}' ? 'background:rgba(255,255,255,0.25); color:#fff;' : 'background:#f1f5f9; color:#64748b;'" style="font-size: 0.72rem; padding: 0.15rem 0.55rem; border-radius: 9999px; font-weight: 800;">{{ $items->count() }}</span>
                </button>
                @endforeach
            </div>
        </div>

        {{-- 3D Cards Grid --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 2.25rem; perspective: 1200px; -webkit-perspective: 1200px;">
            @foreach($skills as $category => $items)
            @php 
                $firstItem = $items->first(); 
                $catSlug = Str::slug($category);
            @endphp
            <div x-show="activeFilter === 'all' || activeFilter === '{{ $catSlug }}'"
                 x-transition:enter="transition ease-out duration-400"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-6"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="skill-card-3d-wrapper"
                 style="perspective: 1200px; -webkit-perspective: 1200px;">
                
                <div class="skill-card-3d" 
                     data-card-color="{{ $firstItem->color }}"
                     style="background: linear-gradient(145deg, #ffffff 0%, #fbfdfc 100%); 
                            border-radius: 2rem; 
                            border: 1.5px solid #f1f5f9; 
                            padding: 2.5rem 2.25rem; 
                            position: relative; 
                            transform-style: preserve-3d; 
                            -webkit-transform-style: preserve-3d;
                            transition: transform 0.15s ease-out, box-shadow 0.3s ease, border-color 0.3s ease; 
                            box-shadow: 0 15px 35px -5px rgba(15, 23, 42, 0.05), 0 0 0 1px rgba(255,255,255,0.8);
                            cursor: default;
                            overflow: hidden;
                            will-change: transform;">
                    
                    {{-- 3D Specular Dynamic Glare Layer --}}
                    <div class="card-glare" style="position: absolute; inset: 0; background: radial-gradient(circle 320px at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(255,255,255,0.85) 0%, rgba(255,255,255,0) 80%); pointer-events: none; opacity: 0; transition: opacity 0.3s ease; mix-blend-mode: overlay; z-index: 5;"></div>

                    {{-- Card Background Radial Watermark Glow --}}
                    <div style="position: absolute; top: -60px; right: -60px; width: 240px; height: 240px; background: radial-gradient(circle, {{ $firstItem->color }}22 0%, transparent 70%); border-radius: 50%; pointer-events: none; z-index: 0;"></div>

                    {{-- TOP ROW: 3D Icon Box & Badge --}}
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; transform: translateZ(45px); -webkit-transform: translateZ(45px); position: relative; z-index: 2;">
                        {{-- 3D Floating Icon Box --}}
                        <div class="icon-3d-box" style="width: 70px; height: 70px; border-radius: 1.35rem; background: linear-gradient(135deg, {{ $firstItem->color }}18 0%, {{ $firstItem->color }}08 100%); border: 1.5px solid {{ $firstItem->color }}30; display: flex; align-items: center; justify-content: center; box-shadow: 0 12px 24px -6px {{ $firstItem->color }}35, inset 0 2px 4px rgba(255,255,255,0.9); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                            <svg style="width: 34px; height: 34px; color: {{ $firstItem->color }}; filter: drop-shadow(0 2px 4px {{ $firstItem->color }}40);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $firstItem->icon_path }}"/>
                            </svg>
                        </div>

                        {{-- Floating Pill Tag --}}
                        <span style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: {{ $firstItem->color }}; background: {{ $firstItem->color }}12; border: 1px solid {{ $firstItem->color }}30; padding: 0.35rem 0.85rem; border-radius: 9999px; box-shadow: 0 2px 8px {{ $firstItem->color }}15;">
                            {{ $items->count() }} {{ __('Skills') }}
                        </span>
                    </div>

                    {{-- CATEGORY TITLE --}}
                    <div style="transform: translateZ(35px); -webkit-transform: translateZ(35px); position: relative; z-index: 2; margin-bottom: 1.75rem;">
                        <h3 style="font-family: 'Manrope', sans-serif; font-size: 1.55rem; font-weight: 800; color: #0f172a; line-height: 1.25; margin: 0 0 0.5rem;">
                            {{ __($category) }}
                        </h3>
                        <div style="width: 45px; height: 3.5px; border-radius: 9999px; background: {{ $firstItem->color }}; opacity: 0.85;"></div>
                    </div>

                    {{-- SKILL ITEMS (Interactive 3D Glass Badges) --}}
                    <div style="transform: translateZ(25px); -webkit-transform: translateZ(25px); position: relative; z-index: 2; display: flex; flex-direction: column; gap: 0.85rem;">
                        @foreach($items as $item)
                        <div class="skill-item-row" 
                             style="display: flex; align-items: center; justify-content: space-between; padding: 0.8rem 1.1rem; border-radius: 1.1rem; background: #ffffff; border: 1px solid #f1f5f9; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02); transition: all 0.25s ease;"
                             onmouseover="this.style.transform='translateX(6px)'; this.style.borderColor='{{ $item->color }}50'; this.style.background='{{ $item->color }}08'; this.style.boxShadow='0 6px 16px -2px {{ $item->color }}20';"
                             onmouseout="this.style.transform='none'; this.style.borderColor='#f1f5f9'; this.style.background='#ffffff'; this.style.boxShadow='0 2px 6px rgba(15, 23, 42, 0.02)';">
                            
                            <div style="display: flex; align-items: center; gap: 0.85rem;">
                                {{-- 3D Pulsing Dot Indicator --}}
                                <div style="position: relative; width: 10px; height: 10px; flex-shrink: 0;">
                                    <span style="position: absolute; inset: 0; border-radius: 50%; background: {{ $item->color }}; opacity: 0.75; animation: ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;"></span>
                                    <span style="position: relative; display: block; width: 10px; height: 10px; border-radius: 50%; background: {{ $item->color }}; box-shadow: 0 0 8px {{ $item->color }};"></span>
                                </div>
                                <span style="font-family: 'Manrope', sans-serif; font-size: 0.98rem; font-weight: 700; color: #334155; line-height: 1.4;">
                                    {{ __($item->name) }}
                                </span>
                            </div>

                            {{-- Micro Indicator --}}
                            <div style="opacity: 0.7; transform: scale(0.9); flex-shrink: 0; color: {{ $item->color }};">
                                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- CARD FOOTER: 3D Depth Highlight Strip --}}
                    <div style="transform: translateZ(15px); -webkit-transform: translateZ(15px); margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; font-size: 0.78rem; font-weight: 700; color: #94a3b8;">
                        <span style="display: inline-flex; align-items: center; gap: 0.4rem;">
                            <span style="width: 6px; height: 6px; border-radius: 50%; background: {{ $firstItem->color }};"></span>
                            {{ __('Production Ready') }}
                        </span>
                        <span style="color: {{ $firstItem->color }}; font-weight: 800; letter-spacing: 0.05em; font-size: 0.72rem; text-transform: uppercase;">
                            {{ __('Verified') }} ✓
                        </span>
                    </div>

                </div>
            </div>
            @endforeach
        </div>

        {{-- 3D Tech Stack Floating Highlights --}}
        <div style="margin-top: 5rem; padding: 2.25rem 2rem; border-radius: 2rem; background: linear-gradient(135deg, rgba(255,255,255,0.92) 0%, rgba(240,253,250,0.7) 100%); border: 1.5px solid #ccfbf1; box-shadow: 0 20px 45px -10px rgba(13,148,136,0.12); backdrop-filter: blur(12px); text-align: center;">
            <div style="font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.15em; color: #0d9488; margin-bottom: 1.35rem;">
                {{ __('Enterprise Ecosystem & Architecture Stack') }}
            </div>
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.85rem; align-items: center;">
                @foreach([
                    ['name' => 'Linux / Ubuntu', 'icon' => '🐧'],
                    ['name' => 'MikroTik RouterOS', 'icon' => '🌐'],
                    ['name' => 'Proxmox VE', 'icon' => '📦'],
                    ['name' => 'Docker / Containers', 'icon' => '🐳'],
                    ['name' => 'Laravel 12 / PHP 8.4', 'icon' => '⚡'],
                    ['name' => 'Tailwind CSS & Modern UI', 'icon' => '🎨'],
                    ['name' => 'Windows Server / AD', 'icon' => '🏢'],
                    ['name' => 'CCTV & Network NVR', 'icon' => '📹'],
                    ['name' => 'Git / CI-CD DevOps', 'icon' => '🔄']
                ] as $stack)
                <div class="tech-pill-3d" 
                     style="display: inline-flex; align-items: center; gap: 0.55rem; padding: 0.6rem 1.2rem; border-radius: 9999px; background: #ffffff; border: 1.2px solid #e2e8f0; font-size: 0.86rem; font-weight: 800; color: #1e293b; box-shadow: 0 4px 12px rgba(0,0,0,0.04); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); cursor: default;"
                     onmouseover="this.style.transform='translateY(-4px) scale(1.04)'; this.style.boxShadow='0 12px 25px -4px rgba(13,148,136,0.25)'; this.style.borderColor='#2dd4bf';"
                     onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.04)'; this.style.borderColor='#e2e8f0';">
                    <span style="font-size: 1.15rem;">{{ $stack['icon'] }}</span>
                    <span>{{ $stack['name'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

{{-- 3D Interactive Script for Tilt, Glare & Background Particle Mesh --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Interactive 3D Card Tilt with Specular Glare
    const cards = document.querySelectorAll('.skill-card-3d');
    
    cards.forEach(card => {
        const glare = card.querySelector('.card-glare');
        const color = card.getAttribute('data-card-color') || '#0d9488';
        
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            // Calculate 3D tilt angles (max +/- 10 degrees)
            const rotateX = ((y - centerY) / centerY) * -9;
            const rotateY = ((x - centerX) / centerX) * 9;
            
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.025, 1.025, 1.025) translateZ(10px)`;
            card.style.borderColor = color + '60';
            card.style.boxShadow = `0 30px 60px -12px ${color}35, 0 10px 20px -5px rgba(0,0,0,0.05)`;
            
            if (glare) {
                card.style.setProperty('--mouse-x', `${(x / rect.width) * 100}%`);
                card.style.setProperty('--mouse-y', `${(y / rect.height) * 100}%`);
                glare.style.opacity = '1';
            }
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1) translateZ(0px)';
            card.style.borderColor = '#f1f5f9';
            card.style.boxShadow = '0 15px 35px -5px rgba(15, 23, 42, 0.05), 0 0 0 1px rgba(255,255,255,0.8)';
            if (glare) {
                glare.style.opacity = '0';
            }
        });
    });

    // 2. Interactive Lightweight 3D Particle Mesh Canvas
    const canvas = document.getElementById('skills-3d-canvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        const dpr = window.devicePixelRatio || 1;
        
        function resize() {
            if (!canvas.parentElement) return;
            const width = canvas.parentElement.offsetWidth;
            const height = canvas.parentElement.offsetHeight;
            canvas.width = width * dpr;
            canvas.height = height * dpr;
            ctx.scale(dpr, dpr);
        }
        resize();
        window.addEventListener('resize', resize, { passive: true });

        // 3D Particles
        const particles = [];
        const count = 35;
        
        for (let i = 0; i < count; i++) {
            particles.push({
                x: (Math.random() - 0.5) * 1200,
                y: (Math.random() - 0.5) * 800,
                z: Math.random() * 800 + 100, // 3D depth
                vx: (Math.random() - 0.5) * 0.35,
                vy: (Math.random() - 0.5) * 0.35,
                vz: (Math.random() - 0.5) * 0.25,
                radius: Math.random() * 2 + 1.5,
                color: i % 3 === 0 ? 'rgba(13,148,136,' : (i % 3 === 1 ? 'rgba(99,102,241,' : 'rgba(14,165,233,')
            });
        }

        let mouseX = 0, mouseY = 0;
        const section = document.getElementById('skills');
        if (section) {
            section.addEventListener('mousemove', (e) => {
                const rect = section.getBoundingClientRect();
                mouseX = (e.clientX - rect.left - rect.width / 2) * 0.12;
                mouseY = (e.clientY - rect.top - rect.height / 2) * 0.12;
            }, { passive: true });
        }

        const fov = 400; // Field of View

        function animate() {
            const width = canvas.parentElement.offsetWidth;
            const height = canvas.parentElement.offsetHeight;
            ctx.clearRect(0, 0, width, height);
            const cx = width / 2;
            const cy = height / 2;

            // Update & Draw particles
            for (let i = 0; i < particles.length; i++) {
                const p = particles[i];
                p.x += p.vx;
                p.y += p.vy;
                p.z += p.vz;

                // Wrap around 3D box
                if (p.z < 50) p.z = 900;
                if (p.z > 900) p.z = 50;
                if (p.x < -600) p.x = 600;
                if (p.x > 600) p.x = -600;
                if (p.y < -400) p.y = 400;
                if (p.y > 400) p.y = -400;

                // 3D Projection
                const projectedScale = fov / (fov + p.z);
                const projX = (p.x - mouseX * (1000 - p.z) * 0.001) * projectedScale + cx;
                const projY = (p.y - mouseY * (1000 - p.z) * 0.001) * projectedScale + cy;
                const alpha = Math.max(0.1, Math.min(0.65, projectedScale * 1.2));

                ctx.beginPath();
                ctx.arc(projX, projY, p.radius * projectedScale, 0, Math.PI * 2);
                ctx.fillStyle = p.color + alpha + ')';
                ctx.fill();

                // Connect nearby particles with subtle filament lines
                for (let j = i + 1; j < particles.length; j++) {
                    const p2 = particles[j];
                    const p2Scale = fov / (fov + p2.z);
                    const p2X = (p2.x - mouseX * (1000 - p2.z) * 0.001) * p2Scale + cx;
                    const p2Y = (p2.y - mouseY * (1000 - p2.z) * 0.001) * p2Scale + cy;
                    
                    const dist = Math.hypot(projX - p2X, projY - p2Y);
                    if (dist < 120) {
                        ctx.beginPath();
                        ctx.moveTo(projX, projY);
                        ctx.lineTo(p2X, p2Y);
                        ctx.strokeStyle = `rgba(13, 148, 136, ${0.15 * (1 - dist / 120) * projectedScale})`;
                        ctx.lineWidth = 0.8 * projectedScale;
                        ctx.stroke();
                    }
                }
            }

            requestAnimationFrame(animate);
        }

        // Start animation loop
        animate();
    }
});
</script>


{{-- EXPERIENCE (3D CYBER JOURNEY TIMELINE) --}}
<section id="experience" class="pad-section" style="background: radial-gradient(circle at 50% 0%, #ffffff 0%, #f8fafc 50%, #f1f5f9 100%); position: relative; overflow: hidden;" x-data="{ 
    showExp: false, 
    activeExp: {title:'', company:'', period:'', desc:'', details: []},
    activeSector: 'all',
    openExp(title, company, period, desc, details) {
        this.activeExp = {title, company, period, desc, details};
        this.showExp = true;
    }
}" x-init="$watch('showExp', value => { document.body.style.overflow = value ? 'hidden' : 'auto'; })">

    {{-- Subtle 3D Ambient Light Accents --}}
    <div style="position: absolute; top: 10%; right: 5%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(13,148,136,0.09) 0%, transparent 70%); pointer-events: none; filter: blur(60px); z-index: 0;"></div>
    <div style="position: absolute; bottom: 10%; left: 5%; width: 450px; height: 450px; background: radial-gradient(circle, rgba(99,102,241,0.08) 0%, transparent 70%); pointer-events: none; filter: blur(55px); z-index: 0;"></div>

    <div style="max-width: 980px; margin: 0 auto; padding: 0 2rem; position: relative; z-index: 2;">
        
        {{-- Section Header --}}
        <div style="text-align: center; max-width: 780px; margin: 0 auto 3.5rem;">
            <div style="display: inline-flex; align-items: center; gap: 0.6rem; padding: 0.45rem 1.15rem; border-radius: 9999px; background: rgba(255,255,255,0.9); border: 1.5px solid #ccfbf1; box-shadow: 0 4px 15px rgba(13,148,136,0.12); backdrop-filter: blur(10px); margin-bottom: 1.25rem;">
                <span style="width: 8px; height: 8px; border-radius: 50%; background: #0d9488; display: inline-block; box-shadow: 0 0 10px #0d9488; animation: blink 2s infinite;"></span>
                <span style="font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em; color: #0d9488;">{{ __('Career Journey & Leadership') }}</span>
            </div>
            <h2 style="font-family: 'Manrope', sans-serif; font-size: clamp(2.3rem, 5vw, 3.5rem); font-weight: 900; color: #0f172a; line-height: 1.15; letter-spacing: -0.02em; margin-bottom: 1.25rem;">
                {{ __('Professional Career Journey') }}
            </h2>
            <p style="color: #64748b; font-size: 1.12rem; line-height: 1.8; margin-bottom: 2rem;">
                {{ __('A track record of proven IT infrastructure management, enterprise technical support, system automation, and cross-sector leadership.') }}
            </p>

            {{-- Career Milestone Quick Filters --}}
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.65rem; margin-top: 1.5rem;">
                <button type="button" 
                    @click="activeSector = 'all'" 
                    :style="activeSector === 'all' ? 'background:#0d9488; color:#fff; border-color:#0d9488; box-shadow:0 8px 20px rgba(13,148,136,0.3); transform:translateY(-2px);' : 'background:#fff; color:#475569; border-color:#e2e8f0;'"
                    style="font-family:'Manrope',sans-serif; font-size: 0.85rem; font-weight: 700; padding: 0.55rem 1.25rem; border-radius: 9999px; border: 1.5px solid; cursor: pointer; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); display: inline-flex; align-items: center; gap: 0.4rem;">
                    <span>🌟 {{ __('All Journey') }}</span>
                    <span :style="activeSector === 'all' ? 'background:rgba(255,255,255,0.25); color:#fff;' : 'background:#f1f5f9; color:#64748b;'" style="font-size: 0.72rem; padding: 0.15rem 0.55rem; border-radius: 9999px; font-weight: 800;">{{ $experiences->count() }}</span>
                </button>
                <button type="button" 
                    @click="activeSector = 'gov'" 
                    :style="activeSector === 'gov' ? 'background:#0369a1; color:#fff; border-color:#0369a1; box-shadow:0 8px 20px rgba(3,105,161,0.3); transform:translateY(-2px);' : 'background:#fff; color:#475569; border-color:#e2e8f0;'"
                    style="font-family:'Manrope',sans-serif; font-size: 0.85rem; font-weight: 700; padding: 0.55rem 1.25rem; border-radius: 9999px; border: 1.5px solid; cursor: pointer; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); display: inline-flex; align-items: center; gap: 0.4rem;">
                    <span>🏛️ {{ __('Government / Public') }}</span>
                </button>
                <button type="button" 
                    @click="activeSector = 'leadership'" 
                    :style="activeSector === 'leadership' ? 'background:#7f1d1d; color:#fff; border-color:#7f1d1d; box-shadow:0 8px 20px rgba(127,29,29,0.3); transform:translateY(-2px);' : 'background:#fff; color:#475569; border-color:#e2e8f0;'"
                    style="font-family:'Manrope',sans-serif; font-size: 0.85rem; font-weight: 700; padding: 0.55rem 1.25rem; border-radius: 9999px; border: 1.5px solid; cursor: pointer; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); display: inline-flex; align-items: center; gap: 0.4rem;">
                    <span>👑 {{ __('Leadership') }}</span>
                </button>
                <button type="button" 
                    @click="activeSector = 'enterprise'" 
                    :style="activeSector === 'enterprise' ? 'background:#4338ca; color:#fff; border-color:#4338ca; box-shadow:0 8px 20px rgba(67,56,202,0.3); transform:translateY(-2px);' : 'background:#fff; color:#475569; border-color:#e2e8f0;'"
                    style="font-family:'Manrope',sans-serif; font-size: 0.85rem; font-weight: 700; padding: 0.55rem 1.25rem; border-radius: 9999px; border: 1.5px solid; cursor: pointer; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); display: inline-flex; align-items: center; gap: 0.4rem;">
                    <span>🏢 {{ __('Enterprise & Hospitality') }}</span>
                </button>
            </div>
        </div>

        {{-- 3D Timeline Container --}}
        <div style="position: relative; padding: 1rem 0;">
            {{-- Glowing Laser Cyber Conduit Line --}}
            <div class="timeline-conduit" style="position: absolute; left: 24px; top: 2rem; bottom: 2rem; width: 4px; background: linear-gradient(180deg, #0d9488 0%, #14b8a6 25%, #0ea5e9 60%, #6366f1 100%); border-radius: 9999px; box-shadow: 0 0 16px rgba(13,148,136,0.45); z-index: 1;">
                {{-- Dynamic Light Orb traveling down conduit --}}
                <div style="position: absolute; top: 0; left: -3px; width: 10px; height: 40px; background: linear-gradient(180deg, transparent, #ffffff, transparent); border-radius: 9999px; opacity: 0.85; animation: conduitPulse 4s infinite linear;"></div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 2.75rem; position: relative; z-index: 2;">
                @foreach($experiences as $exp)
                @php
                    $companyLower = strtolower($exp->company);
                    $sectorTag = 'enterprise';
                    if (str_contains($companyLower, 'dinas') || str_contains($companyLower, 'pu')) {
                        $sectorTag = 'gov';
                    } elseif ($exp->is_leadership) {
                        $sectorTag = 'leadership';
                    }
                @endphp

                <div x-show="activeSector === 'all' || activeSector === '{{ $sectorTag }}' || (activeSector === 'enterprise' && '{{ $sectorTag }}' !== 'gov')"
                     x-transition:enter="transition ease-out duration-400"
                     x-transition:enter-start="opacity-0 translate-y-6"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="experience-timeline-node"
                     style="position: relative; padding-left: 4.5rem; perspective: 1200px; -webkit-perspective: 1200px;">
                    
                    {{-- 3D Milestone Node Orb --}}
                    <div style="position: absolute; left: 6px; top: 1.75rem; width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.95); border: 2.5px solid {{ $exp->dot_color }}; box-shadow: 0 0 20px {{ $exp->dot_color }}50, 0 4px 10px rgba(0,0,0,0.06); display: flex; align-items: center; justify-content: center; z-index: 3; transition: transform 0.3s ease;">
                        <span style="width: 14px; height: 14px; border-radius: 50%; background: {{ $exp->dot_color }}; display: block; box-shadow: 0 0 10px {{ $exp->dot_color }};"></span>
                    </div>

                    {{-- 3D Interactive Card --}}
                    <div class="exp-card-3d"
                         data-card-color="{{ $exp->dot_color }}"
                         @click="openExp({{ Js::from(__($exp->title)) }}, {{ Js::from($exp->company) }}, {{ Js::from(__($exp->period)) }}, {{ Js::from(__($exp->description)) }}, {{ Js::from(array_map(function($r) { return __($r); }, $exp->responsibilities ?? [])) }})"
                         style="background: linear-gradient(145deg, #ffffff 0%, #fbfdfc 100%);
                                border-radius: 2rem;
                                border: 1.5px solid {{ $exp->is_current ? '#0d9488' : '#f1f5f9' }};
                                padding: 2rem 2.25rem;
                                cursor: pointer;
                                position: relative;
                                transform-style: preserve-3d;
                                -webkit-transform-style: preserve-3d;
                                transition: transform 0.2s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
                                box-shadow: {{ $exp->is_current ? '0 20px 40px -10px rgba(13,148,136,0.18), 0 0 0 1px rgba(13,148,136,0.15)' : '0 12px 30px -6px rgba(15,23,42,0.05), 0 0 0 1px rgba(255,255,255,0.8)' }};
                                overflow: hidden;
                                will-change: transform;">

                        {{-- Dynamic Glare Sheen --}}
                        <div class="exp-glare" style="position: absolute; inset: 0; background: radial-gradient(circle 350px at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(255,255,255,0.85) 0%, rgba(255,255,255,0) 80%); pointer-events: none; opacity: 0; transition: opacity 0.3s ease; mix-blend-mode: overlay; z-index: 5;"></div>

                        {{-- Card Header: Title & Company + Status Pill --}}
                        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 1rem; transform: translateZ(30px); -webkit-transform: translateZ(30px); position: relative; z-index: 2;">
                            <div style="max-width: 70%;">
                                @if($exp->is_leadership)
                                <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 0.6rem; margin-bottom: 0.35rem;">
                                    <h3 style="font-family: 'Manrope', sans-serif; font-size: 1.4rem; font-weight: 800; color: #0f172a; margin: 0; line-height: 1.25;">
                                        {{ __($exp->title) }}
                                    </h3>
                                    <span style="font-size: 0.68rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #fff; background: linear-gradient(135deg, #7f1d1d, #991b1b); padding: 0.25rem 0.65rem; border-radius: 6px; box-shadow: 0 4px 10px rgba(127,29,29,0.3); display: inline-flex; align-items: center; gap: 0.3rem;">
                                        👑 {{ __('Leadership') }}
                                    </span>
                                </div>
                                @else
                                <h3 style="font-family: 'Manrope', sans-serif; font-size: 1.4rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem; line-height: 1.25;">
                                    {{ __($exp->title) }}
                                </h3>
                                @endif
                                
                                <p style="font-size: 1.05rem; font-weight: 700; color: #0d9488; margin: 0; display: inline-flex; align-items: center; gap: 0.45rem;">
                                    <span>🏢 {{ $exp->company }}</span>
                                </p>
                            </div>

                            {{-- Period Badge --}}
                            @if($exp->is_current)
                            <div style="display: inline-flex; align-items: center; gap: 0.5rem; background: linear-gradient(135deg, #0d9488, #14b8a6); color: #fff; padding: 0.45rem 1.15rem; border-radius: 9999px; font-weight: 800; font-size: 0.8rem; box-shadow: 0 6px 16px rgba(13,148,136,0.35); white-space: nowrap;">
                                <span style="width: 7px; height: 7px; border-radius: 50%; background: #fff; animation: blink 1.5s infinite;"></span>
                                <span>{{ __($exp->period) }} ({{ __('Active') }})</span>
                            </div>
                            @else
                            <div style="display: inline-flex; align-items: center; gap: 0.45rem; background: #f8fafc; color: #475569; border: 1.5px solid #e2e8f0; padding: 0.4rem 1rem; border-radius: 9999px; font-weight: 700; font-size: 0.8rem; white-space: nowrap;">
                                <span>📅 {{ __($exp->period) }}</span>
                            </div>
                            @endif
                        </div>

                        {{-- Description --}}
                        <p style="color: #64748b; line-height: 1.75; font-size: 0.98rem; margin: 0 0 1.25rem; transform: translateZ(20px); -webkit-transform: translateZ(20px); position: relative; z-index: 2;">
                            {{ __($exp->description) }}
                        </p>

                        {{-- DIRECT HIGHLIGHT CHIPS (Visible at a glance!) --}}
                        @if(!empty($exp->responsibilities))
                        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.25rem; transform: translateZ(25px); -webkit-transform: translateZ(25px); position: relative; z-index: 2;">
                            @foreach(array_slice($exp->responsibilities, 0, 3) as $resp)
                            <span style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.85rem; border-radius: 8px; background: rgba(240,253,250,0.85); border: 1px solid #ccfbf1; color: #0f766e; font-size: 0.78rem; font-weight: 700;">
                                <span style="color: #0d9488;">✓</span> {{ __($resp) }}
                            </span>
                            @endforeach
                            @if(count($exp->responsibilities) > 3)
                            <span style="display: inline-flex; align-items: center; padding: 0.35rem 0.65rem; border-radius: 8px; background: #f1f5f9; color: #64748b; font-size: 0.75rem; font-weight: 800;">
                                +{{ count($exp->responsibilities) - 3 }} {{ __('more') }}
                            </span>
                            @endif
                        </div>
                        @endif

                        {{-- Card Footer Action --}}
                        <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 1rem; border-top: 1px solid #f1f5f9; transform: translateZ(15px); -webkit-transform: translateZ(15px); position: relative; z-index: 2;">
                            <span style="font-size: 0.78rem; font-weight: 800; color: #0d9488; text-transform: uppercase; letter-spacing: 0.08em; display: inline-flex; align-items: center; gap: 0.45rem;">
                                {{ __('Click to inspect full verified scope') }}
                                <svg style="width: 14px; height: 14px; transition: transform 0.25s ease;" class="exp-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </span>
                            <span style="font-size: 0.75rem; font-weight: 700; color: #94a3b8;">
                                #{{ $loop->iteration }} Milestone
                            </span>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- Detail Modal --}}
    <template x-teleport="body">
        <div x-show="showExp" x-cloak class="fixed inset-0 flex items-center justify-center p-4 sm:p-6" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 99999;">
            {{-- Backdrop --}}
            <div x-show="showExp" 
                x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
                @click="showExp = false" 
                class="absolute inset-0 bg-slate-900/40 backdrop-blur-md" style="z-index: -1;"></div>
            
            {{-- Modal Content --}}
            <div x-show="showExp" 
                x-transition:enter="ease-out duration-400" x-transition:enter-start="opacity-0 scale-95 translate-y-8" x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
                x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-4" 
                class="relative bg-white rounded-[2.5rem] w-full max-w-2xl shadow-2xl flex flex-col max-h-[90vh] mx-auto my-auto border border-slate-100">
                
                <div class="p-8 sm:p-10 overflow-y-auto relative z-10 custom-scrollbar flex-1">
                    <div class="flex justify-between items-start gap-4 mb-6">
                        <div>
                            <h3 class="font-black text-slate-900 text-2xl sm:text-3xl tracking-tight leading-tight uppercase" x-text="activeExp.title"></h3>
                            <p class="text-primary-600 font-bold text-lg mt-1" x-text="activeExp.company"></p>
                        </div>
                        <button @click="showExp = false" class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-all flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    {{-- Date Badge --}}
                    <div style="display:inline-flex; align-items:center; gap:0.5rem; padding:0.35rem 0.85rem; background-color:#f8fafc; border-radius:0.75rem; margin-bottom:2rem; width:max-content; border:1px solid #e2e8f0;">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="text-xs font-bold text-slate-600 uppercase tracking-widest mt-0.5 whitespace-nowrap" x-text="activeExp.period"></span>
                    </div>

                    {{-- Description --}}
                    <p class="text-slate-600 font-medium leading-relaxed mb-8 text-lg" x-text="activeExp.desc"></p>

                    {{-- Responsibilities --}}
                    <div class="mb-4">
                        <h4 class="text-[0.7rem] font-black text-primary-600 uppercase tracking-widest mb-5 flex items-center gap-3">
                            <span class="w-6 h-px bg-primary-200"></span>
                            {{ __('Key Responsibilities & Scope') }}
                        </h4>
                        <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:1rem;">
                            <template x-for="item in activeExp.details" :key="item">
                                <li style="display:flex; align-items:flex-start; gap:1rem;">
                                    <div style="width:24px; height:24px; border-radius:50%; background-color:#f0fdfa; border:1px solid #ccfbf1; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:2px;">
                                        <svg style="width:12px; height:12px; color:#0d9488;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <span style="font-size:0.95rem; font-weight:700; color:#334155; line-height:1.6;" x-text="item"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </template>
</section>

{{-- 3D Experience Tilt Script & Animation Styles --}}
<style>
@keyframes conduitPulse {
    0% { transform: translateY(0); opacity: 0; }
    30% { opacity: 1; }
    70% { opacity: 1; }
    100% { transform: translateY(800px); opacity: 0; }
}
.exp-card-3d:hover .exp-arrow {
    transform: translateX(5px);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const expCards = document.querySelectorAll('.exp-card-3d');
    
    expCards.forEach(card => {
        const glare = card.querySelector('.exp-glare');
        const color = card.getAttribute('data-card-color') || '#0d9488';
        
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = ((y - centerY) / centerY) * -6;
            const rotateY = ((x - centerX) / centerX) * 6;
            
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.015, 1.015, 1.015) translateZ(8px)`;
            card.style.borderColor = color + '60';
            card.style.boxShadow = `0 25px 50px -10px ${color}30, 0 10px 20px -5px rgba(0,0,0,0.05)`;
            
            if (glare) {
                card.style.setProperty('--mouse-x', `${(x / rect.width) * 100}%`);
                card.style.setProperty('--mouse-y', `${(y / rect.height) * 100}%`);
                glare.style.opacity = '1';
            }
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1) translateZ(0px)';
            card.style.borderColor = card.closest('.experience-timeline-node').querySelector('.exp-card-3d').getAttribute('data-card-color') === '#0d9488' ? '#0d9488' : '#f1f5f9';
            card.style.boxShadow = '0 12px 30px -6px rgba(15,23,42,0.05), 0 0 0 1px rgba(255,255,255,0.8)';
            if (glare) {
                glare.style.opacity = '0';
            }
        });
    });
});
</script>


{{-- PORTFOLIO (3D INTERACTIVE PROJECT SHOWCASE DECK) --}}
<section id="portfolio" class="pad-section" style="background: radial-gradient(circle at 50% 0%, #f0fdfa 0%, #ffffff 40%, #f8fafc 100%); position: relative; overflow: hidden;" x-data="{ 
    showProj: false, 
    activeProj: {name:'', desc:'', tags:[], gradient:'', url:''},
    activeCategory: 'all',
    openProj(name, desc, tags, gradient, url) {
        this.activeProj = {name, desc, tags, gradient, url};
        this.showProj = true;
    }
}" x-init="$watch('showProj', value => { document.body.style.overflow = value ? 'hidden' : 'auto'; })">

    {{-- Subtle Ambient 3D Glows --}}
    <div style="position: absolute; top: -5%; left: 10%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(13,148,136,0.12) 0%, transparent 70%); pointer-events: none; filter: blur(55px); z-index: 0;"></div>
    <div style="position: absolute; bottom: 5%; right: 10%; width: 480px; height: 480px; background: radial-gradient(circle, rgba(99,102,241,0.10) 0%, transparent 70%); pointer-events: none; filter: blur(60px); z-index: 0;"></div>

    <div style="max-width: 1240px; margin: 0 auto; padding: 0 2rem; position: relative; z-index: 2;">
        
        {{-- Section Header --}}
        <div style="text-align: center; max-width: 780px; margin: 0 auto 3.5rem;">
            <div style="display: inline-flex; align-items: center; gap: 0.6rem; padding: 0.45rem 1.15rem; border-radius: 9999px; background: rgba(255,255,255,0.9); border: 1.5px solid #ccfbf1; box-shadow: 0 4px 15px rgba(13,148,136,0.12); backdrop-filter: blur(10px); margin-bottom: 1.25rem;">
                <span style="width: 8px; height: 8px; border-radius: 50%; background: #0d9488; display: inline-block; box-shadow: 0 0 10px #0d9488; animation: blink 2s infinite;"></span>
                <span style="font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em; color: #0d9488;">{{ __('Featured Engineering & Solutions') }}</span>
            </div>
            <h2 style="font-family: 'Manrope', sans-serif; font-size: clamp(2.3rem, 5vw, 3.5rem); font-weight: 900; color: #0f172a; line-height: 1.15; letter-spacing: -0.02em; margin-bottom: 1.25rem;">
                {{ __('Featured Projects & Architecture') }}
            </h2>
            <p style="color: #64748b; font-size: 1.12rem; line-height: 1.8; margin-bottom: 2rem;">
                {{ __('A showcase of production-ready systems, spanning enterprise application development, campus-wide network overhauls, and high-availability infrastructure.') }}
            </p>

            {{-- Interactive Category Filter Pills --}}
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.65rem; margin-top: 1.5rem;">
                <button type="button" 
                    @click="activeCategory = 'all'" 
                    :style="activeCategory === 'all' ? 'background:#0d9488; color:#fff; border-color:#0d9488; box-shadow:0 8px 20px rgba(13,148,136,0.3); transform:translateY(-2px);' : 'background:#fff; color:#475569; border-color:#e2e8f0;'"
                    style="font-family:'Manrope',sans-serif; font-size: 0.85rem; font-weight: 700; padding: 0.55rem 1.25rem; border-radius: 9999px; border: 1.5px solid; cursor: pointer; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); display: inline-flex; align-items: center; gap: 0.4rem;">
                    <span>⚡ {{ __('All Projects') }}</span>
                    <span :style="activeCategory === 'all' ? 'background:rgba(255,255,255,0.25); color:#fff;' : 'background:#f1f5f9; color:#64748b;'" style="font-size: 0.72rem; padding: 0.15rem 0.55rem; border-radius: 9999px; font-weight: 800;">{{ $projects->count() }}</span>
                </button>
                <button type="button" 
                    @click="activeCategory = 'software'" 
                    :style="activeCategory === 'software' ? 'background:#0f766e; color:#fff; border-color:#0f766e; box-shadow:0 8px 20px rgba(15,118,110,0.3); transform:translateY(-2px);' : 'background:#fff; color:#475569; border-color:#e2e8f0;'"
                    style="font-family:'Manrope',sans-serif; font-size: 0.85rem; font-weight: 700; padding: 0.55rem 1.25rem; border-radius: 9999px; border: 1.5px solid; cursor: pointer; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); display: inline-flex; align-items: center; gap: 0.4rem;">
                    <span>💻 {{ __('Web & Software Systems') }}</span>
                    <span :style="activeCategory === 'software' ? 'background:rgba(255,255,255,0.25); color:#fff;' : 'background:#f1f5f9; color:#64748b;'" style="font-size: 0.72rem; padding: 0.15rem 0.55rem; border-radius: 9999px; font-weight: 800;">2</span>
                </button>
                <button type="button" 
                    @click="activeCategory = 'network'" 
                    :style="activeCategory === 'network' ? 'background:#0284c7; color:#fff; border-color:#0284c7; box-shadow:0 8px 20px rgba(2,132,199,0.3); transform:translateY(-2px);' : 'background:#fff; color:#475569; border-color:#e2e8f0;'"
                    style="font-family:'Manrope',sans-serif; font-size: 0.85rem; font-weight: 700; padding: 0.55rem 1.25rem; border-radius: 9999px; border: 1.5px solid; cursor: pointer; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); display: inline-flex; align-items: center; gap: 0.4rem;">
                    <span>🌐 {{ __('Infrastructure & Network') }}</span>
                    <span :style="activeCategory === 'network' ? 'background:rgba(255,255,255,0.25); color:#fff;' : 'background:#f1f5f9; color:#64748b;'" style="font-size: 0.72rem; padding: 0.15rem 0.55rem; border-radius: 9999px; font-weight: 800;">1</span>
                </button>
                <button type="button" 
                    @click="activeCategory = 'cctv'" 
                    :style="activeCategory === 'cctv' ? 'background:#4f46e5; color:#fff; border-color:#4f46e5; box-shadow:0 8px 20px rgba(79,70,229,0.3); transform:translateY(-2px);' : 'background:#fff; color:#475569; border-color:#e2e8f0;'"
                    style="font-family:'Manrope',sans-serif; font-size: 0.85rem; font-weight: 700; padding: 0.55rem 1.25rem; border-radius: 9999px; border: 1.5px solid; cursor: pointer; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); display: inline-flex; align-items: center; gap: 0.4rem;">
                    <span>🛡️ {{ __('Surveillance & Security') }}</span>
                    <span :style="activeCategory === 'cctv' ? 'background:rgba(255,255,255,0.25); color:#fff;' : 'background:#f1f5f9; color:#64748b;'" style="font-size: 0.72rem; padding: 0.15rem 0.55rem; border-radius: 9999px; font-weight: 800;">1</span>
                </button>
            </div>
        </div>

        {{-- 3D Project Cards Grid Deck --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 2.5rem; perspective: 1200px; -webkit-perspective: 1200px;">
            @foreach($projects as $p)
            @php
                $pNameLower = strtolower($p->name);
                $pCat = 'software';
                $mockupType = 'dashboard';
                $accentColor = '#0d9488';
                $badgeText = 'Production';

                if (str_contains($pNameLower, 'cctv') || str_contains($pNameLower, 'surveillance')) {
                    $pCat = 'cctv';
                    $mockupType = 'cctv';
                    $accentColor = '#6366f1';
                    $badgeText = 'Surveillance';
                } elseif (str_contains($pNameLower, 'network') || str_contains($pNameLower, 'campus') || str_contains($pNameLower, 'overhaul')) {
                    $pCat = 'network';
                    $mockupType = 'network';
                    $accentColor = '#0ea5e9';
                    $badgeText = 'Infrastructure';
                } elseif (str_contains($pNameLower, 'helpdesk') || str_contains($pNameLower, 'portal')) {
                    $pCat = 'software';
                    $mockupType = 'helpdesk';
                    $accentColor = '#0f766e';
                    $badgeText = 'Helpdesk SLA';
                } else {
                    $pCat = 'software';
                    $mockupType = 'dashboard';
                    $accentColor = '#0d9488';
                    $badgeText = 'Enterprise';
                }
            @endphp

            <div x-show="activeCategory === 'all' || activeCategory === '{{ $pCat }}'"
                 x-transition:enter="transition ease-out duration-400"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-6"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="project-card-3d-wrapper"
                 style="perspective: 1200px; -webkit-perspective: 1200px;">

                <div class="project-card-3d"
                     data-card-color="{{ $accentColor }}"
                     @click="openProj({{ Js::from(__($p->name)) }}, {{ Js::from(__($p->description)) }}, {{ Js::from($p->tags ?? []) }}, {{ Js::from($p->gradient) }}, {{ Js::from($p->url ?? '#') }})"
                     style="background: linear-gradient(145deg, #ffffff 0%, #fbfdfc 100%);
                            border-radius: 2.25rem;
                            border: 1.5px solid #f1f5f9;
                            cursor: pointer;
                            position: relative;
                            transform-style: preserve-3d;
                            -webkit-transform-style: preserve-3d;
                            transition: transform 0.2s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
                            box-shadow: 0 15px 35px -5px rgba(15,23,42,0.06), 0 0 0 1px rgba(255,255,255,0.8);
                            overflow: hidden;
                            display: flex;
                            flex-direction: column;
                            height: 100%;
                            will-change: transform;">

                    {{-- Specular Glare Layer --}}
                    <div class="proj-glare" style="position: absolute; inset: 0; background: radial-gradient(circle 350px at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(255,255,255,0.85) 0%, rgba(255,255,255,0) 80%); pointer-events: none; opacity: 0; transition: opacity 0.3s ease; mix-blend-mode: overlay; z-index: 6;"></div>

                    {{-- 3D THEMED HEADER PREVIEW (Height: 210px) --}}
                    <div style="height: 210px; background: {{ $p->gradient }}; position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; padding: 1.25rem; border-top-left-radius: 2.25rem; border-top-right-radius: 2.25rem;">
                        
                        {{-- Background Grid Overlay --}}
                        <div style="position: absolute; inset: 0; background-image: radial-gradient(rgba(255,255,255,0.2) 1px, transparent 1px); background-size: 16px 16px; opacity: 0.6; pointer-events: none;"></div>

                        {{-- Top Window Bar --}}
                        <div style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 2;">
                            <div style="display: flex; gap: 0.35rem; align-items: center; background: rgba(0,0,0,0.2); padding: 0.3rem 0.6rem; border-radius: 9999px; backdrop-filter: blur(4px);">
                                <span style="width: 7px; height: 7px; border-radius: 50%; background: #ef4444;"></span>
                                <span style="width: 7px; height: 7px; border-radius: 50%; background: #eab308;"></span>
                                <span style="width: 7px; height: 7px; border-radius: 50%; background: #22c55e;"></span>
                            </div>
                            <span style="font-size: 0.68rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #fff; background: rgba(255,255,255,0.25); padding: 0.25rem 0.75rem; border-radius: 9999px; backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.4);">
                                {{ $badgeText }}
                            </span>
                        </div>

                        {{-- CENTER: 3D Themed Mockup Visual Element --}}
                        <div style="transform: translateZ(40px); -webkit-transform: translateZ(40px); position: relative; z-index: 3; display: flex; align-items: center; justify-content: center; height: 100%;">
                            
                            @if($mockupType === 'dashboard')
                            {{-- Enterprise Asset Mockup --}}
                            <div style="background: rgba(255,255,255,0.92); backdrop-filter: blur(10px); border-radius: 1.25rem; padding: 0.85rem 1.25rem; box-shadow: 0 15px 30px rgba(0,0,0,0.25); border: 1px solid rgba(255,255,255,0.8); display: flex; align-items: center; gap: 1rem; max-width: 90%;">
                                <div style="width: 44px; height: 44px; border-radius: 0.85rem; background: #0d9488; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 6px 14px rgba(13,148,136,0.4);">
                                    <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>
                                <div>
                                    <div style="font-size: 0.85rem; font-weight: 800; color: #0f172a;">IT Asset Lifecycle</div>
                                    <div style="font-size: 0.72rem; font-weight: 700; color: #0d9488;">⚡ 500+ Assets • Realtime</div>
                                </div>
                            </div>

                            @elseif($mockupType === 'network')
                            {{-- Campus Network Mockup --}}
                            <div style="background: rgba(255,255,255,0.92); backdrop-filter: blur(10px); border-radius: 1.25rem; padding: 0.85rem 1.25rem; box-shadow: 0 15px 30px rgba(0,0,0,0.25); border: 1px solid rgba(255,255,255,0.8); display: flex; align-items: center; gap: 1rem; max-width: 90%;">
                                <div style="width: 44px; height: 44px; border-radius: 0.85rem; background: #0284c7; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 6px 14px rgba(2,132,199,0.4);">
                                    <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
                                </div>
                                <div>
                                    <div style="font-size: 0.85rem; font-weight: 800; color: #0f172a;">VLAN & Core Router</div>
                                    <div style="font-size: 0.72rem; font-weight: 700; color: #0284c7;">🌐 Multi-Building Overhaul</div>
                                </div>
                            </div>

                            @elseif($mockupType === 'cctv')
                            {{-- Remote CCTV Mockup --}}
                            <div style="background: rgba(15,23,42,0.92); backdrop-filter: blur(10px); border-radius: 1.25rem; padding: 0.85rem 1.25rem; box-shadow: 0 15px 30px rgba(0,0,0,0.35); border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; gap: 1rem; max-width: 90%;">
                                <div style="width: 44px; height: 44px; border-radius: 0.85rem; background: #4f46e5; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 6px 14px rgba(79,70,229,0.5);">
                                    <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <div style="font-size: 0.85rem; font-weight: 800; color: #f8fafc;">64-Channel NVR</div>
                                    <div style="font-size: 0.72rem; font-weight: 700; color: #a5b4fc;">🔴 24/7 Secure VPN Stream</div>
                                </div>
                            </div>

                            @else
                            {{-- Helpdesk SLA Mockup --}}
                            <div style="background: rgba(255,255,255,0.92); backdrop-filter: blur(10px); border-radius: 1.25rem; padding: 0.85rem 1.25rem; box-shadow: 0 15px 30px rgba(0,0,0,0.25); border: 1px solid rgba(255,255,255,0.8); display: flex; align-items: center; gap: 1rem; max-width: 90%;">
                                <div style="width: 44px; height: 44px; border-radius: 0.85rem; background: #0f766e; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 6px 14px rgba(15,118,110,0.4);">
                                    <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div>
                                    <div style="font-size: 0.85rem; font-weight: 800; color: #0f172a;">Ticketing & SLA</div>
                                    <div style="font-size: 0.72rem; font-weight: 700; color: #0f766e;">⚡ 30% Efficiency SLA</div>
                                </div>
                            </div>
                            @endif

                        </div>

                        {{-- Bottom Floating Glow --}}
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 40px; background: linear-gradient(180deg, transparent, rgba(0,0,0,0.15)); pointer-events: none;"></div>
                    </div>

                    {{-- CARD CONTENT BODY --}}
                    <div style="padding: 2rem 2.25rem; flex: 1; display: flex; flex-direction: column;">
                        
                        {{-- Tech Badges (translateZ: 25px) --}}
                        <div style="display: flex; flex-wrap: wrap; gap: 0.45rem; margin-bottom: 1.25rem; transform: translateZ(25px); -webkit-transform: translateZ(25px); position: relative; z-index: 2;">
                            @foreach($p->tags ?? [] as $tag)
                            <span style="font-size: 0.72rem; font-weight: 800; color: {{ $accentColor }}; background: {{ $accentColor }}12; border: 1px solid {{ $accentColor }}30; padding: 0.3rem 0.8rem; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.05em;">
                                {{ $tag }}
                            </span>
                            @endforeach
                        </div>

                        {{-- Project Title (translateZ: 30px) --}}
                        <h3 style="font-family: 'Manrope', sans-serif; font-size: 1.45rem; font-weight: 800; color: #0f172a; margin-bottom: 0.75rem; line-height: 1.25; transform: translateZ(30px); -webkit-transform: translateZ(30px); position: relative; z-index: 2;">
                            {{ __($p->name) }}
                        </h3>

                        {{-- Project Description (translateZ: 20px) --}}
                        <p style="font-size: 0.95rem; color: #64748b; line-height: 1.65; margin-bottom: 1.75rem; flex: 1; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; transform: translateZ(20px); -webkit-transform: translateZ(20px); position: relative; z-index: 2;">
                            {{ __($p->description) }}
                        </p>

                        {{-- Highlights Strip --}}
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; font-size: 0.78rem; font-weight: 700; color: #94a3b8; transform: translateZ(22px); -webkit-transform: translateZ(22px); position: relative; z-index: 2;">
                            <span style="display: inline-flex; align-items: center; gap: 0.35rem; color: #0f766e;">
                                <span>✓</span> {{ __('Verified Architecture') }}
                            </span>
                            <span style="display: inline-flex; align-items: center; gap: 0.35rem; color: #0f766e;">
                                <span>⚡</span> {{ __('High SLA') }}
                            </span>
                        </div>

                        {{-- Action Footer (translateZ: 25px) --}}
                        <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 1.25rem; border-top: 1px solid #f1f5f9; transform: translateZ(25px); -webkit-transform: translateZ(25px); position: relative; z-index: 2;">
                            <span style="font-size: 0.85rem; font-weight: 800; color: {{ $accentColor }}; text-transform: uppercase; letter-spacing: 0.06em; display: inline-flex; align-items: center; gap: 0.5rem;">
                                {{ __('Explore Architecture') }}
                                <svg style="width: 16px; height: 16px; transition: transform 0.25s ease;" class="proj-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </span>
                            <span style="width: 32px; height: 32px; border-radius: 50%; background: {{ $accentColor }}15; color: {{ $accentColor }}; display: flex; align-items: center; justify-content: center; font-size: 0.85rem;">
                                ↗
                            </span>
                        </div>

                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>

    {{-- Project Detail Modal --}}
    <template x-teleport="body">
        <div x-show="showProj" x-cloak class="fixed inset-0 flex items-center justify-center p-4 sm:p-6" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 99999;">
            {{-- Backdrop --}}
            <div x-show="showProj" 
                x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
                @click="showProj = false" 
                class="absolute inset-0 bg-slate-900/40 backdrop-blur-md" style="z-index: -1;"></div>
            
            {{-- Modal Content --}}
            <div x-show="showProj" 
                x-transition:enter="ease-out duration-400" x-transition:enter-start="opacity-0 scale-95 translate-y-8" x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
                x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-4" 
                class="relative bg-white rounded-[2.5rem] w-full max-w-2xl shadow-2xl flex flex-col max-h-[90vh] mx-auto my-auto overflow-hidden border border-slate-100">
                
                <div class="p-8 sm:p-10 overflow-y-auto relative z-10 custom-scrollbar flex-1">
                    {{-- Header Accent --}}
                    <div :style="'background:' + activeProj.gradient" style="position:absolute;top:0;left:0;right:0;height:6px;opacity:0.85;"></div>

                    <div class="flex justify-between items-start gap-4 mb-8 pt-2">
                        <div>
                            <h3 class="font-black text-slate-900 text-2xl sm:text-3xl tracking-tight leading-tight uppercase" x-text="activeProj.name"></h3>
                            <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-top:0.75rem;">
                                <template x-for="tag in activeProj.tags" :key="tag">
                                    <span style="font-size:0.68rem;font-weight:800;color:#0d9488;background:#f0fdfa;padding:0.25rem 0.75rem;border-radius:0.5rem;border:1px solid #ccfbf1;text-transform:uppercase;" x-text="tag"></span>
                                </template>
                            </div>
                        </div>
                        <button @click="showProj = false" class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-all flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    {{-- Description Section --}}
                    <div class="mb-10">
                        <h4 class="text-[0.7rem] font-black text-primary-600 uppercase tracking-widest mb-4 flex items-center gap-3">
                            <span class="w-6 h-px bg-primary-200"></span>
                            {{ __('Project Overview & Scope') }}
                        </h4>
                        <p class="text-slate-600 font-medium leading-relaxed text-lg" style="white-space:pre-wrap;" x-text="activeProj.desc"></p>
                    </div>

                    {{-- Action Footer --}}
                    <div style="display:flex;gap:1rem;padding-top:2rem;border-top:1px solid #f1f5f9;">
                        <template x-if="activeProj.url && activeProj.url !== '#'">
                            <a :href="activeProj.url" target="_blank" style="flex:2;background:#0d9488;color:#fff;text-align:center;padding:1.1rem;border-radius:1.25rem;font-weight:800;font-size:0.95rem;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:0.75rem;box-shadow:0 10px 25px rgba(13,148,136,0.25);">
                                <svg style="width:18px;height:18px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                {{ __('Visit Live Project') }}
                            </a>
                        </template>
                        <template x-if="!activeProj.url || activeProj.url === '#'">
                            <div style="flex:2;background:#f0fdfa;color:#0f766e;text-align:center;padding:1.1rem;border-radius:1.25rem;font-weight:800;font-size:0.9rem;border:1px solid #ccfbf1;display:flex;align-items:center;justify-content:center;gap:0.5rem;">
                                <span>🔒</span> {{ __('Internal Enterprise System / On-Premise') }}
                            </div>
                        </template>
                        <button @click="showProj = false" style="flex:1;background:#f8fafc;color:#475569;text-align:center;padding:1.1rem;border-radius:1.25rem;font-weight:800;font-size:0.95rem;border:1px solid #e2e8f0;cursor:pointer;">
                            {{ __('Close') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</section>

{{-- 3D Portfolio Tilt Script --}}
<style>
.project-card-3d:hover .proj-arrow {
    transform: translateX(6px);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const projCards = document.querySelectorAll('.project-card-3d');
    
    projCards.forEach(card => {
        const glare = card.querySelector('.proj-glare');
        const color = card.getAttribute('data-card-color') || '#0d9488';
        
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = ((y - centerY) / centerY) * -7;
            const rotateY = ((x - centerX) / centerX) * 7;
            
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02) translateZ(10px)`;
            card.style.borderColor = color + '55';
            card.style.boxShadow = `0 30px 60px -10px ${color}30, 0 10px 20px -5px rgba(0,0,0,0.05)`;
            
            if (glare) {
                card.style.setProperty('--mouse-x', `${(x / rect.width) * 100}%`);
                card.style.setProperty('--mouse-y', `${(y / rect.height) * 100}%`);
                glare.style.opacity = '1';
            }
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1) translateZ(0px)';
            card.style.borderColor = '#f1f5f9';
            card.style.boxShadow = '0 15px 35px -5px rgba(15, 23, 42, 0.06), 0 0 0 1px rgba(255,255,255,0.8)';
            if (glare) {
                glare.style.opacity = '0';
            }
        });
    });
});
</script>


{{-- CONTACT --}}
<section id="contact" class="pad-section" style="background:linear-gradient(135deg,#0f766e,#0d9488 50%,#0ea5e9);">
    <div style="max-width:680px;margin:0 auto;padding:0 2rem;text-align:center;">
        <span style="font-size:0.78rem;font-weight:800;letter-spacing:0.12em;text-transform:uppercase;color:#99f6e4;display:block;margin-bottom:0.5rem;">{{ __('Let\'s Connect') }}</span>
        <h2 style="font-size:clamp(2rem,4vw,3rem);font-weight:900;color:#fff;line-height:1.1;margin-bottom:1.25rem;">{{ __('Got a Project in Mind?') }}</h2>
        <p style="color:#99f6e4;font-size:1.05rem;line-height:1.7;margin-bottom:2.5rem;">{{ __('Whether it\'s infrastructure, software development, or network engineering — I\'d love to help you get it done.') }}</p>
        <div style="display:flex;flex-wrap:wrap;gap:1rem;justify-content:center;">
            <a href="mailto:{{ $settings['contact_email'] ?? 'yoga@example.com' }}" style="background:#fff;color:#0d9488;padding:0.9rem 1.9rem;border-radius:9999px;font-weight:800;font-size:0.95rem;text-decoration:none;display:inline-flex;align-items:center;gap:0.55rem;box-shadow:0 10px 30px rgba(0,0,0,0.15);transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
                <svg style="width:18px;height:18px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                {{ __('Send Email') }}
            </a>
            @if(!empty($settings['whatsapp_number']))
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp_number']) }}" target="_blank" style="background:#25d366;color:#fff;padding:0.9rem 1.9rem;border-radius:9999px;font-weight:800;font-size:0.95rem;text-decoration:none;display:inline-flex;align-items:center;gap:0.55rem;box-shadow:0 10px 30px rgba(37,211,102,0.2);transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
                <svg style="width:18px;height:18px;" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.313 1.592 5.448 0 9.886-4.438 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.438-9.89 9.886-.001 2.106.635 3.557 1.684 5.365l-1.012 3.7 3.897-1.021zm11.238-7.834c.303.151.303.454.151.758-.151.302-.605.454-1.059.605-.454.151-.908.303-1.362.454-1.512.605-2.571-1.21-3.025-1.512-.454-.303-.908-.454-1.21-.605-.303-.151-.605-.303-.908-.454-.303-.151-.605-.303-.454-.454s.151-.303.454-.454c.303-.151.605-.303.908-.454.303-.151.605-.151.757-.151s.303.151.303.454c.151.303.605 1.512.605 1.664.001.151.151.303 0 .454-.151.151-.303.303-.454.454-.151.151-.303.303-.151.454.303.454 1.21 2.118 2.723 2.572.454.151.908.151 1.21 0 .303-.151.605-.605.757-1.059.151-.454.454-.757.605-.757.151 0 .454.151.908.303z"/></svg>
                WhatsApp
            </a>
            @endif
            <a href="{{ $settings['linkedin_url'] ?? 'https://linkedin.com' }}" target="_blank" style="background:rgba(255,255,255,0.15);color:#fff;padding:0.9rem 1.9rem;border-radius:9999px;font-weight:800;font-size:0.95rem;text-decoration:none;border:2px solid rgba(255,255,255,0.4);display:inline-flex;align-items:center;gap:0.55rem;transition:background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                <svg style="width:18px;height:18px;" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                {{ __('LinkedIn') }}
            </a>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer style="background:#f8fafc;padding:3rem 0;border-top:1px solid #e2e8f0;">
    <div style="max-width:1200px;margin:0 auto;padding:0 2rem;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:2rem;">
        {{-- Brand --}}
        <div style="font-family:'Manrope',sans-serif;font-size:1.25rem;font-weight:800;color:#0d9488;">
            {{ $settings['site_name'] ?? 'Yoga Aris Purwanto' }}
        </div>

        {{-- Nav --}}
        <nav style="display:flex;gap:1.5rem;align-items:center;">
            <a href="#hero" style="color:#64748b;text-decoration:none;font-weight:600;font-size:0.9rem;transition:color 0.2s;" onmouseover="this.style.color='#0d9488'" onmouseout="this.style.color='#64748b'">{{ __('Home') }}</a>
            <a href="#skills" style="color:#64748b;text-decoration:none;font-weight:600;font-size:0.9rem;transition:color 0.2s;" onmouseover="this.style.color='#0d9488'" onmouseout="this.style.color='#64748b'">{{ __('Skills') }}</a>
            <a href="#experience" style="color:#64748b;text-decoration:none;font-weight:600;font-size:0.9rem;transition:color 0.2s;" onmouseover="this.style.color='#0d9488'" onmouseout="this.style.color='#64748b'">{{ __('Experience') }}</a>
            <a href="#portfolio" style="color:#64748b;text-decoration:none;font-weight:600;font-size:0.9rem;transition:color 0.2s;" onmouseover="this.style.color='#0d9488'" onmouseout="this.style.color='#64748b'">{{ __('Portfolio') }}</a>
            <a href="#contact" style="color:#64748b;text-decoration:none;font-weight:600;font-size:0.9rem;transition:color 0.2s;" onmouseover="this.style.color='#0d9488'" onmouseout="this.style.color='#64748b'">{{ __('Contact') }}</a>
        </nav>

        {{-- Copyright --}}
        <div style="color:#64748b;font-size:0.9rem;font-weight:500;">
            &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Yoga Aris Purwanto' }}. {{ __('All rights reserved.') }}
        </div>
    </div>
</footer>

@if(!empty($settings['whatsapp_number']))
<a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp_number']) }}" 
   target="_blank" 
   style="position:fixed;bottom:2rem;right:2rem;z-index:9999;width:3.5rem;height:3.5rem;background:#25d366;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 25px rgba(37,211,102,0.4);transition:all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);text-decoration:none;"
   onmouseover="this.style.transform='scale(1.1) translateY(-5px)';this.style.boxShadow='0 15px 35px rgba(37,211,102,0.5)';"
   onmouseout="this.style.transform='scale(1) translateY(0)';this.style.boxShadow='0 10px 25px rgba(37,211,102,0.4)';"
>
    <svg style="width:28px;height:28px;" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.313 1.592 5.448 0 9.886-4.438 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.438-9.89 9.886-.001 2.106.635 3.557 1.684 5.365l-1.012 3.7 3.897-1.021zm11.238-7.834c.303.151.303.454.151.758-.151.302-.605.454-1.059.605-.454.151-.908.303-1.362.454-1.512.605-2.571-1.21-3.025-1.512-.454-.303-.908-.454-1.21-.605-.303-.151-.605-.303-.908-.454-.303-.151-.454-.303-.454-.454s.151-.303.454-.454c.303-.151.605-.303.908-.454.303-.151.605-.303.908-.454.303-.151.605-.151.757-.151s.303.151.303.454c.151.303.605 1.512.605 1.664.001.151.151.303 0 .454-.151.151-.303.303-.454.454-.151.151-.303.303-.151.454.303.454 1.21 2.118 2.723 2.572.454.151.908.151 1.21 0 .303-.151.605-.605.757-1.059.151-.454.454-.757.605-.757.151 0 .454.151.908.303z"/></svg>
</a>
@endif

@livewireScripts
</body>
</html>

@endsection
