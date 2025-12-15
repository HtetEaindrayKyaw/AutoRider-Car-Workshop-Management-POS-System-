<!-- File: /apps/technician-dashboard.html -->
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Technician Dashboard</title>
  <!-- Tailwind Play CDN (for demo and rapid iteration) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    // Tailwind config — extend only what we use to keep it simple
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ["Inter", "ui-sans-serif", "system-ui", "Helvetica", "Arial"],
          },
          boxShadow: {
            soft: "0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1)",
          },
        },
      },
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    /* Only for why: improve focus visibility and smooth modals */
    :focus { outline: none; }
    .focus-ring:focus { box-shadow: 0 0 0 3px rgba(59,130,246,0.5); border-radius: 0.75rem; }
    .modal-enter { opacity: 0; transform: translateY(6px) scale(0.98); }
    .modal-enter-active { opacity: 1; transform: translateY(0) scale(1); transition: all 150ms ease; }
    .modal-exit { opacity: 1; transform: translateY(0) scale(1); }
    .modal-exit-active { opacity: 0; transform: translateY(6px) scale(0.98); transition: all 120ms ease; }
    th.sortable { cursor: pointer; }
  </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
  <!-- Top Bar -->
  <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-slate-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="h-9 w-9 rounded-2xl bg-slate-900 flex items-center justify-center text-white font-bold">TD</div>
        <h1 class="text-xl sm:text-2xl font-semibold tracking-tight">Technician Dashboard</h1>
      </div>
      <div class="flex items-center gap-3">
        <button id="exportBtn" class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-sm">Export CSV</button>
        <button id="newApptBtn" class="px-4 py-2 rounded-xl bg-slate-900 text-white hover:bg-slate-800 text-sm">New Appointment</button>
      </div>
    </div>
  </header>

  <!-- Main Grid -->
  <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 grid grid-cols-1 md:grid-cols-12 gap-6">
    <!-- Sidebar: Technician Profile & Filters -->
    <aside class="md:col-span-4 lg:col-span-3">
      <section class="bg-white rounded-2xl shadow-soft p-5 sticky top-20">
        <div class="flex items-center gap-4">
          <div class="h-14 w-14 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-500 text-lg font-semibold" aria-hidden="true">👨‍🔧</div>
          <div class="min-w-0">
            <div class="text-sm text-slate-500">Technician</div>
            <div id="techName" class="text-lg font-semibold truncate">—</div>
          </div>
        </div>

        <div class="mt-4">
          <label for="technicianSelect" class="block text-sm font-medium text-slate-700">Switch technician</label>
          <select id="technicianSelect" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 focus:ring-2 focus:ring-slate-300">
          </select>
        </div>

        <div class="mt-5 grid grid-cols-3 gap-3" id="kpiCards">
          <!-- KPIs injected here -->
        </div>

        <div class="mt-6">
          <h3 class="text-sm font-medium text-slate-700">Skills</h3>
          <div id="techSkills" class="mt-2 flex flex-wrap gap-2">
            <!-- Skill chips -->
          </div>
        </div>

        <div class="mt-6">
          <h3 class="text-sm font-medium text-slate-700">Workload Today</h3>
          <ul id="workloadList" class="mt-2 space-y-2">
            <!-- Today workload list -->
          </ul>
        </div>
      </section>
    </aside>

    <!-- Main Content -->
    <section class="md:col-span-8 lg:col-span-9 space-y-6">
      <!-- Filters -->
      <div class="bg-white rounded-2xl shadow-soft p-4">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
          <div class="md:col-span-5">
            <label class="text-sm font-medium text-slate-700" for="searchInput">Search</label>
            <input id="searchInput" type="search" placeholder="Search by customer, vehicle, plate, or service" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 focus:ring-2 focus:ring-slate-300" />
          </div>
          <div class="md:col-span-2">
            <label class="text-sm font-medium text-slate-700" for="dateFrom">From</label>
            <input id="dateFrom" type="date" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 focus:ring-2 focus:ring-slate-300" />
          </div>
          <div class="md:col-span-2">
            <label class="text-sm font-medium text-slate-700" for="dateTo">To</label>
            <input id="dateTo" type="date" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 focus:ring-2 focus:ring-slate-300" />
          </div>
          <div class="md:col-span-2">
            <label class="text-sm font-medium text-slate-700" for="statusSelect">Status</label>
            <select id="statusSelect" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 focus:ring-2 focus:ring-slate-300">
              <option value="">All</option>
              <option>Scheduled</option>
              <option>In Progress</option>
              <option>Completed</option>
              <option>Cancelled</option>
            </select>
          </div>
          <div class="md:col-span-1 flex md:justify-end">
            <button id="clearFilters" class="w-full md:w-auto px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50">Clear</button>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-2xl shadow-soft">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
          <h2 class="text-lg font-semibold">Appointments</h2>
          <div class="text-sm text-slate-500"><span id="resultCount">0</span> results</div>
        </div>
        <div class="overflow-auto">
          <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
              <tr>
                <th data-key="id" class="sortable text-left px-4 py-3">ID</th>
                <th data-key="date" class="sortable text-left px-4 py-3">Date & Time</th>
                <th data-key="customer" class="sortable text-left px-4 py-3">Customer</th>
                <th data-key="vehicle" class="sortable text-left px-4 py-3">Vehicle</th>
                <th data-key="plate" class="sortable text-left px-4 py-3">Plate</th>
                <th data-key="service" class="sortable text-left px-4 py-3">Service</th>
                <th data-key="status" class="sortable text-left px-4 py-3">Status</th>
                <th data-key="technicianId" class="sortable text-left px-4 py-3">Technician</th>
                <th class="px-4 py-3 text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="tableBody" class="divide-y divide-slate-100">
              <!-- Rows injected -->
            </tbody>
          </table>
        </div>
      </div>

      <!-- Empty State (hidden by default) -->
      <div id="emptyState" class="hidden bg-white rounded-2xl shadow-soft p-8 text-center">
        <div class="text-5xl">🛠️</div>
        <h3 class="mt-3 text-lg font-semibold">No appointments found</h3>
        <p class="mt-1 text-slate-500">Try adjusting filters or create a new appointment.</p>
        <button class="mt-4 px-4 py-2 rounded-xl bg-slate-900 text-white" onclick="UI.openModal('newApptModal')">New Appointment</button>
      </div>
    </section>
  </main>

  <!-- New Appointment Modal -->
  <div id="newApptModal" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-labelledby="newApptTitle">
    <div class="absolute inset-0 bg-black/30" onclick="UI.closeModal('newApptModal')"></div>
    <div class="absolute inset-0 grid place-items-center p-4">
      <div id="modalCard" class="modal-enter max-w-xl w-full bg-white rounded-2xl shadow-soft p-6">
        <div class="flex items-start justify-between">
          <h3 id="newApptTitle" class="text-lg font-semibold">New Appointment</h3>
          <button class="text-slate-500 hover:text-slate-700" onclick="UI.closeModal('newApptModal')" aria-label="Close">✕</button>
        </div>
        <form id="newApptForm" class="mt-4 space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="text-sm font-medium text-slate-700">Customer</label>
              <input name="customer" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" placeholder="Full name" />
            </div>
            <div>
              <label class="text-sm font-medium text-slate-700">Phone</label>
              <input name="phone" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" placeholder="Optional" />
            </div>
            <div>
              <label class="text-sm font-medium text-slate-700">Vehicle</label>
              <input name="vehicle" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" placeholder="e.g., Toyota Corolla 2018" />
            </div>
            <div>
              <label class="text-sm font-medium text-slate-700">Plate</label>
              <input name="plate" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" placeholder="ABC-1234" />
            </div>
            <div>
              <label class="text-sm font-medium text-slate-700">Service</label>
              <select name="service" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2">
                <option value="Oil Change">Oil Change</option>
                <option value="Tire Rotation">Tire Rotation</option>
                <option value="Engine Diagnostics">Engine Diagnostics</option>
                <option value="Brake Inspection">Brake Inspection</option>
                <option value="Battery Replacement">Battery Replacement</option>
              </select>
            </div>
            <div>
              <label class="text-sm font-medium text-slate-700">Status</label>
              <select name="status" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2">
                <option>Scheduled</option>
                <option>In Progress</option>
                <option>Completed</option>
                <option>Cancelled</option>
              </select>
            </div>
            <div>
              <label class="text-sm font-medium text-slate-700">Date</label>
              <input name="date" type="date" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" />
            </div>
            <div>
              <label class="text-sm font-medium text-slate-700">Time</label>
              <input name="time" type="time" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" />
            </div>
            <div class="sm:col-span-2">
              <label class="text-sm font-medium text-slate-700">Assign Technician</label>
              <select name="technicianId" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" id="modalTechSelect"></select>
            </div>
          </div>
          <div class="flex items-center justify-end gap-2 pt-2">
            <button type="button" class="px-4 py-2 rounded-xl border border-slate-200" onclick="UI.closeModal('newApptModal')">Cancel</button>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white">Create</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Toast -->
  <div id="toast" class="hidden fixed bottom-4 left-1/2 -translate-x-1/2 bg-slate-900 text-white text-sm px-4 py-2 rounded-xl shadow-soft"></div>

  <script>
    // ===== Data & State =====
    const STORAGE_KEYS = {
      techs: 'td_technicians_v1',
      appts: 'td_appointments_v1',
      ui: 'td_ui_prefs_v1',
    };

    const STATUS = ["Scheduled", "In Progress", "Completed", "Cancelled"];

    const seedTechnicians = () => ([
      { id: 't1', name: 'Alex Tan', skills: ['Oil Change', 'Tire Rotation', 'Engine Diagnostics'], email: 'alex@example.com' },
      { id: 't2', name: 'Priya Singh', skills: ['Brake Inspection', 'Battery Replacement', 'Engine Diagnostics'], email: 'priya@example.com' },
      { id: 't3', name: 'Miguel Santos', skills: ['Oil Change', 'Brake Inspection', 'Tire Rotation'], email: 'miguel@example.com' },
    ]);

    const todayISO = () => new Date().toISOString().slice(0,10);

    const seedAppointments = () => ([
      { id: 'A-1001', date: todayISO(), time: '09:00', customer: 'John Carter', phone: '555-1001', vehicle: 'Toyota Corolla 2018', plate: 'YZ-1234', service: 'Oil Change', status: 'Scheduled', technicianId: 't1' },
      { id: 'A-1002', date: todayISO(), time: '10:30', customer: 'Amelia Wong', phone: '555-1002', vehicle: 'Honda Civic 2020', plate: 'AB-5678', service: 'Brake Inspection', status: 'In Progress', technicianId: 't2' },
      { id: 'A-1003', date: todayISO(), time: '11:15', customer: 'Samir Patel', phone: '555-1003', vehicle: 'Ford Focus 2017', plate: 'CD-9012', service: 'Engine Diagnostics', status: 'Scheduled', technicianId: 't1' },
      { id: 'A-1004', date: todayISO(), time: '13:00', customer: 'Maya Rao', phone: '555-1004', vehicle: 'Hyundai Elantra 2019', plate: 'EF-3456', service: 'Tire Rotation', status: 'Scheduled', technicianId: 't3' },
      { id: 'A-1005', date: todayISO(), time: '14:00', customer: 'Liam Johnson', phone: '555-1005', vehicle: 'Tesla Model 3 2021', plate: 'EV-1234', service: 'Battery Replacement', status: 'Scheduled', technicianId: 't2' },
      { id: 'A-1006', date: todayISO(), time: '15:30', customer: 'Olivia Brown', phone: '555-1006', vehicle: 'BMW 320i 2016', plate: 'GH-7890', service: 'Oil Change', status: 'Completed', technicianId: 't3' },
      { id: 'A-1007', date: todayISO(), time: '16:00', customer: 'Noah Lee', phone: '555-1007', vehicle: 'Audi A4 2015', plate: 'IJ-2345', service: 'Brake Inspection', status: 'Scheduled', technicianId: 't1' },
      { id: 'A-1008', date: todayISO(), time: '09:30', customer: 'Emma Davis', phone: '555-1008', vehicle: 'Nissan Altima 2018', plate: 'KL-6789', service: 'Engine Diagnostics', status: 'Cancelled', technicianId: 't2' },
    ]);

    const State = {
      technicians: [],
      appointments: [],
      selectedTechId: null,
      filters: { search: '', from: '', to: '', status: '' },
      sort: { key: 'date', dir: 'asc' },
    };

    // ===== Utils =====
    const $ = (sel, root=document) => root.querySelector(sel);
    const $$ = (sel, root=document) => Array.from(root.querySelectorAll(sel));

    const save = () => {
      // why: persist between refreshes for demo realism
      localStorage.setItem(STORAGE_KEYS.techs, JSON.stringify(State.technicians));
      localStorage.setItem(STORAGE_KEYS.appts, JSON.stringify(State.appointments));
      localStorage.setItem(STORAGE_KEYS.ui, JSON.stringify({ selectedTechId: State.selectedTechId }));
    };

    const load = () => {
      const techs = JSON.parse(localStorage.getItem(STORAGE_KEYS.techs) || 'null');
      const appts = JSON.parse(localStorage.getItem(STORAGE_KEYS.appts) || 'null');
      const ui = JSON.parse(localStorage.getItem(STORAGE_KEYS.ui) || 'null');
      State.technicians = techs ?? seedTechnicians();
      State.appointments = appts ?? seedAppointments();
      State.selectedTechId = ui?.selectedTechId ?? State.technicians[0]?.id ?? null;
    };

    const fmtDateTime = (d, t) => {
      const dt = new Date(`${d}T${t}`);
      return dt.toLocaleString([], { dateStyle: 'medium', timeStyle: 'short' });
    };

    const genId = () => {
      const n = Date.now().toString(36).toUpperCase();
      return `A-${n.slice(-6)}`;
    };

    const debounce = (fn, delay=200) => {
      let to; return (...args) => { clearTimeout(to); to = setTimeout(() => fn(...args), delay); };
    };

    const statusBadge = (status) => {
      const map = {
        'Scheduled': 'bg-sky-50 text-sky-700 ring-sky-200',
        'In Progress': 'bg-amber-50 text-amber-700 ring-amber-200',
        'Completed': 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'Cancelled': 'bg-rose-50 text-rose-700 ring-rose-200',
      };
      return `<span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ring-1 ${map[status]}">${status}</span>`;
    };

    const findTech = (id) => State.technicians.find(t => t.id === id);

    // ===== UI Rendering =====
    const UI = {
      init() {
        load();
        this.cache();
        this.bind();
        this.populateTechSelects();
        this.renderSidebar();
        this.renderAll();
      },
      cache() {
        this.tSel = $('#technicianSelect');
        this.techName = $('#techName');
        this.techSkills = $('#techSkills');
        this.workloadList = $('#workloadList');
        this.kpiCards = $('#kpiCards');

        this.searchInput = $('#searchInput');
        this.dateFrom = $('#dateFrom');
        this.dateTo = $('#dateTo');
        this.statusSelect = $('#statusSelect');
        this.clearFilters = $('#clearFilters');

        this.resultCount = $('#resultCount');
        this.tableBody = $('#tableBody');
        this.emptyState = $('#emptyState');

        this.newApptBtn = $('#newApptBtn');
        this.newApptModal = $('#newApptModal');
        this.newApptForm = $('#newApptForm');
        this.modalTechSelect = $('#modalTechSelect');

        this.exportBtn = $('#exportBtn');
      },
      bind() {
        this.tSel.addEventListener('change', (e) => {
          State.selectedTechId = e.target.value; save(); this.renderSidebar(); this.renderAll();
        });
        this.searchInput.addEventListener('input', debounce((e) => { State.filters.search = e.target.value.trim(); this.renderAll(); }, 250));
        this.dateFrom.addEventListener('change', (e) => { State.filters.from = e.target.value; this.renderAll(); });
        this.dateTo.addEventListener('change', (e) => { State.filters.to = e.target.value; this.renderAll(); });
        this.statusSelect.addEventListener('change', (e) => { State.filters.status = e.target.value; this.renderAll(); });
        this.clearFilters.addEventListener('click', () => { State.filters = { search: '', from: '', to: '', status: '' }; this.syncFilters(); this.renderAll(); });

        // Sorting
        $$("th.sortable").forEach(th => th.addEventListener('click', () => {
          const key = th.dataset.key;
          State.sort.dir = (State.sort.key === key && State.sort.dir === 'asc') ? 'desc' : 'asc';
          State.sort.key = key; this.renderAll();
        }));

        // Modal events
        this.newApptBtn.addEventListener('click', () => this.openModal('newApptModal'));
        this.newApptForm.addEventListener('submit', this.handleCreateAppt.bind(this));

        // Export
        this.exportBtn.addEventListener('click', () => this.exportCSV());

        // Escape to close modal
        document.addEventListener('keydown', (e) => {
          if (e.key === 'Escape') this.closeModal('newApptModal');
        });
      },
      syncFilters() {
        this.searchInput.value = State.filters.search;
        this.dateFrom.value = State.filters.from;
        this.dateTo.value = State.filters.to;
        this.statusSelect.value = State.filters.status;
      },
      populateTechSelects() {
        const opts = State.technicians.map(t => `<option value="${t.id}">${t.name}</option>`).join('');
        this.tSel.innerHTML = opts;
        this.tSel.value = State.selectedTechId;
        this.modalTechSelect.innerHTML = `<option value="">Unassigned</option>` + opts;
        this.modalTechSelect.value = State.selectedTechId;
      },
      renderSidebar() {
        const t = findTech(State.selectedTechId);
        this.techName.textContent = t ? t.name : '—';
        this.techSkills.innerHTML = (t?.skills || []).map(s => `<span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium">${s}</span>`).join('') || '<span class="text-sm text-slate-500">No skills listed</span>';

        // KPIs
        const today = todayISO();
        const mine = State.appointments.filter(a => a.technicianId === State.selectedTechId);
        const counts = {
          scheduled: mine.filter(a => a.status === 'Scheduled').length,
          progress: mine.filter(a => a.status === 'In Progress').length,
          today: mine.filter(a => a.date === today).length,
        };
        this.kpiCards.innerHTML = `
          <div class="rounded-2xl border border-slate-200 p-3">
            <div class="text-xs text-slate-500">Scheduled</div>
            <div class="text-2xl font-semibold">${counts.scheduled}</div>
          </div>
          <div class="rounded-2xl border border-slate-200 p-3">
            <div class="text-xs text-slate-500">In Progress</div>
            <div class="text-2xl font-semibold">${counts.progress}</div>
          </div>
          <div class="rounded-2xl border border-slate-200 p-3">
            <div class="text-xs text-slate-500">Today</div>
            <div class="text-2xl font-semibold">${counts.today}</div>
          </div>`;

        // Today workload list
        const todayList = mine.filter(a => a.date === today).sort((a,b) => a.time.localeCompare(b.time));
        this.workloadList.innerHTML = todayList.length ? todayList.map(a => `
          <li class="flex items-center justify-between rounded-xl border border-slate-200 p-2">
            <div>
              <div class="font-medium">${a.service}</div>
              <div class="text-xs text-slate-500">${a.vehicle} • ${a.plate}</div>
            </div>
            <div class="text-xs text-slate-600">${a.time}</div>
          </li>`).join('') : '<li class="text-sm text-slate-500">No appointments today</li>';
      },
      renderAll() {
        const filtered = this.applyFilters(State.appointments);
        const sorted = this.applySort(filtered);
        this.renderTable(sorted);
        this.resultCount.textContent = sorted.length;
        this.emptyState.classList.toggle('hidden', sorted.length !== 0);
      },
      applyFilters(list) {
        const q = State.filters.search.toLowerCase();
        const from = State.filters.from ? new Date(State.filters.from) : null;
        const to = State.filters.to ? new Date(State.filters.to) : null;
        const status = State.filters.status;
        return list.filter(a => {
          const tech = findTech(a.technicianId)?.name || '';
          const inSearch = q ? (
            a.customer.toLowerCase().includes(q) ||
            a.vehicle.toLowerCase().includes(q) ||
            a.plate.toLowerCase().includes(q) ||
            a.service.toLowerCase().includes(q) ||
            tech.toLowerCase().includes(q)
          ) : true;
          const d = new Date(a.date);
          const inFrom = from ? d >= from : true;
          const inTo = to ? d <= to : true;
          const inStatus = status ? a.status === status : true;
          return inSearch && inFrom && inTo && inStatus;
        });
      },
      applySort(list) {
        const { key, dir } = State.sort;
        const mul = dir === 'asc' ? 1 : -1;
        const compare = (a, b) => {
          let va = a[key], vb = b[key];
          if (key === 'date') { va = `${a.date}T${a.time}`; vb = `${b.date}T${b.time}`; }
          if (key === 'technicianId') { va = findTech(a.technicianId)?.name || ''; vb = findTech(b.technicianId)?.name || ''; }
          return String(va).localeCompare(String(vb)) * mul;
        };
        return [...list].sort(compare);
      },
      renderTable(rows) {
        this.tableBody.innerHTML = rows.map(a => this.rowHTML(a)).join('');
        // Bind row action events after render
        rows.forEach(a => {
          $('#assign-'+a.id)?.addEventListener('click', () => this.assignToSelected(a.id));
          $('#start-'+a.id)?.addEventListener('click', () => this.setStatus(a.id, 'In Progress'));
          $('#complete-'+a.id)?.addEventListener('click', () => this.setStatus(a.id, 'Completed'));
          $('#cancel-'+a.id)?.addEventListener('click', () => this.setStatus(a.id, 'Cancelled'));
          $('#status-'+a.id)?.addEventListener('change', (e) => this.setStatus(a.id, e.target.value));
        });
      },
      rowHTML(a) {
        const tName = findTech(a.technicianId)?.name || '—';
        const mine = a.technicianId === State.selectedTechId;
        return `
          <tr class="hover:bg-slate-50">
            <td class="px-4 py-3 font-medium">${a.id}</td>
            <td class="px-4 py-3 whitespace-nowrap">${fmtDateTime(a.date, a.time)}</td>
            <td class="px-4 py-3">${a.customer}<div class="text-xs text-slate-500">${a.phone || ''}</div></td>
            <td class="px-4 py-3">${a.vehicle}</td>
            <td class="px-4 py-3">${a.plate}</td>
            <td class="px-4 py-3">${a.service}</td>
            <td class="px-4 py-3">
              <div class="flex items-center gap-2">
                ${statusBadge(a.status)}
                <select id="status-${a.id}" class="rounded-lg border border-slate-200 text-xs px-2 py-1 bg-white">
                  ${STATUS.map(s => `<option ${s===a.status?'selected':''}>${s}</option>`).join('')}
                </select>
              </div>
            </td>
            <td class="px-4 py-3">
              <span class="${mine?'font-semibold text-slate-900':'text-slate-700'}">${tName}</span>
            </td>
            <td class="px-4 py-3 text-right whitespace-nowrap">
              <div class="inline-flex gap-2">
                <button id="assign-${a.id}" class="px-2 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs">Assign to ${findTech(State.selectedTechId)?.name?.split(' ')[0] || 'Me'}</button>
                <button id="start-${a.id}" class="px-2 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs">Start</button>
                <button id="complete-${a.id}" class="px-2 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs">Complete</button>
                <button id="cancel-${a.id}" class="px-2 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs">Cancel</button>
              </div>
            </td>
          </tr>`;
      },
      setStatus(id, status) {
        const a = State.appointments.find(x => x.id === id); if (!a) return;
        a.status = status; save(); this.renderAll(); this.toast(`Updated ${id} → ${status}`);
      },
      assignToSelected(id) {
        const a = State.appointments.find(x => x.id === id); if (!a) return;
        a.technicianId = State.selectedTechId; save(); this.renderSidebar(); this.renderAll(); this.toast(`Assigned ${id} to ${findTech(State.selectedTechId)?.name}`);
      },
      handleCreateAppt(e) {
        e.preventDefault();
        const f = new FormData(this.newApptForm);
        const appt = {
          id: genId(),
          customer: f.get('customer').trim(),
          phone: f.get('phone').trim(),
          vehicle: f.get('vehicle').trim(),
          plate: f.get('plate').trim().toUpperCase(),
          service: f.get('service'),
          status: f.get('status'),
          date: f.get('date'),
          time: f.get('time'),
          technicianId: f.get('technicianId') || '',
        };
        // Basic validation beyond required attributes
        if (!appt.customer || !appt.vehicle || !appt.plate || !appt.date || !appt.time) {
          return this.toast('Please fill all required fields');
        }
        State.appointments.push(appt);
        save();
        this.closeModal('newApptModal');
        this.newApptForm.reset();
        this.renderSidebar();
        this.renderAll();
        this.toast(`Created ${appt.id}`);
      },
      toast(msg) {
        const t = $('#toast');
        t.textContent = msg; t.classList.remove('hidden');
        clearTimeout(this._toastTO);
        this._toastTO = setTimeout(() => t.classList.add('hidden'), 1800);
      },
      openModal(id) {
        const m = $('#'+id); if (!m) return; m.classList.remove('hidden');
        const card = $('#modalCard'); card.classList.remove('modal-exit','modal-exit-active'); card.classList.add('modal-enter');
        setTimeout(() => card.classList.add('modal-enter-active'), 10);
      },
      closeModal(id) {
        const m = $('#'+id); if (!m) return; const card = $('#modalCard');
        card.classList.remove('modal-enter','modal-enter-active'); card.classList.add('modal-exit');
        setTimeout(() => { card.classList.add('modal-exit-active'); setTimeout(() => { m.classList.add('hidden'); card.classList.remove('modal-exit','modal-exit-active'); }, 120); }, 10);
      },
      exportCSV() {
        // why: easy offline export for spreadsheets
        const rows = ['ID,Date,Time,Customer,Phone,Vehicle,Plate,Service,Status,Technician'];
        State.appointments.forEach(a => {
          const tech = findTech(a.technicianId)?.name || '';
          const csv = [a.id,a.date,a.time,a.customer,a.phone||'',a.vehicle,a.plate,a.service,a.status,tech]
            .map(v => '"'+String(v).replaceAll('"','\"')+'"').join(',');
          rows.push(csv);
        });
        const blob = new Blob([rows.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a'); a.href = url; a.download = 'appointments.csv'; a.click(); URL.revokeObjectURL(url);
        this.toast('Exported CSV');
      },
    };

    // ===== Boot =====
    window.addEventListener('DOMContentLoaded', () => UI.init());
  </script>
</body>
</html>
