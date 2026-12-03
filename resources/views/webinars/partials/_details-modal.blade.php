@once
<style>
    .evm-btn{display:flex;align-items:center;justify-content:center;gap:7px;width:100%;min-height:38px;padding:8px 14px;border-radius:8px;border:1px solid transparent;font-size:12.5px;font-weight:700;cursor:pointer;font-family:inherit;text-decoration:none;transition:.2s ease}
    .evm-btn--primary{background:#3376F2;color:#fff}
    .evm-btn--primary:hover{background:#245ED1}
    .evm-btn--success{background:#ECFDF3;border-color:#CFF5DC;color:#16A34A}
    .evm-btn--warning{background:#FFF7E8;border-color:#FBE4B3;color:#B77908}
    .evm-btn--join{background:#22B573;color:#fff;margin-top:10px}
    .evm-btn--join:hover{background:#179a60;color:#fff}

    .evm-overlay{position:fixed;inset:0;z-index:1000000;display:none;align-items:center;justify-content:center;padding:20px;background:rgba(17,24,39,.55);backdrop-filter:blur(3px);overflow-y:auto}
    .evm-overlay.open{display:flex}
    .evm{position:relative;width:100%;max-width:640px;max-height:92vh;overflow-y:auto;background:#fff;border-radius:18px;box-shadow:0 25px 70px rgba(0,0,0,.25);animation:evmIn .2s ease;color:#172033;font-family:inherit}
    @keyframes evmIn{from{opacity:0;transform:translateY(14px) scale(.98)}to{opacity:1;transform:none}}
    .evm-close{position:absolute;top:12px;right:12px;z-index:5;width:34px;height:34px;border:0;border-radius:50%;background:rgba(255,255,255,.95);color:#4B5563;font-size:20px;line-height:1;cursor:pointer;box-shadow:0 3px 10px rgba(0,0,0,.12)}
    .evm-cover{width:100%;height:200px;overflow:hidden;border-radius:18px 18px 0 0;background:#EEF4FF}
    .evm-cover img{width:100%;height:100%;object-fit:cover;display:block}
    .evm-body{padding:24px}
    .evm-chip{display:inline-block;margin-bottom:10px;padding:5px 11px;border-radius:99px;font-size:11px;font-weight:700}
    .evm-chip--ok{background:#ECFDF5;color:#047857}
    .evm-chip--warn{background:#FFFBEB;color:#B45309}
    .evm-body h2{margin:0 0 12px;font-size:21px;font-weight:800;line-height:1.3;color:#172033}
    .evm-tags{display:flex;flex-wrap:wrap;gap:7px}
    .evm-tag{padding:4px 10px;border-radius:99px;background:#EEF4FF;color:#2F6BE0;font-size:10.5px;font-weight:700;text-transform:uppercase}
    .evm-tag--cat{background:#FFF4DD;color:#B77908}
    .evm-tag--lang{background:#F1F5F9;color:#475569}
    .evm-desc{margin:16px 0;color:#667085;font-size:14px;line-height:1.7;white-space:pre-line}
    .evm-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:18px}
    .evm-cell{padding:10px 12px;border:1px solid #EDF0F4;border-radius:10px}
    .evm-cell small{display:block;color:#98A2B3;font-size:10.5px;font-weight:600;text-transform:uppercase;letter-spacing:.04em}
    .evm-cell strong{display:block;margin-top:3px;color:#1F2937;font-size:13px}
    .evm-speaker{display:flex;gap:14px;align-items:flex-start;padding:14px;margin-bottom:18px;border:1px solid #DCE7FB;border-radius:12px;background:#F5F8FF}
    .evm-avatar{flex:0 0 54px;width:54px;height:54px;border-radius:50%;overflow:hidden;background:#DDE9FF;color:#3376F2;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:20px}
    .evm-avatar img{width:100%;height:100%;object-fit:cover}
    .evm-speaker h5{margin:0;font-size:14px;font-weight:700;color:#172033}
    .evm-speaker p{margin:2px 0 0;font-size:12px;color:#667085;line-height:1.55}
    .evm-sec{margin-bottom:16px}
    .evm-sec h4{margin:0 0 7px;font-size:12px;font-weight:800;color:#344054;text-transform:uppercase;letter-spacing:.06em}
    .evm-sec ul{margin:0;padding-left:18px;color:#667085;font-size:13.5px;line-height:1.7}
    .evm-sec p{margin:0;color:#667085;font-size:13.5px;line-height:1.7;white-space:pre-line}
    .evm-chips{display:flex;flex-wrap:wrap;gap:7px}
    .evm-chips span{padding:5px 11px;border-radius:8px;background:#F8FAFC;border:1px solid #E2E8F0;color:#475569;font-size:12px;font-weight:600}
    .evm-foot{margin-top:6px;padding-top:16px;border-top:1px solid #EEF2F7}
    .evm-foot form{margin:0}
    .evm-note{margin:0;padding:11px 13px;border-radius:10px;background:#FFF6E7;color:#B97800;font-size:12.5px;font-weight:600;line-height:1.5}
    .evm-qa-list{display:flex;flex-direction:column;gap:10px;margin-bottom:12px}
    .evm-qa-item{padding:10px 12px;border:1px solid #EDF0F4;border-radius:10px;font-size:13px;color:#344054;line-height:1.55}
    .evm-qa-item strong{color:#172033}
    .evm-qa-a{margin-top:6px;padding-left:10px;border-left:3px solid #22B573;color:#047857}
    .evm-qa-wait{margin-top:6px;color:#98A2B3;font-style:italic}
    .evm-qa-empty{margin:0 0 12px;color:#98A2B3;font-size:13px}
    .evm-qa textarea{display:block;width:100%;min-height:70px;padding:9px 11px;border:1px solid #D0D5DD;border-radius:8px;font:inherit;font-size:13px;box-sizing:border-box;resize:vertical}
    .evm-qa textarea:focus{outline:2px solid #C7D7FB;border-color:#3376F2}
    .evm-qa .evm-btn{margin-top:8px}
    .evm-qa-msg{margin:6px 0 0;font-size:12px;font-weight:600}
    .evm-qa-msg--err{color:#B91C1C}
    .evm-qa-msg--ok{color:#047857}
    @media (max-width:600px){
        .evm-overlay{padding:8px;align-items:flex-start}
        .evm{max-height:calc(100vh - 16px);border-radius:14px}
        .evm-cover{height:160px;border-radius:14px 14px 0 0}
        .evm-body{padding:18px}
        .evm-body h2{font-size:18px}
        .evm-grid{grid-template-columns:1fr}
    }
</style>

<div class="evm-overlay" id="evmOverlay" onclick="evmClose(event)">
    <div class="evm" role="dialog" aria-modal="true" onclick="event.stopPropagation()">
        <button type="button" class="evm-close" onclick="evmClose()" aria-label="Close">&times;</button>
        <div class="evm-cover" id="evmCover" hidden></div>
        <div class="evm-body">
            <span class="evm-chip" id="evmStatus" hidden></span>
            <h2 id="evmTitle"></h2>
            <div class="evm-tags" id="evmTags"></div>
            <p class="evm-desc" id="evmDesc"></p>
            <div class="evm-grid" id="evmGrid"></div>
            <div id="evmSpeaker"></div>
            <div id="evmSections"></div>
            <div class="evm-foot" id="evmFoot"></div>
        </div>
    </div>
</div>

<script>
(function () {
    var TOKEN  = '{{ csrf_token() }}';
    var offset = {{ now()->timestamp * 1000 }} - Date.now();
    var cur = null, timer = null;

    function $(id) { return document.getElementById(id); }

    function el(tag, cls, text) {
        var e = document.createElement(tag);
        if (cls) e.className = cls;
        if (text !== undefined && text !== null) e.textContent = text;
        return e;
    }

    function block(title, node) {
        if (!node) return;
        var s = el('div', 'evm-sec');
        s.appendChild(el('h4', '', title));
        s.appendChild(node);
        $('evmSections').appendChild(s);
    }

    function textBlock(value) { return value ? el('p', '', value) : null; }

    function listBlock(items) {
        if (!items || !items.length) return null;
        var ul = el('ul');
        items.forEach(function (i) { ul.appendChild(el('li', '', i)); });
        return ul;
    }

    function chipsBlock(items) {
        if (!items || !items.length) return null;
        var w = el('div', 'evm-chips');
        items.forEach(function (i) { w.appendChild(el('span', '', i)); });
        return w;
    }

    // Q&A: shown only when the mentor enabled it AND the viewer is an approved registrant.
    function renderQa(d) {
        if (!d.qa || !d.reg || d.reg === 'pending' || !d.questionUrl) return;

        var wrap = el('div', 'evm-qa');
        var list = el('div', 'evm-qa-list');
        var questions = d.questions || [];
        var empty = null;

        function addItem(q) {
            var item = el('div', 'evm-qa-item');
            var head = el('div');
            head.appendChild(el('strong', '', (q.mine ? 'You' : (q.who || 'Participant')) + ': '));
            head.appendChild(document.createTextNode(q.question || ''));
            item.appendChild(head);
            if (q.answer) {
                item.appendChild(el('div', 'evm-qa-a', 'Answer: ' + q.answer));
            } else {
                item.appendChild(el('div', 'evm-qa-wait', 'Awaiting answer'));
            }
            list.appendChild(item);
        }

        questions.forEach(addItem);
        if (!questions.length) {
            empty = el('p', 'evm-qa-empty', 'No questions yet. Be the first to ask.');
            wrap.appendChild(empty);
        }
        wrap.appendChild(list);

        var ta = el('textarea');
        ta.maxLength = 1000;
        ta.placeholder = 'Ask the speaker a question…';
        var btn = el('button', 'evm-btn evm-btn--primary', 'Submit question');
        btn.type = 'button';
        var msg = el('p', 'evm-qa-msg');

        btn.addEventListener('click', function () {
            var v = ta.value.trim();
            msg.className = 'evm-qa-msg evm-qa-msg--err';
            if (v.length < 5) { msg.textContent = 'Please write at least 5 characters.'; return; }
            if (v.length > 1000) { msg.textContent = 'Please keep it under 1000 characters.'; return; }

            btn.disabled = true;
            var fd = new FormData();
            fd.append('_token', TOKEN);
            fd.append('question', v);

            fetch(d.questionUrl, {
                method: 'POST',
                body: fd,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            }).then(function (r) {
                btn.disabled = false;
                if (r.ok) {
                    if (empty) { empty.remove(); empty = null; }
                    addItem({ mine: true, question: v });
                    ta.value = '';
                    msg.className = 'evm-qa-msg evm-qa-msg--ok';
                    msg.textContent = 'Your question was sent to the mentor.';
                } else if (r.status === 403 || r.status === 404) {
                    msg.textContent = 'Questions are not open for this webinar.';
                } else {
                    msg.textContent = 'Could not send your question. Please try again.';
                }
            }).catch(function () {
                btn.disabled = false;
                msg.textContent = 'Network error. Please try again.';
            });
        });

        wrap.appendChild(ta);
        wrap.appendChild(btn);
        wrap.appendChild(msg);
        block('Questions & Answers', wrap);
    }

    function renderFoot() {
        var f = $('evmFoot');
        f.innerHTML = '';
        var d = cur;
        if (!d) return;

        if (d.reg === null || d.reg === undefined) {
            if (d.registerUrl) {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = d.registerUrl;
                var t = document.createElement('input');
                t.type = 'hidden'; t.name = '_token'; t.value = TOKEN;
                form.appendChild(t);
                var b = el('button', 'evm-btn evm-btn--primary', 'Register Now');
                b.type = 'submit';
                form.appendChild(b);
                f.appendChild(form);
            }
            return;
        }

        if (d.reg === 'pending') {
            f.appendChild(el('p', 'evm-note', 'You are on the waitlist. The join link is shared once you are approved.'));
            return;
        }

        if (!d.link) {
            f.appendChild(el('p', 'evm-note', 'The mentor will share the join link soon.'));
            return;
        }

        var now = Date.now() + offset;
        var joinMs = Date.parse(d.joinAt), endMs = Date.parse(d.endsAt);

        if (now >= endMs) {
            f.appendChild(el('p', 'evm-note', 'This session has ended.'));
        } else if (now >= joinMs) {
            var a = el('a', 'evm-btn evm-btn--join', '🎥 Join Now');
            a.href = d.link; a.target = '_blank'; a.rel = 'noopener';
            f.appendChild(a);
        } else {
            f.appendChild(el('p', 'evm-note', '🔒 Join link opens at ' + d.joinLabel + ' (' + d.joinMinutes + ' minutes before start).'));
        }
    }

    function render(d) {
        cur = d;

        var cover = $('evmCover');
        cover.innerHTML = '';
        if (d.banner) {
            var img = document.createElement('img');
            img.src = d.banner; img.alt = d.title || '';
            img.onerror = function () { cover.hidden = true; };
            cover.appendChild(img);
            cover.hidden = false;
        } else {
            cover.hidden = true;
        }

        var st = $('evmStatus');
        if (d.reg === null || d.reg === undefined) {
            st.hidden = true;
        } else if (d.reg === 'pending') {
            st.hidden = false; st.className = 'evm-chip evm-chip--warn'; st.textContent = '⏳ Waitlisted';
        } else {
            st.hidden = false; st.className = 'evm-chip evm-chip--ok'; st.textContent = '✓ Registered';
        }

        $('evmTitle').textContent = d.title || '';

        var tags = $('evmTags'); tags.innerHTML = '';
        if (d.type)     tags.appendChild(el('span', 'evm-tag', d.type));
        if (d.category) tags.appendChild(el('span', 'evm-tag evm-tag--cat', d.category));
        if (d.language) tags.appendChild(el('span', 'evm-tag evm-tag--lang', d.language));

        var desc = $('evmDesc');
        desc.textContent = d.description || '';
        desc.style.display = d.description ? '' : 'none';

        var seats = null;
        if (d.registered !== null && d.registered !== undefined) {
            seats = d.registered + (d.capacity ? ' / ' + d.capacity : '');
        } else if (d.capacity) {
            seats = String(d.capacity);
        }

        var cells = [
            ['Date', d.date],
            ['Time', d.start ? d.start + (d.end ? ' – ' + d.end : '') : null],
            ['Duration', d.duration],
            ['Platform', d.platform],
            ['Mentor', d.mentor],
            ['Seats', seats]
        ];
        var grid = $('evmGrid'); grid.innerHTML = '';
        cells.forEach(function (c) {
            if (!c[1]) return;
            var cell = el('div', 'evm-cell');
            cell.appendChild(el('small', '', c[0]));
            cell.appendChild(el('strong', '', c[1]));
            grid.appendChild(cell);
        });

        var sp = $('evmSpeaker'); sp.innerHTML = '';
        if (d.speaker && d.speaker.name) {
            var box = el('div', 'evm-speaker');
            var av = el('div', 'evm-avatar');
            if (d.speaker.photo) {
                var pi = document.createElement('img');
                pi.src = d.speaker.photo; pi.alt = d.speaker.name;
                pi.onerror = function () { av.textContent = d.speaker.name.charAt(0).toUpperCase(); };
                av.appendChild(pi);
            } else {
                av.textContent = d.speaker.name.charAt(0).toUpperCase();
            }
            box.appendChild(av);

            var info = el('div');
            info.appendChild(el('h5', '', d.speaker.name));
            var role = [d.speaker.designation, d.speaker.company].filter(Boolean).join(' · ');
            if (role) info.appendChild(el('p', '', role));
            if (d.speaker.bio) info.appendChild(el('p', '', d.speaker.bio));
            box.appendChild(info);
            sp.appendChild(box);
        }

        $('evmSections').innerHTML = '';
        block('What you’ll learn', listBlock(d.outcomes));
        block('Who is it for', chipsBlock(d.audience));
        block('Prerequisites', textBlock(d.prerequisites));
        block('Materials required', textBlock(d.materials));
        block('Additional instructions', textBlock(d.instructions));

        var features = [];
        if (d.qa) features.push('Live Q&A');
        if (d.recording) features.push('Recording provided');
        if (d.certificate) features.push('Certificate provided');
        block('Includes', chipsBlock(features));
        renderQa(d);

        renderFoot();

        clearInterval(timer);
        if (d.reg && d.reg !== 'pending' && d.link) {
            timer = setInterval(renderFoot, 10000);
        }
    }

    window.evmOpen = function (btn) {
        var d;
        try { d = JSON.parse(btn.getAttribute('data-event')); } catch (e) { return; }
        render(d);
        $('evmOverlay').classList.add('open');
        document.body.style.overflow = 'hidden';
        $('evmOverlay').scrollTop = 0;
    };

    window.evmClose = function (ev) {
        if (ev && ev.target !== $('evmOverlay')) return;
        $('evmOverlay').classList.remove('open');
        document.body.style.overflow = '';
        clearInterval(timer);
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') window.evmClose();
    });
})();
</script>
@endonce