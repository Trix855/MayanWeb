<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Productos — Mayan Fitness Center</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700;900&family=Rajdhani:wght@300;400;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
<style>
:root{--cyan:#00e5ff;--cyan-dim:#00b8cc;--cyan-glow:rgba(0,229,255,.28);--dark:#04090f;--dark2:#070f1a;--card:rgba(7,15,26,.9);--text:#c0dff0;--border:rgba(0,229,255,.18)}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}html{scroll-behavior:smooth}
body{font-family:'Rajdhani',sans-serif;background-color:var(--dark);color:var(--text);overflow-x:hidden;cursor:crosshair;position:relative}
body::before{content:'';position:fixed;inset:0;z-index:0;background:url('../assets/img/Servicios/Servicios2/productos.jpeg') center/cover no-repeat fixed;filter:blur(8px) brightness(0.25) saturate(0.4);transform:scale(1.05)}
body::after{content:'';position:fixed;inset:0;z-index:0;background:repeating-linear-gradient(0deg,transparent,transparent 3px,rgba(0,229,255,.012) 3px,rgba(0,229,255,.012) 4px),linear-gradient(135deg,rgba(4,9,15,.55) 0%,rgba(0,30,50,.45) 50%,rgba(4,9,15,.6) 100%);pointer-events:none}
::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:var(--dark)}::-webkit-scrollbar-thumb{background:rgba(0,229,255,.3);border-radius:2px}
.scanline{position:fixed;inset:0 0 auto 0;height:2px;background:linear-gradient(90deg,transparent,var(--cyan),transparent);animation:scan 10s linear infinite;pointer-events:none;z-index:9999;opacity:.25}
@keyframes scan{0%{top:-2px}100%{top:100vh}}
#particles{position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden}
.pt{position:absolute;border-radius:50%;background:var(--cyan);opacity:0;animation:ptFloat linear infinite}
@keyframes ptFloat{0%{transform:translateY(100vh) scale(0);opacity:0}8%{opacity:.5}92%{opacity:.2}100%{transform:translateY(-5vh) scale(2);opacity:0}}

/* NAV */
nav{position:fixed;top:0;left:0;right:0;z-index:1000;display:flex;align-items:center;justify-content:space-between;padding:1rem 2.5rem;background:rgba(4,9,15,.92);backdrop-filter:blur(14px);border-bottom:1px solid var(--border);transition:padding .3s}
nav.scrolled{padding:.65rem 2.5rem;border-bottom-color:var(--cyan-dim);box-shadow:0 4px 40px rgba(0,229,255,.08)}
.logo{display:flex;align-items:center;gap:.7rem;text-decoration:none}
.logo-box{width:44px;height:44px;display:grid;place-items:center}
.logo-box img{width:44px;height:44px;object-fit:contain;filter:drop-shadow(0 0 8px var(--cyan))}
.logo-text{font-family:'Orbitron',sans-serif;font-size:1.05rem;font-weight:900;color:var(--cyan);letter-spacing:4px;text-shadow:0 0 20px var(--cyan-glow);line-height:1.1}
.logo-sub{font-family:'Share Tech Mono',monospace;font-size:.55rem;letter-spacing:3px;color:rgba(0,229,255,.5);display:block;margin-top:1px}
.nav-links{display:flex;gap:2rem;list-style:none}
.nav-links a{font-family:'Orbitron',sans-serif;font-size:.65rem;letter-spacing:2.5px;text-transform:uppercase;color:rgba(200,230,255,.65);text-decoration:none;position:relative;transition:color .25s}
.nav-links a::after{content:'';position:absolute;bottom:-3px;left:0;width:0;height:1px;background:var(--cyan);transition:width .3s}
.nav-links a:hover,.nav-links a.active{color:var(--cyan)}.nav-links a:hover::after,.nav-links a.active::after{width:100%}
.btn-back-nav{background:transparent;border:1px solid var(--cyan);color:var(--cyan);padding:.5rem 1.3rem;font-family:'Orbitron',sans-serif;font-size:.6rem;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:all .3s;text-decoration:none;display:inline-flex;align-items:center}
.btn-back-nav:hover{background:var(--cyan);color:var(--dark);box-shadow:0 0 24px var(--cyan-glow)}
.hamburger{display:none;flex-direction:column;gap:5px;background:none;border:none;cursor:pointer;padding:3px}
.hamburger span{width:24px;height:1.5px;background:var(--cyan);display:block;transition:all .3s}
.hamburger.open span:nth-child(1){transform:rotate(45deg) translate(4.5px,4.5px)}.hamburger.open span:nth-child(2){opacity:0}.hamburger.open span:nth-child(3){transform:rotate(-45deg) translate(4.5px,-4.5px)}
.mob-menu{display:none;position:fixed;top:70px;left:0;right:0;background:rgba(4,9,15,.97);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);z-index:999;padding:1.5rem 2rem;flex-direction:column;gap:1.2rem}
.mob-menu.open{display:flex}
.mob-menu a{font-family:'Orbitron',sans-serif;font-size:.75rem;letter-spacing:2px;color:rgba(200,230,255,.7);text-decoration:none;padding:.5rem 0;border-bottom:1px solid var(--border);transition:color .2s}
.mob-menu a:hover{color:var(--cyan)}

