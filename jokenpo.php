<?php
session_start();

if (!isset($_SESSION['placar'])) {
    $_SESSION['placar'] = ['jogador' => 0, 'computador' => 0, 'empate' => 0];
}

$emojis = ['Pedra' => '🪨', 'Papel' => '📄', 'Tesoura' => '✂️'];
$opcoes = [1 => 'Pedra', 2 => 'Papel', 3 => 'Tesoura'];

function comparar(string $j, string $c): string {
    if ($j === $c) return 'empate';
    $vence = ['Pedra' => 'Tesoura', 'Tesoura' => 'Papel', 'Papel' => 'Pedra'];
    return $vence[$j] === $c ? 'vitoria' : 'derrota';
}

$resultado = $jogador_esc = $pc_esc = null;
$msg = $classe_res = '';

if (isset($_POST['reset'])) {
    $_SESSION['placar'] = ['jogador' => 0, 'computador' => 0, 'empate' => 0];
    header('Location: ' . $_SERVER['PHP_SELF']); exit;
}

if (isset($_POST['escolha']) && in_array($_POST['escolha'], array_values($opcoes))) {
    $jogador_esc = $_POST['escolha'];
    $pc_esc      = $opcoes[rand(1, 3)];
    $resultado   = comparar($jogador_esc, $pc_esc);
    switch ($resultado) {
        case 'vitoria': $_SESSION['placar']['jogador']++;    $msg = '🎉 Você venceu!';          $classe_res = 'vitoria'; break;
        case 'derrota': $_SESSION['placar']['computador']++; $msg = '💀 O computador venceu!';  $classe_res = 'derrota'; break;
        case 'empate':  $_SESSION['placar']['empate']++;     $msg = '🤝 Empate!';               $classe_res = 'empate';  break;
    }
}

$placar = $_SESSION['placar'];

/* ═══════════════════════════════════════════════════════════════
   SVGs das mãos — desenhados inline, sem dependência externa
   Cada função retorna um SVG completo da mão correspondente.
   $flip=true espelha horizontalmente (lado da CPU).
═══════════════════════════════════════════════════════════════ */
function svgPedra(bool $flip = false): string {
    $t = $flip ? 'transform="scale(-1,1) translate(-160,0)"' : '';
    return <<<SVG
<svg viewBox="0 0 160 180" xmlns="http://www.w3.org/2000/svg" $t>
  <!-- punho -->
  <rect x="30" y="90" width="100" height="75" rx="18" ry="18" fill="#FDDBB4" stroke="#C8956C" stroke-width="3"/>
  <!-- nós dos dedos -->
  <ellipse cx="55"  cy="93" rx="13" ry="10" fill="#F5C89A" stroke="#C8956C" stroke-width="2"/>
  <ellipse cx="80"  cy="90" rx="13" ry="10" fill="#F5C89A" stroke="#C8956C" stroke-width="2"/>
  <ellipse cx="105" cy="93" rx="13" ry="10" fill="#F5C89A" stroke="#C8956C" stroke-width="2"/>
  <!-- polegar -->
  <ellipse cx="33"  cy="110" rx="11" ry="16" fill="#FDDBB4" stroke="#C8956C" stroke-width="2.5" transform="rotate(-20 33 110)"/>
  <!-- linha palma -->
  <path d="M40 130 Q80 140 120 130" fill="none" stroke="#C8956C" stroke-width="1.5" opacity=".5"/>
  <!-- sombra base -->
  <ellipse cx="80" cy="168" rx="42" ry="7" fill="rgba(0,0,0,.18)"/>
</svg>
SVG;
}

