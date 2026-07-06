<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>FinSet — Smart Personal Finance</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
:root{
  --cream:#FAF6F0; --paper:#fff; --ink:#1C1B19; --ink-soft:#6B6660;
  --line:#EAE3D9; --rust:#C5572E; --rust-soft:#F3DCCF;
  --moss:#516B54; --gold:#B68A35; --gold-soft:#F2E6CB;
}
html{scroll-behavior:smooth;}
body{background:var(--cream);color:var(--ink);font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased;overflow-x:hidden;}
a{color:inherit;text-decoration:none;}

/* ── NAV ── */
.nav{
  position:fixed;top:0;left:0;right:0;z-index:100;
  display:flex;align-items:center;justify-content:space-between;
  padding:16px 48px;
  background:rgba(250,246,240,.8);
  backdrop-filter:blur(20px);
  border-bottom:1px solid rgba(234,227,217,.7);
  transition:padding .3s ease;
}
.nav.scrolled{padding:12px 48px;background:rgba(250,246,240,.95);}
.nav-brand{display:flex;align-items:center;gap:10px;font-weight:700;font-size:19px;color:var(--ink);}
.nav-brand .mark{width:32px;height:32px;border-radius:10px;background:var(--rust);color:#fff;display:flex;align-items:center;justify-content:center;font-family:'Fraunces',serif;font-size:16px;font-weight:600;}
.nav-links{display:flex;align-items:center;gap:4px;}
.nav-links a{padding:8px 16px;border-radius:30px;font-size:14px;font-weight:500;color:var(--ink-soft);transition:color .15s,background .15s;}
.nav-links a:hover{color:var(--ink);background:var(--paper);}
.nav-cta{display:flex;gap:10px;}
.btn{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:30px;font-size:14px;font-weight:600;border:none;cursor:pointer;font-family:'Inter',sans-serif;transition:transform .12s ease, box-shadow .15s ease;}
.btn:active{transform:scale(.97);}
.btn-line{background:var(--paper);border:1px solid var(--line);color:var(--ink);}
.btn-line:hover{background:var(--cream);}
.btn-rust{background:var(--rust);color:#fff;}
.btn-rust:hover{box-shadow:0 8px 24px rgba(197,87,46,.35);transform:translateY(-1px);}
.btn-ink{background:var(--ink);color:#fff;}
.btn-ink:hover{transform:translateY(-1px);}
.btn-lg{padding:14px 30px;font-size:15px;}

/* ── HERO ── */
.hero{
  min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;
  text-align:center;padding:120px 24px 80px;position:relative;overflow:hidden;
}
.hero-bg{
  position:absolute;inset:0;z-index:0;
  background:
    radial-gradient(ellipse 60% 50% at 20% 20%, rgba(197,87,46,.08) 0%, transparent 70%),
    radial-gradient(ellipse 50% 40% at 80% 80%, rgba(81,107,84,.07) 0%, transparent 70%),
    radial-gradient(ellipse 80% 60% at 50% 100%, rgba(182,138,53,.06) 0%, transparent 70%);
}
.hero-badge{
  display:inline-flex;align-items:center;gap:8px;
  padding:6px 16px;border-radius:30px;
  background:var(--rust-soft);color:var(--rust);
  font-size:13px;font-weight:600;margin-bottom:24px;
  animation:fadeUp .6s ease both;
}
.hero h1{
  font-family:'Fraunces',serif;font-size:72px;font-weight:600;line-height:1.05;
  max-width:820px;margin:0 auto 22px;
  position:relative;z-index:1;
  animation:fadeUp .6s .1s ease both;
}
.hero h1 .accent{color:var(--rust);}
.hero h1 .underline{
  position:relative;display:inline-block;
}
.hero h1 .underline::after{
  content:'';position:absolute;left:0;bottom:-4px;right:0;height:4px;
  background:linear-gradient(90deg,var(--rust),var(--gold));border-radius:2px;
}
.hero-sub{
  font-size:19px;color:var(--ink-soft);max-width:520px;margin:0 auto 36px;line-height:1.6;
  animation:fadeUp .6s .2s ease both;
}
.hero-actions{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;animation:fadeUp .6s .3s ease both;}

/* Dashboard preview card */
.hero-preview{
  margin-top:60px;width:100%;max-width:960px;position:relative;z-index:1;
  animation:fadeUp .8s .4s ease both;
}
.preview-frame{
  background:var(--paper);border:1px solid var(--line);border-radius:24px;
  box-shadow:0 40px 100px rgba(28,27,25,.15);overflow:hidden;
}
.preview-topbar{
  background:var(--cream);border-bottom:1px solid var(--line);
  padding:14px 24px;display:flex;align-items:center;justify-content:space-between;
}
.preview-brand{display:flex;align-items:center;gap:8px;font-weight:700;font-size:15px;}
.preview-brand .dot{width:10px;height:10px;border-radius:50%;background:var(--rust);}
.preview-nav-dots{display:flex;gap:6px;}
.preview-nav-dots span{padding:5px 12px;border-radius:20px;font-size:11px;font-weight:600;background:var(--cream);color:var(--ink-soft);}
.preview-nav-dots span.active{background:var(--ink);color:#fff;}
.preview-body{padding:20px;display:grid;grid-template-columns:repeat(12,1fr);gap:12px;}
.pb{background:var(--cream);border-radius:14px;padding:16px;}
.pb-dark{background:var(--ink);color:#fff;}
.pb-moss{background:var(--moss);color:#fff;}
.pb-3{grid-column:span 3;} .pb-4{grid-column:span 4;} .pb-5{grid-column:span 5;}
.pb-6{grid-column:span 6;} .pb-7{grid-column:span 7;} .pb-8{grid-column:span 8;}
.mini-label{font-size:9px;text-transform:uppercase;letter-spacing:.08em;opacity:.6;margin-bottom:4px;}
.mini-num{font-family:'Fraunces',serif;font-size:22px;font-weight:600;line-height:1;}
.mini-delta{font-size:10px;margin-top:4px;color:#9FD8A3;}
.mini-bar{height:6px;border-radius:4px;background:rgba(255,255,255,.2);margin-top:8px;overflow:hidden;}
.mini-bar-fill{height:100%;border-radius:4px;background:rgba(255,255,255,.7);}
.mini-row{display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid var(--line);font-size:11px;}
.mini-row:last-child{border-bottom:none;}
.mini-dot{width:24px;height:24px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:9px;margin-right:7px;flex-shrink:0;}
/* Chart bars */
.mini-chart{display:flex;align-items:flex-end;gap:4px;height:60px;margin-top:8px;}
.mini-bar-g{flex:1;border-radius:4px 4px 0 0;}
/* Progress ring placeholder */
.mini-ring{width:60px;height:60px;border-radius:50%;background:conic-gradient(var(--rust) 0% 72%, var(--line) 72% 100%);display:flex;align-items:center;justify-content:center;margin:8px auto 0;}
.mini-ring-inner{width:42px;height:42px;border-radius:50%;background:var(--cream);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;}

/* ── MARQUEE ── */
.marquee-wrap{padding:28px 0;background:var(--ink);overflow:hidden;white-space:nowrap;}
.marquee-track{display:inline-flex;gap:32px;animation:marquee 22s linear infinite;}
.marquee-item{display:inline-flex;align-items:center;gap:10px;color:#fff;font-size:14px;font-weight:500;opacity:.7;}
.marquee-item i{color:var(--rust);}
@keyframes marquee{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}

/* ── STATS STRIP ── */
.stats-strip{display:flex;justify-content:center;gap:0;flex-wrap:wrap;background:var(--paper);border-top:1px solid var(--line);border-bottom:1px solid var(--line);}
.stat-item{padding:36px 48px;text-align:center;border-right:1px solid var(--line);}
.stat-item:last-child{border-right:none;}
.stat-num{font-family:'Fraunces',serif;font-size:40px;font-weight:600;color:var(--ink);}
.stat-label{font-size:13px;color:var(--ink-soft);margin-top:4px;}

/* ── FEATURES ── */
.section{padding:100px 24px;max-width:1200px;margin:0 auto;}
.section-eye{font-size:12px;text-transform:uppercase;letter-spacing:.1em;font-weight:700;color:var(--rust);margin-bottom:12px;}
.section-title{font-family:'Fraunces',serif;font-size:40px;font-weight:600;max-width:560px;line-height:1.15;margin-bottom:14px;}
.section-sub{font-size:16px;color:var(--ink-soft);max-width:480px;line-height:1.6;margin-bottom:48px;}

.features-bento{display:grid;grid-template-columns:repeat(12,1fr);gap:18px;}
.f-tile{background:var(--paper);border:1px solid var(--line);border-radius:20px;padding:28px;transition:transform .2s ease,box-shadow .2s ease;}
.f-tile:hover{transform:translateY(-4px);box-shadow:0 20px 50px rgba(28,27,25,.08);}
.f-3{grid-column:span 3;} .f-4{grid-column:span 4;} .f-5{grid-column:span 5;} .f-6{grid-column:span 6;} .f-8{grid-column:span 8;} .f-12{grid-column:span 12;}
.f-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:16px;}
.f-tile h3{font-size:16px;font-weight:700;margin-bottom:8px;}
.f-tile p{font-size:14px;color:var(--ink-soft);line-height:1.6;margin:0;}
.f-tile-dark{background:var(--ink);border:none;color:#fff;}
.f-tile-dark p{color:#A8A29A;}
.f-tile-rust{background:var(--rust);border:none;color:#fff;}
.f-tile-rust p{color:rgba(255,255,255,.75);}

/* Insight card inside tile */
.insight-item{display:flex;gap:10px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);}
.insight-item:last-child{border-bottom:none;}
.insight-ico{width:28px;height:28px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0;background:rgba(255,255,255,.1);}
.insight-text{font-size:13px;color:#C7CCDB;line-height:1.5;}
.insight-text strong{color:#fff;}

/* health score visual */
.score-ring{position:relative;width:100px;height:100px;margin:0 auto 14px;}
.score-ring svg{transform:rotate(-90deg);}
.score-center{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;}
.score-num{font-family:'Fraunces',serif;font-size:26px;font-weight:600;color:var(--ink);line-height:1;}
.score-label{font-size:10px;color:var(--ink-soft);}

/* ── HOW IT WORKS ── */
.how-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:32px;margin-top:48px;}
.how-step{text-align:center;}
.how-num{width:48px;height:48px;border-radius:50%;background:var(--rust-soft);color:var(--rust);font-family:'Fraunces',serif;font-size:20px;font-weight:600;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;}
.how-step h4{font-size:16px;font-weight:700;margin-bottom:8px;}
.how-step p{font-size:14px;color:var(--ink-soft);line-height:1.6;}
.how-arrow{display:flex;align-items:center;justify-content:center;font-size:22px;color:var(--line);margin-top:18px;}

/* ── TESTIMONIALS ── */
.testimonials{background:var(--paper);border-top:1px solid var(--line);border-bottom:1px solid var(--line);padding:80px 24px;}
.t-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;max-width:1100px;margin:40px auto 0;}
.t-card{background:var(--cream);border-radius:18px;padding:24px;border:1px solid var(--line);}
.t-quote{font-size:15px;line-height:1.6;color:var(--ink);margin-bottom:16px;}
.t-author{display:flex;align-items:center;gap:10px;}
.t-avatar{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:#fff;}
.t-name{font-weight:600;font-size:13px;}
.t-role{font-size:12px;color:var(--ink-soft);}
.stars{color:#B68A35;font-size:12px;margin-bottom:10px;}

/* ── CTA ── */
.cta-section{background:var(--ink);padding:100px 24px;text-align:center;position:relative;overflow:hidden;}
.cta-section::before{
  content:'';position:absolute;width:600px;height:600px;border-radius:50%;
  background:radial-gradient(circle,rgba(197,87,46,.2) 0%,transparent 70%);
  top:-200px;left:50%;transform:translateX(-50%);
}
.cta-section h2{font-family:'Fraunces',serif;font-size:48px;font-weight:600;color:#fff;margin-bottom:14px;position:relative;}
.cta-section p{font-size:17px;color:#A8A29A;margin-bottom:32px;position:relative;}
.cta-chips{display:flex;justify-content:center;gap:12px;flex-wrap:wrap;margin-top:32px;position:relative;}
.cta-chip{display:flex;align-items:center;gap:6px;padding:8px 16px;border-radius:30px;background:rgba(255,255,255,.07);color:#C7CCDB;font-size:13px;}
.cta-chip i{color:var(--rust);}

/* ── FOOTER ── */
footer{background:#0D0C0A;padding:48px 48px 28px;color:#6B6660;}
.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;max-width:1100px;margin:0 auto 40px;}
.footer-brand .mark{width:32px;height:32px;border-radius:10px;background:var(--rust);color:#fff;display:flex;align-items:center;justify-content:center;font-family:'Fraunces',serif;font-size:16px;font-weight:600;margin-bottom:12px;}
.footer-brand p{font-size:13px;line-height:1.7;max-width:240px;}
.footer-col h5{font-size:12px;text-transform:uppercase;letter-spacing:.08em;font-weight:700;color:#A8A29A;margin-bottom:14px;}
.footer-col a{display:block;font-size:13px;color:#6B6660;margin-bottom:8px;transition:color .15s;}
.footer-col a:hover{color:#fff;}
.footer-bottom{border-top:1px solid #1C1B19;padding-top:20px;max-width:1100px;margin:0 auto;display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;font-size:12.5px;}

/* ── ANIMATIONS ── */
@keyframes fadeUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
.reveal{opacity:0;transform:translateY(30px);transition:opacity .7s ease, transform .7s ease;}
.reveal.visible{opacity:1;transform:translateY(0);}

@media(max-width:900px){
  .hero h1{font-size:42px;}
  .nav{padding:14px 20px;}
  .nav-links{display:none;}
  .features-bento > *{grid-column:span 12 !important;}
  .how-grid{grid-template-columns:1fr;}
  .t-grid{grid-template-columns:1fr;}
  .footer-grid{grid-template-columns:1fr 1fr;}
  .stat-item{padding:28px 24px;}
  .preview-body > *{grid-column:span 6 !important;}
}
@media(max-width:600px){
  .hero h1{font-size:34px;}
  .preview-body > *{grid-column:span 12 !important;}
  .footer-grid{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<!-- NAV -->
<nav class="nav" id="mainNav">
  <div class="nav-brand"><div class="mark">F</div> FinSet</div>
  <div class="nav-links">
    <a href="#features">Features</a>
    <a href="#how">How it works</a>
    <a href="#testimonials">Reviews</a>
  </div>
  <div class="nav-cta">
    <a href="login.php"    class="btn btn-line">Login</a>
    <a href="register.php" class="btn btn-rust">Get Started Free</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-badge"><i class="fa-solid fa-sparkles"></i> Smart · Simple · Beautiful</div>
  <h1>Your money,<br>finally <span class="underline accent">understood.</span></h1>
  <p class="hero-sub">Track income, expenses, budgets and savings goals in one clean intelligent dashboard — with insights generated automatically from your data.</p>
  <div class="hero-actions">
    <a href="register.php" class="btn btn-rust btn-lg"><i class="fa-solid fa-arrow-right"></i> Start for Free</a>
    <a href="login.php"    class="btn btn-line btn-lg">Sign In</a>
  </div>

  <!-- Dashboard preview -->
  <div class="hero-preview">
    <div class="preview-frame">
      <div class="preview-topbar">
        <div class="preview-brand"><div class="dot"></div> FinSet</div>
        <div class="preview-nav-dots">
          <span class="active">Dashboard</span>
          <span>Expenses</span>
          <span>Goals</span>
          <span>Reports</span>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
          <div style="width:26px;height:26px;border-radius:50%;background:var(--moss);display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:700;">R</div>
        </div>
      </div>
      <div class="preview-body">
        <!-- Balance card -->
        <div class="pb pb-dark pb-4">
          <div class="mini-label">Net Balance</div>
          <div class="mini-num">₹23,500</div>
          <div class="mini-delta">↑ 8.2% this month</div>
          <div class="mini-bar"><div class="mini-bar-fill" style="width:72%;"></div></div>
        </div>
        <!-- Income -->
        <div class="pb pb-4" style="background:#DCE6DC;">
          <div class="mini-label" style="color:#516B54;">Income</div>
          <div class="mini-num" style="color:#516B54;">₹22,000</div>
          <div class="mini-chart">
            <div class="mini-bar-g" style="height:40%;background:#516B54;opacity:.3;"></div>
            <div class="mini-bar-g" style="height:60%;background:#516B54;opacity:.4;"></div>
            <div class="mini-bar-g" style="height:80%;background:#516B54;opacity:.5;"></div>
            <div class="mini-bar-g" style="height:65%;background:#516B54;opacity:.6;"></div>
            <div class="mini-bar-g" style="height:90%;background:#516B54;opacity:.8;"></div>
            <div class="mini-bar-g" style="height:100%;background:#516B54;"></div>
          </div>
        </div>
        <!-- Expenses -->
        <div class="pb pb-4" style="background:#F3DCCF;">
          <div class="mini-label" style="color:#C5572E;">Expenses</div>
          <div class="mini-num" style="color:#C5572E;">₹16,100</div>
          <div class="mini-chart">
            <div class="mini-bar-g" style="height:55%;background:#C5572E;opacity:.3;"></div>
            <div class="mini-bar-g" style="height:70%;background:#C5572E;opacity:.4;"></div>
            <div class="mini-bar-g" style="height:60%;background:#C5572E;opacity:.5;"></div>
            <div class="mini-bar-g" style="height:80%;background:#C5572E;opacity:.6;"></div>
            <div class="mini-bar-g" style="height:75%;background:#C5572E;opacity:.7;"></div>
            <div class="mini-bar-g" style="height:100%;background:#C5572E;"></div>
          </div>
        </div>
        <!-- Recent activity -->
        <div class="pb pb-5">
          <div class="mini-label">Recent Activity</div>
          <div class="mini-row"><div style="display:flex;align-items:center;"><div class="mini-dot" style="background:#F3DCCF;color:#C5572E;"><i class="fa-solid fa-house" style="font-size:8px;"></i></div>House Rent</div><span style="color:#B43F3F;font-weight:700;font-size:11px;">−₹10,000</span></div>
          <div class="mini-row"><div style="display:flex;align-items:center;"><div class="mini-dot" style="background:#F2E6CB;color:#B68A35;"><i class="fa-solid fa-cart-shopping" style="font-size:8px;"></i></div>Groceries</div><span style="color:#B43F3F;font-weight:700;font-size:11px;">−₹3,000</span></div>
          <div class="mini-row"><div style="display:flex;align-items:center;"><div class="mini-dot" style="background:#DCE6DC;color:#516B54;"><i class="fa-solid fa-sack-dollar" style="font-size:8px;"></i></div>Salary</div><span style="color:#516B54;font-weight:700;font-size:11px;">+₹22,000</span></div>
        </div>
        <!-- Budget -->
        <div class="pb pb-7" style="display:flex;gap:14px;align-items:center;">
          <div style="flex:1;">
            <div class="mini-label">Budget Progress</div>
            <div style="font-family:'Fraunces',serif;font-size:13px;font-weight:600;margin:4px 0 8px;">89% used — ₹1,900 left</div>
            <div style="height:7px;background:var(--line);border-radius:4px;overflow:hidden;">
              <div style="height:100%;width:89%;background:linear-gradient(90deg,#C5572E,#B68A35);border-radius:4px;"></div>
            </div>
            <div style="font-size:9px;color:var(--ink-soft);margin-top:5px;">17 days remaining · Limit ₹112/day</div>
          </div>
          <div style="text-align:center;">
            <div class="mini-ring">
              <div class="mini-ring-inner" style="background:#F3DCCF;font-size:10px;font-weight:700;color:#C5572E;">73</div>
            </div>
            <div style="font-size:9px;color:var(--ink-soft);margin-top:4px;">Health Score</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MARQUEE -->
<div class="marquee-wrap">
  <div class="marquee-track">
    <span class="marquee-item"><i class="fa-solid fa-chart-line"></i> Smart Dashboard</span>
    <span class="marquee-item"><i class="fa-solid fa-lightbulb"></i> AI Insights</span>
    <span class="marquee-item"><i class="fa-solid fa-piggy-bank"></i> Savings Goals</span>
    <span class="marquee-item"><i class="fa-solid fa-repeat"></i> Recurring Automation</span>
    <span class="marquee-item"><i class="fa-solid fa-shield-halved"></i> CSRF Protected</span>
    <span class="marquee-item"><i class="fa-solid fa-file-csv"></i> CSV Export</span>
    <span class="marquee-item"><i class="fa-solid fa-file-pdf"></i> PDF Reports</span>
    <span class="marquee-item"><i class="fa-solid fa-heart-pulse"></i> Financial Health Score</span>
    <span class="marquee-item"><i class="fa-solid fa-wallet"></i> Budget Forecasting</span>
    <span class="marquee-item"><i class="fa-solid fa-bell"></i> Smart Alerts</span>
    <!-- duplicate for seamless loop -->
    <span class="marquee-item"><i class="fa-solid fa-chart-line"></i> Smart Dashboard</span>
    <span class="marquee-item"><i class="fa-solid fa-lightbulb"></i> AI Insights</span>
    <span class="marquee-item"><i class="fa-solid fa-piggy-bank"></i> Savings Goals</span>
    <span class="marquee-item"><i class="fa-solid fa-repeat"></i> Recurring Automation</span>
    <span class="marquee-item"><i class="fa-solid fa-shield-halved"></i> CSRF Protected</span>
    <span class="marquee-item"><i class="fa-solid fa-file-csv"></i> CSV Export</span>
    <span class="marquee-item"><i class="fa-solid fa-file-pdf"></i> PDF Reports</span>
    <span class="marquee-item"><i class="fa-solid fa-heart-pulse"></i> Financial Health Score</span>
    <span class="marquee-item"><i class="fa-solid fa-wallet"></i> Budget Forecasting</span>
    <span class="marquee-item"><i class="fa-solid fa-bell"></i> Smart Alerts</span>
  </div>
</div>

<!-- STATS -->
<div class="stats-strip">
  <div class="stat-item"><div class="stat-num">8+</div><div class="stat-label">Core Modules</div></div>
  <div class="stat-item"><div class="stat-num">5</div><div class="stat-label">Smart Insights per login</div></div>
  <div class="stat-item"><div class="stat-num">100%</div><div class="stat-label">SQL Injection Proof</div></div>
  <div class="stat-item"><div class="stat-num">0</div><div class="stat-label">Hidden costs</div></div>
</div>

<!-- FEATURES -->
<div id="features">
<div class="section reveal">
  <div class="section-eye">Features</div>
  <div class="section-title">Everything your wallet needs.</div>
  <p class="section-sub">Built thoughtfully — every feature has a clear purpose, not just a checkbox.</p>

  <div class="features-bento">

    <!-- Smart Insights - big dark tile -->
    <div class="f-tile f-tile-dark f-8">
      <div class="f-icon" style="background:rgba(255,255,255,.1);color:#E8A87C;"><i class="fa-solid fa-lightbulb"></i></div>
      <h3 style="font-size:20px;margin-bottom:6px;">Smart Insights Engine</h3>
      <p style="margin-bottom:18px;">Auto-generated observations computed fresh from your actual data every time you log in.</p>
      <div>
        <div class="insight-item"><div class="insight-ico" style="background:rgba(197,87,46,.3);"><i class="fa-solid fa-arrow-trend-up" style="color:#F3DCCF;font-size:10px;"></i></div><div class="insight-text">You spent <strong>23% more on Food</strong> this month than last.</div></div>
        <div class="insight-item"><div class="insight-ico" style="background:rgba(81,107,84,.3);"><i class="fa-solid fa-piggy-bank" style="color:#DCE6DC;font-size:10px;"></i></div><div class="insight-text">You're saving <strong>27% of your income</strong> — above the 20% benchmark!</div></div>
        <div class="insight-item"><div class="insight-ico" style="background:rgba(182,138,53,.3);"><i class="fa-solid fa-bullseye" style="color:#F2E6CB;font-size:10px;"></i></div><div class="insight-text">You're <strong>80% towards your Laptop goal.</strong> Almost there!</div></div>
        <div class="insight-item"><div class="insight-ico" style="background:rgba(197,87,46,.3);"><i class="fa-solid fa-triangle-exclamation" style="color:#F3DCCF;font-size:10px;"></i></div><div class="insight-text">You've used <strong>89% of your monthly budget.</strong> Tread carefully.</div></div>
      </div>
    </div>

    <!-- Health score -->
    <div class="f-tile f-4">
      <div class="f-icon tint-gold"><i class="fa-solid fa-heart-pulse"></i></div>
      <h3>Financial Health Score</h3>
      <p>A weighted 0–100 score from savings rate, budget adherence, goal progress and income diversity.</p>
      <div style="margin-top:14px;text-align:center;">
        <div class="score-ring">
          <svg width="100" height="100" viewBox="0 0 100 100">
            <circle cx="50" cy="50" r="40" fill="none" stroke="#EAE3D9" stroke-width="8"/>
            <circle cx="50" cy="50" r="40" fill="none" stroke="#B68A35" stroke-width="8" stroke-dasharray="251" stroke-dashoffset="65" stroke-linecap="round"/>
          </svg>
          <div class="score-center"><div class="score-num">74</div><div class="score-label">/ 100</div></div>
        </div>
        <div class="badge" style="background:#F2E6CB;color:#B68A35;font-size:12px;display:inline-flex;">Good</div>
      </div>
    </div>

    <!-- Budget forecasting -->
    <div class="f-tile f-tile-rust f-4">
      <div class="f-icon" style="background:rgba(255,255,255,.2);color:#fff;"><i class="fa-solid fa-wallet"></i></div>
      <h3>Budget Forecasting</h3>
      <p>See your projected month-end spend based on your daily average. Know before you overshoot.</p>
      <div style="margin-top:16px;background:rgba(255,255,255,.15);border-radius:12px;padding:12px;">
        <div style="font-size:11px;color:rgba(255,255,255,.7);margin-bottom:4px;">Month-end Forecast</div>
        <div style="font-family:'Fraunces',serif;font-size:22px;font-weight:600;">₹19,200</div>
        <div style="font-size:11px;color:rgba(255,255,255,.7);margin-top:3px;">Daily limit: ₹112 · 17 days left</div>
      </div>
    </div>

    <!-- Recurring -->
    <div class="f-tile f-4">
      <div class="f-icon" style="background:#DCE6DC;color:#516B54;"><i class="fa-solid fa-repeat"></i></div>
      <h3>Recurring Automation</h3>
      <p>Set up salary, rent, EMIs once. They appear automatically in your income and expense ledger.</p>
    </div>

    <!-- Goals -->
    <div class="f-tile f-4">
      <div class="f-icon" style="background:#F2E6CB;color:#B68A35;"><i class="fa-solid fa-bullseye"></i></div>
      <h3>Savings Goals</h3>
      <p>Set a target and deadline. FinSet calculates exactly how much to save each month to get there.</p>
    </div>

    <!-- CSV + PDF -->
    <div class="f-tile f-4">
      <div class="f-icon" style="background:#F3DCCF;color:#C5572E;"><i class="fa-solid fa-file-export"></i></div>
      <h3>Export Anywhere</h3>
      <p>Download your filtered expense list as CSV or generate a full financial report PDF in one click.</p>
    </div>

    <!-- Security -->
    <div class="f-tile f-6">
      <div class="f-icon" style="background:var(--ink);color:#fff;"><i class="fa-solid fa-shield-halved"></i></div>
      <h3>Properly Secured</h3>
      <p>PDO prepared statements everywhere (no SQL injection), CSRF tokens on every form, <code>htmlspecialchars()</code> on all output, bcrypt password hashing, and hardened session cookies.</p>
    </div>

    

  </div>
</div>
</div>

<!-- HOW IT WORKS -->
<div id="how" style="background:var(--paper);border-top:1px solid var(--line);padding:100px 24px;">
<div style="max-width:900px;margin:0 auto;" class="reveal">
  <div class="section-eye" style="text-align:center;">How it works</div>
  <div class="section-title" style="text-align:center;margin:0 auto 0;max-width:500px;">Up and running in three steps.</div>
  <div class="how-grid">
    <div class="how-step">
      <div class="how-num">1</div>
      <h4>Create your account</h4>
      <p>Sign up free in under a minute. Your data lives in your own database — no third party ever sees it.</p>
    </div>
    <div class="how-step">
      <div class="how-num">2</div>
      <h4>Add your transactions</h4>
      <p>Log income and expenses manually, or set up recurring rules and let FinSet handle them automatically.</p>
    </div>
    <div class="how-step">
      <div class="how-num">3</div>
      <h4>Get insights instantly</h4>
      <p>Your dashboard computes a health score, spending trends, budget status and personalised insights in real time.</p>
    </div>
  </div>
</div>
</div>

<!-- TESTIMONIALS -->
<div id="testimonials" class="testimonials">
  <div style="max-width:1100px;margin:0 auto;text-align:center;" class="reveal">
    <div class="section-eye">Testimonials</div>
    <div class="section-title" style="margin:8px auto 0;max-width:500px;">People who switched to FinSet</div>
    <div class="t-grid">
      <div class="t-card">
        <div class="stars">★★★★★</div>
        <div class="t-quote">"Finally a finance tracker that doesn't feel like a spreadsheet. The insights actually made me change my spending habits."</div>
        <div class="t-author"><div class="t-avatar" style="background:#516B54;">A</div><div><div class="t-name">Arjun Mehta</div><div class="t-role">Software Engineer, Pune</div></div></div>
      </div>
      <div class="t-card">
        <div class="stars">★★★★★</div>
        <div class="t-quote">"The savings goal feature with monthly contribution suggestions is exactly what I needed. Hit my laptop goal in 4 months."</div>
        <div class="t-author"><div class="t-avatar" style="background:#C5572E;">P</div><div><div class="t-name">Priya Shah</div><div class="t-role">Freelance Designer, Mumbai</div></div></div>
      </div>
      <div class="t-card">
        <div class="stars">★★★★★</div>
        <div class="t-quote">"I set up recurring transactions for rent and salary once. Now my dashboard is always accurate without me doing anything."</div>
        <div class="t-author"><div class="t-avatar" style="background:#B68A35;">R</div><div><div class="t-name">Rohit Joshi</div><div class="t-role">Product Manager, Bangalore</div></div></div>
      </div>
    </div>
  </div>
</div>

<!-- CTA -->
<section class="cta-section reveal">
  <h2>Start managing smarter.</h2>
  <p>Free to use. No credit card. Just clarity.</p>
  <a href="register.php" class="btn btn-rust btn-lg"><i class="fa-solid fa-arrow-right"></i> Create Free Account</a>
  <div class="cta-chips">
    <div class="cta-chip"><i class="fa-solid fa-check"></i> Free forever</div>
    <div class="cta-chip"><i class="fa-solid fa-check"></i> Self-hosted on your server</div>
    <div class="cta-chip"><i class="fa-solid fa-check"></i> No data shared with anyone</div>
    <div class="cta-chip"><i class="fa-solid fa-check"></i> Open source friendly</div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="mark">F</div>
      <div style="font-weight:700;font-size:17px;color:#fff;margin-bottom:10px;">FinSet</div>
      <p>A clean, intelligent personal finance system built with PHP & MySQL. Track income, expenses, goals and more.</p>
    </div>
    <div class="footer-col">
      <h5>App</h5>
      <a href="login.php">Dashboard</a>
      <a href="login.php">Expenses</a>
      <a href="login.php">Income</a>
      <a href="login.php">Reports</a>
    </div>
    <div class="footer-col">
      <h5>Features</h5>
      <a href="#">Smart Insights</a>
      <a href="#">Budget Forecasting</a>
      <a href="#">Savings Goals</a>
      <a href="#">Recurring Rules</a>
    </div>
    <div class="footer-col">
      <h5>Account</h5>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
      <a href="admin/login.php">Admin Panel</a>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© <?= date('Y') ?> FinSet. All rights reserved.</span>
    <span>Built with PHP · MySQL · Chart.js · Love</span>
  </div>
</footer>

<script>
// Nav scroll effect
window.addEventListener('scroll', () => {
  document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 40);
});

// Scroll reveal
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>

</body>
</html>
