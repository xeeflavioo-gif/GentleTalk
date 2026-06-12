<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GentleTalk — Admin Portal</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
<style>
:root {
  --blue-700: #1d4ed8;
  --blue-600: #2563eb;
  --blue-500: #3b82f6;
  --blue-400: #60a5fa;
  --blue-100: #dbeafe;
  --blue-50:  #eff6ff;
  --green-600: #16a34a;
  --green-500: #22c55e;
  --green-100: #dcfce7;
  --amber-600: #d97706;
  --amber-100: #fef3c7;
  --orange-100: #ffedd5;
  --orange-600: #ea580c;
  --red-600:  #dc2626;
  --red-100:  #fee2e2;
  --purple-100: #ede9fe;
  --purple-600: #7c3aed;
  --teal-100: #ccfbf1;
  --teal-600: #0d9488;
  --gray-900: #111827;
  --gray-800: #1f2937;
  --gray-700: #374151;
  --gray-600: #4b5563;
  --gray-500: #6b7280;
  --gray-400: #9ca3af;
  --gray-300: #d1d5db;
  --gray-200: #e5e7eb;
  --gray-100: #f3f4f6;
  --gray-50:  #f9fafb;
  --white: #ffffff;
  --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
  --shadow:    0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.04);
  --shadow-md: 0 4px 6px rgba(0,0,0,0.07), 0 2px 4px rgba(0,0,0,0.05);
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--gray-50);color:var(--gray-800);min-height:100vh;font-size:14px;overflow-x:hidden;}
a{text-decoration:none;}
button{font-family:'DM Sans',sans-serif;cursor:pointer;}
input,select,textarea{font-family:'DM Sans',sans-serif;}

.app{display:flex;height:100vh;overflow:hidden;}