function svgPapel(bool $flip = false): string {
    $t = $flip ? 'transform="scale(-1,1) translate(-160,0)"' : '';
    return <<<SVG
<svg viewBox="0 0 160 200" xmlns="http://www.w3.org/2000/svg" $t>
  <!-- palma -->
  <rect x="35" y="100" width="90" height="75" rx="14" ry="14" fill="#FDDBB4" stroke="#C8956C" stroke-width="3"/>
  <!-- dedo mindinho -->
  <rect x="108" y="55" width="22" height="60" rx="11" ry="11" fill="#FDDBB4" stroke="#C8956C" stroke-width="2.5"/>
  <!-- dedo anelar -->
  <rect x="83"  y="42" width="22" height="72" rx="11" ry="11" fill="#FDDBB4" stroke="#C8956C" stroke-width="2.5"/>
  <!-- dedo médio -->
  <rect x="58"  y="38" width="22" height="78" rx="11" ry="11" fill="#FDDBB4" stroke="#C8956C" stroke-width="2.5"/>
  <!-- dedo indicador -->
  <rect x="33"  y="42" width="22" height="72" rx="11" ry="11" fill="#FDDBB4" stroke="#C8956C" stroke-width="2.5"/>
  <!-- polegar -->
  <ellipse cx="24" cy="118" rx="12" ry="18" fill="#FDDBB4" stroke="#C8956C" stroke-width="2.5" transform="rotate(-15 24 118)"/>
  <!-- linha palma -->
  <path d="M42 130 Q80 143 118 130" fill="none" stroke="#C8956C" stroke-width="1.5" opacity=".5"/>
  <!-- sombra base -->
  <ellipse cx="80" cy="178" rx="42" ry="7" fill="rgba(0,0,0,.18)"/>
</svg>
SVG;
}

function svgTesoura(bool $flip = false): string {
    $t = $flip ? 'transform="scale(-1,1) translate(-160,0)"' : '';
    return <<<SVG
<svg viewBox="0 0 160 200" xmlns="http://www.w3.org/2000/svg" $t>
  <!-- palma + dedos fechados -->
  <rect x="35" y="105" width="90" height="72" rx="14" ry="14" fill="#FDDBB4" stroke="#C8956C" stroke-width="3"/>
  <!-- anelar fechado (nó) -->
  <ellipse cx="105" cy="108" rx="13" ry="10" fill="#F5C89A" stroke="#C8956C" stroke-width="2"/>
  <!-- mindinho fechado (nó) -->
  <ellipse cx="118" cy="113" rx="10" ry="8"  fill="#F5C89A" stroke="#C8956C" stroke-width="2"/>
  <!-- dedo médio (aberto) -->
  <rect x="58" y="40" width="22" height="80" rx="11" ry="11" fill="#FDDBB4" stroke="#C8956C" stroke-width="2.5"/>
  <!-- dedo indicador (aberto) -->
  <rect x="33" y="40" width="22" height="80" rx="11" ry="11" fill="#FDDBB4" stroke="#C8956C" stroke-width="2.5"/>
  <!-- abertura entre os dois dedos abertos -->
  <line x1="55" y1="80" x2="58" y2="80" stroke="#C8956C" stroke-width="1" opacity=".4"/>
  <!-- polegar -->
  <ellipse cx="24" cy="124" rx="12" ry="18" fill="#FDDBB4" stroke="#C8956C" stroke-width="2.5" transform="rotate(-15 24 124)"/>
  <!-- linha palma -->
  <path d="M42 135 Q80 148 118 135" fill="none" stroke="#C8956C" stroke-width="1.5" opacity=".5"/>
  <!-- sombra base -->
  <ellipse cx="80" cy="180" rx="42" ry="7" fill="rgba(0,0,0,.18)"/>
</svg>
SVG;
}

