<?php
// ─── CONEXIÓN A BASE DE DATOS ───────────────────────────────────────────────
$host     = "localhost";
$dbname   = "mayan_fitness";
$usuario  = "root";          
$password = "";              

$conn = null;
$registro_msg  = "";
$registro_tipo = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    
    $registro_msg = "Error de conexión: " . $e->getMessage();
}

// ─── CREAR TABLA SI NO EXISTE ────────────────────────────────────────────────
if ($conn) {
    $conn->exec("CREATE TABLE IF NOT EXISTS usuarios (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        nombre      VARCHAR(150) NOT NULL,
        correo      VARCHAR(150) NOT NULL UNIQUE,
        telefono    VARCHAR(20),
        contrasena  VARCHAR(255) NOT NULL,
        plan        VARCHAR(50),
        fecha_reg   DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // ─── CREAR TABLA CITAS ───────────────────────────────────────────────────
    $conn->exec("CREATE TABLE IF NOT EXISTS citas (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        nombre      VARCHAR(150) NOT NULL,
        correo      VARCHAR(150) NOT NULL,
        telefono    VARCHAR(20),
        plan        VARCHAR(80),
        fecha       DATE NOT NULL,
        hora        VARCHAR(20) NOT NULL,
        metodo_pago VARCHAR(50),
        confirmacion VARCHAR(20),
        objetivo    VARCHAR(100),
        edad        INT,
        estado      VARCHAR(20) DEFAULT 'pendiente',
        fecha_reg   DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
}

// ─── PROCESAR REGISTRO ───────────────────────────────────────────────────────
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"])) {

    if ($_POST["accion"] === "registro" && $conn) {
        $nombre     = trim($_POST["nombre"] ?? "");
        $correo     = trim($_POST["correo"] ?? "");
        $contrasena = $_POST["contrasena"] ?? "";

        if ($nombre && $correo && $contrasena) {
            try {
                $hash = password_hash($contrasena, PASSWORD_DEFAULT);
                $stmt = $conn->prepare(
                    "INSERT INTO usuarios (nombre, correo, contrasena) VALUES (:n, :c, :p)"
                );
                $stmt->execute([":n" => $nombre, ":c" => $correo, ":p" => $hash]);
                $registro_msg  = "Registro exitoso. Bienvenido, $nombre.";
                $registro_tipo = "ok";
            } catch (PDOException $e) {
                $registro_msg  = $e->getCode() == 23000
                    ? "Este correo ya está registrado."
                    : "Error al registrar: " . $e->getMessage();
                $registro_tipo = "error";
            }
        } else {
            $registro_msg  = "Completa todos los campos.";
            $registro_tipo = "error";
        }
    }

    if ($_POST["accion"] === "cita" && $conn) {
        $nombre   = trim($_POST["nombre"] ?? "");
        $correo   = trim($_POST["correo"] ?? "");
        $telefono = trim($_POST["telefono"] ?? "");
        $plan     = trim($_POST["plan"] ?? "");
        $fecha    = trim($_POST["fecha"] ?? "");
        $hora     = trim($_POST["hora"] ?? "");
        $pago     = trim($_POST["metodo_pago"] ?? "");
        $objetivo = trim($_POST["objetivo"] ?? "");
        $edad     = intval($_POST["edad"] ?? 0);
        $confirm  = "MFC-" . strtoupper(substr(md5(uniqid()), 0, 6));

        if ($nombre && $correo && $fecha && $hora) {
            try {
                $stmt = $conn->prepare(
                    "INSERT INTO citas (nombre,correo,telefono,plan,fecha,hora,metodo_pago,confirmacion,objetivo,edad)
                     VALUES (:n,:co,:t,:pl,:f,:h,:mp,:cf,:obj,:e)"
                );
                $stmt->execute([
                    ":n"=>$nombre,":co"=>$correo,":t"=>$telefono,
                    ":pl"=>$plan,":f"=>$fecha,":h"=>$hora,
                    ":mp"=>$pago,":cf"=>$confirm,":obj"=>$objetivo,":e"=>$edad
                ]);
                echo json_encode(["ok"=>true,"confirmacion"=>$confirm]);
            } catch (PDOException $e) {
                echo json_encode(["ok"=>false,"msg"=>$e->getMessage()]);
            }
            exit;
        } else {
            echo json_encode(["ok"=>false,"msg"=>"Datos incompletos."]);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mayan Fitness Center</title>

<!-- Fuentes cibernéticas -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700;900&family=Rajdhani:wght@300;400;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">

<style>
/* ══════════════════════════════════════════════
   VARIABLES & RESET
══════════════════════════════════════════════ */
:root {
  --cyan:       #00e5ff;
  --cyan-dim:   #00b8cc;
  --cyan-glow:  rgba(0,229,255,.28);
  --dark:       #04090f;
  --dark2:      #070f1a;
  --dark3:      #0a1625;
  --card:       rgba(7,15,26,.9);
  --text:       #c0dff0;
  --border:     rgba(0,229,255,.18);
  --border-hot: rgba(0,229,255,.55);
}

*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth;font-size:16px}
body{
  font-family:'Rajdhani',sans-serif;
  background:var(--dark);color:var(--text);
  overflow-x:hidden;
  cursor:crosshair;
}
body {
  font-family:'Rajdhani',sans-serif;
  background-color: var(--dark);
  color:var(--text);
  overflow-x:hidden;
  cursor:crosshair;
  position: relative;
}

body::before {
  content: '';
  position: fixed;
  inset: 0;
  z-index: 0;
  background: 
    url('assets/img/Torre.jpeg') center/cover no-repeat fixed;
  filter: 
    blur(8px) 
    brightness(0.25) 
    saturate(0.4);
  transform: scale(1.05);
}

body::after {
  content: '';
  position: fixed;
  inset: 0;
  z-index: 0;
  background: 
    repeating-linear-gradient(
      0deg,
      transparent,
      transparent 3px,
      rgba(0, 229, 255, 0.012) 3px,
      rgba(0, 229, 255, 0.012) 4px
    ),
    linear-gradient(
      135deg,
      rgba(4, 9, 15, 0.55) 0%,
      rgba(0, 30, 50, 0.45) 50%,
      rgba(4, 9, 15, 0.6) 100%
    );
  backdrop-filter: blur(2px);
  pointer-events: none;
}

/* ── Scrollbar ── */
::-webkit-scrollbar{width:5px}
::-webkit-scrollbar-track{background:var(--dark)}
::-webkit-scrollbar-thumb{background:rgba(0,229,255,.3);border-radius:2px}
::-webkit-scrollbar-thumb:hover{background:var(--cyan)}

/* ══════════════════════════════════════════════
   PARTÍCULAS
══════════════════════════════════════════════ */
#particles{
  position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden;
}
.pt{
  position:absolute;border-radius:50%;
  background:var(--cyan);opacity:0;
  animation:ptFloat linear infinite;
}
@keyframes ptFloat{
  0%  {transform:translateY(100vh) scale(0);opacity:0}
  8%  {opacity:.5}
  92% {opacity:.2}
  100%{transform:translateY(-5vh) scale(2);opacity:0}
}

/* ── Scan line ── */
body::after{
  content:'';position:fixed;inset:0 0 auto 0;
  height:2px;
  background:linear-gradient(90deg,transparent,var(--cyan),transparent);
  animation:scan 10s linear infinite;
  pointer-events:none;z-index:9999;opacity:.25;
}
@keyframes scan{0%{top:-2px}100%{top:100vh}}

/* ══════════════════════════════════════════════
   NAVBAR
══════════════════════════════════════════════ */
nav{
  position:fixed;top:0;left:0;right:0;z-index:1000;
  display:flex;align-items:center;justify-content:space-between;
  padding:1rem 2.5rem;
  background:rgba(4,9,15,.92);
  backdrop-filter:blur(14px);
  border-bottom:1px solid var(--border);
  transition:padding .3s,border-color .3s,box-shadow .3s;
}
nav.scrolled{
  padding:.65rem 2.5rem;
  border-bottom-color:var(--cyan-dim);
  box-shadow:0 4px 40px rgba(0,229,255,.08);
}
.logo{
  display:flex;align-items:center;gap:.7rem;
  text-decoration:none;
}
.logo-box{
  width:44px;height:44px;
  display:grid;place-items:center;
  transition:opacity .3s;
}
.logo-box img{
  width:44px;height:44px;
  object-fit:contain;
  filter:drop-shadow(0 0 8px var(--cyan));
}
.logo-box span{/* fallback text */
  font-family:'Orbitron',sans-serif;font-size:.9rem;font-weight:900;
  color:var(--cyan);
}
.logo-text{
  font-family:'Orbitron',sans-serif;font-size:1.05rem;font-weight:900;
  color:var(--cyan);letter-spacing:4px;
  text-shadow:0 0 20px var(--cyan-glow);
  line-height:1.1;
}
.logo-sub{
  font-family:'Share Tech Mono',monospace;
  font-size:.55rem;letter-spacing:3px;color:rgba(0,229,255,.5);
  display:block;margin-top:1px;
}
.nav-links{display:flex;gap:2rem;list-style:none}
.nav-links a{
  font-family:'Orbitron',sans-serif;font-size:.65rem;
  letter-spacing:2.5px;text-transform:uppercase;
  color:rgba(200,230,255,.65);text-decoration:none;
  position:relative;transition:color .25s;
}
.nav-links a::after{
  content:'';position:absolute;bottom:-3px;left:0;
  width:0;height:1px;background:var(--cyan);
  box-shadow:0 0 6px var(--cyan);transition:width .3s;
}
.nav-links a:hover,.nav-links a.active{color:var(--cyan)}
.nav-links a:hover::after,.nav-links a.active::after{width:100%}
.nav-cta{
  background:transparent;border:1px solid var(--cyan);
  color:var(--cyan);padding:.5rem 1.3rem;
  font-family:'Orbitron',sans-serif;font-size:.6rem;
  letter-spacing:2px;text-transform:uppercase;
  cursor:pointer;transition:all .3s;
}
.nav-cta:hover{
  background:var(--cyan);color:var(--dark);
  box-shadow:0 0 24px var(--cyan-glow);
}
.hamburger{
  display:none;flex-direction:column;gap:5px;
  background:none;border:none;cursor:pointer;padding:3px;
}
.hamburger span{
  width:24px;height:1.5px;background:var(--cyan);
  display:block;transition:all .3s;
}
.hamburger.open span:nth-child(1){transform:rotate(45deg) translate(4.5px,4.5px)}
.hamburger.open span:nth-child(2){opacity:0}
.hamburger.open span:nth-child(3){transform:rotate(-45deg) translate(4.5px,-4.5px)}
.mob-menu{
  display:none;position:fixed;top:70px;left:0;right:0;
  background:rgba(4,9,15,.97);backdrop-filter:blur(20px);
  border-bottom:1px solid var(--border);
  z-index:999;padding:1.5rem 2rem;
  flex-direction:column;gap:1.2rem;
}
.mob-menu.open{display:flex}
.mob-menu a{
  font-family:'Orbitron',sans-serif;font-size:.75rem;
  letter-spacing:2px;color:rgba(200,230,255,.7);
  text-decoration:none;padding:.5rem 0;
  border-bottom:1px solid var(--border);transition:color .2s;
}
.mob-menu a:hover{color:var(--cyan)}

/* ══════════════════════════════════════════════
   HERO
══════════════════════════════════════════════ */
#inicio{
  min-height:100vh;
  display:grid;grid-template-columns:1fr 1fr;
  align-items:center;
  padding:6rem 2.5rem 3rem;
  gap:3rem;
  position:relative;z-index:1;
  background:
    radial-gradient(ellipse 60% 80% at 70% 50%, rgba(0,100,130,.14) 0%, transparent 70%),
    radial-gradient(ellipse 40% 50% at 15% 75%, rgba(0,60,90,.18) 0%, transparent 60%);
}


.hero-visual{position:relative;display:flex;justify-content:center;align-items:center}
.hero-img-frame{
  width:500px;height:500px;
  position:relative;
  border:1px solid rgba(0,229,255,.3);
  display:grid;place-items:center;
  overflow:hidden;
  background:rgba(0,229,255,.03);
}
.hero-img{
  width:100%;
  height:100%;
  object-fit:contain;
  object-position:center;
  display:block;
  filter:drop-shadow(0 0 20px var(--cyan));
  animation:heroFloat 5s ease-in-out infinite;
}
/* Esquinas decorativas */
.hero-img-frame::before,.hero-img-frame::after{
  content:'';position:absolute;
  width:22px;height:22px;
  border-color:var(--cyan);border-style:solid;
  animation:cornerPulse 3s ease-in-out infinite;
}
.hero-img-frame::before{top:0;left:0;border-width:2px 0 0 2px}
.hero-img-frame::after{bottom:0;right:0;border-width:0 2px 2px 0;animation-delay:1.5s}
@keyframes cornerPulse{
  0%,100%{opacity:.4;box-shadow:none}
  50%{opacity:1;box-shadow:0 0 10px var(--cyan)}
}

/
.hero-img{
  width:100%;height:100%;
  object-fit:cover;
  display:block;
  filter:brightness(.9) contrast(1.1);
  animation:heroFloat 5s ease-in-out infinite;
  transition:filter .4s;
}
.hero-img:hover{filter:brightness(1.1) contrast(1.1) drop-shadow(0 0 20px var(--cyan))}
@keyframes heroFloat{
  0%,100%{transform:translateY(0) scale(1)}
  50%{transform:translateY(-10px) scale(1.01)}
}
/* Overlay de escaneo sobre imagen */
.hero-img-frame .scan-overlay{
  position:absolute;inset:0;
  background:repeating-linear-gradient(
    0deg,
    transparent,
    transparent 3px,
    rgba(0,229,255,.015) 3px,
    rgba(0,229,255,.015) 4px
  );
  pointer-events:none;
}
/* Línea de escaneo interior */
.hero-img-frame .inner-scan{
  position:absolute;left:0;right:0;height:2px;
  background:linear-gradient(90deg,transparent,rgba(0,229,255,.5),transparent);
  animation:innerScan 4s linear infinite;
  pointer-events:none;
}
@keyframes innerScan{0%{top:0}100%{top:100%}}

/* Decoraciones laterales del frame */
.frame-side{
  position:absolute;
  font-family:'Share Tech Mono',monospace;
  font-size:.55rem;letter-spacing:2px;
  color:rgba(0,229,255,.4);writing-mode:vertical-lr;
  pointer-events:none;
}
.frame-side.left{left:-22px;top:50%;transform:translateY(-50%)}
.frame-side.right{right:-22px;top:50%;transform:translateY(-50%) rotate(180deg)}

/* ── Texto hero ── */
.hero-text{}
.hero-label{
  font-family:'Share Tech Mono',monospace;
  font-size:.7rem;letter-spacing:4px;
  color:rgba(0,229,255,.5);text-transform:uppercase;
  margin-bottom:1rem;display:block;
}
.hero-tagline{
  font-family:'Orbitron',sans-serif;
  font-size:clamp(2.2rem,4.5vw,4rem);
  font-weight:900;line-height:1.05;
  color:var(--cyan);
  text-shadow:0 0 50px rgba(0,229,255,.25),0 0 100px rgba(0,229,255,.08);
  margin-bottom:1.5rem;
}
/* Efecto glitch en título */
.glitch{position:relative;display:inline-block}
.glitch::before,.glitch::after{
  content:attr(data-text);
  position:absolute;top:0;left:0;width:100%;
}
.glitch::before{
  color:#ff0055;animation:g1 6s infinite;
  clip-path:polygon(0 0,100% 0,100% 33%,0 33%);
}
.glitch::after{
  color:#00ff99;animation:g2 6s infinite;
  clip-path:polygon(0 67%,100% 67%,100% 100%,0 100%);
}
@keyframes g1{0%,88%,100%{transform:translateX(0);opacity:0}90%{transform:translateX(-4px);opacity:.7}93%{transform:translateX(3px);opacity:.4}95%{transform:translateX(0);opacity:0}}
@keyframes g2{0%,85%,100%{transform:translateX(0);opacity:0}87%{transform:translateX(4px);opacity:.6}91%{transform:translateX(-3px);opacity:.3}94%{transform:translateX(0);opacity:0}}

.hero-desc{
  font-size:1rem;line-height:1.75;
  color:rgba(200,230,255,.65);
  max-width:440px;margin-bottom:2rem;
  font-weight:300;
}
.hero-stats{display:flex;gap:2.5rem;margin-bottom:2.5rem;flex-wrap:wrap}
.stat{}
.stat-num{
  font-family:'Orbitron',sans-serif;font-size:2rem;font-weight:700;
  color:var(--cyan);text-shadow:0 0 25px var(--cyan-glow);display:block;
}
.stat-lbl{
  font-family:'Share Tech Mono',monospace;
  font-size:.6rem;letter-spacing:2px;
  color:rgba(200,230,255,.35);text-transform:uppercase;
}
.hero-btns{display:flex;gap:1rem;flex-wrap:wrap}
.btn-primary{
  background:var(--cyan);color:var(--dark);
  border:none;padding:.85rem 2rem;
  font-family:'Orbitron',sans-serif;font-size:.68rem;
  font-weight:700;letter-spacing:2px;text-transform:uppercase;
  cursor:pointer;transition:all .3s;
  clip-path:polygon(8px 0,100% 0,calc(100% - 8px) 100%,0 100%);
}
.btn-primary:hover{
  transform:translateY(-3px);
  box-shadow:0 12px 35px rgba(0,229,255,.35);
}
.btn-outline{
  background:transparent;color:var(--cyan);
  border:1px solid var(--cyan);
  padding:.85rem 2rem;
  font-family:'Orbitron',sans-serif;font-size:.68rem;
  letter-spacing:2px;text-transform:uppercase;
  cursor:pointer;transition:all .3s;
  text-decoration:none;display:inline-flex;align-items:center;
}
.btn-outline:hover{
  background:rgba(0,229,255,.08);
  box-shadow:0 0 25px var(--cyan-glow);
}

/* ══════════════════════════════════════════════
   TÍTULOS DE SECCIÓN
══════════════════════════════════════════════ */
.section-header{text-align:center;margin-bottom:3rem}
.section-code{
  font-family:'Share Tech Mono',monospace;
  font-size:.65rem;letter-spacing:4px;
  color:rgba(0,229,255,.4);margin-bottom:.5rem;display:block;
}
.section-title{
  font-family:'Orbitron',sans-serif;
  font-size:clamp(1.6rem,3.5vw,2.6rem);
  font-weight:700;color:var(--cyan);
  text-shadow:0 0 30px rgba(0,229,255,.2);
  margin-bottom:.6rem;
}
.section-line{
  width:56px;height:1.5px;background:var(--cyan);
  margin:.8rem auto;box-shadow:0 0 10px var(--cyan);
}
.section-sub{
  font-size:.85rem;letter-spacing:3px;
  color:rgba(200,230,255,.35);text-transform:uppercase;
}

/* ── Reveal scroll ── */
.reveal{opacity:0;transform:translateY(28px);transition:opacity .7s ease,transform .7s ease}
.reveal.visible{opacity:1;transform:translateY(0)}

/* ══════════════════════════════════════════════
   SERVICIOS — BOTONES CON IMAGEN
══════════════════════════════════════════════ */
#servicios{
  padding:6rem 2.5rem;
  position:relative;z-index:1;
  background:linear-gradient(to bottom,var(--dark),var(--dark2));
}
.services-grid{
  max-width:1140px;margin:0 auto;
  display:grid;grid-template-columns:repeat(3,1fr);
  gap:1.5rem;
}
/* Cada servicio es un enlace/botón */
.service-card{
  position:relative;overflow:hidden;
  border:1px solid var(--border);
  background:var(--card);
  text-decoration:none;
  display:flex;flex-direction:column;
  transition:border-color .4s,transform .4s,box-shadow .4s;
  cursor:pointer;
  aspect-ratio:4/3;        /* relación de aspecto */
}
.service-card:hover{
  border-color:var(--cyan);
  transform:translateY(-5px);
  box-shadow:0 0 40px rgba(0,229,255,.12),0 20px 50px rgba(0,0,0,.5);
}

