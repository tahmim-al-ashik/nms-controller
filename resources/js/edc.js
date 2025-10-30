document.addEventListener('DOMContentLoaded', () => {
  /* Persisted theme */
  const root = document.documentElement;
  const themeToggle = document.querySelector('.theme-toggle');
  const stored = localStorage.getItem('edc-theme');
  if (stored) root.setAttribute('data-theme', stored);
  const setTheme = (mode) => {
    root.setAttribute('data-theme', mode);
    localStorage.setItem('edc-theme', mode);
    themeToggle?.setAttribute('aria-pressed', String(mode === 'dark'));
  };
  themeToggle?.addEventListener('click', () => {
    setTheme((root.getAttribute('data-theme') || '') === 'dark' ? 'light' : 'dark');
  });

  /* Sidebar submenu toggles */
  // document.querySelectorAll('.submenu-toggle').forEach(link => {
  //   link.addEventListener('click', (e) => {
  //     e.preventDefault();
  //     const li = link.closest('.nav-item');
  //     const open = li.classList.toggle('open');
  //     link.querySelector('.nav-item-toggle').textContent = open ? '—' : '+';
  //     link.setAttribute('aria-expanded', String(open));
  //   });
  // });


  /* Sidebar submenu toggles (accordion + a11y) */
document.querySelectorAll('.submenu-toggle').forEach(link => {
  link.addEventListener('click', (e) => {
    e.preventDefault();
    const li = link.closest('.nav-item');
    const list = li?.parentElement;
    const willOpen = !li.classList.contains('open');

    // close siblings (accordion)
    if (list){
      list.querySelectorAll(':scope > .nav-item.open').forEach(other => {
        if (other !== li){
          other.classList.remove('open');
          const t = other.querySelector(':scope > .submenu-toggle .nav-item-toggle');
          if (t) t.textContent = '+';
          const btn = other.querySelector(':scope > .submenu-toggle');
          btn?.setAttribute('aria-expanded','false');
        }
      });
    }

    // toggle current
    li.classList.toggle('open', willOpen);
    link.querySelector('.nav-item-toggle').textContent = willOpen ? '—' : '+';
    link.setAttribute('aria-expanded', String(willOpen));
  });
});

  /* Collapse sidebar (desktop) or open off-canvas (mobile) */
  const menuToggle = document.querySelector('.menu-toggle');
  const sidebar = document.getElementById('sidebar');

  const backdrop = document.createElement('div');
  backdrop.style.position = 'fixed';
  backdrop.style.inset = '0';
  backdrop.style.background = 'rgba(0,0,0,.25)';
  backdrop.style.zIndex = '90';
  backdrop.style.display = 'none';
  document.body.appendChild(backdrop);

  const isMobile = () => matchMedia('(max-width: 900px)').matches;
  function openSidebarMobile() {
    sidebar.classList.add('open');
    backdrop.style.display = 'block';
    document.body.classList.remove('sidebar-collapsed');
  }
  function closeSidebarMobile() {
    sidebar.classList.remove('open');
    backdrop.style.display = 'none';
  }
  menuToggle?.addEventListener('click', () => {
    if (isMobile()) {
      if (sidebar.classList.contains('open')) closeSidebarMobile(); else openSidebarMobile();
    } else {
      document.body.classList.toggle('sidebar-collapsed');
    }
  });
  backdrop.addEventListener('click', closeSidebarMobile);
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && isMobile() && sidebar.classList.contains('open')) {
      closeSidebarMobile();
    }
  });

  /* User menu popover */
  const userProfile = document.querySelector('.user-profile');
  const userMenu = document.querySelector('.user-menu');
  const toggleUserMenu = (show) => {
    if (!userMenu || !userProfile) return;
    userMenu.classList.toggle('active', show);
    userProfile.setAttribute('aria-expanded', String(show));
  };
  userProfile?.addEventListener('click', (e) => { e.stopPropagation(); toggleUserMenu(!userMenu.classList.contains('active')); });
  userProfile?.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggleUserMenu(!userMenu.classList.contains('active')); } });
  document.addEventListener('click', (e) => { if (userProfile && !userProfile.contains(e.target)) toggleUserMenu(false); });

  /* Donut rendering */
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function renderDonut(chartEl){
    const svg = chartEl.querySelector('svg');
    const bg = svg?.querySelector('.chart-bg');
    const r = bg?.r?.baseVal?.value;
    if (!r) return;
    const cx = bg.cx.baseVal.value, cy = bg.cy.baseVal.value;
    const C = 2 * Math.PI * r;

    const isLarge = chartEl.classList.contains('large-donut-chart');
    const rs = getComputedStyle(document.documentElement);
    const gapDeg = parseFloat(rs.getPropertyValue(isLarge ? '--gap-deg-lg' : '--gap-deg-sm')) || (isLarge ? 2.2 : 2.0);
    const gapLen = (gapDeg / 360) * C;

    const baseSeg = svg.querySelector('.chart-segment-green') || svg.querySelector('.chart-segment-red') || svg.querySelector('.chart-segment-yellow');
    const strokeWidth = baseSeg ? parseFloat(getComputedStyle(baseSeg).strokeWidth) : 10;
    const innerRimWidth = isLarge ? parseFloat(rs.getPropertyValue('--inner-rim-width-lg')) || 2.5 : parseFloat(rs.getPropertyValue('--inner-rim-width-sm')) || 2.0;

    if (!svg.querySelector('.chart-inner-rim')){
      const rim = document.createElementNS('http://www.w3.org/2000/svg','circle');
      rim.setAttribute('class','chart-inner-rim');
      rim.setAttribute('cx', cx); rim.setAttribute('cy', cy);
      rim.setAttribute('r', (r - strokeWidth/2).toString());
      rim.setAttribute('stroke-width', innerRimWidth.toString());
      if (baseSeg) svg.insertBefore(rim, baseSeg); else svg.appendChild(rim);
    }
    if (!svg.querySelector('.chart-sweep')){
      const sweep = document.createElementNS('http://www.w3.org/2000/svg','circle');
      sweep.setAttribute('class','chart-sweep'); sweep.setAttribute('cx', cx); sweep.setAttribute('cy', cy); sweep.setAttribute('r', r);
      svg.appendChild(sweep);
    }
    chartEl.classList.add('live');

    const values = {
      Active:   parseFloat(chartEl.dataset.active)   || 0,
      Inactive: parseFloat(chartEl.dataset.inactive) || 0,
      Pending:  parseFloat(chartEl.dataset.pending)  || 0
    };
    const total = values.Active + values.Inactive + values.Pending;
    if (!total) return;

    const segs = [
      { cls: '.chart-segment-green',  label: 'Active',   value: values.Active },
      { cls: '.chart-segment-red',    label: 'Inactive', value: values.Inactive },
      { cls: '.chart-segment-yellow', label: 'Pending',  value: values.Pending }
    ];
    let accPct = 0;
    segs.forEach(({cls, label, value}) => {
      const el = svg.querySelector(cls);
      if (!el || value <= 0) return;
      const pct = value / total;
      const rawArc = pct * C;
      const arc = Math.max(0, rawArc - gapLen);
      const startDeg = accPct * 360;
      el.style.transform = `rotate(${startDeg}deg)`;
      if (reduceMotion){
        el.style.transition = 'none'; el.style.opacity = 1; el.style.strokeDasharray = `${arc} ${C - arc}`; el.style.strokeDashoffset = 0;
      } else {
        el.style.strokeDasharray = `0 ${C}`; el.style.strokeDashoffset = 0;
        requestAnimationFrame(() => { el.style.opacity = 1; el.style.strokeDasharray = `${arc} ${C - arc}`; });
      }
      const percentText = (pct * 100).toFixed(2) + '%';
      el.setAttribute('aria-label', `${label}: ${value} (${percentText})`);
      accPct += pct;
    });

    const tooltip = chartEl.querySelector('.tooltip');
    function showTip(evt, label, value){
      if (!tooltip) return;
      const pct = ((value/total)*100).toFixed(2);
      tooltip.innerHTML = `<strong>${label}</strong> <span class="percent">${pct}%</span> <span class="muted">(${value.toLocaleString()})</span>`;
      const rect = chartEl.getBoundingClientRect();
      const x = (evt.clientX ?? (rect.left + rect.width/2)) - rect.left;
      const y = (evt.clientY ?? rect.top) - rect.top;
      tooltip.style.left = x + 'px'; tooltip.style.top = y + 'px';
      tooltip.classList.add('visible');
    }
    function hideTip(){ tooltip && tooltip.classList.remove('visible'); }

    const map = { '.chart-segment-green':'Active', '.chart-segment-red':'Inactive', '.chart-segment-yellow':'Pending' };
    Object.entries(map).forEach(([selector,label])=>{
      const el = svg.querySelector(selector);
      if (!el) return;
      const val = values[label];
      el.addEventListener('pointerenter', e => { el.classList.add('seg-hover'); showTip(e, label, val); });
      el.addEventListener('pointermove',  e => showTip(e, label, val));
      el.addEventListener('pointerleave', () => { el.classList.remove('seg-hover'); hideTip(); });
      el.addEventListener('focus', e => showTip(e, label, val));
      el.addEventListener('blur',  hideTip);
      el.addEventListener('keydown', e => { if (e.key==='Escape') hideTip(); });
    });
  }

  const observer = new IntersectionObserver((entries, obs)=>{
    entries.forEach(entry=>{
      if (entry.isIntersecting){
        renderDonut(entry.target);
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: .4 });
  document.querySelectorAll('.donut-chart').forEach(chart => observer.observe(chart));

  /* Filter scopes (works for multiple filter blocks) */
  function wireFilterScope(scopeEl){
    const statusSelect = scopeEl.querySelector('[data-role="status-filter"]');
    const chips = scopeEl.querySelector('[data-role="filter-chips"]');
    const resetBtn = scopeEl.querySelector('[data-role="reset-filters"]');

    function applyStatusFilter(val){
      document.body.classList.remove('status-filter-active','status-filter-inactive','status-filter-pending');
      if (val==='active')   document.body.classList.add('status-filter-active');
      if (val==='inactive') document.body.classList.add('status-filter-inactive');
      if (val==='pending')  document.body.classList.add('status-filter-pending');
      reflectChip(val);
    }
    function reflectChip(val){
      if (!chips) return;
      chips.innerHTML = '';
      if (val && val !== 'all'){
        const chip = document.createElement('span');
        chip.className = 'chip';
        const color = val==='active' ? '#16a34a' : (val==='inactive' ? '#dc2626' : '#facc15');
        chip.innerHTML = `<span class="dot" style="background:${color}"></span> Status: ${val.charAt(0).toUpperCase()+val.slice(1)} <span class="x" aria-label="Clear Status filter" title="Clear">✕</span>`;
        chip.querySelector('.x').addEventListener('click', () => { statusSelect.value='all'; applyStatusFilter('all'); });
        chips.appendChild(chip);
      }
    }

    statusSelect?.addEventListener('change', e => applyStatusFilter(e.target.value));
    resetBtn?.addEventListener('click', () => { if (!statusSelect) return; statusSelect.value='all'; applyStatusFilter('all'); });

    // Legend click -> filter (shared legend still works)
    document.querySelectorAll('.legend-item').forEach(item=>{
      item.addEventListener('click', ()=>{
        const seg = item.dataset.seg; // green/red/yellow
        const val = seg==='green' ? 'active' : seg==='red' ? 'inactive' : 'pending';
        if (!statusSelect) return;
        const isSame = statusSelect.value === val;
        statusSelect.value = isSame ? 'all' : val;
        applyStatusFilter(statusSelect.value);
      });
    });

    if (statusSelect) applyStatusFilter(statusSelect.value);
  }
  document.querySelectorAll('[data-filter-scope]').forEach(wireFilterScope);

  /* Edit profile image + demo actions */
  const photoInput = document.getElementById('prof-photo-upload');
  const photoImg   = document.getElementById('prof-photo');
  const removeBtn  = document.getElementById('prof-remove-photo');
  const cancelBtn  = document.getElementById('prof-cancel-btn');
  const saveBtn    = document.getElementById('prof-save-btn');

  const placeholderSrc = 'https://placehold.co/100x100/FFC107/FFFFFF?text=SA';
  let lastObjectUrl = null;
  function revokeLastUrl(){ if (lastObjectUrl){ URL.revokeObjectURL(lastObjectUrl); lastObjectUrl = null; } }
  photoInput?.addEventListener('change', (e)=>{
    const file = e.target.files && e.target.files[0];
    if (!file) return;
    revokeLastUrl();
    const url = URL.createObjectURL(file);
    lastObjectUrl = url;
    if (photoImg) photoImg.src = url;
  });
  removeBtn?.addEventListener('click', (e)=>{
    e.preventDefault();
    revokeLastUrl();
    if (photoImg) photoImg.src = placeholderSrc;
    if (photoInput) photoInput.value = '';
  });
  cancelBtn?.addEventListener('click', (e)=>{
    e.preventDefault();
    removeBtn?.click();
    const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val; };
    setVal('prof-name', 'Sub Admin');
    setVal('prof-email', 'imjagejilo@mailinator.com');
    setVal('prof-mobile', '01725412547');
    setVal('prof-whatsapp', '01725412547');
    setVal('prof-division', 'Dhaka');
    setVal('prof-district', 'Tangail');
    setVal('prof-upazila', 'Delduar');
    setVal('prof-union', 'Lauhati');
    setVal('prof-address', '1600 Fake Street');
    setVal('prof-current-password', '');
    setVal('prof-new-password', '');
    setVal('prof-confirm-password', '');
  });
  saveBtn?.addEventListener('click', (e)=>{
    e.preventDefault();
    const np = document.getElementById('prof-new-password')?.value || '';
    const cp = document.getElementById('prof-confirm-password')?.value || '';
    if (np && np !== cp){
      alert('New Password and Confirm New Password do not match.');
      return;
    }
    alert('Changes saved (demo). Wire this to your API.');
  });
  window.addEventListener('beforeunload', revokeLastUrl);

  /* Permissions: select/deselect all */
  const selectAllBtn = document.getElementById('selectAllBtn');
  const deselectAllBtn = document.getElementById('deselectAllBtn');
  const allCheckboxes = document.querySelectorAll('input[name="permissions[]"]');
  selectAllBtn?.addEventListener('click', () => { allCheckboxes.forEach(cb => cb.checked = true); });
  deselectAllBtn?.addEventListener('click', () => { allCheckboxes.forEach(cb => cb.checked = false); });

  /* Username copy & password toggle (table) */
  document.querySelectorAll('.js-copy-username').forEach(btn => {
    btn.addEventListener('click', () => {
      const username = btn.closest('td')?.querySelector('.js-username')?.textContent?.trim();
      if (!username) return;
      navigator.clipboard.writeText(username).then(() => {
        btn.title = 'Copied!'; setTimeout(()=> btn.title='Copy Username', 1000);
      });
    });
  });
  document.querySelectorAll('.js-toggle-password').forEach(btn => {
    btn.addEventListener('click', () => {
      const span = btn.closest('td')?.querySelector('.js-password');
      if (!span) return;
      const visible = span.getAttribute('data-visible') === 'true';
      const actual = span.getAttribute('data-actual') || '';
      if (visible) {
        span.textContent = '●●●●●●';
        span.setAttribute('data-visible','false');
        btn.title = 'View Password';
      } else {
        span.textContent = actual;
        span.setAttribute('data-visible','true');
        btn.title = 'Hide Password';
      }
    });
  });


// resources/js/pages/router-graph.js
function onReady(cb) {
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', cb, { once: true });
  } else {
    cb();
  }
}

onReady(() => {
  const btn = document.querySelector('#fetch-data-btn');
  const status = document.querySelector('#status-message');
  if (!btn || !status) return;

let routerId = btn?.dataset?.routerId;
if (!routerId) {
  // fallback: pull numeric id from /edcpanel/routers/{id}(/something)
  const m = location.pathname.match(/\/routers\/(\d+)(?:\/|$)/);
  if (m) routerId = m[1];
}

  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

  btn.addEventListener('click', () => {
    btn.disabled = true;
    btn.textContent = 'Requesting...';
    status.style.display = 'block';
    status.className = 'alert alert-info';
    status.textContent = 'Request sent to router...';

    fetch(`/edcpanel/routers/${routerId}/fetch-live-data`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrf,
      },
      body: '{}',
    })
      .then(r => {
        if (!r.ok) throw new Error(`HTTP ${r.status}`);
        return r.json();
      })
      .then(data => {
        status.className = 'alert alert-success';
        status.textContent = data.message || 'Refresh queued.';
      })
      .catch(err => {
        console.error('[router-graph.js] POST failed', err);
        status.className = 'alert alert-danger';
        status.textContent = 'A critical error occurred. Check the browser console.';
      })
      .finally(() => {
        setTimeout(() => {
          btn.disabled = false;
          btn.textContent = 'Fetch Live Data';
        }, 3000);
      });
  });

  console.log('[router-graph.js] Bound click handler ✅');
});