/* SIDEBAR */
.sidebar{width:224px;background:var(--white);border-right:1px solid var(--gray-100);display:flex;flex-direction:column;flex-shrink:0;overflow:hidden;}
.logo-wrap{padding:20px 20px 16px;display:flex;align-items:center;gap:10px;}
.logo-icon{width:36px;height:36px;border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;}
.logo-icon img.logo-img{width:100%;height:100%;object-fit:contain;}
.logo-text{font-size:17px;font-weight:700;color:#1E4075;}
.logo-text span{color:#6C9BE9;}

.admin-card{margin:0 12px 12px;border:1px solid var(--gray-200);border-radius:12px;padding:12px;display:flex;align-items:center;gap:10px;}
.admin-avatar{width:40px;height:40px;border-radius:50%;background:none;display:flex;align-items:center;justify-content:center;color:var(--blue-600);font-weight:700;font-size:12px;flex-shrink:0;overflow:hidden;}
.admin-avatar img{width:100%;height:100%;object-fit:cover;}
.admin-card-info .name{font-size:13px;font-weight:700;color:var(--blue-600);line-height:1.2;}
.admin-card-info .role{font-size:11px;color:var(--gray-400);margin-top:2px;}
.admin-card-info .status-row{display:flex;align-items:center;gap:5px;margin-top:4px;}
.status-dot{width:7px;height:7px;border-radius:50%;background:var(--green-600);}

nav{flex:1;padding:4px 12px;overflow-y:auto;}
.nav-item{width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:10px;border:none;background:none;font-size:13px;font-weight:500;color:var(--gray-600);text-align:left;transition:background .12s,color .12s;margin-bottom:1px;position:relative;}
.nav-item:hover{background:var(--gray-100);color:var(--gray-800);}
.nav-item.active{background:var(--blue-600);color:white;}
.nav-item svg{width:18px;height:18px;flex-shrink:0;opacity:.7;}
.nav-item.active svg{opacity:1;}
.nav-badge{margin-left:auto;background:var(--red-600);color:white;font-size:10px;font-weight:700;padding:2px 6px;border-radius:20px;}
.nav-badge.amber{background:var(--amber-600);}
.sidebar-bottom{padding:12px;border-top:1px solid var(--gray-100);}
.logout-btn{width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:10px;border:none;background:none;font-size:13px;color:var(--gray-500);cursor:pointer;transition:background .12s;}
.logout-btn:hover{background:var(--gray-100);}
.logout-btn svg{width:18px;height:18px;}

/* MAIN */
.main{flex:1;overflow-y:auto;display:flex;flex-direction:column;}
.page{display:none;padding:28px;animation:fadeUp .2s ease;}
.page.active{display:block;}
@keyframes fadeUp{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}

/* SHARED */
.badge{display:inline-flex;align-items:center;padding:2px 10px;border-radius:20px;font-size:11.5px;font-weight:600;}
.badge-green{background:var(--green-100);color:#166534;}
.badge-red{background:var(--red-100);color:#991b1b;}
.badge-orange{background:var(--orange-100);color:#9a3412;}
.badge-amber{background:var(--amber-100);color:#92400e;}
.badge-blue{background:var(--blue-100);color:#1e40af;}
.badge-gray{background:var(--gray-100);color:var(--gray-600);}
.badge-purple{background:var(--purple-100);color:#5b21b6;}

.card{background:var(--white);border-radius:12px;border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);}
.btn{display:inline-flex;align-items:center;gap:6px;border-radius:8px;font-size:13px;font-weight:500;padding:8px 16px;transition:all .15s;border:none;cursor:pointer;}
.btn-primary{background:var(--blue-600);color:white;}
.btn-primary:hover{background:#1d4ed8;}
.btn-outline{background:white;color:var(--gray-700);border:1px solid var(--gray-200);}
.btn-outline:hover{background:var(--gray-50);}
.btn-sm{padding:5px 12px;font-size:12px;}
.btn-red{background:var(--red-600);color:white;}
.btn-red:hover{background:#b91c1c;}
.btn-green{background:var(--green-600);color:white;}
.btn-green:hover{background:#15803d;}

.page-header{margin-bottom:24px;}
.page-header h1{font-size:24px;font-weight:700;color:var(--gray-900);}
.page-header p{font-size:13px;color:var(--gray-500);margin-top:3px;}

.section-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
.section-title{font-size:14px;font-weight:600;color:var(--gray-900);display:flex;align-items:center;gap:7px;}
.section-title svg{width:16px;height:16px;color:var(--gray-400);}
.link-btn{font-size:12px;color:var(--blue-600);background:none;border:none;cursor:pointer;}
.link-btn:hover{text-decoration:underline;}

.info-box{border-radius:10px;padding:11px 14px;font-size:12.5px;line-height:1.6;margin-bottom:14px;display:flex;gap:10px;align-items:flex-start;}
.info-box.blue{background:var(--blue-50);color:#1e3a5f;border:1px solid var(--blue-100);}
.info-box.amber{background:var(--amber-100);color:#78350f;border:1px solid #fde68a;}
.info-box.red{background:var(--red-100);color:#7f1d1d;border:1px solid #fca5a5;}
.info-box svg{width:15px;height:15px;flex-shrink:0;margin-top:1px;}

.divider{height:1px;background:var(--gray-100);margin:16px 0;}

.form-group{margin-bottom:13px;}
.form-label{display:block;font-size:11px;font-weight:600;color:var(--gray-500);text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px;}
.form-input{width:100%;border:1px solid var(--gray-200);border-radius:8px;padding:9px 12px;font-size:13.5px;color:var(--gray-800);outline:none;transition:border-color .15s;background:white;}
.form-input:focus{border-color:var(--blue-400);}

.tabs{display:flex;gap:20px;border-bottom:1px solid var(--gray-200);margin-bottom:16px;}
.tab-btn{padding-bottom:9px;font-size:13px;font-weight:500;border:none;background:none;color:var(--gray-500);cursor:pointer;border-bottom:2px solid transparent;transition:color .15s,border-color .15s;}
.tab-btn.active{color:var(--blue-600);border-bottom-color:var(--blue-600);}
.tab-btn:hover:not(.active){color:var(--gray-700);}

.toast{position:fixed;bottom:22px;left:50%;transform:translateX(-50%) translateY(60px);background:var(--gray-900);color:white;padding:10px 20px;border-radius:50px;font-size:12.5px;z-index:9999;transition:transform .3s ease;pointer-events:none;white-space:nowrap;box-shadow:0 4px 16px rgba(0,0,0,.2);}
.toast.show{transform:translateX(-50%) translateY(0);}

.modal-overlay{position:fixed;inset:0;background:rgba(17,24,39,.5);backdrop-filter:blur(4px);z-index:1000;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity .2s;}
.modal-overlay.open{opacity:1;pointer-events:all;}
.modal{background:white;border-radius:16px;width:510px;max-width:92vw;max-height:88vh;overflow-y:auto;box-shadow:0 20px 50px rgba(0,0,0,.18);transform:scale(.94) translateY(20px);transition:transform .25s cubic-bezier(.34,1.56,.64,1);}
.modal-overlay.open .modal{transform:scale(1) translateY(0);}
.modal-hdr{padding:20px 22px 16px;border-bottom:1px solid var(--gray-100);display:flex;align-items:flex-start;justify-content:space-between;}
.modal-title{font-size:18px;font-weight:700;color:var(--gray-900);margin-bottom:2px;}
.modal-sub{font-size:12.5px;color:var(--gray-400);}
.modal-close{width:30px;height:30px;border-radius:50%;background:var(--gray-100);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--gray-600);transition:all .15s;flex-shrink:0;}
.modal-close:hover{background:var(--gray-200);transform:rotate(90deg);}
.modal-close svg{width:13px;height:13px;}
.modal-body{padding:18px 22px;}
.modal-footer{padding:12px 22px 20px;display:flex;gap:9px;justify-content:flex-end;border-top:1px solid var(--gray-100);}

/* SEARCH */
.search-wrap{position:relative;}
.search-wrap svg{position:absolute;left:10px;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--gray-400);}
.search-input{padding:8px 12px 8px 33px;border:1px solid var(--gray-200);border-radius:8px;font-size:13px;background:white;outline:none;width:280px;transition:border-color .15s;}
.search-input:focus{border-color:var(--blue-400);}

/* TABLE */
.data-table{width:100%;border-collapse:collapse;}
.data-table th{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--gray-500);padding:10px 14px;border-bottom:1px solid var(--gray-100);text-align:left;background:var(--gray-50);}
.data-table td{padding:12px 14px;border-bottom:1px solid var(--gray-50);font-size:13px;color:var(--gray-700);vertical-align:middle;}
.data-table tr:last-child td{border-bottom:none;}
.data-table tr:hover td{background:var(--gray-50);}
.data-table .user-cell{display:flex;align-items:center;gap:10px;}
.user-avatar-sm{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:12px;font-weight:700;flex-shrink:0;overflow:hidden;}
.user-avatar-sm img{width:100%;height:100%;object-fit:cover;display:block;}
.user-name{font-size:13px;font-weight:600;color:var(--gray-900);}
.user-id{font-size:11px;color:var(--gray-400);}

/* STATUS DOTS */
.status-indicator{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:500;}
.status-indicator::before{content:'';width:7px;height:7px;border-radius:50%;background:currentColor;flex-shrink:0;}
.si-active{color:var(--green-600);}
.si-suspended{color:var(--red-600);}
.si-flagged{color:var(--amber-600);}
.si-pending{color:var(--gray-400);}

/* TRIAGE BADGE */
.triage-badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:11.5px;font-weight:600;}
.tb-minimal{background:var(--green-100);color:#166534;}
.tb-mild{background:var(--teal-100);color:#115e59;}
.tb-moderate{background:var(--amber-100);color:#92400e;}
.tb-severe{background:var(--red-100);color:#991b1b;}

/* ACTION BTNS */
.action-row{display:flex;gap:6px;}
.act-btn{padding:4px 12px;border-radius:6px;font-size:12px;font-weight:600;border:none;cursor:pointer;transition:all .12s;}
.act-view{background:var(--gray-100);color:var(--gray-700);}
.act-view:hover{background:var(--gray-200);}
.act-suspend{background:var(--red-100);color:var(--red-600);}
.act-suspend:hover{background:var(--red-600);color:white;}
.act-restore{background:var(--green-100);color:var(--green-600);}
.act-restore:hover{background:var(--green-600);color:white;}
.act-approve{background:var(--green-100);color:var(--green-600);}
.act-approve:hover{background:var(--green-600);color:white;}
.act-reject{background:var(--red-100);color:var(--red-600);}
.act-reject:hover{background:var(--red-600);color:white;}

/* ===== DASHBOARD PAGE ===== */
.dash-stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}
.dash-stat{background:var(--white);border-radius:12px;border:1px solid var(--gray-100);padding:18px 20px;box-shadow:var(--shadow-sm);}
.dash-stat .stat-label{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--gray-400);margin-bottom:6px;}
.dash-stat .stat-value{font-size:26px;font-weight:700;color:var(--gray-900);line-height:1;margin-bottom:4px;}
.dash-stat .stat-sub{font-size:11.5px;color:var(--gray-500);}
.stat-trend{display:inline-flex;align-items:center;gap:3px;font-size:11px;font-weight:600;margin-top:5px;}
.stat-trend.up{color:var(--green-600);}
.stat-trend.down{color:var(--red-600);}
.stat-trend.warn{color:var(--amber-600);}
.stat-trend svg{width:11px;height:11px;}

.dash-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;}
.dash-grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;}

/* Triage distribution bar */
.triage-dist{padding:18px 20px;}
.triage-bar{height:10px;border-radius:6px;overflow:hidden;display:flex;gap:0;margin:12px 0;}
.triage-bar-seg{height:100%;transition:width 1s cubic-bezier(.22,1,.36,1);}
.triage-bar-seg.minimal{background:var(--green-600);}
.triage-bar-seg.mild{background:var(--teal-600);}
.triage-bar-seg.moderate{background:var(--amber-600);}
.triage-bar-seg.severe{background:var(--red-600);}
.triage-legend{display:flex;gap:14px;flex-wrap:wrap;}
.tl-item{display:flex;align-items:center;gap:5px;font-size:12px;color:var(--gray-600);}
.tl-dot{width:8px;height:8px;border-radius:50%;}

.triage-rows{margin-top:14px;display:flex;flex-direction:column;gap:8px;}
.triage-row{display:flex;align-items:center;gap:10px;}
.triage-row-label{width:72px;font-size:12px;font-weight:600;color:var(--gray-700);}
.triage-row-track{flex:1;height:6px;background:var(--gray-100);border-radius:3px;overflow:hidden;}
.triage-row-fill{height:100%;border-radius:3px;transition:width 1.2s cubic-bezier(.22,1,.36,1);}
.triage-row-val{width:50px;font-size:12px;color:var(--gray-500);text-align:right;}

/* Crisis alerts */
.crisis-alert-item{display:flex;align-items:flex-start;gap:12px;padding:12px 14px;border-radius:10px;border:1px solid;margin-bottom:8px;cursor:pointer;transition:all .15s;}
.crisis-alert-item:hover{transform:translateX(2px);}
.crisis-alert-item.red{background:var(--red-100);border-color:#fca5a5;}
.crisis-alert-item.amber{background:var(--amber-100);border-color:#fde68a;}
.crisis-icon-wrap{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.crisis-icon-wrap.red{background:var(--red-600);}
.crisis-icon-wrap.amber{background:var(--amber-600);}
.crisis-icon-wrap svg{width:14px;height:14px;color:white;}
.crisis-alert-title{font-size:13px;font-weight:700;color:var(--gray-900);}
.crisis-alert-sub{font-size:11.5px;color:var(--gray-600);margin-top:2px;}
.crisis-alert-time{margin-left:auto;font-size:11px;color:var(--gray-400);white-space:nowrap;flex-shrink:0;}

/* Weekly check-in chart */
.bar-chart{display:flex;align-items:flex-end;gap:7px;height:80px;padding-top:8px;}
.bar-wrap{flex:1;display:flex;flex-direction:column;align-items:center;gap:5px;}
.bar{width:100%;border-radius:4px 4px 0 0;background:var(--blue-100);transition:height .8s cubic-bezier(.22,1,.36,1);min-height:4px;}
.bar.today{background:var(--blue-600);}
.bar-label{font-size:10px;color:var(--gray-400);}

/* Mini stat rows */
.mini-stat-row{display:flex;align-items:center;justify-content:space-between;padding:7px 0;border-bottom:1px solid var(--gray-50);}
.mini-stat-row:last-child{border-bottom:none;}
.mini-stat-label{font-size:12.5px;color:var(--gray-700);}
.mini-stat-val{font-size:13px;font-weight:700;color:var(--gray-900);}

/* Progress bar small */
.prog-bar{height:5px;background:var(--gray-100);border-radius:3px;overflow:hidden;margin-top:3px;}
.prog-fill{height:100%;border-radius:3px;background:var(--blue-600);}

/* ===== USER MANAGEMENT PAGE ===== */
.filter-tabs{display:flex;gap:4px;margin-bottom:16px;}
.filter-tab{padding:6px 14px;border-radius:8px;font-size:12.5px;font-weight:500;border:1px solid var(--gray-200);background:white;cursor:pointer;color:var(--gray-600);transition:all .12s;}
.filter-tab.active{background:var(--blue-600);color:white;border-color:var(--blue-600);}
.filter-tab:hover:not(.active){background:var(--gray-50);}

/* ===== DOCTOR VERIFICATION PAGE ===== */
.pending-doc-card{background:var(--white);border-radius:12px;border:1px solid var(--gray-100);padding:16px 18px;margin-bottom:10px;display:flex;align-items:center;gap:14px;box-shadow:var(--shadow-sm);transition:box-shadow .15s;}
.pending-doc-card:hover{box-shadow:var(--shadow);}
.doc-avatar{width:44px;height:44px;border-radius:11px;display:flex;align-items:center;justify-content:center;color:white;font-size:15px;font-weight:700;flex-shrink:0;overflow:hidden;}
.doc-avatar img{width:100%;height:100%;object-fit:cover;display:block;}
.doc-info .doc-name{font-size:14px;font-weight:700;color:var(--gray-900);}
.doc-info .doc-spec{font-size:12px;color:var(--gray-500);margin-top:2px;}
.doc-info .doc-meta{display:flex;align-items:center;gap:8px;margin-top:6px;}
.pending-pill{background:var(--amber-100);color:#92400e;font-size:10.5px;font-weight:700;padding:2px 9px;border-radius:20px;}
.verified-pill{background:var(--green-100);color:#166534;font-size:10.5px;font-weight:700;padding:2px 9px;border-radius:20px;}
.doc-actions{margin-left:auto;display:flex;align-items:center;gap:7px;flex-shrink:0;}
.view-doc-btn{padding:6px 12px;background:var(--gray-100);color:var(--gray-700);border:none;border-radius:7px;font-size:12px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:5px;transition:all .15s;}
.view-doc-btn:hover{background:var(--gray-200);}
.view-doc-btn svg{width:12px;height:12px;}

.verified-table-row td{padding:13px 14px;}
.prc-badge{font-size:11.5px;font-weight:600;color:var(--blue-600);background:var(--blue-50);padding:3px 9px;border-radius:20px;font-family:monospace;}

/* ===== REPORTS PAGE ===== */
.report-stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}

.line-chart-wrap{position:relative;height:120px;margin-top:12px;}
.line-chart-svg{width:100%;height:100%;}

.donut-chart-wrap{display:flex;align-items:center;gap:20px;}
.donut-svg-wrap{position:relative;width:100px;height:100px;flex-shrink:0;}
.donut-center{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;}
.donut-val{font-size:18px;font-weight:700;color:var(--gray-900);}
.donut-sub-label{font-size:9px;color:var(--gray-400);text-transform:uppercase;letter-spacing:.5px;}
.donut-legend{flex:1;}
.donut-legend-item{display:flex;align-items:center;justify-content:space-between;padding:4px 0;font-size:12px;}
.donut-legend-label{display:flex;align-items:center;gap:6px;color:var(--gray-700);}
.donut-legend-dot{width:8px;height:8px;border-radius:50%;}
.donut-legend-val{font-weight:600;color:var(--gray-900);}

.bar-chart-v{display:flex;align-items:flex-end;gap:9px;height:100px;padding-top:8px;}
.bar-v-wrap{flex:1;display:flex;flex-direction:column;align-items:center;gap:5px;}
.bar-v{width:100%;border-radius:4px 4px 0 0;background:var(--blue-100);min-height:4px;transition:height .8s cubic-bezier(.22,1,.36,1);}
.bar-v.current{background:var(--blue-600);}
.bar-v-label{font-size:10px;color:var(--gray-400);}

.peer-row{display:flex;align-items:center;gap:10px;padding:7px 0;border-bottom:1px solid var(--gray-50);}
.peer-row:last-child{border-bottom:none;}
.peer-name{font-size:12.5px;color:var(--gray-700);width:110px;flex-shrink:0;}
.peer-track{flex:1;height:7px;background:var(--gray-100);border-radius:4px;overflow:hidden;}
.peer-fill{height:100%;border-radius:4px;background:var(--blue-500);}
.peer-count{font-size:12px;font-weight:600;color:var(--gray-700);width:32px;text-align:right;}

/* ===== SETTINGS PAGE ===== */
.settings-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
.settings-card{background:var(--white);border-radius:12px;border:1px solid var(--gray-100);padding:20px 22px;box-shadow:var(--shadow-sm);}
.settings-card-title{font-size:14px;font-weight:700;color:var(--gray-900);margin-bottom:4px;}
.settings-card-sub{font-size:12px;color:var(--gray-400);margin-bottom:18px;}

.toggle-row{display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--gray-50);}
.toggle-row:last-child{border-bottom:none;}
.toggle-info .toggle-label{font-size:13px;font-weight:500;color:var(--gray-800);}
.toggle-info .toggle-desc{font-size:11.5px;color:var(--gray-400);margin-top:2px;}
.toggle-switch{position:relative;width:42px;height:24px;flex-shrink:0;}
.toggle-switch input{opacity:0;width:0;height:0;position:absolute;}
.toggle-slider{position:absolute;inset:0;background:var(--gray-200);border-radius:12px;cursor:pointer;transition:background .2s;}
.toggle-slider::before{content:'';position:absolute;width:18px;height:18px;background:white;border-radius:50%;top:3px;left:3px;transition:transform .2s;box-shadow:0 1px 3px rgba(0,0,0,.15);}
.toggle-switch input:checked + .toggle-slider{background:var(--blue-600);}
.toggle-switch input:checked + .toggle-slider::before{transform:translateX(18px);}

.threshold-form{margin-top:4px;}
.threshold-row{display:grid;grid-template-columns:80px 1fr 10px 1fr;align-items:center;gap:8px;margin-bottom:10px;}
.threshold-label{font-size:12px;font-weight:600;color:var(--gray-600);}
.threshold-input{border:1px solid var(--gray-200);border-radius:7px;padding:7px 10px;font-size:13px;color:var(--gray-800);outline:none;transition:border-color .15s;text-align:center;}
.threshold-input:focus{border-color:var(--blue-400);}
.threshold-sep{text-align:center;color:var(--gray-400);font-size:12px;}

@keyframes pulse{0%,100%{opacity:1}50%{opacity:.5}}
</style>
</head>
<body>
<div class="app">

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="logo-wrap">
    <div class="logo-icon">
      <img src="{{ asset('images/gtlogo.png') }}" alt="GentleTalk" class="logo-img" />
    </div>
    <div class="logo-text">Gentle<span>Talk</span></div>
  </div>

  <div class="admin-card">
    <div class="admin-avatar">
      <img src="/images/user3.jpeg" alt="Tom Oliver">
    </div>
    <div class="admin-card-info">
      <div class="name">Tom Oliver</div>
      <div class="role">System Administrator</div>
      <div class="status-row">
        <div class="status-dot"></div>
        <span style="font-size:11px;color:var(--green-600);font-weight:500;">Active</span>
      </div>
    </div>
  </div>

  <nav>
    <button class="nav-item active" onclick="showPage('dashboard',this)">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </button>
    <button class="nav-item" onclick="showPage('users',this)">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
      User Management
    </button>
    <button class="nav-item" onclick="showPage('doctors',this)">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      Doctor Verification
      <span class="nav-badge amber">4</span>
    </button>
    <button class="nav-item" onclick="showPage('reports',this)">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
      Reports
    </button>
    <button class="nav-item" onclick="showPage('settings',this)">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
      Settings
    </button>
  </nav>

  <div class="sidebar-bottom">
    <button class="logout-btn" onclick="window.location.href='/login'">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
      Log Out
    </button>
  </div>
</aside>

<!-- MAIN -->
<main class="main">

<!-- ============ DASHBOARD PAGE ============ -->
<div class="page active" id="page-dashboard">
  <div class="page-header">
    <h1>Dashboard</h1>
    <p>Welcome back, Mr. Tom Oliver! Here's what's happening today.</p>
  </div>

  <!-- Stats -->
  <div class="dash-stat-grid">
    <div class="dash-stat">
      <div class="stat-label">Total Users</div>
      <div class="stat-value">248</div>
      <div class="stat-sub">Active accounts</div>
      <div class="stat-trend up"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg>+14 this week</div>
    </div>
    <div class="dash-stat">
      <div class="stat-label">Psychiatrists</div>
      <div class="stat-value">18</div>
      <div class="stat-sub">12 verified · 4 pending · 2 suspended</div>
      <div class="stat-trend warn"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>4 awaiting review</div>
    </div>
    <div class="dash-stat">
      <div class="stat-label">Crisis Events Today</div>
      <div class="stat-value" style="color:var(--red-600);">2</div>
      <div class="stat-sub">Red button activations</div>
      <div class="stat-trend down"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>Needs follow-up</div>
    </div>
    <div class="dash-stat">
      <div class="stat-label">Daily Check-ins</div>
      <div class="stat-value">134</div>
      <div class="stat-sub">54% of active users</div>
      <div class="stat-trend up"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg>+8% vs yesterday</div>
    </div>
  </div>

  <div class="dash-grid">
    <!-- Triage Distribution -->
    <div class="card triage-dist">
      <div class="section-hdr">
        <div class="section-title">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
          Triage Distribution
        </div>
        <span style="font-size:11.5px;color:var(--gray-400);">Today · 248 users</span>
      </div>
      <div class="triage-bar" id="triage-bar">
        <div class="triage-bar-seg minimal" style="width:0%" data-target="57%"></div>
        <div class="triage-bar-seg mild" style="width:0%" data-target="23%"></div>
        <div class="triage-bar-seg moderate" style="width:0%" data-target="14%"></div>
        <div class="triage-bar-seg severe" style="width:0%" data-target="6%"></div>
      </div>
      <div class="triage-legend">
        <div class="tl-item"><div class="tl-dot" style="background:var(--green-600);"></div>Minimal 142</div>
        <div class="tl-item"><div class="tl-dot" style="background:var(--teal-600);"></div>Mild 58</div>
        <div class="tl-item"><div class="tl-dot" style="background:var(--amber-600);"></div>Moderate 34</div>
        <div class="tl-item"><div class="tl-dot" style="background:var(--red-600);"></div>Severe 14</div>
      </div>
      <div class="triage-rows">
        <div class="triage-row"><div class="triage-row-label">Minimal</div><div class="triage-row-track"><div class="triage-row-fill" style="width:0%;background:var(--green-600);" data-target="57%"></div></div><div class="triage-row-val">57%</div></div>
        <div class="triage-row"><div class="triage-row-label">Mild</div><div class="triage-row-track"><div class="triage-row-fill" style="width:0%;background:var(--teal-600);" data-target="23%"></div></div><div class="triage-row-val">23%</div></div>
        <div class="triage-row"><div class="triage-row-label">Moderate</div><div class="triage-row-track"><div class="triage-row-fill" style="width:0%;background:var(--amber-600);" data-target="14%"></div></div><div class="triage-row-val">14%</div></div>
        <div class="triage-row"><div class="triage-row-label">Severe</div><div class="triage-row-track"><div class="triage-row-fill" style="width:0%;background:var(--red-600);" data-target="6%"></div></div><div class="triage-row-val">6%</div></div>
      </div>
    </div>

    <!-- Live Crisis Alerts -->
    <div class="card" style="padding:18px 20px;">
      <div class="section-hdr">
        <div class="section-title">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 8.77 19.79 19.79 0 01.22 2.18 2 2 0 012.18 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 7.91a16 16 0 006.08 6.08l1.08-.65a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
          Live Crisis Alerts
        </div>
        <span style="display:flex;align-items:center;gap:4px;"><span style="width:7px;height:7px;border-radius:50%;background:var(--red-600);display:inline-block;animation:pulse 1.5s infinite;"></span><span style="font-size:11px;font-weight:700;color:var(--red-600);">2 Active</span></span>
      </div>
      <div class="crisis-alert-item red" onclick="showToast('Opening User #AP-221 profile...')">
        <div class="crisis-icon-wrap red"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
        <div style="flex:1;">
          <div class="crisis-alert-title">User #AP-221 — Red Button Triggered</div>
          <div class="crisis-alert-sub">PHQ-9: 21 · Psychiatrist notified · Monitoring</div>
        </div>
        <div class="crisis-alert-time">8:18 AM</div>
      </div>
      <div class="crisis-alert-item amber" onclick="showToast('Opening User #JL-198 profile...')">
        <div class="crisis-icon-wrap amber"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
        <div style="flex:1;">
          <div class="crisis-alert-title">User #JL-198 — Escalated by Psychiatrist</div>
          <div class="crisis-alert-sub">Referred to NCMH · Awaiting confirmation</div>
        </div>
        <div class="crisis-alert-time">Yesterday</div>
      </div>
      <div style="margin-top:8px;text-align:center;">
        <button class="link-btn" onclick="showToast('Viewing all alerts...')">View all alerts →</button>
      </div>
    </div>
  </div>

  <div class="dash-grid">
    <!-- Weekly Check-ins Chart -->
    <div class="card" style="padding:18px 20px;">
      <div class="section-hdr">
        <div class="section-title">Weekly Check-ins</div>
        <span style="font-size:11.5px;color:var(--gray-400);">Mon–Sun</span>
      </div>
      <div class="bar-chart" id="weekly-chart">
        <div class="bar-wrap"><div class="bar" style="height:55%" data-h="55"></div><div class="bar-label">Mon</div></div>
        <div class="bar-wrap"><div class="bar" style="height:60%" data-h="60"></div><div class="bar-label">Tue</div></div>
        <div class="bar-wrap"><div class="bar" style="height:70%" data-h="70"></div><div class="bar-label">Wed</div></div>
        <div class="bar-wrap"><div class="bar today" style="height:95%" data-h="95"></div><div class="bar-label">Thu</div></div>
        <div class="bar-wrap"><div class="bar" style="height:40%" data-h="40"></div><div class="bar-label">Fri</div></div>
        <div class="bar-wrap"><div class="bar" style="height:25%" data-h="25"></div><div class="bar-label">Sat</div></div>
        <div class="bar-wrap"><div class="bar" style="height:20%" data-h="20"></div><div class="bar-label">Sun</div></div>
      </div>
    </div>

    <!-- Sessions This Week -->
    <div class="card" style="padding:18px 20px;">
      <div class="section-hdr">
        <div class="section-title">Sessions This Week</div>
      </div>
      <div style="font-size:26px;font-weight:700;color:var(--gray-900);margin-bottom:3px;">47</div>
      <div style="font-size:12px;color:var(--gray-400);margin-bottom:14px;">Completed · ₱117,500 transacted</div>
      <div class="mini-stat-row">
        <div>
          <div class="mini-stat-label">Initial Consultations</div>
          <div class="prog-bar"><div class="prog-fill" style="width:26%;background:var(--orange-600);"></div></div>
        </div>
        <div class="mini-stat-val">12</div>
      </div>
      <div class="mini-stat-row">
        <div>
          <div class="mini-stat-label">Follow-up Sessions</div>
          <div class="prog-bar"><div class="prog-fill" style="width:74%;"></div></div>
        </div>
        <div class="mini-stat-val">35</div>
      </div>
    </div>
  </div>

  <div class="dash-grid">
    <!-- New Registrations -->
    <div class="card" style="padding:18px 20px;">
      <div class="section-hdr">
        <div class="section-title">New Registrations</div>
        <span style="font-size:11.5px;color:var(--gray-400);">This week</span>
      </div>
      <div style="font-size:26px;font-weight:700;color:var(--gray-900);margin-bottom:12px;">14</div>
      <div class="mini-stat-row">
        <div><div class="mini-stat-label">Users</div><div class="prog-bar"><div class="prog-fill" style="width:79%;"></div></div></div>
        <div class="mini-stat-val">11</div>
      </div>
      <div class="mini-stat-row">
        <div><div class="mini-stat-label">Psychiatrists</div><div class="prog-bar"><div class="prog-fill" style="width:21%;background:var(--purple-600);"></div></div></div>
        <div class="mini-stat-val">3</div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="card" style="padding:18px 20px;">
      <div class="section-hdr" style="margin-bottom:14px;">
        <div class="section-title">Quick Actions</div>
      </div>
      <div style="display:flex;flex-direction:column;gap:9px;">
        <button class="btn btn-outline" style="width:100%;justify-content:flex-start;" onclick="showPage('doctors',null)">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="14" height="14"><polyline points="20 6 9 17 4 12"/></svg>
          Review 4 pending doctor verifications
        </button>
        <button class="btn btn-outline" style="width:100%;justify-content:flex-start;" onclick="showToast('Opening crisis report...')">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="14" height="14"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
          Follow up on 2 active crisis events
        </button>
        <button class="btn btn-outline" style="width:100%;justify-content:flex-start;" onclick="showPage('reports',null)">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="14" height="14"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          Generate DOH monthly report
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ============ USER MANAGEMENT PAGE ============ -->
<div class="page" id="page-users">
  <div class="page-header">
    <h1>User Management</h1>
    <p>View and manage all appointments</p>
  </div>

  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
    <div class="search-wrap">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input id="user-search" type="text" class="search-input" placeholder="Search by ID, pseudonym, or email..." oninput="applyUserFilters()">
    </div>
    <button class="btn btn-primary" onclick="openModal('add-user-modal')">
      <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="13" height="13"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      + Add Account
    </button>
  </div>

  <div class="tabs">
    <button class="tab-btn active" onclick="switchUserTab('all',this)">All (248)</button>
    <button class="tab-btn" onclick="switchUserTab('users',this)">Users</button>
    <button class="tab-btn" onclick="switchUserTab('psychiatrists',this)">Psychiatrists</button>
    <button class="tab-btn" onclick="switchUserTab('active',this)">Active</button>
    <button class="tab-btn" onclick="switchUserTab('suspended',this)">Suspended</button>
    <button class="tab-btn" onclick="switchUserTab('flagged',this)">Flagged</button>
  </div>

  <div class="card" style="overflow:hidden;">
    <div id="user-count-top" style="padding:10px 14px 8px;font-size:12px;color:var(--gray-500);">Showing 1 to 10 of 248 users</div>
    <table class="data-table">
      <thead>
        <tr>
          <th>User</th>
          <th>Role</th>
          <th>Triage Level</th>
          <th>Joined</th>
          <th>Last Active</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="users-tbody">
        <tr>
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/user1.jpeg" alt="Patient AP"></div><div><div class="user-name">Patient AP</div><div class="user-id">#AP-221</div></div></div></td>
          <td><span class="badge badge-gray">User</span></td>
          <td><span class="triage-badge tb-severe">Severe</span></td>
          <td style="color:var(--gray-500);font-size:12px;">Apr 2, 2026</td>
          <td style="color:var(--gray-500);font-size:12px;">Today</td>
          <td><span class="status-indicator si-flagged">Flagged</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="openUserModal('AP-221','Patient AP','User','Severe','Flagged')">View</button><button class="act-btn act-suspend" onclick="showToast('User AP-221 suspended')">Suspend</button></div></td>
        </tr>
        <tr>
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/user2.jpeg" alt="Patient JL"></div><div><div class="user-name">Patient JL</div><div class="user-id">#JL-198</div></div></div></td>
          <td><span class="badge badge-gray">User</span></td>
          <td><span class="triage-badge tb-moderate">Moderate</span></td>
          <td style="color:var(--gray-500);font-size:12px;">Mar 15, 2026</td>
          <td style="color:var(--gray-500);font-size:12px;">Today</td>
          <td><span class="status-indicator si-active">Active</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="openUserModal('JL-198','Patient JL','User','Moderate','Active')">View</button><button class="act-btn act-suspend" onclick="showToast('User JL-198 suspended')">Suspend</button></div></td>
        </tr>
        <tr>
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/user3.jpeg" alt="Patient MR"></div><div><div class="user-name">Patient MR</div><div class="user-id">#MR-145</div></div></div></td>
          <td><span class="badge badge-gray">User</span></td>
          <td><span class="triage-badge tb-mild">Mild</span></td>
          <td style="color:var(--gray-500);font-size:12px;">Feb 28, 2026</td>
          <td style="color:var(--gray-500);font-size:12px;">May 14</td>
          <td><span class="status-indicator si-active">Active</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="openUserModal('MR-145','Patient MR','User','Mild','Active')">View</button><button class="act-btn act-suspend" onclick="showToast('User MR-145 suspended')">Suspend</button></div></td>
        </tr>
        <tr>
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/user4.jpeg" alt="Patient RD"></div><div><div class="user-name">Patient RD</div><div class="user-id">#RD-102</div></div></div></td>
          <td><span class="badge badge-gray">User</span></td>
          <td><span class="triage-badge tb-minimal">Minimal</span></td>
          <td style="color:var(--gray-500);font-size:12px;">Jan 10, 2026</td>
          <td style="color:var(--gray-500);font-size:12px;">Today</td>
          <td><span class="status-indicator si-active">Active</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="openUserModal('RD-102','Patient RD','User','Minimal','Active')">View</button><button class="act-btn act-suspend" onclick="showToast('User RD-102 suspended')">Suspend</button></div></td>
        </tr>
        <tr>
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/user5.jpeg" alt="Patient LT"></div><div><div class="user-name">Patient LT</div><div class="user-id">#LT-167</div></div></div></td>
          <td><span class="badge badge-gray">User</span></td>
          <td><span class="triage-badge tb-moderate">Moderate</span></td>
          <td style="color:var(--gray-500);font-size:12px;">Mar 22, 2026</td>
          <td style="color:var(--gray-500);font-size:12px;">May 18</td>
          <td><span class="status-indicator si-active">Active</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="openUserModal('LT-167','Patient LT','User','Moderate','Active')">View</button><button class="act-btn act-suspend" onclick="showToast('User LT-167 suspended')">Suspend</button></div></td>
        </tr>
        <tr>
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/doc3.jpeg" alt="Dr. Ana Reyes"></div><div><div class="user-name">Dr. Ana Reyes</div><div class="user-id">#AR-001</div></div></div></td>
          <td><span class="badge badge-blue">Psychiatrist</span></td>
          <td style="color:var(--gray-400);font-size:12px;">—</td>
          <td style="color:var(--gray-500);font-size:12px;">Apr 12, 2026</td>
          <td style="color:var(--gray-500);font-size:12px;">Today</td>
          <td><span class="status-indicator si-active">Active</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="showToast('Opening Dr. Ana Reyes profile...')">View</button><button class="act-btn act-suspend" onclick="showToast('Account suspended')">Suspend</button></div></td>
        </tr>
        <tr>
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/doc2.jpeg" alt="Dr. Marco Dela Cruz"></div><div><div class="user-name">Dr. Marco Dela Cruz</div><div class="user-id">#MD-002</div></div></div></td>
          <td><span class="badge badge-blue">Psychiatrist</span></td>
          <td style="color:var(--gray-400);font-size:12px;">—</td>
          <td style="color:var(--gray-500);font-size:12px;">Mar 28, 2026</td>
          <td style="color:var(--gray-500);font-size:12px;">Today</td>
          <td><span class="status-indicator si-active">Active</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="showToast('Opening Dr. Marco profile...')">View</button><button class="act-btn act-suspend" onclick="showToast('Account suspended')">Suspend</button></div></td>
        </tr>
        <tr>
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/user1.jpeg" alt="Patient KN"></div><div><div class="user-name">Patient KN</div><div class="user-id">#KN-231</div></div></div></td>
          <td><span class="badge badge-gray">User</span></td>
          <td><span class="triage-badge tb-minimal">Minimal</span></td>
          <td style="color:var(--gray-500);font-size:12px;">May 19, 2026</td>
          <td style="color:var(--gray-500);font-size:12px;">Today</td>
          <td><span class="status-indicator si-active">Active</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="showToast('Opening KN-231 profile...')">View</button><button class="act-btn act-suspend" onclick="showToast('Account suspended')">Suspend</button></div></td>
        </tr>
        <tr>
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/user2.jpeg" alt="Patient SV"></div><div><div class="user-name">Patient SV</div><div class="user-id">#SV-189</div></div></div></td>
          <td><span class="badge badge-gray">User</span></td>
          <td><span class="triage-badge tb-moderate">Moderate</span></td>
          <td style="color:var(--gray-500);font-size:12px;">Apr 20, 2026</td>
          <td style="color:var(--gray-500);font-size:12px;">May 15</td>
          <td><span class="status-indicator si-suspended">Suspended</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="showToast('Opening SV-189 profile...')">View</button><button class="act-btn act-restore" onclick="showToast('Account restored!')">Restore</button></div></td>
        </tr>
        <tr>
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/user3.jpeg" alt="Patient MN"></div><div><div class="user-name">Patient MN</div><div class="user-id">#MN-183</div></div></div></td>
          <td><span class="badge badge-gray">User</span></td>
          <td><span class="triage-badge tb-minimal">Minimal</span></td>
          <td style="color:var(--gray-500);font-size:12px;">Jan 5, 2026</td>
          <td style="color:var(--gray-500);font-size:12px;">May 19</td>
          <td><span class="status-indicator si-active">Active</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="showToast('Opening MN-183 profile...')">View</button><button class="act-btn act-suspend" onclick="showToast('Account suspended')">Suspend</button></div></td>
        </tr>
      </tbody>
    </table>
    <div style="padding:14px 16px;border-top:1px solid var(--gray-100);display:flex;align-items:center;justify-content:space-between;">
      <span id="user-count-bottom" style="font-size:12px;color:var(--gray-500);">Showing 1–10 of 248</span>
      <div style="display:flex;gap:5px;">
        <button class="act-btn act-view" onclick="showToast('Previous page')">← Prev</button>
        <button class="act-btn act-view" style="background:var(--blue-600);color:white;">1</button>
        <button class="act-btn act-view" onclick="showToast('Page 2')">2</button>
        <button class="act-btn act-view" onclick="showToast('Page 3')">3</button>
        <button class="act-btn act-view" onclick="showToast('Next page')">Next →</button>
      </div>
    </div>
  </div>
</div>

<!-- ============ DOCTOR VERIFICATION PAGE ============ -->
<div class="page" id="page-doctors">
  <div class="page-header">
    <h1>Doctor Verification</h1>
    <p>Manage your patients and view their information.</p>
  </div>

  <div class="info-box amber">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
    <div><strong>4 psychiatrists</strong> are awaiting PRC license verification. Review and approve to allow them to accept patients.</div>
  </div>

  <!-- Pending Verification -->
  <div class="section-hdr">
    <div class="section-title">Pending Verification (4)</div>
    <button class="btn btn-outline btn-sm" onclick="showToast('Reminder sent to all pending doctors')">Send Reminder to All</button>
  </div>

  <div style="margin-bottom:22px;">
    <div class="pending-doc-card">
      <div class="doc-avatar"><img src="/images/doc1.jpeg" alt="Dr. Ben Lim"></div>
      <div class="doc-info">
        <div class="doc-name">Dr. Ben Lim, MD</div>
        <div class="doc-spec">Psychiatry · Cebu City</div>
        <div class="doc-meta"><span class="pending-pill">Pending</span><span style="font-size:11.5px;color:var(--gray-400);">Submitted May 19, 2026</span></div>
      </div>
      <div class="doc-actions">
        <button class="view-doc-btn" onclick="showToast('Opening Dr. Ben Lim documents...')"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="12" height="12"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>View Doc</button>
        <button class="act-btn act-reject" onclick="showToast('Dr. Ben Lim rejected')">Reject</button>
        <button class="act-btn act-approve" onclick="showToast('Dr. Ben Lim approved! ✓')">Approve</button>
      </div>
    </div>
    <div class="pending-doc-card">
      <div class="doc-avatar"><img src="/images/doc2.jpeg" alt="Dr. Clara Mendoza"></div>
      <div class="doc-info">
        <div class="doc-name">Dr. Clara Mendoza, MD</div>
        <div class="doc-spec">Geriatric Psychiatry · Makati</div>
        <div class="doc-meta"><span class="pending-pill">Pending</span><span style="font-size:11.5px;color:var(--gray-400);">Submitted May 18, 2026</span></div>
      </div>
      <div class="doc-actions">
        <button class="view-doc-btn" onclick="showToast('Opening Dr. Clara Mendoza documents...')"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="12" height="12"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>View Doc</button>
        <button class="act-btn act-reject" onclick="showToast('Dr. Clara Mendoza rejected')">Reject</button>
        <button class="act-btn act-approve" onclick="showToast('Dr. Clara Mendoza approved! ✓')">Approve</button>
      </div>
    </div>
    <div class="pending-doc-card">
      <div class="doc-avatar"><img src="/images/doc3.jpeg" alt="Dr. Jose Ramos"></div>
      <div class="doc-info">
        <div class="doc-name">Dr. Jose Ramos, MD</div>
        <div class="doc-spec">Child Psychiatry · Davao</div>
        <div class="doc-meta"><span class="pending-pill">Pending</span><span style="font-size:11.5px;color:var(--gray-400);">Submitted May 17, 2026</span></div>
      </div>
      <div class="doc-actions">
        <button class="view-doc-btn" onclick="showToast('Opening Dr. Jose Ramos documents...')"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="12" height="12"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>View Doc</button>
        <button class="act-btn act-reject" onclick="showToast('Dr. Jose Ramos rejected')">Reject</button>
        <button class="act-btn act-approve" onclick="showToast('Dr. Jose Ramos approved! ✓')">Approve</button>
      </div>
    </div>
    <div class="pending-doc-card">
      <div class="doc-avatar"><img src="/images/doc1.jpeg" alt="Dr. Nina Villanueva"></div>
      <div class="doc-info">
        <div class="doc-name">Dr. Nina Villanueva, MD</div>
        <div class="doc-spec">Psychiatry · QC</div>
        <div class="doc-meta"><span class="pending-pill">Pending</span><span style="font-size:11.5px;color:var(--gray-400);">Submitted May 16, 2026</span></div>
      </div>
      <div class="doc-actions">
        <button class="view-doc-btn" onclick="showToast('Opening Dr. Nina Villanueva documents...')"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="12" height="12"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>View Doc</button>
        <button class="act-btn act-reject" onclick="showToast('Dr. Nina Villanueva rejected')">Reject</button>
        <button class="act-btn act-approve" onclick="showToast('Dr. Nina Villanueva approved! ✓')">Approve</button>
      </div>
    </div>
  </div>

  <!-- Verified Psychiatrists -->
  <div class="section-hdr">
    <div class="section-title">Verified Psychiatrists (12)</div>
    <button class="btn btn-outline btn-sm" onclick="showToast('Exporting CSV...')">Export CSV</button>
  </div>
  <div class="card" style="overflow:hidden;">
    <table class="data-table">
      <thead>
        <tr>
          <th>Psychiatrist</th>
          <th>Specialty</th>
          <th>PRC License</th>
          <th>Verified On</th>
          <th>Active Patients</th>
          <th>Rating</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr class="verified-table-row">
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/doc3.jpeg" alt="Dr. Ana Reyes"></div><div><div class="user-name">Dr. Ana Reyes, MD</div><div class="user-id">dr.reyes@gentletalk.ph</div></div></div></td>
          <td style="font-size:12.5px;">Psychiatry</td>
          <td><span class="prc-badge">PRC-041983</span></td>
          <td style="color:var(--gray-500);font-size:12px;">Apr 12, 2026</td>
          <td style="font-weight:600;">12</td>
          <td><span style="display:flex;align-items:center;gap:3px;font-size:12.5px;font-weight:600;color:var(--amber-600);">⭐ 4.9</span></td>
          <td><span class="status-indicator si-active">Active</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="showToast('Opening Dr. Ana Reyes profile...')">View</button><button class="act-btn act-suspend" onclick="showToast('Account suspended')">Suspend</button></div></td>
        </tr>
        <tr class="verified-table-row">
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/doc2.jpeg" alt="Dr. Marco Dela Cruz"></div><div><div class="user-name">Dr. Marco Dela Cruz, MD</div><div class="user-id">dr.marco@gentletalk.ph</div></div></div></td>
          <td style="font-size:12.5px;">Psychiatry</td>
          <td><span class="prc-badge">PRC-030984</span></td>
          <td style="color:var(--gray-500);font-size:12px;">Mar 28, 2026</td>
          <td style="font-weight:600;">9</td>
          <td><span style="display:flex;align-items:center;gap:3px;font-size:12.5px;font-weight:600;color:var(--amber-600);">⭐ 4.8</span></td>
          <td><span class="status-indicator si-active">Active</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="showToast('Opening Dr. Marco profile...')">View</button><button class="act-btn act-suspend" onclick="showToast('Account suspended')">Suspend</button></div></td>
        </tr>
        <tr class="verified-table-row">
          <td><div class="user-cell"><div class="user-avatar-sm"><img src="/images/doc1.jpeg" alt="Dr. Sofia Tan"></div><div><div class="user-name">Dr. Sofia Tan, MD</div><div class="user-id">dr.sofie@gentletalk.ph</div></div></div></td>
          <td style="font-size:12.5px;">Child Psychiatry</td>
          <td><span class="prc-badge">PRC-051823</span></td>
          <td style="color:var(--gray-500);font-size:12px;">May 3, 2026</td>
          <td style="font-weight:600;">8</td>
          <td><span style="display:flex;align-items:center;gap:3px;font-size:12.5px;font-weight:600;color:var(--amber-600);">⭐ 4.7</span></td>
          <td><span class="status-indicator si-active">Active</span></td>
          <td><div class="action-row"><button class="act-btn act-view" onclick="showToast('Opening Dr. Sofia Tan profile...')">View</button><button class="act-btn act-suspend" onclick="showToast('Account suspended')">Suspend</button></div></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- ============ REPORTS PAGE ============ -->
<div class="page" id="page-reports">
  <div class="page-header">
    <h1>Reports</h1>
    <p>Track your earnings and financial performance.</p>
  </div>

  <div class="report-stat-grid">
    <div class="dash-stat">
      <div class="stat-label">Total Sessions</div>
      <div class="stat-value">2,340</div>
      <div class="stat-trend up"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg>+15.4% this month</div>
    </div>
    <div class="dash-stat">
      <div class="stat-label">Completed</div>
      <div class="stat-value">1,451</div>
      <div class="stat-trend up"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg>+34.2% this month</div>
    </div>
    <div class="dash-stat">
      <div class="stat-label">Cancelled</div>
      <div class="stat-value">156</div>
      <div class="stat-trend down"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="18 9 12 15 6 9"/></svg>-2.1% this month</div>
    </div>
    <div class="dash-stat">
      <div class="stat-label">This Month Filter</div>
      <select class="form-input" style="padding:5px 10px;font-size:12px;margin-top:4px;" onchange="showToast('Filter applied: '+this.value)">
        <option>This Month</option>
        <option>Last Month</option>
        <option>Last 3 Months</option>
        <option>This Year</option>
      </select>
    </div>
  </div>

  <div class="dash-grid">
    <!-- Sessions Overview Line Chart -->
    <div class="card" style="padding:18px 20px;">
      <div class="section-hdr">
        <div class="section-title">Sessions Overview</div>
        <span style="font-size:11.5px;color:var(--gray-400);">May 1 – May 31</span>
      </div>
      <svg viewBox="0 0 420 110" style="width:100%;height:110px;margin-top:8px;" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="lineGrad" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#2563eb" stop-opacity="0.18"/>
            <stop offset="100%" stop-color="#2563eb" stop-opacity="0"/>
          </linearGradient>
        </defs>
        <!-- Grid lines -->
        <line x1="0" y1="90" x2="420" y2="90" stroke="#f3f4f6" stroke-width="1"/>
        <line x1="0" y1="65" x2="420" y2="65" stroke="#f3f4f6" stroke-width="1"/>
        <line x1="0" y1="40" x2="420" y2="40" stroke="#f3f4f6" stroke-width="1"/>
        <line x1="0" y1="15" x2="420" y2="15" stroke="#f3f4f6" stroke-width="1"/>
        <!-- Area -->
        <path d="M0 85 L60 75 L120 70 L180 55 L240 45 L300 35 L360 20 L420 8 L420 90 L0 90 Z" fill="url(#lineGrad)"/>
        <!-- Line -->
        <polyline points="0,85 60,75 120,70 180,55 240,45 300,35 360,20 420,8" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        <!-- Dots -->
        <circle cx="0" cy="85" r="3.5" fill="#2563eb"/>
        <circle cx="60" cy="75" r="3.5" fill="#2563eb"/>
        <circle cx="120" cy="70" r="3.5" fill="#2563eb"/>
        <circle cx="180" cy="55" r="3.5" fill="#2563eb"/>
        <circle cx="240" cy="45" r="3.5" fill="#2563eb"/>
        <circle cx="300" cy="35" r="3.5" fill="#2563eb"/>
        <circle cx="360" cy="20" r="3.5" fill="#2563eb"/>
        <circle cx="420" cy="8" r="5" fill="white" stroke="#2563eb" stroke-width="2.5"/>
        <!-- X Labels -->
        <text x="0" y="105" fill="#9ca3af" font-size="10" font-family="DM Sans,sans-serif">May 1</text>
        <text x="178" y="105" fill="#9ca3af" font-size="10" font-family="DM Sans,sans-serif">May 10</text>
        <text x="285" y="105" fill="#9ca3af" font-size="10" font-family="DM Sans,sans-serif">May 20</text>
        <text x="390" y="105" fill="#9ca3af" font-size="10" font-family="DM Sans,sans-serif">May 31</text>
      </svg>
    </div>

    <!-- Top Services Donut -->
    <div class="card" style="padding:18px 20px;">
      <div class="section-hdr">
        <div class="section-title">Top Services</div>
        <span style="font-size:11.5px;color:var(--gray-400);">By session type</span>
      </div>
      <div class="donut-chart-wrap" style="margin-top:10px;">
        <div class="donut-svg-wrap">
          <svg viewBox="0 0 100 100" style="width:100px;height:100px;transform:rotate(-90deg)">
            <circle cx="50" cy="50" r="38" fill="none" stroke="#e5e7eb" stroke-width="14"/>
            <circle cx="50" cy="50" r="38" fill="none" stroke="#2563eb" stroke-width="14" stroke-dasharray="95.8 143.4" stroke-dashoffset="0"/>
            <circle cx="50" cy="50" r="38" fill="none" stroke="#0d9488" stroke-width="14" stroke-dasharray="71.8 167.4" stroke-dashoffset="-95.8"/>
            <circle cx="50" cy="50" r="38" fill="none" stroke="#f59e0b" stroke-width="14" stroke-dasharray="47.9 191.3" stroke-dashoffset="-167.6"/>
            <circle cx="50" cy="50" r="38" fill="none" stroke="#d1d5db" stroke-width="14" stroke-dasharray="23.9 215.3" stroke-dashoffset="-215.5"/>
          </svg>
          <div class="donut-center"><div class="donut-val">2,340</div><div class="donut-sub-label">sessions</div></div>
        </div>
        <div class="donut-legend">
          <div class="donut-legend-item"><div class="donut-legend-label"><div class="donut-legend-dot" style="background:#2563eb;"></div>Therapy</div><div class="donut-legend-val">40%</div></div>
          <div class="donut-legend-item"><div class="donut-legend-label"><div class="donut-legend-dot" style="background:#0d9488;"></div>Counselling</div><div class="donut-legend-val">30%</div></div>
          <div class="donut-legend-item"><div class="donut-legend-label"><div class="donut-legend-dot" style="background:#f59e0b;"></div>Follow-up</div><div class="donut-legend-val">20%</div></div>
          <div class="donut-legend-item"><div class="donut-legend-label"><div class="donut-legend-dot" style="background:#d1d5db;"></div>Others</div><div class="donut-legend-val">10%</div></div>
        </div>
      </div>
    </div>
  </div>

  <div class="dash-grid">
    <!-- Monthly Growth Bar Chart -->
    <div class="card" style="padding:18px 20px;">
      <div class="section-hdr">
        <div class="section-title">Monthly Session Growth</div>
        <span style="font-size:11.5px;color:var(--gray-400);">Jan – May</span>
      </div>
      <div class="bar-chart-v" style="margin-top:10px;">
        <div class="bar-v-wrap"><div class="bar-v" style="height:28%"></div><div class="bar-v-label">Jan</div></div>
        <div class="bar-v-wrap"><div class="bar-v" style="height:38%"></div><div class="bar-v-label">Feb</div></div>
        <div class="bar-v-wrap"><div class="bar-v" style="height:52%"></div><div class="bar-v-label">Mar</div></div>
        <div class="bar-v-wrap"><div class="bar-v" style="height:68%"></div><div class="bar-v-label">Apr</div></div>
        <div class="bar-v-wrap"><div class="bar-v current" style="height:95%"></div><div class="bar-v-label">May</div></div>
      </div>
    </div>

    <!-- Peer Circle Engagement -->
    <div class="card" style="padding:18px 20px;">
      <div class="section-hdr">
        <div class="section-title">Peer Circle Engagement</div>
        <span style="font-size:11.5px;color:var(--gray-400);">Messages today</span>
      </div>
      <div style="margin-top:10px;">
        <div class="peer-row"><div class="peer-name">General</div><div class="peer-track"><div class="peer-fill" style="width:95%;"></div></div><div class="peer-count">304</div></div>
        <div class="peer-row"><div class="peer-name">OFW Stress</div><div class="peer-track"><div class="peer-fill" style="width:70%;"></div></div><div class="peer-count">215</div></div>
        <div class="peer-row"><div class="peer-name">Students</div><div class="peer-track"><div class="peer-fill" style="width:60%;"></div></div><div class="peer-count">183</div></div>
        <div class="peer-row"><div class="peer-name">Anxiety</div><div class="peer-track"><div class="peer-fill" style="width:45%;"></div></div><div class="peer-count">142</div></div>
        <div class="peer-row"><div class="peer-name">Burnout</div><div class="peer-track"><div class="peer-fill" style="width:40%;"></div></div><div class="peer-count">127</div></div>
        <div class="peer-row"><div class="peer-name">Heartbreak</div><div class="peer-track"><div class="peer-fill" style="width:30%;"></div></div><div class="peer-count">98</div></div>
      </div>
    </div>
  </div>
</div>

<!-- ============ SETTINGS PAGE ============ -->
<div class="page" id="page-settings">
  <div class="page-header">
    <h1>Settings</h1>
    <p>Configure platform behavior, thresholds, and notification preferences.</p>
  </div>

  <div class="settings-grid">
    <!-- Platform Toggles -->
    <div class="settings-card">
      <div class="settings-card-title">Platform Toggles</div>
      <div class="settings-card-sub"></div>
      <div class="toggle-row">
        <div class="toggle-info">
          <div class="toggle-label">User registrations open</div>
          <div class="toggle-desc">Allow new users to sign up</div>
        </div>
        <label class="toggle-switch">
          <input type="checkbox" checked onchange="showToast('User registrations '+(this.checked?'enabled':'disabled'))">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="toggle-row">
        <div class="toggle-info">
          <div class="toggle-label">Psychiatrist onboarding</div>
          <div class="toggle-desc">Accept new doctor applications</div>
        </div>
        <label class="toggle-switch">
          <input type="checkbox" checked onchange="showToast('Psychiatrist onboarding '+(this.checked?'enabled':'disabled'))">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="toggle-row">
        <div class="toggle-info">
          <div class="toggle-label">Peer circles active</div>
          <div class="toggle-desc">Community circles are open</div>
        </div>
        <label class="toggle-switch">
          <input type="checkbox" checked onchange="showToast('Peer circles '+(this.checked?'enabled':'disabled'))">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="toggle-row">
        <div class="toggle-info">
          <div class="toggle-label">Red button feature</div>
          <div class="toggle-desc">Crisis escalation for users</div>
        </div>
        <label class="toggle-switch">
          <input type="checkbox" checked onchange="showToast('Red button '+(this.checked?'enabled':'disabled'))">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="toggle-row">
        <div class="toggle-info">
          <div class="toggle-label">Maintenance mode</div>
          <div class="toggle-desc">Show maintenance page to users</div>
        </div>
        <label class="toggle-switch">
          <input type="checkbox" onchange="showToast('Maintenance mode '+(this.checked?'ON':'OFF'))">
          <span class="toggle-slider"></span>
        </label>
      </div>
    </div>

    <!-- Triage Thresholds -->
    <div class="settings-card">
      <div class="settings-card-title">Triage Thresholds (PHQ-9)</div>
      <div class="settings-card-sub">Adjust PHQ-9 score ranges used to classify user severity levels.</div>
      <div class="threshold-form">
        <div style="font-size:11px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;display:grid;grid-template-columns:80px 1fr 10px 1fr;gap:8px;"><span></span><span>From</span><span></span><span>To</span></div>
        <div class="threshold-row">
          <div class="threshold-label" style="color:var(--green-600);">MINIMAL</div>
          <input type="number" class="threshold-input" value="0" min="0">
          <div class="threshold-sep">–</div>
          <input type="number" class="threshold-input" value="4" max="27">
        </div>
        <div class="threshold-row">
          <div class="threshold-label" style="color:var(--teal-600);">MILD</div>
          <input type="number" class="threshold-input" value="5" min="0">
          <div class="threshold-sep">–</div>
          <input type="number" class="threshold-input" value="9" max="27">
        </div>
        <div class="threshold-row">
          <div class="threshold-label" style="color:var(--amber-600);">MODERATE</div>
          <input type="number" class="threshold-input" value="10" min="0">
          <div class="threshold-sep">–</div>
          <input type="number" class="threshold-input" value="14" max="27">
        </div>
        <div class="threshold-row">
          <div class="threshold-label" style="color:var(--red-600);">SEVERE</div>
          <input type="number" class="threshold-input" value="15" min="0">
          <div class="threshold-sep">–</div>
          <input type="number" class="threshold-input" value="27" max="27">
        </div>
        <button class="btn btn-primary" style="margin-top:8px;" onclick="showToast('Thresholds saved successfully ✓')">Save Thresholds</button>
      </div>
    </div>

    <!-- Notification Settings -->
    <div class="settings-card">
      <div class="settings-card-title">Notification Settings</div>
      <div class="settings-card-sub"></div>
      <div class="toggle-row">
        <div class="toggle-info">
          <div class="toggle-label">Email crisis alerts to admin</div>
          <div class="toggle-desc">Immediate email on red button</div>
        </div>
        <label class="toggle-switch">
          <input type="checkbox" checked onchange="showToast('Crisis alerts '+(this.checked?'enabled':'disabled'))">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="toggle-row">
        <div class="toggle-info">
          <div class="toggle-label">Weekly digest report</div>
          <div class="toggle-desc">Auto-generate and email every Monday</div>
        </div>
        <label class="toggle-switch">
          <input type="checkbox" checked onchange="showToast('Weekly digest '+(this.checked?'enabled':'disabled'))">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="toggle-row">
        <div class="toggle-info">
          <div class="toggle-label">DOH monthly report auto-send</div>
          <div class="toggle-desc">Send compliance report on the 1st</div>
        </div>
        <label class="toggle-switch">
          <input type="checkbox" onchange="showToast('DOH auto-send '+(this.checked?'enabled':'disabled'))">
          <span class="toggle-slider"></span>
        </label>
      </div>
    </div>
  </div>
</div>

</main>
</div>

<!-- USER VIEW MODAL -->
<div class="modal-overlay" id="user-view-modal">
  <div class="modal">
    <div class="modal-hdr">
      <div><div class="modal-title" id="uvm-title">Patient Profile</div><div class="modal-sub" id="uvm-sub">User ID #AP-221</div></div>
      <button class="modal-close" onclick="closeModal('user-view-modal')"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body" id="uvm-body">
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('user-view-modal')">Close</button>
      <button class="btn btn-red btn-sm" id="uvm-action-btn" onclick="showToast('Action taken');closeModal('user-view-modal')">Suspend Account</button>
    </div>
  </div>
</div>

<!-- ADD ACCOUNT MODAL -->
<div class="modal-overlay" id="add-user-modal">
  <div class="modal">
    <div class="modal-hdr">
      <div><div class="modal-title">Add New Account</div><div class="modal-sub">Create a user or psychiatrist account</div></div>
      <button class="modal-close" onclick="closeModal('add-user-modal')"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <div class="form-group"><label class="form-label">Full Name</label><input type="text" class="form-input" placeholder="Enter full name"></div>
      <div class="form-group"><label class="form-label">Email</label><input type="email" class="form-input" placeholder="email@example.com"></div>
      <div class="form-group"><label class="form-label">Role</label>
        <select class="form-input">
          <option>User (Patient)</option>
          <option>Psychiatrist</option>
          <option>System Administrator</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Temporary Password</label><input type="password" class="form-input" placeholder="Auto-generated on save"></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('add-user-modal')">Cancel</button>
      <button class="btn btn-primary" onclick="showToast('Account created successfully ✓');closeModal('add-user-modal')">Create Account</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
// NAVIGATION
function showPage(id, btn) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  const page = document.getElementById('page-' + id);
  if (page) page.classList.add('active');
  if (btn) {
    btn.classList.add('active');
  } else {
    document.querySelectorAll('.nav-item').forEach(n => {
      if (n.getAttribute('onclick') && n.getAttribute('onclick').includes("'" + id + "'")) n.classList.add('active');
    });
  }
  if (id === 'dashboard') animateDashboard();
  if (id === 'reports') animateReports();
}

function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

// Toast
let toastTimer;
function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => t.classList.remove('show'), 2500);
}

// Tab switching - users
let currentUserFilter = 'all';

function switchUserTab(tab, btn) {
  currentUserFilter = tab;
  document.querySelectorAll('#page-users .tab-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  showToast('Filtering: ' + btn.textContent);
  applyUserFilters();
}

function applyUserFilters() {
  const input = document.getElementById('user-search');
  const query = input ? input.value.trim().toLowerCase() : '';
  const rows = document.querySelectorAll('#users-tbody tr');
  let visibleCount = 0;

  rows.forEach(row => {
    const rowText = row.textContent.toLowerCase();
    const roleText = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase() || '';
    const statusText = row.querySelector('td:nth-child(6)')?.textContent.toLowerCase() || '';

    const matchesSearch = !query || rowText.includes(query);
    let matchesTab = true;

    if (currentUserFilter === 'users') matchesTab = roleText.includes('user');
    else if (currentUserFilter === 'psychiatrists') matchesTab = roleText.includes('psychiatrist');
    else if (currentUserFilter === 'active') matchesTab = statusText.includes('active');
    else if (currentUserFilter === 'suspended') matchesTab = statusText.includes('suspended');
    else if (currentUserFilter === 'flagged') matchesTab = statusText.includes('flagged');

    const visible = matchesSearch && matchesTab;
    row.style.display = visible ? '' : 'none';
    if (visible) visibleCount += 1;
  });

  const total = document.querySelectorAll('#users-tbody tr').length;
  const countTextTop = document.getElementById('user-count-top');
  const countTextBottom = document.getElementById('user-count-bottom');
  const displayText = visibleCount > 0 ? `Showing 1 to ${visibleCount} of ${total} users` : `Showing 0 of ${total} users`;

  if (countTextTop) countTextTop.textContent = displayText;
  if (countTextBottom) countTextBottom.textContent = displayText;
}

// Dashboard animation
function animateDashboard() {
  setTimeout(() => {
    document.querySelectorAll('.triage-bar-seg[data-target], .triage-row-fill[data-target]').forEach(el => {
      el.style.width = el.dataset.target;
    });
  }, 150);
}

// Reports animation
function animateReports() {
  // No extra animation needed — charts are SVG/static
}

// User view modal
function openUserModal(id, name, role, triage, status) {
  document.getElementById('uvm-title').textContent = name;
  document.getElementById('uvm-sub').textContent = 'User ID #' + id;
  const isSuspended = status === 'Suspended';
  document.getElementById('uvm-action-btn').textContent = isSuspended ? 'Restore Account' : 'Suspend Account';
  document.getElementById('uvm-action-btn').className = 'btn btn-sm ' + (isSuspended ? 'btn-green' : 'btn-red');
  const triageColors = { Minimal: 'var(--green-600)', Mild: 'var(--teal-600)', Moderate: 'var(--amber-600)', Severe: 'var(--red-600)' };
  document.getElementById('uvm-body').innerHTML = `
    <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px;padding:14px;background:var(--gray-50);border-radius:10px;">
      <div style="width:50px;height:50px;border-radius:50%;background:var(--blue-600);display:flex;align-items:center;justify-content:center;color:white;font-size:17px;font-weight:700;">${name.replace('Patient ','').slice(0,2)}</div>
      <div>
        <div style="font-size:15px;font-weight:700;color:var(--gray-900);">${name}</div>
        <div style="font-size:12px;color:var(--gray-400);">${role} · #${id}</div>
        <div style="display:flex;gap:8px;margin-top:6px;">
          <span class="triage-badge tb-${triage.toLowerCase()}">${triage}</span>
          <span class="status-indicator si-${status.toLowerCase()}">${status}</span>
        </div>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:13px;">
      <div style="background:var(--gray-50);border-radius:8px;padding:11px 13px;"><div style="font-size:10px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">PHQ-9 Score</div><div style="font-size:18px;font-weight:700;color:${triageColors[triage]};">${triage === 'Severe' ? '21' : triage === 'Moderate' ? '11' : triage === 'Mild' ? '7' : '3'}</div></div>
      <div style="background:var(--gray-50);border-radius:8px;padding:11px 13px;"><div style="font-size:10px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Check-in Streak</div><div style="font-size:18px;font-weight:700;color:var(--blue-600);">5 days</div></div>
      <div style="background:var(--gray-50);border-radius:8px;padding:11px 13px;"><div style="font-size:10px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Assigned Doctor</div><div style="font-size:13px;font-weight:600;color:var(--gray-800);">Dr. Ana Reyes</div></div>
      <div style="background:var(--gray-50);border-radius:8px;padding:11px 13px;"><div style="font-size:10px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Last Active</div><div style="font-size:13px;font-weight:600;color:var(--gray-800);">Today, 8:22 AM</div></div>
    </div>
  `;
  openModal('user-view-modal');
}

// On load — animate dashboard bars and initialize user filters
window.addEventListener('load', () => {
  setTimeout(animateDashboard, 300);
  applyUserFilters();
});
</script>
</body>
</html>