<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap">
<style>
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
html{-webkit-font-smoothing:antialiased}
html[data-theme] body{background:var(--bg);color:var(--text);font-family:Inter,system-ui,-apple-system,sans-serif;font-size:17px;line-height:1.6;transition:background .25s ease,color .25s ease}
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
html[data-theme="dark"] .brand img,
html[data-theme="dark"] .footer-logo-container img{filter:brightness(0) invert(1)}
html[data-theme] .button-primary.header-button{background:var(--amber);color:#12161E;border:0;border-radius:999px;padding:12px 22px;font-size:14px;font-weight:600;line-height:1;box-shadow:none}
html[data-theme] .button-primary.header-button:hover{filter:brightness(1.06)}
html[data-theme] .cart-wrapper,html[data-theme] .w-commerce-commercecartwrapper{display:none!important}
html[data-theme] .menu-button{color:var(--text);background:transparent;border:0}
html[data-theme] .header-menu-button-icon-top,html[data-theme] .header-menu-button-icon-medium,html[data-theme] .header-menu-button-icon-bottom{background:var(--text)}
html[data-theme] .nav-menu{background:var(--bg)}

/* theme toggle */
html[data-theme] .tgl{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:999px;border:1px solid var(--line2);background:var(--btnGhostBg);color:var(--text);cursor:pointer;padding:0;margin-right:12px;transition:background .2s,border-color .2s}
html[data-theme] .tgl:hover{background:var(--panel2);border-color:var(--line2)}
html[data-theme] .tgl svg{width:18px;height:18px}
html[data-theme] .tgl .sun{display:none}
html[data-theme="dark"] .tgl .moon{display:none}
html[data-theme="dark"] .tgl .sun{display:block}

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

/* legal pages (privacy / terms) */
.legal{padding:64px 0 84px}
.legal .legal-wrap{max-width:820px;margin:0 auto;padding:0 32px}
.legal .legal-wrap h2{font-family:'Space Grotesk',Inter,sans-serif;font-weight:600;font-size:34px;letter-spacing:-.025em;line-height:1.15;color:var(--text);margin:0 0 28px}
.legal .legal-wrap h5{font-family:'Space Grotesk',Inter,sans-serif;font-weight:600;font-size:17.5px;line-height:1.35;color:var(--text);margin:34px 0 10px}
.legal .legal-wrap p{font-size:16px;line-height:1.8;color:var(--body);margin:0 0 14px}
.legal .legal-wrap ul{margin:0 0 18px;padding-left:22px}
.legal .legal-wrap li{font-size:16px;line-height:1.75;color:var(--body);margin:0 0 8px}
.legal .legal-wrap strong{color:var(--text);font-weight:600}
.legal .legal-wrap a{color:var(--amber);text-decoration:none;border-bottom:1px solid rgba(255,177,27,.35)}
.legal .legal-wrap a:hover{border-bottom-color:var(--amber)}
html[dir="rtl"] .legal .legal-wrap{direction:rtl;text-align:right}
html[dir="rtl"] .legal .legal-wrap h2,html[dir="rtl"] .legal .legal-wrap h5{font-family:'Tajawal',Inter,sans-serif;letter-spacing:0}
html[dir="rtl"] .legal .legal-wrap ul{padding-left:0;padding-right:22px}
@media (max-width:640px){
.legal{padding:38px 0 60px}
.legal .legal-wrap{padding:0 20px}
.legal .legal-wrap h2{font-size:27px;margin-bottom:22px}
.legal .legal-wrap h5{font-size:16.5px;margin-top:28px}
.legal .legal-wrap p,.legal .legal-wrap li{font-size:15.5px;line-height:1.78}
}
</style>
<script>
(function(){var k='eshhun-theme',d=document.documentElement;
try{var s=localStorage.getItem(k);d.setAttribute('data-theme',s||'dark');}catch(e){d.setAttribute('data-theme','dark');}
document.addEventListener('click',function(e){var b=e.target.closest?e.target.closest('#themeToggle'):null;if(!b)return;
var n=d.getAttribute('data-theme')==='dark'?'light':'dark';d.setAttribute('data-theme',n);
try{localStorage.setItem(k,n);}catch(e){}});
})();
</script>
