<?php

$evaluations=$evaluations??[];

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Saisie des notes — Groupe Scolaire Al Amal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        .font-baloo {
            font-family: 'Baloo 2', 'Plus Jakarta Sans', sans-serif;
        }
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type="number"] {
            -moz-appearance: textfield;
        }
        .grade-input:focus {
            outline: 2px solid #2E6B4E;
            outline-offset: 1px;
        }
        .grade-input.comp {
            background: #E7F3EB;
            border-color: #CFE7DA;
        }
        .grade-input.invalid {
            border-color: #D14343;
            background: #FDEDED;
        }
        .pill .pdot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #2E6B4E;
            display: inline-block;
        }
        .pill.low {
            background: #FBECEC;
            color: #A83232;
        }
        .pill.low .pdot {
            background: #C24444;
        }
        .pill.mid {
            background: #FBF3E4;
            color: #946A0E;
        }
        .pill.mid .pdot {
            background: #C7940E;
        }
        .filters-card.flash {
            border-color: #BFE0CC;
            box-shadow: 0 0 0 4px rgba(46, 107, 78, 0.10), 0 1px 2px rgba(20, 25, 20, 0.04), 0 8px 24px -12px rgba(20, 25, 20, 0.10);
        }
        .toast {
            position: fixed;
            left: 50%;
            bottom: 32px;
            transform: translate(-50%, 20px);
            background: #20503A;
            color: #fff;
            padding: 14px 22px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 12px 28px -8px rgba(0, 0, 0, 0.35);
            opacity: 0;
            pointer-events: none;
            transition: opacity .25s ease, transform .25s ease;
            z-index: 50;
        }
        .toast.show {
            opacity: 1;
            transform: translate(-50%, 0);
        }
        .btn-validate.is-valid {
            background: #E7F3EB;
            color: #20503A;
            border: 1px solid #BFE0CC;
        }
    </style>
