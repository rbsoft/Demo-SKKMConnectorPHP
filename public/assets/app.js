'use strict';

const $ = (id) => document.getElementById(id);
const connIds = ['address', 'token', 'device', 'cashier', 'cashierVatin', 'documentId', 'from', 'to', 'filePath'];

let selected = null;      // выбранный пример {id, title, method, needDocumentId}
let selectedEl = null;
let currentSource = '';
let runAbort = null;      // AbortController текущего запроса

// ---------- Построение дерева ----------
function buildTree(nodes, container) {
  for (const node of nodes) {
    if (node.item) {
      container.appendChild(leaf(node.item));
    } else {
      container.appendChild(folder(node));
    }
  }
}

function folder(node) {
  const el = document.createElement('div');
  el.className = 'folder';
  const label = document.createElement('div');
  label.className = 'folder-label';
  label.innerHTML = `<span class="chev">▾</span><span>${escapeHtml(node.title)}</span>`;
  label.onclick = () => el.classList.toggle('collapsed');
  el.appendChild(label);
  const children = document.createElement('div');
  children.className = 'children';
  buildTree(node.children, children);
  el.appendChild(children);
  return el;
}

function leaf(item) {
  const el = document.createElement('div');
  el.className = 'leaf';
  const name = document.createElement('div');
  name.className = 'leaf-name';
  name.textContent = item.id + '()';
  const title = document.createElement('div');
  title.className = 'leaf-title';
  title.textContent = item.title;
  el.append(name, title);
  el.onclick = () => selectExample(item, el);
  return el;
}

// ---------- Выбор примера ----------
async function selectExample(item, el) {
  selected = item;
  if (selectedEl) selectedEl.classList.remove('active');
  selectedEl = el;
  el.classList.add('active');

  $('reqTitle').textContent = item.title;
  setStatus('', 'idle');
  $('response').textContent = '';

  currentSource = '';
  $('source').textContent = 'Загрузка…';
  try {
    const res = await fetch('/?source=' + encodeURIComponent(item.id));
    const data = await res.json();
    currentSource = data.source || '';
    $('source').innerHTML = highlightPhp(currentSource);
  } catch (e) {
    $('source').textContent = 'Не удалось загрузить исходник: ' + e;
  }
}

// ---------- Выполнение ----------
async function run() {
  if (!selected) { setStatus('Выберите пример', 'idle'); return; }
  const btn = $('run');
  const cancelBtn = $('cancel');
  btn.disabled = true;
  cancelBtn.disabled = false;
  setStatus('Выполняется…', 'idle');
  $('response').textContent = '';

  const payload = { id: selected.id };
  for (const id of connIds) { const el = $(id); if (el) payload[id] = el.value; }

  runAbort = new AbortController();
  try {
    const res = await fetch('/?run=1', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
      signal: runAbort.signal,
    });
    const data = await res.json();
    const text = data.response || '';
    $('response').innerHTML = data.kind === 'text' ? escapeHtml(text) : highlightJson(text);
    setStatus(data.statusText || '', data.status || 'idle');
  } catch (e) {
    if (e && e.name === 'AbortError') {
      setStatus('Отменено', 'idle');
    } else {
      $('response').textContent = String(e);
      setStatus('Error', 'error');
    }
  } finally {
    runAbort = null;
    btn.disabled = false;
    cancelBtn.disabled = true;
  }
}

function cancelRun() {
  if (runAbort) runAbort.abort();
}

function setStatus(text, kind) {
  const s = $('status');
  s.textContent = text;
  s.className = 'status ' + kind;
}

// ---------- Копирование ----------
async function copySource() {
  if (!currentSource) return;
  try { await navigator.clipboard.writeText(currentSource); $('copy').textContent = '✓'; setTimeout(() => $('copy').textContent = '⧉', 1200); } catch (e) {}
}

// ---------- Подсветка ----------
function escapeHtml(s) {
  return String(s).replace(/[&<>]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;' }[c]));
}

function highlightJson(text) {
  let h = escapeHtml(text);
  h = h.replace(/"(\\.|[^"\\])*"(\s*:)?/g, (m, _g, colon) =>
    `<span class="${colon ? 'tok-key' : 'tok-str'}">${m}</span>`);
  h = h.replace(/\b(true|false)\b/g, '<span class="tok-bool">$1</span>');
  h = h.replace(/\bnull\b/g, '<span class="tok-null">null</span>');
  h = h.replace(/(:\s*)(-?\d+(?:\.\d+)?)/g, '$1<span class="tok-num">$2</span>');
  return h;
}

function highlightPhp(text) {
  const keywords = /\b(await|new|return|public|private|function|foreach|as|if|else|null|true|false|use|echo|string|int|bool|float|array)\b/g;
  let h = escapeHtml(text);
  h = h.replace(/(\/\/[^\n]*)/g, '<span class="tok-com">$1</span>');
  h = h.replace(/('(?:\\.|[^'\\])*')/g, '<span class="tok-str">$1</span>');
  h = h.replace(/(\$[A-Za-z_]\w*)/g, '<span class="tok-var">$1</span>');
  h = h.replace(/\b([A-Z][A-Za-z0-9_]+)(?=::|\s*\()/g, '<span class="tok-cls">$1</span>');
  h = h.replace(keywords, '<span class="tok-key">$1</span>');
  h = h.replace(/\b(\d+\.\d+|\d+)\b/g, '<span class="tok-num">$1</span>');
  return h;
}

// ---------- Инициализация ----------
buildTree(window.__TREE__ || [], $('tree'));
$('run').onclick = run;
$('cancel').onclick = cancelRun;
$('copy').onclick = copySource;

// «Обзор…» — выбор файла картинки (в браузере доступно только имя файла;
// для реального пути впишите его в поле вручную при локальном запуске демо).
const browseBtn = $('browse');
if (browseBtn) {
  const fileInput = $('fileInput');
  browseBtn.onclick = () => fileInput.click();
  fileInput.onchange = () => { if (fileInput.files[0]) $('filePath').value = fileInput.files[0].name; };
}
const today = new Date();
const iso = (d) => d.toISOString().slice(0, 10);
const weekAgo = new Date(today.getTime() - 7 * 864e5);
// Сервер трактует `to` как начало дня (00:00), поэтому документы, созданные
// сегодня позже полуночи, не попадут при to=сегодня. Ставим to=завтра, чтобы
// диапазон по умолчанию включал весь сегодняшний день.
const tomorrow = new Date(today.getTime() + 864e5);
$('from').value = iso(weekAgo);
$('to').value = iso(tomorrow);