/* HERO */
.srv-hero{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:7rem 2.5rem 4rem;position:relative;z-index:1;flex-direction:column;text-align:center}
.srv-code{font-family:'Share Tech Mono',monospace;font-size:.7rem;letter-spacing:4px;color:rgba(0,229,255,.5);text-transform:uppercase;margin-bottom:1rem;display:block}
.srv-title{font-family:'Orbitron',sans-serif;font-size:clamp(2.2rem,5vw,4.5rem);font-weight:900;color:var(--cyan);text-shadow:0 0 60px rgba(0,229,255,.3);margin-bottom:1.5rem;line-height:1}
.srv-line{width:80px;height:1.5px;background:var(--cyan);margin:0 auto 1.5rem;box-shadow:0 0 10px var(--cyan)}
.srv-desc{font-size:1.1rem;line-height:1.8;color:rgba(200,230,255,.65);max-width:650px;font-weight:300}

/* IMAGEN ESTATICA */
.img-section{padding:0 2.5rem 4rem;position:relative;z-index:1}
.img-wrap{max-width:900px;margin:0 auto;border:1px solid var(--border);overflow:hidden;position:relative}
.img-wrap::before{content:'';position:absolute;top:0;left:0;right:0;height:1.5px;background:linear-gradient(90deg,transparent,var(--cyan),transparent);z-index:1}
.srv-img{width:100%;height:520px;object-fit:cover;filter:brightness(.85);display:block;transition:transform .6s ease}
.img-wrap:hover .srv-img{transform:scale(1.03)}

/* PRODUCTOS GRID */
.products-section{padding:2rem 2.5rem 6rem;position:relative;z-index:1}
.section-title{font-family:'Orbitron',sans-serif;font-size:1rem;color:var(--cyan);letter-spacing:3px;text-align:center;margin-bottom:2.5rem;padding-bottom:.8rem;border-bottom:1px solid var(--border);max-width:1100px;margin-left:auto;margin-right:auto}
.products-grid{max-width:1100px;margin:0 auto;display:grid;grid-template-columns:repeat(3,1fr);gap:1.8rem}

.prod-card{background:var(--card);border:1px solid var(--border);padding:1.8rem 1.5rem;position:relative;transition:border-color .3s,transform .3s;text-align:center}
.prod-card::before{content:'';position:absolute;top:0;left:0;right:0;height:1.5px;background:linear-gradient(90deg,transparent,var(--cyan),transparent)}
.prod-card:hover{border-color:var(--cyan);transform:translateY(-4px)}
.prod-icon{font-size:2rem;margin-bottom:1rem;display:block}
.prod-name{font-family:'Orbitron',sans-serif;font-size:.8rem;color:var(--cyan);letter-spacing:2px;margin-bottom:.8rem}
.prod-desc{font-size:.88rem;line-height:1.7;color:rgba(200,230,255,.6);font-weight:300}
.prod-tag{display:inline-block;margin-top:.8rem;background:rgba(0,229,255,.08);border:1px solid rgba(0,229,255,.25);padding:.25rem .8rem;font-family:'Share Tech Mono',monospace;font-size:.62rem;color:rgba(0,229,255,.7);letter-spacing:1.5px}

