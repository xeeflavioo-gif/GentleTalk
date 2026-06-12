<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GentleTalk — Patient Portal</title>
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

/* ===== APP SHELL ===== */
.app{display:flex;height:100vh;overflow:hidden;}

/* ===== SIDEBAR ===== */
.sidebar{
  width:224px;background:var(--white);
  border-right:1px solid var(--gray-100);
  display:flex;flex-direction:column;
  flex-shrink:0;overflow:hidden;
}
.logo-wrap{padding:20px 20px 16px;display:flex;align-items:center;gap:10px;}
.logo-wrap img.logo-img{width:40px;height:40px;object-fit:contain;display:block;}
.logo{display:flex;align-items:center;gap:10px;}
.logo-icon{width:36px;height:36px;background:var(--blue-600);border-radius:11px;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:13px;flex-shrink:0;}
.logo-text{font-size:17px;font-weight:700;color:#1E4075;}
.logo-text span{color:#6C9BE9;}

.patient-card{
  margin:0 12px 12px;
  border:1px solid var(--gray-200);border-radius:12px;
  padding:12px;display:flex;align-items:center;gap:10px;
}
.patient-avatar{
  width:40px;height:40px;border-radius:50%;
  background:var(--blue-100);display:flex;align-items:center;justify-content:center;
  color:var(--blue-600);font-weight:700;font-size:12px;flex-shrink:0;
}
.patient-card-info .name{font-size:13px;font-weight:700;color:var(--blue-600);line-height:1.2;}
.patient-card-info .role{font-size:11px;color:var(--gray-400);margin-top:2px;}
.patient-card-info .status-row{display:flex;align-items:center;gap:5px;margin-top:4px;}
.status-dot{width:7px;height:7px;border-radius:50%;background:var(--green-600);}

nav{flex:1;padding:4px 12px;overflow-y:auto;}
.nav-item{
  width:100%;display:flex;align-items:center;gap:10px;
  padding:9px 12px;border-radius:10px;border:none;background:none;
  font-size:13px;font-weight:500;color:var(--gray-600);
  text-align:left;transition:background .12s,color .12s;
  margin-bottom:1px;position:relative;
}
.nav-item:hover{background:var(--gray-100);color:var(--gray-800);}
.nav-item.active{background:var(--blue-600);color:white;}
.nav-item svg{width:18px;height:18px;flex-shrink:0;opacity:.7;}
.nav-item.active svg{opacity:1;}
.nav-badge{
  margin-left:auto;background:var(--red-600);color:white;
  font-size:10px;font-weight:700;padding:2px 6px;border-radius:20px;
}
.sidebar-bottom{padding:12px;border-top:1px solid var(--gray-100);}
.logout-btn{
  width:100%;display:flex;align-items:center;gap:10px;
  padding:9px 12px;border-radius:10px;border:none;background:none;
  font-size:13px;color:var(--gray-500);cursor:pointer;transition:background .12s;
}
.logout-btn:hover{background:var(--gray-100);}
.logout-btn svg{width:18px;height:18px;}

/* ===== MAIN ===== */
.main{flex:1;overflow-y:auto;display:flex;flex-direction:column;}
.page{display:none;padding:24px;animation:fadeUp .2s ease;}
.page.active{display:block;}
@keyframes fadeUp{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}

/* ===== SHARED ===== */
.badge{display:inline-flex;align-items:center;padding:2px 10px;border-radius:20px;font-size:11.5px;font-weight:600;}
.badge-green{background:var(--green-100);color:#166534;}
.badge-red{background:var(--red-100);color:#991b1b;}
.badge-orange{background:var(--orange-100);color:#9a3412;}
.badge-amber{background:var(--amber-100);color:#92400e;}
.badge-blue{background:var(--blue-100);color:#1e40af;}
.badge-gray{background:var(--gray-100);color:var(--gray-600);}
.badge-purple{background:var(--purple-100);color:#5b21b6;}

.card{background:var(--white);border-radius:12px;border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);}
.btn{display:inline-flex;align-items:center;gap:6px;border-radius:8px;font-size:13px;font-weight:500;padding:8px 16px;transition:all .15s;border:none;}
.btn-primary{background:var(--blue-600);color:white;}
.btn-primary:hover{background:#1d4ed8;}
.btn-secondary-outline{background:white;color:var(--blue-600);border:1px solid var(--gray-200);}
.btn-secondary-outline:hover{background:var(--blue-50);}
.btn-sm{padding:5px 12px;font-size:12px;}
.btn-green{background:var(--green-600);color:white;}
.btn-green:hover{background:#15803d;}

.page-header{margin-bottom:22px;}
.page-header h1{font-size:22px;font-weight:700;color:var(--gray-900);}
.page-header p{font-size:13px;color:var(--gray-500);margin-top:2px;}

.section-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
.section-title{font-size:14px;font-weight:600;color:var(--gray-900);display:flex;align-items:center;gap:7px;}
.section-title svg{width:16px;height:16px;color:var(--gray-400);}
.link-btn{font-size:12px;color:var(--blue-600);background:none;border:none;cursor:pointer;}
.link-btn:hover{text-decoration:underline;}

.info-box{border-radius:10px;padding:11px 14px;font-size:12.5px;line-height:1.6;margin-bottom:14px;display:flex;gap:10px;align-items:flex-start;}
.info-box.blue{background:var(--blue-50);color:#1e3a5f;border:1px solid var(--blue-100);}
.info-box.green{background:var(--green-100);color:#14532d;border:1px solid #bbf7d0;}
.info-box.amber{background:var(--amber-100);color:#78350f;border:1px solid #fde68a;}
.info-box.red{background:var(--red-100);color:#7f1d1d;border:1px solid #fca5a5;}
.info-box svg{width:15px;height:15px;flex-shrink:0;margin-top:1px;}

.divider{height:1px;background:var(--gray-100);margin:16px 0;}

.form-group{margin-bottom:13px;}
.form-label{display:block;font-size:11px;font-weight:600;color:var(--gray-500);text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px;}
.form-input{width:100%;border:1px solid var(--gray-200);border-radius:8px;padding:9px 12px;font-size:13.5px;color:var(--gray-800);outline:none;transition:border-color .15s;background:white;}
.form-input:focus{border-color:var(--blue-400);}
.form-select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 11px center;padding-right:30px;}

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

/* ===========================
   HOME / DASHBOARD PAGE
=========================== */

/* Quote pop-up notification */
.quote-popup{
  position:fixed;bottom:28px;right:28px;z-index:800;
  background:var(--blue-600);color:white;border-radius:16px;
  padding:18px 20px;max-width:320px;box-shadow:0 8px 32px rgba(37,99,235,.35);
  transform:translateY(120px);opacity:0;pointer-events:none;
  transition:transform .45s cubic-bezier(.34,1.56,.64,1),opacity .35s ease;
}
.quote-popup.show{transform:translateY(0);opacity:1;pointer-events:all;}
.quote-popup::before{content:'';position:absolute;top:-8px;right:24px;width:16px;height:16px;background:var(--blue-600);transform:rotate(45deg);border-radius:2px;}
.quote-popup-label{font-size:9.5px;font-weight:700;letter-spacing:1px;opacity:.7;text-transform:uppercase;margin-bottom:7px;}
.quote-popup-text{font-size:14px;font-weight:600;line-height:1.55;margin-bottom:5px;}
.quote-popup-author{font-size:11.5px;opacity:.75;}
.quote-popup-close{position:absolute;top:10px;right:12px;background:rgba(255,255,255,.2);border:none;color:white;width:22px;height:22px;border-radius:50%;cursor:pointer;font-size:13px;display:flex;align-items:center;justify-content:center;line-height:1;}
.quote-popup-close:hover{background:rgba(255,255,255,.35);}

/* Banner strip (no more big quote card) */
.home-banner{
  background:var(--blue-600);border-radius:16px;padding:18px 22px;
  color:white;display:flex;align-items:center;justify-content:space-between;
  margin-bottom:18px;position:relative;overflow:hidden;
}
.home-banner::before{content:'';position:absolute;top:-50px;right:-30px;width:200px;height:200px;background:rgba(255,255,255,.05);border-radius:50%;}
.home-banner::after{content:'';position:absolute;bottom:-60px;right:80px;width:150px;height:150px;background:rgba(255,255,255,.04);border-radius:50%;}
.home-banner-left{position:relative;z-index:1;}
.home-banner-date{font-size:10.5px;opacity:.7;text-transform:uppercase;letter-spacing:.7px;margin-bottom:4px;}
.home-banner-title{font-size:17px;font-weight:700;}
.home-banner-sub{font-size:12px;opacity:.8;margin-top:2px;}
.home-banner-right{position:relative;z-index:1;display:flex;align-items:center;gap:10px;}
.quote-trigger-btn{
  background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.3);
  color:white;padding:7px 14px;border-radius:50px;font-size:12px;font-weight:600;
  cursor:pointer;transition:background .15s;display:flex;align-items:center;gap:6px;
}
.quote-trigger-btn:hover{background:rgba(255,255,255,.28);}
.quote-trigger-btn svg{width:13px;height:13px;}

/* Daily check-in — now at top */
.checkin-banner{
  background:var(--blue-50);border:1px solid var(--blue-100);border-radius:12px;
  padding:16px 20px;display:flex;align-items:center;justify-content:space-between;
  margin-bottom:18px;
}

/* Stats */
.stat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:18px;}
.stat-card{background:var(--white);border-radius:12px;border:1px solid var(--gray-100);padding:16px;box-shadow:var(--shadow-sm);}
.stat-card .value{font-size:22px;font-weight:700;color:var(--blue-600);}
.stat-card .label{font-size:12px;color:var(--gray-500);margin-top:2px;}

/* Mood calendar */
.mood-calendar{padding:18px 20px;margin-bottom:18px;}
.mood-dots{display:grid;grid-template-columns:repeat(7,1fr);gap:5px;margin-top:12px;}
.mood-day{text-align:center;}
.mood-day-label{font-size:10px;color:var(--gray-400);display:block;margin-bottom:4px;}
.mood-dot{
  width:38px;height:38px;border-radius:50%;margin:0 auto;
  display:flex;align-items:center;justify-content:center;
  border:2px solid transparent;cursor:pointer;
  transition:transform .15s,box-shadow .15s;font-size:20px;line-height:1;
  background:var(--gray-100);
}
.mood-dot:hover{transform:scale(1.18);box-shadow:0 4px 12px rgba(0,0,0,.12);}
.mood-dot.happy{background:var(--green-100);border-color:var(--green-600);}
.mood-dot.okay{background:var(--amber-100);border-color:var(--amber-600);}
.mood-dot.sad{background:var(--blue-100);border-color:var(--blue-400);}
.mood-dot.anxious{background:#fce7f3;border-color:#ec4899;}
.mood-dot.empty{background:var(--gray-100);border-color:var(--gray-200);}
.mood-dot.today{box-shadow:0 0 0 3px rgba(37,99,235,.25);}

/* Emoji picker for moods */
.mood-emoji-picker{
  position:absolute;background:white;border-radius:14px;padding:10px;
  box-shadow:0 8px 28px rgba(0,0,0,.14);border:1px solid var(--gray-100);
  display:none;z-index:100;flex-direction:column;gap:6px;
  transform:translateX(-50%);margin-top:6px;
}
.mood-emoji-picker.visible{display:flex;}
.mood-feedback-modal{position:fixed;inset:0;display:flex;align-items:center;justify-content:center;padding:24px;z-index:1100;opacity:0;pointer-events:none;transition:opacity .25s ease;backdrop-filter:blur(0px);background:rgba(15,23,42,0);}
.mood-feedback-modal.visible{opacity:1;pointer-events:all;backdrop-filter:blur(8px);background:rgba(15,23,42,.18);}
.mood-feedback-card{background:#ffffff;border-radius:16px;padding:22px 20px;box-shadow:0 30px 60px rgba(15,23,42,.18);border:1px solid rgba(15,23,42,.08);text-align:center;max-width:380px;width:100%;}
.mood-feedback-image{width:100%;max-width:240px;height:auto;border-radius:14px;margin:0 auto 14px;display:block;object-fit:cover;}
.mood-feedback-title{font-size:14px;font-weight:700;color:var(--gray-900);margin-bottom:8px;}
.mood-feedback-message{font-size:13px;color:var(--gray-600);line-height:1.6;}
.mood-picker-row{display:flex;gap:6px;}
.mood-pick-btn{
  width:38px;height:38px;border-radius:50%;background:none;border:2px solid transparent;
  cursor:pointer;font-size:20px;display:flex;align-items:center;justify-content:center;
  transition:all .15s;
}
.mood-pick-btn:hover{background:var(--gray-100);transform:scale(1.15);}
.mood-pick-label{font-size:9.5px;text-align:center;color:var(--gray-400);font-weight:600;}

/* Crisis hotline card */
.crisis-card{
  border-radius:12px;border:1px solid #fca5a5;background:var(--white);
  padding:16px 18px;margin-bottom:18px;box-shadow:var(--shadow-sm);
}
.crisis-header{display:flex;align-items:center;gap:8px;margin-bottom:12px;}
.crisis-icon{width:34px;height:34px;background:var(--red-100);border-radius:9px;display:flex;align-items:center;justify-content:center;color:var(--red-600);flex-shrink:0;}
.crisis-title{font-size:14px;font-weight:700;color:var(--gray-900);}
.crisis-sub{font-size:11px;color:var(--gray-400);}
/* Horizontal 4-column crisis grid */
.crisis-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;}
.crisis-item{background:var(--gray-50);border-radius:9px;padding:10px 12px;border:1px solid var(--gray-100);}
.crisis-item-name{font-size:11px;font-weight:600;color:var(--gray-700);margin-bottom:2px;}
.crisis-num{font-size:14px;font-weight:700;color:var(--red-600);}
.crisis-avail{font-size:10px;color:var(--gray-400);margin-top:2px;}

/* ===========================
   STATUS PAGE
=========================== */
.today-assess-card{background:var(--blue-50);border:1px solid var(--blue-100);border-radius:12px;padding:16px 18px;margin-bottom:16px;position:relative;}
.today-badge{position:absolute;top:12px;right:14px;font-size:9px;font-weight:700;letter-spacing:1.3px;color:var(--blue-600);background:var(--blue-100);padding:2px 8px;border-radius:20px;}
.score-bars{display:flex;flex-direction:column;gap:11px;}
.score-row{display:flex;align-items:center;gap:12px;}
.score-label{width:48px;font-size:12px;font-weight:600;color:var(--gray-600);}
.score-track{flex:1;height:7px;background:var(--gray-100);border-radius:4px;overflow:hidden;}
.score-fill{height:100%;border-radius:4px;transition:width 1.4s cubic-bezier(.22,1,.36,1);}
.score-fill.phq{background:linear-gradient(90deg,#34d399,#f59e0b);}
.score-fill.gad{background:linear-gradient(90deg,var(--blue-400),var(--blue-600));}
.score-val{width:40px;font-size:12px;font-weight:700;color:var(--gray-700);text-align:right;}

.triage-levels-row{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-bottom:16px;}
.triage-level{border-radius:10px;padding:12px 10px;text-align:center;opacity:.3;transition:opacity .3s,transform .3s;}
.triage-level.active-level{opacity:1;transform:translateY(-3px);}
.l-minimal{background:var(--green-100);}
.l-mild{background:var(--teal-100);}
.l-moderate{background:var(--amber-100);}
.l-severe{background:var(--red-100);}
.triage-level-icon{width:36px;height:36px;border-radius:50%;margin:0 auto 7px;display:flex;align-items:center;justify-content:center;}
.l-minimal .triage-level-icon{background:rgba(22,163,74,.15);color:var(--green-600);}
.l-mild .triage-level-icon{background:rgba(13,148,136,.15);color:var(--teal-600);}
.l-moderate .triage-level-icon{background:rgba(217,119,6,.15);color:var(--amber-600);}
.l-severe .triage-level-icon{background:rgba(220,38,38,.15);color:var(--red-600);}
.triage-level-icon svg{width:18px;height:18px;}
.triage-level-name{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;}
.l-minimal .triage-level-name{color:var(--green-600);}
.l-mild .triage-level-name{color:var(--teal-600);}
.l-moderate .triage-level-name{color:var(--amber-600);}
.l-severe .triage-level-name{color:var(--red-600);}
.triage-level-score{font-size:10px;color:var(--gray-400);margin-top:2px;}

.assessment-entry{display:flex;gap:14px;position:relative;padding-bottom:0;}
.assessment-entry::before{content:'';position:absolute;left:17px;top:36px;bottom:0;width:2px;background:var(--gray-100);}
.assessment-entry:last-child::before{display:none;}
.assess-dot{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;font-weight:700;border:2px solid;}
.assess-dot.minimal{border-color:var(--green-600);background:var(--green-100);color:var(--green-600);}
.assess-dot.mild{border-color:var(--amber-600);background:var(--amber-100);color:var(--amber-600);}
.assess-dot.moderate{border-color:var(--orange-600);background:var(--orange-100);color:var(--orange-600);}
.assess-dot.severe{border-color:var(--red-600);background:var(--red-100);color:var(--red-600);}
.assess-body{flex:1;background:var(--white);border-radius:10px;padding:12px 14px;margin-bottom:10px;border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);}
.assess-date{font-size:11px;color:var(--gray-400);margin-bottom:3px;}
.assess-level-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;}
.assess-level{font-size:13px;font-weight:700;}
.assess-scores{display:flex;gap:7px;}
.assess-score-badge{font-size:11px;font-weight:600;padding:2px 9px;border-radius:20px;}
.assess-note{font-size:12px;color:var(--gray-600);line-height:1.5;}

/* ===========================
   LIFESTYLE PAGE
=========================== */
.lifestyle-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:13px;margin-bottom:20px;}
/* Cards — no colored top accent line */
.lifestyle-card{
  background:var(--white);border-radius:12px;padding:17px;
  border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);
  cursor:pointer;transition:box-shadow .2s,transform .2s;position:relative;overflow:hidden;
}
.lifestyle-card:hover{box-shadow:var(--shadow);transform:translateY(-2px);}
.lifestyle-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-bottom:9px;transition:transform .2s;}
.lifestyle-card:hover .lifestyle-icon{transform:scale(1.1) rotate(-6deg);}
.lifestyle-icon svg{width:19px;height:19px;}
.lifestyle-label{font-size:13.5px;font-weight:600;color:var(--gray-800);margin-bottom:2px;}
.lifestyle-desc{font-size:11.5px;color:var(--gray-500);line-height:1.5;}
.lifestyle-cta{margin-top:9px;font-size:11.5px;font-weight:600;color:var(--blue-600);display:flex;align-items:center;gap:3px;}
.lifestyle-cta svg{width:12px;height:12px;}

.lifestyle-subpage{display:none;}
.lifestyle-subpage.active{display:block;}
.back-btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;background:var(--gray-100);border:none;border-radius:50px;font-size:12.5px;font-weight:500;color:var(--gray-600);cursor:pointer;margin-bottom:18px;transition:all .15s;}
.back-btn:hover{background:var(--blue-50);color:var(--blue-600);}
.back-btn svg{width:14px;height:14px;}

.subpage-hero{border-radius:14px;padding:24px 28px;color:white;margin-bottom:20px;}
.subpage-hero-title{font-size:22px;font-weight:700;margin-bottom:5px;}
.subpage-hero-sub{font-size:13px;opacity:.85;line-height:1.6;max-width:400px;}

.video-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:20px;}
.video-card{background:var(--white);border-radius:12px;overflow:hidden;border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);cursor:pointer;transition:all .2s;}
.video-card:hover{box-shadow:var(--shadow);transform:translateY(-3px);}
.video-thumb{height:130px;display:flex;align-items:center;justify-content:center;position:relative;}
.video-play{width:44px;height:44px;background:rgba(255,255,255,.9);border-radius:50%;display:flex;align-items:center;justify-content:center;transition:transform .15s;box-shadow:0 2px 10px rgba(0,0,0,.15);}
.video-play svg{width:16px;height:16px;}
.video-card:hover .video-play{transform:scale(1.1);}
.video-duration{position:absolute;bottom:7px;right:9px;background:rgba(0,0,0,.65);color:white;font-size:10px;font-weight:600;padding:2px 6px;border-radius:4px;}
.video-info{padding:12px 14px;}
.video-type{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;margin-bottom:3px;}
.video-title-text{font-size:12.5px;font-weight:600;color:var(--gray-800);line-height:1.4;margin-bottom:4px;}
.video-meta-text{font-size:11px;color:var(--gray-400);}

.step-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-bottom:20px;}
.step-card{background:var(--white);border-radius:12px;padding:17px;border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);transition:box-shadow .2s;}
.step-card:hover{box-shadow:var(--shadow);}
.step-num{width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:white;margin-bottom:9px;}
.step-title{font-size:13px;font-weight:700;color:var(--gray-800);margin-bottom:5px;}
.step-body-text{font-size:12.5px;color:var(--gray-600);line-height:1.65;}

/* Breathing */
.breathing-widget{background:var(--teal-600);border-radius:16px;padding:28px;text-align:center;color:white;margin-bottom:20px;}
.breathing-circle-wrap{width:150px;height:150px;margin:0 auto 16px;}
.breathing-outer{width:150px;height:150px;border-radius:50%;border:3px solid rgba(255,255,255,.25);display:flex;align-items:center;justify-content:center;position:relative;}
.breathing-ring{position:absolute;inset:0;border-radius:50%;border:3px solid rgba(255,255,255,.6);transform:scale(.6);}
.breathing-inner{width:96px;height:96px;border-radius:50%;background:rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;}
.breathing-phase{font-size:20px;font-weight:700;margin-bottom:2px;}
.breathing-count{font-size:42px;font-weight:700;margin-bottom:16px;}
.breathing-label{font-size:13px;opacity:.8;margin-bottom:5px;}
.breath-start-btn{background:white;color:var(--teal-600);border:none;padding:10px 24px;border-radius:50px;font-size:13px;font-weight:700;cursor:pointer;transition:all .15s;}
.breath-start-btn:hover{transform:scale(1.04);}
.breath-types{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:14px;}
.breath-type{padding:9px;background:rgba(255,255,255,.1);border-radius:9px;cursor:pointer;border:1px solid transparent;transition:all .15s;}
.breath-type:hover,.breath-type.active{background:rgba(255,255,255,.2);border-color:rgba(255,255,255,.35);}
.breath-type-name{font-size:11.5px;font-weight:700;}
.breath-type-desc{font-size:10px;opacity:.7;margin-top:2px;}

/* Journal */
.journal-card{background:var(--white);border-radius:12px;padding:20px;border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);margin-bottom:16px;}
.journal-prompts{display:grid;grid-template-columns:repeat(2,1fr);gap:7px;margin-bottom:13px;}
.journal-prompt{padding:9px 13px;background:var(--blue-50);border:1px solid var(--blue-100);border-radius:8px;cursor:pointer;font-size:12.5px;color:var(--blue-600);font-weight:500;transition:all .15s;text-align:left;}
.journal-prompt:hover{background:var(--blue-100);border-color:var(--blue-400);}
.journal-textarea{width:100%;min-height:150px;border:1px solid var(--gray-200);border-radius:9px;padding:13px;font-size:13.5px;color:var(--gray-800);outline:none;resize:vertical;line-height:1.7;transition:border-color .15s;}
.journal-textarea:focus{border-color:var(--blue-400);}
.journal-entry-item{padding:13px 15px;background:var(--gray-50);border-radius:9px;border:1px solid var(--gray-100);margin-bottom:8px;}
.journal-entry-date{font-size:10.5px;color:var(--gray-400);margin-bottom:4px;}
.journal-entry-text{font-size:13px;color:var(--gray-700);line-height:1.6;}

/* Wellness activities (replaces today's plan) */
.wellness-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:0;}
.wellness-activity{
  background:var(--white);border-radius:12px;padding:16px;
  border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);
  text-align:center;transition:box-shadow .2s,transform .2s;
}
.wellness-activity:hover{box-shadow:var(--shadow);transform:translateY(-2px);}
.wa-icon{width:46px;height:46px;border-radius:50%;margin:0 auto 10px;display:flex;align-items:center;justify-content:center;font-size:22px;}
.wa-title{font-size:13px;font-weight:700;color:var(--gray-800);margin-bottom:4px;}
.wa-desc{font-size:11.5px;color:var(--gray-500);line-height:1.5;margin-bottom:10px;}
.wa-btn{width:100%;padding:7px;border-radius:8px;font-size:12px;font-weight:600;border:none;cursor:pointer;transition:all .15s;}
.wa-btn.pending{background:var(--blue-50);color:var(--blue-600);}
.wa-btn.pending:hover{background:var(--blue-600);color:white;}
.wa-btn.done{background:var(--green-100);color:var(--green-600);}

