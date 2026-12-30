<style>
.eh *{box-sizing:border-box;margin:0;padding:0}
html[data-theme="dark"]{
--amber:#FFB11B;--r:20px;
--bg:#0A0C10;--panel:#12161E;--panel2:#171C26;--panel3:rgba(255,255,255,.03);
--line:rgba(255,255,255,.09);--line2:rgba(255,255,255,.14);
--text:#EEF1F5;--muted:#98A2B3;--body:#A9B3C1;--nav:#C6CDD8;
--navbg:#0A0C10;--heroA:rgba(255,177,27,.16);--heroB:rgba(90,120,255,.10);
--grid:rgba(255,255,255,.045);
--btnGhostBg:rgba(255,255,255,.04);--btnGhostLine:rgba(255,255,255,.16);--btnGhostText:#fff;
--cardGrad:linear-gradient(180deg,var(--panel2),var(--panel));
--field:#0E1218;--fieldLine:rgba(255,255,255,.12);--fieldText:#EEF1F5;--ph:#6B7686;
--foot:#14171D;--footLine:rgba(255,255,255,.08);--footText:#C3C9D2;--footMuted:#8B939F;
--shadow:0 30px 60px rgba(0,0,0,.45);
--logo:var(--logo-dark)
}
[data-theme="light"]{
--amber:#FFB11B;--r:20px;
--bg:#FFFFFF;--panel:#FFFFFF;--panel2:#FFFFFF;--panel3:#F6F7F9;
--line:rgba(10,12,16,.10);--line2:rgba(10,12,16,.16);
--text:#0B0E14;--muted:#5C6675;--body:#4C5563;--nav:#3B4351;
--navbg:#FFFFFF;--heroA:rgba(255,177,27,.22);--heroB:rgba(255,177,27,.06);
--grid:rgba(10,12,16,.045);
--btnGhostBg:#fff;--btnGhostLine:rgba(10,12,16,.16);--btnGhostText:#0B0E14;
--cardGrad:linear-gradient(180deg,#fff,#fff);
--field:#F7F8FA;--fieldLine:rgba(10,12,16,.14);--fieldText:#0B0E14;--ph:#8A93A1;
--foot:#F4F5F8;--footLine:rgba(10,12,16,.08);--footText:#3B4351;--footMuted:#6B7484;
--shadow:0 24px 50px rgba(10,12,16,.10)
}
html{-webkit-font-smoothing:antialiased;scroll-behavior:smooth}
html[data-theme] body{background:var(--bg);color:var(--text);font-family:Inter,system-ui,-apple-system,sans-serif;font-size:17px;line-height:1.6;overflow-x:hidden;transition:background .25s ease,color .25s ease}
.eh img{display:block;max-width:100%}
.eh a{color:inherit;text-decoration:none}
.eh .wrap{width:100%;max-width:1180px;margin:0 auto;padding:0 40px}
.eh h1, .eh h2, .eh h3, .eh h4{font-family:'Space Grotesk',Inter,sans-serif;font-weight:600;letter-spacing:-.025em;line-height:1.05;color:var(--text)}
.eh h2{font-size:clamp(30px,3.3vw,46px)}
.eh .ic{width:22px;height:22px}.icf{width:16px;height:16px}

/* nav */
.eh .nav{position:sticky;top:0;z-index:20;border-bottom:1px solid var(--line);background:var(--bg)}
.eh .nav-in{display:flex;align-items:center;gap:40px;height:84px}
.eh .logo{height:38px;width:auto}
.eh .nav .links{display:flex;gap:32px;font-size:14.5px;color:var(--nav);font-weight:500}
.eh .nav .links a:hover{color:var(--text)}
.eh .nav .right{margin-left:auto;display:flex;align-items:center;gap:12px}
.eh .btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;height:48px;padding:0 24px;border-radius:12px;
font-weight:600;font-size:15px;letter-spacing:-.01em;white-space:nowrap;cursor:pointer;border:0;font-family:inherit}
.eh .btn-amber{background:var(--amber);color:#131313;box-shadow:0 8px 24px rgba(255,177,27,.22)}
.eh .btn-ghost{background:var(--btnGhostBg);color:var(--btnGhostText);border:1px solid var(--btnGhostLine)}
.eh .btn-sm{height:44px;padding:0 20px;font-size:14px;border-radius:10px}
.eh .btn-ic{display:flex;align-items:center}
.eh .btnrow{display:flex;gap:12px;flex-wrap:wrap}
.eh .tgl{width:44px;height:44px;border-radius:11px;border:1px solid var(--line2);background:var(--btnGhostBg);
color:var(--text);display:flex;align-items:center;justify-content:center;cursor:pointer}
.eh .tgl svg{width:19px;height:19px}
.eh .tgl .sun{display:none}
[data-theme="light"] .tgl .sun{display:block}
[data-theme="light"] .tgl .moon{display:none}

/* hero */
.eh .hero{position:relative;overflow:hidden;padding:44px 0 54px}
.eh .hero:before{content:"";position:absolute;inset:0;background:
radial-gradient(760px 520px at 80% 38%,var(--heroA),transparent 68%),
radial-gradient(600px 400px at 6% 0%,var(--heroB),transparent 70%)}
.eh .hero:after{content:"";position:absolute;inset:0;opacity:.6;background-image:
linear-gradient(var(--grid) 1px,transparent 1px),linear-gradient(90deg,var(--grid) 1px,transparent 1px);
background-size:72px 72px;mask-image:radial-gradient(circle at 50% 40%,#000,transparent 78%)}
.eh .hero .wrap{position:relative;z-index:2}
.eh .hero-grid{display:grid;grid-template-columns:1.06fr .94fr;gap:48px;align-items:center}
.eh .eyebrow{display:inline-flex;align-items:center;gap:9px;font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:var(--muted);font-weight:600}
.eh .eyebrow i{width:7px;height:7px;border-radius:50%;background:var(--amber);box-shadow:0 0 0 4px rgba(255,177,27,.15)}
.eh h1{font-size:clamp(30px,3.6vw,46px);margin:16px 0 14px;letter-spacing:-.03em;line-height:1.08}
.eh .lede{color:var(--body);font-size:16.5px;line-height:1.55;max-width:500px}
.eh .hero .btnrow{margin-top:24px}
.eh .hero-meta{display:flex;align-items:center;gap:9px;margin-top:22px;padding-top:18px;border-top:1px solid var(--line)}
.eh .hero-meta .tag{border:1px solid var(--line2);padding:6px 13px;border-radius:999px;font-size:12.5px;color:var(--nav);font-weight:500}
.eh .hero-meta .note{color:var(--muted);font-size:13px;margin-left:8px}
.eh .hero-visual{position:relative;display:flex;justify-content:center}
.eh .phone{width:100%;max-width:400px;filter:drop-shadow(0 40px 70px rgba(0,0,0,.45))}
[data-theme="light"] .phone{filter:drop-shadow(0 30px 60px rgba(10,12,16,.16))}
.eh .float{position:absolute;left:-44px;bottom:-18px;width:238px;background:var(--panel);
border:1px solid var(--line2);border-radius:16px;padding:16px;backdrop-filter:blur(12px);box-shadow:var(--shadow)}
.eh .float .fh{display:flex;justify-content:space-between;align-items:center;font-size:13px;font-weight:600;margin-bottom:12px}
.eh .float .fh span{color:var(--amber);font-size:11px;letter-spacing:.06em;text-transform:uppercase}
.eh .frow{display:flex;align-items:center;gap:9px;font-size:12.5px;color:var(--nav);padding:7px 0}
.eh .frow .dot{width:7px;height:7px;border-radius:50%;background:var(--amber);flex:none}
.eh .frow .dot.g{background:#3ED598}
.eh .frow b{margin-left:auto;color:var(--muted);font-weight:500}

/* booking card */
.eh .book{background:var(--panel);border:1px solid var(--line);border-radius:24px;padding:26px;box-shadow:var(--shadow)}
.eh .book-top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
.eh .book-top h3{font-size:20px;letter-spacing:-.02em}
.eh .book-top .live{display:inline-flex;align-items:center;gap:6px;font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#0d0d0d;background:var(--amber);padding:4px 9px;border-radius:999px}
.eh .book label, .eh .book .form-label{display:block;font-size:12.5px;font-weight:600;letter-spacing:.02em;color:var(--muted);margin-bottom:7px}
.eh .book .mb-3{margin-bottom:14px}
.eh .book .form-control, .eh .book .form-select{width:100%;height:46px;background:var(--field);border:1px solid var(--fieldLine);
border-radius:11px;color:var(--fieldText);font-size:14px;font-family:inherit;padding:0 14px}
.eh .book .form-control::placeholder{color:var(--ph)}
.eh .book .form-select{appearance:none;background-image:linear-gradient(45deg,transparent 50%,var(--muted) 50%),linear-gradient(135deg,var(--muted) 50%,transparent 50%);
background-position:calc(100% - 19px) 20px,calc(100% - 13px) 20px;background-size:6px 6px,6px 6px;background-repeat:no-repeat}
.eh .book .input-group{position:relative;display:block}
.eh .book .input-group-text{position:absolute;left:6px;top:50%;transform:translateY(-50%);width:34px;height:34px;flex:none;
background:transparent;border:0;border-radius:9px;color:var(--amber);font-size:17px;display:flex;align-items:center;justify-content:center;
z-index:2;pointer-events:none}
.eh .book .input-group .form-control{padding-left:44px}
.eh .book .btn-submit{width:100%;height:50px;border-radius:12px;background:var(--amber);color:#131313;font-weight:700;font-size:15px;border:0;cursor:pointer;font-family:inherit}
.eh .book .btn-submit:hover{filter:brightness(1.04)}
.eh .book .mt-4{margin-top:16px}
.eh .book .fw-bold{font-weight:700}
.eh .book #logoutBtn{background:transparent;border:1px solid var(--line2);color:var(--muted);border-radius:9px;font-size:12px;
padding:6px 12px;cursor:pointer;font-family:inherit;margin-bottom:16px}
.eh .book .d-none{display:none}
.eh .book .vehicle-scroll{display:flex;flex-wrap:wrap;gap:8px}

/* featured */
.eh .featured{border-top:1px solid var(--line);border-bottom:1px solid var(--line);background:var(--panel3)}
.eh .featured-in{display:flex;align-items:center;gap:44px;padding-top:26px;padding-bottom:26px}
.eh .featured h3{font-family:Inter;font-size:12px;letter-spacing:.18em;text-transform:uppercase;color:var(--muted);font-weight:600;white-space:nowrap}
.eh .flogos{display:flex;align-items:center;gap:56px;flex:1;justify-content:space-between}
.eh .flogos img{height:26px;width:auto;object-fit:contain;opacity:.55;filter:grayscale(1)}
[data-theme="dark"] .flogos img{filter:grayscale(1) brightness(2.4)}

/* sections */
.eh section{padding:68px 0}
.eh .shead{display:flex;align-items:flex-end;justify-content:space-between;gap:40px;margin-bottom:34px}
.eh .shead p{color:var(--muted);max-width:460px;margin-top:14px}
.eh .kicker{font-size:12px;letter-spacing:.18em;text-transform:uppercase;color:var(--amber);font-weight:600;margin-bottom:16px;display:block}
.eh .fgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.eh .card{background:var(--cardGrad);border:1px solid var(--line);border-radius:var(--r);padding:26px 24px 28px}
[data-theme="light"] .card{box-shadow:0 10px 30px rgba(10,12,16,.05)}
.eh .card .ibox{width:46px;height:46px;border-radius:13px;display:flex;align-items:center;justify-content:center;
background:rgba(255,177,27,.12);border:1px solid rgba(255,177,27,.28);color:var(--amber);margin-bottom:18px}
.eh .card h3{font-size:20px;margin-bottom:10px;letter-spacing:-.02em}
.eh .card p{color:var(--body);font-size:14.5px;line-height:1.62}
.eh .svc{background:var(--panel3);border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.eh .fleet{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.eh .fleet-card{display:flex;flex-direction:column;background:var(--panel);border:1px solid var(--line);
border-radius:20px;padding:22px;transition:transform .22s ease,border-color .22s ease,box-shadow .22s ease}
.eh .fleet-card:hover{transform:translateY(-3px);border-color:var(--line2);box-shadow:var(--shadow)}
.eh .fleet-art{height:152px;border-radius:14px;border:1px solid var(--line);overflow:hidden;
display:flex;align-items:center;justify-content:center;margin-bottom:20px;
background:radial-gradient(120% 95% at 50% 0%,rgba(255,177,27,.14),transparent 62%),var(--panel3)}
.eh .fleet-art img{height:112px;width:auto;max-width:100%;object-fit:contain;filter:drop-shadow(0 12px 20px rgba(0,0,0,.42));transition:opacity .14s ease}
[data-theme="light"] .fleet-art img{filter:drop-shadow(0 12px 18px rgba(10,12,16,.16))}
.eh .fleet-top{display:flex;align-items:center;justify-content:space-between;gap:12px}
.eh .fleet-top h3{font-size:21px;letter-spacing:-.02em}
.eh .fleet-count{font-size:12px;font-weight:700;letter-spacing:.03em;color:var(--amber);
background:rgba(255,177,27,.12);border:1px solid rgba(255,177,27,.3);padding:5px 11px;border-radius:999px;white-space:nowrap}
.eh .fleet-rule{height:1px;background:var(--line);margin:16px 0}
.eh .fleet-boxes{display:grid;grid-template-columns:1fr 1fr;gap:8px;align-content:start}
.eh .fleet-boxes.one{grid-template-columns:1fr}
.eh .fleet-boxes .box-chip:last-child:nth-child(odd){grid-column:1/-1}
.eh .box-chip{display:flex;align-items:center;gap:10px;padding:8px 10px;border:1px solid var(--line);
border-radius:12px;background:var(--panel3);min-height:58px;width:100%;text-align:left;font:inherit;
color:inherit;cursor:pointer;transition:border-color .18s ease,background .18s ease}
.eh .box-chip:hover{border-color:var(--line2)}
.eh .box-chip.is-active{border-color:rgba(255,177,27,.55);background:rgba(255,177,27,.09)}
.eh .box-chip .box-ic{width:46px;height:34px;flex:none;object-fit:contain;border-radius:6px;
background:rgba(255,255,255,.06);padding:2px}
[data-theme="light"] .box-chip .box-ic{background:#F1F3F6}
.eh .box-t{display:flex;flex-direction:column;min-width:0;text-align:left}
.eh .box-t .nm{font-size:13px;font-weight:500;color:var(--text);line-height:1.2}
.eh .box-t .sz{font-size:11.5px;color:var(--muted);margin-top:3px;white-space:nowrap}
.eh .chip{display:flex;align-items:center;gap:10px;padding:7px 14px 7px 7px;border:1px solid var(--line);
border-radius:12px;background:var(--panel3);font-size:13.5px;color:var(--text)}
.eh .chip img{width:42px;height:33px;object-fit:contain;background:#fff;border-radius:8px;padding:2px;flex:none}
.eh .chip .sz{color:var(--muted);font-size:11.5px;white-space:nowrap}
.eh .pay-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:64px;align-items:center}
.eh .pay-items{display:grid;gap:16px;margin-top:26px}
.eh .pay-item{display:flex;gap:18px;padding:24px;border:1px solid var(--line);border-radius:16px;background:var(--panel3)}
.eh .pay-item .n{font-family:'Space Grotesk';font-size:13px;color:var(--amber);font-weight:700;letter-spacing:.06em;padding-top:3px}
.eh .pay-item h3{font-size:18px;margin-bottom:7px}
.eh .pay-item p{color:var(--body);font-size:14.5px}
.eh .pay-visual{position:relative;display:flex;justify-content:center}
.eh .pay-visual .phone{max-width:330px}
.eh .purpose-grid{display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-top:8px}
.eh .purpose-card{border-radius:var(--r);padding:32px;border:1px solid var(--line);
background:linear-gradient(160deg,rgba(255,177,27,.09),var(--panel3) 55%)}
.eh .purpose-card .ibox{width:52px;height:52px;border-radius:15px;display:flex;align-items:center;justify-content:center;
background:rgba(255,177,27,.14);color:var(--amber);margin-bottom:26px;border:1px solid rgba(255,177,27,.3)}
.eh .purpose-card h3{font-size:24px;margin-bottom:12px}
.eh .purpose-card p{color:var(--body);font-size:15.5px}
.eh .purpose-intro{color:var(--muted);max-width:640px;font-size:17px;margin-top:16px}
.eh .articles{border-top:1px solid var(--line);border-bottom:1px solid var(--line);padding:44px 0;background:var(--panel3)}
.eh .articles-in{display:flex;align-items:center;justify-content:space-between;gap:30px}
.eh .cta{padding:68px 0 76px}
#download{scroll-margin-top:112px}
.eh .cta-box{background:var(--amber);border-radius:32px;padding:56px 56px;color:#141414;position:relative;overflow:hidden}
.eh .cta-box:after{content:"";position:absolute;right:-180px;top:-180px;width:460px;height:460px;border-radius:50%;
background:linear-gradient(120deg,rgba(255,255,255,.18),rgba(255,255,255,0) 60%)}
.eh .cta-box h2{font-size:clamp(34px,3.9vw,54px);max-width:760px;color:#141414;position:relative}
.eh .cta-box .btnrow{margin-top:34px;position:relative}
.eh .btn-dark{background:#141414;color:#fff}
.eh .btn-outline-d{border:1px solid rgba(0,0,0,.25);color:#141414;background:transparent}
.eh footer{background:var(--foot);border-top:1px solid var(--footLine);padding:56px 0 0}
.eh .fgrid2{display:grid;grid-template-columns:1.6fr .8fr .8fr .8fr;gap:48px;padding-bottom:44px}
.eh .fgrid2 .logo{height:44px;margin-bottom:24px}
.eh .fdesc{color:var(--footMuted);font-size:14.5px;max-width:330px}
.eh .fcol h4{font-family:Inter;font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:var(--footMuted);font-weight:600;margin-bottom:18px}
.eh .fcol a{display:block;color:var(--footText);font-size:14.5px;padding:7px 0}
.eh .socials{display:flex;gap:12px;margin-top:26px}
.eh .socials a{width:38px;height:38px;border-radius:50%;border:1px solid var(--footLine);display:flex;align-items:center;justify-content:center;color:var(--footText)}
.eh .sic{width:16px;height:16px}
.eh .fbottom{border-top:1px solid var(--footLine);padding:26px 0;display:flex;justify-content:space-between;align-items:center;color:var(--footMuted);font-size:13px}

@media(max-width:900px){
.eh .wrap{padding:0 22px}
.eh .nav .links, .eh .nav .right .btn{display:none}
.eh .nav-in{height:70px}
.eh .hero{padding:26px 0 36px}
.eh .hero-grid{grid-template-columns:1fr;gap:34px}
.eh h1{font-size:clamp(27px,7.4vw,34px);margin:14px 0 12px}
.eh .lede{font-size:16px}
.eh .hero .btnrow{margin-top:20px;gap:10px}
.eh .btn{height:48px;padding:0 18px;font-size:14px;flex:1}
.eh .hero-meta{gap:18px;margin-top:20px;padding-top:16px;flex-wrap:wrap}
.eh .phone{max-width:300px}
.eh .float{display:none}
.eh .book{padding:20px;border-radius:20px}
.eh section{padding:44px 0}
.eh .shead{flex-direction:column;align-items:flex-start;gap:18px;margin-bottom:30px}
.eh h2{font-size:30px}
.eh .fgrid, .eh .purpose-grid, .eh .pay-grid{grid-template-columns:1fr;gap:14px}
.eh .card{padding:22px 20px}
.eh .pay-grid{gap:34px}
.eh .pay-visual .phone{max-width:270px}
.eh .articles{padding:40px 0}
.eh .articles-in{flex-direction:column;align-items:flex-start;gap:18px}
.eh .cta{padding:44px 0}
.eh .cta-box{padding:36px 26px;border-radius:24px}
.eh .cta-box h2{font-size:30px}
.eh .featured-in{flex-direction:column;align-items:flex-start;gap:16px;padding-top:24px;padding-bottom:24px}
.eh .flogos{flex-wrap:wrap;gap:18px 26px;justify-content:flex-start;width:100%;flex:none}
.eh .flogos img{height:20px}
.eh .purpose-card{padding:28px 24px}
.eh footer{padding-top:40px}
.eh .fgrid2{grid-template-columns:1fr 1fr;gap:34px 24px;padding-bottom:40px}
.eh .fgrid2>div:first-child{grid-column:1/-1}
.eh .fbottom{flex-direction:column;gap:8px;align-items:flex-start}
.eh .fleet{grid-template-columns:1fr;gap:14px}
.eh .fleet-card{padding:18px}
.eh .fleet-art{height:132px}
.eh .fleet-art img{height:96px}
.eh .box-chip .box-ic{width:40px;height:30px}
.eh .chip{font-size:12.5px;padding:6px 11px 6px 6px}
.eh .chip img{width:36px;height:29px}
}

/* chrome (layout header + footer) restyled with the landing palette.
   every rule is gated on html[data-theme] so other pages using this layout
   (terms, privacy) keep their original look. */
html[data-theme]{background:var(--bg)}
html[data-theme] body{background:var(--bg);color:var(--text);font-family:Inter,system-ui,-apple-system,sans-serif}
html[data-theme] .page-wrapper{background:transparent}
html[data-theme] .bg.header{display:none}

/* header */
html[data-theme] .w-nav{background:var(--bg);border-bottom:1px solid var(--line);position:sticky;top:0;z-index:900;padding-top:14px;padding-bottom:14px}
html[data-theme] .header-wrapper{display:flex;align-items:center;justify-content:space-between;gap:32px;height:82px}
html[data-theme] .header-center{flex:1;display:flex;justify-content:center}
html[data-theme] .header-navigation{display:flex;align-items:center;gap:34px;margin:0;padding:0}
html[data-theme] .nav-link{color:var(--nav);font-size:15px;font-weight:500;padding:6px 0;letter-spacing:0}
html[data-theme] .nav-link:hover,html[data-theme] .nav-link.w--current{color:var(--text)}
html[data-theme] .brand img.header-logo{height:32px;width:auto;max-width:none!important;max-height:none;object-fit:contain}
html[data-theme] .button-primary.header-button{background:var(--amber);color:#12161E;border:0;border-radius:999px;padding:12px 22px;font-size:14px;font-weight:600;line-height:1;box-shadow:none}
html[data-theme] .button-primary.header-button:hover{filter:brightness(1.06)}
html[data-theme] .cart-wrapper,html[data-theme] .w-commerce-commercecartwrapper{display:none!important}
html[data-theme] .menu-button{color:var(--text);background:transparent;border:0}
html[data-theme] .header-menu-button-icon-top,html[data-theme] .header-menu-button-icon-medium,html[data-theme] .header-menu-button-icon-bottom{background:var(--text)}
html[data-theme] .nav-menu{background:var(--bg)}

/* theme toggle */
html[data-theme] .tgl{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:999px;border:1px solid var(--line2);background:var(--btnGhostBg);color:var(--text);cursor:pointer;padding:0;margin:0;transition:background .2s,border-color .2s}
html[data-theme] .tgl:hover{background:var(--panel2);border-color:var(--line2)}
html[data-theme] .tgl svg{width:18px;height:18px}
html[data-theme] .tgl .sun{display:none}
html[data-theme="dark"] .tgl .moon{display:none}
html[data-theme="dark"] .tgl .sun{display:block}

/* header action spacing: gap on the container so LTR and RTL match */
html[data-theme] .split-content.header-left{gap:12px}
html[data-theme] .split-content.header-left>.tgl,
html[data-theme] .split-content.header-left>.lang-switch,
html[data-theme] .split-content.header-left>.header-button{margin:0}
@media(max-width:991px){
  html[data-theme] .split-content.header-left{gap:8px}
  /* mobile header must never be wider than the viewport, in LTR or RTL */
  html[data-theme] .header-wrapper{gap:10px}
  html[data-theme] .split-content.header-left,
  html[data-theme] .split-content.header-center,
  html[data-theme] .split-content.header-right{margin-left:0!important;margin-right:0!important}
  html[data-theme] .brand{min-width:0}
  html[data-theme] .brand img.header-logo{height:28px;max-width:120px!important}
  html[data-theme] .tgl{width:36px;height:36px}
  html[data-theme] .lang-opt{padding-left:8px;padding-right:8px;font-size:13px}
}

/* language switch */
html[data-theme] .lang-switch{display:inline-flex;align-items:center;gap:2px;padding:3px;border-radius:999px;border:1px solid var(--line2);background:var(--btnGhostBg)}
html[data-theme] .lang-opt{display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:32px;padding:0 9px;border-radius:999px;font-size:12.5px;font-weight:600;letter-spacing:.03em;color:var(--nav);text-decoration:none;line-height:1}
html[data-theme] .lang-opt:hover{color:var(--text)}
html[data-theme] .lang-opt.is-on{background:var(--amber);color:#12161E}

/* ===== RTL (Arabic) ===== */
html[dir="rtl"] body,html[dir="rtl"] .eh{font-family:'Tajawal',Inter,system-ui,-apple-system,sans-serif}
html[dir="rtl"] .eh h1,html[dir="rtl"] .eh h2,html[dir="rtl"] .eh h3,html[dir="rtl"] .eh h4{font-family:'Tajawal','Space Grotesk',sans-serif;letter-spacing:0;line-height:1.32}
html[dir="rtl"] .eh .hero-meta .note{margin-left:0;margin-inline-start:8px}
html[dir="rtl"] .eh .frow b{margin-left:0;margin-inline-start:auto}
html[dir="rtl"] .eh .book .input-group-text{left:auto;right:6px}
html[dir="rtl"] .eh .book .input-group .form-control{padding-left:12px;padding-right:44px}
html[dir="rtl"] .eh .box-chip,html[dir="rtl"] .eh .box-t{text-align:right}
html[dir="rtl"] .eh .sz{direction:ltr;unicode-bidi:isolate;text-align:right}
html[dir="rtl"] .eh .btn .ic{transform:scaleX(-1)}
html[dir="rtl"] .eh .float{left:auto;right:-44px}
html[dir="rtl"] .eh .cta-box:after{right:auto;left:-180px}
html[dir="rtl"] .lang-switch{direction:ltr}
html[dir="rtl"] .eh .hero-grid .btnrow,html[dir="rtl"] .eh .hero-meta{direction:rtl}
html[dir="rtl"] .footer-main-content,html[dir="rtl"] .footer-logo-container,html[dir="rtl"] .footer-menu-wrapper,html[dir="rtl"] .title.footer-menu{text-align:right}
html[dir="rtl"] .footer-small-print{text-align:center}

/* footer */
html[data-theme] .footer{background:var(--foot);border-top:1px solid var(--footLine);color:var(--footText);padding:56px 0 0}
html[data-theme] .footer-logo-container img.footer-logo{height:34px;width:auto;max-width:none!important;max-height:none;object-fit:contain}
html[data-theme] .paragraph.footer-main-content-parargraph{color:var(--footMuted);font-size:15px;line-height:1.65;max-width:320px}
html[data-theme] .title.footer-menu{color:var(--text);font-size:12px;font-weight:600;letter-spacing:.14em;text-transform:uppercase;margin-bottom:16px}
html[data-theme] .footer-nav-link{color:var(--footText);font-size:15px;display:inline-block;padding:5px 0}
html[data-theme] .footer-nav-link:hover{color:var(--amber)}
html[data-theme] .footer-small-print{color:var(--footMuted);border-top:1px solid var(--footLine);margin-top:36px;padding:20px 0;font-size:13px}
html[data-theme] .footer-small-print a{color:var(--footText)}
html[data-theme] .store-badges{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
html[data-theme] .store-badges a{display:inline-flex;line-height:0}
html[data-theme] img.store-badge{height:46px;width:auto;max-width:100%;max-height:none;object-fit:contain;filter:drop-shadow(0 3px 8px rgba(0,0,0,.22))}
@media(max-width:900px){html[data-theme] img.store-badge{height:40px}}
html[data-theme] .footer{background:var(--foot)!important;border-top:1px solid var(--footLine)!important}
html[data-theme] .title.footer-menu{color:var(--text)!important}
html[data-theme="light"] .tgl .sun{display:block}
html[data-theme="light"] .tgl .moon{display:none}

/* form extras kept from the original page, made theme aware */
.eh #pickupMap, .eh #dropMap, #pickupMap, #dropMap{height:400px;width:100%}
.eh .vehicle-option{cursor:pointer;border:1.5px solid var(--fieldLine);border-radius:12px;min-width:120px;
text-align:center;padding:10px;background:var(--field)!important;color:var(--text);transition:all .2s ease}
.eh .vehicle-option.selected{border-color:var(--amber);background:rgba(255,177,27,.12)!important}
.eh .vehicle-option img{width:60px;height:60px;object-fit:contain;margin-bottom:8px}
.eh .vehicle-option span{display:block;font-weight:500;color:var(--text)!important}
.eh .vehicle-scroll{display:flex;overflow-x:auto;gap:1rem;padding-bottom:10px;scrollbar-width:none;-ms-overflow-style:none}
.eh .vehicle-scroll::-webkit-scrollbar{display:none}
.eh .modal-content{background:var(--panel);color:var(--text);border:1px solid var(--line)}
.eh .modal-header,.eh .modal-footer{border-color:var(--line)}
html[data-theme] .modal-content{background:var(--panel);color:var(--text);border:1px solid var(--line)}
html[data-theme] .modal-header,html[data-theme] .modal-footer{border-color:var(--line)}
html[data-theme] .modal-title{color:var(--text)}
html[data-theme] .modal-body{color:var(--body)}
html[data-theme="dark"] .modal-content .btn-close{filter:invert(1) grayscale(1) brightness(2)}
.eh .book .form-select{color:var(--fieldText)}
.eh .book .btn.w-100{background:var(--amber)!important;color:#131313;border:0;border-radius:12px;height:48px;font-weight:700}
.eh .book table{color:var(--text)}

</style>