.service-img{
  width:100%;height:100%;
  object-fit:cover;
  position:absolute;inset:0;
  filter:brightness(.45) saturate(.7);
  transition:filter .5s,transform .5s;
}
.service-card:hover .service-img{
  filter:brightness(.3) saturate(.5);
  transform:scale(1.05);
}
/* Overlay degradado */
.service-overlay{
  position:absolute;inset:0;
  background:linear-gradient(
    to top,
    rgba(4,9,15,.95) 0%,
    rgba(4,9,15,.6)  50%,
    rgba(4,9,15,.15) 100%
  );
  transition:background .4s;
}
.service-card:hover .service-overlay{
  background:linear-gradient(
    to top,
    rgba(4,9,15,.98) 0%,
    rgba(4,9,15,.8)  60%,
    rgba(0,229,255,.05) 100%
  );
}
/* Línea superior animada */
.service-card::before{
  content:'';
  position:absolute;top:0;left:0;width:100%;height:2px;
  background:linear-gradient(90deg,transparent,var(--cyan),transparent);
  transform:translateX(-100%);
  transition:transform .5s;
  z-index:3;
}
.service-card:hover::before{transform:translateX(0)}

.service-body{
  position:relative;z-index:2;
  margin-top:auto;padding:1.5rem;
}
.service-tag{
  font-family:'Share Tech Mono',monospace;
  font-size:.55rem;letter-spacing:3px;
  color:rgba(0,229,255,.5);text-transform:uppercase;
  margin-bottom:.4rem;display:block;
}
.service-name{
  font-family:'Orbitron',sans-serif;
  font-size:.9rem;font-weight:700;
  color:var(--cyan);letter-spacing:1px;
  margin-bottom:.5rem;
}
.service-desc{
  font-size:.82rem;line-height:1.6;
  color:rgba(200,230,255,.55);
  max-height:0;overflow:hidden;
  transition:max-height .4s ease,opacity .4s;
  opacity:0;
}
.service-card:hover .service-desc{max-height:60px;opacity:1}
.service-arrow{
  font-family:'Share Tech Mono',monospace;
  font-size:.7rem;color:var(--cyan);
  display:flex;align-items:center;gap:.4rem;
  margin-top:.7rem;opacity:0;
  transform:translateX(-6px);
  transition:opacity .3s .1s,transform .3s .1s;
}
.service-arrow::after{content:'→'}
.service-card:hover .service-arrow{opacity:1;transform:translateX(0)}