/* ===========================
   FIND A DOCTOR PAGE
=========================== */
.filter-bar{display:flex;gap:7px;flex-wrap:wrap;margin-bottom:16px;}
.filter-chip{padding:6px 13px;border-radius:50px;font-size:12.5px;font-weight:500;border:1px solid var(--gray-200);background:white;cursor:pointer;transition:all .12s;color:var(--gray-600);}
.filter-chip.active,.filter-chip:hover{border-color:var(--blue-600);background:var(--blue-50);color:var(--blue-600);}

.doctor-card-new{
  background:var(--white);border-radius:12px;padding:18px;
  border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);
  display:flex;gap:15px;margin-bottom:10px;transition:box-shadow .2s;
}
.doctor-card-new:hover{box-shadow:var(--shadow);}
.doc-avatar{
  width:52px;height:52px;border-radius:12px;
  display:flex;align-items:center;justify-content:center;
  color:white;font-size:17px;font-weight:700;flex-shrink:0;
  object-fit:cover;
}
.doc-info{flex:1;}
.doc-name{font-size:14.5px;font-weight:700;color:var(--gray-900);margin-bottom:2px;}
.doc-spec{font-size:12px;color:var(--gray-400);margin-bottom:6px;}
.doc-tags{display:flex;gap:5px;flex-wrap:wrap;margin-bottom:8px;}
.doc-tag{font-size:10px;font-weight:600;padding:2px 8px;border-radius:20px;background:var(--blue-50);color:var(--blue-600);}
.doc-rating-row{display:flex;align-items:center;gap:12px;}
.star-rating{display:flex;align-items:center;gap:2px;}
.star-rating svg{width:13px;height:13px;}
.star-filled{color:#f59e0b;}
.star-empty{color:var(--gray-200);}
.rating-val{font-size:12px;font-weight:600;color:var(--gray-700);margin-left:3px;}
.rating-count{font-size:11px;color:var(--gray-400);}
.doc-right{display:flex;flex-direction:column;align-items:flex-end;gap:7px;flex-shrink:0;min-width:110px;}
.doc-rate{font-size:14px;font-weight:700;color:var(--gray-900);}
.avail-pill{font-size:11px;font-weight:600;display:flex;align-items:center;gap:4px;}
.avail-pill.avail{color:var(--green-600);}
.avail-pill.soon{color:var(--amber-600);}
.avail-dot{width:6px;height:6px;border-radius:50%;background:currentColor;}
.book-btn{padding:7px 16px;background:var(--blue-600);color:white;border:none;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;transition:background .15s;}
.book-btn:hover{background:#1d4ed8;}

.search-wrap{position:relative;}
.search-wrap svg{position:absolute;left:10px;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--gray-400);}
.search-input{padding:7px 12px 7px 32px;border:1px solid var(--gray-200);border-radius:8px;font-size:13px;background:white;outline:none;width:220px;transition:border-color .15s;}
.search-input:focus{border-color:var(--blue-400);}

/* Payment */
.slot-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:7px;margin-bottom:16px;}
.slot-btn{padding:8px 5px;border:1px solid var(--gray-200);background:white;border-radius:7px;font-size:12px;font-weight:500;color:var(--gray-800);cursor:pointer;text-align:center;transition:all .15s;}
.slot-btn:hover,.slot-btn.selected{border-color:var(--blue-600);background:var(--blue-50);color:var(--blue-600);font-weight:600;}
.slot-btn.unavail{opacity:.4;cursor:not-allowed;background:var(--gray-50);}
.order-summary{background:var(--blue-50);border-radius:10px;padding:13px;margin-bottom:16px;border:1px solid var(--blue-100);}
.summary-row{display:flex;justify-content:space-between;font-size:13px;color:var(--gray-600);padding:3px 0;}
.summary-row.total{font-weight:700;color:var(--gray-900);font-size:14px;border-top:1px solid var(--gray-200);margin-top:6px;padding-top:9px;}
.pay-method{border:1px solid var(--gray-200);border-radius:10px;padding:12px 14px;cursor:pointer;margin-bottom:9px;display:flex;align-items:center;gap:11px;transition:all .15s;}
.pay-method:hover,.pay-method.selected{border-color:var(--blue-600);background:var(--blue-50);}
.pay-method-icon{width:40px;height:40px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.pay-method-name{font-size:13px;font-weight:600;color:var(--gray-900);}
.pay-method-desc{font-size:11.5px;color:var(--gray-400);}
.selected-check{margin-left:auto;width:19px;height:19px;border-radius:50%;background:var(--blue-600);display:none;align-items:center;justify-content:center;}
.pay-method.selected .selected-check{display:flex;}
.selected-check svg{width:11px;height:11px;}
.pay-sub-form{background:var(--gray-50);border-radius:9px;padding:14px;margin-top:10px;display:none;}
.pay-sub-form.visible{display:block;}

/* ===========================
   APPOINTMENTS & HISTORY PAGE
=========================== */
.upcoming-appt-card{
  background:var(--white);border-radius:12px;padding:16px 18px;
  border:1px solid var(--gray-100);border-left:4px solid var(--blue-500);
  box-shadow:var(--shadow-sm);margin-bottom:10px;
  display:flex;align-items:center;gap:14px;transition:box-shadow .2s;
}
.upcoming-appt-card:hover{box-shadow:var(--shadow);}
.appt-date-box{
  width:48px;height:52px;background:var(--blue-50);border-radius:10px;
  display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0;
  border:1px solid var(--blue-100);
}
.appt-date-month{font-size:9px;font-weight:700;text-transform:uppercase;color:var(--blue-600);letter-spacing:.5px;}
.appt-date-day{font-size:20px;font-weight:700;color:var(--blue-600);line-height:1;}
.appt-info{flex:1;}
.appt-doctor{font-size:13.5px;font-weight:700;color:var(--gray-900);margin-bottom:2px;}
.appt-type{font-size:12px;color:var(--gray-500);margin-bottom:5px;}
.appt-meta{display:flex;align-items:center;gap:10px;font-size:11.5px;color:var(--gray-400);}
.appt-meta svg{width:13px;height:13px;}
.appt-avatar{width:52px;height:52px;border-radius:12px;object-fit:cover;flex-shrink:0;margin-right:12px;}
.appt-actions{display:flex;gap:7px;flex-shrink:0;}

.history-entry{
  background:var(--white);border-radius:12px;padding:16px 18px;
  border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);margin-bottom:8px;
  display:flex;gap:14px;transition:box-shadow .15s;
}
.history-entry:hover{box-shadow:var(--shadow);}
.history-badge-col{display:flex;flex-direction:column;align-items:center;gap:4px;width:36px;flex-shrink:0;}
.history-dot{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;border:2px solid;}
.history-dot.completed{border-color:var(--green-600);background:var(--green-100);color:var(--green-600);}
.history-dot.cancelled{border-color:var(--red-600);background:var(--red-100);color:var(--red-600);}
.history-line{width:2px;flex:1;background:var(--gray-100);}
.history-info{flex:1;}
.history-date{font-size:11px;color:var(--gray-400);margin-bottom:3px;}
.history-doc{font-size:13px;font-weight:700;color:var(--gray-800);margin-bottom:2px;}
.history-type{font-size:12px;color:var(--blue-600);font-weight:500;margin-bottom:5px;}
.history-notes{font-size:12px;color:var(--gray-600);line-height:1.5;}

.rx-card{
  background:var(--white);border-radius:12px;padding:16px 18px;
  border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);
  display:flex;align-items:center;gap:14px;margin-bottom:8px;
}
.rx-icon{width:40px;height:40px;background:var(--purple-100);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--purple-600);flex-shrink:0;}
.rx-info{flex:1;}
.rx-name{font-size:13.5px;font-weight:700;color:var(--gray-900);}
.rx-detail{font-size:12px;color:var(--gray-500);margin-top:2px;}
.rx-doctor{font-size:11.5px;color:var(--gray-400);margin-top:3px;}

