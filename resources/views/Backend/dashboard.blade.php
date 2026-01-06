<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Expense Tracker Dashboard — Bootstrap 5 + Tailwind</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Tailwind Play CDN (allows Tailwind classes without a build step) -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Chart.js for charts -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    /* Small overrides to harmonize Bootstrap components with Tailwind utility usage */
    body { background-color: #f8fafc; }
    .sidebar { min-width: 220px; max-width: 280px; }
    .card-stats { border-radius: 12px; }
    .avatar-sm { width:36px; height:36px; border-radius:8px; object-fit:cover }
    /* Make table rows look a bit more modern */
    .table-hover tbody tr:hover { background-color: rgba(15,23,42,0.04); }
  </style>
</head>
<body class="font-sans text-slate-800">

  <!-- Layout: Sidebar + Main content -->
  <div class="d-flex h-100">

    <!-- SIDEBAR -->
    <aside class="sidebar bg-white shadow-sm p-3 d-flex flex-column">
      <div class="mb-4 px-2">
        <a href="#" class="d-flex align-items-center gap-2 text-decoration-none">
          <div class="rounded bg-indigo-600 text-white px-3 py-2 font-bold">ET</div>
          <div>
            <div class="fw-bold">ExpenseTracker</div>
            <small class="text-muted">Personal Finance</small>
          </div>
        </a>
      </div>

      <nav class="nav flex-column gap-1">
        <a class="nav-link d-flex align-items-center gap-2 active rounded px-2 py-2" href="#">
          <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a class="nav-link d-flex align-items-center gap-2 rounded px-2 py-2" href="#expenses">
          <i class="bi bi-cash-stack"></i> Expenses
        </a>
        <a class="nav-link d-flex align-items-center gap-2 rounded px-2 py-2" href="#incomes">
          <i class="bi bi-wallet2"></i> Income
        </a>
        <a class="nav-link d-flex align-items-center gap-2 rounded px-2 py-2" href="#budgets">
          <i class="bi bi-bar-chart-line"></i> Budgets
        </a>
        <a class="nav-link d-flex align-items-center gap-2 rounded px-2 py-2" href="#reports">
          <i class="bi bi-file-earmark-text"></i> Reports
        </a>
        <a class="nav-link d-flex align-items-center gap-2 rounded px-2 py-2 mt-auto" href="#settings">
          <i class="bi bi-gear"></i> Settings
        </a>
      </nav>

      <div class="mt-4 px-2 small text-muted">Logged in as <strong>Jane Doe</strong></div>
    </aside>

    <!-- MAIN -->
    <main class="flex-fill p-4">

      <!-- Topbar -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h2 class="mb-0">Dashboard</h2>
          <small class="text-muted">Overview of recent activity and stats</small>
        </div>

        <div class="d-flex align-items-center gap-3">
          <!-- Search -->
          <div class="input-group input-group-sm" style="min-width:240px">
            <input id="search" class="form-control form-control-sm" placeholder="Search expenses, categories..." />
            <button class="btn btn-outline-secondary btn-sm" onclick="mockSearch()">Search</button>
          </div>

          <!-- Notifications -->
          <div class="position-relative">
            <button class="btn btn-light btn-sm rounded-circle">🔔</button>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
          </div>

          <!-- Profile -->
          <div class="d-flex align-items-center gap-2">
            <img src="https://via.placeholder.com/40" alt="avatar" class="avatar-sm">
            <div class="d-none d-md-block">
              <div class="fw-semibold">Jane Doe</div>
              <small class="text-muted">Kabul · AFN</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Stats -->
      <div class="row g-3 mb-4">
        <div class="col-12 col-md-3">
          <div class="card card-stats p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <h6 class="mb-1 text-sm text-gray-600">This Month</h6>
                <h4 class="mb-0 fw-bold">AFN 24,320</h4>
                <small class="text-success">-12% vs last month</small>
              </div>
              <div class="text-end">
                <div class="rounded p-2 bg-indigo-50">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3v18" stroke="#6366F1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-3">
          <div class="card card-stats p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <h6 class="mb-1 text-sm text-gray-600">Available Balance</h6>
                <h4 class="mb-0 fw-bold">AFN 8,540</h4>
                <small class="text-muted">across all accounts</small>
              </div>
              <div>
                <div class="rounded p-2 bg-green-50">💳</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-3">
          <div class="card card-stats p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <h6 class="mb-1 text-sm text-gray-600">Active Budgets</h6>
                <h4 class="mb-0 fw-bold">4</h4>
                <small class="text-muted">1 near limit</small>
              </div>
              <div>
                <div class="rounded p-2 bg-yellow-50">📊</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-3">
          <div class="card card-stats p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <h6 class="mb-1 text-sm text-gray-600">Recurring Payments</h6>
                <h4 class="mb-0 fw-bold">2</h4>
                <small class="text-muted">next due: 2025-12-01</small>
              </div>
              <div>
                <div class="rounded p-2 bg-pink-50">🔁</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Main grid: Charts + Recent Activity + Budgets -->
      <div class="row g-4">
        <div class="col-12 col-lg-8">
          <div class="card p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0">Spending Overview</h5>
              <div class="d-flex align-items-center gap-2">
                <select id="overviewRange" class="form-select form-select-sm" style="width:130px" onchange="updateOverview()">
                  <option value="30">Last 30 days</option>
                  <option value="90">Last 90 days</option>
                  <option value="365">Last 12 months</option>
                </select>
                <button class="btn btn-sm btn-primary" onclick="exportCsv()">Export</button>
              </div>
            </div>

            <canvas id="spendChart" height="120"></canvas>

            <div class="mt-3 d-flex gap-3 flex-wrap">
              <div class="p-2 bg-white rounded shadow-sm flex-fill">
                <small class="text-muted">Top category</small>
                <div class="fw-semibold">Food — AFN 9,220</div>
              </div>
              <div class="p-2 bg-white rounded shadow-sm flex-fill">
                <small class="text-muted">Top merchant</small>
                <div class="fw-semibold">ABC Grocers — AFN 3,100</div>
              </div>
              <div class="p-2 bg-white rounded shadow-sm flex-fill">
                <small class="text-muted">Most used payment</small>
                <div class="fw-semibold">Cash — 36%</div>
              </div>
            </div>
          </div>

          <!-- Recent Expenses Table -->
          <div class="card mt-4 p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6 class="mb-0">Recent Expenses</h6>
              <a href="#expenses" class="small">View all</a>
            </div>

            <div class="table-responsive">
              <table class="table table-sm table-hover">
                <thead class="table-light small">
                  <tr>
                    <th>Date</th>
                    <th>Merchant / Description</th>
                    <th>Category</th>
                    <th>Payment</th>
                    <th class="text-end">Amount</th>
                  </tr>
                </thead>
                <tbody id="recentTable">
                  <!-- sample rows injected by JS -->
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-4">
          <!-- Budgets -->
          <div class="card p-3 shadow-sm mb-4">
            <h6>Budgets</h6>
            <div class="mt-2">
              <div class="mb-3">
                <div class="d-flex justify-content-between small text-muted">
                  <div>Food</div>
                  <div>AFN 1,500 / AFN 2,000</div>
                </div>
                <div class="progress mt-1" style="height:8px">
                  <div class="progress-bar bg-danger" role="progressbar" style="width:75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>

              <div class="mb-3">
                <div class="d-flex justify-content-between small text-muted">
                  <div>Transport</div>
                  <div>AFN 320 / AFN 500</div>
                </div>
                <div class="progress mt-1" style="height:8px">
                  <div class="progress-bar bg-success" role="progressbar" style="width:64%"></div>
                </div>
              </div>

              <button class="btn btn-outline-primary btn-sm w-100" onclick="openBudgetModal()">Manage Budgets</button>
            </div>
          </div>

          <!-- Accounts / Payment Methods -->
          <div class="card p-3 shadow-sm mb-4">
            <h6>Accounts</h6>
            <ul class="list-unstyled mt-2">
              <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <div>
                  <div class="fw-semibold">Cash</div>
                  <small class="text-muted">On-hand</small>
                </div>
                <div class="fw-bold">AFN 3,200</div>
              </li>

              <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <div>
                  <div class="fw-semibold">Visa Card</div>
                  <small class="text-muted">Bank XYZ</small>
                </div>
                <div class="fw-bold">AFN 5,340</div>
              </li>
            </ul>
          </div>

          <!-- Quick Add -->
          <div class="card p-3 shadow-sm">
            <h6>Quick Add</h6>
            <form id="quickAdd" onsubmit="event.preventDefault(); quickAddExpense()">
              <div class="mb-2">
                <input id="qa_amount" type="number" step="0.01" placeholder="Amount" class="form-control form-control-sm" required>
              </div>
              <div class="mb-2 d-flex gap-2">
                <select id="qa_category" class="form-select form-select-sm">
                  <option value="Food">Food</option>
                  <option value="Transport">Transport</option>
                  <option value="Bills">Bills</option>
                </select>
                <select id="qa_payment" class="form-select form-select-sm">
                  <option value="Cash">Cash</option>
                  <option value="Visa">Visa</option>
                </select>
              </div>
              <button class="btn btn-primary btn-sm w-100" type="submit">Add</button>
            </form>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <footer class="mt-5 small text-muted">© 2025 ExpenseTracker · Built with Bootstrap 5 & Tailwind</footer>
    </main>
  </div>


  <!-- Budget Modal -->
  <div class="modal fade" id="budgetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Manage Budget</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="budgetForm" onsubmit="event.preventDefault(); saveBudget()">
            <div class="mb-2">
              <label class="form-label small">Category</label>
              <select id="b_category" class="form-select form-select-sm">
                <option>Food</option>
                <option>Transport</option>
              </select>
            </div>
            <div class="mb-2">
              <label class="form-label small">Amount</label>
              <input id="b_amount" type="number" class="form-control form-control-sm" required>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-primary btn-sm" type="submit">Save</button>
              <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    /* -------------------- Mock data & utilities -------------------- */
    const sampleExpenses = [
      {date: '2025-11-16', desc: 'Lunch — ABC Cafe', category: 'Food', payment: 'Cash', amount: 420},
      {date: '2025-11-15', desc: 'Bus Ticket', category: 'Transport', payment: 'Cash', amount: 35},
      {date: '2025-11-14', desc: 'Groceries — SuperMart', category: 'Food', payment: 'Visa', amount: 1200},
      {date: '2025-11-12', desc: 'Internet Bill', category: 'Bills', payment: 'Visa', amount: 2400},
    ];

    function formatCurrency(n){ return 'AFN ' + n.toLocaleString(); }

    function populateRecent(){
      const tbody = document.getElementById('recentTable');
      tbody.innerHTML = '';
      sampleExpenses.forEach(e => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td class="small text-muted">${e.date}</td>
          <td>${e.desc}</td>
          <td><span class="badge bg-light text-dark">${e.category}</span></td>
          <td class="small text-muted">${e.payment}</td>
          <td class="text-end fw-semibold">${formatCurrency(e.amount)}</td>
        `;
        tbody.appendChild(tr);
      });
    }

    /* -------------------- Chart -------------------- */
    let spendChart;
    function createChart(){
      const ctx = document.getElementById('spendChart').getContext('2d');
      spendChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: ['2025-08','2025-09','2025-10','2025-11'],
          datasets: [{
            label: 'Expenses',
            data: [12000,13500,22000,24320],
            tension: 0.4,
            fill: true,
            backgroundColor: 'rgba(99,102,241,0.12)',
            borderColor: 'rgba(99,102,241,1)'
          }]
        },
        options: {
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true }}
        }
      });
    }

    function updateOverview(){
      // placeholder to request data from server and update chart
      // e.g. call /api/overview?days=...
      console.log('range', document.getElementById('overviewRange').value);
    }

    /* -------------------- Quick add & Budget management (mock) -------------------- */
    function quickAddExpense(){
      const amount = parseFloat(document.getElementById('qa_amount').value||0);
      const category = document.getElementById('qa_category').value;
      const payment = document.getElementById('qa_payment').value;
      if(!amount) return alert('Enter amount');
      // push to sample data and repopulate
      sampleExpenses.unshift({date: new Date().toISOString().slice(0,10), desc: category+' (quick)', category, payment, amount});
      populateRecent();
      spendChart.data.datasets[0].data.push(spendChart.data.datasets[0].data.pop()+amount); // fake update
      spendChart.update();
      document.getElementById('quickAdd').reset();
    }

    function openBudgetModal(){
      const modal = new bootstrap.Modal(document.getElementById('budgetModal'));
      modal.show();
    }

    function saveBudget(){
      // collect and send to server
      const category = document.getElementById('b_category').value;
      const amount = parseFloat(document.getElementById('b_amount').value||0);
      console.log('Save budget', category, amount);
      bootstrap.Modal.getInstance(document.getElementById('budgetModal')).hide();
      alert('Budget saved (mock)');
    }

    function exportCsv(){
      // Example CSV export generator using mock data
      let csv = 'date,desc,category,payment,amount\n';
      sampleExpenses.forEach(e => csv += `${e.date},"${e.desc}",${e.category},${e.payment},${e.amount}\n`);
      const blob = new Blob([csv], {type: 'text/csv'});
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a'); a.href = url; a.download = 'expenses.csv'; a.click(); URL.revokeObjectURL(url);
    }

    function mockSearch(){ alert('Search is a demo — wire this to your API.'); }

    /* -------------------- Init -------------------- */
    document.addEventListener('DOMContentLoaded', () => {
      populateRecent();
      createChart();
    });
  </script>

</body>
</html>