/* ══════════════════════════════════════════════
   PLANES
══════════════════════════════════════════════ */
#planes{
  padding:6rem 2.5rem;
  position:relative;z-index:1;
  background:radial-gradient(ellipse at center,rgba(0,40,60,.25) 0%,transparent 70%);
}
.plans-grid{
  max-width:1140px;margin:0 auto;
  display:grid;grid-template-columns:repeat(4,1fr);
  gap:1.5rem;
}
.plan-card{
  background:var(--card);
  border:1px solid var(--border);
  padding:2rem 1.5rem;text-align:center;
  position:relative;
  transition:all .4s;cursor:pointer;
}
.plan-card.featured{border-color:var(--cyan);box-shadow:0 0 40px rgba(0,229,255,.12)}
.plan-badge{
  position:absolute;top:-11px;left:50%;transform:translateX(-50%);
  background:var(--cyan);color:var(--dark);
  font-family:'Orbitron',sans-serif;
  font-size:.55rem;font-weight:700;letter-spacing:2px;
  padding:3px 14px;white-space:nowrap;
}
.plan-card:hover{
  transform:translateY(-6px);
  border-color:var(--cyan);
  box-shadow:0 0 40px rgba(0,229,255,.18),0 20px 50px rgba(0,0,0,.45);
}
.plan-name{
  font-family:'Orbitron',sans-serif;
  font-size:.75rem;font-weight:700;
  color:var(--cyan);letter-spacing:2px;
  text-transform:uppercase;margin-bottom:1rem;
}
.plan-price{
  font-family:'Orbitron',sans-serif;
  font-size:2.6rem;font-weight:900;color:#fff;
  line-height:1;text-shadow:0 0 20px rgba(255,255,255,.15);
}
.plan-cur{font-size:1.2rem;vertical-align:super;color:var(--cyan)}
.plan-period{
  font-family:'Share Tech Mono',monospace;
  font-size:.65rem;color:rgba(200,230,255,.35);
  margin:.4rem 0 1.5rem;
}
.plan-features{list-style:none;text-align:left;margin-bottom:1.5rem}
.plan-features li{
  font-size:.82rem;padding:.4rem 0;
  border-bottom:1px solid rgba(0,229,255,.07);
  color:rgba(200,230,255,.65);
  display:flex;align-items:center;gap:.5rem;
}
.plan-features li::before{
  content:'';display:inline-block;
  width:5px;height:5px;
  border:1px solid var(--cyan);
  transform:rotate(45deg);flex-shrink:0;
}
.plan-btn{
  width:100%;padding:.7rem;
  background:transparent;border:1px solid rgba(0,229,255,.3);
  color:rgba(0,229,255,.7);
  font-family:'Orbitron',sans-serif;font-size:.62rem;
  letter-spacing:2px;text-transform:uppercase;
  cursor:pointer;transition:all .3s;
}
.plan-btn:hover,.plan-card.featured .plan-btn{
  background:var(--cyan);color:var(--dark);
  border-color:var(--cyan);
}

/* ══════════════════════════════════════════════
   AGENDA / BOOKING
══════════════════════════════════════════════ */
#agenda{
  padding:6rem 2.5rem;
  position:relative;z-index:1;
  background:linear-gradient(to bottom,var(--dark2),var(--dark3));
}
.booking-wrap{max-width:920px;margin:0 auto}

/* Steps */
.steps-bar{
  display:flex;justify-content:center;
  margin-bottom:3rem;position:relative;
}
.steps-bar::before{
  content:'';
  position:absolute;top:19px;left:12%;right:12%;
  height:1px;background:rgba(0,229,255,.15);z-index:0;
}
.step-item{
  flex:1;display:flex;flex-direction:column;
  align-items:center;gap:.5rem;position:relative;z-index:1;
}
.step-dot{
  width:38px;height:38px;border-radius:50%;
  border:1.5px solid rgba(0,229,255,.25);
  display:grid;place-items:center;
  font-family:'Orbitron',sans-serif;font-size:.7rem;font-weight:700;
  color:rgba(0,229,255,.3);background:var(--dark2);
  transition:all .4s;
}
.step-dot.active{
  border-color:var(--cyan);color:var(--cyan);
  box-shadow:0 0 20px var(--cyan-glow);
  background:rgba(0,229,255,.06);
}
.step-dot.done{
  background:var(--cyan);color:var(--dark);
  border-color:var(--cyan);
}
.step-lbl{
  font-family:'Share Tech Mono',monospace;
  font-size:.58rem;letter-spacing:1.5px;
  color:rgba(200,230,255,.3);text-align:center;text-transform:uppercase;
}
.step-lbl.active{color:var(--cyan)}

/* Panel */
.booking-panel{
  background:var(--card);
  border:1px solid var(--border);
  padding:2.5rem;position:relative;
}
.booking-panel::before{
  content:'';position:absolute;top:0;left:0;right:0;
  height:1.5px;
  background:linear-gradient(90deg,transparent,var(--cyan),transparent);
}
.panel-title{
  font-family:'Orbitron',sans-serif;
  font-size:.8rem;font-weight:700;
  color:var(--cyan);letter-spacing:2px;
  margin-bottom:1.8rem;text-transform:uppercase;
}