/* ===========================
   MESSAGES PAGE
=========================== */
.msg-layout{display:grid;grid-template-columns:260px 1fr;background:var(--white);border-radius:12px;border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);overflow:hidden;height:calc(100vh - 48px);min-height:500px;}
.chatbot-panel{display:flex;flex-direction:column;height:100%;min-height:0;}
.chatbot-header{display:flex;align-items:center;gap:12px;padding:18px;border-bottom:1px solid var(--gray-100);}
.chatbot-avatar{width:48px;height:48px;border-radius:16px;overflow:hidden;flex-shrink:0;background:var(--blue-50);display:flex;align-items:center;justify-content:center;}
.chatbot-avatar img{width:100%;height:100%;object-fit:cover;display:block;}
.chatbot-title{font-size:15px;font-weight:700;color:var(--gray-900);}
.chatbot-status{font-size:12px;color:var(--green-600);}
.chatbot-body{flex:1;min-height:0;overflow-y:auto;padding:18px;display:flex;flex-direction:column;gap:12px;background:var(--gray-50);overscroll-behavior:contain;}
.chatbot-bubble{max-width:78%;padding:12px 14px;border-radius:18px;font-size:14px;line-height:1.6;word-break:break-word;overflow-wrap:anywhere;box-shadow:var(--shadow-sm);}
.chatbot-bubble.assistant{background:white;color:var(--gray-800);border-radius:18px 18px 18px 4px;}
.chatbot-bubble.user{background:var(--blue-600);color:white;margin-left:auto;border-radius:18px 18px 4px 18px;}
.chatbot-meta{font-size:10px;color:var(--gray-400);margin-top:4px;}
.chatbot-input-area{padding:12px 16px;border-top:1px solid var(--gray-100);display:flex;align-items:center;gap:9px;background:white;}
.chatbot-widget{position:fixed;bottom:16px;right:16px;display:flex;flex-direction:column;align-items:flex-end;gap:8px;z-index:9999;}
.chatbot-toggle-button{width:126px;height:126px;border-radius:50%;background:transparent;border:none;box-shadow:none;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:transform .18s ease;overflow:hidden;padding:0;}
.chatbot-toggle-button img{width:100%;height:100%;object-fit:contain;display:block;}
.chatbot-toggle-button:hover{transform:scale(1.05);}
.chatbot-window{width:320px;max-width:calc(100vw - 24px);background:white;border-radius:20px;box-shadow:0 16px 50px rgba(15,23,42,.18);overflow:hidden;display:none;flex-direction:column;animation:chatbotFade .2s ease;}
.chatbot-window.open{display:flex;}
.chatbot-window-header{display:flex;align-items:center;justify-content:space-between;padding:14px 14px 12px;border-bottom:1px solid var(--gray-100);cursor:grab;user-select:none;}
.chatbot-window-header.grabbing{cursor:grabbing;}
.chatbot-window-title{display:flex;align-items:center;gap:10px;}
.chatbot-window-title .chatbot-avatar{width:36px;height:36px;border-radius:12px;overflow:hidden;background:var(--blue-50);display:flex;align-items:center;justify-content:center;}
.chatbot-window-title .chatbot-avatar img{width:100%;height:100%;object-fit:cover;display:block;}
.chatbot-window-body{height:280px;min-height:180px;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:10px;background:var(--gray-50);overscroll-behavior:contain;}
.chatbot-window-footer{padding:10px 12px;border-top:1px solid var(--gray-100);display:flex;align-items:center;gap:8px;background:white;}
.chatbot-window-footer .msg-input{flex:1;}
.chatbot-close-btn{width:32px;height:32px;border-radius:12px;border:none;background:var(--gray-100);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--gray-600);transition:background .15s;}
.chatbot-close-btn:hover{background:var(--gray-200);}
@keyframes chatbotFade{from{opacity:0;transform:translateY(8px) scale(.97);}to{opacity:1;transform:translateY(0) scale(1);}}
@media(max-width:520px){.chatbot-widget{bottom:12px;right:12px;}.chatbot-window{width:100%;max-width:100vw;border-radius:16px;}}
.chatbot-banner{background:var(--white);border-radius:12px;border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);padding:18px;display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:18px;}
.chatbot-banner-row{display:flex;align-items:center;gap:14px;}
.chatbot-banner-icon{width:60px;height:60px;border-radius:18px;background:var(--blue-50);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;}
.chatbot-banner-icon img{width:100%;height:100%;object-fit:cover;display:block;}
.msg-sidebar{border-right:1px solid var(--gray-100);display:flex;flex-direction:column;}
.msg-sidebar-hdr{padding:15px 16px;border-bottom:1px solid var(--gray-100);}
.msg-sidebar-title{font-size:14px;font-weight:700;color:var(--gray-900);margin-bottom:9px;}
.msg-list{flex:1;overflow-y:auto;}
.msg-thread{padding:11px 16px;cursor:pointer;border-bottom:1px solid var(--gray-50);display:flex;align-items:center;gap:10px;transition:background .12s;}
.msg-thread:hover{background:var(--gray-50);}
.msg-thread.active-thread{background:var(--blue-50);}
.msg-thread-avatar{width:40px;height:40px;border-radius:50%;background:var(--blue-600);display:flex;align-items:center;justify-content:center;color:white;font-size:13px;font-weight:700;flex-shrink:0;position:relative;overflow:hidden;}
.msg-thread-avatar img{width:100%;height:100%;object-fit:cover;display:block;}
.msg-header-avatar{width:36px;height:36px;border-radius:50%;overflow:hidden;flex-shrink:0;position:relative;display:flex;align-items:center;justify-content:center;background:var(--blue-600);}
.msg-header-avatar img{width:100%;height:100%;object-fit:cover;display:block;}
.msg-bubble-avatar{width:30px;height:30px;border-radius:50%;background:var(--blue-600);display:flex;align-items:center;justify-content:center;color:white;font-size:11px;font-weight:700;flex-shrink:0;overflow:hidden;}
.msg-bubble-avatar img{width:100%;height:100%;object-fit:cover;display:block;}
.online-dot{position:absolute;bottom:1px;right:1px;width:9px;height:9px;background:var(--green-600);border-radius:50%;border:2px solid white;}
.msg-thread-info{flex:1;min-width:0;}
.msg-thread-name{font-size:13px;font-weight:600;color:var(--gray-900);}
.msg-thread-preview{font-size:11.5px;color:var(--gray-400);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.msg-thread-meta{display:flex;flex-direction:column;align-items:flex-end;gap:4px;flex-shrink:0;}
.msg-thread-time{font-size:10px;color:var(--gray-400);}
.msg-unread-badge{background:var(--blue-600);color:white;font-size:10px;font-weight:700;width:17px;height:17px;border-radius:50%;display:flex;align-items:center;justify-content:center;}
.msg-main{display:flex;flex-direction:column;height:100%;min-height:0;overflow:hidden;}
.msg-header{padding:13px 18px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;gap:12px;}
.msg-header-name{font-size:14px;font-weight:700;color:var(--gray-900);}
.msg-header-status{font-size:11px;color:var(--green-600);display:flex;align-items:center;gap:4px;margin-top:2px;}
.msg-header-actions{margin-left:auto;display:flex;gap:7px;}
.icon-btn{width:34px;height:34px;border-radius:8px;background:var(--gray-100);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--gray-600);transition:all .12s;}
.icon-btn:hover{background:var(--blue-50);color:var(--blue-600);}
.icon-btn svg{width:16px;height:16px;}
.msg-body{flex:1;min-height:0;overflow-y:auto;padding:18px;display:flex;flex-direction:column;gap:12px;background:var(--gray-50);overscroll-behavior:contain;}
.msg-bubble-wrap{display:flex;gap:8px;align-items:flex-start;width:100%;}
.msg-bubble-wrap.mine{flex-direction:row-reverse;justify-content:flex-end;}
.msg-bubble-wrap.mine > div{display:flex;flex-direction:column;align-items:flex-end;flex:0 0 auto;max-width:62%;width:auto;min-width:90px;margin-left:auto;text-align:right;}
.msg-bubble-avatar{width:30px;height:30px;border-radius:50%;background:var(--blue-600);display:flex;align-items:center;justify-content:center;color:white;font-size:11px;font-weight:700;flex-shrink:0;}
.msg-bubble{display:inline-block;max-width:62%;width:auto;padding:10px 13px;border-radius:14px;font-size:13px;line-height:1.55;white-space:normal;word-break:break-word;overflow-wrap:anywhere;}
.msg-bubble.theirs{background:white;color:var(--gray-800);border-radius:4px 14px 14px 14px;box-shadow:var(--shadow-sm);margin-right:auto;}
.msg-bubble.mine{background:var(--blue-600);color:white;border-radius:14px 4px 14px 14px;margin-left:auto;}
.msg-time-text{font-size:10px;color:var(--gray-400);margin-top:3px;}
.msg-time-text.mine-time{text-align:right;}
.msg-input-area{padding:12px 16px;border-top:1px solid var(--gray-100);display:flex;align-items:center;gap:9px;background:white;flex-shrink:0;}
.msg-input{flex:1;border:1px solid var(--gray-200);border-radius:22px;padding:9px 14px;font-size:13px;color:var(--gray-800);outline:none;transition:border-color .15s;}
.msg-input:focus{border-color:var(--blue-400);}
.msg-send-btn{width:38px;height:38px;background:var(--blue-600);border:none;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;color:white;transition:transform .15s,background .12s;flex-shrink:0;}
.msg-send-btn:hover{background:#1d4ed8;transform:scale(1.08);}
.msg-send-btn svg{width:14px;height:14px;}
.msg-empty{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;color:var(--gray-400);gap:10px;}
.msg-empty svg{width:28px;height:28px;}

/* Triage modal */
.progress-bar-wrap{height:4px;background:var(--gray-100);border-radius:2px;margin-bottom:20px;overflow:hidden;}
.progress-bar-fill{height:100%;background:var(--blue-600);border-radius:2px;transition:width .4s ease;}
.question-text{font-size:15px;font-weight:600;color:var(--gray-900);margin-bottom:4px;line-height:1.5;}
.question-hint{font-size:11.5px;color:var(--gray-400);margin-bottom:16px;}
.answer-options{display:flex;flex-direction:column;gap:7px;}
.answer-btn{padding:12px 14px;border:1px solid var(--gray-200);background:white;border-radius:9px;text-align:left;cursor:pointer;transition:all .15s;font-size:13px;color:var(--gray-800);display:flex;align-items:center;gap:11px;}
.answer-btn:hover{border-color:var(--blue-400);background:var(--blue-50);color:var(--blue-600);transform:translateX(3px);}
.answer-btn.selected{border-color:var(--blue-600);background:var(--blue-50);color:var(--blue-600);font-weight:600;}
.answer-score{width:24px;height:24px;border-radius:50%;background:var(--gray-100);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0;}
.answer-btn.selected .answer-score{background:var(--blue-600);color:white;}
.result-card{background:white;border-radius:14px;padding:22px;text-align:center;}
.result-icon-wrap{width:60px;height:60px;border-radius:50%;margin:0 auto 10px;display:flex;align-items:center;justify-content:center;}
.result-level-name{font-size:22px;font-weight:700;margin-bottom:7px;}
.result-desc{font-size:13px;color:var(--gray-600);max-width:310px;margin:0 auto 18px;line-height:1.65;}
.result-steps-box{background:var(--gray-50);border-radius:9px;padding:13px;text-align:left;margin-bottom:16px;}
.result-step{font-size:12.5px;color:var(--gray-800);padding:5px 0;border-bottom:1px solid var(--gray-200);display:flex;align-items:center;gap:7px;}
.result-step:last-child{border-bottom:none;}
.result-step svg{width:13px;height:13px;flex-shrink:0;color:var(--blue-600);}
.result-actions{display:flex;gap:9px;justify-content:center;flex-wrap:wrap;}
.result-action-btn{padding:9px 16px;border-radius:50px;font-size:12.5px;font-weight:600;cursor:pointer;border:1.5px solid;transition:all .15s;}
.result-action-btn:hover{transform:translateY(-1px);}

/* Score display */
.score-display-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-bottom:16px;}
.score-card{background:var(--gray-50);border-radius:10px;padding:14px;text-align:center;border:1px solid var(--gray-100);}
.score-label{font-size:11px;font-weight:600;color:var(--gray-500);text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px;}
.score-value{font-size:24px;font-weight:700;color:var(--blue-600);margin-bottom:4px;}
.score-max{font-size:12px;color:var(--gray-400);}
.score-status{font-size:11px;color:var(--gray-600);margin-top:4px;font-weight:500;}

@keyframes pulse{0%,100%{opacity:1}50%{opacity:.5}}
</style>
</head>
<body>
    @include('components.page-loader')
<div class="app">

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar">
  <div class="logo-wrap">
    <img src="{{ asset('images/gtlogo.png') }}" alt="GentleTalk" class="logo-img" />
    <div class="logo-text">Gentle<span>Talk</span></div>
  </div>

  <div class="patient-card">
    <img src="{{ asset('images/user3.jpeg') }}" alt="User avatar" class="patient-avatar" />
    <div class="patient-card-info">
      <div class="name">Tom Oliver</div>
      <div class="role">Patient Portal</div>
      <div class="status-row">
        <div class="status-dot"></div>
        <span style="font-size:11px;color:var(--green-600);font-weight:500;">Active</span>
        <span style="font-size:11px;color:var(--gray-400);margin-left:4px;">7d streak</span>
      </div>
    </div>
  </div>

  <nav>
    <button class="nav-item active" onclick="showPage('home',this)">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
      Dashboard
    </button>
    <button class="nav-item" onclick="showPage('status',this)">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
      My Status
    </button>
    <button class="nav-item" onclick="showPage('lifestyle',this)">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
      Lifestyle Tips
    </button>
    <button class="nav-item" onclick="showPage('doctors',this)">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      Find a Doctor
    </button>
    <button class="nav-item" onclick="showPage('appointments',this)">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      Appointments
    </button>
    <button class="nav-item" onclick="showPage('messages',this)">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
      Messages
      <span class="nav-badge">2</span>
    </button>
    <button class="nav-item" onclick="toggleChatbotWidget()">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 8c0-1.1.9-2 2-2h12c1.1 0 2 .9 2 2v7c0 1.1-.9 2-2 2H7l-4 4V8z"/></svg>
      Chatbot
    </button>
  </nav>

  <div class="sidebar-bottom">
    <button class="logout-btn" onclick="window.location.href='/logout';">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
      Log Out
    </button>
  </div>
</aside>

<!-- ===== MAIN ===== -->
<main class="main">

<!-- ============ HOME / DASHBOARD ============ -->
<div class="page active" id="page-home">
    <!-- 5. Banner with quote trigger on the right -->
  <div class="home-banner">
    <div class="home-banner-left">
      <div class="home-banner-date">Thursday, May 28, 2026</div>
      <div class="home-banner-title">Good morning, Tom Oliver!</div>
      <div class="home-banner-sub">You're on a 7-day streak. Keep going — you've got this.</div>
    </div>
    <div class="home-banner-right">
      <button class="quote-trigger-btn" onclick="showQuotePopup()">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
        Quote of the Day
      </button>
    </div>
  </div>

  <!-- 1. Daily Check-in — TOP -->
  <div class="checkin-banner">
    <div>
      <div style="font-size:14px;font-weight:700;color:var(--blue-700);margin-bottom:3px;">Daily Mental Health Check-in</div>
      <div style="font-size:12.5px;color:var(--gray-500);">Takes just 2 minutes. Track how you feel and monitor your progress over time.</div>
    </div>
    <button class="btn btn-primary" onclick="openTriage()" style="flex-shrink:0;margin-left:20px;">
      <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="14" height="14"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      Start Check-in
    </button>
  </div>

  <!-- 2. Stats — Current Level, Check-in Streak, This Week -->
  <div class="stat-grid">
    <div class="stat-card">
      <div style="display:flex;align-items:center;gap:7px;margin-bottom:6px;"><div style="width:6px;height:6px;border-radius:50%;background:var(--green-600);"></div><span style="font-size:11px;font-weight:600;color:var(--gray-500);text-transform:uppercase;letter-spacing:.5px;">Current Level</span></div>
      <div style="font-size:16px;font-weight:700;color:var(--green-600);">Minimal</div>
      <div class="label" style="font-size:12px;color:var(--gray-500);margin-top:2px;">PHQ-9 score: 3 / 27</div>
    </div>
    <div class="stat-card">
      <div style="font-size:11px;font-weight:600;color:var(--gray-500);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">Check-in Streak</div>
      <div class="value">7</div>
      <div style="font-size:12px;color:var(--gray-500);margin-top:2px;">days in a row</div>
    </div>
    <div class="stat-card">
      <div style="font-size:11px;font-weight:600;color:var(--gray-500);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">This Week</div>
      <div style="font-size:13px;font-weight:600;color:var(--green-600);display:flex;align-items:center;gap:5px;margin-top:4px;">
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="13" height="13"><polyline points="18 15 12 9 6 15"/></svg>
        Calmer than last week
      </div>
      <div style="font-size:12px;color:var(--gray-500);margin-top:2px;">Anxiety score improved</div>
    </div>
  </div>

  <!-- 3. Mood This Week — full width, emoji-based -->
  <div class="card mood-calendar" style="margin-bottom:18px;">
    <div class="section-hdr">
      <div class="section-title">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        Mood This Week
      </div>
      <button class="link-btn" onclick="openTriage()">Take Check-in</button>
    </div>
    <div class="mood-dots" style="position:relative;">
      <!-- Mon -->
      <div class="mood-day" style="position:relative;">
        <span class="mood-day-label">Mon</span>
        <div class="mood-dot happy" onclick="openMoodPicker(this,'Mon')" title="Happy">😊</div>
      </div>
      <!-- Tue -->
      <div class="mood-day" style="position:relative;">
        <span class="mood-day-label">Tue</span>
        <div class="mood-dot okay" onclick="openMoodPicker(this,'Tue')" title="Okay">😐</div>
      </div>
      <!-- Wed -->
      <div class="mood-day" style="position:relative;">
        <span class="mood-day-label">Wed</span>
        <div class="mood-dot sad" onclick="openMoodPicker(this,'Wed')" title="Sad">😔</div>
      </div>
      <!-- Thu -->
      <div class="mood-day" style="position:relative;">
        <span class="mood-day-label">Thu</span>
        <div class="mood-dot happy today" onclick="openMoodPicker(this,'Thu')" title="Happy">😊</div>
      </div>
      <!-- Fri -->
      <div class="mood-day" style="position:relative;">
        <span class="mood-day-label">Fri</span>
        <div class="mood-dot empty" onclick="openMoodPicker(this,'Fri')" title="Log mood">➕</div>
      </div>
      <!-- Sat -->
      <div class="mood-day" style="position:relative;">
        <span class="mood-day-label">Sat</span>
        <div class="mood-dot empty" onclick="openMoodPicker(this,'Sat')" title="Log mood">➕</div>
      </div>
      <!-- Sun -->
      <div class="mood-day" style="position:relative;">
        <span class="mood-day-label">Sun</span>
        <div class="mood-dot empty" onclick="openMoodPicker(this,'Sun')" title="Log mood">➕</div>
      </div>
    </div>


    
    <!-- Floating emoji picker -->
    <div id="mood-picker-popup" class="mood-emoji-picker">
      <div style="font-size:10px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;text-align:center;" id="mood-picker-day-label">Pick mood</div>
      <div class="mood-picker-row">
        <div style="text-align:center;">
          <button class="mood-pick-btn" onclick="setMood('happy','😊','Mon')">😊</button>
          <div class="mood-pick-label">Happy</div>
        </div>
        <div style="text-align:center;">
          <button class="mood-pick-btn" onclick="setMood('okay','😐','Mon','okay')">😐</button>
          <div class="mood-pick-label">Okay</div>
        </div>
        <div style="text-align:center;">
          <button class="mood-pick-btn" onclick="setMood('sad','😔','Mon','low')">😔</button>
          <div class="mood-pick-label">Low</div>
        </div>
        <div style="text-align:center;">
          <button class="mood-pick-btn" onclick="setMood('anxious','😰','Mon','anxious')">😰</button>
          <div class="mood-pick-label">Anxious</div>
        </div>
        <div style="text-align:center;">
          <button class="mood-pick-btn" onclick="setMood('happy','🤩','Mon','none')">🤩</button>
          <div class="mood-pick-label">Great</div>
        </div>
        <div style="text-align:center;">
          <button class="mood-pick-btn" onclick="setMood('sad','😤','Mon','stressed')">😤</button>
          <div class="mood-pick-label">Stressed</div>
        </div>
      </div>
    </div>

    <div id="mood-feedback-modal" class="mood-feedback-modal" aria-live="polite" role="status">
      <div class="mood-feedback-card">
        <img id="mood-feedback-image" class="mood-feedback-image" src="{{ asset('images/dashOne.jpeg') }}" alt="Mood support illustration" />
        <div id="mood-feedback-title" class="mood-feedback-title">You’re doing okay</div>
        <div id="mood-feedback-message" class="mood-feedback-message">Be gentle with yourself today.</div>
      </div>
    </div>

    
  </div>

  <!-- 4. Crisis Hotlines — horizontal 4-column -->
  <div class="crisis-card">
    <div class="crisis-header">
      <div class="crisis-icon">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="18" height="18"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 8.77 19.79 19.79 0 01.22 2.18 2 2 0 012.18 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 7.91a16 16 0 006.08 6.08l1.08-.65a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
      </div>
      <div>
        <div class="crisis-title">Crisis Hotlines</div>
        <div class="crisis-sub">Available 24/7 — free to call</div>
      </div>
      <div style="margin-left:auto;display:flex;align-items:center;gap:4px;"><div style="width:6px;height:6px;border-radius:50%;background:var(--red-600);animation:pulse 1.5s infinite;"></div><span style="font-size:10.5px;font-weight:600;color:var(--red-600);">LIVE</span></div>
    </div>
    <!-- 4 columns horizontal -->
    <div class="crisis-grid">
      <div class="crisis-item"><div class="crisis-item-name">NCMH Crisis Hotline</div><div class="crisis-num">1553</div><div class="crisis-avail">24/7 · Free · National</div></div>
      <div class="crisis-item"><div class="crisis-item-name">DOH Health Helpline</div><div class="crisis-num">1555</div><div class="crisis-avail">24/7 · Mental health</div></div>
      <div class="crisis-item"><div class="crisis-item-name">In Touch Community</div><div class="crisis-num">0917-800-1123</div><div class="crisis-avail">Mon–Fri, 8am–5pm</div></div>
      <div class="crisis-item"><div class="crisis-item-name">Hopeline Philippines</div><div class="crisis-num">8804-HOPE</div><div class="crisis-avail">24/7 · Crisis support</div></div>
    </div>
  </div>

<div class="chatbot-banner">
    <div class="chatbot-banner-row">
      <div class="chatbot-banner-icon"><img src="{{ asset('images/chatbotLogo.png') }}" alt="Chatbot logo" /></div>
      <div>
        <div class="section-title" style="margin-bottom:6px;">Talk to your Gentle Talk Companion</div>
        <div style="font-size:13px;color:var(--gray-500);max-width:520px;">Chat anytime with an empathetic support companion, get gentle mental wellness tips, and share how you're feeling in a safe space.</div>
      </div>
    </div>
    <button class="btn btn-primary" onclick="openChatbot()">Start a Conversation</button>
  </div>

</div>

<!-- Quote of the Day floating popup -->
<div class="quote-popup" id="quote-popup">
  <button class="quote-popup-close" onclick="hideQuotePopup()">✕</button>
  <div class="quote-popup-label">✨ Quote of the Day</div>
  <div class="quote-popup-text">"You don't have to control your thoughts. You just have to stop letting them control you."</div>
  <div class="quote-popup-author">— Dan Millman</div>
