// CareerConnect — Sample Data
// CSE311L · Group 7 · Section 3 · North South University
// All data sourced directly from careerconnect.sql

const CC = (() => {

const departments = [
  { id: 1, name: 'Computer Science & Engineering',      head: 'Dr. Farhana Rahman',  year: 2003 },
  { id: 2, name: 'Electrical & Electronic Engineering', head: 'Dr. Mahbub Alam',     year: 2001 },
  { id: 3, name: 'Business Administration',             head: 'Dr. Nasrin Sultana',  year: 1996 },
  { id: 4, name: 'Economics',                           head: 'Dr. Kamrul Hasan',    year: 1998 },
  { id: 5, name: 'Architecture',                        head: 'Dr. Rezaul Karim',    year: 2004 },
  { id: 6, name: 'Civil & Environmental Engineering',   head: 'Dr. Shirin Akhter',   year: 2006 },
];

const companies = [
  { id: 1, name: 'Nexora Technologies',        email: 'careers@nexora-tech.example',        phone: '+8801700000001', industry: 'Software & IT Services',    website: 'www.nexora-tech.example',        desc: 'Dhaka-based software house building web and mobile products for banks and retailers.' },
  { id: 2, name: 'Jamuna Fintech Ltd',         email: 'careers@jamunafintech.example',       phone: '+8801700000002', industry: 'Financial Technology',       website: 'www.jamunafintech.example',       desc: 'Digital payments and mobile banking platform serving over two million users.' },
  { id: 3, name: 'BlueDelta Telecom',          email: 'careers@bluedelta.example',           phone: '+8801700000003', industry: 'Telecommunications',         website: 'www.bluedelta.example',           desc: 'Mobile network operator running 4G/5G rollout across Bangladesh.' },
  { id: 4, name: 'Shonar Textiles & Apparel',  email: 'careers@shonartextiles.example',      phone: '+8801700000004', industry: 'Manufacturing',              website: 'www.shonartextiles.example',      desc: 'Export-oriented garment manufacturer with factories in Gazipur and Narayanganj.' },
  { id: 5, name: 'GreenGrid Energy',           email: 'careers@greengrid-energy.example',    phone: '+8801700000005', industry: 'Renewable Energy',           website: 'www.greengrid-energy.example',    desc: 'Solar and grid-modernisation projects for rural and industrial customers.' },
  { id: 6, name: 'Brainwave Analytics',        email: 'careers@brainwave-analytics.example', phone: '+8801700000006', industry: 'Data & AI',                  website: 'www.brainwave-analytics.example', desc: 'Analytics consultancy delivering forecasting and machine-learning solutions.' },
  { id: 7, name: 'Urban Canvas Architects',    email: 'careers@urbancanvas.example',         phone: '+8801700000007', industry: 'Architecture & Design',      website: 'www.urbancanvas.example',         desc: 'Architecture and urban design studio working on residential and public projects.' },
  { id: 8, name: 'Orbit Logistics',            email: 'careers@orbitlogistics.example',      phone: '+8801700000008', industry: 'Logistics & Supply Chain',   website: 'www.orbitlogistics.example',      desc: 'Last-mile delivery and warehousing company operating in eight divisions.' },
];

const skills = [
  { id:1,  name:'Python',              cat:'Programming'   },
  { id:2,  name:'Java',                cat:'Programming'   },
  { id:3,  name:'SQL',                 cat:'Database'      },
  { id:4,  name:'JavaScript',          cat:'Programming'   },
  { id:5,  name:'PHP',                 cat:'Programming'   },
  { id:6,  name:'C++',                 cat:'Programming'   },
  { id:7,  name:'Machine Learning',    cat:'Data Science'  },
  { id:8,  name:'Data Analysis',       cat:'Data Science'  },
  { id:9,  name:'MS Excel',            cat:'Tools'         },
  { id:10, name:'Communication',       cat:'Soft Skill'    },
  { id:11, name:'Teamwork',            cat:'Soft Skill'    },
  { id:12, name:'Project Management',  cat:'Soft Skill'    },
  { id:13, name:'AutoCAD',             cat:'Design'        },
  { id:14, name:'Circuit Design',      cat:'Engineering'   },
  { id:15, name:'Financial Modeling',  cat:'Finance'       },
  { id:16, name:'Network Configuration',cat:'Engineering'  },
];

// student_id → [skill_ids]
const studentSkills = {
  2111001042:[4,6,5], 2111002042:[6,4,5], 2121003042:[11,10,7,1],
  2121004042:[8,4,6,2], 2211005042:[1,6,7], 2211006042:[1,2,8,11],
  2221007042:[8,11,1], 2111008042:[1,6,16,14], 2121009042:[12,1,14,11],
  2211010042:[14,11,1,12], 2111011042:[9,10,8,11], 2121012042:[9,11,8,10],
  2211013042:[10,15,11], 2221014042:[15,12,8], 2111015042:[15,1,8],
  2121016042:[8,1,15,10], 2111017042:[11,12,10], 2211018042:[11,13,12,10],
  2111019042:[9,12,13], 2121020042:[9,12,13],
};

const students = [
  { id:2111001042, deptId:1, name:'Tanvir Ahmed',     email:'tanvir.ahmed@student.sample-nsu.edu',    phone:'+8801813606716', year:4, cgpa:3.62 },
  { id:2111002042, deptId:1, name:'Nusrat Jahan',     email:'nusrat.jahan@student.sample-nsu.edu',    phone:'+8801887263842', year:4, cgpa:3.88 },
  { id:2121003042, deptId:1, name:'Rafiul Islam',     email:'rafiul.islam@student.sample-nsu.edu',    phone:'+8801872631566', year:3, cgpa:3.15 },
  { id:2121004042, deptId:1, name:'Sadia Afrin',      email:'sadia.afrin@student.sample-nsu.edu',     phone:'+8801817252094', year:3, cgpa:3.41 },
  { id:2211005042, deptId:1, name:'Fahim Hossain',    email:'fahim.hossain@student.sample-nsu.edu',   phone:'+8801849908057', year:4, cgpa:2.95 },
  { id:2211006042, deptId:1, name:'Maliha Khan',      email:'maliha.khan@student.sample-nsu.edu',     phone:'+8801891558206', year:3, cgpa:3.72 },
  { id:2221007042, deptId:1, name:'Arif Chowdhury',   email:'arif.chowdhury@student.sample-nsu.edu',  phone:'+8801821893613', year:2, cgpa:3.05 },
  { id:2111008042, deptId:2, name:'Tasnim Akter',     email:'tasnim.akter@student.sample-nsu.edu',    phone:'+8801836417726', year:4, cgpa:3.34 },
  { id:2121009042, deptId:2, name:'Imran Sarker',     email:'imran.sarker@student.sample-nsu.edu',    phone:'+8801878958447', year:3, cgpa:2.86 },
  { id:2211010042, deptId:2, name:'Sumaiya Rahman',   email:'sumaiya.rahman@student.sample-nsu.edu',  phone:'+8801892996626', year:4, cgpa:3.57 },
  { id:2111011042, deptId:3, name:'Mehedi Hasan',     email:'mehedi.hasan@student.sample-nsu.edu',    phone:'+8801826273244', year:4, cgpa:3.20 },
  { id:2121012042, deptId:3, name:'Farzana Yasmin',   email:'farzana.yasmin@student.sample-nsu.edu',  phone:'+8801881141858', year:4, cgpa:3.48 },
  { id:2211013042, deptId:3, name:'Shakib Anwar',     email:'shakib.anwar@student.sample-nsu.edu',    phone:'+8801856319237', year:3, cgpa:2.91 },
  { id:2221014042, deptId:3, name:'Nabila Sultana',   email:'nabila.sultana@student.sample-nsu.edu',  phone:'+8801829559907', year:3, cgpa:3.66 },
  { id:2111015042, deptId:4, name:'Rakibul Karim',    email:'rakibul.karim@student.sample-nsu.edu',   phone:'+8801835511124', year:4, cgpa:3.10 },
  { id:2121016042, deptId:4, name:'Anika Tabassum',   email:'anika.tabassum@student.sample-nsu.edu',  phone:'+8801891299858', year:3, cgpa:3.52 },
  { id:2111017042, deptId:5, name:'Jubayer Alam',     email:'jubayer.alam@student.sample-nsu.edu',    phone:'+8801832898513', year:4, cgpa:3.28 },
  { id:2211018042, deptId:5, name:'Lamisa Noor',      email:'lamisa.noor@student.sample-nsu.edu',     phone:'+8801820340698', year:3, cgpa:3.44 },
  { id:2111019042, deptId:6, name:'Ashik Mahmud',     email:'ashik.mahmud@student.sample-nsu.edu',    phone:'+8801894427593', year:4, cgpa:3.02 },
  { id:2121020042, deptId:6, name:'Priya Das',        email:'priya.das@student.sample-nsu.edu',       phone:'+8801858544321', year:3, cgpa:3.30 },
];

const jobs = [
  { id:1,  companyId:1, title:'Junior Software Engineer',          type:'Full-Time',   dept:'Computer Science & Engineering',      minCgpa:3.0, minYear:4, salary:55000, location:'Dhaka (Gulshan)',         deadline:'2026-12-10', status:'Open'   },
  { id:2,  companyId:1, title:'Backend Developer (PHP/MySQL)',      type:'Full-Time',   dept:'Computer Science & Engineering',      minCgpa:2.8, minYear:3, salary:50000, location:'Dhaka (Gulshan)',         deadline:'2026-12-15', status:'Open'   },
  { id:3,  companyId:2, title:'Management Trainee Officer',         type:'Full-Time',   dept:'Business Administration',             minCgpa:3.0, minYear:4, salary:45000, location:'Dhaka (Motijheel)',       deadline:'2026-12-05', status:'Open'   },
  { id:4,  companyId:6, title:'Data Analyst',                       type:'Full-Time',   dept:'Any',                                 minCgpa:3.2, minYear:4, salary:60000, location:'Dhaka (Banani)',          deadline:'2026-12-12', status:'Open'   },
  { id:5,  companyId:3, title:'Network Engineer',                   type:'Full-Time',   dept:'Electrical & Electronic Engineering', minCgpa:3.0, minYear:4, salary:52000, location:'Dhaka (Mohakhali)',       deadline:'2026-11-30', status:'Open'   },
  { id:6,  companyId:5, title:'Electrical Engineer - Solar Projects',type:'Full-Time',  dept:'Electrical & Electronic Engineering', minCgpa:3.1, minYear:4, salary:58000, location:'Dhaka / Field visits',    deadline:'2026-12-20', status:'Open'   },
  { id:7,  companyId:4, title:'Production Planning Officer',        type:'Full-Time',   dept:'Business Administration',             minCgpa:2.8, minYear:4, salary:40000, location:'Gazipur',                 deadline:'2026-10-31', status:'Closed' },
  { id:8,  companyId:7, title:'Junior Architect',                   type:'Full-Time',   dept:'Architecture',                        minCgpa:3.0, minYear:4, salary:38000, location:'Dhaka (Dhanmondi)',       deadline:'2026-12-08', status:'Open'   },
  { id:9,  companyId:8, title:'Supply Chain Executive',             type:'Full-Time',   dept:'Any',                                 minCgpa:2.9, minYear:4, salary:42000, location:'Dhaka (Tejgaon)',         deadline:'2026-12-18', status:'Open'   },
  { id:10, companyId:5, title:'Site Engineer - Solar Civil Works',  type:'Full-Time',   dept:'Civil & Environmental Engineering',   minCgpa:3.0, minYear:4, salary:45000, location:'Field-based (Rajshahi)',  deadline:'2026-12-22', status:'Open'   },
  { id:11, companyId:1, title:'Software Engineering Intern',        type:'Internship',  dept:'Computer Science & Engineering',      minCgpa:2.8, minYear:3, salary:15000, location:'Dhaka (Gulshan)',         deadline:'2026-11-28', status:'Open'   },
  { id:12, companyId:6, title:'Data Science Intern',                type:'Internship',  dept:'Computer Science & Engineering',      minCgpa:3.0, minYear:3, salary:20000, location:'Dhaka (Banani)',          deadline:'2026-11-30', status:'Open'   },
  { id:13, companyId:2, title:'Finance Intern',                     type:'Internship',  dept:'Business Administration',             minCgpa:2.8, minYear:3, salary:12000, location:'Dhaka (Motijheel)',       deadline:'2026-11-25', status:'Open'   },
  { id:14, companyId:3, title:'Telecom Network Intern',             type:'Internship',  dept:'Electrical & Electronic Engineering', minCgpa:2.8, minYear:2, salary:10000, location:'Dhaka (Mohakhali)',       deadline:'2026-11-27', status:'Open'   },
  { id:15, companyId:7, title:'Architectural Intern',               type:'Internship',  dept:'Architecture',                        minCgpa:2.7, minYear:2, salary:8000,  location:'Dhaka (Dhanmondi)',       deadline:'2026-11-26', status:'Open'   },
  { id:16, companyId:8, title:'Operations Intern',                  type:'Internship',  dept:'Any',                                 minCgpa:2.5, minYear:2, salary:10000, location:'Dhaka (Tejgaon)',         deadline:'2026-12-01', status:'Open'   },
];

const applications = [
  { id:1,  studentId:2111002042, jobId:2,  status:'Applied',      appliedDate:'2026-11-02', offerSalary:null  },
  { id:2,  studentId:2121004042, jobId:2,  status:'Hired',        appliedDate:'2026-10-02', offerSalary:53000 },
  { id:3,  studentId:2211005042, jobId:2,  status:'Rejected',     appliedDate:'2026-10-12', offerSalary:null  },
  { id:4,  studentId:2211006042, jobId:2,  status:'Applied',      appliedDate:'2026-11-02', offerSalary:null  },
  { id:5,  studentId:2111011042, jobId:3,  status:'Shortlisted',  appliedDate:'2026-10-15', offerSalary:null  },
  { id:6,  studentId:2121012042, jobId:3,  status:'Hired',        appliedDate:'2026-09-23', offerSalary:45000 },
  { id:7,  studentId:2111011042, jobId:4,  status:'Hired',        appliedDate:'2026-09-27', offerSalary:60000 },
  { id:8,  studentId:2111008042, jobId:5,  status:'Interviewed',  appliedDate:'2026-09-17', offerSalary:null  },
  { id:9,  studentId:2211010042, jobId:5,  status:'Hired',        appliedDate:'2026-09-11', offerSalary:54000 },
  { id:10, studentId:2111017042, jobId:8,  status:'Shortlisted',  appliedDate:'2026-10-13', offerSalary:null  },
  { id:11, studentId:2111002042, jobId:9,  status:'Hired',        appliedDate:'2026-09-27', offerSalary:44000 },
  { id:12, studentId:2111015042, jobId:9,  status:'Shortlisted',  appliedDate:'2026-10-25', offerSalary:null  },
  { id:13, studentId:2111019042, jobId:9,  status:'Rejected',     appliedDate:'2026-09-24', offerSalary:null  },
  { id:14, studentId:2111019042, jobId:10, status:'Hired',        appliedDate:'2026-09-14', offerSalary:45000 },
  { id:15, studentId:2111001042, jobId:11, status:'Applied',      appliedDate:'2026-10-30', offerSalary:null  },
  { id:16, studentId:2121003042, jobId:11, status:'Hired',        appliedDate:'2026-09-10', offerSalary:18000 },
  { id:17, studentId:2121004042, jobId:11, status:'Interviewed',  appliedDate:'2026-09-05', offerSalary:null  },
  { id:18, studentId:2211005042, jobId:11, status:'Interviewed',  appliedDate:'2026-09-14', offerSalary:null  },
  { id:19, studentId:2121004042, jobId:12, status:'Rejected',     appliedDate:'2026-09-10', offerSalary:null  },
  { id:20, studentId:2211006042, jobId:12, status:'Shortlisted',  appliedDate:'2026-11-02', offerSalary:null  },
  { id:21, studentId:2211013042, jobId:13, status:'Rejected',     appliedDate:'2026-10-07', offerSalary:null  },
  { id:22, studentId:2221014042, jobId:13, status:'Applied',      appliedDate:'2026-10-20', offerSalary:null  },
  { id:23, studentId:2111008042, jobId:14, status:'Applied',      appliedDate:'2026-11-05', offerSalary:null  },
  { id:24, studentId:2121009042, jobId:14, status:'Rejected',     appliedDate:'2026-10-11', offerSalary:null  },
  { id:25, studentId:2211010042, jobId:14, status:'Applied',      appliedDate:'2026-11-01', offerSalary:null  },
  { id:26, studentId:2111017042, jobId:15, status:'Rejected',     appliedDate:'2026-09-13', offerSalary:null  },
  { id:27, studentId:2211018042, jobId:15, status:'Applied',      appliedDate:'2026-10-24', offerSalary:null  },
  { id:28, studentId:2111001042, jobId:16, status:'Rejected',     appliedDate:'2026-09-26', offerSalary:null  },
  { id:29, studentId:2111002042, jobId:16, status:'Applied',      appliedDate:'2026-10-21', offerSalary:null  },
  { id:30, studentId:2111015042, jobId:16, status:'Interviewed',  appliedDate:'2026-09-20', offerSalary:null  },
  { id:31, studentId:2111019042, jobId:16, status:'Applied',      appliedDate:'2026-11-11', offerSalary:null  },
  { id:32, studentId:2121003042, jobId:16, status:'Interviewed',  appliedDate:'2026-09-06', offerSalary:null  },
  { id:33, studentId:2121009042, jobId:16, status:'Shortlisted',  appliedDate:'2026-10-11', offerSalary:null  },
  { id:34, studentId:2121012042, jobId:16, status:'Applied',      appliedDate:'2026-11-03', offerSalary:null  },
  { id:35, studentId:2121016042, jobId:16, status:'Rejected',     appliedDate:'2026-10-04', offerSalary:null  },
  { id:36, studentId:2121020042, jobId:16, status:'Interviewed',  appliedDate:'2026-09-21', offerSalary:null  },
  { id:37, studentId:2211005042, jobId:16, status:'Hired',        appliedDate:'2026-09-11', offerSalary:13000 },
  { id:38, studentId:2211013042, jobId:16, status:'Shortlisted',  appliedDate:'2026-10-30', offerSalary:null  },
  { id:39, studentId:2211018042, jobId:16, status:'Rejected',     appliedDate:'2026-10-04', offerSalary:null  },
  { id:40, studentId:2221007042, jobId:16, status:'Interviewed',  appliedDate:'2026-09-05', offerSalary:null  },
  { id:41, studentId:2221014042, jobId:16, status:'Applied',      appliedDate:'2026-10-22', offerSalary:null  },
];

const placements = [
  { id:1, studentId:2121004042, companyId:1, jobTitle:'Backend Developer (PHP/MySQL)',      joinDate:'2027-01-16', salary:53000, type:'Full-Time',  acadYear:'2026-2027' },
  { id:2, studentId:2121012042, companyId:2, jobTitle:'Management Trainee Officer',         joinDate:'2027-01-19', salary:45000, type:'Full-Time',  acadYear:'2026-2027' },
  { id:3, studentId:2111011042, companyId:6, jobTitle:'Data Analyst',                       joinDate:'2027-01-24', salary:60000, type:'Full-Time',  acadYear:'2026-2027' },
  { id:4, studentId:2211010042, companyId:3, jobTitle:'Network Engineer',                   joinDate:'2027-01-22', salary:54000, type:'Full-Time',  acadYear:'2026-2027' },
  { id:5, studentId:2111002042, companyId:8, jobTitle:'Supply Chain Executive',             joinDate:'2027-01-08', salary:44000, type:'Full-Time',  acadYear:'2026-2027' },
  { id:6, studentId:2111019042, companyId:5, jobTitle:'Site Engineer - Solar Civil Works',  joinDate:'2027-01-22', salary:45000, type:'Full-Time',  acadYear:'2026-2027' },
  { id:7, studentId:2121003042, companyId:1, jobTitle:'Software Engineering Intern',        joinDate:'2026-12-02', salary:18000, type:'Internship', acadYear:'2026-2027' },
  { id:8, studentId:2211005042, companyId:8, jobTitle:'Operations Intern',                  joinDate:'2026-12-16', salary:13000, type:'Internship', acadYear:'2026-2027' },
];

const events = [
  { id:1, companyId:1, title:'Nexora Tech Talk: Building Scalable APIs', type:'Seminar',           date:'2026-10-14T15:00', location:'NSU Auditorium',         maxAttendees:120 },
  { id:2, companyId:6, title:'Data Science Bootcamp',                    type:'Workshop',          date:'2026-10-24T10:00', location:'Lab 5, Block B',         maxAttendees:40  },
  { id:3, companyId:2, title:'Jamuna Fintech Career Info Session',       type:'Info Session',      date:'2026-11-05T14:00', location:'Room 301, Block A',      maxAttendees:80  },
  { id:4, companyId:3, title:'BlueDelta Campus Recruitment Drive',       type:'Recruitment Drive', date:'2026-11-09T10:00', location:'Student Plaza',          maxAttendees:150 },
  { id:5, companyId:5, title:'Green Energy Careers Seminar',             type:'Seminar',           date:'2026-11-19T15:00', location:'Room 215, Block C',      maxAttendees:70  },
  { id:6, companyId:8, title:'Orbit Logistics Operations Day',           type:'Workshop',          date:'2026-11-26T11:00', location:'Seminar Hall 2',         maxAttendees:50  },
  { id:7, companyId:7, title:'Urban Canvas Portfolio Review Day',        type:'Workshop',          date:'2026-12-03T10:00', location:'Design Studio, Block D', maxAttendees:30  },
  { id:8, companyId:1, title:'Nexora Code Sprint Competition',           type:'Competition',       date:'2026-12-12T09:00', location:'Lab 3, Block B',         maxAttendees:60  },
];

// attendance per event: eventId → count of non-cancelled registrations
const eventRegistered = { 1:8, 2:9, 3:10, 4:9, 5:11, 6:12, 7:9, 8:8 };

// Helper lookups
const deptMap     = Object.fromEntries(departments.map(d => [d.id, d.name]));
const companyMap  = Object.fromEntries(companies.map(c => [c.id, c]));
const studentMap  = Object.fromEntries(students.map(s => [s.id, s]));
const jobMap      = Object.fromEntries(jobs.map(j => [j.id, j]));
const skillMap    = Object.fromEntries(skills.map(s => [s.id, s.name]));

function getStudentSkills(sid) {
  return (studentSkills[sid] || []).map(id => skillMap[id]);
}

function getStudentApps(sid) {
  return applications.filter(a => a.studentId === sid);
}

function getStudentPlacement(sid) {
  return placements.find(p => p.studentId === sid) || null;
}

function getCompanyJobs(cid) {
  return jobs.filter(j => j.companyId === cid);
}

function getJobApps(jid) {
  return applications.filter(a => a.jobId === jid);
}

return {
  departments, companies, skills, students, jobs,
  applications, placements, events, eventRegistered,
  deptMap, companyMap, studentMap, jobMap, skillMap,
  getStudentSkills, getStudentApps, getStudentPlacement,
  getCompanyJobs, getJobApps,
};

})();