// resources/js/pages/router-show.js
function onReady(cb) {
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', cb, { once: true });
  } else {
    cb();
  }
}

onReady(() => {
  const btn = document.querySelector('#fetch-data-btn');
  const status = document.querySelector('#status-message');
  if (!btn || !status) return; // Not on this page

  let routerId = btn?.dataset?.routerId;
if (!routerId) {
  // fallback: pull numeric id from /edcpanel/routers/{id}(/something)
  const m = location.pathname.match(/\/routers\/(\d+)(?:\/|$)/);
  if (m) routerId = m[1];
}

  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

  // DOM elements for updates
  const staticEls = {
    model: document.getElementById('static-model'),
    serial: document.getElementById('static-serial'),
    ip: document.getElementById('static-ip'),
    oui: document.getElementById('static-oui'),
    ssid: document.getElementById('static-ssid'),
    tr069User: document.getElementById('static-tr069-user'),
    swVer: document.getElementById('static-sw-ver'),
    hwVer: document.getElementById('static-hw-ver'),
    activation: document.getElementById('static-activation'),
  };
  const liveEls = {
    download: document.getElementById('live-download'),
    upload: document.getElementById('live-upload'),
    uptime: document.getElementById('live-uptime'),
    status: document.getElementById('live-status'),
    inform: document.getElementById('live-inform'),
    usersCount: document.getElementById('connected-users-count'),
    usersTable: document.getElementById('connected-users-table'),
  };

  function updateUI(routerData, telemetryData, devicesData) {
    if (staticEls.model) staticEls.model.textContent = routerData.router_model || 'N/A';
    if (staticEls.serial) staticEls.serial.textContent = routerData.serial_number || 'N/A';
    if (staticEls.ip) staticEls.ip.textContent = routerData.ipv4_address || 'N/A';
    if (staticEls.oui) staticEls.oui.textContent = routerData.oui || 'N/A';
    if (staticEls.ssid) staticEls.ssid.textContent = routerData.ssid || 'N/A';
    if (staticEls.tr069User) staticEls.tr069User.textContent = routerData.tr069_username || 'N/A';
    if (staticEls.swVer) staticEls.swVer.textContent = routerData.software_version || 'N/A';
    if (staticEls.hwVer) staticEls.hwVer.textContent = routerData.hardware_version || 'N/A';
    if (staticEls.activation && routerData.activation_date) {
      staticEls.activation.textContent = new Date(routerData.activation_date).toLocaleDateString('en-GB');
    }

    if (telemetryData) {
      if (liveEls.download) liveEls.download.textContent = `${(telemetryData.bytes_received / (1024*1024*1024)).toFixed(2)} GB`;
      if (liveEls.upload) liveEls.upload.textContent = `${(telemetryData.bytes_sent / (1024*1024*1024)).toFixed(2)} GB`;
      if (liveEls.uptime) {
        const uptime = new Date(telemetryData.uptime_seconds * 1000).toISOString().substr(11, 8);
        liveEls.uptime.textContent = uptime.replace(/^00:/, '');
      }
      if (liveEls.status) {
        liveEls.status.innerHTML = `<span class="badge bg-${telemetryData.status === 'online' ? 'success' : 'danger'}">${telemetryData.status}</span>`;
      }
      if (liveEls.inform) liveEls.inform.textContent = 'Just now';
    }

    if (Array.isArray(devicesData) && liveEls.usersCount && liveEls.usersTable) {
      liveEls.usersCount.textContent = devicesData.length;
      liveEls.usersTable.innerHTML = '';
      if (devicesData.length > 0) {
        devicesData.forEach(d => {
          liveEls.usersTable.insertAdjacentHTML('beforeend', `
            <tr>
              <td>${d.hostname || 'N/A'}</td>
              <td>${d.mac_address}</td>
              <td>${d.ip_address}</td>
              <td><span class="badge bg-success">Online</span></td>
            </tr>
          `);
        });
      } else {
        liveEls.usersTable.innerHTML = '<tr><td colspan="4" class="text-center">No connected devices found.</td></tr>';
      }
    }
  }

  function setStatus(cls, text) {
    status.className = `alert ${cls}`;
    status.textContent = text;
    status.style.display = 'block';
  }

  let pollTimer = null;
  let pollDeadline = 0;

  function poll() {
    if (Date.now() > pollDeadline) {
      clearInterval(pollTimer);
      pollTimer = null;
      setStatus('alert-warning', 'No live update yet. The router may be behind NAT; will update on next Inform.');
      btn.disabled = false;
      btn.textContent = 'Fetch Live Data';
      return;
    }

    fetch(`/edcpanel/routers/${routerId}/live-data`, { headers: { 'Accept': 'application/json' }})
      .then(r => r.json())
      .then(result => {
        if (result.status === 'success') {
          clearInterval(pollTimer);
          pollTimer = null;
          updateUI(result.router, result.telemetry, result.devices);
          setStatus('alert-success', 'Live data updated!');
          btn.disabled = false;
          btn.textContent = 'Fetch Live Data';
        } else {
          setStatus('alert-info', 'Waiting for router to report back...');
        }
      })
      .catch(() => {
        clearInterval(pollTimer);
        pollTimer = null;
        setStatus('alert-danger', 'An error occurred while fetching data.');
        btn.disabled = false;
        btn.textContent = 'Fetch Live Data';
      });
  }

  btn.addEventListener('click', () => {
    btn.disabled = true;
    btn.textContent = 'Requesting...';
    setStatus('alert-info', 'Request sent. Polling for live response...');

    // ~40s cap
    pollDeadline = Date.now() + 40000;

    fetch(`/edcpanel/routers/${routerId}/fetch-live-data`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrf,
      },
      body: '{}',
    })
      .then(() => {
        // start polling every 3s
        poll();
        pollTimer = setInterval(poll, 3000);
      })
      .catch(() => {
        setStatus('alert-danger', 'Failed to send refresh request.');
        btn.disabled = false;
        btn.textContent = 'Fetch Live Data';
      });
  });

  // Helpful log so you can see the page JS loaded
  console.log('[router-show.js] Bound click handler ✅');
});





  // --- mini menu js ----

  // Kebab popovers for Institution submenu