</div>

<!-- ============ STATUS PAGE ============ -->
<div class="page" id="page-status">
  <div class="page-header">
    <h1>My Status</h1>
    <p>Track your mental health assessment scores and history.</p>
  </div>

  <div class="today-assess-card">
    <span class="today-badge">TODAY</span>
      <div style="font-size:13px;font-weight:600;color:var(--blue-600);margin-bottom:9px;display:flex;align-items:center;gap:6px;">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="14" height="14"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      Today's Assessment — <span id="today-assess-date">May 28, 2026</span>
    </div>
      <div style="display:flex;flex-direction:column;gap:7px;margin-bottom:10px;">
      <div class="score-row"><div class="score-label">PHQ-9</div><div class="score-track"><div id="phq-fill-today" class="score-fill phq" style="width:11%"></div></div><div id="phq-val-today" class="score-val">3/27</div></div>
      <div class="score-row"><div class="score-label">GAD-7</div><div class="score-track"><div id="gad-fill-today" class="score-fill gad" style="width:24%"></div></div><div id="gad-val-today" class="score-val">5/21</div></div>
    </div>
    <div id="today-assess-status" style="font-size:12px;color:var(--green-600);font-weight:600;display:flex;align-items:center;gap:5px;">
      <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="13" height="13"><polyline points="20 6 9 17 4 12"/></svg>
      Completed · Minimal level · You're doing great!
    </div>
  </div>

  <div class="card" style="padding:20px 22px;margin-bottom:14px;">
    <div class="section-hdr" style="margin-bottom:16px;">
      <div class="section-title">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
        Your Wellness Level
      </div>
      <button class="btn btn-primary btn-sm" onclick="openTriage()">
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="12" height="12"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>
        Retake Assessment
      </button>
    </div>
    <div class="triage-levels-row">
      <div id="triage-minimal" class="triage-level l-minimal active-level">
        <div class="triage-level-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="18" height="18"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg></div>
        <div class="triage-level-name">Minimal</div><div class="triage-level-score">PHQ 0–4</div>
      </div>
      <div id="triage-mild" class="triage-level l-mild">
        <div class="triage-level-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="18" height="18"><circle cx="12" cy="12" r="10"/><line x1="8" y1="15" x2="16" y2="15"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg></div>
        <div class="triage-level-name">Mild</div><div class="triage-level-score">PHQ 5–9</div>
      </div>
      <div id="triage-moderate" class="triage-level l-moderate">
        <div class="triage-level-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="18" height="18"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
        <div class="triage-level-name">Moderate</div><div class="triage-level-score">PHQ 10–14</div>
      </div>
      <div id="triage-severe" class="triage-level l-severe">
        <div class="triage-level-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="18" height="18"><polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
        <div class="triage-level-name">Severe</div><div class="triage-level-score">PHQ 15+</div>
      </div>
    </div>
    <div id="wellness-note" class="info-box green" style="margin-bottom:16px;">
      <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
      <div><strong>You're at Minimal level.</strong> You're generally coping well. Keep up your daily check-ins and lifestyle habits.</div>
    </div>
    <div class="score-bars">
      <div class="score-row"><div class="score-label">PHQ-9</div><div class="score-track"><div id="phq-fill-wellness" class="score-fill phq" style="width:0%" data-target="11%"></div></div><div id="phq-val-wellness" class="score-val">3 / 27</div></div>
      <div class="score-row"><div class="score-label">GAD-7</div><div class="score-track"><div id="gad-fill-wellness" class="score-fill gad" style="width:0%" data-target="24%"></div></div><div id="gad-val-wellness" class="score-val">5 / 21</div></div>
    </div>
  </div>

  <div class="card" style="padding:20px 22px;margin-bottom:14px;">
    <div class="section-hdr" style="margin-bottom:16px;">
      <div class="section-title">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        Assessment History
      </div>
      <span style="font-size:12px;color:var(--gray-400);">Last 5 check-ins</span>
    </div>
    <div id="assessment-history" style="display:flex;flex-direction:column;">
      <div class="assessment-entry">
        <div class="assess-dot minimal">M</div>
        <div class="assess-body">
          <div class="assess-date">May 28, 2026 · Today</div>
          <div class="assess-level-row"><div class="assess-level" style="color:var(--green-600);">Minimal</div><div class="assess-scores"><span class="assess-score-badge" style="background:var(--green-100);color:#166534;">PHQ 3</span><span class="assess-score-badge" style="background:var(--amber-100);color:#78350f;">GAD 5</span></div></div>
          <div class="assess-note">Feeling generally well. Sleep improved, stress manageable.</div>
        </div>
      </div>
      <div class="assessment-entry">
        <div class="assess-dot minimal">M</div>
        <div class="assess-body">
          <div class="assess-date">May 22, 2026</div>
          <div class="assess-level-row"><div class="assess-level" style="color:var(--green-600);">Minimal</div><div class="assess-scores"><span class="assess-score-badge" style="background:var(--green-100);color:#166534;">PHQ 4</span><span class="assess-score-badge" style="background:var(--amber-100);color:#78350f;">GAD 6</span></div></div>
          <div class="assess-note">Overall stable. Some work stress noted but manageable.</div>
        </div>
      </div>
      <div class="assessment-entry">
        <div class="assess-dot mild">m</div>
        <div class="assess-body">
          <div class="assess-date">May 15, 2026</div>
          <div class="assess-level-row"><div class="assess-level" style="color:var(--amber-600);">Mild</div><div class="assess-scores"><span class="assess-score-badge" style="background:var(--amber-100);color:#78350f;">PHQ 6</span><span class="assess-score-badge" style="background:var(--amber-100);color:#78350f;">GAD 8</span></div></div>
          <div class="assess-note">Elevated anxiety due to upcoming deadlines. Recommended breathing exercises.</div>
        </div>
      </div>
      <div class="assessment-entry">
        <div class="assess-dot moderate">!</div>
        <div class="assess-body">
          <div class="assess-date">May 1, 2026</div>
          <div class="assess-level-row"><div class="assess-level" style="color:var(--orange-600);">Moderate</div><div class="assess-scores"><span class="assess-score-badge" style="background:var(--orange-100);color:#7c2d12;">PHQ 11</span><span class="assess-score-badge" style="background:var(--orange-100);color:#7c2d12;">GAD 12</span></div></div>
          <div class="assess-note">High stress period — started session with Dr. Ana Reyes.</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ============ LIFESTYLE PAGE ============ -->
