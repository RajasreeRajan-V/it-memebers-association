@extends('investment.layout')
@section('title', 'Investment preferences')

@section('content')
@php
    $sel = fn ($k) => old($k, $profile->$k ?? []) ?: [];
@endphp

<style>
    .sp{
        --blue:#1d4ed8;--blue-h:#1e40af;--blue-d:#1e3a8a;--blue-t:#eff4ff;--blue-b:#c7d7fb;
        --ink:#0f172a;--text:#334155;--muted:#64748b;
        --line:#e2e8f0;--bg:#f8fafc;--ok:#16a34a;--bad:#dc2626;--warn:#92400e;
        font-family:inherit;color:var(--ink);
    }
    .sp *{box-sizing:border-box}
    .sp input,.sp textarea,.sp button{font-family:inherit}

    .sp-shell{display:grid;grid-template-columns:340px minmax(0,1fr);border-radius:16px;overflow:hidden;border:1px solid var(--line);background:#fff;box-shadow:0 1px 3px rgba(15,23,42,.06)}

    /* ───────── Left summary panel ───────── */
    .sp-left{background:#f5f8ff;color:var(--ink);padding:34px 28px;position:relative;border-right:1px solid var(--line)}
    .sp-left-in{position:sticky;top:20px}
    .sp-logo{width:46px;height:46px;border-radius:12px;background:var(--blue);color:#fff;display:grid;place-items:center;font-size:19px;margin-bottom:20px}
    .sp-left h1{margin:0;font-size:24px;line-height:1.25;font-weight:650;letter-spacing:-.015em}
    .sp-left > .sp-left-in > p{margin:10px 0 0;font-size:14px;line-height:1.6;color:var(--muted)}
    .sp-priv{display:flex;align-items:center;gap:8px;margin-top:16px;font-size:12.5px;color:var(--muted)}
    .sp-priv i{color:var(--blue)}

    .sp-sum{margin-top:28px;padding-top:22px;border-top:1px solid var(--line)}
    .sp-sum h3{margin:0 0 14px;font-size:11px;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:var(--muted)}
    .sp-s{margin-bottom:16px}
    .sp-s-t{display:flex;justify-content:space-between;align-items:center;font-size:13px;font-weight:600;margin-bottom:8px}
    .sp-s-t b{font-weight:600;font-size:12px;background:#fff;border:1px solid var(--line);color:var(--blue);border-radius:999px;padding:2px 9px}
    .sp-tags{display:flex;flex-wrap:wrap;gap:6px}
    .sp-tags span{font-size:12px;font-weight:500;background:#fff;color:var(--blue);border:1px solid var(--blue-b);border-radius:6px;padding:3px 9px}
    .sp-tags em{font-style:normal;font-size:12.5px;color:#94a3b8}
    .sp-tags .more{background:var(--blue-t);color:var(--blue-h)}
    .sp-range{color:var(--blue);font-size:20px;font-weight:650;letter-spacing:-.01em;font-variant-numeric:tabular-nums}

    /* ───────── Right form ───────── */
    .sp-right{padding:30px 34px 0;min-width:0;display:flex;flex-direction:column}
    .sp-acc{border:1px solid var(--line);border-radius:12px;margin-bottom:12px;background:#fff;transition:border-color .15s}
    .sp-acc.open{border-color:var(--blue-b)}
    .sp-ah{
        display:flex;align-items:center;gap:14px;width:100%;border:0;background:transparent;cursor:pointer;text-align:left;
        padding:16px 18px;color:var(--ink);
    }
    .sp-ah:focus-visible{outline:2px solid var(--blue);outline-offset:-2px;border-radius:12px}
    .sp-ai{width:36px;height:36px;border-radius:10px;background:var(--blue-t);color:var(--blue);display:grid;place-items:center;font-size:14px;flex:none}
    .sp-at{flex:1;min-width:0}
    .sp-at b{display:block;font-size:15px;font-weight:650}
    .sp-at small{display:block;margin-top:2px;font-size:12.5px;color:var(--muted)}
    .sp-badge{font-size:12px;font-weight:600;color:var(--muted);background:var(--bg);border:1px solid var(--line);border-radius:999px;padding:3px 11px;white-space:nowrap}
    .sp-badge.on{background:var(--blue);border-color:var(--blue);color:#fff}
    .sp-chev{color:var(--muted);font-size:12px;transition:transform .2s;flex:none}
    .sp-acc.open .sp-chev{transform:rotate(180deg)}
    .sp-ab{display:none;padding:4px 18px 20px}
    .sp-acc.open .sp-ab{display:block}

    /* fields */
    .sp-cols{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
    .sp-lbl{display:flex;justify-content:space-between;align-items:baseline;font-size:13px;font-weight:600;color:var(--text);margin:0 0 7px}
    .sp-lbl small{font-weight:500;color:var(--muted);font-size:12px}
    .sp input[type=text],.sp input[type=search],.sp input[type=number],.sp textarea{
        width:100%;border:1px solid #cbd5e1;border-radius:9px;padding:10px 13px;font-size:14px;color:var(--ink);background:#fff;transition:border-color .15s,box-shadow .15s;
    }
    .sp input::placeholder,.sp textarea::placeholder{color:#94a3b8}
    .sp textarea{min-height:100px;resize:vertical;line-height:1.55}
    .sp input:focus,.sp textarea:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 3px rgba(29,78,216,.15)}
    .sp input.is-bad{border-color:var(--bad)}
    .sp-hint{margin-top:6px;font-size:12px;color:var(--muted);min-height:16px}
    .sp-hint b{color:var(--ink);font-weight:600}
    .sp-err{color:var(--bad);font-size:12.5px;margin-top:6px}

    .sp-amt{position:relative}
    .sp-amt span{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:14px;pointer-events:none}
    .sp-amt input{padding-left:28px !important;font-variant-numeric:tabular-nums}
    .sp-amt input::-webkit-outer-spin-button,.sp-amt input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0}
    .sp-amt input[type=number]{-moz-appearance:textfield}
    .sp-quick{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:18px}
    .sp-quick em{font-style:normal;font-size:12.5px;color:var(--muted);margin-right:4px}
    .sp-quick button{border:1px solid var(--line);background:#fff;color:var(--text);font-size:12.5px;font-weight:500;padding:6px 12px;border-radius:6px;cursor:pointer;transition:all .12s}
    .sp-quick button:hover{border-color:var(--blue);color:var(--blue);background:var(--blue-t)}
    .sp-warn{display:none;margin-top:14px;padding:10px 13px;border-radius:8px;font-size:13px;background:#fffbeb;border:1px solid #fcd34d;color:var(--warn)}
    .sp-warn.show{display:block}

    /* option list */
    .sp-bar{display:flex;align-items:center;gap:12px;margin:6px 0 12px}
    .sp-search{position:relative;flex:1}
    .sp-search i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:12px;pointer-events:none}
    .sp-search input{padding-left:34px !important;padding-top:8px !important;padding-bottom:8px !important;font-size:13.5px !important}
    .sp-bar button{border:0;background:none;color:var(--blue);font-size:12.5px;font-weight:600;cursor:pointer;padding:2px 0;white-space:nowrap}
    .sp-bar button:hover{text-decoration:underline}
    .sp-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:2px 18px}
    .sp-o{display:flex;align-items:center;gap:11px;margin:0;padding:9px 10px;border-radius:8px;cursor:pointer;font-size:14px;color:var(--text);user-select:none;transition:background .1s}
    .sp-o:hover{background:var(--bg)}
    .sp-o input{position:absolute;opacity:0;width:0;height:0}
    .sp-o i{
        width:18px;height:18px;border-radius:5px;border:1.5px solid #94a3b8;background:#fff;flex:none;display:grid;place-items:center;
        font-size:10px;color:transparent;transition:all .1s;
    }
    .sp-o input:checked ~ i{background:var(--blue);border-color:var(--blue);color:#fff}
    .sp-o input:checked ~ .t{color:var(--ink);font-weight:600}
    .sp-o input:focus-visible ~ i{outline:2px solid var(--blue);outline-offset:2px}
    .sp-o.hide{display:none}
    .sp-empty{display:none;padding:14px 10px;font-size:13px;color:var(--muted)}

    /* footer */
    .sp-foot{position:sticky;bottom:0;margin:6px -34px 0;padding:16px 34px;background:#fff;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:14px}
    .sp-foot a{font-size:14px;font-weight:500;color:var(--text);text-decoration:none}
    .sp-foot a:hover{color:var(--blue)}
    .sp-save{display:inline-flex;align-items:center;gap:8px;font-size:14px;font-weight:600;color:#fff;background:var(--blue);border:1px solid var(--blue);border-radius:9px;padding:11px 22px;cursor:pointer;transition:background .15s}
    .sp-save:hover{background:var(--blue-h);border-color:var(--blue-h)}
    .sp-save:focus-visible{outline:2px solid var(--blue);outline-offset:2px}

    @media(max-width:940px){
        .sp-shell{grid-template-columns:1fr}
        .sp-left{padding:24px 22px}
        .sp-left-in{position:static}
        .sp-sum{display:none}
        .sp-right{padding:22px 18px 0}
        .sp-foot{margin:6px -18px 0;padding:14px 18px}
    }
    @media(max-width:560px){.sp-cols,.sp-list{grid-template-columns:1fr}}
    @media(prefers-reduced-motion:reduce){.sp *{transition:none !important}}
</style>

<div class="sp">
    <form method="POST" action="{{ route('investor.profile.update') }}" id="prefForm" novalidate>
        @csrf
        <div class="sp-shell">

            {{-- Left summary --}}
            <aside class="sp-left">
                <div class="sp-left-in">
                    <div class="sp-logo"><i class="fa-solid fa-sliders"></i></div>
                    <h1>Investment preferences</h1>
                    <p>We use these to rank opportunities for you. They are never shown to project owners.</p>
                    <div class="sp-priv"><i class="fa-solid fa-lock"></i> Private to you</div>

                    <div class="sp-sum">
                        <h3>Your selections</h3>
                        <div class="sp-s"><div class="sp-s-t">Industries <b data-n="industries">0</b></div><div class="sp-tags" data-tags="industries"></div></div>
                        <div class="sp-s"><div class="sp-s-t">Stages <b data-n="stages">0</b></div><div class="sp-tags" data-tags="stages"></div></div>
                        <div class="sp-s"><div class="sp-s-t">Business models <b data-n="business_models">0</b></div><div class="sp-tags" data-tags="business_models"></div></div>
                        <div class="sp-s"><div class="sp-s-t">Investment range</div><div class="sp-range" id="sumRange">Not set</div></div>
                    </div>
                </div>
            </aside>

            {{-- Right form --}}
            <div class="sp-right">

                {{-- About you --}}
                <section class="sp-acc open" data-acc>
                    <button type="button" class="sp-ah" aria-expanded="true">
                        <span class="sp-ai"><i class="fa-solid fa-building-columns"></i></span>
                        <span class="sp-at"><b>About you</b><small>Tell us a little about your organisation or fund.</small></span>
                        <i class="fa-solid fa-chevron-down sp-chev"></i>
                    </button>
                    <div class="sp-ab">
                        <div class="sp-cols">
                            <div>
                                <label class="sp-lbl" for="organization">Organisation / fund</label>
                                <input type="text" id="organization" name="organization" value="{{ old('organization', $profile->organization) }}" maxlength="255" placeholder="e.g. Malabar Growth Partners">
                                @error('organization')<div class="sp-err">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label class="sp-lbl" for="bio">Short bio <small id="bioCount">0 / 2000</small></label>
                                <textarea id="bio" name="bio" maxlength="2000" placeholder="Your background and what you look for in a project">{{ old('bio', $profile->bio) }}</textarea>
                                @error('bio')<div class="sp-err">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Industries --}}
                <section class="sp-acc" data-acc data-group="industries">
                    <button type="button" class="sp-ah" aria-expanded="false">
                        <span class="sp-ai"><i class="fa-solid fa-industry"></i></span>
                        <span class="sp-at"><b>Industries you prefer</b><small>Select all that interest you.</small></span>
                        <span class="sp-badge" data-badge>0 selected</span>
                        <i class="fa-solid fa-chevron-down sp-chev"></i>
                    </button>
                    <div class="sp-ab">
                        <div class="sp-bar">
                            <div class="sp-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" placeholder="Search industries" data-search aria-label="Search industries"></div>
                            <button type="button" data-act="all">Select all</button>
                            <button type="button" data-act="none">Clear</button>
                        </div>
                        <div class="sp-list">
                            @foreach(config('investment.industries') as $i)
                                <label class="sp-o"><input type="checkbox" name="industries[]" value="{{ $i }}" @checked(in_array($i, $sel('industries'), true))><i class="fa-solid fa-check"></i><span class="t">{{ $i }}</span></label>
                            @endforeach
                        </div>
                        <div class="sp-empty" data-empty>No matches found.</div>
                        @error('industries')<div class="sp-err">{{ $message }}</div>@enderror
                    </div>
                </section>

                {{-- Stages --}}
                <section class="sp-acc" data-acc data-group="stages">
                    <button type="button" class="sp-ah" aria-expanded="false">
                        <span class="sp-ai"><i class="fa-solid fa-seedling"></i></span>
                        <span class="sp-at"><b>Preferred project stages</b><small>Which stages are you comfortable investing in?</small></span>
                        <span class="sp-badge" data-badge>0 selected</span>
                        <i class="fa-solid fa-chevron-down sp-chev"></i>
                    </button>
                    <div class="sp-ab">
                        <div class="sp-bar">
                            <span style="flex:1"></span>
                            <button type="button" data-act="all">Select all</button>
                            <button type="button" data-act="none">Clear</button>
                        </div>
                        <div class="sp-list">
                            @foreach(\App\Models\InvestmentOpportunity::STAGES as $k => $l)
                                <label class="sp-o"><input type="checkbox" name="stages[]" value="{{ $k }}" @checked(in_array($k, $sel('stages'), true))><i class="fa-solid fa-check"></i><span class="t">{{ $l }}</span></label>
                            @endforeach
                        </div>
                        @error('stages')<div class="sp-err">{{ $message }}</div>@enderror
                    </div>
                </section>

                {{-- Business models --}}
                <section class="sp-acc" data-acc data-group="business_models">
                    <button type="button" class="sp-ah" aria-expanded="false">
                        <span class="sp-ai"><i class="fa-solid fa-diagram-project"></i></span>
                        <span class="sp-at"><b>Preferred business models</b><small>Choose the models you like best.</small></span>
                        <span class="sp-badge" data-badge>0 selected</span>
                        <i class="fa-solid fa-chevron-down sp-chev"></i>
                    </button>
                    <div class="sp-ab">
                        <div class="sp-bar">
                            <span style="flex:1"></span>
                            <button type="button" data-act="all">Select all</button>
                            <button type="button" data-act="none">Clear</button>
                        </div>
                        <div class="sp-list">
                            @foreach(config('investment.business_models') as $m)
                                <label class="sp-o"><input type="checkbox" name="business_models[]" value="{{ $m }}" @checked(in_array($m, $sel('business_models'), true))><i class="fa-solid fa-check"></i><span class="t">{{ $m }}</span></label>
                            @endforeach
                        </div>
                        @error('business_models')<div class="sp-err">{{ $message }}</div>@enderror
                    </div>
                </section>

                {{-- Range --}}
                <section class="sp-acc" data-acc>
                    <button type="button" class="sp-ah" aria-expanded="false">
                        <span class="sp-ai"><i class="fa-solid fa-indian-rupee-sign"></i></span>
                        <span class="sp-at"><b>Investment range</b><small>The amount you are looking to invest per opportunity.</small></span>
                        <i class="fa-solid fa-chevron-down sp-chev"></i>
                    </button>
                    <div class="sp-ab">
                        <div class="sp-cols">
                            <div>
                                <label class="sp-lbl" for="min_amount">Minimum investment</label>
                                <div class="sp-amt"><span>₹</span>
                                    <input type="number" id="min_amount" min="0" step="1" inputmode="numeric" name="min_amount" value="{{ old('min_amount', $profile->min_amount !== null ? (int) $profile->min_amount : '') }}" placeholder="100000"></div>
                                <div class="sp-hint" data-words="min_amount"></div>
                                @error('min_amount')<div class="sp-err">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label class="sp-lbl" for="max_amount">Maximum investment</label>
                                <div class="sp-amt"><span>₹</span>
                                    <input type="number" id="max_amount" min="0" step="1" inputmode="numeric" name="max_amount" value="{{ old('max_amount', $profile->max_amount !== null ? (int) $profile->max_amount : '') }}" placeholder="1000000"></div>
                                <div class="sp-hint" data-words="max_amount"></div>
                                @error('max_amount')<div class="sp-err">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="sp-warn" id="rangeWarn">Maximum investment should be greater than or equal to the minimum.</div>
                        <div class="sp-quick" id="presets">
                            <em>Quick ranges:</em>
                            <button type="button" data-min="100000" data-max="500000">₹1L – ₹5L</button>
                            <button type="button" data-min="500000" data-max="2500000">₹5L – ₹25L</button>
                            <button type="button" data-min="2500000" data-max="10000000">₹25L – ₹1Cr</button>
                            <button type="button" data-min="10000000" data-max="50000000">₹1Cr – ₹5Cr</button>
                        </div>
                    </div>
                </section>

                <div class="sp-foot">
                    <a href="{{ route('investor.explore.index') }}">&larr; Back to explore</a>
                    <button class="sp-save"><i class="fa-solid fa-floppy-disk"></i> Save preferences</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
(function () {
    var root = document.querySelector('.sp');
    if (!root) return;
    var fmt = new Intl.NumberFormat('en-IN');

    function short(n) {
        n = Number(n);
        if (!isFinite(n) || n <= 0) return '₹0';
        if (n >= 10000000) return '₹' + (Math.round(n / 10000000 * 100) / 100) + 'Cr';
        if (n >= 100000)   return '₹' + (Math.round(n / 100000 * 100) / 100) + 'L';
        if (n >= 1000)     return '₹' + (Math.round(n / 1000 * 100) / 100) + 'K';
        return '₹' + fmt.format(n);
    }

    /* ── accordion ── */
    var accs = root.querySelectorAll('[data-acc]');
    function setOpen(acc, open) {
        acc.classList.toggle('open', open);
        acc.querySelector('.sp-ah').setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    accs.forEach(function (acc) {
        acc.querySelector('.sp-ah').addEventListener('click', function () {
            setOpen(acc, !acc.classList.contains('open'));
        });
        // open any section that has a server-side error
        if (acc.querySelector('.sp-err')) setOpen(acc, true);
    });

    /* ── option groups ── */
    var groups = {};
    root.querySelectorAll('[data-group]').forEach(function (sec) {
        var key = sec.getAttribute('data-group');
        var boxes = sec.querySelectorAll('input[type=checkbox]');
        groups[key] = { boxes: boxes, badge: sec.querySelector('[data-badge]') };

        sec.querySelectorAll('[data-act]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var on = btn.getAttribute('data-act') === 'all';
                // "Select all" only affects options currently visible (respects search)
                boxes.forEach(function (b) {
                    var row = b.closest('.sp-o');
                    if (on && row.classList.contains('hide')) return;
                    b.checked = on;
                });
                refresh();
            });
        });
        boxes.forEach(function (b) { b.addEventListener('change', refresh); });

        var search = sec.querySelector('[data-search]');
        if (search) {
            var empty = sec.querySelector('[data-empty]');
            search.addEventListener('input', function () {
                var q = search.value.trim().toLowerCase(), shown = 0;
                sec.querySelectorAll('.sp-o').forEach(function (row) {
                    var hit = row.textContent.toLowerCase().indexOf(q) !== -1;
                    row.classList.toggle('hide', !hit);
                    if (hit) shown++;
                });
                empty.style.display = shown ? 'none' : 'block';
            });
        }
    });

    /* ── bio ── */
    var bio = document.getElementById('bio'), bioCount = document.getElementById('bioCount');
    function bioUpdate() { bioCount.textContent = bio.value.length + ' / 2000'; }
    bio.addEventListener('input', bioUpdate);

    /* ── range ── */
    var minI = document.getElementById('min_amount'), maxI = document.getElementById('max_amount');
    var warn = document.getElementById('rangeWarn');
    function words(input) {
        var el = root.querySelector('[data-words="' + input.id + '"]');
        var v = parseFloat(input.value);
        el.innerHTML = (isFinite(v) && v > 0) ? '<b>' + short(v) + '</b> &nbsp;·&nbsp; ₹' + fmt.format(v) : '';
    }
    document.querySelectorAll('#presets button').forEach(function (b) {
        b.addEventListener('click', function () {
            minI.value = b.getAttribute('data-min');
            maxI.value = b.getAttribute('data-max');
            refresh();
        });
    });
    [minI, maxI].forEach(function (i) { i.addEventListener('input', refresh); });

    /* ── left summary ── */
    var MAX_TAGS = 6;
    function renderTags(key) {
        var wrap = root.querySelector('[data-tags="' + key + '"]');
        wrap.textContent = '';
        var picked = [];
        groups[key].boxes.forEach(function (b) {
            if (b.checked) picked.push(b.closest('.sp-o').querySelector('.t').textContent);
        });
        if (!picked.length) {
            var e = document.createElement('em'); e.textContent = 'Nothing selected yet'; wrap.appendChild(e);
            return picked.length;
        }
        picked.slice(0, MAX_TAGS).forEach(function (t) {
            var s = document.createElement('span'); s.textContent = t; wrap.appendChild(s);
        });
        if (picked.length > MAX_TAGS) {
            var m = document.createElement('span'); m.className = 'more';
            m.textContent = '+' + (picked.length - MAX_TAGS) + ' more'; wrap.appendChild(m);
        }
        return picked.length;
    }

    function refresh() {
        Object.keys(groups).forEach(function (k) {
            var n = renderTags(k);
            groups[k].badge.textContent = n + ' selected';
            groups[k].badge.classList.toggle('on', n > 0);
            root.querySelector('[data-n="' + k + '"]').textContent = n;
        });

        var mn = parseFloat(minI.value), mx = parseFloat(maxI.value);
        var bad = isFinite(mn) && isFinite(mx) && mx < mn;
        words(minI); words(maxI);
        warn.classList.toggle('show', bad);
        minI.classList.toggle('is-bad', bad);
        maxI.classList.toggle('is-bad', bad);

        var r = document.getElementById('sumRange');
        r.textContent = (isFinite(mn) && isFinite(mx) && !bad) ? short(mn) + ' – ' + short(mx)
            : bad ? 'Check range'
            : isFinite(mn) ? 'From ' + short(mn)
            : isFinite(mx) ? 'Up to ' + short(mx) : 'Not set';
    }

    bioUpdate();
    refresh();
})();
</script>
@endsection