(function(){
  const buttons = document.querySelectorAll('.js-inst-menu-btn');
  let openMenu = null;

  function closeMenu() {
    if (!openMenu) return;
    openMenu.setAttribute('aria-hidden','true');
    const btnId = openMenu.getAttribute('id');
    const btn = document.querySelector(`.js-inst-menu-btn[data-menu-id="${btnId}"]`);
    btn && btn.setAttribute('aria-expanded','false');
    openMenu = null;
  }

  function positionMenu(menu, btn){
    const r = btn.getBoundingClientRect();
    const top = r.top + window.scrollY + r.height + 6; // under the dots
    const left = r.left + window.scrollX - (menu.offsetWidth - r.width); // right-align
    menu.style.top = `${top}px`;
    menu.style.left = `${Math.max(10, left)}px`;
  }

  buttons.forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();
      const id = btn.getAttribute('data-menu-id');
      const menu = document.getElementById(id);
      if (!menu) return;

      // toggle
      const willOpen = menu.getAttribute('aria-hidden') !== 'false';
      closeMenu();
      if (willOpen) {
        menu.setAttribute('aria-hidden','false');
        btn.setAttribute('aria-expanded','true');
        positionMenu(menu, btn);
        openMenu = menu;
      }
    });
  });






  // Close on outside / escape / resize / scroll
  document.addEventListener('click', e => {
    if (!openMenu) return;
    const btn = document.querySelector(`.js-inst-menu-btn[data-menu-id="${openMenu.id}"]`);
    if (btn && (btn.contains(e.target) || openMenu.contains(e.target))) return;
    closeMenu();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });
  window.addEventListener('resize', closeMenu);
  window.addEventListener('scroll', closeMenu, true);
})();

});