<div class="page" id="page-lifestyle">
  <div id="lifestyle-main">
    <div class="page-header">
      <h1>Lifestyle Tips</h1>
      <p>Personalized wellness activities based on your current level.</p>
    </div>
    <div class="info-box blue">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <div>Based on your <strong>Minimal–Mild</strong> level, here are personalized lifestyle boosts to keep you thriving.</div>
    </div>

    <!-- Cards — no top accent line -->
    <div class="lifestyle-grid">
      <div class="lifestyle-card" onclick="openLifestyleSub('sports')">
        <div class="lifestyle-icon" style="background:var(--green-100);color:var(--green-600);">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="19" height="19"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        <div class="lifestyle-label">Sports &amp; Activity</div>
        <div class="lifestyle-desc">Light exercise boosts serotonin. Try walking, yoga, or swimming.</div>
        <div class="lifestyle-cta">Explore activities <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
      </div>
      <div class="lifestyle-card" onclick="openLifestyleSub('sleep')">
        <div class="lifestyle-icon" style="background:var(--blue-50);color:var(--blue-600);">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="19" height="19"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
        </div>
        <div class="lifestyle-label">Sleep Hygiene</div>
        <div class="lifestyle-desc">Consistent sleep reduces anxiety. Tips para makatulog nang maayos.</div>
        <div class="lifestyle-cta">Read guide <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
      </div>
      <div class="lifestyle-card" onclick="openLifestyleSub('breathing')">
        <div class="lifestyle-icon" style="background:var(--teal-100);color:var(--teal-600);">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="19" height="19"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        </div>
        <div class="lifestyle-label">Breathing Exercises</div>
        <div class="lifestyle-desc">4-7-8 breathing, box breathing — panlunas sa stress in 5 minutes.</div>
        <div class="lifestyle-cta">Try now <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
      </div>
      <div class="lifestyle-card" onclick="openLifestyleSub('journal')">
        <div class="lifestyle-icon" style="background:var(--amber-100);color:var(--amber-600);">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="19" height="19"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        </div>
        <div class="lifestyle-label">Journaling</div>
        <div class="lifestyle-desc">Private, never shared. Write freely — isulat mo lahat ng nasa isip mo.</div>
        <div class="lifestyle-cta">Open journal <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
      </div>
    </div>

    <!-- Wellness Activities (replaces Today's Plan) -->
    <div class="section-hdr">
      <div class="section-title">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        This Week's Wellness Activities
      </div>
      <span style="font-size:11.5px;color:var(--gray-400);">Tap to mark complete</span>
    </div>
    <div class="wellness-grid">
      <div class="wellness-activity">
        <div class="wa-icon" style="background:#dcfce7;">🧘</div>
        <div class="wa-title">5-Min Mindfulness</div>
        <div class="wa-desc">Sit quietly and focus on your breath. Palamigin ang isip bago mag-araw.</div>
        <button class="wa-btn pending" onclick="markWellnessDone(this)">Mark Done</button>
      </div>
      <div class="wellness-activity">
        <div class="wa-icon" style="background:#dbeafe;">🚶</div>
        <div class="wa-title">20-Min Walk Outside</div>
        <div class="wa-desc">Fresh air and movement reduce cortisol. Kahit sa labas ng bahay lang.</div>
        <button class="wa-btn pending" onclick="markWellnessDone(this)">Mark Done</button>
      </div>
      <div class="wellness-activity">
        <div class="wa-icon" style="background:#fef3c7;">📝</div>
        <div class="wa-title">Gratitude Journal</div>
        <div class="wa-desc">Write 3 things you're grateful for today. Shifts your mindset positively.</div>
        <button class="wa-btn pending" onclick="openLifestyleSub('journal')">Open Journal</button>
      </div>
      <div class="wellness-activity">
        <div class="wa-icon" style="background:#ede9fe;">💧</div>
        <div class="wa-title">Hydration Check</div>
        <div class="wa-desc">Drink 8 glasses of water today. Dehydration affects mood and focus.</div>
        <button class="wa-btn pending" onclick="markWellnessDone(this)">Mark Done</button>
      </div>
      <div class="wellness-activity">
        <div class="wa-icon" style="background:#ccfbf1;">📵</div>
        <div class="wa-title">1-Hour Screen Break</div>
        <div class="wa-desc">Step away from devices after 9pm. Magrerelax ang utak mo bago matulog.</div>
        <button class="wa-btn pending" onclick="markWellnessDone(this)">Mark Done</button>
      </div>
      <div class="wellness-activity">
        <div class="wa-icon" style="background:#fee2e2;">🫂</div>
        <div class="wa-title">Connect with Someone</div>
        <div class="wa-desc">Text or call a friend or family member today. Social bonds are healing.</div>
        <button class="wa-btn pending" onclick="markWellnessDone(this)">Mark Done</button>
      </div>
    </div>
  </div>

  <!-- Sports Sub -->
  <div id="lifestyle-sub-sports" class="lifestyle-subpage">
    <button class="back-btn" onclick="closeLifestyleSub()"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>Back to Lifestyle</button>
    <div class="subpage-hero" style="background:var(--green-600);"><div style="font-size:10.5px;opacity:.7;text-transform:uppercase;letter-spacing:.7px;margin-bottom:3px;">Sports &amp; Activity</div><div class="subpage-hero-title">Move Your Body, Lift Your Mood</div><div class="subpage-hero-sub">Regular physical activity is one of the most effective natural antidepressants. Kahit 20 minuto lang, malaking tulong na!</div></div>
    <div class="section-hdr"><div class="section-title">Recommended Videos</div></div>
    <div class="video-grid">
      <div class="video-card" onclick="showToast('Opening video...')"><div class="video-thumb" style="background:var(--green-100);"><div class="video-play"><svg fill="var(--green-600)" viewBox="0 0 24 24" width="16" height="16"><polygon points="5 3 19 12 5 21 5 3"/></svg></div><div class="video-duration">5:12</div></div><div class="video-info"><div class="video-type" style="color:var(--green-600);">Exercise</div><div class="video-title-text">5-Min Morning Stretch for Mental Health</div><div class="video-meta-text">Beginner · No equipment</div></div></div>
      <div class="video-card" onclick="showToast('Opening video...')"><div class="video-thumb" style="background:#d1fae5;"><div class="video-play"><svg fill="var(--green-600)" viewBox="0 0 24 24" width="16" height="16"><polygon points="5 3 19 12 5 21 5 3"/></svg></div><div class="video-duration">12:30</div></div><div class="video-info"><div class="video-type" style="color:var(--green-600);">Cardio</div><div class="video-title-text">Low-Impact Cardio for Anxiety Relief</div><div class="video-meta-text">Moderate · Indoor-friendly</div></div></div>
      <div class="video-card" onclick="showToast('Opening video...')"><div class="video-thumb" style="background:#d9f99d;"><div class="video-play"><svg fill="#65a30d" viewBox="0 0 24 24" width="16" height="16"><polygon points="5 3 19 12 5 21 5 3"/></svg></div><div class="video-duration">20:00</div></div><div class="video-info"><div class="video-type" style="color:#65a30d;">Yoga</div><div class="video-title-text">Yoga for Stress and Depression</div><div class="video-meta-text">All levels · 20 min</div></div></div>
    </div>
    <div class="section-hdr"><div class="section-title">Steps to Get Started</div></div>
    <div class="step-grid">
      <div class="step-card"><div class="step-num" style="background:var(--green-600);">1</div><div class="step-title">Start Small — 20 Minutes</div><div class="step-body-text">A brisk 20-minute walk is scientifically proven to reduce cortisol and boost serotonin levels.</div></div>
      <div class="step-card"><div class="step-num" style="background:var(--green-600);">2</div><div class="step-title">Consistency Over Intensity</div><div class="step-body-text">3–4 times a week of moderate activity beats one intense workout. Set a regular schedule.</div></div>
      <div class="step-card"><div class="step-num" style="background:var(--green-600);">3</div><div class="step-title">Choose Activities You Enjoy</div><div class="step-body-text">Swimming, dancing, badminton, hiking — anything that makes you move and smile.</div></div>
      <div class="step-card"><div class="step-num" style="background:var(--green-600);">4</div><div class="step-title">Track Your Progress</div><div class="step-body-text">Note how you feel before and after exercise. Most people report a mood lift within 10 minutes.</div></div>
    </div>
  </div>

  <!-- Sleep Sub -->
  <div id="lifestyle-sub-sleep" class="lifestyle-subpage">
    <button class="back-btn" onclick="closeLifestyleSub()"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>Back to Lifestyle</button>
    <div class="subpage-hero" style="background:var(--blue-600);"><div style="font-size:10.5px;opacity:.7;text-transform:uppercase;letter-spacing:.7px;margin-bottom:3px;">Sleep Hygiene</div><div class="subpage-hero-title">Rest Well, Feel Better</div><div class="subpage-hero-sub">Quality sleep is the foundation of mental wellness. 7–9 hours of consistent sleep reduces anxiety scores by up to 40%.</div></div>
    <div class="step-grid">
      <div class="step-card"><div class="step-num" style="background:var(--blue-600);">1</div><div class="step-title">Same Bedtime Every Night</div><div class="step-body-text">Set a consistent sleep and wake time — kahit weekends. Regular schedule regulates your circadian rhythm.</div></div>
      <div class="step-card"><div class="step-num" style="background:var(--blue-600);">2</div><div class="step-title">Phone Away 1 Hour Before</div><div class="step-body-text">Blue light from screens suppresses melatonin. I-charge ang phone sa labas ng kwarto.</div></div>
      <div class="step-card"><div class="step-num" style="background:var(--blue-600);">3</div><div class="step-title">Cool, Dark, Quiet Room</div><div class="step-body-text">Ideal sleep temperature is 18–20°C. Use blackout curtains or a sleep mask.</div></div>
      <div class="step-card"><div class="step-num" style="background:var(--blue-600);">4</div><div class="step-title">Wind-Down Ritual</div><div class="step-body-text">A consistent pre-sleep routine signals your brain it's time to rest — warm shower, light stretching, chamomile tea.</div></div>
    </div>
  </div>

  <!-- Breathing Sub -->
  <div id="lifestyle-sub-breathing" class="lifestyle-subpage">
    <button class="back-btn" onclick="closeLifestyleSub()"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>Back to Lifestyle</button>
    <div class="section-hdr"><div class="section-title">Interactive Breathing Exercise</div></div>
    <div class="breathing-widget">
      <div class="breath-types">
        <div class="breath-type active" onclick="selectBreathType(this,'4-7-8',4,7,8)"><div class="breath-type-name">4-7-8</div><div class="breath-type-desc">Relaxation</div></div>
        <div class="breath-type" onclick="selectBreathType(this,'Box',4,4,4)"><div class="breath-type-name">Box Breathing</div><div class="breath-type-desc">Focus</div></div>
        <div class="breath-type" onclick="selectBreathType(this,'Deep',5,2,5)"><div class="breath-type-name">Deep Breath</div><div class="breath-type-desc">Quick Relief</div></div>
      </div>
      <div class="breathing-circle-wrap" style="margin-top:18px;"><div class="breathing-outer"><div class="breathing-ring" id="breathing-ring"></div><div class="breathing-inner" id="breathing-inner">Ready</div></div></div>
      <div class="breathing-label" id="breathing-label">Choose a technique above</div>
      <div class="breathing-phase" id="breathing-phase">—</div>
      <div class="breathing-count" id="breathing-count">—</div>
      <button class="breath-start-btn" id="breath-start-btn" onclick="toggleBreathing()">Start Breathing</button>
    </div>
  </div>

  <!-- Journal Sub -->
  <div id="lifestyle-sub-journal" class="lifestyle-subpage">
    <button class="back-btn" onclick="closeLifestyleSub()"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>Back to Lifestyle</button>
    <div class="subpage-hero" style="background:var(--amber-600);"><div style="font-size:10.5px;opacity:.7;text-transform:uppercase;letter-spacing:.7px;margin-bottom:3px;">Journaling</div><div class="subpage-hero-title">Your Private Safe Space</div><div class="subpage-hero-sub">Writing your thoughts externalizes anxiety and helps you process emotions. Completely private.</div></div>
    <div class="journal-card">
      <div class="section-hdr" style="margin-bottom:11px;"><div class="section-title">Today's Entry</div></div>
      <div class="journal-prompts">
        <button class="journal-prompt" onclick="setJournalPrompt(this)">What made me smile today?</button>
        <button class="journal-prompt" onclick="setJournalPrompt(this)">What's been on my mind lately?</button>
        <button class="journal-prompt" onclick="setJournalPrompt(this)">One thing I'm grateful for...</button>
        <button class="journal-prompt" onclick="setJournalPrompt(this)">What do I need right now?</button>
      </div>
      <textarea class="journal-textarea" id="journal-input" placeholder="Start writing here... isulat mo lahat ng nasa isip mo."></textarea>
      <div style="display:flex;align-items:center;justify-content:space-between;margin-top:9px;">
        <span id="journal-char-count" style="font-size:11.5px;color:var(--gray-400);">0 words</span>
        <div style="display:flex;gap:7px;">
          <button class="btn btn-secondary-outline btn-sm" onclick="clearJournal()">Clear</button>
          <button class="btn btn-primary btn-sm" onclick="saveJournal()">Save Entry</button>
        </div>
      </div>
    </div>
    <div class="section-hdr"><div class="section-title">Past Entries</div></div>
    <div id="journal-entries-list">
      <div class="journal-entry-item"><div class="journal-entry-date">May 22, 2026 · Morning</div><div class="journal-entry-text">Nagising ako nang maaga ngayon. Feeling a bit anxious about the upcoming project deadline but I'm trying to take it one step at a time...</div></div>
      <div class="journal-entry-item"><div class="journal-entry-date">May 20, 2026 · Evening</div><div class="journal-entry-text">Today was unexpectedly good. Had lunch with a friend and laughed a lot. Feeling lighter tonight than I have in a while.</div></div>
    </div>
  </div>
</div>

<!-- ============ FIND A DOCTOR PAGE ============ -->
<div class="page" id="page-doctors">
  <div class="page-header">
    <h1>Find a Doctor</h1>
    <p>Browse PRC-licensed, DOH-verified mental health professionals.</p>
  </div>

  <div class="info-box blue">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
    <div>All doctors are <strong>PRC-licensed and DOH-verified</strong>. Video sessions happen entirely in-app — no external tool needed.</div>
  </div>

  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
    <div class="filter-bar" style="margin-bottom:0;">
      <button class="filter-chip active" onclick="setDocFilter(this)">All Specialties</button>
      <button class="filter-chip" onclick="setDocFilter(this)">Psychiatry</button>
      <button class="filter-chip" onclick="setDocFilter(this)">Psychology</button>
      <button class="filter-chip" onclick="setDocFilter(this)">Counseling</button>
      <button class="filter-chip" onclick="setDocFilter(this)">Trauma</button>
      <button class="filter-chip" onclick="setDocFilter(this)">Youth</button>
    </div>
    <div class="search-wrap">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="text" class="search-input" placeholder="Search doctors...">
    </div>
  </div>

  <div id="doctors-list">
    <div class="doctor-card-new" data-specialty="Psychiatry">
      <img src="{{ asset('images/doc3.jpeg') }}" alt="Dr. Ana Reyes avatar" class="doc-avatar" />
      <div class="doc-info">
        <div class="doc-name">Dr. Ana Reyes, MD</div>
        <div class="doc-spec">Psychiatry · 8 years experience · Manila</div>
        <div class="doc-tags"><span class="doc-tag">Anxiety</span><span class="doc-tag">Depression</span><span class="doc-tag">OFW Support</span><span class="doc-tag">CBT</span></div>
        <div class="doc-rating-row">
          <div class="star-rating">
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <span class="rating-val">4.9</span><span class="rating-count">(214 reviews)</span>
          </div>
        </div>
      </div>
      <div class="doc-right">
        <div class="doc-rate">₱2,500 / session</div>
        <div class="avail-pill avail"><div class="avail-dot"></div>Available today</div>
        <button class="book-btn" onclick="openBooking('Dr. Ana Reyes, MD','₱2,500')">Book Now</button>
      </div>
    </div>

    <div class="doctor-card-new" data-specialty="Psychiatry">
      <img src="{{ asset('images/doc2.jpeg') }}" alt="Dr. Marco Dela Cruz avatar" class="doc-avatar" />
      <div class="doc-info">
        <div class="doc-name">Dr. Marco Dela Cruz, MD</div>
        <div class="doc-spec">Psychiatry · 12 years experience · Cebu</div>
        <div class="doc-tags"><span class="doc-tag">Trauma</span><span class="doc-tag">Burnout</span><span class="doc-tag">Youth</span><span class="doc-tag">EMDR</span></div>
        <div class="doc-rating-row">
          <div class="star-rating">
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-empty"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <span class="rating-val">4.7</span><span class="rating-count">(189 reviews)</span>
          </div>
        </div>
      </div>
      <div class="doc-right">
        <div class="doc-rate">₱3,000 / session</div>
        <div class="avail-pill soon"><div class="avail-dot"></div>Next: Friday</div>
        <button class="book-btn" onclick="openBooking('Dr. Marco Dela Cruz, MD','₱3,000')">Book Now</button>
      </div>
    </div>

    <div class="doctor-card-new" data-specialty="Psychiatry">
      <img src="{{ asset('images/doc3.jpeg') }}" alt="Dr. Sofia Tan avatar" class="doc-avatar" />
      <div class="doc-info">
        <div class="doc-name">Dr. Sofia Tan, MD</div>
        <div class="doc-spec">Psychiatry · 5 years experience · Quezon City</div>
        <div class="doc-tags"><span class="doc-tag">Adolescents</span><span class="doc-tag">Family</span><span class="doc-tag">ADHD</span><span class="doc-tag">DBT</span></div>
        <div class="doc-rating-row">
          <div class="star-rating">
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <span class="rating-val">4.8</span><span class="rating-count">(142 reviews)</span>
          </div>
        </div>
      </div>
      <div class="doc-right">
        <div class="doc-rate">₱2,800 / session</div>
        <div class="avail-pill soon"><div class="avail-dot"></div>Available tomorrow</div>
        <button class="book-btn" onclick="openBooking('Dr. Sofia Tan, MD','₱2,800')">Book Now</button>
      </div>
    </div>

    <div class="doctor-card-new" data-specialty="Psychology">
      <img src="{{ asset('images/doc1.jpeg') }}" alt="Dr. James Lim avatar" class="doc-avatar" />
      <div class="doc-info">
        <div class="doc-name">Dr. James Lim, MD</div>
        <div class="doc-spec">Clinical Psychology · 9 years experience · Makati</div>
        <div class="doc-tags"><span class="doc-tag">Anxiety</span><span class="doc-tag">OCD</span><span class="doc-tag">Phobias</span><span class="doc-tag">ERP</span></div>
        <div class="doc-rating-row">
          <div class="star-rating">
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <svg fill="currentColor" viewBox="0 0 24 24" class="star-empty"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
            <span class="rating-val">4.6</span><span class="rating-count">(97 reviews)</span>
          </div>
        </div>
      </div>
      <div class="doc-right">
        <div class="doc-rate">₱2,200 / session</div>
        <div class="avail-pill avail"><div class="avail-dot"></div>Available today</div>
        <button class="book-btn" onclick="openBooking('Dr. James Lim, MD','₱2,200')">Book Now</button>
      </div>
    </div>
  </div>
  
        <script>
          // Doctor list filtering and search (Find a Doctor page)
          (function(){
            const filterBar = document.querySelector('.filter-bar');
            const list = document.getElementById('doctors-list');
            if(!filterBar || !list) return;

            const filterChips = Array.from(filterBar.querySelectorAll('.filter-chip'));
            const wrapper = filterBar.parentElement;
            const searchInput = wrapper ? wrapper.querySelector('.search-input') : document.querySelector('.search-input');
            let currentDocFilter = 'all';

            const normalize = s => (s||'').toString().trim().toLowerCase();

            function applyDocFilters(){
              const q = normalize(searchInput && searchInput.value);
              list.querySelectorAll('.doctor-card-new').forEach(card=>{
                const specialty = normalize(card.dataset.specialty || '');
                const name = normalize(card.querySelector('.doc-name')?.textContent || '');
                const specText = normalize(card.querySelector('.doc-spec')?.textContent || '');
                const tags = normalize(card.querySelector('.doc-tags')?.textContent || '');

                const matchesFilter = (currentDocFilter === 'all') || specialty.includes(currentDocFilter) || specText.includes(currentDocFilter) || tags.includes(currentDocFilter);
                const matchesSearch = !q || name.includes(q) || specText.includes(q) || tags.includes(q);

                card.style.display = (matchesFilter && matchesSearch) ? '' : 'none';
              });
            }

            // attach click handlers to chips (avoid relying on inline onclick)
            filterChips.forEach(chip=>{
              chip.addEventListener('click', ()=>{
                filterChips.forEach(c=>c.classList.remove('active'));
                chip.classList.add('active');
                const txt = normalize(chip.textContent || '');
                currentDocFilter = (txt === 'all specialties' || txt === 'all') ? 'all' : txt;
                applyDocFilters();
              });
            });

            if(searchInput){
              searchInput.addEventListener('input', ()=>applyDocFilters());
              searchInput.addEventListener('keydown', (e)=>{ if(e.key === 'Enter') e.preventDefault(); });
            }

            // initialize from active chip
            const active = filterBar.querySelector('.filter-chip.active');
            if(active) currentDocFilter = normalize(active.textContent) === 'all specialties' ? 'all' : normalize(active.textContent);
            // expose for debugging
            window.applyDocFilters = applyDocFilters;
            applyDocFilters();
          })();
        </script>
</div>

<!-- ============ APPOINTMENTS PAGE ============ -->
<div class="page" id="page-appointments">
  <div class="page-header">
    <h1>Appointments</h1>
    <p>Track your upcoming sessions, history, and prescriptions.</p>
  </div>

  <div class="tabs">
    <button class="tab-btn active" onclick="switchApptTab('upcoming',this)">Upcoming Sessions</button>
    <button class="tab-btn" onclick="switchApptTab('history',this)">History</button>
    <button class="tab-btn" onclick="switchApptTab('prescriptions',this)">Prescriptions</button>
  </div>

  <div id="appt-tab-upcoming">
    <div class="info-box blue">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      <div>You have <strong>2 upcoming sessions</strong>. Video sessions launch directly in-app.</div>
    </div>
    <div class="upcoming-appt-card">
      <img src="{{ asset('images/doc3.jpeg') }}" alt="Dr. Ana Reyes avatar" class="appt-avatar" />
      <div class="appt-date-box"><div class="appt-date-month">May</div><div class="appt-date-day">30</div></div>
      <div class="appt-info">
        <div class="appt-doctor">Dr. Ana Reyes, MD</div>
        <div class="appt-type">Video Consultation · 50 minutes</div>
        <div class="appt-meta">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>10:00 AM
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="margin-left:6px;"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>In-app Video
        </div>
      </div>
      <div class="appt-actions">
        <button class="btn btn-primary btn-sm" onclick="showToast('Joining session...')">
          <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="13" height="13"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>
          Join Session
        </button>
        <button class="btn btn-secondary-outline btn-sm" onclick="showToast('Session cancelled')">Cancel</button>
      </div>
    </div>
    <div class="upcoming-appt-card">
      <img src="{{ asset('images/doc1.jpeg') }}" alt="Dr. Marco Dela Cruz avatar" class="appt-avatar" />
      <div class="appt-date-box"><div class="appt-date-month">Jun</div><div class="appt-date-day">4</div></div>
      <div class="appt-info">
        <div class="appt-doctor">Dr. Marco Dela Cruz, MD</div>
        <div class="appt-type">Follow-up Session · 45 minutes</div>
        <div class="appt-meta">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>2:00 PM
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="margin-left:6px;"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>In-app Video
        </div>
      </div>
      <div class="appt-actions">
        <button class="btn btn-secondary-outline btn-sm" onclick="showToast('Reminder set!')">Set Reminder</button>
        <button class="btn btn-secondary-outline btn-sm" onclick="showToast('Session cancelled')">Cancel</button>
      </div>
    </div>
    <div style="margin-top:20px;text-align:center;padding:24px;background:var(--gray-50);border-radius:12px;border:1px solid var(--gray-100);">
      <svg fill="none" stroke="var(--gray-300)" stroke-width="1.5" viewBox="0 0 24 24" width="36" height="36" style="margin:0 auto 8px;display:block;"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      <p style="font-size:13px;color:var(--gray-400);margin-bottom:10px;">Want to book another session?</p>
      <button class="btn btn-primary btn-sm" onclick="showPage('doctors',null)">Find a Doctor</button>
    </div>
  </div>

  <div id="appt-tab-history" style="display:none;">
    <div style="display:flex;flex-direction:column;">
      <div class="history-entry">
        <div class="history-badge-col"><div class="history-dot completed">C</div><div class="history-line"></div></div>
        <div class="history-info">
          <div class="history-date">May 22, 2026 · 10:00 AM</div>
          <div class="history-doc">Dr. Ana Reyes, MD</div>
          <div class="history-type">Video Consultation · 50 min</div>
          <div class="history-notes">Discussed breathing exercises and sleep hygiene. CBT homework assigned. Follow-up scheduled in 2 weeks.</div>
        </div>
        <div style="flex-shrink:0;"><span class="badge badge-green">Completed</span></div>
      </div>
      <div class="history-entry">
        <div class="history-badge-col"><div class="history-dot completed">C</div><div class="history-line"></div></div>
        <div class="history-info">
          <div class="history-date">May 8, 2026 · 10:00 AM</div>
          <div class="history-doc">Dr. Ana Reyes, MD</div>
          <div class="history-type">Initial Consultation · 60 min</div>
          <div class="history-notes">Initial assessment completed. GAD-7: 9, PHQ-9: 7. Moderate anxiety with mild depression. CBT approach recommended.</div>
        </div>
        <div style="flex-shrink:0;"><span class="badge badge-green">Completed</span></div>
      </div>
      <div class="history-entry">
        <div class="history-badge-col"><div class="history-dot cancelled">X</div></div>
        <div class="history-info">
          <div class="history-date">Apr 30, 2026 · 2:00 PM</div>
          <div class="history-doc">Dr. Marco Dela Cruz, MD</div>
          <div class="history-type">Follow-up Session</div>
          <div class="history-notes">Session was cancelled by patient. Rescheduled successfully.</div>
        </div>
        <div style="flex-shrink:0;"><span class="badge badge-red">Cancelled</span></div>
      </div>
    </div>
  </div>

  <div id="appt-tab-prescriptions" style="display:none;">
    <div class="info-box amber">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
      <div>Always follow your doctor's instructions. Do not self-medicate or adjust dosage without consultation.</div>
    </div>
    <div class="rx-card">
      <div class="rx-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="20" height="20"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></div>
      <div class="rx-info"><div class="rx-name">Escitalopram 10mg</div><div class="rx-detail">1 tablet once daily · Take in the morning with food</div><div class="rx-doctor">Prescribed by Dr. Ana Reyes, MD · May 8, 2026</div></div>
      <span class="badge badge-green">Active</span>
    </div>
    <div class="rx-card">
      <div class="rx-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="20" height="20"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></div>
      <div class="rx-info"><div class="rx-name">Melatonin 3mg</div><div class="rx-detail">1 tablet 30 minutes before bedtime · As needed for sleep</div><div class="rx-doctor">Prescribed by Dr. Ana Reyes, MD · May 22, 2026</div></div>
      <span class="badge badge-green">Active</span>
    </div>
    <div class="rx-card" style="opacity:.6;">
      <div class="rx-icon" style="background:var(--gray-100);color:var(--gray-400);"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="20" height="20"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></div>
      <div class="rx-info"><div class="rx-name">Alprazolam 0.25mg</div><div class="rx-detail">As needed during high-anxiety episodes only</div><div class="rx-doctor">Prescribed by Dr. Ana Reyes, MD · Apr 1, 2026 — Discontinued May 8</div></div>
      <span class="badge badge-gray">Discontinued</span>
    </div>
  </div>
</div>

<!-- ============ MESSAGES PAGE ============ -->
<div class="page" id="page-messages">
  <div class="msg-layout">
    <div class="msg-sidebar">
      <div class="msg-sidebar-hdr">
        <div class="msg-sidebar-title">Doctor Messages</div>
        <div class="search-wrap">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input id="msg-search" type="text" class="search-input" style="width:100%;" placeholder="Search...">
        </div>
      </div>
      <div class="msg-list">
        <div class="msg-thread active-thread" onclick="openThread('Dr. Ana Reyes, MD','A','var(--blue-600)',true,this)">
          <div class="msg-thread-avatar"><img src="{{ asset('images/doc3.jpeg') }}" alt="Dr. Ana Reyes avatar" /><div class="online-dot"></div></div>
          <div class="msg-thread-info"><div class="msg-thread-name">Dr. Ana Reyes, MD</div><div class="msg-thread-preview">Thank you for today's session!</div></div>
          <div class="msg-thread-meta"><span class="msg-thread-time">10:32 AM</span><span class="msg-unread-badge">2</span></div>
        </div>
        <div class="msg-thread" onclick="openThread('Dr. Marco Dela Cruz, MD','M','var(--teal-600)',false,this)">
          <div class="msg-thread-avatar"><img src="{{ asset('images/doc2.jpeg') }}" alt="Dr. Marco Dela Cruz avatar" /></div>
          <div class="msg-thread-info"><div class="msg-thread-name">Dr. Marco Dela Cruz, MD</div><div class="msg-thread-preview">Your next appointment is Friday.</div></div>
          <div class="msg-thread-meta"><span class="msg-thread-time">Yesterday</span></div>
        </div>
      </div>
    </div>
    <div class="msg-main" id="msg-main">
      <div class="msg-empty">
        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        <span style="font-size:13px;">Select a conversation to start messaging</span>
      </div>
    </div>
  </div>
</div>

<div class="chatbot-widget" id="chatbot-widget">
  <button class="chatbot-toggle-button" id="chatbot-toggle-btn" onclick="toggleChatbotWidget()" aria-label="Open Gentle Talk Companion">
    <img src="{{ asset('images/chatbotLogo.png') }}" alt="Chatbot" />
  </button>
  <div class="chatbot-window" id="chatbot-widget-window">
    <div class="chatbot-window-header">
      <div class="chatbot-window-title">
        <div class="chatbot-avatar"><img src="{{ asset('images/chatbot.png') }}" alt="Gentle Talk Companion" /></div>
        <div>
          <div class="chatbot-title">Gentle Talk Companion</div>
          <div class="chatbot-status">Online</div>
        </div>
      </div>
      <button class="chatbot-close-btn" onclick="closeChatbotWidget()" aria-label="Close chatbot">
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="chatbot-window-body" id="chatbot-body"></div>
    <div class="chatbot-window-footer">
      <input id="chatbot-input" type="text" class="msg-input" placeholder="Type your message..." autocomplete="off" />
      <button class="msg-send-btn" onclick="sendChatbotMessage()"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="14" height="14"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg></button>
    </div>
  </div>
</div>

</main>
</div>

<!-- ===== BOOKING MODAL ===== -->
<div class="modal-overlay" id="booking-modal">
  <div class="modal">
    <div class="modal-hdr">
      <div><div class="modal-title">Book an Appointment</div><div class="modal-sub">Choose a date and time that works for you</div></div>
      <button class="modal-close" onclick="closeModal('booking-modal')"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <div style="background:var(--blue-50);border-radius:10px;padding:13px;display:flex;align-items:center;gap:12px;margin-bottom:16px;">
        <div style="width:42px;height:42px;border-radius:10px;background:var(--blue-600);display:flex;align-items:center;justify-content:center;color:white;font-size:15px;font-weight:700;flex-shrink:0;" id="booking-avatar">AR</div>
        <div>
          <div style="font-size:14px;font-weight:700;color:var(--gray-900);" id="booking-doctor-name">Dr. Ana Reyes, MD</div>
          <div style="font-size:11.5px;color:var(--gray-400);margin-top:2px;">Psychiatry · PRC Verified</div>
          <div style="font-size:13px;font-weight:700;color:var(--blue-600);margin-top:3px;" id="booking-rate">₱2,500 / session</div>
        </div>
        <div style="margin-left:auto;display:flex;align-items:center;gap:4px;background:var(--green-100);padding:4px 10px;border-radius:20px;"><div style="width:7px;height:7px;border-radius:50%;background:var(--green-600);"></div><span style="font-size:11px;font-weight:600;color:var(--green-600);">Verified</span></div>
      </div>
      <div class="form-group"><label class="form-label">Select Date</label><input type="date" class="form-input" id="booking-date" min="2026-05-28" value="2026-05-30"></div>
      <div class="form-group">
        <label class="form-label">Available Time Slots</label>
        <div class="slot-grid">
          <button class="slot-btn" onclick="selectSlot(this)">9:00 AM</button>
          <button class="slot-btn" onclick="selectSlot(this)">10:00 AM</button>
          <button class="slot-btn unavail" disabled>11:00 AM</button>
          <button class="slot-btn" onclick="selectSlot(this)">1:00 PM</button>
          <button class="slot-btn" onclick="selectSlot(this)">2:00 PM</button>
          <button class="slot-btn unavail" disabled>3:00 PM</button>
          <button class="slot-btn" onclick="selectSlot(this)">4:00 PM</button>
          <button class="slot-btn" onclick="selectSlot(this)">5:00 PM</button>
          <button class="slot-btn unavail" disabled>6:00 PM</button>
        </div>
      </div>
      <div class="form-group"><label class="form-label">Session Type</label><select class="form-input form-select"><option>Video Consultation (In-app)</option><option>Follow-up Session</option></select></div>
      <div class="form-group" style="margin-bottom:0;"><label class="form-label">Reason for Visit (Optional)</label><textarea class="form-input" rows="2" placeholder="Briefly describe what you'd like to discuss..."></textarea></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary-outline" onclick="closeModal('booking-modal')">Cancel</button>
      <button class="btn btn-primary" onclick="proceedToPayment()">Continue to Payment <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="13" height="13"><polyline points="9 18 15 12 9 6"/></svg></button>
    </div>
  </div>
</div>

<!-- ===== PAYMENT MODAL ===== -->
<div class="modal-overlay" id="payment-modal">
  <div class="modal">
    <div class="modal-hdr">
      <div><div class="modal-title">Secure Payment</div><div class="modal-sub">256-bit encrypted · Your data is safe</div></div>
      <button class="modal-close" onclick="closeModal('payment-modal')"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <div class="order-summary">
        <div style="font-size:11px;font-weight:700;color:var(--blue-600);text-transform:uppercase;letter-spacing:.5px;margin-bottom:9px;">Order Summary</div>
        <div class="summary-row"><span style="font-weight:600;color:var(--gray-900);" id="pay-doctor-name">Dr. Ana Reyes, MD</span></div>
        <div class="summary-row"><span>Video Consultation (50 min)</span><span id="pay-rate">₱2,500</span></div>
        <div class="summary-row"><span>Platform convenience fee</span><span>₱50</span></div>
        <div class="summary-row total"><span>Total Due</span><span id="pay-total" style="color:var(--blue-600);">₱2,550</span></div>
      </div>
      <div style="font-size:11px;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:.5px;margin-bottom:11px;">Choose Payment Method</div>
      <div class="pay-method selected" onclick="selectPayment(this,'gcash')">
        <div class="pay-method-icon" style="background:#eff6ff;"><svg viewBox="0 0 40 40" width="28" height="28"><rect width="40" height="40" rx="8" fill="#0070ff"/><text x="20" y="26" text-anchor="middle" fill="white" font-size="16" font-weight="700" font-family="Arial">G</text></svg></div>
        <div><div class="pay-method-name">GCash</div><div class="pay-method-desc">Pay via GCash e-wallet · OTP confirmation</div></div>
        <div class="selected-check"><svg fill="none" stroke="white" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
      </div>
      <div class="pay-method" onclick="selectPayment(this,'card')">
        <div class="pay-method-icon" style="background:var(--gray-100);"><svg fill="none" stroke="var(--blue-600)" stroke-width="2" viewBox="0 0 24 24" width="22" height="22"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></div>
        <div><div class="pay-method-name">Credit / Debit Card</div><div class="pay-method-desc">Visa · Mastercard · JCB accepted</div></div>
        <div class="selected-check"><svg fill="none" stroke="white" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
      </div>
      <div class="pay-sub-form visible" id="gcash-form">
        <div class="form-group" style="margin-bottom:9px;"><label class="form-label">GCash Mobile Number</label><input type="tel" class="form-input" placeholder="09XX XXX XXXX" maxlength="11"></div>
        <div class="info-box blue" style="margin-bottom:0;font-size:12px;"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg><span>You'll receive a 6-digit OTP on your GCash app to confirm this payment.</span></div>
      </div>
      <div class="pay-sub-form" id="card-form">
        <div class="form-group" style="margin-bottom:9px;"><label class="form-label">Card Number</label><input type="text" class="form-input" placeholder="1234 5678 9012 3456"></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:9px;">
          <div class="form-group" style="margin-bottom:0;"><label class="form-label">Expiry Date</label><input type="text" class="form-input" placeholder="MM / YY"></div>
          <div class="form-group" style="margin-bottom:0;"><label class="form-label">CVV</label><input type="text" class="form-input" placeholder="..." maxlength="4"></div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary-outline" onclick="closeModal('payment-modal');openModal('booking-modal')"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="13" height="13"><polyline points="15 18 9 12 15 6"/></svg>Back</button>
      <button class="btn btn-green" onclick="confirmPayment()"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="13" height="13"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>Confirm &amp; Pay</button>
    </div>
  </div>
</div>

<!-- ===== SUCCESS MODAL ===== -->
<div class="modal-overlay" id="success-modal">
  <div class="modal" style="max-width:420px;">
    <div class="modal-body" style="padding:32px;text-align:center;">
      <div style="width:64px;height:64px;background:var(--green-100);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
        <svg fill="none" stroke="var(--green-600)" stroke-width="2.5" viewBox="0 0 24 24" width="30" height="30"><polyline points="20 6 9 17 4 12"/></svg>
      </div>
      <div style="font-size:20px;font-weight:700;color:var(--gray-900);margin-bottom:5px;">Booking Confirmed!</div>
      <div style="font-size:13px;color:var(--gray-600);margin-bottom:18px;line-height:1.6;">Payment received! Your session has been confirmed.</div>
      <div style="background:var(--gray-50);border-radius:10px;padding:14px;margin-bottom:18px;font-size:13px;color:var(--gray-700);line-height:1.8;text-align:left;" id="success-info"></div>
      <div style="display:flex;flex-direction:column;gap:8px;">
        <button class="btn btn-primary" style="width:100%;justify-content:center;" onclick="closeModal('success-modal');showPage('appointments',null)">View My Appointments</button>
        <button class="btn btn-secondary-outline" style="width:100%;justify-content:center;" onclick="closeModal('success-modal')">Return to Dashboard</button>
      </div>
    </div>
  </div>
</div>

<!-- ===== TRIAGE MODAL ===== -->
<div class="modal-overlay" id="triage-modal">
  <div class="modal">
    <div class="modal-hdr">
      <div><div class="modal-title">Daily Check-in</div><div class="modal-sub">Just a quick honest check-in. No judgment here.</div></div>
      <button class="modal-close" onclick="closeModal('triage-modal')"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <div class="progress-bar-wrap"><div class="progress-bar-fill" id="progress-fill" style="width:10%"></div></div>
      <div id="triage-content"></div>
    </div>
    <div class="modal-footer" id="modal-footer">
      <button class="btn btn-secondary-outline" onclick="closeModal('triage-modal')">Maybe later</button>
      <button class="btn btn-primary" id="next-btn" disabled onclick="nextQuestion()">Next <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="13" height="13"><polyline points="9 18 15 12 9 6"/></svg></button>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
// ===== NAVIGATION =====
function showPage(id,btn){
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));
  const page=document.getElementById('page-'+id);
  if(page) page.classList.add('active');
  if(btn) btn.classList.add('active');
  else document.querySelectorAll('.nav-item').forEach(n=>{
    if(n.getAttribute('onclick')&&n.getAttribute('onclick').includes("'"+id+"'"))n.classList.add('active');
  });
  if(id==='status'){
    setTimeout(()=>document.querySelectorAll('.score-fill[data-target]').forEach(el=>el.style.width=el.dataset.target),200);
  }
  if(id!=='lifestyle') closeLifestyleSub();
  hideQuotePopup();
}
function openModal(id){document.getElementById(id).classList.add('open');}
function closeModal(id){document.getElementById(id).classList.remove('open');}

