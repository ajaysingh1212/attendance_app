@extends('layouts.admin')

@section('styles')
<style>
#locator-dashboard{box-sizing:border-box;background:#f3f7ff;color:#172b42;font:14px system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;border:1px solid #dfe8f4;border-radius:18px;overflow:hidden}
#locator-dashboard *{box-sizing:border-box}
#locator-dashboard .locator-header{background:linear-gradient(115deg,#172554 0%,#155e75 58%,#0891b2 100%);color:#fff;padding:25px 30px;display:flex;justify-content:space-between;align-items:center;gap:16px;position:relative;overflow:hidden}
#locator-dashboard .locator-header:after{content:"";position:absolute;width:310px;height:310px;right:13%;top:-230px;border:1px solid rgba(255,255,255,.16);border-radius:50%;box-shadow:0 0 0 28px rgba(255,255,255,.045),0 0 0 58px rgba(255,255,255,.035);pointer-events:none}
#locator-dashboard h1{font-size:23px;font-weight:700;margin:0;letter-spacing:-.3px}
#locator-dashboard h2{font-size:17px;font-weight:700;margin:0;color:#172b42}
#locator-dashboard h3{font-size:15px;font-weight:700;margin:0;color:#172b42}
#locator-dashboard small{color:#718096}
#locator-dashboard .locator-title{display:flex;align-items:center;gap:14px;position:relative;z-index:1}
#locator-dashboard .locator-icon{width:46px;height:46px;display:grid;place-items:center;background:linear-gradient(145deg,rgba(255,255,255,.25),rgba(255,255,255,.08));border:1px solid rgba(255,255,255,.2);border-radius:15px;font-size:20px;box-shadow:0 8px 18px rgba(4,23,48,.15)}
#locator-dashboard .locator-subtitle{display:block;margin-top:5px;color:#c5d5e0;font-size:13px}
#locator-dashboard .connection{display:inline-flex;align-items:center;gap:8px;border:1px solid rgba(255,255,255,.25);background:rgba(255,255,255,.12);border-radius:999px;padding:9px 14px;color:#eef8fc;font-size:12px;font-weight:700;white-space:nowrap;position:relative;z-index:1;backdrop-filter:blur(8px)}
#locator-dashboard .locator-main{max-width:1600px;margin:auto;padding:24px}
#locator-dashboard .map-section,#locator-dashboard section{background:#fff;border:1px solid #e1e9f4;border-radius:17px;box-shadow:0 8px 28px rgba(32,57,92,.055)}
#locator-dashboard .map-section{position:relative;padding:20px}
#locator-dashboard .map-toolbar{display:flex;justify-content:flex-start;align-items:flex-end;gap:18px;margin-bottom:15px}
#locator-dashboard .map-picker{display:flex;align-items:stretch;flex-direction:column;gap:5px;width:min(300px,32vw);flex:0 1 300px}
#locator-dashboard .map-picker-label{display:block;height:14px;margin:0;font-size:10px;font-weight:750;line-height:14px;color:#65758b;letter-spacing:.35px;text-transform:uppercase;white-space:nowrap}
#locator-dashboard .map-picker-label i{margin-right:8px;color:#4f46e5}
#locator-dashboard .map-utility-controls{display:flex;align-items:flex-end;justify-content:flex-start;gap:12px;width:100%}
#locator-dashboard .map-filter-group{display:flex;align-items:flex-end;justify-content:flex-start;gap:10px;padding:8px;background:linear-gradient(135deg,#f1f5ff,#ecfeff);border:1px solid #dbeafe;border-radius:13px;box-shadow:inset 0 1px 0 rgba(255,255,255,.9)}
#locator-dashboard .map-area{position:relative}
#locator-dashboard .stats{position:absolute;z-index:2;left:18px;right:18px;bottom:18px;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;pointer-events:none}
#locator-dashboard .card{position:relative;min-width:0;padding:13px 15px;background:rgba(255,255,255,.96);border:1px solid rgba(220,230,240,.95);border-radius:14px;box-shadow:0 9px 25px rgba(24,43,64,.14);pointer-events:auto;backdrop-filter:blur(9px)}
#locator-dashboard .card:before{content:"";position:absolute;left:14px;right:14px;top:0;height:3px;border-radius:0 0 4px 4px;background:#6366f1}
#locator-dashboard .card:nth-child(2):before{background:#8b5cf6}
#locator-dashboard .card:nth-child(3):before{background:#10a37f}
#locator-dashboard .card:nth-child(4):before{background:#f97316}
#locator-dashboard .card small{display:flex;align-items:center;gap:7px;font-size:10px;font-weight:750;text-transform:uppercase;letter-spacing:.4px}
#locator-dashboard .card small i{font-size:12px;color:#6366f1}
#locator-dashboard .card:nth-child(2) small i{color:#8b5cf6}
#locator-dashboard .card:nth-child(3) small i{color:#10a37f}
#locator-dashboard .card:nth-child(4) small i{color:#f97316}
#locator-dashboard .stat{font-size:27px;font-weight:750;margin-top:7px;color:#172b42;letter-spacing:-.5px}
#locator-dashboard section{padding:18px}
#locator-dashboard select,#locator-dashboard button{font:inherit;border:1px solid #dbe4ed;border-radius:10px;background:#fff;color:inherit}
#locator-dashboard .employee-picker-shell{position:relative;width:100%;max-width:340px}
#locator-dashboard .employee-picker{display:flex;align-items:center;justify-content:space-between;gap:8px;width:100%;height:39px;padding:7px 11px;font-size:13px;font-weight:650;text-align:left;color:#111827;box-shadow:0 2px 7px rgba(24,43,64,.035)}
#locator-dashboard .employee-picker:focus{outline:0;border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.13)}
#locator-dashboard .employee-picker-name{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#locator-dashboard .employee-picker-status,#locator-dashboard .employee-option-status{flex:0 0 auto;padding:3px 7px;border-radius:999px;font-size:10px;font-weight:750;white-space:nowrap}
#locator-dashboard .status-online{background:#dcfce7;color:#166534}
#locator-dashboard .status-offline{background:#fee2e2;color:#991b1b}
#locator-dashboard .status-no-data{background:#fef3c7;color:#854d0e}
#locator-dashboard .employee-picker-chevron{flex:0 0 auto;color:#718096;font-size:11px}
#locator-dashboard .employee-options{position:absolute;top:calc(100% + 6px);left:0;right:0;z-index:25;max-height:300px;overflow-y:auto;padding:5px;background:#fff;border:1px solid #dfe7f1;border-radius:11px;box-shadow:0 12px 28px rgba(24,43,64,.16)}
#locator-dashboard .employee-options[hidden]{display:none}
#locator-dashboard .employee-option{display:flex;align-items:center;justify-content:space-between;gap:10px;width:100%;min-height:38px;padding:7px 9px;border:0!important;border-radius:7px;background:transparent!important;color:#111827!important;text-align:left;font-size:12px}
#locator-dashboard .employee-option:hover,#locator-dashboard .employee-option:focus{outline:0;background:#f1f5ff!important}
#locator-dashboard .employee-option[aria-selected="true"]{background:#eef2ff!important}
#locator-dashboard .employee-option-label{min-width:0;overflow:hidden;color:#111827;text-overflow:ellipsis;white-space:nowrap}
#locator-dashboard .employee-option-status{font-size:10px}
#locator-dashboard button{cursor:pointer}
#locator-dashboard button:disabled{cursor:not-allowed;opacity:.5}
#locator-dashboard .employee-code{display:block;margin-top:3px;color:#687b8f;font-size:12px;font-weight:600;letter-spacing:.2px}
#locator-dashboard .status-pill{display:inline-flex;align-items:center;gap:5px;border-radius:999px;padding:6px 10px;font-size:11px;font-weight:750;white-space:nowrap}
#locator-dashboard .status-pill:before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
#locator-dashboard .online{color:#087b52;background:#e9f8f0}
#locator-dashboard .offline{color:#ad6a1a;background:#fff4e5}
#locator-dashboard .muted{color:#748397}
#locator-dashboard .selected-details{margin-top:18px;position:relative;overflow:hidden}
#locator-dashboard .selected-details:before{content:"";position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#6366f1,#06b6d4,#10b981)}
#locator-dashboard .selected-details[hidden]{display:none}
#locator-dashboard .profile-heading{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:17px}
#locator-dashboard .profile-heading h2 i{color:#6366f1}
#locator-dashboard .profile-heading .employee-code{margin-top:5px}
#locator-dashboard .details{display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:11px;margin-bottom:18px}
#locator-dashboard #details>h3{display:flex;align-items:center;gap:9px;margin:8px 0 0;font-size:14px}
#locator-dashboard #details>h3:before{content:"";width:4px;height:17px;border-radius:4px;background:linear-gradient(#6366f1,#06b6d4)}
#locator-dashboard .field{background:linear-gradient(145deg,#fff,#f8faff);border:1px solid #e7edf5;border-left:3px solid #c7d2fe;padding:12px 13px;border-radius:11px;overflow-wrap:anywhere;transition:transform .18s ease,box-shadow .18s ease}
#locator-dashboard .field:hover{transform:translateY(-2px);box-shadow:0 7px 16px rgba(30,58,100,.07)}
#locator-dashboard .field small{display:block;text-transform:capitalize;font-size:10px;font-weight:700;letter-spacing:.35px;color:#7b8798}
#locator-dashboard .field strong{display:block;margin-top:6px;font-size:13px;color:#263c52}
#locator-dashboard .map-history-form{display:flex;align-items:flex-end;padding:0;background:transparent;border:0;border-radius:0;box-shadow:none}
#locator-dashboard .history-controls{display:flex;align-items:flex-end;gap:8px}
#locator-dashboard .history-date-field{display:flex;flex-direction:column;gap:5px;margin:0}
#locator-dashboard .history-date-field>span{display:block;height:14px;line-height:14px;font-size:10px;font-weight:750;color:#65758b}
#locator-dashboard .history-date-field input{width:158px;height:39px;padding:6px 9px;border:1px solid #d8e2f0;border-radius:9px;background:#fff;color:#263c52;font:inherit;box-shadow:0 2px 6px rgba(24,43,64,.04)}
#locator-dashboard .history-date-field input:focus{outline:0;border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.13)}
#locator-dashboard .show-history{display:inline-flex;align-items:center;justify-content:center;height:39px;padding:0 13px;background:linear-gradient(110deg,#4f46e5,#0891b2)!important;color:#fff!important;border-color:transparent!important;font-size:12px;font-weight:750;white-space:nowrap;box-shadow:0 5px 12px rgba(79,70,229,.2);transition:transform .18s ease,box-shadow .18s ease}
#locator-dashboard .show-history:hover{background:linear-gradient(110deg,#4338ca,#0e7490)!important;transform:translateY(-1px);box-shadow:0 7px 16px rgba(79,70,229,.25)}
#locator-dashboard .live-indicator{display:inline-flex;align-items:center;gap:8px;height:39px;padding:0 12px;margin-left:auto;border:1px solid #a7f3d0;border-radius:999px;background:#ecfdf5;color:#047857;font-size:11px;font-weight:800;letter-spacing:.55px;white-space:nowrap}
#locator-dashboard .live-dot{width:8px;height:8px;border-radius:50%;background:#10b981}
#locator-dashboard .live-indicator[data-state="live"] .live-dot{animation:locator-live-pulse 1.5s ease-out infinite}
#locator-dashboard .live-indicator[data-state="connecting"]{border-color:#fde68a;background:#fffbeb;color:#a16207}
#locator-dashboard .live-indicator[data-state="connecting"] .live-dot{background:#f59e0b}
#locator-dashboard .live-indicator[data-state="offline"]{border-color:#fecaca;background:#fef2f2;color:#b91c1c}
#locator-dashboard .live-indicator[data-state="offline"] .live-dot{background:#ef4444}
@keyframes locator-live-pulse{0%{box-shadow:0 0 0 0 rgba(16,185,129,.45)}70%{box-shadow:0 0 0 7px rgba(16,185,129,0)}100%{box-shadow:0 0 0 0 rgba(16,185,129,0)}}
@media(prefers-reduced-motion:reduce){#locator-dashboard .live-indicator[data-state="live"] .live-dot{animation:none}}
#locator-dashboard #map{height:510px;border:1px solid #dce5f0;border-radius:14px;overflow:hidden;box-shadow:inset 0 0 0 1px rgba(255,255,255,.6)}
#locator-dashboard .map-note{font-size:12px;margin:10px 2px 0}
#locator-dashboard .route-legend{margin-top:13px;padding:14px 15px;background:linear-gradient(135deg,#fbfcff,#f7faff);border:1px solid #e7edf5;border-radius:13px}
#locator-dashboard .route-legend[hidden]{display:none}
#locator-dashboard .route-legend-heading{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:10px}
#locator-dashboard .route-legend-heading h3{display:flex;align-items:center;gap:8px;font-size:13px}
#locator-dashboard .route-legend-heading h3 i{color:#6366f1}
#locator-dashboard .route-summary{font-size:11px;font-weight:700;color:#6b7b90}
#locator-dashboard .route-click-hint{margin:0 0 10px;color:#7b8798;font-size:11px}
#locator-dashboard .route-legend-items{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:8px}
#locator-dashboard .route-item{display:flex;align-items:center;gap:10px;min-width:0;padding:10px 11px;background:#fff;border:1px solid #e9eef5;border-radius:10px;cursor:pointer}
#locator-dashboard .route-item:hover,#locator-dashboard .route-item:focus{border-color:#a5b4fc;box-shadow:0 4px 12px rgba(79,70,229,.1);outline:0}
#locator-dashboard .route-swatch{flex:0 0 24px;height:5px;border-radius:99px;box-shadow:0 1px 4px rgba(20,43,69,.18)}
#locator-dashboard .route-item-text{min-width:0}
#locator-dashboard .route-item-title{display:block;font-size:11px;font-weight:750;color:#263c52}
#locator-dashboard .route-item-meta{display:block;margin-top:3px;font-size:10px;color:#718096;overflow-wrap:anywhere}
#locator-dashboard .route-empty{grid-column:1/-1;margin:0;padding:12px;border:1px dashed #d6dfec;border-radius:10px;color:#7b8798;text-align:center;font-size:12px}
.route-map-tooltip{min-width:220px;max-width:300px;padding:3px;color:#263c52;font:12px system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
.route-map-tooltip-title{display:block;margin-bottom:9px;color:#312e81;font-size:13px;font-weight:800}
.route-map-tooltip-row{display:flex;justify-content:space-between;gap:14px;margin-top:6px}
.route-map-tooltip-label{flex:0 0 auto;color:#718096}
.route-map-tooltip-value{max-width:190px;color:#263c52;text-align:right;overflow-wrap:anywhere}
.route-map-tooltip-notice{margin-top:9px;padding-top:8px;border-top:1px solid #e5e7eb;color:#b45309;font-size:11px}
#locator-dashboard .employee-map-marker{position:absolute;width:44px;height:44px;padding:0;border:3px solid #fff;border-radius:50%;overflow:visible;transform:translate(-50%,-50%);background:#dce8f1;box-shadow:0 3px 12px rgba(15,35,55,.35);cursor:pointer;z-index:1}
#locator-dashboard .employee-map-marker img{display:block;width:100%;height:100%;border-radius:50%;object-fit:cover}
#locator-dashboard .employee-map-marker .marker-fallback{display:grid;width:100%;height:100%;place-items:center;border-radius:50%;background:#dce8f1;color:#24445e;font-size:13px;font-weight:800}
#locator-dashboard .employee-map-marker .marker-status{position:absolute;right:-2px;bottom:-2px;width:13px;height:13px;border:2px solid #fff;border-radius:50%;background:#94a3b8}
#locator-dashboard .employee-map-marker[data-online="true"] .marker-status{background:#10a37f}
#locator-dashboard .employee-map-tooltip{position:absolute;left:50%;bottom:calc(100% + 9px);display:none;min-width:max-content;max-width:230px;padding:8px 10px;border-radius:8px;background:#10243a;color:#fff;text-align:center;font-size:12px;font-weight:700;line-height:1.35;white-space:normal;box-shadow:0 5px 16px rgba(15,35,55,.24);transform:translateX(-50%);pointer-events:none}
#locator-dashboard .marker-tooltip-name,#locator-dashboard .marker-tooltip-seen{display:block}
#locator-dashboard .marker-tooltip-seen{margin-top:4px;color:#cbd5e1;font-size:10px;font-weight:600}
#locator-dashboard .employee-map-marker:hover,#locator-dashboard .employee-map-marker:focus{z-index:10;outline:0;box-shadow:0 0 0 3px rgba(50,134,237,.25),0 4px 14px rgba(15,35,55,.35)}
#locator-dashboard .employee-map-marker:hover .employee-map-tooltip,#locator-dashboard .employee-map-marker:focus .employee-map-tooltip{display:block}
#locator-dashboard .notice{padding:12px 14px;background:linear-gradient(110deg,#fff8e9,#fffdf5);border:1px solid #f1dfb8;border-left:4px solid #f59e0b;border-radius:11px;margin-bottom:16px;color:#77561d;font-size:12px}
#locator-dashboard .error-message{padding:11px 13px;background:#fff0f0;border:1px solid #f2caca;border-radius:9px;margin-bottom:14px;color:#a33}
@media(max-width:1000px){#locator-dashboard .stats{grid-template-columns:repeat(2,minmax(0,1fr))}#locator-dashboard #map{height:450px}}
@media(max-width:900px){#locator-dashboard .map-toolbar{align-items:stretch;flex-direction:column;gap:12px}#locator-dashboard .map-utility-controls{width:100%;justify-content:flex-start;flex-wrap:wrap}#locator-dashboard .map-filter-group{flex:1 1 100%;justify-content:flex-start;max-width:100%}#locator-dashboard .map-picker{width:min(220px,32vw);flex:0 1 220px}}
@media(max-width:760px){#locator-dashboard .locator-main{padding:13px}#locator-dashboard .locator-header{padding:18px 16px;align-items:flex-start}#locator-dashboard h1{font-size:19px}#locator-dashboard .locator-icon{width:38px;height:38px}#locator-dashboard .connection{padding:7px 9px;font-size:11px}#locator-dashboard #map{height:420px}}
@media(max-width:760px){#locator-dashboard .route-legend-heading{align-items:flex-start;flex-direction:column}}
@media(max-width:520px){#locator-dashboard .locator-header{flex-direction:column}#locator-dashboard .map-section{padding:12px}#locator-dashboard .stats{left:10px;right:10px;bottom:10px;gap:7px}#locator-dashboard .card{padding:10px 11px;border-radius:10px}#locator-dashboard .card small{font-size:9px;letter-spacing:0}#locator-dashboard .stat{font-size:21px;margin-top:5px}#locator-dashboard section{padding:14px}#locator-dashboard #map{height:390px}#locator-dashboard .map-toolbar{gap:10px}#locator-dashboard .map-utility-controls{align-items:stretch;flex-direction:column;gap:8px}#locator-dashboard .map-filter-group{align-items:stretch;flex-direction:column;width:100%}#locator-dashboard .map-picker{width:100%;flex:auto}#locator-dashboard .employee-picker-shell{max-width:100%}#locator-dashboard .map-history-form{width:100%}#locator-dashboard .history-controls{width:100%}#locator-dashboard .history-date-field{flex:1;min-width:0}#locator-dashboard .history-date-field input{width:100%}#locator-dashboard .live-indicator{align-self:flex-end}#locator-dashboard .show-history{width:auto}#locator-dashboard .route-legend-items{grid-template-columns:1fr}}
</style>
@endsection

@section('content')
<div id="locator-dashboard">
    <header class="locator-header">
        <div class="locator-title">
            <span class="locator-icon"><i class="fas fa-location-arrow"></i></span>
            <div><h1>Locator</h1><span class="locator-subtitle">Live employee location dashboard</span></div>
        </div>
        <span class="connection"><i class="fas fa-circle-notch fa-spin"></i><span id="connection">Connecting…</span></span>
    </header>
    <div class="locator-main">
        <section class="map-section">
            <div class="map-toolbar">
                <div class="map-utility-controls">
                    <div class="map-filter-group">
                        <div class="map-picker">
                            <label class="map-picker-label" for="employeeSelectButton"><i class="fas fa-map-marked-alt"></i>Map view</label>
                            <div id="employeePickerShell" class="employee-picker-shell">
                                <button id="employeeSelectButton" class="employee-picker" type="button" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="employeeOptions" aria-label="Select employee to view">
                                    <span id="employeeSelectLabel" class="employee-picker-name">All employees</span>
                                    <span id="employeeSelectStatus" class="employee-picker-status" hidden></span>
                                    <i class="fas fa-chevron-down employee-picker-chevron" aria-hidden="true"></i>
                                </button>
                                <div id="employeeOptions" class="employee-options" role="listbox" aria-label="Employees" hidden></div>
                            </div>
                        </div>
                        <div class="map-history-form">
                            <div class="history-controls">
                                <label class="history-date-field" for="historyDate">
                                    <span>Select date</span>
                                    <input type="date" id="historyDate" required disabled>
                                </label>
                                <button id="showHistory" class="show-history" disabled><i class="fas fa-map-marked-alt mr-1"></i>Show history</button>
                            </div>
                        </div>
                    </div>
                    <span id="liveIndicator" class="live-indicator" data-state="connecting" role="status" aria-live="polite">
                        <span class="live-dot" aria-hidden="true"></span>
                        <span id="liveIndicatorText">CONNECTING</span>
                    </span>
                </div>
            </div>
            <div class="map-area">
                <div id="map"></div>
                <div class="stats" id="stats"></div>
            </div>
            <p id="mapNote" class="muted map-note">Waiting for employee locations…</p>
            <div id="routeLegend" class="route-legend" hidden>
                <div class="route-legend-heading">
                    <h3><i class="fas fa-route"></i><span id="routeLegendTitle">Trips for selected date</span></h3>
                    <span id="routeSummary" class="route-summary"></span>
                </div>
                <p class="route-click-hint">Click a colored route or trip card to view its addresses and times.</p>
                <div id="routeLegendItems" class="route-legend-items"></div>
            </div>
            <div id="mapError" role="alert"></div>
        </section>
        <div class="notice mt-3">Development only — use consenting test users and a separate test database. Public Firebase rules expose employee locations. Last reported positions may be stale. Restrict the Google Maps key to approved website origins.</div>
        <div id="error" role="alert"></div>
        <section id="selectedDetails" class="selected-details" hidden>
            <div class="profile-heading">
                <div><h2><i class="fas fa-mobile-alt mr-2"></i><span id="heading"></span></h2><span id="headingCode" class="employee-code"></span></div>
                <span id="selectedStatus" class="status-pill offline">Not selected</span>
            </div>
            <div id="details"></div>
        </section>
    </div>
</div>
@endsection

@section('scripts')
@parent
    <script type="module">
        import {initializeApp} from 'https://www.gstatic.com/firebasejs/11.10.0/firebase-app.js';
        import {getDatabase,ref,onValue,get} from 'https://www.gstatic.com/firebasejs/11.10.0/firebase-database.js';
        const firebaseConfig = {{ Illuminate\Support\Js::from($firebaseConfig) }};
        const employeeDirectory = {{ Illuminate\Support\Js::from($employeeDirectory) }};
        const appTimezone = {{ Illuminate\Support\Js::from($timezone) }};
        const $=id=>document.getElementById(id);
        const make=(tag,text,cls)=>{const e=document.createElement(tag);if(text!==undefined)e.textContent=text;if(cls)e.className=cls;return e};
        let map=null,markers=[],routeLines=[],routeInfoWindow=null,routeGeocoder=null,routeInfoRequest=0,allMap=true;
        const addressCache=new Map();
        window.initTrackingMap=()=>{map=new google.maps.Map($('map'),{center:{lat:20.5937,lng:78.9629},zoom:5,mapTypeControl:true,zoomControl:true,gestureHandling:'greedy'});routeInfoWindow=new google.maps.InfoWindow();routeGeocoder=new google.maps.Geocoder();drawMap(false)};
        window.gm_authFailure=()=>{$('mapError').textContent='Google Maps authorization failed. Check billing, Maps JavaScript API and key restrictions.'};
        const mapsScript=document.createElement('script');
        mapsScript.src='https://maps.googleapis.com/maps/api/js?key={{ rawurlencode($mapsKey ?? '') }}&loading=async&callback=initTrackingMap';
        mapsScript.async=true;
        mapsScript.onerror=()=>{$('mapError').textContent='Google Maps could not load.'};
        document.head.append(mapsScript);
        let devices={},locations={},trips={},selected=null,historyMapVisible=false,historyRequestedDate=null,employeeOptionsOpen=false;
        const obj=v=>v&&typeof v==='object'?v:{};
        const firebaseIds=()=>[...new Set([...Object.keys(devices),...Object.keys(locations)])].sort();
        const ids=()=>[...new Set([...Object.keys(employeeDirectory),...firebaseIds()])].sort();
        const employeeFor=id=>employeeDirectory[String(id).trim().toUpperCase()]||null;
        const online=id=>devices[id]?.activity==='online';
        const hasLiveData=id=>Object.prototype.hasOwnProperty.call(devices,id)||Object.prototype.hasOwnProperty.call(locations,id);
        const statusKey=id=>online(id)?'online':hasLiveData(id)?'offline':'no-data';
        const connectionStatus=id=>statusKey(id)==='online'?'Online':statusKey(id)==='offline'?'Offline':'No data';
        function setEmployeeOptionsOpen(open,focusSelected){
            const button=$('employeeSelectButton'),options=$('employeeOptions');
            employeeOptionsOpen=open;
            options.hidden=!open;
            button.setAttribute('aria-expanded',String(open));
            if(open&&focusSelected){
                const option=options.querySelector('[aria-selected="true"]')||options.querySelector('[role="option"]');
                option?.focus();
            }
        }
        function handleEmployeeOptionKeydown(event,option){
            const options=[...$('employeeOptions').querySelectorAll('[role="option"]')],index=options.indexOf(option);
            let target=null;
            if(event.key==='ArrowDown')target=options[Math.min(index+1,options.length-1)];
            else if(event.key==='ArrowUp')target=options[Math.max(index-1,0)];
            else if(event.key==='Home')target=options[0];
            else if(event.key==='End')target=options[options.length-1];
            else if(event.key==='Escape'){event.preventDefault();setEmployeeOptionsOpen(false);$('employeeSelectButton').focus();return}
            if(target){event.preventDefault();target.focus()}
        }
        const date=v=>Number(v)>0&&Number.isFinite(new Date(Number(v)).getTime())?new Date(Number(v)).toLocaleString('en-IN'):'—';
        const historyDateFormatter=new Intl.DateTimeFormat('en-US',{timeZone:appTimezone,year:'numeric',month:'2-digit',day:'2-digit'});
        const dateKey=timestamp=>{
            const value=Number(timestamp);
            if(!Number.isFinite(value)||value<=0)return null;
            const parts=Object.fromEntries(historyDateFormatter.formatToParts(new Date(value)).map(part=>[part.type,part.value]));
            return parts.year+'-'+parts.month+'-'+parts.day;
        };
        const value=v=>v===undefined||v===null?'—':typeof v==='boolean'?(v?'Yes':'No'):typeof v==='object'?JSON.stringify(v):String(v);
        const coords=p=>p&&typeof p.latitude==='number'&&typeof p.longitude==='number'&&Math.abs(p.latitude)<=90&&Math.abs(p.longitude)<=180?[p.latitude,p.longitude]:null;
        const routeColor=index=>{
            const hue=(index*137.508)%360,saturation=.72,lightness=.43;
            const chroma=(1-Math.abs(2*lightness-1))*saturation;
            const x=chroma*(1-Math.abs((hue/60)%2-1)),match=lightness-chroma/2;
            let rgb;
            if(hue<60)rgb=[chroma,x,0];
            else if(hue<120)rgb=[x,chroma,0];
            else if(hue<180)rgb=[0,chroma,x];
            else if(hue<240)rgb=[0,x,chroma];
            else if(hue<300)rgb=[x,0,chroma];
            else rgb=[chroma,0,x];
            return '#'+rgb.map(channel=>Math.round((channel+match)*255).toString(16).padStart(2,'0')).join('');
        };
        const historyRoutes=()=>historyMapVisible?Object.entries(trips).map(([id,trip])=>({
            id,trip,
            points:Object.values(obj(trip.points)).sort((a,b)=>(a.timestamp||0)-(b.timestamp||0))
                .map(point=>({point,position:coords(point)})).filter(item=>item.position)
        })).filter(route=>route.points.length).sort((a,b)=>
            (Number(a.points[0].point.timestamp)||0)-(Number(b.points[0].point.timestamp)||0)||a.id.localeCompare(b.id)
        ).map((route,index)=>({...route,color:routeColor(index)})):[];
        const historyDateLabel=key=>{
            const [year,month,day]=key.split('-').map(Number);
            return new Date(year,month-1,day).toLocaleDateString('en-IN',{day:'numeric',month:'short',year:'numeric'});
        };
        const routeTimes=route=>{
            const first=route.points[0].point,last=route.points[route.points.length-1].point;
            return {
                start:date(route.trip.start_time||first.timestamp),
                end:date(route.trip.end_time||last.timestamp)
            };
        };
        function reverseGeocode(position){
            const key=position.map(coordinate=>coordinate.toFixed(6)).join(',');
            if(addressCache.has(key))return addressCache.get(key);
            const request=new Promise((resolve,reject)=>{
                routeGeocoder.geocode({location:{lat:position[0],lng:position[1]}},(results,status)=>{
                    const address=results?.[0]?.formatted_address;
                    if(status==='OK'&&address)resolve(address);
                    else reject(new Error('Google Maps address lookup failed: '+status));
                });
            }).catch(error=>{
                addressCache.delete(key);
                throw error;
            });
            addressCache.set(key,request);
            return request;
        }
        function routeTooltipContent(route,index,origin,destination,notice){
            const content=make('div',undefined,'route-map-tooltip');
            content.append(make('strong','Trip '+String(index+1).padStart(2,'0'),'route-map-tooltip-title'));
            const times=routeTimes(route);
            for(const [label,text] of [['From',origin],['To',destination],['Start',times.start],['End',times.end]]){
                const row=make('div',undefined,'route-map-tooltip-row');
                row.append(make('span',label,'route-map-tooltip-label'),make('strong',text,'route-map-tooltip-value'));
                content.append(row);
            }
            if(notice)content.append(make('div',notice,'route-map-tooltip-notice'));
            return content;
        }
        async function showRouteDetails(route,index,position){
            if(!routeInfoWindow||!routeGeocoder||!position)return;
            const requestId=++routeInfoRequest;
            const first=route.points[0].position,last=route.points[route.points.length-1].position;
            routeInfoWindow.setContent(routeTooltipContent(route,index,'Looking up address…','Looking up address…'));
            routeInfoWindow.setPosition(position);
            routeInfoWindow.open(map);
            const results=await Promise.allSettled([reverseGeocode(first),reverseGeocode(last)]);
            if(requestId!==routeInfoRequest)return;
            const origin=results[0].status==='fulfilled'?results[0].value:'Address unavailable';
            const destination=results[1].status==='fulfilled'?results[1].value:'Address unavailable';
            const failed=results.some(result=>result.status==='rejected');
            routeInfoWindow.setContent(routeTooltipContent(
                route,index,origin,destination,
                failed?'Address lookup failed. Check that Google Maps Geocoding API is enabled and permitted for this key.':null
            ));
        }
        function bindRouteTooltip(overlay,route,index){
            overlay.addListener('click',event=>showRouteDetails(route,index,event.latLng));
        }
        function error(e){$('error').textContent='Firebase error: '+e.message;$('error').className='error-message'}
        function setLiveStatus(state){
            $('liveIndicator').dataset.state=state;
            $('liveIndicatorText').textContent=state==='live'?'LIVE':state==='offline'?'OFFLINE':'CONNECTING';
        }
        function renderList(){
            const all=ids(),live=firebaseIds(),n=live.filter(online).length,gpsCount=live.filter(i=>coords(locations[i])).length;
            $('stats').replaceChildren();
            for(const [label,num,icon] of [['Total devices',live.length,'fas fa-mobile-alt'],['Users online',n,'fas fa-signal'],['Users offline',live.length-n,'fas fa-moon'],['Current GPS locations',gpsCount,'fas fa-map-marker-alt']]){
                const c=make('div',undefined,'card'),caption=make('small');
                caption.append(make('i',undefined,icon),document.createTextNode(label));
                c.append(caption,make('div',num,'stat'));$('stats').append(c)
            }
            const options=$('employeeOptions'),selectedIds=selected&&!all.includes(selected)?[...all,selected]:all;
            const addOption=(id,label,status)=>{
                const option=make('button',undefined,'employee-option');
                option.type='button';
                option.setAttribute('role','option');
                option.setAttribute('aria-selected',String((selected||'all')===id));
                option.append(make('span',label,'employee-option-label'));
                if(status)option.append(make('span',status,'employee-option-status status-'+statusKey(id)));
                option.addEventListener('click',()=>{
                    setEmployeeOptionsOpen(false);
                    const nextSelection=id==='all'?null:id;
                    if(nextSelection!==selected)selectEmployee(nextSelection);
                    $('employeeSelectButton').focus();
                });
                option.addEventListener('keydown',event=>handleEmployeeOptionKeydown(event,option));
                options.append(option);
            };
            options.replaceChildren();
            addOption('all','All employees',null);
            for(const id of selectedIds){
                const employee=employeeFor(id);
                const label=employee?.name
                    ?employee.code?employee.name+' · '+employee.code:employee.name
                    :'Unknown employee · '+id;
                addOption(id,label,connectionStatus(id));
            }
            const employee=selected?employeeFor(selected):null;
            let selectedLabel='All employees';
            if(selected){
                selectedLabel=employee?.name
                    ?employee.code?employee.name+' · '+employee.code:employee.name
                    :'Unknown employee · '+selected;
            }
            $('employeeSelectLabel').textContent=selectedLabel;
            const status=$('employeeSelectStatus');
            status.hidden=!selected;
            if(selected){
                status.className='employee-picker-status status-'+statusKey(selected);
                status.textContent=connectionStatus(selected);
            }
            setEmployeeOptionsOpen(employeeOptionsOpen);
        }
        function fields(title,data){
            const h=make('h3',title),g=make('div',undefined,'details');
            for(const [k,v] of Object.entries(data)){
                const c=make('div',undefined,'field');c.append(make('small',k.replaceAll('_',' ')),make('strong',/^(last_seen|last_sync|timestamp)$/.test(k)?date(v):value(v)));g.append(c)
            }
            if(!g.children.length)g.append(make('p','No data received.','muted'));
            $('details').append(h,g)
        }
        function renderDetails(){
            $('selectedDetails').hidden=!selected;
            $('historyDate').disabled=!selected;
            $('showHistory').disabled=!selected;
            if(!selected)return;
            const employee=employeeFor(selected),isOnline=online(selected);
            $('heading').textContent=employee?.name||'Unknown employee';
            $('headingCode').textContent=employee?.code||(employee?'No employee code':selected);
            const hasDevice=hasLiveData(selected);
            $('selectedStatus').textContent=hasDevice?(isOnline?'Online':'Offline / unknown'):'No live data';
            $('selectedStatus').className='status-pill '+(hasDevice&&isOnline?'online':'offline');
            $('details').replaceChildren();
            fields('Device details',obj(devices[selected]));
            fields('Latest location (speed in km/h)',obj(locations[selected]));
            drawMap(false)
        }
        function createAvatarMarker(coordinates,employee,isOnline,lastSeen,onClick){
            const marker=new google.maps.OverlayView();
            marker.position=new google.maps.LatLng(coordinates[0],coordinates[1]);
            marker.element=null;
            marker.onAdd=()=>{
                const button=document.createElement('button');
                const name=employee?.name||'Unknown employee';
                const code=employee?.code||'';
                const label=[name,code].filter(Boolean).join(' · ');
                button.type='button';
                button.className='employee-map-marker';
                button.dataset.online=String(isOnline);
                button.title=label+' · Last seen: '+date(lastSeen);
                if(employee?.image){
                    const image=document.createElement('img');
                    image.src=employee.image;
                    image.alt=label;
                    image.addEventListener('error',()=>{
                        const initials=(name==='Unknown employee'?code:name).split(/\s+/).map(part=>part.charAt(0)).slice(0,2).join('').toUpperCase()||'?';
                        image.replaceWith(make('span',initials,'marker-fallback'));
                    },{once:true});
                    button.append(image);
                }else{
                    const initials=(name==='Unknown employee'?code:name).split(/\s+/).map(part=>part.charAt(0)).slice(0,2).join('').toUpperCase()||'?';
                    button.append(make('span',initials,'marker-fallback'));
                }
                const tooltip=make('span',undefined,'employee-map-tooltip');
                tooltip.append(make('span',label,'marker-tooltip-name'),make('span','Last seen: '+date(lastSeen),'marker-tooltip-seen'));
                button.append(make('span',undefined,'marker-status'),tooltip);
                button.addEventListener('click',event=>{event.preventDefault();event.stopPropagation();onClick()});
                marker.element=button;
                marker.getPanes().overlayMouseTarget.appendChild(button);
            };
            marker.draw=()=>{
                const point=marker.getProjection().fromLatLngToDivPixel(marker.position);
                if(!point||!marker.element)return;
                marker.element.style.left=point.x+'px';
                marker.element.style.top=point.y+'px';
            };
            marker.onRemove=()=>{marker.element?.remove();marker.element=null};
            marker.setMap(map);
            return marker;
        }
        function renderRouteLegend(routes){
            const legend=$('routeLegend');
            legend.hidden=!historyMapVisible;
            if(!historyMapVisible)return;
            const pointCount=routes.reduce((total,route)=>total+route.points.length,0);
            $('routeLegendTitle').textContent='Trips on '+historyDateLabel(historyRequestedDate);
            $('routeSummary').textContent=routes.length+' '+(routes.length===1?'trip':'trips')+' · '+pointCount+' '+(pointCount===1?'point':'points');
            const items=$('routeLegendItems');
            items.replaceChildren();
            if(!routes.length){
                items.append(make('p','No recorded trips were found for this employee on the selected date.','route-empty'));
                return;
            }
            routes.forEach((route,index)=>{
                const item=make('div',undefined,'route-item'),swatch=make('span',undefined,'route-swatch');
                const text=make('div',undefined,'route-item-text');
                const title=make('strong','Trip '+String(index+1).padStart(2,'0'),'route-item-title');
                const times=routeTimes(route);
                swatch.style.backgroundColor=route.color;
                item.tabIndex=0;
                item.setAttribute('role','button');
                item.setAttribute('aria-label','Click to show details for Trip '+String(index+1).padStart(2,'0'));
                item.addEventListener('click',()=>{
                    if(!map)return;
                    const start=route.points[0].position,position=new google.maps.LatLng(start[0],start[1]);
                    map.panTo(position);
                    showRouteDetails(route,index,position);
                });
                item.addEventListener('keydown',event=>{
                    if(event.key==='Enter'||event.key===' '){event.preventDefault();item.click()}
                });
                text.append(title,make('span',times.start+' – '+times.end+' · '+route.points.length+' '+(route.points.length===1?'point':'points'),'route-item-meta'));
                item.append(swatch,text);
                items.append(item);
            });
        }
        function drawMap(fit){
            const p=locations[selected],c=coords(p);
            const routes=historyRoutes(),pointCount=routes.reduce((total,route)=>total+route.points.length,0);
            const showAll=allMap,targets=showAll?firebaseIds():selected?[selected]:[];
            $('mapNote').textContent=historyMapVisible
                ?(routes.length?'History for '+historyDateLabel(historyRequestedDate)+': '+routes.length+' '+(routes.length===1?'trip':'trips')+' · '+pointCount+' location '+(pointCount===1?'point':'points')+'.':'No trips found for '+historyDateLabel(historyRequestedDate)+'.')
                :showAll?'All employees with last reported GPS fixes: '+targets.filter(i=>coords(locations[i])).length
                :c?'Last reported GPS fix: '+date(p.timestamp):'No valid GPS location received.';
            renderRouteLegend(routes);
            if(!map)return;
            routeInfoRequest++;
            routeInfoWindow?.close();
            markers.forEach(marker=>marker.setMap(null));markers=[];
            routeLines.forEach(routeLine=>routeLine.setMap(null));routeLines=[];
            const bounds=new google.maps.LatLngBounds();let count=0;const pos=coordinate=>({lat:coordinate[0],lng:coordinate[1]});
            for(const id of targets){
                const q=coords(locations[id]);if(!q)continue;
                const employee=employeeFor(id);
                const lastSeen=locations[id]?.timestamp||devices[id]?.last_seen||devices[id]?.last_sync||devices[id]?.timestamp;
                const marker=createAvatarMarker(q,employee,online(id),lastSeen,()=>selectEmployee(id));
                markers.push(marker);bounds.extend(pos(q));count++
            }
            for(const [routeIndex,route] of routes.entries()){
                const path=route.points.map(item=>pos(item.position));
                let overlay;
                if(path.length===1){
                    overlay=new google.maps.Circle({map,center:path[0],radius:55,strokeColor:route.color,strokeOpacity:.95,strokeWeight:3,fillColor:route.color,fillOpacity:.28,zIndex:2});
                }else{
                    overlay=new google.maps.Polyline({map,path,strokeColor:route.color,strokeOpacity:.92,strokeWeight:5,zIndex:2});
                }
                bindRouteTooltip(overlay,route,routeIndex);
                routeLines.push(overlay);
                route.points.forEach(item=>bounds.extend(pos(item.position)));
                count+=route.points.length;
            }
            if(fit&&count){if(count===1){map.setCenter(bounds.getCenter());map.setZoom(16)}else map.fitBounds(bounds,45)}
        }
        async function showHistory(){
            if(!selected)return;
            const employeeCode=selected;
            const requestedDate=$('historyDate').value;
            if(!requestedDate){$('error').textContent='Choose a date before showing history.';$('error').className='error-message';return}
            const button=$('showHistory');
            button.disabled=true;button.textContent='Loading history…';
            try{
                const snapshot=await get(ref(db,'location_history/'+employeeCode));
                if(selected!==employeeCode)return;
                const records=obj(snapshot.val()),dailyTrips={};
                for(const [tripId,trip] of Object.entries(records)){
                    const points=Object.values(obj(trip?.points))
                        .filter(point=>dateKey(point?.timestamp)===requestedDate)
                        .sort((a,b)=>(a.timestamp||0)-(b.timestamp||0));
                    if(points.length)dailyTrips[tripId]={...trip,points};
                }
                trips=dailyTrips;historyMapVisible=true;historyRequestedDate=requestedDate;
                drawMap(true);
            }catch(e){
                if(selected===employeeCode)error(e);
            }finally{
                button.disabled=!selected;button.innerHTML='<i class="fas fa-history mr-1"></i>Show history';
            }
        }
        let db;
        function selectEmployee(id){
            selected=id||null;allMap=!selected;trips={};historyMapVisible=false;historyRequestedDate=null;
            $('historyDate').value=dateKey(Date.now())||'';
            $('error').textContent='';
            renderList();renderDetails();drawMap(true);
        }
        $('employeeSelectButton').addEventListener('click',()=>setEmployeeOptionsOpen(!employeeOptionsOpen,true));
        $('employeeSelectButton').addEventListener('keydown',event=>{
            if(event.key==='ArrowDown'||event.key==='ArrowUp'){
                event.preventDefault();setEmployeeOptionsOpen(true,true);
            }else if(event.key==='Escape'){
                setEmployeeOptionsOpen(false);
            }
        });
        document.addEventListener('click',event=>{
            if(!$('employeePickerShell').contains(event.target))setEmployeeOptionsOpen(false);
        });
        $('showHistory').onclick=showHistory;
        renderList();renderDetails();
        try{
            if(Object.values(firebaseConfig).some(value=>!value))throw new Error('Firebase configuration is missing. Set the FIREBASE_* values in your environment.');
            db=getDatabase(initializeApp(firebaseConfig));
            onValue(ref(db,'.info/connected'),s=>{
                const connected=s.val()===true;
                $('connection').textContent=connected?'Firebase connected':'Firebase disconnected';
                setLiveStatus(connected?'live':'offline');
            },error);
            onValue(ref(db,'devices'),s=>{devices=obj(s.val());renderList();renderDetails();drawMap(false)},error);
            onValue(ref(db,'locations'),s=>{locations=obj(s.val());renderList();renderDetails();drawMap(false)},error)
        }catch(e){error(e);$('connection').textContent='Not configured';setLiveStatus('offline')}
    </script>
@endsection