/* NOTA FRIA */
.fridge-card{max-width:1100px;margin:0 auto 2rem;background:var(--card);border:1px solid var(--border);padding:2rem;position:relative;display:flex;align-items:center;gap:1.5rem}
.fridge-card::before{content:'';position:absolute;top:0;left:0;right:0;height:1.5px;background:linear-gradient(90deg,transparent,var(--cyan),transparent)}
.fridge-icon{font-size:2.5rem;flex-shrink:0}
.fridge-text h3{font-family:'Orbitron',sans-serif;font-size:.85rem;color:var(--cyan);letter-spacing:2px;margin-bottom:.5rem}
.fridge-text p{font-size:.9rem;line-height:1.7;color:rgba(200,230,255,.65)}

.back-section{padding:0 2.5rem 4rem;position:relative;z-index:1;text-align:center}
.btn-volver{background:transparent;border:1px solid var(--cyan);color:var(--cyan);padding:.85rem 2.5rem;font-family:'Orbitron',sans-serif;font-size:.7rem;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:all .3s;text-decoration:none;display:inline-block}
.btn-volver:hover{background:var(--cyan);color:var(--dark);box-shadow:0 0 25px var(--cyan-glow)}

.reveal{opacity:0;transform:translateY(28px);transition:opacity .7s ease,transform .7s ease}.reveal.visible{opacity:1;transform:translateY(0)}

footer{background:rgba(0,0,0,.7);border-top:1px solid rgba(0,229,255,.1);padding:2rem;text-align:center;position:relative;z-index:1}
.footer-logo{font-family:'Orbitron',sans-serif;font-size:.95rem;color:var(--cyan);letter-spacing:5px;margin-bottom:.4rem}
.footer-copy{font-family:'Share Tech Mono',monospace;font-size:.65rem;color:rgba(200,230,255,.25);letter-spacing:1px}

