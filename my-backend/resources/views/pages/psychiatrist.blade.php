<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GentleTalk — Doctor Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --blue-dark: #191C78;
  --blue-mid: #1B427E;
  --blue-600: #2563EB;
  --green: #20A854;
  --white: #FFFFFF;
  --gray-50: #F8FAFC;
  --gray-100: #EEF1FB;
  --gray-200: #E5E5E5;
  --gray-300: #C5C5C8;
  --gray-400: #94A3B8;
  --gray-500: #64748B;
  --gray-600: #475569;
  --gray-700: #334155;
  --gray-800: #1E293B;
  --blue-accent: #1266FA;
  --blue-soft: #6D9BE3;
  --blue-lighter: #B6B7E4;
  --bg-gradient-start: #EEF1FB;
  --bg-gradient-end: #FFFFFF;
  --sidebar-width: 240px;
  --topbar-height: 64px;
  --shadow-sm: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
  --shadow-md: 0 4px 16px rgba(25,28,120,0.08);
  --shadow-lg: 0 8px 32px rgba(25,28,120,0.12);
  --radius: 12px;
  --radius-sm: 8px;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Inter',sans-serif;background:linear-gradient(160deg,var(--bg-gradient-start) 0%,var(--bg-gradient-end) 100%);color:var(--gray-800);min-height:100vh;overflow-x:hidden;}

