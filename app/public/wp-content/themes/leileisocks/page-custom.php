<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>

<main class="lls-custom-page">

  <div class="lls-custom-header">
    <p class="lls-custom-eyebrow">Design Studio</p>
    <h1 class="lls-custom-title">Design Your Custom Socks</h1>
    <p class="lls-custom-sub">Paint your idea pixel by pixel — our team will bring it to life.</p>
  </div>

  <div class="lls-painter-wrap">

    <div class="lls-painter-toolbar">

      <div class="lls-tool-group">
        <button class="lls-tool-btn active" id="lls-tool-pencil" title="Pencil — always 1×1, crisp single pixel">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>
          <span>Pencil</span>
        </button>
        <button class="lls-tool-btn" id="lls-tool-pen" title="Pen — square block, size adjustable">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
          <span>Pen</span>
        </button>
        <button class="lls-tool-btn" id="lls-tool-brush" title="Brush — circular shape, size adjustable">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><path d="M9.06 11.9l8.07-8.06a2.85 2.85 0 1 1 4.03 4.03l-8.06 8.08"/><path d="M7.07 14.94c-1.66 0-3 1.35-3 3.02 0 1.33-2.5 1.52-2 2.02 1 1 2.48 1.02 3.5 1.02 2.2 0 4-1.8 4-4.04 0-1.16-.94-2.02-2.5-2.02z"/></svg>
          <span>Brush</span>
        </button>
        <button class="lls-tool-btn" id="lls-tool-spray" title="Spray — random scatter">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><path d="M3 3h.01M7 3h.01M11 3h.01M3 7h.01M7 7h.01M11 7h.01"/><rect x="1" y="11" width="10" height="10" rx="1"/><path d="M15 3h.01M19 3h.01M15 7h.01M19 7h.01"/></svg>
          <span>Spray</span>
        </button>
        <button class="lls-tool-btn" id="lls-tool-line" title="Line — click and drag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><line x1="5" y1="19" x2="19" y2="5"/></svg>
          <span>Line</span>
        </button>
        <button class="lls-tool-btn" id="lls-tool-rect" title="Rectangle — click and drag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><rect x="3" y="3" width="18" height="18" rx="0"/></svg>
          <span>Rect</span>
        </button>
        <button class="lls-tool-btn" id="lls-tool-circle" title="Circle/Ellipse — click and drag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><circle cx="12" cy="12" r="9"/></svg>
          <span>Circle</span>
        </button>
        <button class="lls-tool-btn" id="lls-tool-erase" title="Eraser">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><path d="M20 20H7L3 16l13-13 7 7-3 3"/><path d="M6.5 17.5l4-4"/></svg>
          <span>Eraser</span>
        </button>
      </div>



      <div class="lls-tool-group" id="lls-size-group">
        <label class="lls-tool-label">Size
          <input type="range" id="lls-pencil-size" min="1" max="4" step="1" value="1" style="width:80px;accent-color:var(--c-primary);">
          <span id="lls-pencil-size-val">1</span>
        </label>
      </div>

      <div class="lls-tool-group lls-tool-actions">
        <button class="lls-action-btn" id="lls-undo">↩ Undo</button>
        <button class="lls-action-btn" id="lls-clear">🗑 Clear</button>
        <button class="lls-action-btn lls-action-primary" id="lls-save">⬇ Save</button>
      </div>

    </div>

    <div class="lls-canvas-outer">
      <div class="lls-zoom-controls">
        <span class="lls-tool-label" style="font-size:0.78rem;font-weight:600;color:#555;">Color</span>
        <input type="color" id="lls-color-pick-2" value="#000000" title="Colour picker">
        <div class="lls-palette lls-palette-inline">
          <?php
          $colours = ['#000000','#ffffff','#ef233c','#ff6b35','#f9c74f','#43aa8b','#277da1','#9b5de5','#f15bb5','#8B4513','#888888','#cccccc'];
          foreach ( $colours as $c ) : ?>
            <button class="lls-swatch" style="background:<?php echo esc_attr($c); ?>" data-color="<?php echo esc_attr($c); ?>"></button>
          <?php endforeach; ?>
        </div>
        <select id="lls-grid-size-2">
          <option value="144" selected>144 × 144</option>
          <option value="168">168 × 168</option>
        </select>
        <button class="lls-action-btn lls-icon-btn" id="lls-zoom-in" title="Zoom In"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg></button>
        <button class="lls-action-btn lls-icon-btn" id="lls-zoom-out" title="Zoom Out"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="8" y1="11" x2="14" y2="11"/></svg></button>
      </div>
      <div class="lls-canvas-wrap">
        <canvas id="lls-canvas"></canvas>
      </div>
    </div>

  </div>

  <!-- Clear confirmation modal -->
  <div id="lls-clear-modal" class="lls-modal-overlay" style="display:none;">
    <div class="lls-modal">
      <p class="lls-modal-title">Clear canvas?</p>
      <p class="lls-modal-body">This will erase everything you've drawn. This can't be undone.</p>
      <div class="lls-modal-actions">
        <button class="lls-action-btn" id="lls-clear-cancel">Cancel</button>
        <button class="lls-action-btn lls-action-primary" id="lls-clear-confirm">Clear</button>
      </div>
    </div>
  </div>

  <div class="lls-custom-cta">
    <p>Happy with your design? Share it with us and we'll make it happen.</p>
    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary">Send Your Design</a>
  </div>