@media(max-width:768px){
  nav{padding:1rem 1.2rem}.nav-links,.btn-back-nav{display:none}.hamburger{display:flex}
  .products-grid{grid-template-columns:1fr 1fr}
  .srv-img{height:280px}
  .fridge-card{flex-direction:column;text-align:center}
}
@media(max-width:480px){.products-grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="scanline"></div>
<div id="particles"></div>

<nav id="navbar">
  <a href="../index.php" class="logo">
    <div class="logo-box"><img src="../assets/img/Navbar.jpeg" alt="Mayan"></div>
    <div><div class="logo-text">MAYAN</div><span class="logo-sub">FITNESS CENTER</span></div>
  </a>
  <ul class="nav-links">
    <li><a href="../index.php#inicio">Inicio</a></li>
    <li><a href="../index.php#servicios" class="active">Servicios</a></li>
    <li><a href="../index.php#planes">Planes</a></li>
    <li><a href="../index.php#agenda">Agendar</a></li>
    <li><a href="../index.php#contacto">Contacto</a></li>
  </ul>
  <a href="../index.php#servicios" class="btn-back-nav">&#8592; Regresar</a>
  <button class="hamburger" id="ham" onclick="toggleMenu()"><span></span><span></span><span></span></button>
</nav>
<div class="mob-menu" id="mobMenu">
  <a href="../index.php#inicio" onclick="closeMenu()">Inicio</a>
  <a href="../index.php#servicios" onclick="closeMenu()">Servicios</a>
  <a href="../index.php#planes" onclick="closeMenu()">Planes</a>
  <a href="../index.php#agenda" onclick="closeMenu()">Agendar</a>
  <a href="../index.php#contacto" onclick="closeMenu()">Contacto</a>
</div>

<div class="srv-hero">
  <span class="srv-code">// Mayan Fitness Center — Servicio 07</span>
  <h1 class="srv-title">Productos</h1>
  <div class="srv-line"></div>
  <p class="srv-desc">Suplementos de alta calidad y bebidas frías disponibles en el gimnasio para apoyar tu rendimiento y recuperación cada día.</p>
</div>

<div class="img-section">
  <div class="img-wrap reveal">
    <img src="../assets/img/Servicios/Servicios2/productos.jpeg" alt="Productos Mayan Fitness" class="srv-img">
  </div>
</div>

<div class="products-section">

  <div class="fridge-card reveal">
    <div class="fridge-icon"></div>
    <div class="fridge-text">
      <h3>Bebidas Frías Disponibles</h3>
      <p>Contamos con hielera refrigerada con bebidas isotónicas y energéticas frías listas para consumir antes, durante o después de tu entrenamiento. Disponibles todos los días en recepción.</p>
    </div>
  </div>

  <div class="section-title reveal">Suplementos Disponibles</div>

  <div class="products-grid">

    <div class="prod-card reveal">
      <span class="prod-icon"></span>
      <div class="prod-name">Nitro Tech</div>
      <p class="prod-desc">Proteína de suero de alta calidad de MuscleTech. Ideal para recuperación muscular y ganancia de masa.</p>
      <span class="prod-tag">MuscleTech</span>
    </div>

    <div class="prod-card reveal">
      <span class="prod-icon"></span>
      <div class="prod-name">Creatine Monohydrate</div>
      <p class="prod-desc">Creatina monohidratada pura para aumentar fuerza, potencia y rendimiento en tus entrenamientos de alta intensidad.</p>
      <span class="prod-tag">MuscleTech</span>
    </div>

    <div class="prod-card reveal">
      <span class="prod-icon"></span>
      <div class="prod-name">Cell Tech</div>
      <p class="prod-desc">Fórmula avanzada de creatina con carbohidratos de MuscleTech para máxima carga muscular y recuperación rápida.</p>
      <span class="prod-tag">MuscleTech</span>
    </div>

    <div class="prod-card reveal">
      <span class="prod-icon"></span>
      <div class="prod-name">Multivitamin</div>
      <p class="prod-desc">Complejo multivitamínico completo para cubrir los requerimientos nutricionales diarios de atletas activos.</p>
      <span class="prod-tag">MuscleTech</span>
    </div>

    <div class="prod-card reveal">
      <span class="prod-icon"></span>
      <div class="prod-name">Meta Nutrition Creatine+</div>
      <p class="prod-desc">Suplemento de creatina con fórmula enriquecida de Meta Nutrition. Apoya la fuerza y el volumen muscular.</p>
      <span class="prod-tag">Meta Nutrition</span>
    </div>

    <div class="prod-card reveal">
      <span class="prod-icon"></span>
      <div class="prod-name">Go Meta</div>
      <p class="prod-desc">Línea de suplementos deportivos Go Meta disponibles en diferentes presentaciones para cada objetivo de entrenamiento.</p>
      <span class="prod-tag">Meta Nutrition</span>
    </div>

  </div>
</div>

<div class="back-section">
  <a href="../index.php#servicios" class="btn-volver">&#8592; Ver todos los servicios</a>
</div>

<footer>
  <div class="footer-logo">MAYAN FITNESS CENTER</div>
  <p class="footer-copy">&copy; 2025 Mayan Fitness Center &bull; Todos los derechos reservados &bull; El Tejar, Chimaltenango</p>
</footer>

<script>
const PC=document.getElementById('particles');
for(let i=0;i<40;i++){const p=document.createElement('div');p.className='pt';p.style.cssText=`left:${Math.random()*100}%;width:${1+Math.random()*3}px;height:${1+Math.random()*3}px;animation-duration:${10+Math.random()*18}s;animation-delay:${Math.random()*12}s`;PC.appendChild(p);}
window.addEventListener('scroll',()=>document.getElementById('navbar').classList.toggle('scrolled',scrollY>60));
function toggleMenu(){document.getElementById('ham').classList.toggle('open');document.getElementById('mobMenu').classList.toggle('open');}
function closeMenu(){document.getElementById('ham').classList.remove('open');document.getElementById('mobMenu').classList.remove('open');}
const obs=new IntersectionObserver(entries=>{entries.forEach((e,i)=>{if(e.isIntersecting)setTimeout(()=>e.target.classList.add('visible'),i*80);});},{threshold:.1});
document.querySelectorAll('.reveal').forEach(r=>obs.observe(r));
</script>
</body>
</html>