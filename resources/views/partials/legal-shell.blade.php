<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap">
@include('partials.landing-styles')
<style>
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