</head>
<body class="bg-[#F7F7F4] min-h-screen">

    <!-- Header -->
    <header class="flex items-center justify-between px-6 md:px-10 py-5 border-b border-[#E6E6E1] bg-[#F7F7F4]">
        <div class="text-[13px] font-extrabold tracking-[0.09em] text-[#5B6560]">GROUPE SCOLAIRE AL AMAL</div>
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-[#E6E6E1] text-[13px] font-semibold text-[#151915]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#2E6B4E] inline-block"></span>
                2025–2026
            </div>
            <button class="w-9 h-9 rounded-full flex items-center justify-center bg-white border border-[#E6E6E1] text-[#5B6560] relative">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="absolute top-1.5 right-2 w-1.5 h-1.5 rounded-full bg-[#2E6B4E]"></span>
            </button>
            <div class="flex items-center gap-2.5 cursor-pointer">
                <div class="w-9 h-9 rounded-full bg-[#E7F3EB] text-[#20503A] font-extrabold text-[13px] flex items-center justify-center">FS</div>
                <div class="leading-tight hidden sm:block">
                    <div class="text-[13.5px] font-bold text-[#151915]">Fatou Sall</div>
                    <div class="text-[12px] text-[#8A8F8A]">Direction d'établissement</div>
                </div>
                <svg class="w-3.5 h-3.5 text-[#8A8F8A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
             <a href="/login" id="saveBtn" class="flex items-center gap-2 font-bold text-[14px] px-5 py-3 rounded-xl bg-[#20503A] text-white shadow-[0_1px_2px_rgba(20,25,20,0.04),0_8px_24px_-12px_rgba(20,25,20,0.10)] hover:bg-[#173D2B] transition-all">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    deconnection
            </a>
        </div>
    </header>

    <div class="max-w-[1360px] mx-auto px-4 md:px-10 pb-16">

        <!-- Hero -->
        <div class="flex items-start justify-between pt-11 pb-7 flex-wrap gap-5">
            <div>
                <div class="text-[12.5px] font-extrabold tracking-[0.14em] text-[#2E6B4E] mb-2.5">PÉDAGOGIE</div>
                <h1 class="font-baloo text-[34px] md:text-[46px] leading-none font-extrabold mb-3 text-[#151915] tracking-[-0.01em]">Saisie des notes</h1>
                <p class="text-[15.5px] text-[#5B6560] max-w-[520px] leading-relaxed">Une grille simple, rapide et contrôlée. Les moyennes sont recalculées instantanément.</p>
            </div>
            <div class="flex gap-3 flex-shrink-0 pt-1.5">
                <button id="importBtn" class="flex items-center gap-2 font-bold text-[14px] px-5 py-3 rounded-xl bg-white border border-[#E6E6E1] text-[#151915] hover:border-[#D3D3CC] transition-all">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Importer
                </button>

                <button id="saveBtn" class="flex items-center gap-2 font-bold text-[14px] px-5 py-3 rounded-xl bg-[#20503A] text-white shadow-[0_1px_2px_rgba(20,25,20,0.04),0_8px_24px_-12px_rgba(20,25,20,0.10)] hover:bg-[#173D2B] transition-all">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Enregistrer
                </button>
            </div>
        </div>

    <form action="http://localhost:9000/valider/Filter" method="POST">

        <div id="filtersCard" class="bg-white border border-[#E6E6E1] rounded-2xl shadow-[0_1px_2px_rgba(20,25,20,0.04),0_8px_24px_-12px_rgba(20,25,20,0.10)] p-5 md:p-7 flex items-end gap-5 flex-wrap transition-all duration-300">
            <div class="flex flex-col gap-2 min-w-[160px] flex-1 basis-[160px]">
                <label for="classe" class="text-[13.5px] font-bold text-[#151915]">Classe</label>
                <div class="relative">
                      <select id="classe" class="w-full font-semibold text-[15px] text-[#151915] bg-white border border-[#E6E6E1] rounded-xl px-4 py-3 pr-10 appearance-none cursor-pointer focus:outline-2 focus:outline-[#2E6B4E] focus:outline-offset-2" name="classe">
                          <?php $classes=$classes ?? [];
                          foreach ($classes as $classe) :
                          ?>
                          <option value="<?php echo $classe['id'] ?>" >  <?php echo $classe['nom_classe']?> </option>
                          <?php endforeach ?>
                      </select>
                    <svg class="absolute right-3.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-[#8A8F8A] pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
            </div>

            <div class="flex flex-col gap-2 min-w-[160px] flex-1 basis-[160px]">
                <label for="matiere" class="text-[13.5px] font-bold text-[#151915]">Matière</label>
                <div class="relative">
                     <select id="matiere" class="w-full font-semibold text-[15px] text-[#151915] bg-white border border-[#E6E6E1] rounded-xl px-4 py-3 pr-10 appearance-none cursor-pointer focus:outline-2 focus:outline-[#2E6B4E] focus:outline-offset-2" name="matiere">
                          <?php $matieres=$matieres ?? [];
                          foreach ($matieres as $matiere) :
                          ?>
                          <option value="<?php echo $matiere['id'] ?>" >  <?php echo $matiere['nom_matiere']?> </option>
                          <?php endforeach ?>
                      </select>
                    <svg class="absolute right-3.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-[#8A8F8A] pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
            </div>

            <div class="flex flex-col gap-2 min-w-[160px] flex-1 basis-[160px]">
                <label for="periode" class="text-[13.5px] font-bold text-[#151915]">Période</label>
                <div class="relative">
                     <select  id="periode" class="w-full font-semibold text-[15px] text-[#151915] bg-white border border-[#E6E6E1] rounded-xl px-4 py-3 pr-10 appearance-none cursor-pointer focus:outline-2 focus:outline-[#2E6B4E] focus:outline-offset-2" name="periode">
                        <?php $periodes=$periodes ?? [];
                          foreach ($periodes as $periode) :
                          ?>
                          <option value="<?php echo $periode['id'] ?>" >  <?php echo $periode['nom_periode']?> </option>
                          <?php endforeach ?>
                      </select>
                    <svg class="absolute right-3.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-[#8A8F8A] pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
            </div>

            <div class="flex flex-col gap-2 min-w-[150px] flex-0">
                <label class="text-[13.5px] font-bold text-[#151915] invisible">Valider</label>
                <button type="submit" id="validateBtn" class="btn-validate flex items-center justify-center gap-2 font-bold text-[14px] w-full px-4 py-3 rounded-xl bg-[#2E6B4E] text-white hover:bg-[#20503A] transition-all">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Valider
                </button>
            </div>

            <div class="hidden md:block w-px self-stretch bg-[#E6E6E1]"></div>

            <div class="flex flex-col gap-1.5 pb-0.5">
                <div class="text-[13px] text-[#5B6560] font-semibold"></div>
                <div class="text-[30px] font-extrabold text-[#2E6B4E]">
                    <span id="classAvg"></span><span class="text-[15px] font-bold text-[#8A8F8A]"></span>
                </div>
            </div>
        </div>
     
        <!-- Table -->

        <div class="mt-6 bg-white border border-[#E6E6E1] rounded-2xl shadow-[0_1px_2px_rgba(20,25,20,0.04),0_8px_24px_-12px_rgba(20,25,20,0.10)] overflow-hidden">
            <table class="w-full border-collapse">
                <thead>
                    <tr>
                        <th class="text-left text-[11.5px] font-extrabold tracking-[0.08em] text-[#8A8F8A] uppercase px-5 py-4 border-b border-[#E6E6E1] bg-[#FCFCFB]">Élève</th>
                        <th class="text-left text-[11.5px] font-extrabold tracking-[0.08em] text-[#8A8F8A] uppercase px-5 py-4 border-b border-[#E6E6E1] bg-[#FCFCFB]">Devoir 1 /20</th>
                        <th class="text-left text-[11.5px] font-extrabold tracking-[0.08em] text-[#8A8F8A] uppercase px-5 py-4 border-b border-[#E6E6E1] bg-[#FCFCFB]">Devoir 2 /20</th>
                        <th class="text-left text-[11.5px] font-extrabold tracking-[0.08em] text-[#8A8F8A] uppercase px-5 py-4 border-b border-[#E6E6E1] bg-[#FCFCFB]">Composition /20</th>
                        <th class="text-left text-[11.5px] font-extrabold tracking-[0.08em] text-[#8A8F8A] uppercase px-5 py-4 border-b border-[#E6E6E1] bg-[#FCFCFB]">Moyenne</th>
                        <th class="text-left text-[11.5px] font-extrabold tracking-[0.08em] text-[#8A8F8A] uppercase px-5 py-4 border-b border-[#E6E6E1] bg-[#FCFCFB]">Appréciation</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                  <?php foreach ($evaluations as $evaluation) : ?>
                     <td class="px-5 py-3.5 border-b border-[#EDEDE9] align-middle">
                        <div class="flex items-center gap-3">
                            <span class="text-[#8A8F8A] font-semibold text-[14px] w-[18px]"><?php echo $evaluations[0]['eleve_id']?></span>
                            <div class="w-9 h-9 rounded-full bg-[#E7F3EB] text-[#20503A] font-extrabold text-[12.5px] flex items-center justify-center flex-shrink-0"></div>
                            <div>
                                <div class="font-bold text-[14.5px] text-[#151915]"></div>
                                <div class="text-[12.5px] text-[#8A8F8A] mt-0.5"></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5 border-b border-[#EDEDE9] align-middle">
                        <input class="grade-input w-[64px] text-center font-bold text-[14.5px] text-[#151915] bg-white border border-[#E6E6E1] rounded-lg px-2 py-2 focus:outline-none focus:ring-2 focus:ring-[#2E6B4E] focus:ring-offset-1" type="number" min="0" max="20" step="0.5" value="${s.d1}" data-field="d1" data-idx="${i}">
                    </td>
                    <td class="px-5 py-3.5 border-b border-[#EDEDE9] align-middle">
                        <input class="grade-input w-[64px] text-center font-bold text-[14.5px] text-[#151915] bg-white border border-[#E6E6E1] rounded-lg px-2 py-2 focus:outline-none focus:ring-2 focus:ring-[#2E6B4E] focus:ring-offset-1" type="number" min="0" max="20" step="0.5" value="${s.d2}" data-field="d2" data-idx="${i}">
                    </td>
                    <td class="px-5 py-3.5 border-b border-[#EDEDE9] align-middle">
                        <input class="grade-input comp w-[64px] text-center font-bold text-[14.5px] text-[#151915] bg-[#E7F3EB] border border-[#CFE7DA] rounded-lg px-2 py-2 focus:outline-none focus:ring-2 focus:ring-[#2E6B4E] focus:ring-offset-1" type="number" min="0" max="20" step="0.5" value="${s.comp}" data-field="comp" data-idx="${i}">
                    </td>
                    <td class="px-5 py-3.5 border-b border-[#EDEDE9] align-middle">
                        <span class="font-extrabold text-[16px] text-[#2E6B4E]" data-moy="${i}"></span>
                    </td>
                    <td class="px-5 py-3.5 border-b border-[#EDEDE9] align-middle">
                        <span class="pill inline-flex items-center gap-1.5 bg-[#E7F3EB] text-[#20503A] text-[13px] font-bold px-3 py-1.5 rounded-full" data-app="${i}">
                            <span class="pdot w-1.5 h-1.5 rounded-full bg-[#2E6B4E] inline-block"></span>
                            <span class="app-label"></span>
                        </span>
                    </td>
                <?php endforeach ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="px-5 py-4 text-[13px] text-[#8A8F8A]">Navigation clavier disponible · valeurs limitées de 0 à 20</td>
                    </tr>
                </tfoot>
            </table>
        </div>
     </form>
    </div>

    <!-- Toast -->
    <div id="toast" class="toast">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        <span id="toastText">Enregistré</span>
    </div>

    <!-- <script>
        const students = [
            { id: "JE-26002", name: "Moussa Fall", d1: 15, d2: 14, comp: 16 },
            { id: "JE-26003", name: "Fatou Ndiaye", d1: 12, d2: 13, comp: 12 },
            { id: "JE-26004", name: "Ibrahima Diallo", d1: 17, d2: 16, comp: 18 },
            { id: "JE-26005", name: "Khadija Sow", d1: 10, d2: 11, comp: 12 },
            { id: "JE-26006", name: "Ousmane Faye", d1: 14, d2: 15, comp: 15 },
        ];

        const tbody = document.getElementById('tbody');
        const classAvgEl = document.getElementById('classAvg');
        const filtersCard = document.getElementById('filtersCard');
        const validateBtn = document.getElementById('validateBtn');
        const toast = document.getElementById('toast');
        const toastText = document.getElementById('toastText');
        const saveBtn = document.getElementById('saveBtn');
        const importBtn = document.getElementById('importBtn');

        function initials(name) {
            return name.split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();
        }

        function appreciationFor(avg) {
            if (avg >= 16) return { label: 'Très bien', cls: '' };
            if (avg >= 14) return { label: 'Bien', cls: '' };
            if (avg >= 12) return { label: 'Assez bien', cls: '' };
            if (avg >= 10) return { label: 'Passable', cls: 'mid' };
            return { label: 'Insuffisant', cls: 'low' };
        }

        function computeAvg(d1, d2, comp) {
            const avgDevoir = (d1 + d2) / 2;
            return (avgDevoir + comp) / 2;
        }

        function render() {
            tbody.innerHTML = '';
            students.forEach((s, i) => {
                const tr = document.createElement('tr');
                tr.className = 'hover:bg-[#FBFCFA] transition-colors';
                tr.innerHTML = `
                    <td class="px-5 py-3.5 border-b border-[#EDEDE9] align-middle">
                        <div class="flex items-center gap-3">
                            <span class="text-[#8A8F8A] font-semibold text-[14px] w-[18px]">${i+1}</span>
                            <div class="w-9 h-9 rounded-full bg-[#E7F3EB] text-[#20503A] font-extrabold text-[12.5px] flex items-center justify-center flex-shrink-0">${initials(s.name)}</div>
                            <div>
                                <div class="font-bold text-[14.5px] text-[#151915]">${s.name}</div>
                                <div class="text-[12.5px] text-[#8A8F8A] mt-0.5">${s.id}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5 border-b border-[#EDEDE9] align-middle">
                        <input class="grade-input w-[64px] text-center font-bold text-[14.5px] text-[#151915] bg-white border border-[#E6E6E1] rounded-lg px-2 py-2 focus:outline-none focus:ring-2 focus:ring-[#2E6B4E] focus:ring-offset-1" type="number" min="0" max="20" step="0.5" value="${s.d1}" data-field="d1" data-idx="${i}">
                    </td>
                    <td class="px-5 py-3.5 border-b border-[#EDEDE9] align-middle">
                        <input class="grade-input w-[64px] text-center font-bold text-[14.5px] text-[#151915] bg-white border border-[#E6E6E1] rounded-lg px-2 py-2 focus:outline-none focus:ring-2 focus:ring-[#2E6B4E] focus:ring-offset-1" type="number" min="0" max="20" step="0.5" value="${s.d2}" data-field="d2" data-idx="${i}">
                    </td>
                    <td class="px-5 py-3.5 border-b border-[#EDEDE9] align-middle">
                        <input class="grade-input comp w-[64px] text-center font-bold text-[14.5px] text-[#151915] bg-[#E7F3EB] border border-[#CFE7DA] rounded-lg px-2 py-2 focus:outline-none focus:ring-2 focus:ring-[#2E6B4E] focus:ring-offset-1" type="number" min="0" max="20" step="0.5" value="${s.comp}" data-field="comp" data-idx="${i}">
                    </td>
                    <td class="px-5 py-3.5 border-b border-[#EDEDE9] align-middle">
                        <span class="font-extrabold text-[16px] text-[#2E6B4E]" data-moy="${i}"></span>
                    </td>
                    <td class="px-5 py-3.5 border-b border-[#EDEDE9] align-middle">
                        <span class="pill inline-flex items-center gap-1.5 bg-[#E7F3EB] text-[#20503A] text-[13px] font-bold px-3 py-1.5 rounded-full" data-app="${i}">
                            <span class="pdot w-1.5 h-1.5 rounded-full bg-[#2E6B4E] inline-block"></span>
                            <span class="app-label"></span>
                        </span>
                    </td>
                `;
                tbody.appendChild(tr);
            });
            updateAll();
        }

        function updateAll() {
            let total = 0;
            students.forEach((s, i) => {
                const avg = computeAvg(s.d1, s.d2, s.comp);
                const moyEl = tbody.querySelector(`[data-moy="${i}"]`);
                moyEl.textContent = avg.toFixed(2);
                const app = appreciationFor(avg);
                const pill = tbody.querySelector(`[data-app="${i}"]`);
                pill.classList.remove('low', 'mid');
                if (app.cls) pill.classList.add(app.cls);
                pill.querySelector('.app-label').textContent = app.label;
                total += avg;
            });
            const classAvg = total / students.length;
            classAvgEl.textContent = classAvg.toFixed(2);
        }

        tbody.addEventListener('input', (e) => {
            const t = e.target;
            if (!t.classList.contains('grade-input')) return;
            const idx = Number(t.dataset.idx);
            const field = t.dataset.field;
            let val = parseFloat(t.value);
            if (isNaN(val)) val = 0;
            if (val < 0) val = 0;
            if (val > 20) val = 20;
            t.classList.toggle('invalid', t.value !== '' && (parseFloat(t.value) < 0 || parseFloat(t.value) > 20));
            students[idx][field] = val;
            updateAll();
        });

        tbody.addEventListener('keydown', (e) => {
            if (!e.target.classList.contains('grade-input')) return;
            const inputs = Array.from(tbody.querySelectorAll('.grade-input'));
            const pos = inputs.indexOf(e.target);
            let next = -1;
            if (e.key === 'ArrowRight') next = pos + 1;
            if (e.key === 'ArrowLeft') next = pos - 1;
            if (e.key === 'ArrowDown') next = pos + 3;
            if (e.key === 'ArrowUp') next = pos - 3;
            if (next >= 0 && next < inputs.length) {
                e.preventDefault();
                inputs[next].focus();
                inputs[next].select();
            }
        });

        function showToast(text) {
            toastText.textContent = text;
            toast.classList.add('show');
            clearTimeout(showToast._t);
            showToast._t = setTimeout(() => toast.classList.remove('show'), 2400);
        }

        validateBtn.addEventListener('click', () => {
            const classe = document.getElementById('classe').value;
            const matiere = document.getElementById('matiere').value;
            const periode = document.getElementById('periode').value;

            filtersCard.classList.add('flash');
            setTimeout(() => filtersCard.classList.remove('flash'), 600);

            validateBtn.classList.add('is-valid');
            validateBtn.innerHTML = `
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                Sélection validée`;
            setTimeout(() => {
                validateBtn.classList.remove('is-valid');
                validateBtn.innerHTML = `
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Valider`;
            }, 1800);

            showToast(`Sélection validée · ${classe} · ${matiere} · ${periode}`);
        });

        saveBtn.addEventListener('click', () => {
            showToast('Notes enregistrées · moyennes recalculées');
        });

        importBtn.addEventListener('click', () => {
            showToast('Import de notes — sélectionnez un fichier CSV');
        });

        ['classe', 'matiere', 'periode'].forEach(id => {
            document.getElementById(id).addEventListener('change', () => {
                validateBtn.classList.remove('is-valid');
            });
        });

        render();
    </script> -->

</body>
</html>