/* Plan selector en booking */
.plan-selector{display:grid;grid-template-columns:repeat(2,1fr);gap:1rem}
.plan-opt{
  border:1px solid var(--border);
  padding:1.3rem;cursor:pointer;
  transition:all .3s;background:rgba(0,229,255,.02);
  position:relative;
}
.plan-opt:hover,.plan-opt.sel{
  border-color:var(--cyan);
  background:rgba(0,229,255,.07);
  box-shadow:0 0 20px rgba(0,229,255,.08);
}
.plan-opt.sel::after{
  content:'';
  position:absolute;top:10px;right:12px;
  width:8px;height:8px;border-radius:50%;
  background:var(--cyan);
  box-shadow:0 0 8px var(--cyan);
}
.po-name{font-family:'Orbitron',sans-serif;font-size:.72rem;color:var(--cyan);margin-bottom:.4rem}
.po-price{font-family:'Orbitron',sans-serif;font-size:1.4rem;font-weight:700;color:#fff}
.po-desc{font-size:.72rem;color:rgba(200,230,255,.4);margin-top:.3rem;font-family:'Share Tech Mono',monospace}

/* Calendario */
.cal-wrap{display:grid;grid-template-columns:1fr 1fr;gap:2rem}
.cal-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:.8rem}
.cal-head button{
  background:none;border:1px solid var(--border);
  color:var(--cyan);width:30px;height:30px;
  cursor:pointer;font-size:.9rem;transition:all .3s;
}
.cal-head button:hover{background:rgba(0,229,255,.1);border-color:var(--cyan)}
.cal-month{font-family:'Orbitron',sans-serif;font-size:.78rem;color:var(--cyan)}
.cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:3px}
.cal-dl{
  text-align:center;
  font-family:'Share Tech Mono',monospace;
  font-size:.55rem;letter-spacing:1px;
  color:rgba(200,230,255,.3);padding:3px 0;
}
.cal-d{
  text-align:center;padding:7px 3px;font-size:.8rem;
  cursor:pointer;border:1px solid transparent;
  border-radius:3px;transition:all .2s;
  font-family:'Rajdhani',sans-serif;
}
.cal-d:hover:not(.emp):not(.pst){
  background:rgba(0,229,255,.1);
  border-color:rgba(0,229,255,.3);color:var(--cyan);
}
.cal-d.sel{background:var(--cyan);color:var(--dark);font-weight:700;border-color:var(--cyan)}
.cal-d.pst{color:rgba(200,230,255,.18);cursor:default}
.cal-d.emp{cursor:default}
.cal-d.tod{border-color:rgba(0,229,255,.4);color:var(--cyan)}

/* Time slots */
.time-head{
  font-family:'Orbitron',sans-serif;
  font-size:.7rem;color:var(--cyan);
  letter-spacing:2px;margin-bottom:.8rem;
}
.slots{display:grid;grid-template-columns:repeat(2,1fr);gap:.5rem}
.slot{
  border:1px solid var(--border);
  padding:.55rem;text-align:center;
  font-size:.8rem;cursor:pointer;
  transition:all .3s;color:rgba(200,230,255,.6);
  font-family:'Share Tech Mono',monospace;
}
.slot:hover:not(.taken){border-color:var(--cyan);color:var(--cyan);background:rgba(0,229,255,.06)}
.slot.sel{background:var(--cyan);color:var(--dark);border-color:var(--cyan);font-weight:700}
.slot.taken{opacity:.28;cursor:not-allowed;text-decoration:line-through}
.no-date-msg{font-size:.8rem;color:rgba(200,230,255,.3);padding:1rem 0;font-family:'Share Tech Mono',monospace}

/* Form */
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.fg{display:flex;flex-direction:column;gap:.4rem}
.fg.full{grid-column:1/-1}
.flbl{
  font-family:'Share Tech Mono',monospace;
  font-size:.62rem;letter-spacing:2px;
  color:rgba(0,229,255,.55);text-transform:uppercase;
}
.finp{
  background:rgba(0,229,255,.03);
  border:1px solid var(--border);
  padding:.75rem 1rem;color:#fff;
  font-family:'Rajdhani',sans-serif;font-size:.95rem;
  outline:none;transition:all .3s;
}
.finp:focus{border-color:var(--cyan);box-shadow:0 0 15px rgba(0,229,255,.08);background:rgba(0,229,255,.05)}
.finp::placeholder{color:rgba(200,230,255,.22)}
.finp option{background:var(--dark2)}

/* Info bar */
.info-bar{
  background:rgba(0,229,255,.05);
  border:1px solid rgba(0,229,255,.18);
  padding:.8rem 1.2rem;margin-bottom:1.5rem;
  font-size:.82rem;color:rgba(200,230,255,.6);
  font-family:'Share Tech Mono',monospace;
  display:flex;flex-wrap:wrap;gap:.5rem;
}
.info-bar strong{color:var(--cyan)}

/* Resumen */
.order-box{
  background:rgba(0,229,255,.03);
  border:1px solid var(--border);
  padding:1.5rem;margin-bottom:1.5rem;
}
.order-title{
  font-family:'Orbitron',sans-serif;
  font-size:.7rem;color:var(--cyan);
  letter-spacing:2px;margin-bottom:1rem;
}
.order-row{
  display:flex;justify-content:space-between;
  font-size:.85rem;padding:.45rem 0;
  border-bottom:1px solid rgba(0,229,255,.07);
  color:rgba(200,230,255,.6);
}
.order-row.total{
  font-family:'Orbitron',sans-serif;
  font-size:1rem;color:#fff;
  border-bottom:none;margin-top:.4rem;
}
.order-row.total span:last-child{color:var(--cyan)}

/* Métodos de pago */
.pay-methods{display:grid;grid-template-columns:repeat(3,1fr);gap:.8rem;margin-bottom:1.5rem}
.pay-opt{
  border:1px solid var(--border);
  padding:.9rem;text-align:center;
  cursor:pointer;transition:all .3s;
  font-size:.72rem;color:rgba(200,230,255,.5);
  font-family:'Share Tech Mono',monospace;
}
.pay-opt:hover,.pay-opt.sel{
  border-color:var(--cyan);color:var(--cyan);
  background:rgba(0,229,255,.05);
}
.pay-icon{font-size:1.4rem;display:block;margin-bottom:.3rem}
.security-note{
  font-family:'Share Tech Mono',monospace;
  font-size:.65rem;color:rgba(200,230,255,.3);
  margin-top:1rem;letter-spacing:1px;
}

/* Botones de navegación booking */
.booking-nav{display:flex;justify-content:space-between;margin-top:2rem;gap:1rem}
.btn-back{
  background:transparent;border:1px solid rgba(0,229,255,.25);
  color:rgba(200,230,255,.5);padding:.75rem 1.5rem;
  font-family:'Orbitron',sans-serif;font-size:.62rem;
  letter-spacing:2px;cursor:pointer;transition:all .3s;
}
.btn-back:hover{border-color:var(--cyan);color:var(--cyan)}
.btn-next{
  background:var(--cyan);color:var(--dark);
  border:none;padding:.75rem 2rem;
  font-family:'Orbitron',sans-serif;font-size:.65rem;
  font-weight:700;letter-spacing:2px;
  cursor:pointer;transition:all .3s;flex:1;max-width:210px;
}
.btn-next:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(0,229,255,.35)}
.btn-next:disabled{opacity:.35;cursor:not-allowed;transform:none;box-shadow:none}

/* Success */
.success-scr{text-align:center;padding:2rem}
.success-mark{
  width:70px;height:70px;border-radius:50%;
  border:2px solid var(--cyan);
  display:grid;place-items:center;
  margin:0 auto 1.5rem;
  box-shadow:0 0 30px var(--cyan-glow);
  animation:popIn .5s ease-out;
}
@keyframes popIn{0%{transform:scale(0)}60%{transform:scale(1.15)}100%{transform:scale(1)}}
.success-mark span{
  font-family:'Orbitron',sans-serif;font-size:1.8rem;
  color:var(--cyan);
}
.success-title{
  font-family:'Orbitron',sans-serif;
  font-size:1.4rem;color:var(--cyan);
  text-shadow:0 0 30px var(--cyan-glow);
  margin-bottom:1rem;
}
.success-details{
  background:rgba(0,229,255,.04);
  border:1px solid var(--border);
  padding:1.5rem;margin:1.5rem 0;text-align:left;
}
.suc-row{
  display:flex;gap:1rem;padding:.45rem 0;
  border-bottom:1px solid rgba(0,229,255,.07);
  font-size:.85rem;
}
.suc-row:last-child{border-bottom:none}
.suc-row strong{
  font-family:'Share Tech Mono',monospace;
  font-size:.65rem;letter-spacing:1px;
  color:var(--cyan);min-width:110px;margin-top:2px;
}

/* ══════════════════════════════════════════════
   CONTACTO / HORARIOS
══════════════════════════════════════════════ */
#contacto{
  padding:6rem 2.5rem;
  position:relative;z-index:1;
  background:var(--dark);
}
.contact-grid{
  max-width:1000px;margin:0 auto;
  display:grid;grid-template-columns:1fr 1fr;gap:2.5rem;
}
.info-block{
  background:var(--card);
  border:1px solid var(--border);
  padding:2rem;
}
.ib-title{
  font-family:'Orbitron',sans-serif;
  font-size:.8rem;color:var(--cyan);
  letter-spacing:2px;margin-bottom:1.5rem;
  padding-bottom:.7rem;
  border-bottom:1px solid var(--border);
}
.sched-row{
  display:flex;justify-content:space-between;
  padding:.55rem 0;
  border-bottom:1px solid rgba(0,229,255,.07);
  font-size:.88rem;
}
.sched-row .day{color:rgba(200,230,255,.55)}
.sched-row .time{
  font-family:'Share Tech Mono',monospace;
  font-size:.75rem;color:var(--cyan);letter-spacing:1px;
}
.sched-row .closed{
  font-family:'Share Tech Mono',monospace;
  font-size:.75rem;color:rgba(255,80,80,.7);
}
.c-item{
  display:flex;gap:.8rem;align-items:flex-start;
  padding:.7rem 0;border-bottom:1px solid rgba(0,229,255,.07);
  font-size:.85rem;color:rgba(200,230,255,.6);
}
.c-item-icon{
  width:22px;height:22px;border:1px solid rgba(0,229,255,.3);
  display:grid;place-items:center;flex-shrink:0;margin-top:1px;
  font-family:'Share Tech Mono',monospace;font-size:.7rem;color:var(--cyan);
}
.social-links{display:flex;gap:.8rem;margin-top:1.2rem;flex-wrap:wrap}
.soc-link{
  font-family:'Share Tech Mono',monospace;font-size:.68rem;
  color:var(--cyan);text-decoration:none;
  border:1px solid rgba(0,229,255,.25);
  padding:.4rem .9rem;letter-spacing:1px;
  transition:all .3s;
}
.soc-link:hover{background:rgba(0,229,255,.08);border-color:var(--cyan)}