// ===== QUOTE POPUP =====
let quotePopupTimer=null;
let moodFeedbackTimer=null;
let moodFeedbackImageIndex=0;
const moodFeedbackImages=[
  '{{ asset('images/dashThree.png') }}',
  '{{ asset('images/mainBot.png') }}',
  '{{ asset('images/dashOne.png') }}'
];
const moodFeedbackMessages={
  okay:{title:'It’s okay to feel this way',message:'A gentle reminder: small steps today still count. Be kind to yourself.'},
  low:{title:'Take a moment',message:'It’s okay to have an off day. Try one deep breath and a warm pause.'},
  anxious:{title:'You are not alone',message:'When worry shows up, grounding yourself with a simple breath can help.'},
  stressed:{title:'You’re doing your best',message:'Remember: asking for support or taking a short break can make a big difference.'}
};
function showMoodFeedback(key){
  const modal = document.getElementById('mood-feedback-modal');
  if(!modal) return;
  const titleEl = document.getElementById('mood-feedback-title');
  const msgEl = document.getElementById('mood-feedback-message');
  const imgEl = document.getElementById('mood-feedback-image');
  const feedback = moodFeedbackMessages[key] || {};
  titleEl.textContent = feedback.title || 'You’re doing okay';
  msgEl.textContent = feedback.message || 'Be gentle with yourself today.';
  if(imgEl){
    imgEl.src = moodFeedbackImages[moodFeedbackImageIndex];
    moodFeedbackImageIndex = (moodFeedbackImageIndex + 1) % moodFeedbackImages.length;
  }
  modal.classList.add('visible');
  clearTimeout(moodFeedbackTimer);
  moodFeedbackTimer = setTimeout(hideMoodFeedback, 3000);
}
function hideMoodFeedback(){
  const modal = document.getElementById('mood-feedback-modal');
  if(modal) modal.classList.remove('visible');
  clearTimeout(moodFeedbackTimer);
}
function showQuotePopup(){
  const p=document.getElementById('quote-popup');
  p.classList.add('show');
  clearTimeout(quotePopupTimer);
  quotePopupTimer=setTimeout(hideQuotePopup,6000);
}
function hideQuotePopup(){
  document.getElementById('quote-popup').classList.remove('show');
  clearTimeout(quotePopupTimer);
}
// Auto-show quote on dashboard load after 1.5s
window.addEventListener('load',()=>{
  setTimeout(showQuotePopup,1500);
});