/* ===== SIDEBAR ===== */
.sidebar{
  width:var(--sidebar-width);
  background:var(--white);
  border-right:1px solid var(--gray-200);
  position:fixed;top:0;left:0;height:100vh;
  display:flex;flex-direction:column;
  z-index:100;
  box-shadow:2px 0 8px rgba(25,28,120,0.04);
}
.sidebar-logo{
  padding:20px 20px 16px;
  display:flex;align-items:center;gap:10px;
  border-bottom:1px solid var(--gray-100);
}
.sidebar-logo img.logo-img{width:40px;height:40px;object-fit:contain;display:block;}
.logo-text{font-size:18px;font-weight:700;color:#1E4075;}
.logo-text span{color:#6C9BE9;}
.doctor-card{
  margin:14px 12px;padding:12px;
  background:var(--gray-50);border:1px solid var(--gray-200);
  border-radius:var(--radius-sm);display:flex;align-items:center;gap:10px;
}
.doctor-avatar-img{
  width:44px;height:44px;border-radius:50%;
  background:linear-gradient(135deg,#e0e7ff,#c7d2fe);
  display:flex;align-items:center;justify-content:center;
  flex-shrink:0;overflow:hidden;
}
.doctor-avatar-img img{width:100%;height:100%;object-fit:cover;}
.doctor-card-info .name{font-size:13px;font-weight:700;color:var(--blue-dark);}
.doctor-card-info .role{font-size:11.5px;color:var(--gray-500);margin-top:1px;}
.doctor-card-info .status{display:flex;align-items:center;gap:5px;font-size:11px;color:var(--green);font-weight:600;margin-top:3px;}
.status-dot{width:7px;height:7px;border-radius:50%;background:var(--green);}
.nav{padding:8px 10px;flex:1;overflow-y:auto;}
.nav-item{
  display:flex;align-items:center;gap:11px;
  padding:10px 12px;border-radius:var(--radius-sm);
  cursor:pointer;color:var(--gray-600);
  font-size:13.5px;font-weight:500;margin-bottom:2px;
  transition:all .15s;border:none;background:none;width:100%;text-align:left;
  font-family:'Inter',sans-serif;position:relative;
}
.nav-item:hover{background:var(--gray-100);color:var(--blue-dark);}
.nav-item.active{background:var(--blue-accent);color:white;font-weight:600;}
.nav-item.active svg{stroke:white;opacity:1;}
.nav-item svg{opacity:.55;flex-shrink:0;}
.nav-item.active svg{opacity:1;}
.nav-item:hover svg{opacity:.85;}
.sidebar-logout{padding:12px 10px;border-top:1px solid var(--gray-100);}
.logout-btn{
  display:flex;align-items:center;gap:10px;padding:10px 12px;
  border-radius:var(--radius-sm);cursor:pointer;color:var(--gray-500);
  font-size:13.5px;font-weight:500;transition:all .15s;
  border:none;background:none;width:100%;text-align:left;font-family:'Inter',sans-serif;
}
.logout-btn:hover{background:var(--gray-100);color:var(--gray-800);}

/* ===== MAIN ===== */
.main{margin-left:var(--sidebar-width);min-height:100vh;flex:1;width:auto;display:flex;flex-direction:column;}
.content{padding:32px 36px;width:100%;max-width:none;flex:1;}

/* ===== PAGE HEADER ===== */
.page-header{margin-bottom:28px;}
.page-title{font-size:26px;font-weight:700;color:var(--blue-dark);margin-bottom:4px;}
.page-subtitle{font-size:14px;color:var(--gray-500);}

/* ===== STAT CARDS ===== */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px;}
.stat-card{
  background:var(--white);border-radius:var(--radius);padding:20px 22px;
  border:1px solid var(--gray-200);box-shadow:var(--shadow-sm);transition:box-shadow .2s;
}
.stat-card:hover{box-shadow:var(--shadow-md);}
.stat-num{font-size:28px;font-weight:700;color:var(--blue-dark);margin-bottom:3px;line-height:1;}
.stat-num.green{color:var(--green);}
.stat-label{font-size:11.5px;font-weight:600;color:var(--gray-500);text-transform:uppercase;letter-spacing:.4px;margin-bottom:8px;}
.stat-change{font-size:11.5px;font-weight:500;display:flex;align-items:center;gap:4px;}
.stat-change.up{color:var(--green);}
.stat-change.neutral{color:var(--gray-400);}
.stat-change.link{color:var(--blue-accent);cursor:pointer;font-weight:600;}
.stat-change.link:hover{text-decoration:underline;}

/* ===== PANELS ===== */
.panel{display:none;animation:fadeIn .2s ease;width:100%;}
.panel.active{display:block;width:100%;}
@keyframes fadeIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}

/* ===== DASHBOARD ===== */
.dashboard-grid{display:grid;grid-template-columns:1fr 1fr 320px;gap:18px;}
.card{background:var(--white);border-radius:var(--radius);border:1px solid var(--gray-200);box-shadow:var(--shadow-sm);overflow:hidden;}
.card-header{padding:18px 20px 14px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--gray-100);}
.card-title{font-size:14px;font-weight:700;color:var(--blue-dark);}
.card-link{font-size:12px;font-weight:600;color:var(--green);cursor:pointer;background:none;border:none;font-family:'Inter',sans-serif;}
.card-link:hover{text-decoration:underline;}
.schedule-list{padding:0;}
.schedule-row{display:flex;align-items:center;gap:14px;padding:13px 20px;border-bottom:1px solid var(--gray-100);}
.schedule-row:last-child{border-bottom:none;}
.schedule-time{font-size:12px;font-weight:600;color:var(--gray-600);width:60px;flex-shrink:0;}
.schedule-patient{font-size:13px;font-weight:600;color:var(--blue-dark);}
.schedule-type{font-size:11px;color:var(--gray-400);}
.badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;}
.badge-confirmed{background:#dcfce7;color:#16a34a;}
.badge-pending{background:#fef3c7;color:#d97706;}
.badge-cancelled{background:#ffe4e6;color:#e11d48;}
.badge-inactive{background:#ffe4e6;color:#e11d48;}
.badge-active{background:#dcfce7;color:#16a34a;}
.badge-paid{background:#dcfce7;color:#16a34a;}
.badge-completed{background:#dbeafe;color:#1d4ed8;}
.overview-list{padding:0;}
.overview-row{padding:13px 20px;border-bottom:1px solid var(--gray-100);}
.overview-row:last-child{border-bottom:none;}
.overview-label{font-size:11.5px;color:var(--gray-500);margin-bottom:4px;}
.overview-val{font-size:22px;font-weight:700;color:var(--blue-dark);}
.overview-change{font-size:11px;color:var(--green);font-weight:600;margin-left:6px;}

/* ===== APPOINTMENTS ===== */
.tab-bar{display:flex;gap:0;border-bottom:2px solid var(--gray-200);margin-bottom:22px;}
.tab{padding:10px 18px;font-size:13px;font-weight:500;color:var(--gray-500);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;transition:all .15s;background:none;border-left:none;border-right:none;border-top:none;font-family:'Inter',sans-serif;}
.tab.active{color:var(--blue-accent);border-bottom-color:var(--blue-accent);font-weight:700;}
.tab:hover:not(.active){color:var(--blue-dark);}
.table-toolbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;}
.toolbar-left{font-size:13px;color:var(--gray-500);}
.toolbar-right{display:flex;gap:10px;align-items:center;}
.search-box{display:flex;align-items:center;gap:8px;background:var(--white);border:1px solid var(--gray-200);border-radius:var(--radius-sm);padding:8px 14px;min-width:200px;}
.search-box input{border:none;outline:none;font-size:13px;color:var(--gray-800);font-family:'Inter',sans-serif;background:none;flex:1;}
.search-box input::placeholder{color:var(--gray-300);}
.filter-btn{display:flex;align-items:center;gap:6px;padding:8px 14px;background:var(--white);border:1px solid var(--gray-200);border-radius:var(--radius-sm);font-size:13px;font-weight:500;color:var(--gray-600);cursor:pointer;font-family:'Inter',sans-serif;transition:all .15s;}
.filter-btn:hover{border-color:var(--blue-accent);color:var(--blue-accent);}
.data-table{width:100%;border-collapse:collapse;}
.data-table th{padding:10px 14px;text-align:left;font-size:11px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid var(--gray-200);background:var(--gray-50);}
.data-table td{padding:13px 14px;font-size:13px;color:var(--gray-800);border-bottom:1px solid var(--gray-100);vertical-align:middle;}
.data-table tr:hover td{background:var(--gray-50);}
.data-table tr:last-child td{border-bottom:none;}
.patient-cell{display:flex;align-items:center;gap:10px;}
.patient-initials{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:white;flex-shrink:0;overflow:hidden;position:relative;}
.patient-initials img{width:100%;height:100%;object-fit:cover;display:block;}
.patient-initials-text{display:flex;align-items:center;justify-content:center;width:100%;height:100%;}
.patient-sub{font-size:11.5px;color:var(--gray-400);}
.action-link{font-size:12.5px;font-weight:600;color:var(--blue-accent);cursor:pointer;background:none;border:none;font-family:'Inter',sans-serif;}
.action-link:hover{text-decoration:underline;}
.pagination{display:flex;align-items:center;gap:6px;padding:16px 0;justify-content:flex-end;}
.page-num{width:32px;height:32px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:500;cursor:pointer;border:1px solid var(--gray-200);background:var(--white);color:var(--gray-600);transition:all .15s;}
.page-num.active{background:var(--blue-accent);border-color:var(--blue-accent);color:white;font-weight:700;}
.page-num:hover:not(.active){background:var(--gray-50);}
.page-dots{color:var(--gray-400);font-size:13px;padding:0 4px;}

/* ===== SCHEDULE ===== */
.schedule-controls{display:flex;align-items:center;justify-content:flex-end;gap:10px;margin-bottom:22px;}
.view-btn{padding:9px 18px;border-radius:var(--radius-sm);font-size:13px;font-weight:600;cursor:pointer;border:1.5px solid var(--gray-200);background:var(--white);color:var(--gray-700);font-family:'Inter',sans-serif;transition:all .15s;}
.view-btn.active{background:var(--blue-dark);border-color:var(--blue-dark);color:white;}
.view-btn:hover:not(.active){border-color:var(--blue-dark);color:var(--blue-dark);}
.calendar-wrap{background:var(--white);border-radius:var(--radius);border:1px solid var(--gray-200);box-shadow:var(--shadow-sm);overflow:hidden;}
.calendar-header{padding:16px 20px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--gray-100);}
.cal-nav{display:flex;align-items:center;gap:8px;}
.cal-nav-btn{width:30px;height:30px;border-radius:6px;border:1px solid var(--gray-200);background:var(--white);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .15s;}
.cal-nav-btn:hover{background:var(--gray-100);}
.cal-week-label{font-size:14px;font-weight:700;color:var(--blue-dark);}
.calendar-grid{display:grid;grid-template-columns:64px repeat(7,1fr);border-top:1px solid var(--gray-100);}
.cal-day-header{padding:10px 8px;text-align:center;font-size:12px;font-weight:600;color:var(--gray-500);border-bottom:1px solid var(--gray-100);border-left:1px solid var(--gray-100);}
.cal-day-header.today-col{color:var(--blue-accent);}
.cal-day-num{width:28px;height:28px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;margin-top:2px;}
.cal-day-num.today{background:var(--blue-accent);color:white;}
.cal-time-col{border-right:1px solid var(--gray-100);}
.cal-time-slot{height:60px;padding:0 8px;display:flex;align-items:flex-start;padding-top:4px;}
.cal-time-label{font-size:11px;color:var(--gray-400);}
.cal-cell{border-left:1px solid var(--gray-100);border-bottom:1px solid var(--gray-100);height:60px;position:relative;padding:2px;}
.cal-event{position:absolute;left:4px;right:4px;border-radius:6px;padding:4px 7px;font-size:11px;font-weight:600;cursor:pointer;overflow:hidden;white-space:nowrap;text-overflow:ellipsis;transition:opacity .15s;}
.cal-event:hover{opacity:.85;}
.event-green{background:#dcfce7;color:#14532d;border-left:3px solid #16a34a;}
.event-blue{background:#dbeafe;color:#1e3a8a;border-left:3px solid #3b82f6;}
.event-yellow{background:#fef9c3;color:#713f12;border-left:3px solid #eab308;}
.event-purple{background:#f3e8ff;color:#581c87;border-left:3px solid #9333ea;}
.event-red{background:#ffe4e6;color:#881337;border-left:3px solid #e11d48;}
.cal-legend{display:flex;gap:16px;padding:12px 20px;border-top:1px solid var(--gray-100);}
.legend-item{display:flex;align-items:center;gap:6px;font-size:11.5px;color:var(--gray-600);}
.legend-dot{width:8px;height:8px;border-radius:50%;}

/* ===== EARNINGS ===== */
.earnings-top{display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:22px;}
.earnings-grid{display:grid;grid-template-columns:1fr 320px;gap:18px;margin-bottom:22px;}
.chart-area{background:var(--white);border-radius:var(--radius);border:1px solid var(--gray-200);box-shadow:var(--shadow-sm);padding:22px;}
.chart-title{font-size:14px;font-weight:700;color:var(--blue-dark);margin-bottom:20px;}
.chart-canvas-wrap{position:relative;height:180px;width:100%;}
.chart-svg{width:100%;height:100%;}
.donut-card{background:var(--white);border-radius:var(--radius);border:1px solid var(--gray-200);box-shadow:var(--shadow-sm);padding:22px;}
.donut-title{font-size:14px;font-weight:700;color:var(--blue-dark);margin-bottom:18px;}
.donut-wrap{display:flex;align-items:center;gap:24px;}
.donut-svg-wrap{flex-shrink:0;position:relative;width:130px;height:130px;}
.donut-center{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;}
.donut-center-val{font-size:16px;font-weight:700;color:var(--blue-dark);}
.donut-center-label{font-size:10px;color:var(--gray-400);margin-top:1px;}
.donut-legend{flex:1;}
.donut-legend-item{display:flex;align-items:center;gap:8px;margin-bottom:10px;}
.donut-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;}
.donut-legend-label{font-size:12px;color:var(--gray-700);}
.donut-legend-val{font-size:12px;font-weight:700;color:var(--blue-dark);margin-left:auto;}
.transactions-card{background:var(--white);border-radius:var(--radius);border:1px solid var(--gray-200);box-shadow:var(--shadow-sm);overflow:hidden;}
.transactions-header{padding:18px 20px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--gray-100);}
.period-select{padding:7px 28px 7px 12px;border:1px solid var(--gray-200);border-radius:var(--radius-sm);font-size:12.5px;font-weight:600;color:var(--blue-dark);font-family:'Inter',sans-serif;appearance:none;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") no-repeat right 8px center;cursor:pointer;outline:none;}

/* ===== MESSAGES ===== */
.msg-layout{display:grid;grid-template-columns:260px 1fr;background:var(--white);border-radius:12px;border:1px solid var(--gray-100);box-shadow:var(--shadow-sm);overflow:hidden;height:calc(100vh - 160px);max-height:none;}
.msg-sidebar{border-right:1px solid var(--gray-100);display:flex;flex-direction:column;}
.msg-sidebar-hdr{padding:15px 16px;border-bottom:1px solid var(--gray-100);}
.msg-sidebar-title{font-size:14px;font-weight:700;color:var(--gray-900);margin-bottom:9px;}
.msg-list{flex:1;overflow-y:auto;}
.msg-thread{padding:11px 16px;cursor:pointer;border-bottom:1px solid var(--gray-50);display:flex;align-items:center;gap:10px;transition:background .12s;}
.msg-thread:hover{background:var(--gray-50);}
.msg-thread.active-thread{background:var(--blue-50);}
.msg-thread-avatar{width:40px;height:40px;border-radius:50%;background:var(--blue-600);display:flex;align-items:center;justify-content:center;color:white;font-size:13px;font-weight:700;flex-shrink:0;position:relative;overflow:hidden;}
.msg-thread-avatar img{width:100%;height:100%;object-fit:cover;display:block;}
.online-dot{position:absolute;bottom:1px;right:1px;width:9px;height:9px;background:var(--green-600);border-radius:50%;border:2px solid white;}
.msg-thread-info{flex:1;min-width:0;}
.msg-thread-name{font-size:13px;font-weight:600;color:var(--gray-900);}
.msg-thread-preview{font-size:11.5px;color:var(--gray-400);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.msg-thread-meta{display:flex;flex-direction:column;align-items:flex-end;gap:4px;flex-shrink:0;}
.msg-thread-time{font-size:10px;color:var(--gray-400);}
.msg-main{display:flex;flex-direction:column;height:100%;min-height:0;overflow:hidden;}
.msg-header{padding:13px 18px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;gap:12px;}
.msg-header-name{font-size:14px;font-weight:700;color:var(--gray-900);}
.msg-header-status{font-size:11px;color:var(--green-600);display:flex;align-items:center;gap:4px;margin-top:2px;}
.msg-header-actions{margin-left:auto;display:flex;gap:7px;}
.icon-btn{width:34px;height:34px;border-radius:8px;background:var(--gray-100);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--gray-600);transition:all .12s;}
.icon-btn:hover{background:var(--blue-50);color:var(--blue-600);}
.icon-btn svg{width:16px;height:16px;}
.msg-body{flex:1;min-height:0;max-height:calc(100vh - 280px);overflow-y:auto;padding:18px;display:flex;flex-direction:column;gap:12px;background:var(--gray-50);overscroll-behavior:contain;}
.msg-bubble-wrap{display:flex;gap:8px;align-items:flex-start;width:100%;}
.msg-bubble-wrap.mine{flex-direction:row-reverse;justify-content:flex-end;}
.msg-bubble-wrap.mine > div{display:flex;flex-direction:column;align-items:flex-end;flex:0 0 auto;max-width:62%;width:auto;min-width:90px;margin-left:auto;text-align:right;}
.msg-bubble-avatar{width:30px;height:30px;border-radius:50%;background:var(--blue-600);display:flex;align-items:center;justify-content:center;color:white;font-size:11px;font-weight:700;flex-shrink:0;overflow:hidden;}
.msg-bubble-avatar img{width:100%;height:100%;object-fit:cover;display:block;}
.msg-bubble{display:inline-block;max-width:62%;width:auto;padding:10px 13px;border-radius:14px;font-size:13px;line-height:1.55;white-space:normal;word-break:break-word;overflow-wrap:anywhere;}
.msg-bubble.theirs{background:var(--white);color:var(--gray-900);}
.msg-bubble.mine{background:linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);color:white;box-shadow:0 10px 25px rgba(37,99,235,0.12);}
.msg-time-text{font-size:10px;color:var(--gray-400);margin-top:4px;}
.msg-input-area{padding:12px 16px;border-top:1px solid var(--gray-100);display:flex;align-items:center;gap:9px;background:white;flex-shrink:0;}
.msg-input{flex:1;border:1px solid var(--gray-200);border-radius:9999px;padding:10px 14px;font-size:13px;outline:none;transition:border-color .15s;}
.msg-input:focus{border-color:var(--blue-400);}
.msg-send-btn{width:40px;height:40px;background:var(--blue-600) !important;border:none;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;color:white;transition:all .2s;}
.msg-send-btn:hover{background:var(--blue-600) !important;}
.search-wrap{display:flex;align-items:center;gap:8px;background:var(--gray-50);border:1px solid var(--gray-200);border-radius:12px;padding:8px 10px;margin-top:8px;}
.search-wrap svg{width:16px;height:16px;color:var(--gray-400);}
.search-input{border:none;background:none;outline:none;font-size:13px;color:var(--gray-600);width:100%;}
.search-input::placeholder{color:var(--gray-400);}

/* ===== VIDEO CALL MODAL ===== */
.modal-overlay{position:fixed;inset:0;background:rgba(15,23,42,.45);backdrop-filter:blur(4px);z-index:1200;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity .2s ease;}
.modal-overlay.open{opacity:1;pointer-events:all;}
.modal{background:var(--white);border-radius:18px;width:920px;max-width:calc(100vw - 40px);max-height:92vh;overflow:hidden;box-shadow:0 24px 60px rgba(15,23,42,.18);transform:translateY(20px) scale(.96);transition:transform .25s ease;}
.modal-overlay.open .modal{transform:translateY(0) scale(1);}
.modal-hdr{padding:20px 22px 16px;border-bottom:1px solid var(--gray-100);display:flex;align-items:flex-start;justify-content:space-between;gap:16px;}
.modal-title{font-size:18px;font-weight:700;color:var(--gray-900);margin-bottom:4px;}
.modal-sub{font-size:13px;color:var(--gray-400);}
.modal-close{width:34px;height:34px;border-radius:50%;background:var(--gray-100);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--gray-600);transition:all .15s;}
.modal-close:hover{background:var(--gray-200);transform:rotate(90deg);}
.modal-body{padding:0;overflow:hidden;}
.video-call-body{padding:0;}
.video-call-grid{display:grid;grid-template-columns:1.4fr .7fr;gap:18px;min-height:460px;}
.video-stage{padding:20px;display:flex;flex-direction:column;gap:18px;height:100%;background:linear-gradient(180deg,#f8fbff 0,#ffffff 100%);border-radius:18px;border:1px solid var(--gray-100);}
.video-banner{font-size:12px;font-weight:700;text-transform:uppercase;color:var(--blue-accent);letter-spacing:.1em;}
.video-screen{position:relative;flex:1;border-radius:18px;overflow:hidden;background:#111827;min-height:320px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.72);font-size:14px;}
.video-screen-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block;}
.video-screen::before{display:none;}
.video-preview{position:absolute;bottom:16px;right:16px;width:170px;height:180px;border-radius:18px;overflow:hidden;border:2px solid rgba(255,255,255,.7);background:#fff;display:flex;align-items:center;justify-content:center;color:#111827;font-size:12px;font-weight:700;}
.video-preview img{width:100%;height:100%;object-fit:cover;}
.video-controls{display:flex;flex-wrap:wrap;gap:12px;justify-content:flex-start;}
.call-control{flex:1;min-width:110px;padding:12px 14px;border-radius:14px;border:1px solid var(--gray-200);background:var(--white);color:var(--gray-700);font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .15s;}
.call-control:hover{background:var(--gray-50);}
.call-control.danger{background:#fef2f2;border-color:#fecaca;color:#b91c1c;}
.call-notes{padding:22px;display:flex;flex-direction:column;gap:18px;max-height:100%;overflow:auto;}
.notes-title{font-size:15px;font-weight:700;color:var(--blue-dark);}
.notes-sub{font-size:13px;color:var(--gray-500);}
.note-field{display:flex;flex-direction:column;gap:8px;}
.note-field label{font-size:12px;font-weight:700;color:var(--gray-600);}
.note-field input,
.note-field textarea,
.note-field select{width:100%;border:1.5px solid var(--gray-200);border-radius:14px;padding:11px 13px;font-size:13px;color:var(--gray-800);outline:none;background:var(--white);font-family:'Inter',sans-serif;transition:border-color .15s;}
.note-field input:focus,
.note-field textarea:focus,
.note-field select:focus{border-color:var(--blue-accent);}
.note-field textarea{min-height:100px;resize:vertical;}
.video-note-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:10px;}
.btn-secondary-outline{padding:10px 16px;border:1px solid var(--gray-200);border-radius:14px;background:var(--white);color:var(--gray-700);font-weight:600;cursor:pointer;transition:all .15s;}
.btn-secondary-outline:hover{background:var(--gray-50);}
.btn-primary{padding:10px 16px;border:none;border-radius:14px;background:var(--blue-accent);color:var(--white);font-weight:600;cursor:pointer;transition:all .15s;}
.btn-primary:hover{background:var(--blue-dark);}

/* ===== SETTINGS ===== */
.settings-grid{display:grid;grid-template-columns:240px 1fr;gap:20px;}
.settings-nav{background:var(--white);border-radius:var(--radius);border:1px solid var(--gray-200);box-shadow:var(--shadow-sm);padding:12px;}
.settings-nav-item{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:var(--radius-sm);cursor:pointer;font-size:13px;font-weight:500;color:var(--gray-600);transition:all .15s;margin-bottom:2px;}
.settings-nav-item:hover{background:var(--gray-100);}
.settings-nav-item.active{background:var(--blue-dark);color:white;}
.settings-content{background:var(--white);border-radius:var(--radius);border:1px solid var(--gray-200);box-shadow:var(--shadow-sm);padding:28px;}
.settings-section-title{font-size:16px;font-weight:700;color:var(--blue-dark);margin-bottom:6px;}
.settings-section-sub{font-size:13px;color:var(--gray-500);margin-bottom:22px;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;}
.form-group{display:flex;flex-direction:column;gap:5px;}
.form-group.full{grid-column:1/-1;}
.form-label{font-size:11.5px;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:.4px;}
.form-input{border:1.5px solid var(--gray-200);border-radius:var(--radius-sm);padding:9px 13px;font-family:'Inter',sans-serif;font-size:13.5px;color:var(--gray-800);outline:none;transition:border-color .15s;}
.form-input:focus{border-color:var(--blue-accent);}
.settings-save-btn{padding:10px 24px;background:var(--blue-accent);color:white;border:none;border-radius:var(--radius-sm);font-family:'Inter',sans-serif;font-size:13.5px;font-weight:600;cursor:pointer;transition:all .2s;}
.settings-save-btn:hover{background:var(--blue-dark);}
.divider{height:1px;background:var(--gray-100);margin:22px 0;}
.toggle-row{display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--gray-100);}
.toggle-row:last-child{border-bottom:none;}
.toggle-label{font-size:13.5px;font-weight:600;color:var(--gray-800);}
.toggle-sub{font-size:12px;color:var(--gray-400);margin-top:2px;}
.toggle{position:relative;width:44px;height:24px;}
.toggle input{opacity:0;width:0;height:0;}
.toggle-slider{position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;background:var(--gray-200);border-radius:12px;transition:.3s;}
.toggle-slider::before{content:'';position:absolute;width:18px;height:18px;left:3px;bottom:3px;background:white;border-radius:50%;transition:.3s;box-shadow:0 1px 3px rgba(0,0,0,.2);}
.toggle input:checked+.toggle-slider{background:var(--green);}
.toggle input:checked+.toggle-slider::before{transform:translateX(20px);}

/* ===== VERIFICATION FLOW ===== */
/* Shared verification page wrapper */
.verify-page-wrap{
  max-width:860px;margin:0 auto;
}

/* Banner on dashboard (unverified state) */
.verify-banner{
  background:var(--white);border-radius:var(--radius);
  border:1.5px solid #DBEAFE;box-shadow:var(--shadow-sm);
  overflow:hidden;margin-bottom:22px;
}
.verify-banner-inner{display:flex;align-items:stretch;min-height:168px;}
.verify-illustration{
  width:500px;flex-shrink:0;background:#EEF4FF;
  display:flex;align-items:center;justify-content:center;padding:24px;
}
.verify-illustration img{
  width:100%;max-width:480px;height:auto;display:block;
}
.verify-body{flex:1;padding:26px 30px;display:flex;gap:36px;align-items:flex-start;}
.verify-text{flex:1;}
.verify-title{font-size:17px;font-weight:700;color:var(--blue-dark);margin-bottom:7px;}
.verify-desc{font-size:13px;color:var(--gray-600);margin-bottom:14px;line-height:1.65;}
.verify-doc-list{display:flex;flex-direction:column;gap:7px;}
.verify-doc-item{display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--gray-700);}
.verify-doc-icon{width:18px;height:18px;background:#EEF4FF;border-radius:4px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.verify-right{
  display:flex;flex-direction:column;align-items:flex-end;
  justify-content:space-between;min-width:190px;gap:16px;padding:4px 0;
}
.verify-note{
  background:#F0F9FF;border:1px solid #BAE6FD;border-radius:8px;
  padding:12px 14px;font-size:12px;color:#0369A1;line-height:1.6;text-align:center;
}
.verify-go-btn{
  display:inline-flex;align-items:center;gap:8px;
  background:var(--blue-accent);color:white;
  border:none;border-radius:var(--radius-sm);
  padding:11px 20px;font-size:13.5px;font-weight:700;
  cursor:pointer;font-family:'Inter',sans-serif;
  transition:background .2s;text-decoration:none;white-space:nowrap;
}
.verify-go-btn:hover{background:#0a52d4;}

/* Quick Actions (unverified dashboard) */
.quick-actions-card{
  background:var(--white);border-radius:var(--radius);
  border:1px solid var(--gray-200);box-shadow:var(--shadow-sm);
  padding:20px 22px;
}
.qa-title{font-size:13.5px;font-weight:700;color:var(--blue-dark);margin-bottom:14px;}
.qa-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:12px;}
.qa-item{
  display:flex;flex-direction:column;align-items:center;gap:6px;
  padding:16px 8px 12px;background:var(--gray-50);
  border:1px solid var(--gray-200);border-radius:var(--radius-sm);
  cursor:pointer;transition:all .15s;text-align:center;
  border:none;background:var(--gray-50);font-family:'Inter',sans-serif;
  border:1px solid var(--gray-200);
}
.qa-item:hover{border-color:var(--blue-accent);background:#EEF4FF;}
.qa-item-icon{width:40px;height:40px;background:#EEF1FB;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;margin-bottom:2px;}
.qa-item-label{font-size:11.5px;font-weight:700;color:var(--blue-dark);}
.qa-item-sub{font-size:10.5px;color:var(--gray-400);}

/* ===== VERIFICATION CENTER (Step pages) ===== */
.vc-header{margin-bottom:28px;}
.vc-title{font-size:24px;font-weight:700;color:var(--blue-dark);margin-bottom:20px;}

/* Stepper */
.vc-stepper{display:flex;align-items:center;gap:0;margin-bottom:6px;}
.vc-step{display:flex;align-items:center;gap:10px;}
.vc-step-circle{
  width:32px;height:32px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:13px;font-weight:700;flex-shrink:0;
  border:2px solid var(--gray-200);color:var(--gray-400);background:var(--white);
  transition:all .2s;
}
.vc-step-circle.done{background:var(--blue-accent);border-color:var(--blue-accent);color:white;}
.vc-step-circle.active{background:var(--blue-accent);border-color:var(--blue-accent);color:white;}
.vc-step-label{font-size:13px;font-weight:600;color:var(--gray-400);}
.vc-step-label.active{color:var(--blue-dark);}
.vc-step-label.done{color:var(--gray-500);}
.vc-step-arrow{color:var(--gray-300);margin:0 12px;font-size:16px;}
.vc-step-num{font-size:12px;color:var(--gray-500);margin-bottom:4px;}

/* Step 1 — Document Submission */
.vc-body{background:var(--white);border-radius:var(--radius);border:1px solid var(--gray-200);box-shadow:var(--shadow-sm);padding:32px;}
.vc-step-title{font-size:20px;font-weight:700;color:var(--blue-dark);margin-bottom:4px;}
.vc-step-sub{font-size:13px;color:var(--gray-500);margin-bottom:28px;}
.doc-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:28px;}
.doc-card{
  background:var(--white);border:1px solid var(--gray-200);
  border-radius:var(--radius);padding:18px;
  display:flex;align-items:center;gap:16px;
  transition:border-color .2s;
}
.doc-card:hover{border-color:var(--blue-accent);}
.doc-card-preview{
  width:80px;height:60px;border-radius:6px;background:#EEF4FF;
  display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;
}
.doc-card-preview img{width:100%;height:100%;object-fit:cover;border-radius:6px;}
.doc-card-right{flex:1;}
.doc-card-name{font-size:13px;font-weight:700;color:var(--blue-dark);margin-bottom:10px;}
.upload-btn{
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  gap:4px;width:100%;padding:12px;
  border:1.5px dashed var(--gray-200);border-radius:var(--radius-sm);
  background:var(--gray-50);cursor:pointer;transition:all .2s;
}
.upload-btn:hover{border-color:var(--blue-accent);background:#EEF4FF;}
.upload-btn-label{font-size:12px;font-weight:600;color:var(--blue-accent);}
.upload-btn-hint{font-size:10.5px;color:var(--gray-400);}
.vc-agree{display:flex;align-items:center;gap:10px;margin-bottom:28px;}
.vc-agree input[type="checkbox"]{width:16px;height:16px;accent-color:var(--blue-accent);cursor:pointer;flex-shrink:0;}
.vc-agree-text{font-size:13px;color:var(--gray-600);}
.vc-agree-text a{color:var(--blue-accent);text-decoration:none;font-weight:600;}
.vc-agree-text a:hover{text-decoration:underline;}
.vc-next-btn{
  display:block;width:100%;padding:13px;
  background:var(--blue-accent);color:white;border:none;
  border-radius:var(--radius-sm);font-family:'Inter',sans-serif;
  font-size:14px;font-weight:700;cursor:pointer;text-align:center;
  transition:background .2s;
}
.vc-next-btn:hover{background:#0a52d4;}

/* Step 2 — Review Process */
.vc-review-wrap{display:flex;flex-direction:column;align-items:center;padding:20px 0 8px;}
.vc-review-img{width:440px;height:360px;display:flex;align-items:center;justify-content:center;margin-bottom:28px;}
.vc-what-next{
  width:100%;background:#F8FAFF;border:1px solid #DBEAFE;
  border-radius:var(--radius-sm);padding:20px 22px;
}
.vc-what-next-title{font-size:14px;font-weight:700;color:var(--blue-dark);margin-bottom:8px;}
.vc-what-next-text{font-size:13px;color:var(--gray-600);line-height:1.7;}
.vc-what-next-text strong{color:var(--blue-accent);}

/* Step 3 — Submitted */
.vc-submitted-wrap{display:flex;flex-direction:column;align-items:center;padding:16px 0 8px;}
.vc-submitted-img{width:360px;height:360px;display:flex;align-items:center;justify-content:center;margin-bottom:24px;}
.vc-submitted-text{font-size:14px;color:var(--gray-700);text-align:center;line-height:1.7;max-width:420px;}
.vc-submitted-text strong{color:var(--blue-dark);}
.vc-back-btn{
  display:inline-flex;align-items:center;gap:8px;
  margin-top:28px;
  padding:12px 28px;
  background:var(--blue-accent);color:white;border:none;
  border-radius:var(--radius-sm);font-family:'Inter',sans-serif;
  font-size:14px;font-weight:700;cursor:pointer;
  transition:background .2s;
}
.vc-back-btn:hover{background:#0a52d4;}

/* Email Sent page (standalone, no sidebar) */
.email-sent-page{
  min-height:100vh;display:flex;align-items:center;justify-content:center;
  background:linear-gradient(160deg,#EEF1FB 0%,#FFFFFF 100%);
  padding:24px;
}
.email-sent-card{
  background:var(--white);border-radius:var(--radius);
  border:1px solid var(--gray-200);box-shadow:var(--shadow-lg);
  padding:48px 40px;max-width:480px;width:100%;
  display:flex;flex-direction:column;align-items:center;text-align:center;
  position:relative;
}
.email-sent-back{
  position:absolute;top:20px;left:20px;
  background:none;border:none;cursor:pointer;
  color:var(--gray-500);display:flex;align-items:center;gap:4px;
  font-size:13px;font-family:'Inter',sans-serif;transition:color .15s;
}
.email-sent-back:hover{color:var(--blue-dark);}
.email-sent-logo{display:flex;align-items:center;gap:8px;margin-bottom:32px;}
.email-sent-logo .logo-text{font-size:20px;}
.email-sent-img{width:130px;height:110px;display:flex;align-items:center;justify-content:center;margin-bottom:24px;}
.email-sent-title{font-size:20px;font-weight:700;color:var(--blue-dark);margin-bottom:14px;}
.email-sent-desc{font-size:14px;color:var(--gray-600);line-height:1.7;}
.email-sent-desc strong{color:var(--blue-dark);}
.email-sent-days{color:var(--blue-accent);font-weight:700;}
.email-sent-divider{width:40px;height:3px;background:var(--gray-200);border-radius:2px;margin:20px auto;}
.email-sent-note{font-size:13px;color:var(--gray-500);line-height:1.65;}

/* Account Verified page (standalone, no sidebar) */
.acct-verified-page{
  min-height:100vh;display:flex;align-items:center;justify-content:center;
  background:linear-gradient(160deg,#EEF1FB 0%,#FFFFFF 100%);
  padding:24px;
}
.acct-verified-card{
  background:var(--white);border-radius:var(--radius);
  border:1px solid var(--gray-200);box-shadow:var(--shadow-lg);
  padding:52px 40px 44px;max-width:460px;width:100%;
  display:flex;flex-direction:column;align-items:center;text-align:center;
}
.acct-verified-img{width:160px;height:160px;display:flex;align-items:center;justify-content:center;margin-bottom:24px;}
.acct-verified-title{font-size:22px;font-weight:700;color:var(--blue-dark);margin-bottom:10px;}
.acct-verified-desc{font-size:14px;color:var(--gray-600);line-height:1.7;max-width:320px;margin-bottom:28px;}
.acct-verified-desc strong{color:var(--blue-dark);}
.acct-verified-btn{
  padding:13px 36px;background:var(--blue-accent);color:white;border:none;
  border-radius:var(--radius-sm);font-family:'Inter',sans-serif;
  font-size:14px;font-weight:700;cursor:pointer;transition:background .2s;
}
.acct-verified-btn:hover{background:#0a52d4;}

/* TOAST */
.toast{position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(60px);background:var(--blue-dark);color:white;padding:10px 22px;border-radius:50px;font-size:12.5px;font-weight:500;z-index:999;transition:transform .3s cubic-bezier(.34,1.56,.64,1);pointer-events:none;white-space:nowrap;box-shadow:var(--shadow-lg);}
.toast.show{transform:translateX(-50%) translateY(0);}

/* SCROLLBAR */
::-webkit-scrollbar{width:5px;height:5px;}
::-webkit-scrollbar-track{background:transparent;}
::-webkit-scrollbar-thumb{background:var(--gray-200);border-radius:3px;}
</style>
</head>
<body>

{{--
  ============================================================
  VERIFICATION STATE CONTROLLER
  In your controller, pass $verificationStatus with one of:
    'unverified'   → new account, not yet submitted
    'submitted'    → docs submitted, awaiting review
    'verified'     → account fully verified
  And pass $verificationStep (1, 2, or 3) when inside the
  Verification Center flow.
  ============================================================
--}}

{{-- ============================================================
     STANDALONE PAGES (no sidebar) — Email Sent & Account Verified
     Show these outside the main layout
     ============================================================ --}}

@if(isset($standalonePage) && $standalonePage === 'email-sent')
{{-- IMAGE 5: Verification Email Sent (standalone, shown after step 3) --}}
<div class="email-sent-page">
  <div class="email-sent-card">
    <button class="email-sent-back" onclick="history.back()">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Back
    </button>

    <div class="email-sent-logo">
      <img src="{{ asset('images/gtlogo.png') }}" alt="GentleTalk" style="width:36px;height:36px;object-fit:contain;">
      <div class="logo-text">Gentle<span>Talk</span></div>
    </div>

    <div class="email-sent-img">
      {{-- Envelope with green check illustration --}}
      <svg width="130" height="110" viewBox="0 0 130 110" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="10" y="20" width="90" height="66" rx="8" fill="#DBEAFE"/>
        <path d="M10 28L55 58L100 28" stroke="#93C5FD" stroke-width="2.5" fill="none"/>
        <rect x="12" y="22" width="86" height="62" rx="7" fill="white" stroke="#BFDBFE" stroke-width="1.5"/>
        <path d="M12 30L55 60L98 30" stroke="#93C5FD" stroke-width="2" fill="none"/>
        <line x1="28" y1="48" x2="44" y2="48" stroke="#DBEAFE" stroke-width="2" stroke-linecap="round"/>
        <line x1="28" y1="56" x2="50" y2="56" stroke="#DBEAFE" stroke-width="2" stroke-linecap="round"/>
        <circle cx="100" cy="78" r="22" fill="#20A854"/>
        <path d="M90 78L97 85L111 70" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        {{-- sparkles --}}
        <circle cx="22" cy="22" r="2" fill="#93C5FD"/>
        <circle cx="112" cy="30" r="2" fill="#93C5FD"/>
        <circle cx="8" cy="60" r="1.5" fill="#BFDBFE"/>
        <circle cx="75" cy="15" r="1.5" fill="#BFDBFE"/>
      </svg>
    </div>

    <div class="email-sent-title">Verification Email Sent</div>
    <div class="email-sent-desc">
      We will notify you at<br>
      <strong>{{ $doctor->email ?? 'juan.delacruz@gmail.com' }}</strong><br>
      once your account has been verified.
    </div>
    <div class="email-sent-divider"></div>
    <div class="email-sent-note">
      Please allow up to<br>
      <span class="email-sent-days">3 business days</span><br>
      for our team to review your documents.
    </div>
  </div>
</div>
@elseif(isset($standalonePage) && $standalonePage === 'account-verified')
{{-- IMAGE 6: Account Verified (standalone, shown after admin approves) --}}
<div class="acct-verified-page">
  <div class="acct-verified-card">
    <div class="acct-verified-img">
      {{-- Clipboard with green check illustration --}}
      <svg width="150" height="150" viewBox="0 0 150 150" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="30" y="38" width="90" height="100" rx="10" fill="#DBEAFE"/>
        <rect x="34" y="42" width="82" height="92" rx="8" fill="white" stroke="#BFDBFE" stroke-width="1.5"/>
        <rect x="52" y="30" width="46" height="22" rx="6" fill="#93C5FD"/>
        <rect x="58" y="36" width="34" height="10" rx="3" fill="white"/>
        {{-- list rows --}}
        <circle cx="52" cy="72" r="6" fill="#DBEAFE"/>
        <path d="M49 72L51.5 74.5L56 69" stroke="#1266FA" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="63" y="68" width="40" height="4" rx="2" fill="#BFDBFE"/>
        <circle cx="52" cy="90" r="6" fill="#DBEAFE"/>
        <path d="M49 90L51.5 92.5L56 87" stroke="#1266FA" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="63" y="86" width="32" height="4" rx="2" fill="#BFDBFE"/>
        <circle cx="52" cy="108" r="6" fill="#DBEAFE"/>
        <path d="M49 108L51.5 110.5L56 105" stroke="#1266FA" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="63" y="104" width="36" height="4" rx="2" fill="#BFDBFE"/>
        {{-- green check badge --}}
        <circle cx="110" cy="115" r="24" fill="#20A854"/>
        <path d="M98 115L106 123L123 106" stroke="white" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
        {{-- sparkles --}}
        <circle cx="32" cy="44" r="3" fill="#93C5FD" opacity=".6"/>
        <circle cx="120" cy="42" r="3" fill="#93C5FD" opacity=".6"/>
        <circle cx="28" cy="100" r="2" fill="#BFDBFE"/>
        <circle cx="125" cy="58" r="2" fill="#BFDBFE"/>
        <path d="M110 30L112 36L118 34L112 38L110 44L108 38L102 36L108 34Z" fill="#93C5FD" opacity=".5"/>
      </svg>
    </div>
    <div class="acct-verified-title">Account Verified!</div>
    <div class="acct-verified-desc">
      Congratulations! Your account has been verified.
      You can <strong>now start</strong> using <strong>GentleTalk</strong>.
    </div>
    <button class="acct-verified-btn" onclick="window.location.href='{{ route('doctor') }}'">
      Go to Dashboard
    </button>
  </div>
</div>
@else

{{-- ============================================================
     MAIN LAYOUT WITH SIDEBAR
     ============================================================ --}}
<div style="display:flex;min-height:100vh;">

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <img src="{{ asset('images/gtlogo.png') }}" alt="GentleTalk" class="logo-img" />
    <div class="logo-text">Gentle<span>Talk</span></div>
  </div>

  <div class="doctor-card">
    <div class="doctor-avatar-img">
      <img src="{{ asset('images/doc1.jpeg') }}" alt="Dr. Tom Oliver avatar" />
    </div>
    <div class="doctor-card-info">
      <div class="name">Dr. Tom Oliver</div>
      <div class="role">Psychiatrist</div>
      <div class="status"><div class="status-dot"></div> Active</div>
    </div>
  </div>

  <nav class="nav">
    <button class="nav-item active" onclick="showPanel('dashboard',this)">
      <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </button>
    <button class="nav-item" onclick="showPanel('appointments',this)">
      <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      Appointments
    </button>
    <button class="nav-item" onclick="showPanel('patients',this)">
      <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
      Patients
    </button>
    <button class="nav-item" onclick="showPanel('schedule',this)">
      <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      Schedule
    </button>
    <button class="nav-item" onclick="showPanel('earnings',this)">
      <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
      Earnings
    </button>
    <button class="nav-item" onclick="showPanel('messages',this)">
      <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
      Messages
    </button>
    <button class="nav-item" onclick="showPanel('reports',this)">
      <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
      Reports
    </button>
    <button class="nav-item" onclick="showPanel('settings',this)">
      <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
      Settings
    </button>
  </nav>

  <div class="sidebar-logout">
    <button class="logout-btn" onclick="window.location.href='/logout';">
      <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Log Out
    </button>
  </div>
</aside>

<!-- ===== MAIN ===== -->
<main class="main">
<div class="content">

{{-- ============================================================
     DASHBOARD PANEL
    $verificationStatus: 'unverified' | 'submitted' | 'verified'
    $verificationStep: 1 | 2 | 3 (only when inside Verification Center)
    ============================================================ --}}

  <!-- ===== DASHBOARD PANEL ===== -->
  <div class="panel {{ !isset($verificationStep) ? 'active' : '' }}" id="panel-dashboard">

  @if(isset($verificationStatus) && $verificationStatus !== 'verified')
  {{-- ================================================================
       UNVERIFIED / SUBMITTED STATE — IMAGE 1
       Shows the verification banner + quick actions
       ================================================================ --}}
  <div class="page-header">
    <div class="page-title">Dashboard</div>
    <div class="page-subtitle">Welcome, Dr. {{ $doctor->first_name ?? 'Tom Oliver' }}! Here's what's happening with your account.</div>
  </div>

  {{-- Verification Banner --}}
  <div class="verify-banner">
    <div class="verify-banner-inner">
      {{-- Left illustration --}}
      <div class="verify-illustration">
        <img src="{{ asset('images/doctorVeri.png') }}" alt="Doctor verification illustration" style="max-width:100%;height:auto;display:block;" />
      </div>

      {{-- Body --}}
      <div class="verify-body">
        <div class="verify-text">
          <div class="verify-title">Verify Your Doctor Account</div>
          <div class="verify-desc">To ensure the safety and trust of our community, your account is currently under verification. You'll be asked to submit the following:</div>
          <div class="verify-doc-list">
            <div class="verify-doc-item">
              <div class="verify-doc-icon">
                <svg width="10" height="10" fill="none" stroke="#1266FA" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 9h6M9 12h6M9 15h4"/></svg>
              </div>
              PRC ID
            </div>
            <div class="verify-doc-item">
              <div class="verify-doc-icon">
                <svg width="10" height="10" fill="none" stroke="#1266FA" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/></svg>
              </div>
              Valid Government ID
            </div>
            <div class="verify-doc-item">
              <div class="verify-doc-icon">
                <svg width="10" height="10" fill="none" stroke="#1266FA" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2l3 7h7l-5.5 4 2 7L12 16l-6.5 4 2-7L2 9h7z"/></svg>
              </div>
              Diploma / Certificate
            </div>
            <div class="verify-doc-item">
              <div class="verify-doc-icon">
                <svg width="10" height="10" fill="none" stroke="#1266FA" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
              </div>
              Curriculum Vitae (CV)
            </div>
          </div>
        </div>

        <div class="verify-right">
          <div class="verify-note">
            Our team will review your documents.<br><br>
            You will receive an email notification within <strong style="color:#0369A1;">3 business days</strong> once your account is verified.
          </div>
          <a href="{{ route('doctor.verification') }}" class="verify-go-btn" onclick="showPanel('verification', null)">
            Go to Verification Center
            <svg width="14" height="14" fill="none" stroke="white" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>

  {{-- Quick Actions --}}
  <div class="quick-actions-card">
    <div class="qa-title">Quick Actions</div>
    <div class="qa-grid">
      <button class="qa-item" onclick="showPanel('schedule',null)">
        <div class="qa-item-icon">
          <svg width="20" height="20" fill="none" stroke="#1266FA" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <div class="qa-item-label">My Schedule</div>
        <div class="qa-item-sub">View your calendar</div>
      </button>
      <button class="qa-item" onclick="showPanel('appointments',null)">
        <div class="qa-item-icon">
          <svg width="20" height="20" fill="none" stroke="#1266FA" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="8" y1="14" x2="16" y2="14"/><line x1="8" y1="18" x2="13" y2="18"/></svg>
        </div>
        <div class="qa-item-label">Appointments</div>
        <div class="qa-item-sub">View all appointments</div>
      </button>
      <button class="qa-item" onclick="showPanel('patients',null)">
        <div class="qa-item-icon">
          <svg width="20" height="20" fill="none" stroke="#1266FA" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
        </div>
        <div class="qa-item-label">Patients</div>
        <div class="qa-item-sub">Manage your patients</div>
      </button>
      <button class="qa-item" onclick="showPanel('messages',null)">
        <div class="qa-item-icon">
          <svg width="20" height="20" fill="none" stroke="#1266FA" stroke-width="1.8" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
        </div>
        <div class="qa-item-label">Messages</div>
        <div class="qa-item-sub">Check your messages</div>
      </button>
      <button class="qa-item" onclick="showPanel('earnings',null)">
        <div class="qa-item-icon">
          <svg width="20" height="20" fill="none" stroke="#1266FA" stroke-width="1.8" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
        </div>
        <div class="qa-item-label">Earnings</div>
        <div class="qa-item-sub">View earnings & analytics</div>
      </button>
    </div>
  </div>

  @else
  {{-- ================================================================
       VERIFIED STATE — Original Dashboard
       ================================================================ --}}
  <div class="page-header">
    <div class="page-title">Dashboard</div>
    <div class="page-subtitle">Welcome back, Dr. Tom Oliver! Here's what's happening today.</div>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-label">Total Appointments</div>
      <div class="stat-num">12</div>
      <div class="stat-change up">
        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg>
        20% from yesterday
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Completed</div>
      <div class="stat-num">8</div>
      <div class="stat-change neutral">→ 10% from yesterday</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Upcoming</div>
      <div class="stat-num">5</div>
      <div class="stat-change link" onclick="showPanel('appointments',null)">View All</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Total Earnings</div>
      <div class="stat-num green">24,075</div>
      <div class="stat-change neutral" style="color:var(--green);font-size:11px;">Today</div>
    </div>
  </div>

  <div class="dashboard-grid">
    <div class="card">
      <div class="card-header">
        <div class="card-title">Today's Schedule</div>
        <button class="card-link" onclick="showPanel('schedule',null)">View Full Schedule</button>
      </div>
      <div class="schedule-list">
        <div class="schedule-row"><div class="schedule-time">09:00 AM</div><div style="flex:1;"><div class="schedule-patient">Jane Dela Cruz</div><div class="schedule-type">Online Consultation</div></div><span class="badge badge-confirmed">Confirmed</span></div>
        <div class="schedule-row"><div class="schedule-time">10:00 AM</div><div style="flex:1;"><div class="schedule-patient">Maria Garcia</div><div class="schedule-type">Online Consultation</div></div><span class="badge badge-confirmed">Confirmed</span></div>
        <div class="schedule-row"><div class="schedule-time">11:00 AM</div><div style="flex:1;"><div class="schedule-patient">Kevin Reyes</div><div class="schedule-type">Online Consultation</div></div><span class="badge badge-confirmed">Confirmed</span></div>
        <div class="schedule-row"><div class="schedule-time">01:00 PM</div><div style="flex:1;"><div class="schedule-patient">Michelle Tan</div><div class="schedule-type">Online Consultation</div></div><span class="badge badge-confirmed">Confirmed</span></div>
        <div class="schedule-row"><div class="schedule-time">02:00 PM</div><div style="flex:1;"><div class="schedule-patient">Jane Dela Cruz</div><div class="schedule-type">Online Consultation</div></div><span class="badge badge-confirmed">Confirmed</span></div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <div class="card-title">Upcoming Appointments</div>
        <button class="card-link" onclick="showPanel('appointments',null)">View All</button>
      </div>
      <div class="schedule-list">
        <div class="schedule-row"><div style="flex:1;"><div style="font-size:11.5px;color:var(--gray-500);margin-bottom:2px;">June 08, 2026 · 10:00 AM</div><div class="schedule-patient">Jane Dela Cruz</div><div class="schedule-type">Online Consultation</div></div></div>
        <div class="schedule-row"><div style="flex:1;"><div style="font-size:11.5px;color:var(--gray-500);margin-bottom:2px;">June 10, 2026 · 11:00 AM</div><div class="schedule-patient">Maria Garcia</div><div class="schedule-type">Follow-up Session</div></div></div>
        <div class="schedule-row"><div style="flex:1;"><div style="font-size:11.5px;color:var(--gray-500);margin-bottom:2px;">June 11, 2026 · 01:00 PM</div><div class="schedule-patient">Kevin Reyes</div><div class="schedule-type">Online Consultation</div></div></div>
        <div class="schedule-row"><div style="flex:1;"><div style="font-size:11.5px;color:var(--gray-500);margin-bottom:2px;">June 15, 2026 · 02:00 PM</div><div class="schedule-patient">Michelle Tan</div><div class="schedule-type">Online Consultation</div></div></div>
        <div class="schedule-row"><div style="flex:1;"><div style="font-size:11.5px;color:var(--gray-500);margin-bottom:2px;">June 15, 2026 · 03:00 PM</div><div class="schedule-patient">Jane Dela Cruz</div><div class="schedule-type">Follow-up Session</div></div></div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <div class="card-title">Patients Overview</div>
        <button class="card-link" onclick="showPanel('patients',null)">View All</button>
      </div>
      <div class="overview-list">
        <div class="overview-row"><div class="overview-label">Total Patients</div><div class="overview-val">156 <span class="overview-change">↑ 12% from yesterday</span></div></div>
        <div class="overview-row"><div class="overview-label">Active Patients</div><div class="overview-val">156 <span class="overview-change">↑ 8% of total</span></div></div>
        <div class="overview-row"><div class="overview-label">New Patients</div><div class="overview-val">156 <span class="overview-change">↑ 7% this month</span></div></div>
      </div>
    </div>
  </div>
  @endif

</div><!-- /panel-dashboard -->


{{-- ============================================================
     VERIFICATION CENTER PANEL
     Covers Images 2, 3, 4
     $verificationStep: 1 | 2 | 3
     ============================================================ --}}
<div class="panel{{ isset($verificationStep) ? ' active' : '' }}" id="panel-verification">

  <div class="page-header">
    <div class="page-title">Verification Center</div>
  </div>

  {{-- Stepper --}}
  <div style="display:flex;align-items:center;gap:0;margin-bottom:6px;">
    {{-- Step 1 --}}
    <div style="display:flex;align-items:center;gap:10px;">
      <div class="vc-step-circle {{ isset($verificationStep) && $verificationStep >= 1 ? ($verificationStep > 1 ? 'done' : 'active') : '' }}" id="step-circle-1">
        @if(isset($verificationStep) && $verificationStep > 1)
          <svg width="14" height="14" fill="none" stroke="white" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
        @else
          1
        @endif
      </div>
      <span class="vc-step-label {{ isset($verificationStep) && $verificationStep >= 1 ? ($verificationStep > 1 ? 'done' : 'active') : '' }}" id="step-label-1">Document Submission</span>
    </div>
    <span style="color:var(--gray-300);margin:0 14px;font-size:18px;">→</span>
    {{-- Step 2 --}}
    <div style="display:flex;align-items:center;gap:10px;">
      <div class="vc-step-circle {{ isset($verificationStep) && $verificationStep >= 2 ? ($verificationStep > 2 ? 'done' : 'active') : '' }}" id="step-circle-2">
        @if(isset($verificationStep) && $verificationStep > 2)
          <svg width="14" height="14" fill="none" stroke="white" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
        @else
          2
        @endif
      </div>
      <span class="vc-step-label {{ isset($verificationStep) && $verificationStep >= 2 ? ($verificationStep > 2 ? 'done' : 'active') : '' }}" id="step-label-2">Review Process</span>
    </div>
    <span style="color:var(--gray-300);margin:0 14px;font-size:18px;">→</span>
    {{-- Step 3 --}}
    <div style="display:flex;align-items:center;gap:10px;">
      <div class="vc-step-circle {{ isset($verificationStep) && $verificationStep >= 3 ? 'active' : '' }}" id="step-circle-3">3</div>
      <span class="vc-step-label {{ isset($verificationStep) && $verificationStep >= 3 ? 'active' : '' }}" id="step-label-3">Verification Result</span>
    </div>
  </div>

  {{-- ======================== STEP 1 ======================== --}}
  <div id="vc-step-1" style="{{ isset($verificationStep) && $verificationStep !== 1 ? 'display:none;' : '' }}">
    <div style="font-size:12.5px;color:var(--gray-500);margin-bottom:18px;margin-top:6px;">Step 1 of 3</div>
    <div class="vc-body">
      <div class="vc-step-title">Document Submission</div>
      <div class="vc-step-sub">Please upload clear and valid documents. Accepted file formats: JPG, PNG, PDF.</div>

      <div class="doc-grid">
        {{-- PRC ID --}}
        <div class="doc-card">
          <div class="doc-card-preview">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none"><rect x="4" y="10" width="40" height="28" rx="4" fill="#DBEAFE"/><rect x="8" y="14" width="14" height="16" rx="2" fill="#BFDBFE"/><circle cx="15" cy="20" r="4" fill="#93C5FD"/><rect x="8" y="26" width="14" height="2" rx="1" fill="#60A5FA"/><rect x="26" y="16" width="14" height="2" rx="1" fill="#BFDBFE"/><rect x="26" y="21" width="10" height="2" rx="1" fill="#BFDBFE"/><rect x="26" y="26" width="12" height="2" rx="1" fill="#BFDBFE"/></svg>
          </div>
          <div class="doc-card-right">
            <div class="doc-card-name">PRC ID</div>
            <label class="upload-btn" for="upload-prc">
              <svg width="18" height="18" fill="none" stroke="#1266FA" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
              <span class="upload-btn-label">Upload File</span>
              <span class="upload-btn-hint">JPG, PNG, PDF (Max 5MB)</span>
              <input type="file" id="upload-prc" style="display:none;" accept=".jpg,.jpeg,.png,.pdf" onchange="handleFileUpload(this,'prc-name')">
            </label>
            <div id="prc-name" style="font-size:11px;color:var(--green);margin-top:4px;display:none;"></div>
          </div>
        </div>
        {{-- Valid Government ID --}}
        <div class="doc-card">
          <div class="doc-card-preview">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none"><rect x="4" y="10" width="40" height="28" rx="4" fill="#DBEAFE"/><rect x="8" y="14" width="14" height="16" rx="2" fill="#BFDBFE"/><circle cx="15" cy="20" r="4" fill="#93C5FD"/><rect x="8" y="26" width="14" height="2" rx="1" fill="#60A5FA"/><rect x="26" y="16" width="14" height="2" rx="1" fill="#BFDBFE"/><rect x="26" y="21" width="10" height="2" rx="1" fill="#BFDBFE"/><rect x="26" y="26" width="12" height="2" rx="1" fill="#BFDBFE"/></svg>
          </div>
          <div class="doc-card-right">
            <div class="doc-card-name">Valid Government ID</div>
            <label class="upload-btn" for="upload-govid">
              <svg width="18" height="18" fill="none" stroke="#1266FA" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
              <span class="upload-btn-label">Upload File</span>
              <span class="upload-btn-hint">JPG, PNG, PDF (Max 5MB)</span>
              <input type="file" id="upload-govid" style="display:none;" accept=".jpg,.jpeg,.png,.pdf" onchange="handleFileUpload(this,'govid-name')">
            </label>
            <div id="govid-name" style="font-size:11px;color:var(--green);margin-top:4px;display:none;"></div>
          </div>
        </div>
        {{-- Diploma / Certificate --}}
        <div class="doc-card">
          <div class="doc-card-preview">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none"><rect x="8" y="6" width="32" height="36" rx="4" fill="#DBEAFE"/><rect x="12" y="12" width="24" height="3" rx="1.5" fill="#93C5FD"/><rect x="14" y="18" width="20" height="2" rx="1" fill="#BFDBFE"/><rect x="14" y="23" width="16" height="2" rx="1" fill="#BFDBFE"/><rect x="14" y="28" width="18" height="2" rx="1" fill="#BFDBFE"/><circle cx="24" cy="38" r="4" fill="#93C5FD"/><path d="M22 38l1.5 1.5L27 36" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </div>
          <div class="doc-card-right">
            <div class="doc-card-name">Diploma / Certificate</div>
            <label class="upload-btn" for="upload-diploma">
              <svg width="18" height="18" fill="none" stroke="#1266FA" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
              <span class="upload-btn-label">Upload File</span>
              <span class="upload-btn-hint">JPG, PNG, PDF (Max 10MB)</span>
              <input type="file" id="upload-diploma" style="display:none;" accept=".jpg,.jpeg,.png,.pdf" onchange="handleFileUpload(this,'diploma-name')">
            </label>
            <div id="diploma-name" style="font-size:11px;color:var(--green);margin-top:4px;display:none;"></div>
          </div>
        </div>
        {{-- Curriculum Vitae --}}
        <div class="doc-card">
          <div class="doc-card-preview">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none"><rect x="10" y="4" width="28" height="40" rx="4" fill="#DBEAFE"/><rect x="14" y="12" width="20" height="3" rx="1.5" fill="#93C5FD"/><rect x="14" y="18" width="16" height="2" rx="1" fill="#BFDBFE"/><rect x="14" y="23" width="20" height="2" rx="1" fill="#BFDBFE"/><rect x="14" y="28" width="14" height="2" rx="1" fill="#BFDBFE"/><rect x="14" y="33" width="18" height="2" rx="1" fill="#BFDBFE"/><path d="M32 4v8h6" fill="none" stroke="#93C5FD" stroke-width="1.5"/></svg>
          </div>
          <div class="doc-card-right">
            <div class="doc-card-name">Curriculum Vitae (CV)</div>
            <label class="upload-btn" for="upload-cv">
              <svg width="18" height="18" fill="none" stroke="#1266FA" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
              <span class="upload-btn-label">Upload File</span>
              <span class="upload-btn-hint">PDF (Max 10MB)</span>
              <input type="file" id="upload-cv" style="display:none;" accept=".pdf" onchange="handleFileUpload(this,'cv-name')">
            </label>
            <div id="cv-name" style="font-size:11px;color:var(--green);margin-top:4px;display:none;"></div>
          </div>
        </div>
      </div>

      <div class="vc-agree">
        <input type="checkbox" id="agree-terms">
        <label class="vc-agree-text" for="agree-terms">
          I agree to the <a href="#">Terms and Conditions</a> and <a href="#">Privacy Policy</a>.
        </label>
      </div>

      <button class="vc-next-btn" onclick="goToStep(2)">Next</button>
    </div>
  </div>

  {{-- ======================== STEP 2 ======================== --}}
  <div id="vc-step-2" style="{{ !isset($verificationStep) || $verificationStep !== 2 ? 'display:none;' : '' }}">
    <div style="font-size:12.5px;color:var(--gray-500);margin-bottom:18px;margin-top:6px;">Step 2 of 3</div>
    <div class="vc-body">
      <div class="vc-step-title">Review Process</div>
      <div class="vc-step-sub">We have received your documents and our team is now reviewing them.</div>

      <div class="vc-review-wrap">
        {{-- Documents-with-magnifying-glass illustration --}}
        <div class="vc-review-img">
          <img src="{{ asset('images/2ndVeri.png') }}" alt="Verification review illustration" style="max-width:100%;height:auto;display:block;" />
        </div>

        <div class="vc-what-next" style="max-width:520px;width:100%;">
          <div class="vc-what-next-title">What happens next?</div>
          <div class="vc-what-next-text">
            Our team will carefully review your documents. You will receive an email notification within <strong>3 business days</strong> once your account is verified.
          </div>
        </div>
      </div>

      <div style="margin-top:28px;">
        <button class="vc-next-btn" onclick="goToStep(3)">Next</button>
      </div>
    </div>
  </div>

  {{-- ======================== STEP 3 ======================== --}}
  <div id="vc-step-3" style="{{ !isset($verificationStep) || $verificationStep !== 3 ? 'display:none;' : '' }}">
    <div style="font-size:12.5px;color:var(--gray-500);margin-bottom:18px;margin-top:6px;">Step 3 of 3</div>
    <div class="vc-body">
      <div class="vc-step-title">Verification Submitted!</div>

      <div class="vc-submitted-wrap">
        {{-- Verification completed illustration --}}
        <div class="vc-submitted-img">
          <img src="{{ asset('images/3rdVeri.png') }}" alt="Verification completed illustration" style="max-width:100%;height:auto;display:block;" />
        </div>

        <div class="vc-submitted-text">
          Thank you! Your documents have been submitted successfully.<br>
          Our team will review your submission and notify you via email<br>
          within <strong>3 business days</strong>.
        </div>

        <button class="vc-back-btn" onclick="showPanel('dashboard',null)">
          <svg width="16" height="16" fill="none" stroke="white" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
          Back to Dashboard
        </button>
      </div>
    </div>
  </div>

</div><!-- /panel-verification -->


<!-- ===== APPOINTMENTS PANEL ===== -->
<div class="panel" id="panel-appointments">
  <div class="page-header">
    <div class="page-title">Appointments</div>
    <div class="page-subtitle">View and manage all appointments</div>
  </div>
  <div class="tab-bar">
    <button class="tab active" onclick="setTab(this)">All</button>
    <button class="tab" onclick="setTab(this)">Upcoming</button>
    <button class="tab" onclick="setTab(this)">Completed</button>
    <button class="tab" onclick="setTab(this)">Cancelled</button>
  </div>
  <div class="table-toolbar">
    <div class="toolbar-left">Showing 1 to 10 of 156 appointments</div>
    <div class="toolbar-right">
      <div class="search-box">
        <svg width="14" height="14" fill="none" stroke="var(--gray-300)" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" placeholder="Search appointments...">
      </div>

      <button class="filter-btn"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></button>
    </div>
  </div>
  <div class="card" style="overflow:hidden;">
    <table class="data-table">
      <thead><tr><th>DATE & TIME</th><th>PATIENT</th><th>TYPE</th><th>PROVIDER</th><th>DURA.</th><th>STATUS</th><th>PAYMENT</th><th></th></tr></thead>
      <tbody>
        <tr><td><div style="font-weight:600;color:var(--blue-dark);">May 26, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">10:00 AM</div></td><td><div class="patient-cell"><div class="patient-initials" style="background:#818cf8;"><img src="/images/user1.jpeg" alt="John Dela Cruz"></div><div><div class="patient-name">John Dela Cruz</div></div></div></td><td style="color:var(--gray-600);">Initial Consultation</td><td style="color:var(--gray-600);">Dr. Maria Santos</td><td style="color:var(--gray-600);">60 min</td><td><span class="badge badge-confirmed">Confirmed</span></td><td style="font-size:13px;color:var(--gray-600);">Paid</td><td><button class="action-link">View</button></td></tr>
        <tr><td><div style="font-weight:600;color:var(--blue-dark);">May 21, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">02:00 PM</div></td><td><div class="patient-cell"><div class="patient-initials" style="background:#34d399;"><img src="/images/user2.jpeg" alt="Maria Garcia"></div><div><div class="patient-name">Maria Garcia</div></div></div></td><td style="color:var(--gray-600);">Follow-up Session</td><td style="color:var(--gray-600);">Dr. Maria Santos</td><td style="color:var(--gray-600);">45 min</td><td><span class="badge badge-confirmed">Confirmed</span></td><td style="font-size:13px;color:var(--gray-600);">Paid</td><td><button class="action-link">View</button></td></tr>
        <tr><td><div style="font-weight:600;color:var(--blue-dark);">May 21, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">03:30 PM</div></td><td><div class="patient-cell"><div class="patient-initials" style="background:#fb923c;"><img src="/images/user3.jpeg" alt="Kevin Reyes"></div><div><div class="patient-name">Kevin Reyes</div></div></div></td><td style="color:var(--gray-600);">Therapy Session</td><td style="color:var(--gray-600);">Dr. Juan Dela Cruz</td><td style="color:var(--gray-600);">60 min</td><td><span class="badge badge-pending">Pending</span></td><td style="font-size:13px;color:var(--gray-600);">Pending</td><td><button class="action-link">View</button></td></tr>
        <tr><td><div style="font-weight:600;color:var(--blue-dark);">May 21, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">05:00 PM</div></td><td><div class="patient-cell"><div class="patient-initials" style="background:#a78bfa;"><img src="/images/user4.jpeg" alt="Michelle Tan"></div><div><div class="patient-name">Michelle Tan</div></div></div></td><td style="color:var(--gray-600);">Counseling</td><td style="color:var(--gray-600);">Dr. Ana Lim</td><td style="color:var(--gray-600);">45 min</td><td><span class="badge badge-confirmed">Confirmed</span></td><td style="font-size:13px;color:var(--gray-600);">Paid</td><td><button class="action-link">View</button></td></tr>
        <tr><td><div style="font-weight:600;color:var(--blue-dark);">May 20, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">11:00 AM</div></td><td><div class="patient-cell"><div class="patient-initials" style="background:#34d399;"><img src="/images/user5.jpeg" alt="Anna Garcia"></div><div><div class="patient-name">Anna Garcia</div></div></div></td><td style="color:var(--gray-600);">Therapy Session</td><td style="color:var(--gray-600);">Dr. Maria Santos</td><td style="color:var(--gray-600);">60 min</td><td><span class="badge badge-confirmed">Confirmed</span></td><td style="font-size:13px;color:var(--gray-600);">Paid</td><td><button class="action-link">View</button></td></tr>
        <tr><td><div style="font-weight:600;color:var(--blue-dark);">May 20, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">01:00 PM</div></td><td><div class="patient-cell"><div class="patient-initials" style="background:#818cf8;"><img src="/images/user1.jpeg" alt="Peter Lin"></div><div><div class="patient-name">Peter Lin</div></div></div></td><td style="color:var(--gray-600);">Follow-up Session</td><td style="color:var(--gray-600);">Dr. Juan Dela Cruz</td><td style="color:var(--gray-600);">45 min</td><td><span class="badge badge-confirmed">Confirmed</span></td><td style="font-size:13px;color:var(--gray-600);">Paid</td><td><button class="action-link">View</button></td></tr>
        <tr><td><div style="font-weight:600;color:var(--blue-dark);">May 19, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">09:00 AM</div></td><td><div class="patient-cell"><div class="patient-initials" style="background:#f472b6;"><img src="/images/user2.jpeg" alt="Rochelle Valdez"></div><div><div class="patient-name">Rochelle Valdez</div></div></div></td><td style="color:var(--gray-600);">Online Counseling</td><td style="color:var(--gray-600);">Dr. Ana Lim</td><td style="color:var(--gray-600);">45 min</td><td><span class="badge badge-confirmed">Confirmed</span></td><td style="font-size:13px;color:var(--gray-600);">Paid</td><td><button class="action-link">View</button></td></tr>
        <tr><td><div style="font-weight:600;color:var(--blue-dark);">May 18, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">04:00 PM</div></td><td><div class="patient-cell"><div class="patient-initials" style="background:#818cf8;"><img src="/images/user3.jpeg" alt="Juan Dela Cruz"></div><div><div class="patient-name">Juan Dela Cruz</div></div></div></td><td style="color:var(--gray-600);">Therapy Session</td><td style="color:var(--gray-600);">Dr. Maria Santos</td><td style="color:var(--gray-600);">60 min</td><td><span class="badge badge-cancelled">Cancelled</span></td><td style="font-size:13px;color:var(--gray-600);">Paid</td><td><button class="action-link">View</button></td></tr>
        <tr><td><div style="font-weight:600;color:var(--blue-dark);">May 18, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">10:00 AM</div></td><td><div class="patient-cell"><div class="patient-initials" style="background:#fbbf24;"><img src="/images/user4.jpeg" alt="Sarah Johnson"></div><div><div class="patient-name">Sarah Johnson</div></div></div></td><td style="color:var(--gray-600);">Counseling</td><td style="color:var(--gray-600);">Dr. Ana Lim</td><td style="color:var(--gray-600);">45 min</td><td><span class="badge badge-confirmed">Confirmed</span></td><td style="font-size:13px;color:var(--gray-600);">Paid</td><td><button class="action-link">View</button></td></tr>
        <tr><td><div style="font-weight:600;color:var(--blue-dark);">May 17, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">02:00 PM</div></td><td><div class="patient-cell"><div class="patient-initials" style="background:#34d399;"><img src="/images/user5.jpeg" alt="Mark Anthony"></div><div><div class="patient-name">Mark Anthony</div></div></div></td><td style="color:var(--gray-600);">Follow-up Session</td><td style="color:var(--gray-600);">Dr. Juan Dela Cruz</td><td style="color:var(--gray-600);">45 min</td><td><span class="badge badge-confirmed">Confirmed</span></td><td style="font-size:13px;color:var(--gray-600);">Paid</td><td><button class="action-link">View</button></td></tr>
      </tbody>
    </table>
    <div class="pagination">
      <div class="page-num active">1</div><div class="page-num">2</div><div class="page-num">3</div><div class="page-dots">...</div><div class="page-num">16</div>
    </div>
  </div>
</div>

<!-- ===== PATIENTS PANEL ===== -->
<div class="panel" id="panel-patients">
  <div class="page-header">
    <div class="page-title">Patients</div>
    <div class="page-subtitle">Manage your patients and view their information.</div>
  </div>
  <div class="tab-bar">
    <button class="tab active" onclick="setTab(this)">All Patients</button>
    <button class="tab" onclick="setTab(this)">Active</button>
    <button class="tab" onclick="setTab(this)">Inactive</button>
    <button class="tab" onclick="setTab(this)">Follow-ups</button>
  </div>
  <div class="table-toolbar">
    <div class="toolbar-left">Showing 1 to 10 of 10 patients</div>
    <div class="toolbar-right">
      <div class="search-box"><svg width="14" height="14" fill="none" stroke="var(--gray-300)" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg><input type="text" placeholder="Search patients..."></div>
      <button class="filter-btn"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg> Filter</button>
    </div>
  </div>
  <div class="card" style="overflow:hidden;">
    <table class="data-table">
      <thead><tr><th>PATIENT</th><th>CONTACT</th><th>LAST APPOINTMENT</th><th>STATUS</th><th>ACTIONS</th></tr></thead>
      <tbody>
        <tr><td><div class="patient-cell"><div class="patient-initials" style="background:#818cf8;"><img src="/images/user1.jpeg" alt="John Dela Cruz"></div><div><div class="patient-name">John Dela Cruz</div><div class="patient-sub">28 years old · Male</div></div></div></td><td><div style="font-size:13px;">0917 123 4567</div><div style="font-size:11.5px;color:var(--gray-400);">john.delacruz@email.com</div></td><td><div style="font-size:13px;font-weight:600;color:var(--blue-dark);">May 26, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">Initial Consultation</div></td><td><span class="badge badge-active">Active</span></td><td><button class="action-link">View</button></td></tr>
        <tr><td><div class="patient-cell"><div class="patient-initials" style="background:#34d399;"><img src="/images/user2.jpeg" alt="Maria Garcia"></div><div><div class="patient-name">Maria Garcia</div><div class="patient-sub">32 years old · Female</div></div></div></td><td><div style="font-size:13px;">0968 234 5678</div><div style="font-size:11.5px;color:var(--gray-400);">maria.garcia@email.com</div></td><td><div style="font-size:13px;font-weight:600;color:var(--blue-dark);">May 21, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">Follow-up Session</div></td><td><span class="badge badge-active">Active</span></td><td><button class="action-link">View</button></td></tr>
        <tr><td><div class="patient-cell"><div class="patient-initials" style="background:#fb923c;"><img src="/images/user3.jpeg" alt="Kevin Reyes"></div><div><div class="patient-name">Kevin Reyes</div><div class="patient-sub">21 years old · Male</div></div></div></td><td><div style="font-size:13px;">0930 345 6789</div><div style="font-size:11.5px;color:var(--gray-400);">kevin.reyes@email.com</div></td><td><div style="font-size:13px;font-weight:600;color:var(--blue-dark);">May 21, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">Therapy Session</div></td><td><span class="badge badge-active">Active</span></td><td><button class="action-link">View</button></td></tr>
        <tr><td><div class="patient-cell"><div class="patient-initials" style="background:#a78bfa;"><img src="/images/user4.jpeg" alt="Michelle Tan"></div><div><div class="patient-name">Michelle Tan</div><div class="patient-sub">29 years old · Female</div></div></div></td><td><div style="font-size:13px;">0911 456 7890</div><div style="font-size:11.5px;color:var(--gray-400);">michelle.tan@email.com</div></td><td><div style="font-size:13px;font-weight:600;color:var(--blue-dark);">May 21, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">Counseling</div></td><td><span class="badge badge-active">Active</span></td><td><button class="action-link">View</button></td></tr>
        <tr><td><div class="patient-cell"><div class="patient-initials" style="background:#34d399;"><img src="/images/user5.jpeg" alt="Anna Garcia"></div><div><div class="patient-name">Anna Garcia</div><div class="patient-sub">30 years old · Female</div></div></div></td><td><div style="font-size:13px;">0951 567 8901</div><div style="font-size:11.5px;color:var(--gray-400);">anna.garcia@email.com</div></td><td><div style="font-size:13px;font-weight:600;color:var(--blue-dark);">May 20, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">Therapy Session</div></td><td><span class="badge badge-active">Active</span></td><td><button class="action-link">View</button></td></tr>
        <tr><td><div class="patient-cell"><div class="patient-initials" style="background:#818cf8;"><img src="/images/user1.jpeg" alt="Peter Lin"></div><div><div class="patient-name">Peter Lin</div><div class="patient-sub">27 years old · Male</div></div></div></td><td><div style="font-size:13px;">0923 678 9012</div><div style="font-size:11.5px;color:var(--gray-400);">peter.lin@email.com</div></td><td><div style="font-size:13px;font-weight:600;color:var(--blue-dark);">May 20, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">Follow-up Session</div></td><td><span class="badge badge-inactive">Inactive</span></td><td><button class="action-link">View</button></td></tr>
        <tr><td><div class="patient-cell"><div class="patient-initials" style="background:#f472b6;"><img src="/images/user2.jpeg" alt="Rochelle Valdez"></div><div><div class="patient-name">Rochelle Valdez</div><div class="patient-sub">26 years old · Female</div></div></div></td><td><div style="font-size:13px;">0945 789 0123</div><div style="font-size:11.5px;color:var(--gray-400);">rochelle.valdez@email.com</div></td><td><div style="font-size:13px;font-weight:600;color:var(--blue-dark);">May 19, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">Online Counseling</div></td><td><span class="badge badge-active">Active</span></td><td><button class="action-link">View</button></td></tr>
        <tr><td><div class="patient-cell"><div class="patient-initials" style="background:#818cf8;"><img src="/images/user3.jpeg" alt="Juan Dela Cruz"></div><div><div class="patient-name">Juan Dela Cruz</div><div class="patient-sub">25 years old · Male</div></div></div></td><td><div style="font-size:13px;">0925 987 1234</div><div style="font-size:11.5px;color:var(--gray-400);">juan.delacruz@email.com</div></td><td><div style="font-size:13px;font-weight:600;color:var(--blue-dark);">May 18, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">Therapy Session</div></td><td><span class="badge badge-inactive">Inactive</span></td><td><button class="action-link">View</button></td></tr>
        <tr><td><div class="patient-cell"><div class="patient-initials" style="background:#fbbf24;"><img src="/images/user4.jpeg" alt="Sarah Johnson"></div><div><div class="patient-name">Sarah Johnson</div><div class="patient-sub">31 years old · Female</div></div></div></td><td><div style="font-size:13px;">0936 901 2345</div><div style="font-size:11.5px;color:var(--gray-400);">sarah.johnson@email.com</div></td><td><div style="font-size:13px;font-weight:600;color:var(--blue-dark);">May 18, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">Counseling</div></td><td><span class="badge badge-active">Active</span></td><td><button class="action-link">View</button></td></tr>
        <tr><td><div class="patient-cell"><div class="patient-initials" style="background:#34d399;"><img src="/images/user5.jpeg" alt="Mark Anthony"></div><div><div class="patient-name">Mark Anthony</div><div class="patient-sub">29 years old · Male</div></div></div></td><td><div style="font-size:13px;">0921 012 3456</div><div style="font-size:11.5px;color:var(--gray-400);">mark.anthony@email.com</div></td><td><div style="font-size:13px;font-weight:600;color:var(--blue-dark);">May 17, 2025</div><div style="font-size:11.5px;color:var(--gray-400);">Follow-up Session</div></td><td><span class="badge badge-inactive">Inactive</span></td><td><button class="action-link">View</button></td></tr>
      </tbody>
    </table>
    <div class="pagination"><div class="page-num active">1</div><div class="page-num">2</div><div class="page-num">3</div><div class="page-dots">...</div><div class="page-num">16</div></div>
  </div>
</div>

<!-- ===== SCHEDULE PANEL ===== -->
<div class="panel" id="panel-schedule">
  <div class="page-header">
    <div class="page-title">Schedule</div>
    <div class="page-subtitle">View and manage your weekly schedule.</div>
  </div>
  <div class="schedule-controls">
    <button class="view-btn active" onclick="setViewBtn(this)">Today</button>
    <button class="view-btn" onclick="setViewBtn(this)">Week</button>
    <button class="view-btn" onclick="setViewBtn(this)">Month</button>
  </div>
  <div class="calendar-wrap">
    <div class="calendar-header">
      <button class="cal-nav-btn" onclick="showToast('Previous week')"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg></button>
      <div class="cal-week-label">May 18 – May 24, 2025</div>
      <button class="cal-nav-btn" onclick="showToast('Next week')"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></button>
    </div>
    <div class="calendar-grid">
      <div style="padding:10px 8px;border-bottom:1px solid var(--gray-100);"></div>
      <div class="cal-day-header">Sun 18</div><div class="cal-day-header">Mon 19</div><div class="cal-day-header">Tue 20</div>
      <div class="cal-day-header today-col"><div><div class="cal-day-num today">21</div><div style="font-size:10px;margin-top:2px;">Wed</div></div></div>
      <div class="cal-day-header">Thu 22</div><div class="cal-day-header">Fri 23</div><div class="cal-day-header">Sat 24</div>
      <div class="cal-time-col"><div class="cal-time-slot"><span class="cal-time-label">8 AM</span></div></div>
      <div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div>
      <div class="cal-time-col"><div class="cal-time-slot"><span class="cal-time-label">9 AM</span></div></div>
      <div class="cal-cell"></div>
      <div class="cal-cell" style="position:relative;"><div class="cal-event event-green" style="top:2px;height:52px;"><div>John Dela Cruz</div><div style="font-weight:400;font-size:10px;">Initial Consultation</div></div></div>
      <div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div>
      <div class="cal-time-col"><div class="cal-time-slot"><span class="cal-time-label">10 AM</span></div></div>
      <div class="cal-cell"></div><div class="cal-cell"></div>
      <div class="cal-cell" style="position:relative;"><div class="cal-event event-blue" style="top:2px;height:52px;"><div>Maria Garcia</div><div style="font-weight:400;font-size:10px;">Follow-up Session</div></div></div>
      <div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div>
      <div class="cal-time-col"><div class="cal-time-slot"><span class="cal-time-label">11 AM</span></div></div>
      <div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div>
      <div class="cal-cell" style="position:relative;"><div class="cal-event event-blue" style="top:2px;height:52px;"><div>Kevin Reyes</div><div style="font-weight:400;font-size:10px;">Therapy Session</div></div></div>
      <div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div>
      <div class="cal-time-col"><div class="cal-time-slot"><span class="cal-time-label">12 PM</span></div></div>
      <div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div>
      <div class="cal-time-col"><div class="cal-time-slot"><span class="cal-time-label">1 PM</span></div></div>
      <div class="cal-cell"></div>
      <div class="cal-cell" style="position:relative;"><div class="cal-event event-yellow" style="top:2px;height:52px;"><div>Anna Garcia</div><div style="font-weight:400;font-size:10px;">Therapy Session</div></div></div>
      <div class="cal-cell"></div>
      <div class="cal-cell" style="position:relative;"><div class="cal-event event-purple" style="top:2px;height:52px;"><div>Michelle Tan</div><div style="font-weight:400;font-size:10px;">Counseling</div></div></div>
      <div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div>
      <div class="cal-time-col"><div class="cal-time-slot"><span class="cal-time-label">2 PM</span></div></div>
      <div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div>
      <div class="cal-time-col"><div class="cal-time-slot"><span class="cal-time-label">3 PM</span></div></div>
      <div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div>
      <div class="cal-cell" style="position:relative;"><div class="cal-event event-blue" style="top:2px;height:52px;"><div>Peter Lin</div><div style="font-weight:400;font-size:10px;">Follow-up Session</div></div></div>
      <div class="cal-cell"></div>
      <div class="cal-time-col"><div class="cal-time-slot"><span class="cal-time-label">4 PM</span></div></div>
      <div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div>
      <div class="cal-time-col"><div class="cal-time-slot"><span class="cal-time-label">5 PM</span></div></div>
      <div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div><div class="cal-cell"></div>
    </div>
    <div class="cal-legend">
      <div class="legend-item"><div class="legend-dot" style="background:var(--green);"></div> Confirmed</div>
      <div class="legend-item"><div class="legend-dot" style="background:#eab308;"></div> Pending</div>
      <div class="legend-item"><div class="legend-dot" style="background:#3b82f6;"></div> Completed</div>
      <div class="legend-item"><div class="legend-dot" style="background:#e11d48;"></div> Cancelled</div>
    </div>
  </div>
</div>

<!-- ===== EARNINGS PANEL ===== -->
<div class="panel" id="panel-earnings">
  <div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;">
    <div>
      <div class="page-title">Earnings / Analytics</div>
      <div class="page-subtitle">Track your earnings and financial performance.</div>
    </div>
    <select class="period-select"><option>This Month (May 2026)</option><option>Last Month</option><option>Last 3 Months</option></select>
  </div>
  <div class="earnings-top">
    <div class="stat-card"><div class="stat-label">Total Earnings</div><div class="stat-num green" style="font-size:22px;">₱24,075.00</div><div class="stat-change up"><svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg> 18% vs Apr 2025</div></div>
    <div class="stat-card"><div class="stat-label">Total Transactions</div><div class="stat-num">32</div><div class="stat-change up"><svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg> 18% vs Apr 2025</div></div>
    <div class="stat-card"><div class="stat-label">Paid Appointments</div><div class="stat-num">30</div><div class="stat-change up"><svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg> 15% vs Apr 2025</div></div>
    <div class="stat-card"><div class="stat-label">Unpaid Appointments</div><div class="stat-num">2</div><div class="stat-change neutral">→ 0% vs Apr 2025</div></div>
    <div class="stat-card"><div class="stat-label">Avg. Order Value</div><div class="stat-num" style="font-size:20px;">₱802.50</div><div class="stat-change up"><svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg> 8% vs Apr 2025</div></div>
  </div>
  <div class="earnings-grid">
    <div class="chart-area">
      <div class="chart-title">Earnings Trend</div>
      <div class="chart-canvas-wrap">
        <svg class="chart-svg" viewBox="0 0 560 180" xmlns="http://www.w3.org/2000/svg">
          <line x1="40" y1="20" x2="540" y2="20" stroke="#E5E5E5" stroke-width="1"/><line x1="40" y1="55" x2="540" y2="55" stroke="#E5E5E5" stroke-width="1"/><line x1="40" y1="90" x2="540" y2="90" stroke="#E5E5E5" stroke-width="1"/><line x1="40" y1="125" x2="540" y2="125" stroke="#E5E5E5" stroke-width="1"/><line x1="40" y1="160" x2="540" y2="160" stroke="#E5E5E5" stroke-width="1"/>
          <text x="32" y="24" text-anchor="end" font-size="10" fill="#94A3B8">₱25K</text><text x="32" y="59" text-anchor="end" font-size="10" fill="#94A3B8">₱20K</text><text x="32" y="94" text-anchor="end" font-size="10" fill="#94A3B8">₱15K</text><text x="32" y="129" text-anchor="end" font-size="10" fill="#94A3B8">₱10K</text><text x="32" y="164" text-anchor="end" font-size="10" fill="#94A3B8">₱5K</text>
          <defs><linearGradient id="areaGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#1266FA" stop-opacity="0.15"/><stop offset="100%" stop-color="#1266FA" stop-opacity="0.01"/></linearGradient></defs>
          <path d="M50,160 L90,145 L130,130 L170,110 L210,80 L250,60 L290,40 L330,55 L370,70 L410,65 L450,75 L490,72 L530,68 L530,160 Z" fill="url(#areaGrad)"/>
          <path d="M50,160 L90,145 L130,130 L170,110 L210,80 L250,60 L290,40 L330,55 L370,70 L410,65 L450,75 L490,72 L530,68" fill="none" stroke="#1266FA" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
          <text x="50" y="175" text-anchor="middle" font-size="9" fill="#94A3B8">May 1</text><text x="170" y="175" text-anchor="middle" font-size="9" fill="#94A3B8">May 6</text><text x="290" y="175" text-anchor="middle" font-size="9" fill="#94A3B8">May 11</text><text x="370" y="175" text-anchor="middle" font-size="9" fill="#94A3B8">May 16</text><text x="450" y="175" text-anchor="middle" font-size="9" fill="#94A3B8">May 21</text><text x="530" y="175" text-anchor="middle" font-size="9" fill="#94A3B8">May 31</text>
        </svg>
      </div>
    </div>
    <div class="donut-card">
      <div class="donut-title">Earnings by Service Type</div>
      <div class="donut-wrap">
        <div class="donut-svg-wrap">
          <svg width="130" height="130" viewBox="0 0 130 130">
            <circle cx="65" cy="65" r="50" fill="none" stroke="#E5E5E5" stroke-width="22"/>
            <circle cx="65" cy="65" r="50" fill="none" stroke="#1266FA" stroke-width="22" stroke-dasharray="204 314" stroke-dashoffset="0" transform="rotate(-90 65 65)"/>
            <circle cx="65" cy="65" r="50" fill="none" stroke="#B6B7E4" stroke-width="22" stroke-dasharray="75 314" stroke-dashoffset="-204" transform="rotate(-90 65 65)"/>
            <circle cx="65" cy="65" r="50" fill="none" stroke="#C5C5C8" stroke-width="22" stroke-dasharray="35 314" stroke-dashoffset="-279" transform="rotate(-90 65 65)"/>
          </svg>
          <div class="donut-center"><div class="donut-center-val">₱24,075</div><div class="donut-center-label">Total</div></div>
        </div>
        <div class="donut-legend">
          <div class="donut-legend-item"><div class="donut-dot" style="background:#1266FA;"></div><div><div class="donut-legend-label">Online Consultation</div><div style="font-size:11px;color:var(--gray-400);">₱15,706 (65%)</div></div></div>
          <div class="donut-legend-item"><div class="donut-dot" style="background:#B6B7E4;"></div><div><div class="donut-legend-label">Therapy Session</div><div style="font-size:11px;color:var(--gray-400);">₱5,760 (24%)</div></div></div>
          <div class="donut-legend-item"><div class="donut-dot" style="background:#C5C5C8;"></div><div><div class="donut-legend-label">Follow-up Session</div><div style="font-size:11px;color:var(--gray-400);">₱2,609 (11%)</div></div></div>
        </div>
      </div>
    </div>
  </div>
  <div class="transactions-card">
    <div class="transactions-header">
      <div class="card-title">Recent Transactions</div>
      <button class="card-link" onclick="showToast('Viewing all transactions')">View All Transactions</button>
    </div>
    <table class="data-table">
      <thead><tr><th>DATE</th><th>PATIENT</th><th>SERVICE</th><th>AMOUNT</th><th>PAYMENT STATUS</th><th>TRANSACTION ID</th></tr></thead>
      <tbody>
        <tr><td style="color:var(--gray-600);">May 21, 2025</td><td style="font-weight:600;color:var(--blue-dark);">John Dela Cruz</td><td style="color:var(--gray-600);">Initial Consultation</td><td style="font-weight:700;color:var(--blue-dark);">₱1,260.00</td><td><span class="badge badge-paid">Paid</span></td><td style="color:var(--gray-400);font-size:12px;">TRX-20250521-001</td></tr>
        <tr><td style="color:var(--gray-600);">May 21, 2025</td><td style="font-weight:600;color:var(--blue-dark);">Maria Garcia</td><td style="color:var(--gray-600);">Follow-up Session</td><td style="font-weight:700;color:var(--blue-dark);">₱1,260.00</td><td><span class="badge badge-paid">Paid</span></td><td style="color:var(--gray-400);font-size:12px;">TRX-20250521-002</td></tr>
        <tr><td style="color:var(--gray-600);">May 21, 2025</td><td style="font-weight:600;color:var(--blue-dark);">Kevin Reyes</td><td style="color:var(--gray-600);">Therapy Session</td><td style="font-weight:700;color:var(--blue-dark);">₱1,260.00</td><td><span class="badge badge-paid">Paid</span></td><td style="color:var(--gray-400);font-size:12px;">TRX-20250521-003</td></tr>
        <tr><td style="color:var(--gray-600);">May 21, 2025</td><td style="font-weight:600;color:var(--blue-dark);">Michelle Tan</td><td style="color:var(--gray-600);">Online Consultation</td><td style="font-weight:700;color:var(--blue-dark);">₱1,260.00</td><td><span class="badge badge-paid">Paid</span></td><td style="color:var(--gray-400);font-size:12px;">TRX-20250521-004</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- ===== MESSAGES PANEL ===== -->
<div class="panel" id="panel-messages">
  <div class="page-header">
    <div class="page-title">Messages</div>
    <div class="page-subtitle">View and manage patient conversations</div>
  </div>
  <div class="msg-layout">
    <div class="msg-sidebar">
      <div class="msg-sidebar-hdr">
        <div class="msg-sidebar-title">Patient Messages</div>
        <div class="search-wrap">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" class="search-input" placeholder="Search patients...">
        </div>
      </div>
      <div class="msg-list">
        <div class="msg-thread active-thread" onclick="openThread('John Dela Cruz','JD','#818cf8',true,this)">
          <div class="msg-thread-avatar" style="background:#818cf8;"><img src="/images/user2.jpeg" alt="John Dela Cruz"></div>
          <div class="msg-thread-info"><div class="msg-thread-name">John Dela Cruz</div><div class="msg-thread-preview">Let's talk about that. What ...</div></div>
          <div class="msg-thread-meta"><span class="msg-thread-time">9:12 AM</span></div>
        </div>
        <div class="msg-thread" onclick="openThread('Maria Garcia','MG','#34d399',false,this)">
          <div class="msg-thread-avatar" style="background:#34d399;"><img src="/images/user1.jpeg" alt="Maria Garcia"></div>
          <div class="msg-thread-info"><div class="msg-thread-name">Maria Garcia</div><div class="msg-thread-preview">I see. Let's make sure we ...</div></div>
          <div class="msg-thread-meta"><span class="msg-thread-time">10:39 AM</span></div>
        </div>
        <div class="msg-thread" onclick="openThread('Kevin Reyes','KR','#fb923c',false,this)">
          <div class="msg-thread-avatar" style="background:#fb923c;"><img src="/images/user3.jpeg" alt="Kevin Reyes"></div>
          <div class="msg-thread-info"><div class="msg-thread-name">Kevin Reyes</div><div class="msg-thread-preview">That's exactly what habitú...</div></div>
          <div class="msg-thread-meta"><span class="msg-thread-time">11:07 AM</span></div>
        </div>
        <div class="msg-thread" onclick="openThread('Michelle Tan','MT','#a78bfa',false,this)">
          <div class="msg-thread-avatar" style="background:#a78bfa;"><img src="/images/user4.jpeg" alt="Michelle Tan"></div>
          <div class="msg-thread-info"><div class="msg-thread-name">Michelle Tan</div><div class="msg-thread-preview">That's a meaningful shift. L...</div></div>
          <div class="msg-thread-meta"><span class="msg-thread-time">2:09 PM</span></div>
        </div>
        <div class="msg-thread" onclick="openThread('Anna Garcia','AG','#34d399',false,this)">
          <div class="msg-thread-avatar" style="background:#34d399;"><img src="/images/user5.jpeg" alt="Anna Garcia"></div>
          <div class="msg-thread-info"><div class="msg-thread-name">Anna Garcia</div><div class="msg-thread-preview">You're doing the work, Ann...</div></div>
          <div class="msg-thread-meta"><span class="msg-thread-time">1:08 PM</span></div>
        </div>
      </div>
    </div>
    <div class="msg-main" id="msg-main"></div>
  </div>
</div>

<!-- ===== REPORTS PANEL ===== -->
<div class="panel" id="panel-reports">
  <div class="page-header">
    <div class="page-title">Reports</div>
    <div class="page-subtitle">View and manage all appointments</div>
  </div>
  <div class="stats-grid">
    <div class="stat-card"><div class="stat-num" style="color:var(--blue-accent);font-size:28px;">12</div><div class="stat-label">Total Appointments</div><div class="stat-change up"><svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg> 20% from yesterday</div></div>
    <div class="stat-card"><div class="stat-num" style="color:var(--blue-accent);font-size:28px;">8</div><div class="stat-label">Completed</div><div class="stat-change neutral">→ 10% from yesterday</div></div>
    <div class="stat-card"><div class="stat-num" style="color:var(--blue-accent);font-size:28px;">5</div><div class="stat-label">Upcoming</div><div class="stat-change link" onclick="showPanel('appointments',null)">View All</div></div>
    <div class="stat-card"><div class="stat-num green" style="font-size:22px;">24,075</div><div class="stat-label">Total Earnings</div><div class="stat-change neutral" style="color:var(--green);">Today</div></div>
  </div>
  <div class="card" style="padding:32px;text-align:center;color:var(--gray-400);">
    <svg width="48" height="48" fill="none" stroke="var(--gray-200)" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 12px;display:block;"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
    <div style="font-size:14px;font-weight:600;color:var(--gray-600);margin-bottom:4px;">Detailed Reports Coming Soon</div>
    <div style="font-size:13px;">Charts and analytics will appear here once more data is available.</div>
  </div>
</div>

<!-- ===== SETTINGS PANEL ===== -->
<div class="panel" id="panel-settings">
  <div class="page-header">
    <div class="page-title">Settings</div>
    <div class="page-subtitle">Manage your account and preferences</div>
  </div>
  <div class="settings-grid">
    <div class="settings-nav">
      <div class="settings-nav-item active" onclick="setSettingsNav(this)"><svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg> Profile</div>
      <div class="settings-nav-item" onclick="setSettingsNav(this)"><svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg> Security</div>
      <div class="settings-nav-item" onclick="setSettingsNav(this)"><svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg> Notifications</div>
      <div class="settings-nav-item" onclick="setSettingsNav(this)"><svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> Availability</div>
    </div>
    <div class="settings-content">
      <div class="settings-section-title">Profile Information</div>
      <div class="settings-section-sub">Update your personal and professional details.</div>
      <div style="display:flex;align-items:center;gap:16px;margin-bottom:22px;padding-bottom:22px;border-bottom:1px solid var(--gray-100);">
        <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#e0e7ff,#c7d2fe);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="1.5"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div>
          <div style="font-size:14px;font-weight:700;color:var(--blue-dark);margin-bottom:4px;">Dr. Juan Dela Cruz</div>
          <div style="font-size:12.5px;color:var(--gray-500);margin-bottom:8px;">Psychiatrist · PRC Verified</div>
          <button style="padding:6px 14px;background:var(--gray-100);border:1px solid var(--gray-200);border-radius:6px;font-size:12px;font-weight:600;color:var(--gray-600);cursor:pointer;font-family:'Inter',sans-serif;" onclick="showToast('Upload photo clicked')">Change Photo</button>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">First Name</label><input type="text" class="form-input" value="Juan"></div>
        <div class="form-group"><label class="form-label">Last Name</label><input type="text" class="form-input" value="Dela Cruz"></div>
        <div class="form-group"><label class="form-label">Email Address</label><input type="email" class="form-input" value="juan.delacruz@gentletalk.ph"></div>
        <div class="form-group"><label class="form-label">Phone Number</label><input type="tel" class="form-input" value="0917 123 4567"></div>
        <div class="form-group"><label class="form-label">Specialty</label><input type="text" class="form-input" value="Psychiatry"></div>
        <div class="form-group"><label class="form-label">PRC License No.</label><input type="text" class="form-input" value="0123456"></div>
      </div>
      <div class="divider"></div>
      <div class="settings-section-title" style="font-size:14px;margin-bottom:12px;">Notification Preferences</div>
      <div class="toggle-row"><div><div class="toggle-label">New Appointment Alerts</div><div class="toggle-sub">Get notified when a patient books a new session</div></div><label class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></label></div>
      <div class="toggle-row"><div><div class="toggle-label">Message Notifications</div><div class="toggle-sub">Receive alerts for new patient messages</div></div><label class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></label></div>
      <div class="toggle-row"><div><div class="toggle-label">Session Reminders</div><div class="toggle-sub">15-minute reminder before each session</div></div><label class="toggle"><input type="checkbox"><span class="toggle-slider"></span></label></div>
      <div class="toggle-row"><div><div class="toggle-label">Payment Received</div><div class="toggle-sub">Notify when a patient completes payment</div></div><label class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></label></div>
      <div style="margin-top:22px;"><button class="settings-save-btn" onclick="showToast('Settings saved successfully!')">Save Changes</button></div>
    </div>
  </div>
</div>

</div><!-- /content -->
</main>
</div><!-- /flex wrapper -->

@endif {{-- end main layout --}}

<div class="toast" id="toast"></div>

<div class="modal-overlay" id="video-call-modal">
  <div class="modal">
    <div class="modal-hdr">
      <div>
        <div class="modal-title">Live Video Call</div>
        <div class="modal-sub">In progress with your patient</div>
      </div>
      <button class="modal-close" onclick="closeVideoCallModal()"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body video-call-body">
      <div class="video-call-grid">
        <div class="video-stage">
          <div class="video-banner">Video session</div>
          <div class="video-screen">
            <img class="video-screen-img" src="/images/user2.jpeg" alt="Live video preview">
            <div class="video-preview" id="video-call-preview"><img src="/images/doc1.jpeg" alt="Doctor preview"></div>
          </div>
          <div class="video-controls">
            <button class="call-control"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="16" height="16"><path d="M12 18c3.31 0 6-2.69 6-6V5"/><path d="M6 5v7c0 3.31 2.69 6 6 6h3"/></svg>Mute</button>
            <button class="call-control"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="16" height="16"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M16 11.5l4 2.5V10"/></svg>Camera</button>
            <button class="call-control"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="16" height="16"><path d="M12 5v14"/><path d="M5 12h14"/></svg>Switch</button>
            <button class="call-control"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="16" height="16"><path d="M5 17h14"/><path d="M8 13h8"/><path d="M10 9h4"/></svg>Speaker</button>
          </div>
        </div>
        <div class="call-notes">
          <div class="notes-title">Clinical Notes</div>
          <div class="notes-sub">Add observations, symptoms, and treatment notes during the call.</div>
          <div class="note-field"><label>Symptoms</label><select><option>Select or type symptoms</option><option>Anxiety</option><option>Depression</option><option>Insomnia</option></select></div>
          <div class="note-field"><label>Causes / Triggers</label><select><option>Select or type causes or triggers</option><option>Work stress</option><option>Sleep disruption</option><option>Relationship strain</option></select></div>
          <div class="note-field"><label>Medication</label><input type="text" placeholder="Medication name"></div>
          <div class="note-field"><label>Dosage</label><select><option>Dosage</option><option>5 mg</option><option>10 mg</option><option>20 mg</option></select></div>
          <div class="note-field"><label>Frequency</label><select><option>Frequency</option><option>Once daily</option><option>Twice daily</option><option>As needed</option></select></div>
          <div class="note-field"><label>Prescription notes</label><input type="text" placeholder="Prescription details"></div>
          <div class="note-field"><label>Session notes</label><textarea placeholder="Type clinical notes here..."></textarea></div>
          <div class="video-note-actions">
            <button class="btn-secondary-outline" onclick="closeVideoCallModal()">End Call</button>
            <button class="btn-primary" onclick="showToast('Notes saved')">Save Notes</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// ===== NAVIGATION =====
function showPanel(id, btn) {
  document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  const panel = document.getElementById('panel-' + id);
  if (panel) panel.classList.add('active');
  if (btn) {
    btn.classList.add('active');
  } else {
    document.querySelectorAll('.nav-item').forEach(n => {
      if (n.getAttribute('onclick') && n.getAttribute('onclick').includes("'" + id + "'")) {
        n.classList.add('active');
      }
    });
  }
}

// Appointment data structure (include avatar filenames)
const appointmentsData = [
  { date: 'May 26, 2025', time: '10:00 AM', patient: 'John Dela Cruz', avatar: 'user2.jpeg', type: 'Initial Consultation', provider: 'Dr. Maria Santos', duration: '60 min', status: 'Confirmed', payment: 'Paid' },
  { date: 'May 21, 2025', time: '02:00 PM', patient: 'Maria Garcia', avatar: 'user1.jpeg', type: 'Follow-up Session', provider: 'Dr. Maria Santos', duration: '45 min', status: 'Confirmed', payment: 'Paid' },
  { date: 'May 21, 2025', time: '03:30 PM', patient: 'Kevin Reyes', avatar: 'user3.jpeg', type: 'Therapy Session', provider: 'Dr. Juan Dela Cruz', duration: '60 min', status: 'Pending', payment: 'Pending' },
  { date: 'May 21, 2025', time: '05:00 PM', patient: 'Michelle Tan', avatar: 'user4.jpeg', type: 'Counseling', provider: 'Dr. Ana Lim', duration: '45 min', status: 'Confirmed', payment: 'Paid' },
  { date: 'May 20, 2025', time: '11:00 AM', patient: 'Anna Garcia', avatar: 'user5.jpeg', type: 'Therapy Session', provider: 'Dr. Maria Santos', duration: '60 min', status: 'Confirmed', payment: 'Paid' },
  { date: 'May 20, 2025', time: '01:00 PM', patient: 'Peter Lin', avatar: 'user1.jpeg', type: 'Follow-up Session', provider: 'Dr. Juan Dela Cruz', duration: '45 min', status: 'Confirmed', payment: 'Paid' },
  { date: 'May 19, 2025', time: '09:00 AM', patient: 'Rochelle Valdez', avatar: 'user2.jpeg', type: 'Online Counseling', provider: 'Dr. Ana Lim', duration: '45 min', status: 'Confirmed', payment: 'Paid' },
  { date: 'May 18, 2025', time: '04:00 PM', patient: 'Juan Dela Cruz', avatar: 'user3.jpeg', type: 'Therapy Session', provider: 'Dr. Maria Santos', duration: '60 min', status: 'Cancelled', payment: 'Paid' },
  { date: 'May 18, 2025', time: '10:00 AM', patient: 'Sarah Johnson', avatar: 'user4.jpeg', type: 'Counseling', provider: 'Dr. Ana Lim', duration: '45 min', status: 'Confirmed', payment: 'Paid' },
  { date: 'May 17, 2025', time: '02:00 PM', patient: 'Mark Anthony', avatar: 'user5.jpeg', type: 'Follow-up Session', provider: 'Dr. Juan Dela Cruz', duration: '45 min', status: 'Confirmed', payment: 'Paid' }
];

let currentFilters = { status: 'All', search: '' };

function filterAndRenderAppointments() {
  let filtered = appointmentsData;

  // Filter by status - map tab names to actual status values
  const statusMap = {
    'All': null,
    'Upcoming': 'Pending',
    'Completed': 'Confirmed',
    'Cancelled': 'Cancelled'
  };
  const mappedStatus = statusMap[currentFilters.status];
  if (mappedStatus) {
    filtered = filtered.filter(apt => apt.status === mappedStatus);
  }

  // Filter by search term
  if (currentFilters.search.trim()) {
    const term = currentFilters.search.toLowerCase();
    filtered = filtered.filter(apt => 
      apt.patient.toLowerCase().includes(term) || 
      apt.type.toLowerCase().includes(term) ||
      apt.provider.toLowerCase().includes(term)
    );
  }

  // Render the table
  const tbody = document.querySelector('.data-table tbody');
  if (!tbody) return;

  const colors = ['#818cf8', '#34d399', '#fb923c', '#a78bfa', '#34d399', '#818cf8', '#f472b6', '#818cf8', '#fbbf24', '#34d399'];
  
  tbody.innerHTML = filtered.map((apt, idx) => {
    const badgeClass = `badge-${apt.status.toLowerCase()}`;
    const initials = apt.patient.split(' ').map(n => n[0]).join('').toUpperCase();
    const color = colors[idx % colors.length];
    const avatarHtml = apt.avatar ? `<div class="patient-initials" style="background:${color};"><img src="/images/${apt.avatar}" alt="${apt.patient}"></div>` : `<div class="patient-initials" style="background:${color};">${initials}</div>`;
    return `
      <tr>
        <td><div style="font-weight:600;color:var(--blue-dark);">${apt.date}</div><div style="font-size:11.5px;color:var(--gray-400);">${apt.time}</div></td>
        <td><div class="patient-cell">${avatarHtml}<div><div class="patient-name">${apt.patient}</div></div></td>
        <td style="color:var(--gray-600);">${apt.type}</td>
        <td style="color:var(--gray-600);">${apt.provider}</td>
        <td style="color:var(--gray-600);">${apt.duration}</td>
        <td><span class="badge ${badgeClass}">${apt.status}</span></td>
        <td style="font-size:13px;color:var(--gray-600);">${apt.payment}</td>
        <td><button class="action-link">View</button></td>
      </tr>
    `;
  }).join('');

  // Update count
  const toolbar = document.querySelector('.toolbar-left');
  if (toolbar) {
    toolbar.textContent = `Showing 1 to ${filtered.length} of ${appointmentsData.length} appointments`;
  }
}

function setTab(btn) {
  const parent = btn.closest('.tab-bar');
  parent.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  
  const tabName = btn.textContent.trim();
  currentFilters.status = tabName;
  filterAndRenderAppointments();
}

function setViewBtn(btn) {
  document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
}

function setSettingsNav(el) {
  document.querySelectorAll('.settings-nav-item').forEach(i => i.classList.remove('active'));
  el.classList.add('active');
}

// ===== VERIFICATION STEP NAVIGATION =====
function goToStep(step) {
  // Hide all steps
  [1,2,3].forEach(s => {
    const el = document.getElementById('vc-step-' + s);
    if (el) el.style.display = 'none';
  });
  // Show target step
  const target = document.getElementById('vc-step-' + step);
  if (target) target.style.display = 'block';

  // Update stepper circles and labels
  [1,2,3].forEach(s => {
    const circle = document.getElementById('step-circle-' + s);
    const label = document.getElementById('step-label-' + s);
    if (!circle || !label) return;
    if (s < step) {
      // completed
      circle.className = 'vc-step-circle done';
      circle.innerHTML = '<svg width="14" height="14" fill="none" stroke="white" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>';
      label.className = 'vc-step-label done';
    } else if (s === step) {
      // active
      circle.className = 'vc-step-circle active';
      circle.textContent = s;
      label.className = 'vc-step-label active';
    } else {
      // future
      circle.className = 'vc-step-circle';
      circle.textContent = s;
      label.className = 'vc-step-label';
    }
  });

  // Make sure the verification panel is shown
  showPanel('verification', null);
}

// ===== FILE UPLOAD DISPLAY =====
function handleFileUpload(input, displayId) {
  const display = document.getElementById(displayId);
  if (input.files && input.files[0]) {
    display.textContent = '✓ ' + input.files[0].name;
    display.style.display = 'block';
  }
}

@if(isset($verificationStep))
  showPanel('verification', null);
@elseif(isset($verificationStatus) && $verificationStatus !== 'verified')
  showPanel('verification', null);
@endif

// ===== MESSAGES =====
const msgData = {
  'John Dela Cruz': [
    {from:'them', text:'Good morning, Dr. Santos. I\'ve been feeling a lot better this week actually.', time:'9:02 AM'},
    {from:'me', text:'That\'s wonderful to hear, John! What do you think has been helping the most?', time:'9:03 AM'},
    {from:'them', text:'I think the breathing exercises before bed have been making a huge difference. I\'m sleeping much better.', time:'9:05 AM'},
    {from:'me', text:'That\'s excellent progress. Consistent sleep is so foundational for anxiety management. Have you been using the CBT thought log we discussed?', time:'9:06 AM'},
    {from:'them', text:'Yes! I write in it every night. It helps me see that my worries aren\'t always realistic.', time:'9:08 AM'},
    {from:'me', text:'That\'s exactly the insight we\'re working toward. Keep it up — you\'re doing really well.', time:'9:09 AM'}
  ],
  'Maria Garcia': [
    {from:'them', text:'I see. Let\'s make sure we balance your routine with some relaxation time.', time:'10:39 AM'},
    {from:'me', text:'Absolutely, Maria. How has your sleep been since we last spoke?', time:'10:41 AM'}
  ],
  'Kevin Reyes': [
    {from:'them', text:'That\'s exactly what habit change feels like—it\'s not instant, but it\'s real.', time:'11:07 AM'},
    {from:'me', text:'Great work, Kevin. Keep tracking those triggers and we\'ll review them next session.', time:'11:08 AM'}
  ],
  'Michelle Tan': [
    {from:'them', text:'That\'s a meaningful shift. Let\'s talk about how you\'re coping with mood swings.', time:'2:09 PM'},
    {from:'me', text:'I\'m glad you noticed the progress, Michelle. Have you tried the grounding exercise we discussed?', time:'2:11 PM'}
  ],
  'Anna Garcia': [
    {from:'them', text:'You\'re doing the work, Anna. That\'s exactly the kind of reflection that matters.', time:'1:08 PM'},
    {from:'me', text:'Keep practicing those breathing techniques; they can help when the memories feel overwhelming.', time:'1:10 PM'}
  ]
};

const userAvatars = {
  'John Dela Cruz': '/images/user2.jpeg',
  'Maria Garcia': '/images/user1.jpeg',
  'Kevin Reyes': '/images/user3.jpeg',
  'Michelle Tan': '/images/user4.jpeg',
  'Anna Garcia': '/images/user5.jpeg'
};

function openThread(name, initial, color, isOnline, threadEl) {
  document.querySelectorAll('.msg-thread').forEach(t=>t.classList.remove('active-thread'));
  if (threadEl) threadEl.classList.add('active-thread');
  const msgs = msgData[name] || [];
  const avatarSrc = userAvatars[name] || '';
  document.getElementById('msg-main').innerHTML = `
    <div class="msg-header">
      <div class="msg-thread-avatar" style="background:none;">${avatarSrc ? `<img src="${avatarSrc}" alt="${name}">` : initial}${isOnline?'<div class="online-dot"></div>':''}</div>
      <div><div class="msg-header-name">${name}</div><div class="msg-header-status">${isOnline?'<svg fill="var(--green-600)" viewBox="0 0 10 10" width="8" height="8"><circle cx="5" cy="5" r="5"/></svg> Online now':'Patient'}</div></div>
      <div class="msg-header-actions">
        <button class="icon-btn" onclick="showToast('Start call...')"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="15" height="15"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 8.77 19.79 19.79 0 01.22 2.18 2 2 0 012.18 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 7.91a16 16 0 006.08 6.08l1.08-.65a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg></button>
        <button class="icon-btn" onclick="openVideoCallModal('${name}','${avatarSrc}','${color}')"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="15" height="15"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg></button>
      </div>
    </div>
    <div class="msg-body" id="msg-body-content">
      ${msgs.map(m=>`<div class="msg-bubble-wrap${m.from==='me'?' mine':''}">
        ${m.from==='them'?`<div class="msg-bubble-avatar" style="background:${color};">${avatarSrc ? `<img src="${avatarSrc}" alt="${name}">` : initial}</div>`:''}
        <div><div class="msg-bubble ${m.from==='me'?'mine':'theirs'}">${m.text}</div><div class="msg-time-text">${m.time}</div></div>
      </div>`).join('')}
    </div>
    <div class="msg-input-area">
      <button class="icon-btn" onclick="showToast('Attach file')"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="14" height="14"><path d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l9.19-9.19a4 4 0 015.66 5.66l-9.2 9.19a2 2 0 01-2.83-2.83l8.49-8.48"/></svg></button>
      <input type="text" class="msg-input" id="msg-input-field" placeholder="Write a message..." onkeydown="if(event.key==='Enter')sendMsg('${name}','${initial}','${color}')">
      <button class="msg-send-btn" onclick="sendMsg('${name}','${initial}','${color}')"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="14" height="14"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg></button>
    </div>`;
  scrollMsgs();
}

function sendMsg(name, initial, color){
  const inp=document.getElementById('msg-input-field');
  if(!inp||!inp.value.trim()) return;
  const text=inp.value.trim();inp.value='';
  const body=document.getElementById('msg-body-content');
  const now=new Date().toLocaleTimeString('en-US',{hour:'2-digit',minute:'2-digit'});
  body.insertAdjacentHTML('beforeend',`<div class="msg-bubble-wrap mine"><div><div class="msg-bubble mine">${text}</div><div class="msg-time-text">${now}</div></div></div>`);
  scrollMsgs();
  setTimeout(()=>{
    const responseAvatar = userAvatars[name] ? `<img src="${userAvatars[name]}" alt="${name}">` : initial;
    body.insertAdjacentHTML('beforeend',`<div class="msg-bubble-wrap"><div class="msg-bubble-avatar" style="background:${color};">${responseAvatar}</div><div><div class="msg-bubble theirs">Thank you for your message! I\'ll review this and get back to you shortly.</div><div class="msg-time-text">${new Date().toLocaleTimeString('en-US',{hour:'2-digit',minute:'2-digit'})}</div></div></div>`);
    scrollMsgs();
  },1200);
}

function openVideoCallModal(name, avatarSrc, color) {
  const overlay = document.getElementById('video-call-modal');
  if (!overlay) return;
  overlay.classList.add('open');
  const title = overlay.querySelector('.modal-title');
  const sub = overlay.querySelector('.modal-sub');
  const preview = overlay.querySelector('#video-call-preview');
  if (title) title.textContent = `${name} · Live Call`;
  if (sub) sub.textContent = '00:02:10 · Recording disabled';
  if (preview) {
    preview.innerHTML = `<img src="/images/doc1.jpeg" alt="Doctor preview">`;
  }
}

function closeVideoCallModal() {
  document.getElementById('video-call-modal')?.classList.remove('open');
}

function scrollMsgs(){const b=document.getElementById('msg-body-content');if(b) b.scrollTop=b.scrollHeight;}

window.addEventListener('DOMContentLoaded', () => {
  const firstThread = document.querySelector('.msg-thread');
  if (firstThread) openThread('John Dela Cruz','JD','#818cf8',true, firstThread);

  // Setup appointment search
  const searchInput = document.querySelector('.search-box input');
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      currentFilters.search = this.value;
      filterAndRenderAppointments();
    });
  }

  // Initial render
  filterAndRenderAppointments();
});

// ===== TOAST =====
let toastTimer;
function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => t.classList.remove('show'), 2600);
}

// Pagination clicks
document.querySelectorAll('.page-num').forEach(p => {
  p.addEventListener('click', function() {
    this.closest('.pagination').querySelectorAll('.page-num').forEach(x => x.classList.remove('active'));
    this.classList.add('active');
  });
});
</script>
</body>
</html>