/* Registro simple */
#registro{
  padding:4rem 2.5rem 6rem;
  position:relative;z-index:1;
  background:var(--dark2);
}
.reg-wrap{max-width:520px;margin:0 auto}
.reg-panel{
  background:var(--card);border:1px solid var(--border);
  padding:2.5rem;position:relative;
}
.reg-panel::before{
  content:'';position:absolute;top:0;left:0;right:0;height:1.5px;
  background:linear-gradient(90deg,transparent,var(--cyan),transparent);
}
.reg-msg{
  padding:.8rem 1rem;margin-bottom:1rem;
  font-family:'Share Tech Mono',monospace;font-size:.78rem;letter-spacing:1px;
}
.reg-msg.ok{background:rgba(0,255,100,.08);border:1px solid rgba(0,255,100,.3);color:#00ff64}
.reg-msg.error{background:rgba(255,50,50,.08);border:1px solid rgba(255,50,50,.3);color:#ff5050}
.gym-status{
  font-family:'Share Tech Mono',monospace;
  font-size:.8rem;padding:.8rem;
  background:rgba(0,229,255,.04);
  border:1px solid var(--border);
  margin-top:.8rem;text-align:center;
  letter-spacing:1px;
}

/* ══════════════════════════════════════════════
   FOOTER
══════════════════════════════════════════════ */
footer{
  background:rgba(0,0,0,.7);
  border-top:1px solid rgba(0,229,255,.1);
  padding:2rem;text-align:center;
  position:relative;z-index:1;
}
.footer-logo{
  font-family:'Orbitron',sans-serif;
  font-size:.95rem;color:var(--cyan);
  letter-spacing:5px;margin-bottom:.4rem;
}
.footer-copy{
  font-family:'Share Tech Mono',monospace;
  font-size:.65rem;color:rgba(200,230,255,.25);letter-spacing:1px;
}

/* ══════════════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════════════ */
@media(max-width:1100px){
  .plans-grid{grid-template-columns:repeat(2,1fr)}
  .services-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:768px){
  nav{padding:1rem 1.2rem}
  .nav-links,.nav-cta{display:none}
  .hamburger{display:flex}

  #inicio{
    grid-template-columns:1fr;
    padding:5rem 1.5rem 3rem;
  }
  .hero-visual{display:none}   
  .hero-desc{margin:0 auto 2rem}
  .hero-stats{justify-content:center}
  .hero-btns{justify-content:center}

  .services-grid{grid-template-columns:1fr}
  .service-card{aspect-ratio:16/7}
  .service-desc{max-height:60px!important;opacity:1!important}

  .plans-grid{grid-template-columns:1fr 1fr;gap:1rem}

  .booking-panel{padding:1.5rem}
  .plan-selector{grid-template-columns:1fr}
  .cal-wrap{grid-template-columns:1fr}
  .form-grid{grid-template-columns:1fr}
  .fg.full{grid-column:1}
  .steps-bar::before{display:none}

  .contact-grid{grid-template-columns:1fr}

  .booking-nav{flex-direction:column}
  .btn-next{max-width:100%}
}
@media(max-width:480px){
  .plans-grid{grid-template-columns:1fr}
  .hero-tagline{font-size:1.9rem}
  .section-title{font-size:1.5rem}
  .pay-methods{grid-template-columns:repeat(3,1fr)}
}
</style>
</head>
<body>

<!-- ─── PARTÍCULAS ─── -->
<div id="particles"></div>

<!-- ═══════════════════════════════════
     NAVBAR
═══════════════════════════════════ -->
<nav id="navbar">
  <a href="#inicio" class="logo">
    
    <div class="logo-box">
      
     <img src="assets/img/Navbar.jpeg" alt="Mayan">
   </div>
    </div>
    <div>
      <div class="logo-text">MAYAN</div>
      <span class="logo-sub">FITNESS CENTER</span>
    </div>
  </a>

  <ul class="nav-links">
    <li><a href="#inicio" class="active">Inicio</a></li>
    <li><a href="#servicios">Servicios</a></li>
    <li><a href="#planes">Planes</a></li>
    <li><a href="#agenda">Agendar</a></li>
    <li><a href="#contacto">Contacto</a></li>
  </ul>
  <button class="nav-cta" onclick="goAgenda()">Reservar Cita</button>
  <button class="hamburger" id="ham" onclick="toggleMenu()">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- MENÚ MÓVIL -->
<div class="mob-menu" id="mobMenu">
  <a href="#inicio"   onclick="closeMenu()">Inicio</a>
  <a href="#servicios" onclick="closeMenu()">Servicios</a>
  <a href="#planes"   onclick="closeMenu()">Planes</a>
  <a href="#agenda"   onclick="closeMenu()">Agendar Cita</a>
  <a href="#registro" onclick="closeMenu()">Registro</a>
  <a href="#contacto" onclick="closeMenu()">Contacto</a>
</div>

<!-- ═══════════════════════════════════
     HERO
═══════════════════════════════════ -->
<section id="inicio">
  <!-- COLUMNA IMAGEN -->
  <div class="hero-visual">
    <div class="hero-img-frame">
      
      <img
        class="hero-img"
        src="assets/img/Jaguar.jpeg"
        alt="Mayan Fitness Center"
        onerror="this.style.display='none';this.parentNode.style.background='rgba(0,229,255,0.06)'"
      >
      <div class="scan-overlay"></div>
      <div class="inner-scan"></div>

      <span class="frame-side left">MAYAN-FC &bull; 2025 &bull; SISTEMA</span>
      <span class="frame-side right">SALUD &bull; FUERZA &bull; BIENESTAR</span>
    </div>
  </div>

  <!-- COLUMNA TEXTO -->
  <div class="hero-text">
    <span class="hero-label">// Mayan Fitness Center — El Tejar, Chimaltenango</span>
    <h1 class="hero-tagline">
      <span class="glitch" data-text="SALUD,">SALUD,</span><br>
      <span class="glitch" data-text="FUERZA">FUERZA</span><br>
      <span class="glitch" data-text="Y BIENESTAR">Y BIENESTAR</span>
    </h1>
    <p class="hero-desc">
      Gimnasio enfocado en ayudarte a mejorar tu salud, fuerza y condición física.
      Contamos con asesoría personalizada, rutinas adaptadas a tus objetivos
      y un ambiente ideal para entrenar sin límites.
    </p>
    <div class="hero-stats">
      <div class="stat">
        <span class="stat-num" data-count="500">0</span>
        <span class="stat-lbl">Miembros</span>
      </div>
      <div class="stat">
        <span class="stat-num" data-count="6">0</span>
        <span class="stat-lbl">Servicios</span>
      </div>
      <div class="stat">
        <span class="stat-num" data-count="4">0</span>
        <span class="stat-lbl">Planes</span>
      </div>
    </div>
    <div class="hero-btns">
      <button class="btn-primary" onclick="goAgenda()">Agendar Inscripcion</button>
      <a href="#planes" class="btn-outline">Ver Planes</a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════
     SERVICIOS
═══════════════════════════════════ -->
<section id="servicios">
  <div class="section-header">
    <span class="section-code reveal">// 01 — SERVICIOS</span>
    <h2 class="section-title reveal">Servicios</h2>
    <div class="section-line"></div>
    <p class="section-sub reveal">Todo lo que necesitas para alcanzar tu meta</p>
  </div>

  <div class="services-grid">

    
    <a href="servicios/pesas.php" class="service-card reveal">
      <img
        class="service-img"
        src="assets/img/Servicios/pesas.jpeg"
        alt="Pesas"
        onerror="this.style.background='rgba(0,229,255,0.05)';this.style.opacity='1'"
      >
      <div class="service-overlay"></div>
      <div class="service-body">
        <span class="service-tag">Servicio 01</span>
        <div class="service-name">Area de Pesas</div>
        <div class="service-desc">Equipamiento completo para todos los grupos musculares.</div>
        <div class="service-arrow">Ver mas</div>
      </div>
    </a>

    <!-- ─────────────────────────────────────────
         SERVICIO 2: RUTINAS PERSONALIZADAS
    ───────────────────────────────────────── -->
    <a href="servicios/rutinas.php" class="service-card reveal">
      <img
        class="service-img"
        src="assets/img/Servicios/rutinas.jpeg"
        alt="Rutinas Personalizadas"
        onerror="this.style.background='rgba(0,229,255,0.05)';this.style.opacity='1'"
      >
      <div class="service-overlay"></div>
      <div class="service-body">
        <span class="service-tag">Servicio 02</span>
        <div class="service-name">Rutinas Personalizadas</div>
        <div class="service-desc">Programas disenados para tus objetivos y nivel fisico.</div>
        <div class="service-arrow">Ver mas</div>
      </div>
    </a>

    <!-- ─────────────────────────────────────────
         SERVICIO 3: ASESORIA FITNESS
    ───────────────────────────────────────── -->
    <a href="servicios/asesoria.php" class="service-card reveal">
      <img
        class="service-img"
        src="assets/img/Servicios/asesoria.jpeg"
        alt="Asesoria Fitness"
        onerror="this.style.background='rgba(0,229,255,0.05)';this.style.opacity='1'"
      >
      <div class="service-overlay"></div>
      <div class="service-body">
        <span class="service-tag">Servicio 03</span>
        <div class="service-name">Asesoria Fitness</div>
        <div class="service-desc">Guia experta de entrenadores certificados desde el dia uno.</div>
        <div class="service-arrow">Ver mas</div>
      </div>
    </a>

    <!-- ─────────────────────────────────────────
         SERVICIO 4: PRODUCTOS
    ───────────────────────────────────────── -->
    <a href="servicios/Productos.php" class="service-card reveal">
      <img
        class="service-img"
        src="assets/img/Servicios/libre.jpeg"
        alt="Entrenamiento Libre"
        onerror="this.style.background='rgba(0,229,255,0.05)';this.style.opacity='1'"
      >
      <div class="service-overlay"></div>
      <div class="service-body">
        <span class="service-tag">Servicio 04</span>
        <div class="service-name">Productos</div>
        <div class="service-desc">Acceso a todos los productos, compra a tu ritmo.</div>
        <div class="service-arrow">Ver mas</div>
      </div>
    </a>

    <!-- ─────────────────────────────────────────
         SERVICIO 5: DUCHAS
    ───────────────────────────────────────── -->
    <a href="servicios/duchas.php" class="service-card reveal">
      <img
        class="service-img"
        src="assets/img/servicios/duchas.jpeg"
        alt="Duchas"
        onerror="this.style.background='rgba(0,229,255,0.05)';this.style.opacity='1'"
      >
      <div class="service-overlay"></div>
      <div class="service-body">
        <span class="service-tag">Servicio 05</span>
        <div class="service-name">Duchas Disponibles</div>
        <div class="service-desc">Instalaciones limpias y modernas post-entrenamiento.</div>
        <div class="service-arrow">Ver mas</div>
      </div>
    </a>

    <!-- ─────────────────────────────────────────
         SERVICIO 6: VESTIDORES
    ───────────────────────────────────────── -->
    <a href="servicios/vestidores.php" class="service-card reveal">
      <img
        class="service-img"
        src="assets/img/Servicios/banos.jpeg"
        alt="Banos y Vestidores"
        onerror="this.style.background='rgba(0,229,255,0.05)';this.style.opacity='1'"
      >
      <div class="service-overlay"></div>
      <div class="service-body">
        <span class="service-tag">Servicio 06</span>
        <div class="service-name">Baños y Vestidores</div>
        <div class="service-desc">Espacios amplios, seguros e higienicos con casilleros.</div>
        <div class="service-arrow">Ver mas</div>
      </div>
    </a>

  </div>
</section>

<!-- ═══════════════════════════════════
     PLANES
═══════════════════════════════════ -->
<section id="planes">
  <div class="section-header">
    <span class="section-code reveal">// 02 — PLANES</span>
    <h2 class="section-title reveal">Planes</h2>
    <div class="section-line"></div>
    <p class="section-sub reveal">Elige el plan perfecto para ti</p>
  </div>

  <div class="plans-grid">
    <div class="plan-card reveal" onclick="selPlanBook('inscripcion')">
      <div class="plan-name">Inscripcion</div>
      <div class="plan-price"><span class="plan-cur">Q</span>25</div>
      <div class="plan-period">Pago unico de registro</div>
      <ul class="plan-features">
        <li>Registro oficial de miembro</li>
        <li>Evaluacion inicial</li>
        <li>Acceso al sistema</li>
      </ul>
      <button class="plan-btn">Seleccionar</button>
    </div>

    <div class="plan-card featured reveal" onclick="selPlanBook('mensualidad')">
      <div class="plan-badge">MAS POPULAR</div>
      <div class="plan-name">Mensualidad</div>
      <div class="plan-price"><span class="plan-cur">Q</span>125</div>
      <div class="plan-period">por mes — sin limite de entrenamientos</div>
      <ul class="plan-features">
        <li>Acceso completo al gimnasio</li>
        <li>Todas las areas disponibles</li>
        <li>Asesoria basica incluida</li>
        <li>Rutina personalizada</li>
      </ul>
      <button class="plan-btn">Seleccionar</button>
    </div>

    <div class="plan-card reveal" onclick="selPlanBook('familiar')">
      <div class="plan-name">Plan Familiar</div>
      <div class="plan-price"><span class="plan-cur">Q</span>100</div>
      <div class="plan-period">por persona — 3 a 4 integrantes</div>
      <ul class="plan-features">
        <li>Acceso para toda la familia</li>
        <li>Ahorro significativo</li>
        <li>Horarios flexibles</li>
        <li>Registro familiar unificado</li>
      </ul>
      <button class="plan-btn">Seleccionar</button>
    </div>

    <div class="plan-card reveal" onclick="selPlanBook('dia')">
      <div class="plan-name">Por Dia</div>
      <div class="plan-price"><span class="plan-cur">Q</span>25</div>
      <div class="plan-period">sin inscripcion requerida</div>
      <ul class="plan-features">
        <li>Acceso completo por un dia</li>
        <li>Sin compromiso mensual</li>
        <li>Ideal para visitantes</li>
      </ul>
      <button class="plan-btn">Seleccionar</button>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════
     AGENDA / BOOKING
═══════════════════════════════════ -->
<section id="agenda">
  <div class="section-header">
    <span class="section-code">// 03 — RESERVA</span>
    <h2 class="section-title">Agendar Inscripcion</h2>
    <div class="section-line"></div>
    <p class="section-sub">Reserva tu cita en menos de 2 minutos</p>
  </div>

  <div class="booking-wrap">
    <div class="steps-bar">
      <div class="step-item"><div class="step-dot active" id="d1">1</div><div class="step-lbl active" id="l1">Plan</div></div>
      <div class="step-item"><div class="step-dot" id="d2">2</div><div class="step-lbl" id="l2">Fecha</div></div>
      <div class="step-item"><div class="step-dot" id="d3">3</div><div class="step-lbl" id="l3">Datos</div></div>
      <div class="step-item"><div class="step-dot" id="d4">4</div><div class="step-lbl" id="l4">Pago</div></div>
    </div>
    <div class="booking-panel" id="bPanel"></div>
  </div>
</section>

<!-- ═══════════════════════════════════
     REGISTRO CUENTA
═══════════════════════════════════ -->
<section id="registro">
  <div class="section-header">
    <span class="section-code">// 04 — ACCESO</span>
    <h2 class="section-title">Crear Cuenta</h2>
    <div class="section-line"></div>
    <p class="section-sub">Regístrate para seguir tu progreso en línea</p>
  </div>

  <div class="reg-wrap">
    <div class="reg-panel">
      <?php if($registro_msg): ?>
        <div class="reg-msg <?= $registro_tipo ?>"><?= htmlspecialchars($registro_msg) ?></div>
      <?php endif; ?>
      <form method="POST" action="#registro">
        <input type="hidden" name="accion" value="registro">
        <div class="form-grid" style="margin-bottom:1rem">
          <div class="fg full">
            <label class="flbl">Nombre completo</label>
            <input class="finp" type="text" name="nombre" placeholder="Tu nombre completo" required>
          </div>
          <div class="fg full">
            <label class="flbl">Correo electronico</label>
            <input class="finp" type="email" name="correo" placeholder="tu@correo.com" required>
          </div>
          <div class="fg full">
            <label class="flbl">Contrasena</label>
            <input class="finp" type="password" name="contrasena" placeholder="Minimo 8 caracteres" required>
          </div>
        </div>
        <button type="submit" class="btn-primary" style="width:100%;clip-path:none">Crear Cuenta</button>
      </form>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════
     CONTACTO / HORARIOS
═══════════════════════════════════ -->
<section id="contacto">
  <div class="section-header">
    <span class="section-code reveal">// 05 — CONTACTO</span>
    <h2 class="section-title reveal">Horarios y Ubicacion</h2>
    <div class="section-line"></div>
    <p class="section-sub reveal">Estamos aqui para ayudarte</p>
  </div>

  <div class="contact-grid">
    <div class="info-block reveal">
      <div class="ib-title">Horarios de Atencion</div>
      <div class="sched-row"><span class="day">Lunes — Viernes</span><span class="time">05:00 — 21:00</span></div>
      <div class="sched-row"><span class="day">Sabados</span><span class="time">07:00 — 17:00</span></div>
      <div class="sched-row"><span class="day">Domingos</span><span class="closed">Cerrado</span></div>
      <div class="gym-status" id="gymStatus">Verificando estado...</div>
    </div>

    <div class="info-block reveal">
      <div class="ib-title">Ubicacion y Contacto</div>
      <div class="c-item">
        <div class="c-item-icon">P</div>
        <span>Calle Real del Tejar, a tres cuadras del Parque Central, frente a la iglesia Betesda, a la par del RENAP. El Tejar, Chimaltenango.</span>
      </div>
      <div class="c-item">
        <div class="c-item-icon">I</div>
        <span>Inscripciones en el gimnasio o agenda tu cita en linea</span>
      </div>
      <div class="social-links">
        
        <a href="https://www.instagram.com/mayanfitnesscenter?igsh=MTE3ejF1a3I0dGMx" class="soc-link" target="_blank">
          <img src="assets/img/IG.jpeg" style="width:22px;height:22px;object-fit:contain;vertical-align:middle"> Instagram
        </a>
        <a href="https://www.facebook.com/share/18dfdTpM8B/" class="soc-link" target="_blank">
          <img src="assets/img/FB.jpeg" style="width:22px;height:22px;object-fit:contain;vertical-align:middle"> Facebook
        </a>
      </div>
      <button class="btn-primary" style="margin-top:1.5rem;width:100%;clip-path:none" onclick="goAgenda()">
        Agendar Mi Cita Ahora
      </button>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-logo">MAYAN FITNESS CENTER</div>
  <p class="footer-copy">
    &copy; 2025 Mayan Fitness Center &bull; Todos los derechos reservados &bull; El Tejar, Chimaltenango
  </p>
</footer>

<!-- ═══════════════════════════════════
     JAVASCRIPT
═══════════════════════════════════ -->
<script>
/* ── Partículas ── */
const PC = document.getElementById('particles');
for(let i=0;i<55;i++){
  const p=document.createElement('div');p.className='pt';
  p.style.cssText=`left:${Math.random()*100}%;width:${1+Math.random()*3}px;height:${1+Math.random()*3}px;animation-duration:${10+Math.random()*18}s;animation-delay:${Math.random()*12}s`;
  PC.appendChild(p);
}

/* ── Navbar ── */
window.addEventListener('scroll',()=>{
  document.getElementById('navbar').classList.toggle('scrolled',scrollY>60);
  const secs=['inicio','servicios','planes','agenda','registro','contacto'];
  const links=document.querySelectorAll('.nav-links a');
  secs.forEach((id,i)=>{
    const el=document.getElementById(id);
    if(el){const r=el.getBoundingClientRect();if(r.top<=120&&r.bottom>120){links.forEach(l=>l.classList.remove('active'));if(links[i])links[i].classList.add('active');}}
  });
});

/* ── Hamburger ── */
function toggleMenu(){
  document.getElementById('ham').classList.toggle('open');
  document.getElementById('mobMenu').classList.toggle('open');
}
function closeMenu(){
  document.getElementById('ham').classList.remove('open');
  document.getElementById('mobMenu').classList.remove('open');
}

/* ── Scroll reveal ── */
const obs=new IntersectionObserver(entries=>{
  entries.forEach((e,i)=>{if(e.isIntersecting)setTimeout(()=>e.target.classList.add('visible'),i*70);});
},{threshold:.1});
document.querySelectorAll('.reveal').forEach(r=>obs.observe(r));

/* ── Contador ── */
const co=new IntersectionObserver(entries=>{
  entries.forEach(e=>{
    if(e.isIntersecting&&!e.target.dataset.done){
      e.target.dataset.done=1;
      const t=+e.target.dataset.count;let c=0;const st=t/40;
      const tm=setInterval(()=>{c=Math.min(c+st,t);e.target.textContent=Math.floor(c)+(t>=100?'+':'');if(c>=t)clearInterval(tm);},40);
    }
  });
});
document.querySelectorAll('[data-count]').forEach(c=>co.observe(c));

/* ── Estado gimnasio ── */
function updateStatus(){
  const n=new Date(),d=n.getDay(),h=n.getHours();
  let open=false;
  if(d>=1&&d<=5&&h>=5&&h<21)open=true;
  if(d===6&&h>=7&&h<17)open=true;
  const el=document.getElementById('gymStatus');
  if(el)el.innerHTML=open
    ?'<span style="color:#00ff88;letter-spacing:2px">ABIERTO AHORA</span>'
    :'<span style="color:#ff4455;letter-spacing:2px">CERRADO AHORA</span>';
}
updateStatus();

/* ════════════════════════════════════════
   SISTEMA DE BOOKING
════════════════════════════════════════ */
let BS={
  step:1,plan:null,date:null,time:null,
  name:'',email:'',phone:'',objetivo:'',edad:0,
  payMethod:null,
  calM:new Date().getMonth(),calY:new Date().getFullYear()
};

const PLANS={
  inscripcion:{name:'Inscripcion',price:25,period:'Pago unico'},
  mensualidad:{name:'Mensualidad',price:125,period:'por mes'},
  familiar:   {name:'Plan Familiar',price:100,period:'por persona'},
  dia:        {name:'Por Dia',price:25,period:'sin inscripcion'}
};
const TIMES=['5:00 AM','6:00 AM','7:00 AM','8:00 AM','9:00 AM','10:00 AM',
             '11:00 AM','12:00 PM','2:00 PM','3:00 PM','4:00 PM','5:00 PM'];
const TAKEN=['7:00 AM','2:00 PM'];

function goAgenda(){document.getElementById('agenda').scrollIntoView({behavior:'smooth'});setTimeout(renderStep,400);}
function selPlanBook(k){BS.plan=k;BS.step=2;goAgenda();}

function renderStep(){
  updateDots();
  const p=document.getElementById('bPanel');
  if(BS.step===1)p.innerHTML=s1();
  else if(BS.step===2)p.innerHTML=s2();
  else if(BS.step===3)p.innerHTML=s3();
  else if(BS.step===4)p.innerHTML=s4();
  else p.innerHTML=sOk();
}
function updateDots(){
  [1,2,3,4].forEach(i=>{
    const d=document.getElementById(`d${i}`),l=document.getElementById(`l${i}`);
    d.className='step-dot';l.className='step-lbl';
    if(i<BS.step){d.className+=' done';d.textContent='✓';}
    else if(i===BS.step){d.className+=' active';d.textContent=i;l.className+=' active';}
    else d.textContent=i;
  });
}

/* STEP 1 */
function s1(){
  return`<div class="panel-title">Selecciona tu Plan</div>
  <div class="plan-selector">
    ${Object.entries(PLANS).map(([k,p])=>`
    <div class="plan-opt${BS.plan===k?' sel':''}" onclick="pickPlan('${k}',this)">
      <div class="po-name">${p.name}</div>
      <div class="po-price">Q${p.price}</div>
      <div class="po-desc">${p.period}</div>
    </div>`).join('')}
  </div>
  <div class="booking-nav"><div></div>
    <button class="btn-next" id="bn1" onclick="nxt()" ${!BS.plan?'disabled':''}>Siguiente</button>
  </div>`;
}
function pickPlan(k,el){
  BS.plan=k;
  document.querySelectorAll('.plan-opt').forEach(e=>e.classList.remove('sel'));
  el.classList.add('sel');
  document.getElementById('bn1').removeAttribute('disabled');
}

/* STEP 2 */
function s2(){
  const MN=['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
  const y=BS.calY,m=BS.calM;
  const fd=new Date(y,m,1).getDay(),dim=new Date(y,m+1,0).getDate();
  const td=new Date();

  let grid='<div class="cal-dl">Dom</div><div class="cal-dl">Lun</div><div class="cal-dl">Mar</div><div class="cal-dl">Mie</div><div class="cal-dl">Jue</div><div class="cal-dl">Vie</div><div class="cal-dl">Sab</div>';
  for(let i=0;i<fd;i++)grid+='<div class="cal-d emp"></div>';
  for(let d=1;d<=dim;d++){
    const dt=new Date(y,m,d);
    const past=dt<new Date(td.getFullYear(),td.getMonth(),td.getDate());
    const sun=dt.getDay()===0;
    const today=dt.toDateString()===td.toDateString();
    const str=`${y}-${m+1}-${d}`;
    const sel=BS.date===str;
    let cls='cal-d';
    if(past||sun)cls+=' pst';
    if(today)cls+=' tod';
    if(sel)cls+=' sel';
    grid+=`<div class="${cls}"${(!past&&!sun)?` onclick="pickDate('${str}',${d})"`:''} >${d}</div>`;
  }

  const slots=BS.date
    ?`<div class="time-head">Selecciona Horario</div>
      <div class="slots">
        ${TIMES.map(t=>{
          const tk=TAKEN.includes(t),sl=BS.time===t;
          return`<div class="slot${tk?' taken':''}${sl?' sel':''}"${!tk?` onclick="pickTime('${t}',this)"`:''} >${t}${tk?' — No disp':''}</div>`;
        }).join('')}
      </div>`
    :'<div class="no-date-msg">← Selecciona una fecha primero</div>';

  return`<div class="panel-title">Selecciona Fecha y Hora</div>
  <div class="cal-wrap">
    <div>
      <div class="cal-head">
        <button onclick="chM(-1)">&#8249;</button>
        <span class="cal-month">${MN[m]} ${y}</span>
        <button onclick="chM(1)">&#8250;</button>
      </div>
      <div class="cal-grid">${grid}</div>
      <p style="font-family:'Share Tech Mono',monospace;font-size:.6rem;color:rgba(200,230,255,.25);margin-top:.6rem;letter-spacing:1px">* Domingos cerrado</p>
    </div>
    <div>${slots}</div>
  </div>
  <div class="booking-nav">
    <button class="btn-back" onclick="prv()">&#8592; Atras</button>
    <button class="btn-next" onclick="nxt()" ${!(BS.date&&BS.time)?'disabled':''}>Siguiente</button>
  </div>`;
}
function chM(d){
  BS.calM+=d;
  if(BS.calM>11){BS.calM=0;BS.calY++;}
  if(BS.calM<0){BS.calM=11;BS.calY--;}
  renderStep();
}
function pickDate(str){BS.date=str;BS.time=null;renderStep();}
function pickTime(t,el){
  BS.time=t;
  document.querySelectorAll('.slot:not(.taken)').forEach(e=>e.classList.remove('sel'));
  el.classList.add('sel');
  document.querySelector('.btn-next').removeAttribute('disabled');
}

/* STEP 3 */
function s3(){
  return`<div class="panel-title">Datos Personales</div>
  <div class="info-bar">
    <strong>${fDate(BS.date)}</strong> &bull; <strong>${BS.time}</strong> &bull; <strong>${PLANS[BS.plan].name}</strong> — Q${PLANS[BS.plan].price}
  </div>
  <div class="form-grid">
    <div class="fg">
      <label class="flbl">Nombre completo *</label>
      <input class="finp" id="in" type="text" placeholder="Tu nombre completo" value="${BS.name}" oninput="BS.name=this.value">
    </div>
    <div class="fg">
      <label class="flbl">Telefono / WhatsApp *</label>
      <input class="finp" id="ip" type="tel" placeholder="5555-1234" value="${BS.phone}" oninput="BS.phone=this.value">
    </div>
    <div class="fg full">
      <label class="flbl">Correo electronico *</label>
      <input class="finp" id="ie" type="email" placeholder="tu@correo.com" value="${BS.email}" oninput="BS.email=this.value">
    </div>
    <div class="fg">
      <label class="flbl">Edad</label>
      <input class="finp" id="ied" type="number" placeholder="25" min="14" max="80" value="${BS.edad||''}" oninput="BS.edad=this.value">
    </div>
    <div class="fg">
      <label class="flbl">Objetivo principal</label>
      <select class="finp" id="io" onchange="BS.objetivo=this.value">
        <option value="">Seleccionar...</option>
        <option ${BS.objetivo==='Perdida de peso'?'selected':''}>Perdida de peso</option>
        <option ${BS.objetivo==='Ganancia muscular'?'selected':''}>Ganancia muscular</option>
        <option ${BS.objetivo==='Tonificacion'?'selected':''}>Tonificacion</option>
        <option ${BS.objetivo==='Salud general'?'selected':''}>Salud general</option>
        <option ${BS.objetivo==='Rendimiento deportivo'?'selected':''}>Rendimiento deportivo</option>
      </select>
    </div>
  </div>
  <div class="booking-nav">
    <button class="btn-back" onclick="prv()">&#8592; Atras</button>
    <button class="btn-next" onclick="valS3()">Siguiente</button>
  </div>`;
}
function valS3(){
  BS.name=document.getElementById('in').value.trim();
  BS.phone=document.getElementById('ip').value.trim();
  BS.email=document.getElementById('ie').value.trim();
  if(!BS.name||!BS.phone||!BS.email){alert('Completa todos los campos requeridos (*)');return;}
  nxt();
}

/* STEP 4 */
function s4(){
  const pl=PLANS[BS.plan];
  const inscExtra=BS.plan!=='inscripcion'?25:0;
  const total=pl.price+inscExtra;
  return`<div class="panel-title">Resumen y Pago</div>
  <div class="order-box">
    <div class="order-title">Resumen de Reserva</div>
    <div class="order-row"><span>Plan</span><span>${pl.name}</span></div>
    <div class="order-row"><span>Fecha</span><span>${fDate(BS.date)} — ${BS.time}</span></div>
    <div class="order-row"><span>Nombre</span><span>${BS.name}</span></div>
    <div class="order-row"><span>${pl.name}</span><span>Q${pl.price}</span></div>
    ${inscExtra?`<div class="order-row"><span>Inscripcion (unica vez)</span><span>Q${inscExtra}</span></div>`:''}
    <div class="order-row total"><span>Total</span><span>Q${total}</span></div>
  </div>
  <div class="panel-title" style="margin-bottom:1rem">Metodo de Pago</div>
  <div class="pay-methods">
    <div class="pay-opt${BS.payMethod==='efectivo'?' sel':''}" onclick="pickPay('efectivo',this)">
      <span class="pay-icon">[ $ ]</span>Efectivo en caja
    </div>
    <div class="pay-opt${BS.payMethod==='transferencia'?' sel':''}" onclick="pickPay('transferencia',this)">
      <span class="pay-icon">[ B ]</span>Transferencia
    </div>
    <div class="pay-opt${BS.payMethod==='tarjeta'?' sel':''}" onclick="pickPay('tarjeta',this)">
      <span class="pay-icon">[ C ]</span>Tarjeta
    </div>
  </div>
  <div id="payDetail"></div>
  <p class="security-note">Reserva protegida. El pago en efectivo/transferencia se confirma al presentarte el dia de la cita.</p>
  <div class="booking-nav">
    <button class="btn-back" onclick="prv()">&#8592; Atras</button>
    <button class="btn-next" id="btnConf" onclick="confirmar()" ${!BS.payMethod?'disabled':''}>Confirmar Reserva</button>
  </div>`;
}
function pickPay(m,el){
  BS.payMethod=m;
  document.querySelectorAll('.pay-opt').forEach(e=>e.classList.remove('sel'));
  el.classList.add('sel');
  document.getElementById('btnConf').removeAttribute('disabled');
  const d=document.getElementById('payDetail');
  if(m==='transferencia'){
    d.innerHTML=`<div class="info-bar" style="margin-top:1rem;flex-direction:column;gap:.3rem">
      <strong>Datos para transferencia bancaria</strong>
      <span>Banco: _______________</span>
      <span>Cuenta: _______________</span>
      <span style="color:rgba(200,230,255,.35);font-size:.72rem">Presenta comprobante el dia de tu cita</span>
    </div>`;
  }else if(m==='tarjeta'){
    d.innerHTML=`<div class="form-grid" style="margin-top:1rem">
      <div class="fg full"><label class="flbl">Numero de tarjeta</label><input class="finp" placeholder="• • • •  • • • •  • • • •  • • • •" maxlength="19"></div>
      <div class="fg"><label class="flbl">Vencimiento</label><input class="finp" placeholder="MM/AA" maxlength="5"></div>
      <div class="fg"><label class="flbl">CVV</label><input class="finp" placeholder="• • •" maxlength="3" type="password"></div>
      <p style="grid-column:1/-1;font-family:'Share Tech Mono',monospace;font-size:.62rem;color:rgba(200,230,255,.3);letter-spacing:1px">Datos cifrados — Solo demo</p>
    </div>`;
  }else{
    d.innerHTML=`<div class="info-bar" style="margin-top:1rem">Pagaras en caja el dia de tu cita. Por favor llega 10 minutos antes de tu horario agendado.</div>`;
  }
}
function confirmar(){
  const btn=document.getElementById('btnConf');
  btn.textContent='Procesando...';btn.disabled=true;

  /* Enviar a PHP vía fetch */
  const data=new FormData();
  data.append('accion','cita');
  data.append('nombre',BS.name);
  data.append('correo',BS.email);
  data.append('telefono',BS.phone);
  data.append('plan',PLANS[BS.plan].name);
  data.append('fecha',BS.date);
  data.append('hora',BS.time);
  data.append('metodo_pago',BS.payMethod);
  data.append('objetivo',BS.objetivo);
  data.append('edad',BS.edad);

  fetch('index.php',{method:'POST',body:data})
    .then(r=>r.json())
    .then(res=>{
      if(res.ok){BS.confirm=res.confirmacion;}
      BS.step=5;renderStep();
    })
    .catch(()=>{BS.step=5;renderStep();});
}

/* SUCCESS */
function sOk(){
  const pl=PLANS[BS.plan];
  const cf=BS.confirm||('MFC-'+Math.random().toString(36).substr(2,6).toUpperCase());
  return`<div class="success-scr">
    <div class="success-mark"><span>OK</span></div>
    <div class="success-title">Reserva Confirmada</div>
    <p style="color:rgba(200,230,255,.55);font-size:.9rem;margin-bottom:1.5rem;font-family:'Rajdhani',sans-serif">
      Tu cita ha sido agendada exitosamente. Te esperamos en Mayan Fitness Center.
    </p>
    <div class="success-details">
      <div class="suc-row"><strong>Confirmacion</strong><span style="color:var(--cyan);font-family:'Share Tech Mono',monospace">${cf}</span></div>
      <div class="suc-row"><strong>Nombre</strong><span>${BS.name}</span></div>
      <div class="suc-row"><strong>Plan</strong><span>${pl.name} — Q${pl.price}</span></div>
      <div class="suc-row"><strong>Fecha</strong><span>${fDate(BS.date)}</span></div>
      <div class="suc-row"><strong>Hora</strong><span>${BS.time}</span></div>
      <div class="suc-row"><strong>Pago</strong><span>${BS.payMethod}</span></div>
      <div class="suc-row"><strong>Contacto</strong><span>${BS.email}</span></div>
    </div>
    <div class="info-bar">Calle Real del Tejar, frente iglesia Betesda, El Tejar, Chimaltenango. Presenta tu numero de confirmacion.</div>
    <button class="btn-primary" style="clip-path:none;margin-top:1rem" onclick="resetBS()">Nueva Reserva</button>
  </div>`;
}
function resetBS(){
  BS={step:1,plan:null,date:null,time:null,name:'',email:'',phone:'',objetivo:'',edad:0,payMethod:null,calM:new Date().getMonth(),calY:new Date().getFullYear()};
  renderStep();
}

/* Helpers */
function fDate(str){
  if(!str)return'';
  const[y,m,d]=str.split('-').map(Number);
  const MN=['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
  const DN=['Dom','Lun','Mar','Mie','Jue','Vie','Sab'];
  const dt=new Date(y,m-1,d);
  return`${DN[dt.getDay()]} ${d} ${MN[m-1]} ${y}`;
}
function nxt(){if(BS.step<5){BS.step++;renderStep();document.getElementById('agenda').scrollIntoView({behavior:'smooth'});}}
function prv(){if(BS.step>1){BS.step--;renderStep();}}

/* Init */
renderStep();
</script>
</body>
</html>