// ===== MOOD EMOJI PICKER =====
let activeMoodDay=null;
let activeMoodDot=null;
function openMoodPicker(dot,day){
  const picker=document.getElementById('mood-picker-popup');
  // Update button handlers with current day
  picker.querySelectorAll('.mood-pick-btn').forEach(btn=>{
    const onclick = btn.getAttribute('onclick');
    if (!onclick) return;
    const hasFeedback = onclick.match(/setMood\(([^,]+),([^,]+),([^,]+),([^\)]+)\)/);
    if (hasFeedback) {
      const updated = onclick.replace(/setMood\('([^']*)','([^']*)','[^']*','([^']*)'\)/, `setMood('$1','$2','${day}','$3')`);
      btn.setAttribute('onclick', updated);
    } else {
      const updated = onclick.replace(/setMood\('([^']*)','([^']*)','[^']*'\)/, `setMood('$1','$2','${day}','none')`);
      btn.setAttribute('onclick', updated);
    }
  });
  document.getElementById('mood-picker-day-label').textContent=day;
  // Position relative to the clicked dot: prefer above the dot, fallback below
  const dotRect = dot.getBoundingClientRect();
  const calendarRect = dot.closest('.mood-calendar').getBoundingClientRect();
  // use fixed positioning so coords map to the viewport reliably
  picker.style.position = 'fixed';
  picker.style.zIndex = 9999;
  // reset to measure size
  picker.style.left = '0px'; picker.style.top = '0px';
  const pickerW = picker.offsetWidth || 220;
  const pickerH = picker.offsetHeight || 72;
  // center horizontally on the dot (viewport coords)
  let left = Math.round(dotRect.left + (dotRect.width / 2) - (pickerW / 2));
  // clamp within viewport
  left = Math.max(6, Math.min(left, window.innerWidth - pickerW - 6));
  // try to place above the dot
  let top = Math.round(dotRect.top - pickerH - 8);
  let placedAbove = true;
  // if not enough space above, place below
  if (top < 6) {
    top = Math.round(dotRect.bottom + 8);
    placedAbove = false;
  }
  picker.style.left = left + 'px';
  picker.style.top = top + 'px';
  // add orientation class for styling (optional)
  if (placedAbove) picker.classList.add('above'); else picker.classList.remove('above');
  if (activeMoodDot === dot) {
    picker.classList.toggle('visible');
    if (!picker.classList.contains('visible')) { activeMoodDay = null; activeMoodDot = null; }
    return;
  }
  activeMoodDay=day;activeMoodDot=dot;
  picker.classList.add('visible');
}
function setMood(type,emoji,day,feedbackKey='none'){
  if(!activeMoodDot) return;
  activeMoodDot.textContent=emoji;
  activeMoodDot.className='mood-dot '+type+(activeMoodDot.classList.contains('today')?' today':'');
  document.getElementById('mood-picker-popup').classList.remove('visible');
  showToast(day+': Mood logged as '+type+' '+emoji);
  if(['okay','low','anxious','stressed'].includes(feedbackKey)) showMoodFeedback(feedbackKey);
  activeMoodDay=null;activeMoodDot=null;
}
document.addEventListener('click',function(e){
  const picker=document.getElementById('mood-picker-popup');
  if(picker&&picker.classList.contains('visible')&&!picker.contains(e.target)&&!e.target.closest('.mood-dot')){
    picker.classList.remove('visible');activeMoodDay=null;activeMoodDot=null;
  }
});

// ===== APPT TABS =====
function switchApptTab(tab,btn){
  document.querySelectorAll('#page-appointments [id^="appt-tab-"]').forEach(t=>t.style.display='none');
  document.querySelectorAll('#page-appointments .tab-btn').forEach(b=>b.classList.remove('active'));
  document.getElementById('appt-tab-'+tab).style.display='block';
  btn.classList.add('active');
}

// ===== DOCTOR FILTER =====
function setDocFilter(btn){document.querySelectorAll('.filter-chip').forEach(b=>b.classList.remove('active'));btn.classList.add('active');showToast('Filtered by: '+btn.textContent);}

// ===== LIFESTYLE =====
function openLifestyleSub(type){
  document.getElementById('lifestyle-main').style.display='none';
  document.querySelectorAll('.lifestyle-subpage').forEach(s=>s.classList.remove('active'));
  const sub=document.getElementById('lifestyle-sub-'+type);
  if(sub) sub.classList.add('active');
  if(type==='breathing') initBreathing();
}
function closeLifestyleSub(){
  const main=document.getElementById('lifestyle-main');
  if(main) main.style.display='';
  document.querySelectorAll('.lifestyle-subpage').forEach(s=>s.classList.remove('active'));
  stopBreathing();
}

// ===== BREATHING =====
let breathActive=false,breathInterval=null,breathConfig={in:4,hold:7,out:8};
function initBreathing(){}
function selectBreathType(el,name,inS,holdS,outS){
  document.querySelectorAll('.breath-type').forEach(b=>b.classList.remove('active'));
  el.classList.add('active');breathConfig={in:inS,hold:holdS,out:outS};
  if(breathActive) stopBreathing();
  document.getElementById('breathing-phase').textContent='—';
  document.getElementById('breathing-count').textContent='—';
  document.getElementById('breathing-inner').textContent='Ready';
  document.getElementById('breathing-label').textContent=name+' Breathing';
}
function toggleBreathing(){if(breathActive) stopBreathing(); else startBreathing();}
function startBreathing(){
  breathActive=true;document.getElementById('breath-start-btn').textContent='Stop';runBreathCycle();
}
function stopBreathing(){
  breathActive=false;if(breathInterval){clearTimeout(breathInterval);breathInterval=null;}
  document.getElementById('breath-start-btn').textContent='Start Breathing';
  document.getElementById('breathing-phase').textContent='—';
  document.getElementById('breathing-count').textContent='—';
  document.getElementById('breathing-inner').textContent='Ready';
  const ring=document.getElementById('breathing-ring');
  if(ring){ring.style.transform='scale(.6)';ring.style.transition='transform .5s ease';}
}
function runBreathCycle(){
  if(!breathActive) return;
  const seq=[{phase:'Breathe In',count:breathConfig.in,scale:1.1},{phase:'Hold',count:breathConfig.hold,scale:1.1},{phase:'Breathe Out',count:breathConfig.out,scale:.6}];
  let si=0;
  function nextPhase(){
    if(!breathActive) return;
    const s=seq[si%3];
    document.getElementById('breathing-phase').textContent=s.phase;
    document.getElementById('breathing-inner').textContent=s.phase;
    const ring=document.getElementById('breathing-ring');
    ring.style.transform='scale('+s.scale+')';ring.style.transition='transform '+s.count+'s linear';
    let c=s.count;document.getElementById('breathing-count').textContent=c;
    const ci=setInterval(()=>{c--;if(!breathActive){clearInterval(ci);return;}document.getElementById('breathing-count').textContent=c>0?c:'';if(c<=0){clearInterval(ci);si++;nextPhase();}},1000);
  }
  nextPhase();
}

// ===== JOURNAL =====
const journalInput=document.getElementById('journal-input');
if(journalInput){journalInput.addEventListener('input',()=>{const words=journalInput.value.trim().split(/\s+/).filter(w=>w).length;document.getElementById('journal-char-count').textContent=journalInput.value.trim()?words+' words':'0 words';});}
function setJournalPrompt(el){const inp=document.getElementById('journal-input');inp.value=el.textContent+' ';inp.focus();inp.dispatchEvent(new Event('input'));}
function clearJournal(){document.getElementById('journal-input').value='';document.getElementById('journal-char-count').textContent='0 words';}
function saveJournal(){
  const text=document.getElementById('journal-input').value.trim();
  if(!text){showToast('Write something first');return;}
  const now=new Date().toLocaleDateString('en-PH',{month:'long',day:'numeric',year:'numeric'});
  const list=document.getElementById('journal-entries-list');
  const entry=document.createElement('div');entry.className='journal-entry-item';
  entry.innerHTML='<div class="journal-entry-date">'+now+' · Just now</div><div class="journal-entry-text">'+text+'</div>';
  list.insertBefore(entry,list.firstChild);clearJournal();showToast('Journal entry saved!');
}

// ===== WELLNESS ACTIVITY DONE =====
function markWellnessDone(btn){
  btn.textContent='✓ Done';
  btn.classList.remove('pending');
  btn.classList.add('done');
  btn.disabled=true;
  showToast('Activity logged! Great work 🎉');
}

// ===== BOOKING =====
let currentBooking={};
function openBooking(name,rate){
  document.getElementById('booking-doctor-name').textContent=name;
  document.getElementById('booking-rate').textContent=rate+' / session';
  const initials=name.replace('Dr. ','').split(' ').map(n=>n[0]).join('').slice(0,2);
  document.getElementById('booking-avatar').textContent=initials;
  currentBooking={name,rate};
  document.querySelectorAll('.slot-btn').forEach(b=>b.classList.remove('selected'));
  openModal('booking-modal');
}
function selectSlot(btn){document.querySelectorAll('.slot-btn').forEach(b=>b.classList.remove('selected'));btn.classList.add('selected');currentBooking.slot=btn.textContent.trim();}
function proceedToPayment(){
  if(!currentBooking.slot){showToast('Please select a time slot first');return;}
  document.getElementById('pay-doctor-name').textContent=currentBooking.name;
  const rateNum=parseInt((currentBooking.rate||'2500').replace(/\D/g,''));
  document.getElementById('pay-rate').textContent='₱'+rateNum.toLocaleString();
  document.getElementById('pay-total').textContent='₱'+(rateNum+50).toLocaleString();
  closeModal('booking-modal');openModal('payment-modal');
}
function selectPayment(el,type){
  document.querySelectorAll('.pay-method').forEach(m=>m.classList.remove('selected'));
  el.classList.add('selected');
  document.getElementById('gcash-form').classList.toggle('visible',type==='gcash');
  document.getElementById('card-form').classList.toggle('visible',type==='card');
}
function confirmPayment(){
  closeModal('payment-modal');
  const dateVal=document.getElementById('booking-date').value;
  const d=dateVal?new Date(dateVal+'T12:00:00').toLocaleDateString('en-PH',{weekday:'long',month:'long',day:'numeric',year:'numeric'}):new Date().toLocaleDateString();
  const rateNum=parseInt((currentBooking.rate||'2500').replace(/\D/g,''));
  document.getElementById('success-info').innerHTML='<div style="font-weight:600;margin-bottom:6px;">'+currentBooking.name+'</div><div style="display:grid;grid-template-columns:auto 1fr;gap:3px 12px;font-size:12.5px;"><span style="color:var(--gray-400);">Date</span><span>'+d+'</span><span style="color:var(--gray-400);">Time</span><span>'+(currentBooking.slot||'10:00 AM')+'</span><span style="color:var(--gray-400);">Mode</span><span>Video Consultation</span><span style="color:var(--gray-400);">Paid</span><span style="color:var(--green-600);font-weight:700;">₱'+(rateNum+50).toLocaleString()+'</span></div>';
  openModal('success-modal');
}

// ===== MESSAGES =====
const msgData={
  'Dr. Ana Reyes, MD':[
    {from:'them',text:"Hi Tom! Thanks for today's session. How are you feeling after our discussion?",time:'10:30 AM'},
    {from:'me',text:"I've been feeling a bit better. The breathing exercises really helped.",time:'10:31 AM'},
    {from:'them',text:"Wonderful! Remember to practice the 4-7-8 technique every morning.",time:'10:32 AM'},
    {from:'them',text:"Also, please continue logging your mood daily in the app.",time:'10:32 AM'}
  ],
  'Dr. Marco Dela Cruz, MD':[
    {from:'them',text:"Hi Tom, reminder that your next appointment is this Friday at 2:00 PM.",time:'Yesterday 3:00 PM'},
    {from:'me',text:"Thank you for the reminder, Dr. Dela Cruz!",time:'Yesterday 3:15 PM'}
  ]
};
const docAvatarMap={
  'Dr. Ana Reyes, MD': "{{ asset('images/doc3.jpeg') }}",
  'Dr. Marco Dela Cruz, MD': "{{ asset('images/doc2.jpeg') }}"
};
function getDoctorAvatar(name){
  return docAvatarMap[name]||"{{ asset('images/user3.jpeg') }}";
}
function openThread(name,initial,color,isOnline,threadEl){
  document.querySelectorAll('.msg-thread').forEach(t=>t.classList.remove('active-thread'));
  if(threadEl) threadEl.classList.add('active-thread');
  const msgs=msgData[name]||[];
  const avatarUrl=getDoctorAvatar(name);
  document.getElementById('msg-main').innerHTML=`
    <div class="msg-header">
      <div class="msg-header-avatar">${isOnline?'<div class="online-dot"></div>':''}<img src="${avatarUrl}" alt="${name} avatar"/></div>
      <div><div class="msg-header-name">${name}</div><div class="msg-header-status">${isOnline?'<svg fill="var(--green-600)" viewBox="0 0 10 10" width="8" height="8"><circle cx="5" cy="5" r="5"/></svg> Online now':'Psychiatrist'}</div></div>
      <div class="msg-header-actions">
        <button class="icon-btn" onclick="showToast('Video call starting...')"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="15" height="15"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg></button>
        <button class="icon-btn" onclick="showToast('Calling...')"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="15" height="15"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 8.77 19.79 19.79 0 01.22 2.18 2 2 0 012.18 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 7.91a16 16 0 006.08 6.08l1.08-.65a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg></button>
      </div>
    </div>
    <div class="msg-body" id="msg-body-content">
      ${msgs.map(m=>`<div class="msg-bubble-wrap${m.from==='me'?' mine':''}">
        ${m.from==='them'?`<div class="msg-bubble-avatar"><img src="${avatarUrl}" alt="${name} avatar"/></div>`:''}
        <div><div class="msg-bubble ${m.from==='me'?'mine':'theirs'}">${m.text}</div><div class="msg-time-text ${m.from==='me'?'mine-time':''}">${m.time}</div></div>
      </div>`).join('')}
    </div>
    <div class="msg-input-area">
      <button class="icon-btn" onclick="showToast('Attach file')"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="14" height="14"><path d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l9.19-9.19a4 4 0 015.66 5.66l-9.2 9.19a2 2 0 01-2.83-2.83l8.49-8.48"/></svg></button>
      <input type="text" class="msg-input" id="msg-input-field" placeholder="Write a message..." onkeydown="if(event.key==='Enter')sendMsg('${name}','${initial}','${color}')">
      <button class="msg-send-btn" onclick="sendMsg('${name}','${initial}','${color}')"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="14" height="14"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg></button>
    </div>`;
  scrollMsgs();
}
function sendMsg(docName,initial,color){
  const inp=document.getElementById('msg-input-field');
  if(!inp||!inp.value.trim()) return;
  const text=inp.value.trim();inp.value='';
  const body=document.getElementById('msg-body-content');
  const now=new Date().toLocaleTimeString('en-US',{hour:'2-digit',minute:'2-digit'});
  body.insertAdjacentHTML('beforeend',`<div class="msg-bubble-wrap mine"><div><div class="msg-bubble mine">${text}</div><div class="msg-time-text mine-time">${now}</div></div></div>`);
  scrollMsgs();
  const avatarUrl=getDoctorAvatar(docName);
  setTimeout(()=>{
    body.insertAdjacentHTML('beforeend',`<div class="msg-bubble-wrap"><div class="msg-bubble-avatar"><img src="${avatarUrl}" alt="${docName} avatar"/></div><div><div class="msg-bubble theirs">Thank you for your message! I'll get back to you shortly. Take care, Tom.</div><div class="msg-time-text">${new Date().toLocaleTimeString('en-US',{hour:'2-digit',minute:'2-digit'})}</div></div></div>`);
    scrollMsgs();
  },1200);
}
function scrollMsgs(){const b=document.getElementById('msg-body-content');if(b) b.scrollTop=b.scrollHeight;}

function filterMessageThreads(){
  const queryEl=document.getElementById('msg-search');
  if(!queryEl) return;
  const query=queryEl.value.trim().toLowerCase();
  document.querySelectorAll('#page-messages .msg-thread').forEach(thread=>{
    const name=thread.querySelector('.msg-thread-name')?.textContent.trim().toLowerCase()||'';
    const preview=thread.querySelector('.msg-thread-preview')?.textContent.trim().toLowerCase()||'';
    thread.style.display = (!query || name.includes(query) || preview.includes(query)) ? '' : 'none';
  });
}

// ===== TRIAGE =====
const questions=[
  {q:"Over the last 2 weeks, how often have you been bothered by feeling down or hopeless?",hint:"PHQ-9 · Question 1 of 5",options:[{label:"Not at all — Okay naman ako",score:0},{label:"Several days — minsan lang",score:1},{label:"More than half the days",score:2},{label:"Nearly every day — palagi na",score:3}]},
  {q:"How often have you felt little interest or pleasure in things you normally enjoy?",hint:"PHQ-9 · Question 2 of 5",options:[{label:"Not at all",score:0},{label:"Several days",score:1},{label:"More than half the days",score:2},{label:"Nearly every day",score:3}]},
  {q:"How often have you been feeling nervous, anxious, or on edge?",hint:"GAD-7 · Question 3 of 5",options:[{label:"Not at all — chill lang",score:0},{label:"Several days — may konti",score:1},{label:"More than half the days",score:2},{label:"Nearly every day — lagi na",score:3}]},
  {q:"Have you had trouble falling or staying asleep?",hint:"PHQ-9 · Question 4 of 5",options:[{label:"Not at all — tulog nang maayos",score:0},{label:"Several days",score:1},{label:"More than half the days",score:2},{label:"Nearly every day",score:3}]},
  {q:"Have you had thoughts of hurting yourself or feeling like things would be better without you?",hint:"This is important — please answer honestly. You're safe here.",options:[{label:"Not at all — wala",score:0},{label:"Occasionally — ilang beses",score:1},{label:"Often — medyo madalas",score:2},{label:"Every day — oo, palagi",score:3}]}
];
let currentQ=0,totalScore=0,selectedAnswer=null,phq9Score=0,gad7Score=0,answerIndexes=[];
const GEMINI_API_KEY = {!! json_encode(env('EXPO_PUBLIC_GEMINI_API_KEY','')) !!};
const GEMINI_MODEL = {!! json_encode(env('EXPO_PUBLIC_GEMINI_MODEL','gemini-2.0-flash')) !!};
const GEMINI_URL = `https://generativelanguage.googleapis.com/v1beta/models/${GEMINI_MODEL}:generateContent`;
const GEMINI_CHATBOT_API_KEY = GEMINI_API_KEY;
const GEMINI_CHATBOT_MODEL = 'gemini-2.0-flash';
const GEMINI_CHATBOT_URL = `https://generativelanguage.googleapis.com/v1beta/models/${GEMINI_CHATBOT_MODEL}:generateContent`;
const CHATBOT_SYSTEM_INSTRUCTION = 'You are Gentle Talk Companion, a warm and empathetic mental wellness support assistant for patients. Keep your tone supportive, non-judgmental, and comforting. Help with coping strategies, feelings, self-care reminders, and gentle encouragement. Do not provide medical diagnoses. Respond in short, reassuring paragraphs.';
const questionScales=[{scale:'phq9'},{scale:'phq9'},{scale:'gad7'},{scale:'phq9'},{scale:'phq9'}];
let chatbotWidgetOpen=false;
function openChatbot(){
  openChatbotWidget();
}
function toggleChatbotWidget(){
  chatbotWidgetOpen ? closeChatbotWidget() : openChatbotWidget();
}
function openChatbotWidget(){
  const widget=document.getElementById('chatbot-widget-window');
  const button=document.getElementById('chatbot-toggle-btn');
  if(!widget) return;
  widget.classList.add('open');
  if(button) button.style.display='none';
  chatbotWidgetOpen=true;
  makeChatbotDraggable();
  initChatbotPage();
  renderChatbotMessages();
  setTimeout(scrollChatbot,50);
}
function closeChatbotWidget(){
  const widget=document.getElementById('chatbot-widget-window');
  const button=document.getElementById('chatbot-toggle-btn');
  if(!widget) return;
  widget.classList.remove('open');
  if(button) button.style.display='flex';
  chatbotWidgetOpen=false;
}
function makeChatbotDraggable(){
  const widget=document.getElementById('chatbot-widget');
  const handle=document.querySelector('.chatbot-window-header');
  if(!widget||!handle||handle.dataset.dragInit) return;
  handle.dataset.dragInit='1';
  let dragging=false, offsetX=0, offsetY=0;
  const clamp=(value,min,max)=>Math.max(min,Math.min(max,value));
  const startDrag=(clientX,clientY)=>{
    const rect=widget.getBoundingClientRect();
    offsetX=clientX-rect.left;
    offsetY=clientY-rect.top;
    dragging=true;
    widget.style.right='auto';
    widget.style.bottom='auto';
    widget.style.left=`${rect.left}px`;
    widget.style.top=`${rect.top}px`;
    widget.style.position='fixed';
    handle.classList.add('grabbing');
    document.body.style.userSelect='none';
  };
  const moveDrag=(clientX,clientY)=>{
    if(!dragging) return;
    const x=clamp(clientX-offsetX,0,window.innerWidth-widget.offsetWidth);
    const y=clamp(clientY-offsetY,0,window.innerHeight-widget.offsetHeight);
    widget.style.left=`${x}px`;
    widget.style.top=`${y}px`;
  };
  const stopDrag=()=>{
    if(!dragging) return;
    dragging=false;
    handle.classList.remove('grabbing');
    document.body.style.userSelect='';
  };
  handle.addEventListener('mousedown', e=>{if(e.button!==0) return;startDrag(e.clientX,e.clientY);});
  window.addEventListener('mousemove', e=>moveDrag(e.clientX,e.clientY));
  window.addEventListener('mouseup', stopDrag);
  handle.addEventListener('touchstart', e=>{const touch=e.touches[0];if(!touch) return;startDrag(touch.clientX,touch.clientY);}, {passive:false});
  window.addEventListener('touchmove', e=>{if(!dragging) return;const touch=e.touches[0];if(touch){e.preventDefault();moveDrag(touch.clientX,touch.clientY);}}, {passive:false});
  window.addEventListener('touchend', stopDrag);
}
function getCurrentTime(){return new Date().toLocaleTimeString('en-US',{hour:'2-digit',minute:'2-digit'});}
function renderChatbotMessages(){
  const body=document.getElementById('chatbot-body');
  if(!body) return;
  body.innerHTML=chatbotHistory.map(msg=>`<div class="chatbot-bubble ${msg.from}"><div>${msg.text}</div><div class="chatbot-meta">${msg.time}</div></div>`).join('');
  scrollChatbot();
}
async function sendChatbotMessage(){
  const input=document.getElementById('chatbot-input');
  if(!input) return;
  const text=input.value.trim();
  if(!text) return;
  input.value='';
  chatbotHistory.push({from:'user',text,time:getCurrentTime()});
  renderChatbotMessages();
  appendChatbotMessage({from:'assistant',text:'...',time:'...'},true);
  try{
    const response=await fetchChatbotResponse(text);
    const reply=response||'Im sorry you are feeling that way. You do not have to carry it alone. Tell me what is happening, and let us figure it out together.';
    chatbotHistory.push({from:'assistant',text:reply,time:getCurrentTime()});
  }catch(e){
    chatbotHistory.push({from:'assistant',text:'I’m sorry, something went wrong. Please try again soon.',time:getCurrentTime()});
  }
  renderChatbotMessages();
}
function appendChatbotMessage(message,isLoading){
  const body=document.getElementById('chatbot-body');
  if(!body) return;
  if(isLoading){
    body.insertAdjacentHTML('beforeend',`<div class="chatbot-bubble assistant" id="chatbot-loading">Typing…</div>`);
    scrollChatbot();
    return;
  }
  const loader=document.getElementById('chatbot-loading');
  if(loader) loader.remove();
}
async function fetchChatbotResponse(userText){
  if(!GEMINI_CHATBOT_API_KEY) return null;
  const controller=new AbortController();
  const timeout=setTimeout(()=>controller.abort(),15000);
  try{
    const response=await fetch(`${GEMINI_CHATBOT_URL}?key=${GEMINI_CHATBOT_API_KEY}`,{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      signal:controller.signal,
      body:JSON.stringify({
        systemInstruction:{parts:[{text:CHATBOT_SYSTEM_INSTRUCTION}]},
        contents:[{parts:[{text:userText}]}],
        generationConfig:{temperature:0.4,maxOutputTokens:220}
      })
    });
    if(!response.ok) return null;
    const data=await response.json();
    const raw=data?.candidates?.[0]?.content?.parts?.[0]?.text;
    return raw?.trim()||null;
  }catch{return null;}finally{clearTimeout(timeout);}
}
let chatbotHistory=[{from:'assistant',text:'Hi there! I’m Gentle Talk, your companion for today. How can I support you?',time:getCurrentTime()}];
function initChatbotPage(){
  renderChatbotMessages();
  const input=document.getElementById('chatbot-input');
  if(input && !input.dataset.chatbotListener){
    input.dataset.chatbotListener='1';
    input.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();sendChatbotMessage();}});
  }
}
function scrollChatbot(){const b=document.getElementById('chatbot-body');if(b)b.scrollTop=b.scrollHeight;}
function openTriage(){currentQ=0;totalScore=0;selectedAnswer=null;phq9Score=0;gad7Score=0;answerIndexes=[];renderQuestion();openModal('triage-modal');document.getElementById('modal-footer').style.display='flex';}
function renderQuestion(){
  const q=questions[currentQ];
  document.getElementById('progress-fill').style.width=((currentQ+1)/(questions.length+1)*100)+'%';
  selectedAnswer=null;document.getElementById('next-btn').disabled=true;
  document.getElementById('triage-content').innerHTML=`<div class="question-text">${q.q}</div><div class="question-hint">${q.hint}</div><div class="answer-options">${q.options.map((o,i)=>`<button class="answer-btn" onclick="selectAnswer(this,${o.score},${i})"><div class="answer-score">${i}</div>${o.label}</button>`).join('')}</div>`;
}
function selectAnswer(btn,score,index){document.querySelectorAll('.answer-btn').forEach(b=>b.classList.remove('selected'));btn.classList.add('selected');selectedAnswer=score;document.getElementById('next-btn').disabled=false;answerIndexes[currentQ]=index;}
function nextQuestion(){
  totalScore+=selectedAnswer;
  if(questionScales[currentQ].scale==='phq9') phq9Score+=selectedAnswer;
  else if(questionScales[currentQ].scale==='gad7') gad7Score+=selectedAnswer;
  currentQ++;
  if(currentQ>=questions.length) showResult();
  else renderQuestion();
}
function setLoadingState(){
  document.getElementById('triage-content').innerHTML=`<div style="text-align:center;padding:40px 0;color:var(--gray-500);font-size:14px;">Generating your mental health check-in plan…</div>`;
}
function getSeverityColor(level){
  if(level==='Severe') return 'var(--red-600)';
  if(level==='Moderate') return '#ea580c';
  if(level==='Mild') return 'var(--amber-600)';
  return 'var(--green-600)';
}
function getSeverityBackground(level){
  if(level==='Severe') return 'var(--red-100)';
  if(level==='Moderate') return '#ffedd5';
  if(level==='Mild') return 'var(--amber-100)';
  return 'var(--green-100)';
}
function buildPrompt(scores,answers){
  return JSON.stringify({
    phq9_score:scores.phq9.score,
    phq9_raw_max:scores.phq9.max,
    phq9_band:scores.phq9.band,
    gad7_score:scores.gad7.score,
    gad7_raw_max:scores.gad7.max,
    gad7_band:scores.gad7.band,
    phq9_display_score:scores.phq9.display,
    gad7_display_score:scores.gad7.display,
    self_harm:scores.selfHarmFlag,
    phq9_item9_answer:answers[4] ?? 0,
    answers
  });
}
function phq9Band(score){
  if(score>=15) return 'Severe';
  if(score>=10) return 'Moderate';
  if(score>=5) return 'Mild';
  return 'Minimal';
}
function gad7Band(score){
  if(score>=15) return 'Severe';
  if(score>=10) return 'Moderate';
  if(score>=5) return 'Mild';
  return 'Minimal';
}
function severityFloor(scores){
  if(scores.selfHarmFlag || scores.phq9.score>=15) return 'Severe';
  if(scores.phq9.score>=10) return 'Moderate';
  if(scores.phq9.score>=5) return 'Mild';
  return 'Minimal';
}
const SEVERITY_ORDER=['Minimal','Mild','Moderate','Severe'];
function clampToFloor(plan,scores){
  const floor=severityFloor(scores);
  const level=SEVERITY_ORDER.indexOf(plan.severity_level)>=SEVERITY_ORDER.indexOf(floor)?plan.severity_level:floor;
  return {
    ...plan,
    severity_level:level,
    recommend_professional:plan.recommend_professional || SEVERITY_ORDER.indexOf(level)>=SEVERITY_ORDER.indexOf('Severe')
  };
}
function crisisPlan(){
  return {
    severity_level:'Severe',
    recommend_professional:true,
    personalized_message:'Your answers suggest you may be going through something really painful right now, and you don\'t have to face it alone. Please reach out to one of the hotlines below or a trusted professional — support is available right now.',
    action_steps:['Call a crisis hotline below — they are free, confidential, and available now.','Reach out to someone you trust and let them stay with you.','If you are in immediate danger, contact local emergency services.'],
    source:'crisis'
  };
}
function fallbackPlan(scores){
  const severity=severityFloor(scores);
  const needsProfessional=severity==='Moderate' || severity==='Severe';
  return {
    severity_level:severity,
    recommend_professional:needsProfessional,
    personalized_message:severity==='Severe'?"Thank you for checking in with yourself today. Your responses suggest you've been carrying a lot lately, and speaking with a professional could really help.":severity==='Moderate'?"You may be experiencing more stress than usual. A few supportive steps and a conversation with a professional could help you feel better.":severity==='Mild'?"Thanks for checking in. Small, steady steps can make a real difference in how you feel.":"You're doing well today. Keep using daily check-ins and supportive habits to stay on track.",
    action_steps:severity==='Severe'?['Consider reaching out to a licensed mental-health professional.','Talk to someone you trust about how you\'ve been feeling.','Keep a simple daily routine for sleep, meals, and movement.']:severity==='Moderate'?['Try one small coping strategy today, like breathing or a short walk.','Reach out to a trusted person and share how you\'re feeling.','Consider booking a consultation if this keeps up.']:['Practice 5 minutes of mindful, slow breathing.','Take a short walk outdoors or somewhere calming.','Note one thing you\'re grateful for today.'],
    source:'fallback'
  };
}
function offlinePlan(scores){
  const hardCrisis=scores.selfHarmFlag || scores.phq9.score>=20 || scores.gad7.score>=15;
  return hardCrisis?crisisPlan():clampToFloor(fallbackPlan(scores),scores);
}
function parsePlan(raw){
  if(!raw || typeof raw!=='object') return null;
  const p=raw;
  const level=p.severity_level;
  if(level!=='Minimal' && level!=='Mild' && level!=='Moderate' && level!=='Severe') return null;
  if(!Array.isArray(p.action_steps) || typeof p.personalized_message!=='string') return null;
  return {
    severity_level:level,
    recommend_professional:Boolean(p.recommend_professional),
    personalized_message:String(p.personalized_message),
    action_steps:p.action_steps.map(String),
    source:'gemini'
  };
}
function safeParseJson(text){
  try{return JSON.parse(text);}catch{return null;}
}
async function generateAssessmentPlan(scores,answers){
  if(!GEMINI_API_KEY) return offlinePlan(scores);
  try{
    setLoadingState();
    const controller=new AbortController();
    const timeout=setTimeout(()=>controller.abort(),12000);
    const response=await fetch(`${GEMINI_URL}?key=${GEMINI_API_KEY}`,{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      signal:controller.signal,
      body:JSON.stringify({
        systemInstruction:{parts:[{text:'You are a warm, clinically-informed AI assistant for a mental-health screening app. You are given a patient\'s pre-calculated PHQ-9 (depression) and GAD-7 (anxiety) scores, their de-identified answer indices (0-3 per item), and a self_harm flag derived from PHQ-9 item 9 (thoughts of being better off dead or of self-harm). Interpret the WHOLE picture empathetically — weigh the overall scores AND the self-harm signal together, not any single number — and suggest gentle, practical next steps. If self_harm is true, take it seriously regardless of how low the total scores are: pick a higher severity, set recommend_professional to true, and gently guide the person toward immediate human support and the crisis resources shown in the app. Calibrate your tone to the severity — do not use alarming, crisis-level language for mild presentations. You are a screening aid, NOT a diagnosis. Never diagnose. Respond ONLY with a JSON object exactly matching this structure: {"severity_level":"Minimal"|"Mild"|"Moderate"|"Severe","recommend_professional":true|false,"personalized_message":"a warm, empathetic 2-sentence summary of their current state","action_steps":["step 1","step 2","step 3"]'}]},
        contents:[{parts:[{text:buildPrompt(scores,answers)}]}],
        generationConfig:{responseMimeType:'application/json',temperature:0.2}
      })
    }).finally(()=>clearTimeout(timeout));
    if(!response.ok) return offlinePlan(scores);
    const data=await response.json();
    const text=data?.candidates?.[0]?.content?.parts?.[0]?.text;
    if(!text) return offlinePlan(scores);
    const parsed=parsePlan(safeParseJson(text));
    if(!parsed) return offlinePlan(scores);
    const floored=clampToFloor(parsed,scores);
    return scores.selfHarmFlag?{...floored,recommend_professional:true}:floored;
  }catch{return offlinePlan(scores);}
}
function renderPlan(plan,phq9Scaled,gad7Scaled){
  const color=getSeverityColor(plan.severity_level);
  const bgColor=getSeverityBackground(plan.severity_level);
  const hotlineSection=(plan.severity_level==='Moderate' || plan.severity_level==='Severe')?`<div class="info-box red" style="margin-top:20px;">
      <div style="font-weight:700;margin-bottom:8px;">Crisis & support hotlines</div>
      <div style="font-size:13px;line-height:1.6;">NCMH Crisis Hotline · 1553 · 24/7 national support</div>
      <div style="font-size:13px;line-height:1.6;">DOH Health Helpline · 1555 · 24/7 mental health support</div>
      <div style="font-size:13px;line-height:1.6;">Hopeline Philippines · 8804-HOPE · 24/7 crisis support</div>
    </div>`:'';
  const levelActions=[];
  if(plan.severity_level==='Moderate'){
    levelActions.push(`<button class="result-action-btn" style="border-color:${color};color:${color};margin-right:8px;" onclick="showPage('lifestyle',null);closeModal('triage-modal')">Unwind Tips</button>`);
    levelActions.push(`<button class="result-action-btn" style="border-color:${color};color:${color};" onclick="showPage('doctors',null);closeModal('triage-modal')">Book Appointment</button>`);
  } else if(plan.severity_level==='Severe'){
    levelActions.push(`<button class="result-action-btn" style="border-color:${color};color:${color};margin-right:8px;" onclick="showPage('doctors',null);closeModal('triage-modal')">Book Appointment</button>`);
    levelActions.push(`<button class="result-action-btn" style="border-color:${color};color:${color};" onclick="closeModal('triage-modal')">View Hotlines</button>`);
  } else {
    levelActions.push(`<button class="result-action-btn" style="border-color:${color};color:${color}" onclick="closeModal('triage-modal')">Done</button>`);
  }
  if(plan.recommend_professional && plan.severity_level!=='Severe'){
    levelActions.push(`<button class="result-action-btn" style="border-color:${color};color:${color};margin-left:8px;" onclick="showPage('doctors',null);closeModal('triage-modal')">Find a Doctor</button>`);
  }
  return `<div class="result-card"><div class="score-display-grid"><div class="score-card"><div class="score-label">PHQ-9<br>Depression</div><div class="score-value" style="color:${color}">${phq9Scaled}</div><div class="score-max">/ 27</div></div><div class="score-card"><div class="score-label">GAD-7<br>Anxiety</div><div class="score-value" style="color:${color}">${gad7Scaled}</div><div class="score-max">/ 21</div></div></div><div class="result-icon-wrap" style="background:${bgColor}"><svg fill="none" stroke="${color}" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/></svg></div><div class="result-level-name" style="color:${color}">${plan.severity_level}</div><div class="result-desc">${plan.personalized_message}</div><div class="result-steps-box">${plan.action_steps.map(s=>`<div class="result-step"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>${s}</div>`).join('')}</div>${hotlineSection}${plan.recommend_professional && plan.severity_level==='Severe'?`<div class="info-box red" style="margin-top:16px;">Professional support is recommended based on your responses.</div>`:''}<div class="result-actions">${levelActions.join('')}</div></div>`;
}
async function showResult(){
  document.getElementById('progress-fill').style.width='100%';
  document.getElementById('modal-footer').style.display='none';
  const phq9Scaled=Math.round(phq9Score * 2.25);
  const gad7Scaled=Math.round(gad7Score * 7);
  const scores={
    phq9:{score:phq9Scaled,max:27,display:phq9Scaled,band:phq9Band(phq9Scaled)},
    gad7:{score:gad7Scaled,max:21,display:gad7Scaled,band:gad7Band(gad7Scaled)},
    selfHarmFlag:(answerIndexes[4] ?? 0) > 0
  };
  setLoadingState();
  const plan=await generateAssessmentPlan(scores,answerIndexes.map(i=>i ?? 0));
  document.getElementById('triage-content').innerHTML=renderPlan(plan,phq9Scaled,gad7Scaled);
  // update status page to reflect new assessment (non-destructive)
  try{applyAssessmentResult(scores,plan,phq9Scaled,gad7Scaled)}catch(e){console.error(e)}
}

