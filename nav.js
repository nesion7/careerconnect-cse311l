// Renders the shared header + footer for every page
// Each page calls: renderNav('pageid')

function renderNav(active) {
  const links = [
    { id:'index',        label:'Dashboard',    href:'index.html'        },
    { id:'students',     label:'Students',     href:'students.html'     },
    { id:'companies',    label:'Companies',    href:'companies.html'    },
    { id:'jobs',         label:'Jobs',         href:'jobs.html'         },
    { id:'applications', label:'Applications', href:'applications.html' },
    { id:'events',       label:'Events',       href:'events.html'       },
  ];

  const navHTML = links.map(l =>
    `<a href="${l.href}" class="${l.id === active ? 'active' : ''}">${l.label}</a>`
  ).join('');

  document.getElementById('site-header').innerHTML = `
    <div class="header-inner">
      <a href="index.html" class="logo">
        <span class="logo-icon">&#9670;</span> CareerConnect
      </a>
      <nav class="main-nav">${navHTML}</nav>
    </div>
  `;

  document.getElementById('site-footer').innerHTML = `
    <div class="footer-inner">
      CareerConnect &mdash; CSE311L Database Systems Lab &middot; Group 7 &middot; Section 3 &middot; North South University
      &middot; <a href="https://github.com/NihanNishan/careerconnect-cse311l" target="_blank">GitHub</a>
    </div>
  `;
}

// Badge helper
function badge(status) {
  const map = {
    'Applied':'b-applied','Shortlisted':'b-shortlisted','Interviewed':'b-interviewed',
    'Hired':'b-hired','Rejected':'b-rejected',
    'Full-Time':'b-fulltime','Internship':'b-internship',
    'Open':'b-open','Closed':'b-closed','Draft':'b-draft',
  };
  const cls = map[status] || 'b-grey';
  return `<span class="badge ${cls}">${status}</span>`;
}

// CGPA color helper
function cgpaClass(v) {
  return v >= 3.5 ? 'cgpa-high' : v >= 3.0 ? 'cgpa-mid' : 'cgpa-low';
}

// Format BDT salary
function bdt(n) {
  if (!n) return '—';
  return '৳' + Number(n).toLocaleString();
}

// Format date string nicely
function fmtDate(d) {
  if (!d) return '—';
  return new Date(d).toLocaleDateString('en-GB', { day:'2-digit', month:'short', year:'numeric' });
}