function svgMao(string $opcao, bool $flip = false): string {
    return match($opcao) {
        'Pedra'   => svgPedra($flip),
        'Papel'   => svgPapel($flip),
        'Tesoura' => svgTesoura($flip),
        default   => ''
    };
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jo-Ken-Pô</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Boogaloo&family=Nunito:wght@400;600;700;900&display=swap');

:root {
  --bg:     #0d0d1a;
  --panel:  #161628;
  --border: #2a2a4a;
  --neon:   #00f5ff;
  --pink:   #ff2d78;
  --yellow: #ffe600;
  --green:  #00e676;
  --radius: 14px;
  --glow-n: 0 0 14px #00f5ff88, 0 0 32px #00f5ff33;
  --glow-p: 0 0 14px #ff2d7888, 0 0 32px #ff2d7833;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: 'Nunito', sans-serif;
  background: var(--bg);
  color: #e0e0ff;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 1.5rem 1rem 3rem;
}

/* ── Título ── */
.titulo {
  font-family: 'Boogaloo', cursive;
  font-size: clamp(2.4rem, 7vw, 4rem);
  letter-spacing: .06em;
  text-align: center;
  margin-bottom: .2rem;
  background: linear-gradient(90deg, var(--neon), var(--pink), var(--yellow));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  filter: drop-shadow(0 0 8px #00f5ff55);
}
.subtitulo {
  text-align: center;
  font-size: .9rem;
  color: #6677aa;
  margin-bottom: 1.8rem;
  letter-spacing: .1em;
  text-transform: uppercase;
}

/* ── Placar ── */
.placar {
  display: flex;
  gap: .6rem;
  margin-bottom: 1.8rem;
  flex-wrap: wrap;
  justify-content: center;
}
.placar-item {
  background: var(--panel);
  border: 1px solid var(--border);
  border-radius: 10px;
  padding: .6rem 1.2rem;
  text-align: center;
  min-width: 90px;
}
.placar-item .p-label {
  font-size: .65rem;
  text-transform: uppercase;
  letter-spacing: .1em;
  color: #556;
  margin-bottom: .2rem;
}
.placar-item .p-num { font-family: 'Boogaloo', cursive; font-size: 2rem; line-height: 1; }
.placar-item.jogador .p-num { color: var(--neon);   text-shadow: var(--glow-n); }
.placar-item.empate  .p-num { color: var(--yellow); }
.placar-item.pc      .p-num { color: var(--pink);   text-shadow: var(--glow-p); }

/* ── Arena ── */
.arena {
  width: 100%;
  max-width: 700px;
  background: var(--panel);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
  margin-bottom: 1.6rem;
}
.arena-topo {
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  align-items: center;
  gap: .5rem;
  padding: 1.4rem 1.5rem;
  border-bottom: 1px solid var(--border);
}
.lado {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: .6rem;
}
.lado-titulo {
  font-size: .7rem;
  text-transform: uppercase;
  letter-spacing: .12em;
  color: #556;
}

/* ── Moldura da mão ── */
.mao-frame {
  width: 140px;
  height: 140px;
  border-radius: 50%;
  background: #0d0d22;
  border: 3px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  position: relative;
  transition: border-color .3s, box-shadow .3s;
}
.mao-frame svg {
  width: 90%;
  height: 90%;
  filter: drop-shadow(0 4px 8px rgba(0,0,0,.5));
}
/* placeholder enquanto não jogou */
.mao-frame .placeholder-emoji {
  font-size: 3.2rem;
  opacity: .2;
  user-select: none;
}

/* cores por lado */
.lado.jogador .mao-frame { border-color: var(--neon); box-shadow: var(--glow-n); }
.lado.pc      .mao-frame { border-color: var(--pink);  box-shadow: var(--glow-p); }

/* ── animação entrada da mão ── */
@keyframes reveal {
  0%   { transform: scale(.4) rotate(-15deg); opacity: 0; }
  70%  { transform: scale(1.08) rotate(3deg); }
  100% { transform: scale(1)   rotate(0deg);  opacity: 1; }
}
.mao-frame.animada svg { animation: reveal .45s cubic-bezier(.34,1.56,.64,1) both; }

.lado-nome {
  font-size: .9rem;
  font-weight: 700;
  color: #99aacc;
  letter-spacing: .04em;
}

.vs { font-family: 'Boogaloo', cursive; font-size: 2rem; color: var(--yellow); text-align: center; line-height: 1; }

/* ── Banner resultado ── */
.resultado-banner {
  padding: 1rem 1.5rem;
  text-align: center;
  font-family: 'Boogaloo', cursive;
  font-size: 1.5rem;
  letter-spacing: .05em;
  display: none;
}
.resultado-banner.ativo   { display: block; animation: pop-in .4s ease both; }
.resultado-banner.vitoria { background: #00251a; color: var(--green);  border-top: 2px solid var(--green);  }
.resultado-banner.derrota { background: #1f0010; color: var(--pink);   border-top: 2px solid var(--pink);   }
.resultado-banner.empate  { background: #1a1800; color: var(--yellow); border-top: 2px solid var(--yellow); }
.detalhe-jogadas { font-family: 'Nunito', sans-serif; font-size: .85rem; font-weight: 600; color: #6677aa; margin-top: .3rem; }

/* ── Escolhas ── */
.escolhas {
  width: 100%;
  max-width: 700px;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: .8rem;
  margin-bottom: 1.2rem;
}
.btn-escolha {
  background: var(--panel);
  border: 2px solid var(--border);
  border-radius: var(--radius);
  padding: .9rem .5rem .7rem;
  color: #c0c8e8;
  font-family: 'Boogaloo', cursive;
  font-size: 1.1rem;
  letter-spacing: .04em;
  cursor: pointer;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: .4rem;
  transition: border-color .18s, transform .15s, box-shadow .18s;
}
/* miniatura SVG dentro do botão */
.btn-escolha .mao-mini {
  width: 64px;
  height: 64px;
  background: #0d0d22;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 2px solid #2a2a4a;
  transition: border-color .18s, box-shadow .18s;
  overflow: hidden;
}
.btn-escolha .mao-mini svg { width: 85%; height: 85%; }
.btn-escolha:hover {
  border-color: var(--neon);
  box-shadow: var(--glow-n);
  transform: translateY(-3px);
  color: var(--neon);
}
.btn-escolha:hover .mao-mini { border-color: var(--neon); box-shadow: 0 0 8px #00f5ff66; }
.btn-escolha:active { transform: translateY(0); }

/* ── Ações ── */
.acoes { display: flex; gap: .8rem; flex-wrap: wrap; justify-content: center; }
.btn-jogar-de-novo {
  background: linear-gradient(135deg, #00c8ff 0%, #0065ff 100%);
  color: #fff;
  border: none;
  border-radius: 50px;
  padding: .75rem 2.2rem;
  font-family: 'Boogaloo', cursive;
  font-size: 1.1rem;
  letter-spacing: .06em;
  cursor: pointer;
  box-shadow: 0 4px 16px #0065ff44;
  transition: transform .15s, box-shadow .15s;
  text-transform: uppercase;
}
.btn-jogar-de-novo:hover { transform: translateY(-2px); box-shadow: 0 7px 22px #0065ff66; }
.btn-reset {
  background: transparent;
  border: 2px solid #2a2a4a;
  color: #6677aa;
  border-radius: 50px;
  padding: .7rem 1.5rem;
  font-family: 'Nunito', sans-serif;
  font-size: .85rem;
  font-weight: 700;
  cursor: pointer;
  transition: border-color .18s, color .18s;
  text-transform: uppercase;
  letter-spacing: .08em;
}
.btn-reset:hover { border-color: var(--pink); color: var(--pink); }

/* ── Animações ── */
@keyframes pop-in {
  0%   { transform: scale(.6); opacity: 0; }
  70%  { transform: scale(1.06); }
  100% { transform: scale(1); opacity: 1; }
}
@keyframes shake {
  0%,100% { transform: translateX(0); }
  20% { transform: translateX(-7px); }
  40% { transform: translateX(7px); }
  60% { transform: translateX(-4px); }
  80% { transform: translateX(4px); }
}
.mao-frame.sacudir { animation: shake .55s .1s ease; }

@media (max-width: 500px) {
  .mao-frame { width: 100px; height: 100px; }
  .vs { font-size: 1.4rem; }
  .arena-topo { padding: .8rem; }
  .btn-escolha .mao-mini { width: 50px; height: 50px; }
}
</style>
</head>
<body>

<h1 class="titulo">Jo-Ken-Pô!</h1>
<p class="subtitulo">Pedra &nbsp;·&nbsp; Papel &nbsp;·&nbsp; Tesoura</p>

<!-- PLACAR -->
<div class="placar">
  <div class="placar-item jogador">
    <div class="p-label">Você</div>
    <div class="p-num"><?= $placar['jogador'] ?></div>
  </div>
  <div class="placar-item empate">
    <div class="p-label">Empate</div>
    <div class="p-num"><?= $placar['empate'] ?></div>
  </div>
  <div class="placar-item pc">
    <div class="p-label">CPU</div>
    <div class="p-num"><?= $placar['computador'] ?></div>
  </div>
</div>

<!-- ARENA -->
<div class="arena">
  <div class="arena-topo">

    <!-- Lado do jogador -->
    <div class="lado jogador">
      <span class="lado-titulo">Você</span>
      <div class="mao-frame <?= $jogador_esc ? 'animada' : '' ?>">
        <?php if ($jogador_esc): ?>
          <?= svgMao($jogador_esc, false) ?>
        <?php else: ?>
          <span class="placeholder-emoji">🤔</span>
        <?php endif; ?>
      </div>
      <span class="lado-nome">
        <?= $jogador_esc ? ($emojis[$jogador_esc] . ' ' . $jogador_esc) : '— escolha —' ?>
      </span>
    </div>

    <div class="vs">VS</div>

    <!-- Lado da CPU -->
    <div class="lado pc">
      <span class="lado-titulo">CPU</span>
      <div class="mao-frame <?= $pc_esc ? 'animada' : '' ?> <?= $classe_res === 'derrota' ? 'sacudir' : '' ?>">
        <?php if ($pc_esc): ?>
          <?= svgMao($pc_esc, true) ?>
        <?php else: ?>
          <span class="placeholder-emoji">🤖</span>
        <?php endif; ?>
      </div>
      <span class="lado-nome">
        <?= $pc_esc ? ($emojis[$pc_esc] . ' ' . $pc_esc) : '— aguarda —' ?>
      </span>
    </div>

  </div><!-- /arena-topo -->

  <!-- Banner resultado -->
  <div class="resultado-banner <?= $classe_res ?> <?= $resultado ? 'ativo' : '' ?>">
    <?= $msg ?>
    <?php if ($jogador_esc && $pc_esc): ?>
      <div class="detalhe-jogadas">
        <?= $emojis[$jogador_esc] ?> <?= $jogador_esc ?> &nbsp;vs&nbsp; <?= $emojis[$pc_esc] ?> <?= $pc_esc ?>
      </div>
    <?php endif; ?>
  </div>
</div><!-- /arena -->

<!-- ESCOLHAS ou AÇÕES -->
<?php if (!$resultado): ?>

  <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
    <div class="escolhas">
      <?php foreach ($opcoes as $opt): ?>
        <button type="submit" name="escolha" value="<?= $opt ?>" class="btn-escolha">
          <div class="mao-mini"><?= svgMao($opt) ?></div>
          <?= $emojis[$opt] ?> <?= $opt ?>
        </button>
      <?php endforeach; ?>
    </div>
  </form>

<?php else: ?>

  <div class="acoes">
    <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" style="text-decoration:none">
      <button type="button" class="btn-jogar-de-novo">▶ Jogar de Novo</button>
    </a>
    <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
      <input type="hidden" name="reset" value="1">
      <button type="submit" class="btn-reset">🗑 Zerar Placar</button>
    </form>
  </div>

<?php endif; ?>

</body>
</html>