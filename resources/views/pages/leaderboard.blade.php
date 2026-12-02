@extends('layouts.admin')

@section('title', 'Leaderboard')

@section('content')

    <div class="max-w-6xl mx-auto px-4 py-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Student Leaderboard</h1>
                <p class="text-sm text-gray-500 mt-1">Academic rankings based on term average and individual subject
                    performance.</p>
            </div>
            <p id="summary"
                class="text-xs font-medium text-gray-500 bg-white border border-gray-200 px-3 py-1.5 rounded-lg"></p>
        </div>

        {{-- Filters --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-xs p-5 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                <div>
                    <label for="term" class="block mb-1.5 text-xs font-medium text-gray-700">Term</label>
                    <select id="term"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5"></select>
                </div>
                <div>
                    <label for="section" class="block mb-1.5 text-xs font-medium text-gray-700">Section</label>
                    <select id="section"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                        <option value="all">All Sections (O/L & A/L)</option>
                        <option value="O/L">O/L Section</option>
                        <option value="A/L">A/L Section</option>
                    </select>
                </div>
                <div>
                    <label for="q" class="block mb-1.5 text-xs font-medium text-gray-700">Search Student</label>
                    <input id="q" type="search" placeholder="Search by name or ID..."
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                </div>
            </div>
            <div id="pills" class="flex gap-2 overflow-x-auto pt-2 border-t border-gray-100"></div>
        </div>

        {{-- Top 3 Podium --}}
        <div id="podium" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6"></div>

        {{-- Leaderboard Table --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-5 py-3.5 w-16">Rank</th>
                            <th class="px-5 py-3.5">Student</th>
                            <th class="px-5 py-3.5">Section</th>
                            <th class="px-5 py-3.5">Term</th>
                            <th class="px-5 py-3.5">Subject Marks</th>
                            <th class="px-5 py-3.5" id="scoreHead">Average</th>
                            <th class="px-5 py-3.5 text-right">Grade</th>
                        </tr>
                    </thead>
                    <tbody id="rows" class="divide-y divide-gray-200"></tbody>
                </table>
            </div>
            <p id="empty" class="hidden p-8 text-center text-sm text-gray-500">No student marks found for the selected
                filters.</p>
        </div>

        <p class="text-xs text-gray-400 mt-3">Grading Scale: A (75+) · B (65–74) · C (55–64) · S (35–54) · F (Below 35)</p>
    </div>

    <script>
        // database data from controller
        const SUBJECTS = @json($subjects);
        const TERMS = @json($terms);
        const records = @json($records);

        const defaultTerm = TERMS.includes('Term 3') ? 'Term 3' : (TERMS[0] || 'Term 1');
        const state = {
            term: defaultTerm,
            section: 'all',
            subject: 'overall',
            q: ''
        };

        const $ = id => document.getElementById(id);
        const letter = v => v >= 75 ? 'A' : v >= 65 ? 'B' : v >= 55 ? 'C' : v >= 35 ? 'S' : 'F';

        const GRADE_BADGE = {
            A: 'bg-emerald-50 text-emerald-700 border-emerald-200',
            B: 'bg-blue-50 text-blue-700 border-blue-200',
            C: 'bg-amber-50 text-amber-700 border-amber-200',
            S: 'bg-gray-100 text-gray-700 border-gray-300',
            F: 'bg-red-50 text-red-700 border-red-200'
        };

        const badge = v => {
            const l = letter(v);
            return `<span class="inline-flex items-center justify-center w-7 h-7 text-xs font-semibold rounded-md border ${GRADE_BADGE[l]}">${l}</span>`;
        };

        const initials = n => n.trim().split(/\s+/).map(w => w[0]).slice(0, 2).join('').toUpperCase();
        const avatar = (n, size = 'w-9 h-9 text-xs') =>
            `<span class="${size} bg-slate-100 text-slate-700 border border-slate-200 font-semibold rounded-full inline-flex items-center justify-center shrink-0">${initials(n)}</span>`;

        const subj = () => SUBJECTS.find(s => s.k === state.subject);

        function ranked() {
            const list = records
                .filter(r => {
                    const matchTerm = r.term === state.term;
                    const matchSection = state.section === 'all' || r.section === state.section;
                    // if a specific subject is selected, only show students who have marks for that subject
                    const hasSubjectMark = state.subject === 'overall' || r.marks[state.subject] !== undefined;
                    return matchTerm && matchSection && hasSubjectMark;
                })
                .map(r => ({
                    ...r,
                    score: state.subject === 'overall' ? Number(r.avg) : Number(r.marks[state.subject])
                }));

            list.sort((a, b) => b.score - a.score || b.avg - a.avg);
            list.forEach((r, i) => r.rank = i + 1);
            return list;
        }

        function podiumCard(r) {
            const isFirst = r.rank === 1;
            const rankLabel = isFirst ? '1st Place · Top Performer' : (r.rank === 2 ? '2nd Place' : '3rd Place');
            const borderStyle = isFirst ? 'border-blue-300 bg-blue-50/20' : 'border-gray-200 bg-white';
            const badgeColor = isFirst ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700';

            return `
    <div class="border ${borderStyle} rounded-lg shadow-xs p-5 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-medium px-2.5 py-0.5 rounded-md ${badgeColor}">${rankLabel}</span>
                ${badge(r.score)}
            </div>
            <div class="flex items-center gap-3">
                ${avatar(r.name, 'w-11 h-11 text-sm')}
                <div class="min-w-0">
                    <p class="font-semibold text-gray-900 truncate">${r.name}</p>
                    <p class="text-xs text-gray-500">${r.id} · ${r.section}</p>
                </div>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-gray-100 flex items-baseline justify-between">
            <span class="text-xs text-gray-500">${state.subject === 'overall' ? 'Overall Average' : subj().n}</span>
            <span class="text-2xl font-bold text-gray-900">${r.score.toFixed(1)}<span class="text-xs font-normal text-gray-400">%</span></span>
        </div>
    </div>`;
        }

        function chips(r) {
            // generate subject chips for the student, showing only subjects they have marks for
            const entries = Object.entries(r.marks);
            return `<div class="flex flex-wrap gap-1.5">` + entries.map(([code, mark]) => {
                const subInfo = SUBJECTS.find(s => s.k === code);
                const label = subInfo ? subInfo.s : code;
                const fullName = subInfo ? subInfo.n : code;
                const active = state.subject === code ? 'bg-blue-50 text-blue-700 border-blue-300 font-semibold' :
                    'bg-gray-50 text-gray-600 border-gray-200';
                return `<span title="${fullName}" class="inline-flex items-center text-xs px-2 py-0.5 rounded border ${active}">${label}: ${mark}</span>`;
            }).join('') + `</div>`;
        }

        function render() {
            const all = ranked(),
                q = state.q.trim().toLowerCase();
            const shown = q ? all.filter(r => r.name.toLowerCase().includes(q) || r.id.toLowerCase().includes(q)) : all;
            const overall = state.subject === 'overall';

            $('summary').textContent = all.length ?
                `${all.length} Students · Class Avg: ${(all.reduce((t, r) => t + r.avg, 0) / all.length).toFixed(1)}%` :
                '0 Students';

            $('scoreHead').textContent = overall ? 'Average' : subj().n;
            $('podium').innerHTML = all.slice(0, 3).map(podiumCard).join('');

            $('rows').innerHTML = shown.map(r => {
                const rankBadge = r.rank <= 3 ?
                    `<span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-semibold ${r.rank === 1 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-800'}">${r.rank}</span>` :
                    `<span class="text-gray-500 font-medium pl-2">${r.rank}</span>`;

                return `
        <tr class="hover:bg-gray-50/80 transition-colors">
            <td class="px-5 py-3.5 whitespace-nowrap">${rankBadge}</td>
            <td class="px-5 py-3.5">
                <div class="flex items-center gap-3">
                    ${avatar(r.name)}
                    <div>
                        <p class="font-medium text-gray-900 whitespace-nowrap">${r.name}</p>
                        <p class="text-xs text-gray-400">${r.id}</p>
                    </div>
                </div>
            </td>
            <td class="px-5 py-3.5 whitespace-nowrap text-gray-600 font-medium">${r.section}</td>
            <td class="px-5 py-3.5 whitespace-nowrap">
                <span class="bg-gray-100 text-gray-700 text-xs font-medium px-2.5 py-0.5 rounded-md">${r.term}</span>
            </td>
            <td class="px-5 py-3.5 min-w-[260px]">${chips(r)}</td>
            <td class="px-5 py-3.5 min-w-[130px]">
                <div class="flex items-baseline justify-between mb-1">
                    <span class="font-semibold text-gray-900">${r.score.toFixed(1)}%</span>
                    ${overall ? '' : `<span class="text-[11px] text-gray-400">Avg ${Number(r.avg).toFixed(1)}</span>`}
                </div>
                <div class="w-full bg-gray-100 rounded-full h-1.5">
                    <div class="bg-blue-600 h-1.5 rounded-full" style="width:${Math.min(100, r.score)}%"></div>
                </div>
            </td>
            <td class="px-5 py-3.5 text-right">${badge(r.score)}</td>
        </tr>`;
            }).join('');

            $('empty').classList.toggle('hidden', shown.length > 0);
        }

        function renderPills() {
            const items = [{
                k: 'overall',
                n: 'Overall Average'
            }, ...SUBJECTS];
            $('pills').innerHTML = items.map(s => {
                const on = state.subject === s.k;
                return `<button data-k="${s.k}" class="shrink-0 px-3.5 py-1.5 text-xs font-medium rounded-lg border transition-colors ${on ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'}">${s.n}</button>`;
            }).join('');
        }

        $('term').innerHTML = TERMS.map(t => `<option value="${t}" ${t === state.term ? 'selected' : ''}>${t}</option>`)
            .join('');
        $('term').onchange = e => {
            state.term = e.target.value;
            render();
        };
        $('section').onchange = e => {
            state.section = e.target.value;
            render();
        };
        $('q').oninput = e => {
            state.q = e.target.value;
            render();
        };
        $('pills').onclick = e => {
            const b = e.target.closest('button');
            if (!b) return;
            state.subject = b.dataset.k;
            renderPills();
            render();
        };

        renderPills();
        render();
    </script>
@endsection