function getTodayAssessmentTotals(){
  const todayKey=new Date().toLocaleDateString(undefined,{month:'long',day:'numeric',year:'numeric'});
  let totalPhq=0, totalGad=0;
  document.querySelectorAll('#assessment-history .assessment-entry').forEach(entry=>{
    const dateEl=entry.querySelector('.assess-date');
    if(!dateEl) return;
    const dateText=dateEl.textContent.split(' · ')[0].trim();
    if(dateText!==todayKey) return;
    entry.querySelectorAll('.assess-score-badge').forEach(badge=>{
      const text=badge.textContent.trim();
      const match=text.match(/^(PHQ|GAD)\s+(\d+)/);
      if(!match) return;
      if(match[1]==='PHQ') totalPhq+=parseInt(match[2],10)||0;
      if(match[1]==='GAD') totalGad+=parseInt(match[2],10)||0;
    });
  });
  return {totalPhq,totalGad};
}

function applyAssessmentResult(scores,plan,phq9Scaled,gad7Scaled){
  // update today's date
  const todayEl=document.getElementById('today-assess-date');
  if(todayEl){
    const d=new Date();
    todayEl.textContent=d.toLocaleDateString(undefined,{month:'long',day:'numeric',year:'numeric'});
  }

  // update score fills and values
  const phqFill=document.getElementById('phq-fill-today');
  const gadFill=document.getElementById('gad-fill-today');
  const phqVal=document.getElementById('phq-val-today');
  const gadVal=document.getElementById('gad-val-today');
  if(phqFill) phqFill.style.width=Math.round((phq9Scaled/27)*100)+'%';
  if(gadFill) gadFill.style.width=Math.round((gad7Scaled/21)*100)+'%';
  if(phqVal) phqVal.textContent=phq9Scaled+' / 27';
  if(gadVal) gadVal.textContent=gad7Scaled+' / 21';

  // update triage active level
  ['minimal','mild','moderate','severe'].forEach(l=>{const el=document.getElementById('triage-'+l); if(el) el.classList.remove('active-level')});
  const levelId='triage-'+((plan.severity_level||'Minimal').toLowerCase());
  const activeEl=document.getElementById(levelId);
  if(activeEl) activeEl.classList.add('active-level');

  // update wellness note
  const note=document.getElementById('wellness-note');
  if(note){
    note.className='info-box';
    if(plan.severity_level==='Severe') note.classList.add('red');
    else if(plan.severity_level==='Moderate') note.classList.add('amber');
    else if(plan.severity_level==='Mild') note.classList.add('amber');
    else note.classList.add('green');
    note.innerHTML=`<svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg><div><strong>You're at ${plan.severity_level} level.</strong> ${plan.personalized_message}</div>`;
  }

  const todayStatus=document.getElementById('today-assess-status');
  if(todayStatus){
    todayStatus.style.color=(plan.severity_level==='Severe'? 'var(--red-600)': plan.severity_level==='Moderate' ? '#ea580c' : plan.severity_level==='Mild' ? 'var(--amber-600)' : 'var(--green-600)');
    todayStatus.innerHTML=`<svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="13" height="13"><polyline points="20 6 9 17 4 12"/></svg> Completed · ${plan.severity_level} level · ${plan.personalized_message}`;
  }

  const phqFillWellness=document.getElementById('phq-fill-wellness');
  const gadFillWellness=document.getElementById('gad-fill-wellness');
  const phqValWellness=document.getElementById('phq-val-wellness');
  const gadValWellness=document.getElementById('gad-val-wellness');
  if(phqFillWellness) phqFillWellness.style.width=Math.round((phq9Scaled/27)*100)+'%';
  if(gadFillWellness) gadFillWellness.style.width=Math.round((gad7Scaled/21)*100)+'%';
  if(phqValWellness) phqValWellness.textContent=phq9Scaled+' / 27';
  if(gadValWellness) gadValWellness.textContent=gad7Scaled+' / 21';

  // prepend to assessment history
  const hist=document.getElementById('assessment-history');
  if(hist){
    const d=new Date();
    const dateStr=d.toLocaleDateString(undefined,{month:'long',day:'numeric',year:'numeric'})+' · Today';
    const sev=(plan.severity_level||'Minimal');
    const dotLetter=sev.charAt(0).toUpperCase();
    const dotClass=sev.toLowerCase();
    const phqBadge=`<span class="assess-score-badge" style="background:${getSeverityBackground(sev)};color:${getSeverityColor(sev)}">PHQ ${phq9Scaled}</span>`;
    const gadBadge=`<span class="assess-score-badge" style="background:var(--amber-100);color:#78350f;">GAD ${gad7Scaled}</span>`;
    const entry=document.createElement('div');
    entry.className='assessment-entry';
    entry.innerHTML=`<div class="assess-dot ${dotClass}">${dotLetter}</div><div class="assess-body"><div class="assess-date">${dateStr}</div><div class="assess-level-row"><div class="assess-level" style="color:${getSeverityColor(sev)}">${sev}</div><div class="assess-scores">${phqBadge}${gadBadge}</div></div><div class="assess-note">${plan.personalized_message}</div></div>`;
    if(hist.firstChild) hist.insertBefore(entry,hist.firstChild); else hist.appendChild(entry);
    while(hist.children.length>10) hist.removeChild(hist.lastChild);
  }

  const todayTotals=getTodayAssessmentTotals();
  const totalPhq=todayTotals.totalPhq;
  const totalGad=todayTotals.totalGad;
  if(phqFill) phqFill.style.width=Math.min(100,Math.round((totalPhq/27)*100))+'%';
  if(gadFill) gadFill.style.width=Math.min(100,Math.round((totalGad/21)*100))+'%';
  if(phqVal) phqVal.textContent=totalPhq+' / 27';
  if(gadVal) gadVal.textContent=totalGad+' / 21';
}

// ===== MISC =====
let toastTimer;
function showToast(msg){const t=document.getElementById('toast');t.textContent=msg;t.classList.add('show');clearTimeout(toastTimer);toastTimer=setTimeout(()=>t.classList.remove('show'),2500);}

// Init — open first message thread
window.addEventListener('load',()=>{
  setTimeout(()=>document.querySelectorAll('.score-fill[data-target]').forEach(el=>el.style.width=el.dataset.target),200);
  const ft=document.querySelector('#page-messages .msg-thread');
  if(ft) ft.click();
  const msgSearch=document.getElementById('msg-search');
  if(msgSearch) msgSearch.addEventListener('input',filterMessageThreads);
  initChatbotPage();
});
</script>
</body>
</html>