</main>

<style>
.lls-custom-page { max-width: 1100px; margin: 0 auto; padding: 60px 24px 80px; }
.lls-custom-eyebrow { font-size: 0.75rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: var(--c-primary); margin: 0 0 8px; }
.lls-custom-title { font-family: var(--font-head); font-size: 2.4rem; font-weight: 900; color: var(--c-dark); margin: 0 0 10px; }
.lls-custom-sub { color: #555; margin: 0 0 32px; }

.lls-painter-wrap { display: flex; flex-direction: column; border: 1.5px solid #e0e0e0; overflow: hidden; }

/* Toolbar */
.lls-painter-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 20px; padding: 12px 16px; background: #f7f7f7; border-bottom: 1.5px solid #e0e0e0; }
.lls-tool-group { display: flex; align-items: center; gap: 8px; }
.lls-tool-btn { display: flex; flex-direction: column; align-items: center; gap: 3px; padding: 7px 10px; background: #fff; border: 1.5px solid #ddd; border-radius: 6px; cursor: pointer; font-size: 0.65rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #555; transition: all 0.15s; }
.lls-tool-btn:hover { border-color: var(--c-primary); color: var(--c-primary); }
.lls-tool-btn.active { background: var(--c-primary); border-color: var(--c-primary); color: #fff; }
.lls-tool-btn.active svg { stroke: #fff; fill: #fff; }
.lls-tool-label { display: flex; align-items: center; gap: 8px; font-size: 0.78rem; font-weight: 600; color: #555; }
input[type="color"] { width: 36px; height: 36px; border: 1.5px solid #ddd; border-radius: 4px; padding: 2px; cursor: pointer; background: none; }
select { padding: 6px 8px; border: 1.5px solid #ddd; border-radius: 6px; font-size: 0.78rem; font-weight: 600; background: #fff; cursor: pointer; color: #555; }

/* Palette */
.lls-palette { flex-wrap: wrap; gap: 5px; }
.lls-swatch { width: 22px; height: 22px; border-radius: 50%; border: 2px solid #ddd; cursor: pointer; transition: transform 0.1s, border-color 0.1s; }
.lls-swatch:hover { transform: scale(1.2); border-color: #999; }
.lls-swatch.active { border-color: var(--c-dark); transform: scale(1.15); }

/* Action buttons */
.lls-tool-actions { margin-left: auto; }
.lls-action-btn { padding: 8px 14px; border: 1.5px solid #ddd; border-radius: 6px; background: #fff; font-size: 0.78rem; font-weight: 700; cursor: pointer; color: #555; transition: all 0.15s; }
.lls-action-btn:hover { border-color: #999; color: #333; }
.lls-icon-btn { padding: 8px; }
.lls-action-primary { background: var(--c-primary); border-color: var(--c-primary); color: #fff; }
.lls-action-primary:hover { background: var(--c-primary-dark); border-color: var(--c-primary-dark); color: #fff; }

/* Canvas */
.lls-canvas-outer { width: 100%; max-width: 900px; margin: 0 auto; }
.lls-zoom-controls { display: flex; align-items: center; gap: 6px; padding: 8px 8px 6px; justify-content: center; flex-wrap: wrap; }
.lls-palette-inline { display: flex; flex-wrap: wrap; gap: 4px; margin-right: 6px; }
.lls-canvas-wrap { background: #f0f0f0; line-height: 0; width: 100%; overflow: auto; max-height: 800px; display: flex; align-items: flex-start; justify-content: center; padding: 8px; box-sizing: border-box; }
#lls-canvas { display: block; cursor: crosshair; image-rendering: pixelated; flex-shrink: 0; }

/* CTA */
.lls-custom-cta { margin-top: 40px; text-align: center; }
.lls-custom-cta p { color: #555; margin-bottom: 16px; }

/* Clear confirmation modal */
.lls-modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 9999; display: flex; align-items: center; justify-content: center; }
.lls-modal { background: #fff; border-radius: 12px; padding: 32px 28px 24px; max-width: 360px; width: 90%; box-shadow: 0 8px 32px rgba(0,0,0,0.18); text-align: center; }
.lls-modal-title { font-size: 1.1rem; font-weight: 700; color: var(--c-dark); margin: 0 0 10px; }
.lls-modal-body { font-size: 0.88rem; color: #666; margin: 0 0 24px; line-height: 1.5; }
.lls-modal-actions { display: flex; gap: 12px; justify-content: center; }
</style>

<script>
(function () {
  var canvas = document.getElementById('lls-canvas');
  var ctx    = canvas.getContext('2d');

  var GRID   = 32;
  var CELL   = 16;
  var cols, rows;
  var wrap   = canvas.parentElement; // .lls-canvas-wrap
  var zoom   = 1;

  function calcCell() {
    var base = Math.floor((wrap.clientWidth - 16) / cols);
    if (base < 1) base = 1;
    CELL = Math.max(1, Math.round(base * zoom));
  }
  var pixels = [];  // flat array of hex colours, '' = transparent/white
  var history = [];
  var drawing = false;
  var lastCell = null;
  var tool  = 'pencil';
  var color = '#000000';

  var HEART = [
    [0,0,1,1,0,0,0,1,1,0,0],
    [0,1,1,1,1,0,1,1,1,1,0],
    [1,1,1,1,1,1,1,1,1,1,1],
    [1,1,1,1,1,1,1,1,1,1,1],
    [1,1,1,1,1,1,1,1,1,1,1],
    [0,1,1,1,1,1,1,1,1,1,0],
    [0,0,1,1,1,1,1,1,1,0,0],
    [0,0,0,1,1,1,1,1,0,0,0],
    [0,0,0,0,1,1,1,0,0,0,0],
    [0,0,0,0,0,1,0,0,0,0,0],
  ];

  var PIXEL_FONT = {
    'L': [[1,0,0],[1,0,0],[1,0,0],[1,0,0],[1,1,1]],
    'E': [[1,1,1],[1,0,0],[1,1,0],[1,0,0],[1,1,1]],
    'I': [[1,1,1],[0,1,0],[0,1,0],[0,1,0],[1,1,1]],
    ' ': [[0,0],[0,0],[0,0],[0,0],[0,0]],
    'S': [[0,1,1,1],[1,0,0,0],[0,1,1,0],[0,0,0,1],[1,1,1,0]],
    'O': [[0,1,1,0],[1,0,0,1],[1,0,0,1],[1,0,0,1],[0,1,1,0]],
    'C': [[0,1,1,0],[1,0,0,1],[1,0,0,0],[1,0,0,1],[0,1,1,0]],
    'K': [[1,0,0,1],[1,0,1,0],[1,1,0,0],[1,0,1,0],[1,0,0,1]],
  };

  function drawDefaultContent() {
    var text   = 'LEI LEI SOCKS';
    var charGap = 1;
    var FONT_H  = 5;
    var GAP     = 4;   // pixels between heart and text
    var hw = HEART[0].length, hh = HEART.length;

    // Total width of text
    var totalW = 0;
    for (var i = 0; i < text.length; i++) {
      var g = PIXEL_FONT[text[i]];
      if (g) totalW += g[0].length + (i < text.length - 1 ? charGap : 0);
    }

    // Center the whole group (heart + gap + text) vertically
    var totalH = hh + GAP + FONT_H;
    var startY = Math.floor((rows - totalH) / 2);

    // Draw heart centered horizontally
    var ox = Math.floor((cols - hw) / 2);
    for (var y = 0; y < hh; y++) {
      for (var x = 0; x < hw; x++) {
        if (HEART[y][x]) pixels[(startY + y) * cols + (ox + x)] = '#ef233c';
      }
    }

    // Draw text centered horizontally, below the heart
    var ty = startY + hh + GAP;
    var tx = Math.floor((cols - totalW) / 2);
    var cx = tx;
    for (var i = 0; i < text.length; i++) {
      var g = PIXEL_FONT[text[i]];
      if (!g) continue;
      for (var r = 0; r < g.length; r++) {
        for (var c = 0; c < g[r].length; c++) {
          if (g[r][c]) {
            var px = cx + c, py = ty + r;
            if (px >= 0 && px < cols && py >= 0 && py < rows) pixels[py * cols + px] = '#000000';
          }
        }
      }
      cx += g[0].length + charGap;
    }
  }

  function initGrid(g) {
    GRID  = g;
    cols  = GRID;
    rows  = GRID;
    pixels = new Array(cols * rows).fill('');
    history = [];
    drawDefaultContent();
    render();
  }

  function render() {
    calcCell();
    canvas.width  = cols * CELL;
    canvas.height = rows * CELL;

    // White background
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // Pixels
    for (var i = 0; i < pixels.length; i++) {
      if (!pixels[i]) continue;
      var cx = (i % cols) * CELL;
      var cy = Math.floor(i / cols) * CELL;
      ctx.fillStyle = pixels[i];
      ctx.fillRect(cx, cy, CELL, CELL);
    }

    // Grid lines
    ctx.strokeStyle = 'rgba(0,0,0,0.08)';
    ctx.lineWidth   = 0.5;
    for (var x = 0; x <= cols; x++) {
      ctx.beginPath(); ctx.moveTo(x * CELL, 0); ctx.lineTo(x * CELL, canvas.height); ctx.stroke();
    }
    for (var y = 0; y <= rows; y++) {
      ctx.beginPath(); ctx.moveTo(0, y * CELL); ctx.lineTo(canvas.width, y * CELL); ctx.stroke();
    }
  }

  function saveHistory() {
    history.push(pixels.slice());
    if (history.length > 50) history.shift();
  }

  function getCell(e) {
    var r   = canvas.getBoundingClientRect();
    var scX = canvas.width  / r.width;
    var scY = canvas.height / r.height;
    var src = e.touches ? e.touches[0] : e;
    var cx  = Math.floor(((src.clientX - r.left) * scX) / CELL);
    var cy  = Math.floor(((src.clientY - r.top)  * scY) / CELL);
    if (cx < 0 || cx >= cols || cy < 0 || cy >= rows) return null;
    return cx + cy * cols;
  }

  var pencilSize = 1;
  var sizeSlider = document.getElementById('lls-pencil-size');
  var sizeVal    = document.getElementById('lls-pencil-size-val');
  var sizeGroup  = document.getElementById('lls-size-group');

  sizeSlider.addEventListener('input', function () {
    pencilSize = parseInt(this.value);
    sizeVal.textContent = pencilSize;
  });

  var lineStart = null;
  var previewPixels = null;

  function getCellXY(e) {
    var r   = canvas.getBoundingClientRect();
    var scX = canvas.width  / r.width;
    var scY = canvas.height / r.height;
    var src = e.touches ? e.touches[0] : e;
    return {
      cx: Math.floor(((src.clientX - r.left) * scX) / CELL),
      cy: Math.floor(((src.clientY - r.top)  * scY) / CELL)
    };
  }

  function getCell(e) {
    var p = getCellXY(e);
    if (p.cx < 0 || p.cx >= cols || p.cy < 0 || p.cy >= rows) return null;
    return p.cx + p.cy * cols;
  }

  function paintAt(cx, cy, size, col) {
    var half = Math.floor(size / 2);
    for (var dy = -half; dy <= half; dy++) {
      for (var dx = -half; dx <= half; dx++) {
        var nx = cx + dx, ny = cy + dy;
        if (nx < 0 || nx >= cols || ny < 0 || ny >= rows) continue;
        pixels[nx + ny * cols] = col;
      }
    }
  }

  function paintCell(e) {
    var p = getCellXY(e);
    if (p.cx < 0 || p.cx >= cols || p.cy < 0 || p.cy >= rows) return;
    var col = (tool === 'erase') ? '' : color;

    if (tool === 'pencil') {
      // Pixel-perfect: exactly 1 cell, no variation
      pixels[p.cx + p.cy * cols] = col;

    } else if (tool === 'pen') {
      // Hard marker: solid square, every pixel fully filled
      paintAt(p.cx, p.cy, pencilSize, col);

    } else if (tool === 'brush') {
      // Bristle texture: circular area with ~35% random pixel skip
      // so each stroke looks organic and painted, not solid
      var r = pencilSize;
      for (var dy = -r; dy <= r; dy++) {
        for (var dx = -r; dx <= r; dx++) {
          if (dx * dx + dy * dy <= r * r + r * 0.6 && Math.random() > 0.35) {
            var nx = p.cx + dx, ny = p.cy + dy;
            if (nx >= 0 && nx < cols && ny >= 0 && ny < rows) pixels[nx + ny * cols] = col;
          }
        }
      }

    } else if (tool === 'spray') {
      // Wide random scatter well outside the cursor
      var spread = pencilSize * 4 + 3;
      for (var i = 0; i < 12; i++) {
        var nx = p.cx + Math.round((Math.random() - 0.5) * spread);
        var ny = p.cy + Math.round((Math.random() - 0.5) * spread);
        if (nx >= 0 && nx < cols && ny >= 0 && ny < rows) pixels[nx + ny * cols] = color;
      }

    } else {
      // Erase — square block
      paintAt(p.cx, p.cy, pencilSize, col);
    }
    render();
  }

  function plotLine(x0, y0, x1, y1, col, target) {
    var dx = Math.abs(x1 - x0), sx = x0 < x1 ? 1 : -1;
    var dy = -Math.abs(y1 - y0), sy = y0 < y1 ? 1 : -1;
    var err = dx + dy;
    while (true) {
      if (x0 >= 0 && x0 < cols && y0 >= 0 && y0 < rows) target[x0 + y0 * cols] = col;
      if (x0 === x1 && y0 === y1) break;
      var e2 = 2 * err;
      if (e2 >= dy) { err += dy; x0 += sx; }
      if (e2 <= dx) { err += dx; y0 += sy; }
    }
  }

  function plotCircle(x0, y0, x1, y1, col, target) {
    var cx = (x0 + x1) / 2, cy = (y0 + y1) / 2;
    var rx = Math.abs(x1 - x0) / 2, ry = Math.abs(y1 - y0) / 2;
    var r  = Math.max(rx, ry);
    var steps = Math.max(Math.ceil(2 * Math.PI * r * 1.5), 60);
    for (var i = 0; i <= steps; i++) {
      var angle = (2 * Math.PI * i) / steps;
      var px = Math.round(cx + rx * Math.cos(angle));
      var py = Math.round(cy + ry * Math.sin(angle));
      if (px >= 0 && px < cols && py >= 0 && py < rows) target[px + py * cols] = col;
    }
  }

  function plotRect(x0, y0, x1, y1, col, target) {
    var lx = Math.min(x0, x1), rx = Math.max(x0, x1);
    var ty = Math.min(y0, y1), by = Math.max(y0, y1);
    for (var x = lx; x <= rx; x++) {
      if (ty >= 0 && ty < rows) { target[x + ty * cols] = col; }
      if (by >= 0 && by < rows) { target[x + by * cols] = col; }
    }
    for (var y = ty; y <= by; y++) {
      if (lx >= 0 && lx < cols) { target[lx + y * cols] = col; }
      if (rx >= 0 && rx < cols) { target[rx + y * cols] = col; }
    }
  }

  function onStart(e) {
    e.preventDefault();
    drawing = true;
    lastCell = null;
    var p = getCellXY(e);
    if (tool === 'line' || tool === 'rect' || tool === 'circle') {
      saveHistory();
      lineStart = { cx: p.cx, cy: p.cy };
      previewPixels = pixels.slice();
      return;
    }
    saveHistory();
    paintCell(e);
  }

  function onMove(e) {
    e.preventDefault();
    if (!drawing) return;
    if (tool === 'line' || tool === 'rect' || tool === 'circle') {
      var p   = getCellXY(e);
      pixels  = previewPixels.slice();
      var col = color;
      if      (tool === 'line')   plotLine(lineStart.cx, lineStart.cy, p.cx, p.cy, col, pixels);
      else if (tool === 'rect')   plotRect(lineStart.cx, lineStart.cy, p.cx, p.cy, col, pixels);
      else                        plotCircle(lineStart.cx, lineStart.cy, p.cx, p.cy, col, pixels);
      render();
      return;
    }
    paintCell(e);
  }

  function onEnd(e) {
    if (tool === 'line' || tool === 'rect' || tool === 'circle') { previewPixels = null; lineStart = null; }
    drawing = false; lastCell = null;
  }

  canvas.addEventListener('mousedown',  onStart);
  canvas.addEventListener('mousemove',  onMove);
  canvas.addEventListener('mouseup',    onEnd);
  canvas.addEventListener('mouseleave', onEnd);
  canvas.addEventListener('touchstart', onStart, { passive: false });
  canvas.addEventListener('touchmove',  onMove,  { passive: false });
  canvas.addEventListener('touchend',   onEnd);
  window.addEventListener('resize', render);

  document.getElementById('lls-zoom-in').addEventListener('click', function () {
    zoom = Math.min(zoom + 0.25, 5);
    render();
  });
  document.getElementById('lls-zoom-out').addEventListener('click', function () {
    zoom = Math.max(zoom - 0.25, 0.25);
    render();
  });

  // Tools
  ['pencil','pen','brush','spray','line','rect','circle','erase'].forEach(function(t) {
    document.getElementById('lls-tool-' + t).addEventListener('click', function () { setTool(t); });
  });

  function setTool(t) {
    tool = t;
    document.querySelectorAll('.lls-tool-btn').forEach(function (b) { b.classList.remove('active'); });
    document.getElementById('lls-tool-' + t).classList.add('active');
    sizeGroup.style.display = 'flex';
    // Default size per tool
    var defaults = { pencil: 2, pen: 2, brush: 2, spray: 2, erase: 2 };
    if (defaults[t] !== undefined) {
      pencilSize = defaults[t];
      sizeSlider.value = pencilSize;
      sizeVal.textContent = pencilSize;
    }
  }

  // Color
  var colorInput2 = document.getElementById('lls-color-pick-2');

  function setColor(val) {
    color = val;
    colorInput2.value = val;
    updateSwatches();
  }

  colorInput2.addEventListener('input', function () { setColor(this.value); });

  document.querySelectorAll('.lls-swatch').forEach(function (sw) {
    sw.addEventListener('click', function () { setColor(this.dataset.color); });
  });

  function updateSwatches() {
    document.querySelectorAll('.lls-swatch').forEach(function (sw) {
      sw.classList.toggle('active', sw.dataset.color === color);
    });
  }

  updateSwatches();

  // Grid size
  var gridSel2 = document.getElementById('lls-grid-size-2');
  gridSel2.addEventListener('change', function () {
    initGrid(parseInt(this.value));
  });

  // Undo
  document.getElementById('lls-undo').addEventListener('click', function () {
    if (!history.length) return;
    pixels = history.pop();
    render();
  });

  // Clear — custom modal
  var clearModal = document.getElementById('lls-clear-modal');
  document.getElementById('lls-clear').addEventListener('click', function () {
    clearModal.style.display = 'flex';
  });
  document.getElementById('lls-clear-cancel').addEventListener('click', function () {
    clearModal.style.display = 'none';
  });
  document.getElementById('lls-clear-confirm').addEventListener('click', function () {
    clearModal.style.display = 'none';
    saveHistory();
    pixels = new Array(cols * rows).fill('');
    render();
  });
  clearModal.addEventListener('click', function (e) {
    if (e.target === clearModal) clearModal.style.display = 'none';
  });

  // Save — export at 10× scale for crisp pixel art
  document.getElementById('lls-save').addEventListener('click', function () {
    var scale  = 10;
    var exp    = document.createElement('canvas');
    exp.width  = cols * scale;
    exp.height = rows * scale;
    var ectx   = exp.getContext('2d');
    ectx.fillStyle = '#ffffff';
    ectx.fillRect(0, 0, exp.width, exp.height);
    for (var i = 0; i < pixels.length; i++) {
      if (!pixels[i]) continue;
      ectx.fillStyle = pixels[i];
      ectx.fillRect((i % cols) * scale, Math.floor(i / cols) * scale, scale, scale);
    }
    var a = document.createElement('a');
    a.download = 'my-sock-design.png';
    a.href = exp.toDataURL('image/png');
    a.click();
  });

  var SAVE_VERSION = 6;

  // Auto-save to localStorage every 5 seconds
  function autoSave() {
    try {
      localStorage.setItem('lls_pixel_canvas', JSON.stringify({ v: SAVE_VERSION, grid: GRID, pixels: pixels }));
    } catch(e) {}
  }

  // Restore from localStorage on load (ignore saves from older versions)
  try {
    var saved = JSON.parse(localStorage.getItem('lls_pixel_canvas'));
    if (saved && saved.pixels && saved.grid && saved.v >= SAVE_VERSION) {
      GRID   = saved.grid;
      gridSel2.value = GRID;
      cols   = GRID; rows = GRID;
      pixels = saved.pixels;
      history = [];
      // If canvas is empty, always show the default heart + text
      var hasContent = pixels.some(function(p) { return p !== ''; });
      if (!hasContent) drawDefaultContent();
      render();
    } else {
      initGrid(144); // default 144×144
    }
  } catch(e) { initGrid(144); }

  setInterval(autoSave, 5000);

  // Keyboard shortcuts
  document.addEventListener('keydown', function(e) {
    var mod = e.metaKey || e.ctrlKey;

    // Undo: Cmd/Ctrl+Z
    if (mod && e.key.toLowerCase() === 'z' && !e.shiftKey) {
      e.preventDefault();
      if (drawing && previewPixels) {
        pixels = previewPixels.slice();
        if (history.length) history.pop();
        drawing = false; lineStart = null; previewPixels = null;
        render();
      } else if (history.length) {
        pixels = history.pop();
        render();
      }
      return;
    }

    // Save: Cmd/Ctrl+S
    if (mod && e.key.toLowerCase() === 's') {
      e.preventDefault();
      document.getElementById('lls-save').click();
      return;
    }

    // Escape: cancel current drag (line / rect / circle)
    if (e.key === 'Escape') {
      if (drawing && previewPixels) {
        pixels = previewPixels.slice();
        if (history.length) history.pop();
        drawing = false; lineStart = null; previewPixels = null;
        render();
      }
      return;
    }

    // Tool shortcuts — skip when focus is inside an input
    if (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT' || e.target.tagName === 'TEXTAREA') return;
    if (mod) return;

    switch (e.key.toLowerCase()) {
      case 'p': setTool('pencil'); break;
      case 'n': setTool('pen');    break;
      case 'b': setTool('brush');  break;
      case 'y': setTool('spray');  break;
      case 'l': setTool('line');   break;
      case 'r': setTool('rect');   break;
      case 'o': setTool('circle'); break;
      case 'e': setTool('erase');  break;
    }
  });
}());
</script>

<?php get_footer(); ?>
