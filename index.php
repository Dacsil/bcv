<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bike Concept Vault</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,400;0,600;0,700;0,800;0,900;1,700;1,800;1,900&family=Rajdhani:wght@400;500;600;700&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
<style>
/* ── Reset & Variables ──────────────────────────────────────── */
:root{--red:#e8000d;--red2:#ff1a26;--dark:#0a0a0a;--dark3:#1a1a1a;--white:#fff;}
*{margin:0;padding:0;box-sizing:border-box;}
body{background:var(--dark);color:var(--white);font-family:'Rajdhani',sans-serif;overflow:hidden;height:100vh;width:100vw;}

/* ── Background ─────────────────────────────────────────────── */
.bg-layer{position:fixed;inset:0;z-index:0;background:radial-gradient(ellipse 80% 60% at 50% 40%,#1a0005 0%,#0a0a0a 60%);}
.bg-lines{position:fixed;inset:0;z-index:0;background-image:repeating-linear-gradient(0deg,transparent,transparent 59px,rgba(255,255,255,.015) 60px),repeating-linear-gradient(90deg,transparent,transparent 59px,rgba(255,255,255,.015) 60px);}
.bg-circle{position:fixed;width:700px;height:700px;border-radius:50%;border:1px solid rgba(232,0,13,.07);top:50%;left:50%;transform:translate(-50%,-50%);z-index:0;animation:pulse-ring 6s ease-in-out infinite;}
.bg-circle::before{content:'';position:absolute;inset:60px;border-radius:50%;border:1px solid rgba(232,0,13,.05);}
@keyframes pulse-ring{0%,100%{opacity:.4;transform:translate(-50%,-50%) scale(1)}50%{opacity:.8;transform:translate(-50%,-50%) scale(1.03)}}

/* ── Nav ─────────────────────────────────────────────────────── */
nav{position:fixed;top:0;left:0;right:0;z-index:100;display:flex;align-items:center;padding:16px 28px;background:linear-gradient(180deg,rgba(0,0,0,.9) 0%,transparent 100%);backdrop-filter:blur(2px);}
.logo{display:flex;align-items:center;gap:10px;margin-right:auto;cursor:pointer;}
.logo-icon{width:46px;height:46px;border:2px solid rgba(255,255,255,.3);display:flex;align-items:center;justify-content:center;font-family:'Barlow Condensed',sans-serif;font-size:9px;font-weight:900;line-height:1.1;text-align:center;background:rgba(255,255,255,.05);clip-path:polygon(10% 0%,90% 0%,100% 10%,100% 90%,90% 100%,10% 100%,0 90%,0 10%);}
.logo-text{font-family:'Barlow Condensed',sans-serif;font-size:12px;font-weight:700;line-height:1.15;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.85);}
.logo-text span{display:block;}
.nav-tabs{display:flex;gap:2px;margin:0 24px;}
.nav-tab{padding:7px 14px;font-family:'Barlow Condensed',sans-serif;font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.45);background:none;border:none;cursor:pointer;position:relative;transition:color .2s;display:flex;align-items:center;gap:6px;}
.nav-tab::after{content:'';position:absolute;bottom:-2px;left:0;right:0;height:2px;background:var(--red);transform:scaleX(0);transition:transform .2s;}
.nav-tab.active{color:#fff;}
.nav-tab.active::after{transform:scaleX(1);}
.nav-tab:hover{color:rgba(255,255,255,.9);}
.nav-tab:hover::after{transform:scaleX(1);opacity:.5;}

/* ── FLAG IMAGES (replaces broken emoji flags) ──────────────── */
.flag-img{
  width:22px;
  height:15px;
  object-fit:cover;
  border-radius:2px;
  display:inline-block;
  vertical-align:middle;
  box-shadow:0 1px 4px rgba(0,0,0,.5);
  border:1px solid rgba(255,255,255,.12);
  flex-shrink:0;
}

.nav-actions{display:flex;align-items:center;gap:12px;}
.btn-search{background:none;border:none;color:rgba(255,255,255,.6);cursor:pointer;font-size:20px;padding:8px;transition:color .2s;}
.btn-search:hover{color:#fff;}
.btn-add{background:var(--red);border:none;color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:13px;font-weight:700;letter-spacing:2px;text-transform:uppercase;padding:10px 18px;cursor:pointer;display:flex;align-items:center;gap:7px;clip-path:polygon(0 0,calc(100% - 8px) 0,100% 8px,100% 100%,8px 100%,0 calc(100% - 8px));transition:background .2s,transform .15s;}
.btn-add:hover{background:var(--red2);transform:scale(1.03);}

/* ── Hero ────────────────────────────────────────────────────── */
.hero{position:relative;z-index:10;height:100vh;display:flex;align-items:center;padding:0 28px;overflow:hidden;}
.hero-title-wrap{position:absolute;left:36px;bottom:196px;z-index:20;pointer-events:none;}
.hero-title{font-family:'Barlow Condensed',sans-serif;font-size:clamp(70px,9vw,124px);font-weight:900;font-style:italic;line-height:.85;text-transform:uppercase;letter-spacing:-2px;}
.hero-title .part-red{color:var(--red);text-shadow:0 0 40px rgba(232,0,13,.5);}
.hero-title .part-white{color:#fff;text-shadow:0 2px 20px rgba(0,0,0,.8);}
.hero-subtitle{font-family:'Barlow Condensed',sans-serif;font-size:17px;font-weight:400;letter-spacing:8px;text-transform:uppercase;color:rgba(255,255,255,.65);margin-top:8px;}
.bike-showcase{position:absolute;left:50%;top:50%;transform:translate(-40%,-50%);width:58vw;max-width:780px;z-index:15;pointer-events:none;text-align:center;}
.bike-placeholder{font-size:130px;display:block;filter:drop-shadow(0 30px 60px rgba(0,0,0,.9));transition:all .35s ease;}
.bike-image{width:100%;height:340px;object-fit:contain;filter:drop-shadow(0 30px 60px rgba(0,0,0,.9));transition:all .35s ease;display:none;}
.info-panel{position:absolute;right:32px;top:50%;transform:translateY(-50%);z-index:20;width:222px;}
.price-tag{font-family:'Barlow Condensed',sans-serif;font-size:40px;font-weight:900;color:var(--red);letter-spacing:-1px;text-shadow:0 0 20px rgba(232,0,13,.4);}
.bike-name{font-family:'Barlow Condensed',sans-serif;font-size:18px;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin:6px 0 12px;}
.btn-delete{background:var(--red);border:none;color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;padding:7px 16px;cursor:pointer;clip-path:polygon(0 0,calc(100% - 6px) 0,100% 6px,100% 100%,6px 100%,0 calc(100% - 6px));margin-bottom:16px;transition:background .2s;}
.btn-delete:hover{background:#c00;}
.bike-desc{font-size:13px;line-height:1.6;color:rgba(255,255,255,.62);margin-bottom:22px;}
.action-btns{display:flex;}
.btn-edit{background:#fff;border:none;color:var(--dark);font-family:'Barlow Condensed',sans-serif;font-size:13px;font-weight:700;letter-spacing:3px;text-transform:uppercase;padding:13px 26px;cursor:pointer;clip-path:polygon(0 0,calc(100% - 7px) 0,100% 7px,100% 100%,0 100%);transition:background .2s;}
.btn-edit:hover{background:#eee;}
.btn-add-new{background:var(--dark3);color:#fff;border:1px solid rgba(255,255,255,.2);font-family:'Barlow Condensed',sans-serif;font-size:13px;font-weight:700;letter-spacing:3px;text-transform:uppercase;padding:13px 20px;cursor:pointer;clip-path:polygon(0 0,100% 0,100% 100%,7px 100%,0 calc(100% - 7px));transition:background .2s;}
.btn-add-new:hover{background:#2a2a2a;}
.swipe-btn{position:absolute;top:50%;z-index:30;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.12);color:#fff;width:44px;height:44px;font-size:22px;cursor:pointer;display:flex;align-items:center;justify-content:center;clip-path:polygon(0 0,calc(100% - 8px) 0,100% 8px,100% 100%,8px 100%,0 calc(100% - 8px));backdrop-filter:blur(4px);transition:all .2s;}
.swipe-btn:hover{background:rgba(232,0,13,.3);border-color:var(--red);}
.swipe-prev{left:10px;transform:translateY(-50%);}
.swipe-next{right:275px;transform:translateY(-50%);}
.color-section{position:absolute;left:32px;bottom:36px;z-index:20;}
.color-label{font-family:'Barlow Condensed',sans-serif;font-size:11px;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:rgba(255,255,255,.45);margin-bottom:10px;}
.color-thumbs{display:flex;gap:12px;flex-wrap:wrap;}
.color-thumb{display:flex;flex-direction:column;align-items:center;gap:5px;cursor:pointer;transition:transform .2s;}
.color-thumb:hover{transform:translateY(-3px);}
.color-thumb-img{width:70px;height:50px;background:rgba(255,255,255,.05);border:2px solid rgba(255,255,255,.12);border-radius:4px;display:flex;align-items:center;justify-content:center;font-size:24px;transition:all .25s;position:relative;overflow:hidden;}
.color-thumb.active .color-thumb-img{border-color:var(--red);box-shadow:0 0 16px rgba(232,0,13,.6),0 0 4px rgba(232,0,13,.4) inset;}
.color-thumb-label{font-family:'Barlow Condensed',sans-serif;font-size:9px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.38);transition:color .2s;}
.color-thumb.active .color-thumb-label{color:rgba(255,255,255,.85);}
.slide-dots{position:absolute;bottom:155px;left:50%;transform:translateX(-50%);z-index:20;display:flex;gap:7px;}
.slide-dot{width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,.22);transition:all .3s;cursor:pointer;}
.slide-dot.active{background:var(--red);width:22px;border-radius:3px;box-shadow:0 0 8px rgba(232,0,13,.6);}
.empty-state{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:15;opacity:.4;}
.empty-icon{font-size:80px;margin-bottom:14px;}
.empty-text{font-family:'Barlow Condensed',sans-serif;font-size:18px;font-weight:600;letter-spacing:4px;text-transform:uppercase;color:rgba(255,255,255,.5);}
.star-deco{position:absolute;right:24px;bottom:22px;z-index:20;font-size:26px;opacity:.65;animation:spin-star 20s linear infinite;}
@keyframes spin-star{to{transform:rotate(360deg)}}

/* ── Modals ──────────────────────────────────────────────────── */
.modal-overlay{display:none;position:fixed;inset:0;z-index:200;background:rgba(0,0,0,.82);backdrop-filter:blur(6px);align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
@keyframes modal-in{from{opacity:0;transform:scale(.96) translateY(12px)}to{opacity:1;transform:scale(1) translateY(0)}}
.modal-big{background:rgba(12,12,12,.97);border:1px solid rgba(255,255,255,.1);width:860px;max-width:96vw;max-height:90vh;overflow-y:auto;border-radius:4px;animation:modal-in .35s cubic-bezier(.4,0,.2,1);}
.modal-big::-webkit-scrollbar{width:4px;}
.modal-big::-webkit-scrollbar-thumb{background:var(--red);border-radius:2px;}
.mbig-head{display:flex;align-items:center;padding:18px 26px 16px;border-bottom:1px solid rgba(255,255,255,.07);gap:18px;}
.mbig-logo{display:flex;align-items:center;gap:8px;flex-shrink:0;}
.mbig-logo-icon{width:40px;height:40px;border:1.5px solid rgba(255,255,255,.3);display:flex;align-items:center;justify-content:center;font-family:'Barlow Condensed',sans-serif;font-size:9px;font-weight:900;line-height:1.1;text-align:center;background:rgba(255,255,255,.05);clip-path:polygon(10% 0%,90% 0%,100% 10%,100% 90%,90% 100%,10% 100%,0 90%,0 10%);}
.mbig-logo-txt{font-family:'Barlow Condensed',sans-serif;font-size:11px;font-weight:700;line-height:1.2;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.75);}
.mbig-title{flex:1;text-align:center;font-family:'Barlow Condensed',sans-serif;font-size:23px;font-weight:900;letter-spacing:4px;text-transform:uppercase;}
.mbig-close{background:none;border:none;color:rgba(255,255,255,.5);font-size:22px;cursor:pointer;flex-shrink:0;transition:color .2s;}
.mbig-close:hover{color:#fff;}
.mbig-body{display:grid;grid-template-columns:1fr 1fr 1fr;gap:0;padding:0;}
.mf{padding:16px 18px 0;}
.mf-label{font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:600;color:rgba(255,255,255,.72);margin-bottom:7px;display:block;}
.mf-input,.mf-select,.mf-textarea{width:100%;background:rgba(255,255,255,0);border:1px solid rgba(255,255,255,.22);color:#fff;font-family:'Rajdhani',sans-serif;font-size:15px;padding:10px 12px;outline:none;border-radius:3px;transition:border-color .2s,box-shadow .2s;}
.mf-input:focus,.mf-select:focus,.mf-textarea:focus{border-color:var(--red);box-shadow:0 0 0 2px rgba(232,0,13,.18);}
.mf-input::placeholder,.mf-textarea::placeholder{color:rgba(255,255,255,.2);}
.mf-select option{background:#1a1a1a;}
.mf-price-wrap{position:relative;}
.mf-price-wrap .pfx{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.4);font-size:15px;pointer-events:none;}
.mf-price-wrap .mf-input{padding-left:24px;}
.mf-span2{grid-column:span 2;}
.mf-textarea{resize:vertical;min-height:90px;}
.mf-upload-zone{padding:16px 18px;display:flex;flex-direction:column;grid-row:span 2;}
.upload-box{flex:1;border:2px dashed rgba(255,255,255,.22);border-radius:4px;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;transition:border-color .2s,background .2s;min-height:152px;position:relative;overflow:hidden;background:rgba(255,255,255,.02);}
.upload-box:hover{border-color:var(--red);background:rgba(232,0,13,.04);}
.upload-plus{font-size:36px;line-height:1;color:rgba(255,255,255,.5);margin-bottom:9px;pointer-events:none;}
.upload-text{font-family:'Barlow Condensed',sans-serif;font-size:13px;font-weight:600;letter-spacing:1px;text-align:center;color:rgba(255,255,255,.38);pointer-events:none;}
.upload-preview{width:100%;height:100%;object-fit:contain;position:absolute;inset:0;display:none;}
.mf-colors-row{grid-column:span 3;padding:16px 18px;}
.cv-grid{display:flex;gap:11px;flex-wrap:wrap;margin-top:9px;align-items:center;}
.cv-thumb{width:80px;height:58px;border:2px solid rgba(255,255,255,.15);border-radius:4px;display:flex;align-items:center;justify-content:center;font-size:24px;cursor:pointer;position:relative;overflow:hidden;transition:border-color .2s,box-shadow .2s;background:rgba(255,255,255,.04);flex-shrink:0;}
.cv-thumb:hover{border-color:rgba(255,255,255,.4);}
.cv-thumb .cv-bar{position:absolute;bottom:0;left:0;right:0;height:3px;}
.cv-thumb .cv-x{position:absolute;top:2px;right:4px;font-size:11px;color:rgba(255,255,255,.5);line-height:1;cursor:pointer;display:none;}
.cv-thumb:hover .cv-x{display:block;}
.cv-add{width:80px;height:58px;border:2px dashed rgba(255,255,255,.25);border-radius:4px;display:flex;align-items:center;justify-content:center;font-size:26px;color:rgba(255,255,255,.38);cursor:pointer;flex-shrink:0;transition:all .2s;background:rgba(255,255,255,.02);}
.cv-add:hover{border-color:var(--red);color:var(--red);background:rgba(232,0,13,.05);}
.mbig-foot{display:flex;justify-content:flex-end;align-items:center;gap:14px;padding:16px 24px 20px;border-top:1px solid rgba(255,255,255,.07);margin-top:8px;}
.confirm-modal{background:#111;border:1px solid rgba(232,0,13,.3);width:380px;padding:32px;border-radius:4px;animation:modal-in .3s ease;text-align:center;}
.confirm-icon{font-size:40px;margin-bottom:14px;}
.confirm-title{font-family:'Barlow Condensed',sans-serif;font-size:22px;font-weight:700;letter-spacing:2px;margin-bottom:8px;}
.confirm-msg{color:rgba(255,255,255,.6);font-size:14px;margin-bottom:26px;}
.confirm-btns{display:flex;gap:14px;justify-content:center;}
.btn-cancel{background:rgba(255,255,255,.06);border:1.5px solid rgba(255,255,255,.25);color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:14px;font-weight:700;letter-spacing:3px;text-transform:uppercase;padding:12px 28px;cursor:pointer;border-radius:3px;transition:background .2s;}
.btn-cancel:hover{background:rgba(255,255,255,.12);}
.btn-save{background:var(--red);border:none;color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:14px;font-weight:700;letter-spacing:3px;text-transform:uppercase;padding:12px 34px;cursor:pointer;border-radius:3px;transition:background .2s,transform .15s;}
.btn-save:hover{background:var(--red2);transform:scale(1.02);}
.cv-popup{display:none;position:fixed;background:#1a1a1a;border:1px solid rgba(255,255,255,.15);border-radius:6px;padding:14px 16px;z-index:400;width:260px;box-shadow:0 8px 32px rgba(0,0,0,.6);}
.cv-popup.open{display:block;}
.cv-popup-title{font-family:'Barlow Condensed',sans-serif;font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.5);margin-bottom:9px;}
.cv-popup input{width:100%;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.15);color:#fff;font-family:'Rajdhani',sans-serif;font-size:14px;padding:8px 10px;outline:none;border-radius:3px;margin-bottom:7px;}
.cv-popup input:focus{border-color:var(--red);}
.cv-popup-btns{display:flex;gap:8px;justify-content:flex-end;}
.cv-popup-add{background:var(--red);border:none;color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:12px;font-weight:700;letter-spacing:2px;padding:7px 16px;cursor:pointer;border-radius:3px;transition:background .2s;}
.cv-popup-add:hover{background:var(--red2);}
.cv-popup-cancel{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:12px;font-weight:700;letter-spacing:2px;padding:7px 14px;cursor:pointer;border-radius:3px;}
.toast{position:fixed;bottom:28px;right:28px;z-index:300;background:#1a1a1a;border-left:3px solid var(--red);padding:13px 18px;font-family:'Barlow Condensed',sans-serif;font-size:15px;font-weight:600;letter-spacing:1px;clip-path:polygon(0 0,calc(100% - 8px) 0,100% 8px,100% 100%,0 100%);display:none;}
.toast.show{display:block;animation:toast-in .3s ease;}
@keyframes toast-in{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:translateX(0)}}
.loader{position:fixed;inset:0;z-index:500;background:rgba(0,0,0,.6);display:none;align-items:center;justify-content:center;}
.loader.show{display:flex;}
.spinner{width:44px;height:44px;border:3px solid rgba(255,255,255,.1);border-top-color:var(--red);border-radius:50%;animation:spin .7s linear infinite;}
@keyframes spin{to{transform:rotate(360deg)}}
</style>
</head>
<body>

<div class="bg-layer"></div>
<div class="bg-lines"></div>
<div class="bg-circle"></div>

<div class="loader" id="loader"><div class="spinner"></div></div>

<!-- ════════════════ NAV ════════════════ -->
<nav>
  <div class="logo">
    <div class="logo-icon">BC<br>V</div>
    <div class="logo-text"><span>Bike</span><span>Concept</span><span>Vault</span></div>
  </div>

  <div class="nav-tabs">
    <button class="nav-tab active" onclick="filterCat('All')">ALL</button>

    <!-- flagcdn.com provides real flag images — works on ALL browsers & OS including Windows -->
    <button class="nav-tab" onclick="filterCat('Indo')">
      INDO
      <img class="flag-img"
           src="https://flagcdn.com/w20/id.png"
           srcset="https://flagcdn.com/w40/id.png 2x"
           width="22" height="15"
           alt="Indonesia flag">
    </button>
    <button class="nav-tab" onclick="filterCat('Malay')">
      MALAY
      <img class="flag-img"
           src="https://flagcdn.com/w20/my.png"
           srcset="https://flagcdn.com/w40/my.png 2x"
           width="22" height="15"
           alt="Malaysia flag">
    </button>
    <button class="nav-tab" onclick="filterCat('Thai')">
      THAI
      <img class="flag-img"
           src="https://flagcdn.com/w20/th.png"
           srcset="https://flagcdn.com/w40/th.png 2x"
           width="22" height="15"
           alt="Thailand flag">
    </button>
    <button class="nav-tab" onclick="filterCat('Pinoy')">
      PINOY
      <img class="flag-img"
           src="https://flagcdn.com/w20/ph.png"
           srcset="https://flagcdn.com/w40/ph.png 2x"
           width="22" height="15"
           alt="Philippines flag">
    </button>
    <button class="nav-tab" onclick="filterCat('Vans')">VANS</button>
  </div>

  <div class="nav-actions">
    <button class="btn-search" onclick="doSearch()">⌕</button>
    <button class="btn-add" onclick="openAddModal()">Add ＋</button>
  </div>
</nav>

<!-- ════════════════ HERO ════════════════ -->
<div class="hero">
  <button class="swipe-btn swipe-prev" onclick="prevBike()">‹</button>

  <div class="hero-title-wrap" id="titleWrap">
    <div class="hero-title">
      <span class="part-red"   id="titleRed">—</span>
      <span class="part-white" id="titleWhite"></span>
    </div>
    <div class="hero-subtitle" id="titleSub"></div>
  </div>

  <div class="bike-showcase">
    <img  class="bike-image"       id="bikeImg"   src="" alt="">
    <div  class="bike-placeholder" id="bikeEmoji">🏍️</div>
  </div>

  <div class="empty-state" id="emptyState" style="display:none">
    <div class="empty-icon">🏍️</div>
    <div class="empty-text">No bikes found — add a concept!</div>
  </div>

  <div class="info-panel" id="infoPanel">
    <div class="price-tag" id="priceTag">₱0</div>
    <div class="bike-name"  id="bikeName">—</div>
    <button class="btn-delete" onclick="openDeleteConfirm()">Delete</button>
    <div class="bike-desc"  id="bikeDesc">Select or add a motorcycle concept.</div>
    <div class="action-btns">
      <button class="btn-edit"    onclick="openEditModal()">EDIT</button>
      <button class="btn-add-new" onclick="openAddModal()">ADD NEW</button>
    </div>
  </div>

  <div class="slide-dots" id="slideDots"></div>

  <div class="color-section">
    <div class="color-label"  id="colorLabel">CHOOSE YOUR BIKE :</div>
    <div class="color-thumbs" id="colorThumbs"></div>
  </div>

  <button class="swipe-btn swipe-next" onclick="nextBike()">›</button>
  <div class="star-deco">✦</div>
</div>

<!-- ════════════════ ADD / EDIT MODAL ════════════════ -->
<div class="modal-overlay" id="bikeModal">
  <div class="modal-big">
    <div class="mbig-head">
      <div class="mbig-logo">
        <div class="mbig-logo-icon">BC<br>V</div>
        <div class="mbig-logo-txt">Bike<br>Concept<br>Vault</div>
      </div>
      <div class="mbig-title" id="modalTitle">ADD NEW CUSTOM CONCEPT</div>
      <button class="mbig-close" onclick="closeModal('bikeModal')">✕</button>
    </div>

    <div class="mbig-body">
      <!-- Row 1: Name | Brand | Edition -->
      <div class="mf">
        <label class="mf-label">Motorcycle Name</label>
        <input class="mf-input" id="f-name" placeholder="e.g. Raider 150 Fi">
      </div>
      <div class="mf">
        <label class="mf-label">Brand</label>
        <input class="mf-input" id="f-brand" placeholder="e.g. Suzuki">
      </div>
      <div class="mf">
        <label class="mf-label">Edition</label>
        <input class="mf-input" id="f-edition" placeholder="e.g. Underbone Edition">
      </div>

      <!-- Row 2: Category | Price | Image Upload (spans rows 2–3) -->
      <div class="mf">
        <label class="mf-label">Category / Country Style</label>
        <select class="mf-select" id="f-cat">
          <option value="Pinoy">🇵🇭 Pinoy</option>
          <option value="Indo">🇮🇩 Indo</option>
          <option value="Malay">🇲🇾 Malay</option>
          <option value="Thai">🇹🇭 Thai</option>
          <option value="Vans">Vans</option>
        </select>
      </div>
      <div class="mf">
        <label class="mf-label">Price</label>
        <div class="mf-price-wrap">
          <span class="pfx">₱</span>
          <input class="mf-input" id="f-price" type="number" min="0" placeholder="0">
        </div>
      </div>

      <!-- Image upload — spans 2 grid rows -->
      <div class="mf-upload-zone">
        <label class="mf-label">Motorcycle Image Upload</label>
        <div class="upload-box" onclick="document.getElementById('f-img').click()">
          <input type="file" id="f-img" accept="image/*" style="display:none" onchange="previewImg(this)">
          <div class="upload-plus" id="uPlus">+</div>
          <div class="upload-text" id="uText">Upload Image<br>(PNG / JPG / WEBP)</div>
          <img  class="upload-preview" id="uPreview" src="" alt="">
        </div>
      </div>

      <!-- Row 3: Description spans 2 cols -->
      <div class="mf mf-span2" style="padding-bottom:0">
        <label class="mf-label">Description</label>
        <textarea class="mf-textarea" id="f-desc" placeholder="Describe the concept..."></textarea>
      </div>

      <!-- Row 4: Color variants full width -->
      <div class="mf-colors-row">
        <label class="mf-label">Color Variants</label>
        <div class="cv-grid" id="cvGrid"></div>
      </div>
    </div>

    <div class="mbig-foot">
      <button class="btn-save"   onclick="saveBike()">SAVE CONCEPT</button>
      <button class="btn-cancel" onclick="closeModal('bikeModal')">CANCEL</button>
    </div>
  </div>
</div>

<!-- color add micro-popup -->
<div class="cv-popup" id="cvPopup">
  <div class="cv-popup-title">Add Color Variant</div>
  <input type="text" id="cvName"  placeholder="Color name (e.g. Pearl White)">
  <input type="text" id="cvEmoji" placeholder="Emoji (e.g. 🏍️)">
  <div class="cv-popup-btns">
    <button class="cv-popup-cancel" onclick="closeColorPopup()">Cancel</button>
    <button class="cv-popup-add"    onclick="addColor()">Add</button>
  </div>
</div>

<!-- ════════════════ DELETE CONFIRM ════════════════ -->
<div class="modal-overlay" id="deleteModal">
  <div class="confirm-modal">
    <div class="confirm-icon">🗑️</div>
    <div class="confirm-title">DELETE BIKE?</div>
    <div class="confirm-msg" id="deleteMsg">This action cannot be undone.</div>
    <div class="confirm-btns">
      <button class="btn-cancel" onclick="closeModal('deleteModal')">Cancel</button>
      <button class="btn-save"   onclick="confirmDelete()">DELETE</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
// ════════════════════════════════════════════════════════════
//  STATE
// ════════════════════════════════════════════════════════════
let bikes      = [];
let filtered   = [];
let curIdx     = 0;
let curColor   = 0;
let curCat     = 'All';
let editingId  = null;
let modalColors = [];   // [{name, emoji}]
let uploadFile  = null;

// ════════════════════════════════════════════════════════════
//  COLOR HELPERS
// ════════════════════════════════════════════════════════════
const COLOR_HEX = {
  white:'#e8e8e8', pearl:'#f0ede8', silver:'#c0c0c0',
  black:'#1a1a1a', matte:'#222',
  red:'#cc0011',   racing:'#cc0011',
  blue:'#0033cc',  sporty:'#1144bb',
  green:'#006622',
  gray:'#555',     cement:'#666',
  yellow:'#ccaa00',orange:'#cc5500',
};
function hexFor(name=''){
  return COLOR_HEX[name.toLowerCase().split(' ')[0]] || '#555';
}

// ════════════════════════════════════════════════════════════
//  API
// ════════════════════════════════════════════════════════════
const API = 'api.php';

async function loadBikes(cat='All', search=''){
  showLoader(true);
  const p = new URLSearchParams({action:'list'});
  if(cat && cat!=='All') p.set('category', cat);
  if(search)             p.set('search', search);
  try {
    const res = await fetch(API+'?'+p).then(r=>r.json());
    if(!res.success){ showToast('❌ '+res.error); return; }
    bikes = filtered = res.data;
    curIdx = 0; curColor = 0;
    renderFromFiltered();
  } catch(e){ showToast('❌ Could not reach API'); }
  finally { showLoader(false); }
}

// ════════════════════════════════════════════════════════════
//  FILTER / SEARCH
// ════════════════════════════════════════════════════════════
function filterCat(cat){
  curCat = cat;
  document.querySelectorAll('.nav-tab').forEach((t,i)=>{
    const cats=['All','Indo','Malay','Thai','Pinoy','Vans'];
    t.classList.toggle('active', cats[i]===cat);
  });
  loadBikes(cat);
}

async function doSearch(){
  const q = prompt('Search by name or brand:');
  if(q===null) return;
  if(!q.trim()){ filterCat(curCat); return; }
  showLoader(true);
  try {
    const res = await fetch(API+'?'+new URLSearchParams({action:'list',search:q.trim()})).then(r=>r.json());
    if(!res.success){ showToast('❌ '+res.error); return; }
    filtered = res.data;
    curIdx=0; curColor=0;
    showToast(`🔍 ${filtered.length} result(s) for "${q}"`);
    renderFromFiltered();
  } finally { showLoader(false); }
}

// ════════════════════════════════════════════════════════════
//  RENDER
// ════════════════════════════════════════════════════════════
function renderFromFiltered(){
  const emptyEl = document.getElementById('emptyState');
  const panel   = document.getElementById('infoPanel');
  const cs      = document.querySelector('.color-section');

  if(!filtered.length){
    emptyEl.style.display='flex';
    panel.style.opacity='.3'; panel.style.pointerEvents='none';
    document.getElementById('titleWrap').style.opacity='.2';
    cs.style.opacity='.2'; cs.style.pointerEvents='none';
    document.getElementById('slideDots').innerHTML='';
    document.getElementById('bikeImg').style.display='none';
    document.getElementById('bikeEmoji').style.display='block';
    document.getElementById('bikeEmoji').textContent='🏍️';
    return;
  }

  emptyEl.style.display='none';
  panel.style.opacity='1'; panel.style.pointerEvents='auto';
  document.getElementById('titleWrap').style.opacity='1';
  cs.style.opacity='1'; cs.style.pointerEvents='auto';

  if(curIdx>=filtered.length) curIdx=0;
  const b = filtered[curIdx];

  // Title
  document.getElementById('titleRed').textContent   = b.title_red   || b.brand.slice(0,3);
  document.getElementById('titleWhite').textContent  = b.title_white || '';
  document.getElementById('titleSub').textContent    = b.edition     || '';

  // Info panel
  document.getElementById('priceTag').textContent = '₱'+Number(b.price).toLocaleString();
  document.getElementById('bikeName').textContent  = b.name;
  document.getElementById('bikeDesc').textContent  = b.description || '';
  document.getElementById('colorLabel').textContent= 'CHOOSE YOUR '+(b.brand||'BIKE').toUpperCase()+' :';

  // Bike image vs emoji
  const imgEl   = document.getElementById('bikeImg');
  const emojiEl = document.getElementById('bikeEmoji');
  if(b.image_url){
    imgEl.src=b.image_url; imgEl.style.display='block';
    emojiEl.style.display='none';
  } else {
    imgEl.style.display='none';
    emojiEl.style.display='block';
    emojiEl.textContent = b.emoji || '🏍️';
  }
  applyGlow(b);

  // Color thumbs
  const ct = document.getElementById('colorThumbs');
  ct.innerHTML='';
  (b.colors||[]).forEach((c,i)=>{
    const em  = b.color_emojis?.[i] || b.emoji || '🏍️';
    const hex = hexFor(c);
    const isActive = i===curColor;
    const div = document.createElement('div');
    div.className = 'color-thumb'+(isActive?' active':'');
    div.onclick   = ()=>selectColor(i);
    div.innerHTML = `
      <div class="color-thumb-img"
           style="background:${hex}22;
                  border-color:${isActive?'var(--red)':'rgba(255,255,255,.12)'};
                  ${isActive?'box-shadow:0 0 16px rgba(232,0,13,.6)':''}">
        <span style="font-size:22px">${em}</span>
        <div style="position:absolute;bottom:0;left:0;right:0;height:3px;background:${hex};opacity:.85"></div>
      </div>
      <div class="color-thumb-label">${c}</div>`;
    ct.appendChild(div);
  });

  // Slide dots
  const dotsEl = document.getElementById('slideDots');
  dotsEl.innerHTML='';
  filtered.forEach((_,i)=>{
    const d=document.createElement('div');
    d.className='slide-dot'+(i===curIdx?' active':'');
    d.onclick=()=>{curIdx=i;curColor=0;renderFromFiltered();};
    dotsEl.appendChild(d);
  });
}

function applyGlow(b){
  const c   = (b.colors||[])[curColor]||'';
  const hex = hexFor(c);
  const glow=`drop-shadow(0 30px 60px rgba(0,0,0,.9)) drop-shadow(0 0 30px ${hex}44)`;
  document.getElementById('bikeImg').style.filter   = glow;
  document.getElementById('bikeEmoji').style.filter = glow;
}

function selectColor(i){
  curColor=i;
  const b  = filtered[curIdx];
  const el = b.image_url ? document.getElementById('bikeImg') : document.getElementById('bikeEmoji');
  el.style.opacity='0'; el.style.transform='scale(.96)';
  setTimeout(()=>{
    applyGlow(b); el.style.opacity='1'; el.style.transform='scale(1)';
  },200);
  document.querySelectorAll('.color-thumb').forEach((t,idx)=>{
    t.classList.toggle('active',idx===i);
    const img=t.querySelector('.color-thumb-img');
    img.style.borderColor = idx===i?'var(--red)':'rgba(255,255,255,.12)';
    img.style.boxShadow   = idx===i?'0 0 16px rgba(232,0,13,.6)':'none';
  });
}

function prevBike(){
  if(!filtered.length) return;
  curIdx=(curIdx-1+filtered.length)%filtered.length; curColor=0; animSlide('prev');
}
function nextBike(){
  if(!filtered.length) return;
  curIdx=(curIdx+1)%filtered.length; curColor=0; animSlide('next');
}
function animSlide(dir){
  const targets=[document.getElementById('bikeImg'),document.getElementById('bikeEmoji')];
  targets.forEach(el=>{el.style.opacity='0';el.style.transform=dir==='next'?'translateX(40px)':'translateX(-40px)';});
  setTimeout(()=>{
    renderFromFiltered();
    targets.forEach(el=>{el.style.transform=dir==='next'?'translateX(-30px)':'translateX(30px)';});
    setTimeout(()=>{
      targets.forEach(el=>{el.style.opacity='1';el.style.transform='translateX(0)';el.style.transition='all .35s cubic-bezier(.4,0,.2,1)';});
    },20);
  },200);
}

// ════════════════════════════════════════════════════════════
//  ADD MODAL
// ════════════════════════════════════════════════════════════
function openAddModal(){
  editingId=null; uploadFile=null;
  document.getElementById('modalTitle').textContent='ADD NEW CUSTOM CONCEPT';
  ['f-name','f-brand','f-edition','f-desc'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('f-price').value='';
  document.getElementById('f-cat').value='Pinoy';
  resetUpload();
  modalColors=[
    {name:'White',emoji:'🏍️'},{name:'Black',emoji:'🏍️'},{name:'Red',emoji:'🏍️'},
    {name:'Blue', emoji:'🏍️'},{name:'Green',emoji:'🏍️'},
  ];
  renderCvGrid();
  openModal('bikeModal');
}

// ════════════════════════════════════════════════════════════
//  EDIT MODAL
// ════════════════════════════════════════════════════════════
function openEditModal(){
  if(!filtered.length) return;
  const b=filtered[curIdx];
  editingId=b.id; uploadFile=null;
  document.getElementById('modalTitle').textContent='EDIT CUSTOM CONCEPT';
  document.getElementById('f-name').value    = b.name;
  document.getElementById('f-brand').value   = b.brand;
  document.getElementById('f-edition').value = b.edition||'';
  document.getElementById('f-cat').value     = b.category;
  document.getElementById('f-price').value   = b.price;
  document.getElementById('f-desc').value    = b.description||'';
  if(b.image_url){
    const p=document.getElementById('uPreview');
    p.src=b.image_url; p.style.display='block';
    document.getElementById('uPlus').style.display='none';
    document.getElementById('uText').style.display='none';
  } else { resetUpload(); }
  modalColors=(b.colors||[]).map((c,i)=>({name:c,emoji:b.color_emojis?.[i]||'🏍️'}));
  renderCvGrid();
  openModal('bikeModal');
}

function resetUpload(){
  const p=document.getElementById('uPreview');
  p.src=''; p.style.display='none';
  document.getElementById('uPlus').style.display='block';
  document.getElementById('uText').style.display='block';
  document.getElementById('f-img').value='';
}

function previewImg(input){
  if(!input.files?.[0]) return;
  uploadFile=input.files[0];
  const r=new FileReader();
  r.onload=e=>{
    const p=document.getElementById('uPreview');
    p.src=e.target.result; p.style.display='block';
    document.getElementById('uPlus').style.display='none';
    document.getElementById('uText').style.display='none';
  };
  r.readAsDataURL(uploadFile);
}

// ════════════════════════════════════════════════════════════
//  COLOR VARIANTS GRID
// ════════════════════════════════════════════════════════════
function renderCvGrid(){
  const g=document.getElementById('cvGrid'); g.innerHTML='';
  modalColors.forEach((cv,i)=>{
    const hex=hexFor(cv.name);
    const d=document.createElement('div');
    d.className='cv-thumb';
    d.innerHTML=`<span style="font-size:24px;pointer-events:none">${cv.emoji}</span>
      <div class="cv-bar" style="background:${hex}"></div>
      <span class="cv-x" onclick="removeColor(${i})">✕</span>`;
    g.appendChild(d);
  });
  const add=document.createElement('div');
  add.className='cv-add'; add.textContent='+'; add.onclick=openColorPopup;
  g.appendChild(add);
}

function openColorPopup(){
  const p=document.getElementById('cvPopup');
  const btn=document.querySelector('.cv-add');
  const r=btn.getBoundingClientRect();
  p.style.top=(r.top-165)+'px'; p.style.left=r.left+'px';
  document.getElementById('cvName').value='';
  document.getElementById('cvEmoji').value='🏍️';
  p.classList.add('open');
  document.getElementById('cvName').focus();
}
function closeColorPopup(){ document.getElementById('cvPopup').classList.remove('open'); }
function addColor(){
  const n=document.getElementById('cvName').value.trim();
  const e=document.getElementById('cvEmoji').value.trim()||'🏍️';
  if(!n) return;
  modalColors.push({name:n,emoji:e}); renderCvGrid(); closeColorPopup();
}
function removeColor(i){ modalColors.splice(i,1); renderCvGrid(); }

// ════════════════════════════════════════════════════════════
//  SAVE (CREATE / UPDATE)
// ════════════════════════════════════════════════════════════
async function saveBike(){
  const name  = document.getElementById('f-name').value.trim();
  const brand = document.getElementById('f-brand').value.trim();
  const price = document.getElementById('f-price').value;
  if(!name||!brand||!price){ showToast('⚠️ Name, brand, and price are required'); return; }
  if(!modalColors.length)  { showToast('⚠️ Add at least one color variant'); return; }

  const fd=new FormData();
  fd.append('action',      editingId?'update':'create');
  if(editingId) fd.append('id', editingId);
  fd.append('name',        name);
  fd.append('brand',       brand);
  fd.append('edition',     document.getElementById('f-edition').value.trim());
  fd.append('category',    document.getElementById('f-cat').value);
  fd.append('price',       price);
  fd.append('description', document.getElementById('f-desc').value.trim());
  fd.append('colors',      JSON.stringify(modalColors.map(c=>c.name)));
  fd.append('color_emojis',JSON.stringify(modalColors.map(c=>c.emoji)));
  if(uploadFile) fd.append('image', uploadFile);

  showLoader(true);
  try {
    const res=await fetch(API,{method:'POST',body:fd}).then(r=>r.json());
    if(!res.success){ showToast('❌ '+res.error); return; }
    showToast(editingId?'✅ Bike updated!':'✅ New concept saved!');
    closeModal('bikeModal'); closeColorPopup();
    await loadBikes(curCat);
    if(!editingId) curIdx=0;
    renderFromFiltered();
  } finally { showLoader(false); }
}

// ════════════════════════════════════════════════════════════
//  DELETE
// ════════════════════════════════════════════════════════════
function openDeleteConfirm(){
  if(!filtered.length) return;
  document.getElementById('deleteMsg').textContent=`Remove "${filtered[curIdx].name}" from the vault?`;
  openModal('deleteModal');
}
async function confirmDelete(){
  if(!filtered.length) return;
  const id=filtered[curIdx].id;
  showLoader(true);
  try {
    const res=await fetch(API,{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body:JSON.stringify({action:'delete',id})
    }).then(r=>r.json());
    if(!res.success){ showToast('❌ '+res.error); return; }
    closeModal('deleteModal');
    showToast('🗑️ Bike deleted.');
    await loadBikes(curCat);
    if(curIdx>=filtered.length) curIdx=Math.max(0,filtered.length-1);
    renderFromFiltered();
  } finally { showLoader(false); }
}

// ════════════════════════════════════════════════════════════
//  MODAL HELPERS
// ════════════════════════════════════════════════════════════
function openModal(id){ document.getElementById(id).classList.add('open'); }
function closeModal(id){ document.getElementById(id).classList.remove('open'); }

document.querySelectorAll('.modal-overlay').forEach(o=>{
  o.addEventListener('click',e=>{ if(e.target===o) o.classList.remove('open'); });
});
document.addEventListener('click',e=>{
  const p=document.getElementById('cvPopup');
  if(p.classList.contains('open')&&!p.contains(e.target)&&!e.target.classList.contains('cv-add'))
    closeColorPopup();
});

// ════════════════════════════════════════════════════════════
//  KEYBOARD + TOUCH SWIPE
// ════════════════════════════════════════════════════════════
document.addEventListener('keydown',e=>{
  if(e.key==='Escape') closeColorPopup();
  if(document.querySelector('.modal-overlay.open')) return;
  if(e.key==='ArrowRight') nextBike();
  if(e.key==='ArrowLeft')  prevBike();
});
let _tx=0;
document.addEventListener('touchstart',e=>{ _tx=e.touches[0].clientX; },{passive:true});
document.addEventListener('touchend',e=>{
  const d=_tx-e.changedTouches[0].clientX;
  if(Math.abs(d)>50){ d>0?nextBike():prevBike(); }
},{passive:true});

// ════════════════════════════════════════════════════════════
//  TOAST + LOADER
// ════════════════════════════════════════════════════════════
let _tt;
function showToast(msg){
  const el=document.getElementById('toast');
  el.textContent=msg; el.classList.add('show');
  clearTimeout(_tt); _tt=setTimeout(()=>el.classList.remove('show'),3200);
}
function showLoader(on){ document.getElementById('loader').classList.toggle('show',on); }

// ════════════════════════════════════════════════════════════
//  INIT
// ════════════════════════════════════════════════════════════
loadBikes();
</script>
</body>
</html>