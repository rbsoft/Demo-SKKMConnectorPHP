'use strict';

const $ = (id) => document.getElementById(id);
const STORAGE_KEY = 'skkm-demo-connection';
const LAYOUT_KEY = 'skkm-demo-layout';
const SIDE_MIN = 230;
const SIDE_MAX = 440;
const fieldIds = [
  'address', 'token', 'device', 'cashier', 'cashierVatin', 'documentId', 'from', 'to',
  'filePath', 'pool', 'checkNumber', 'cashAmount', 'guid', 'confirmationType', 'codes',
  'shiftNumber', 'isProcessed', 'markingCode', 'markingQuantity', 'measureOfQuantity',
  'fractionalNumerator', 'fractionalDenominator', 'plannedStatus',
];
const checkIds = ['notSendToServer', 'waitForResult'];
// Группа UI → поля Sample.
const FLAG = {
  cashier: ['cashierName', 'cashierVatin'],
  documentId: ['documentId'],
  period: ['fromDate', 'toDate'],
  file: ['filePath'],
  pool: ['pool'],
  checkNumber: ['checkNumber'],
  cashAmount: ['cashAmount'],
  guid: ['guid'],
  confirmationType: ['confirmationType'],
  codes: ['codes'],
  shiftNumber: ['shiftNumber'],
  isProcessed: ['isProcessed'],
  markingCode: ['markingCode'],
  markingQuantity: ['markingQuantity'],
  measureOfQuantity: ['measureOfQuantity'],
  fractional: ['fractionalQuantityNumerator', 'fractionalQuantityDenominator'],
  plannedStatus: ['plannedStatus'],
  notSendToServer: ['notSendToServer'],
  waitForResult: ['waitForResult'],
};

const sources = new Map();
// Ответ и статус каждого примера хранятся отдельно: смена примера их не стирает.
const results = new Map();
let selected = null;
let selectedEl = null;
let running = null;
let jobId = null;
let devices = null;
let deviceKey = '';
let deviceError = '';
let deviceActive = -1;

// ---------- Дерево ----------
function buildTree(nodes, container) {
  for (const node of nodes) container.appendChild(node.item ? leaf(node.item) : folder(node));
}

function folder(node) {
  const el = document.createElement('div');
  el.className = 'folder';
  const label = document.createElement('div');
  label.className = 'folder-label';
  label.innerHTML = `<svg class="chev" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true"><path fill="currentColor" d="M0.4 2.2 L6 7.4 L11.6 2.2 L9.3 0.2 L6 3.3 L2.7 0.2 Z"/></svg><span>${escapeHtml(node.title)}</span>`;
  label.onclick = () => el.classList.toggle('collapsed');
  const children = document.createElement('div');
  children.className = 'children';
  buildTree(node.children, children);
  el.append(label, children);
  return el;
}

function leaf(item) {
  const el = document.createElement('div');
  el.className = 'leaf';
  el.innerHTML = `<div class="leaf-name">${escapeHtml(item.call)}()</div><div class="leaf-title">${escapeHtml(item.title)}</div>`;
  el.onclick = () => selectExample(item, el);
  return el;
}

// ---------- Выбор примера ----------
function applyFlags(item) {
  const fields = new Set(item.fields || []);
  const any = (...names) => names.some((name) => fields.has(name));
  document.querySelectorAll('[data-flag]').forEach((el) => {
    const keys = FLAG[el.dataset.flag] || [];
    el.hidden = !any(...keys);
  });
  document.querySelectorAll('.opt-row').forEach((row) => {
    const kids = [...row.querySelectorAll('[data-flag]')];
    if (kids.length) row.hidden = kids.every((kid) => kid.hidden);
  });
  $('documentId').placeholder = item.documentIdOptional
    ? 'Id документа для повторной печати (необязательно)'
    : 'Id документа (DocId / taskId)';
  $('guid').placeholder = item.guidOptional
    ? 'Guid (создаётся при RequestKM)'
    : 'Guid из проверки КМ (RequestKM)';
}

async function selectExample(item, el) {
  selected = item;
  selectedEl?.classList.remove('active');
  selectedEl = el;
  el.classList.add('active');
  applyFlags(item);
  $('reqTitle').textContent = item.call + '()';
  const saved = results.get(item.id);
  showResponse(saved ? saved.response : '');
  setStatus(saved ? saved.status : '', saved ? saved.kind : 'idle');

  if (!sources.has(item.id)) {
    $('source').textContent = 'Загрузка…';
    try {
      const data = await (await fetch('/?source=' + encodeURIComponent(item.id))).json();
      sources.set(item.id, data.source || '');
    } catch (e) {
      if (selected === item) $('source').textContent = 'Не удалось загрузить исходник: ' + e;
      return;
    }
  }
  if (selected === item) $('source').innerHTML = highlightPhp(sources.get(item.id));
}

// ---------- Выполнение ----------
function readForm() {
  const data = {};
  for (const id of fieldIds) data[id] = $(id).value;
  for (const id of checkIds) data[id] = $(id).checked;
  // Пустой select → null (isProcessed не уходит), иначе true/false.
  data.isProcessed = data.isProcessed === 'true' ? true : data.isProcessed === 'false' ? false : null;
  return data;
}

function remember() {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(readForm()));
}

function showResult(item, response, status, kind) {
  results.set(item.id, { response, status, kind });
  if (selected !== item) return;
  showResponse(response);
  setStatus(status, kind);
}

function delay(ms) {
  return new Promise((resolve) => setTimeout(resolve, ms));
}

async function run() {
  const item = selected;
  if (!item) { setStatus('Выберите пример', 'idle'); return; }
  $('run').disabled = true;
  $('cancel').disabled = true;
  showResult(item, '', 'Выполняется…', 'idle');
  remember();
  running = item;
  jobId = null;

  try {
    const res = await fetch('/?run=1', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: item.id, ...readForm() }),
    });
    const data = await res.json();
    if (!data.job) {
      showResult(item, data.response || data.error || '', data.statusText || '', data.status || 'idle');
      if (data.guid) $('guid').value = data.guid;
      return;
    }
    jobId = data.job;
    $('cancel').disabled = false;
    for (;;) {
      await delay(200);
      const state = await (await fetch('/?result=' + encodeURIComponent(jobId))).json();
      if (state.pending) continue;
      showResult(item, state.response || state.error || '', state.statusText || '', state.status || 'idle');
      if (state.guid) $('guid').value = state.guid;
      break;
    }
  } catch (e) {
    showResult(item, String(e), 'Error', 'error');
  } finally {
    running = null;
    jobId = null;
    $('run').disabled = false;
    $('cancel').disabled = true;
  }
}

function setStatus(text, kind) {
  $('status').textContent = text;
  $('status').className = 'status ' + kind;
}

async function copySource() {
  if (!selected || !sources.has(selected.id)) return;
  try {
    await navigator.clipboard.writeText(sources.get(selected.id));
    $('copy').classList.add('done');
    setTimeout(() => { $('copy').classList.remove('done'); }, 1200);
  } catch (e) { /* буфер обмена может быть недоступен */ }
}

// ---------- Подсветка ----------
function escapeHtml(s) {
  return String(s).replace(/[&<>]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;' }[c]));
}

// Один проход: следующее правило не должно попадать внутрь уже вставленной разметки.
const PHP_TOKEN = /(\/\/[^\n]*)|("(?:\\.|[^"\\])*"|'(?:\\.|[^'\\])*')|(\$[A-Za-z_]\w*)|\b(new|return|function|foreach|as|if|else|null|true|false|use|echo)\b|\b([A-Z]\w*)(?=::|\s*\()|\b(\d+(?:\.\d+)?)\b/g;
const TOKEN_CLASS = ['com', 'str', 'var', 'key', 'cls', 'num'];

// Вывод примера — строки «Ключ: значение»: ключ синий,
// True/False — ключевое слово, число — число, остальное — строка.
function highlightResponse(text) {
  return escapeHtml(text).replace(/^.*$/gm, (line) => {
    const at = line.indexOf(': ');
    const colon = at >= 0 ? at + 2 : 0;
    const value = line.slice(colon).trim();
    const kind = value === 'True' || value === 'False' ? 'key'
      : /^-?\d+(\.\d+)?$/.test(value) ? 'num'
      : 'str';
    return `<span class="tok-var">${line.slice(0, colon)}</span><span class="tok-${kind}">${line.slice(colon)}</span>`;
  });
}

function showResponse(text) {
  $('response').innerHTML = highlightResponse(text);
}

function highlightPhp(text) {
  return escapeHtml(text).replace(PHP_TOKEN, (match, ...groups) =>
    `<span class="tok-${TOKEN_CLASS[groups.slice(0, 6).findIndex((g) => g !== undefined)]}">${match}</span>`);
}

// ---------- Поля подключения ----------
function restore() {
  let data = null;
  try { data = JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null'); } catch (e) { data = null; }
  for (const id of fieldIds) if (typeof data?.[id] === 'string') $(id).value = data[id];
  for (const id of checkIds) if (typeof data?.[id] === 'boolean') $(id).checked = data[id];
  // from/to/isProcessed по умолчанию пустые — параметры в список не уходят.
}

async function uploadPicture() {
  const file = $('fileInput').files[0];
  if (!file) return;
  const form = new FormData();
  form.append('file', file);
  try {
    const data = await (await fetch('/?upload=1', { method: 'POST', body: form })).json();
    if (!data.path) { setStatus(data.error || 'Error', 'error'); return; }
    $('filePath').value = data.path;
    remember();
  } catch (e) {
    setStatus('Error', 'error');
  }
}

// ---------- Список ККТ (только имена, загрузка при открытии) ----------
function deviceMenuNote(text, error) {
  const el = document.createElement('div');
  el.className = 'combo-note' + (error ? ' error' : '');
  el.textContent = text;
  $('deviceMenu').replaceChildren(el);
}

function renderDeviceMenu() {
  if (deviceError) return deviceMenuNote(deviceError, true);
  if (!devices.length) return deviceMenuNote('На сервере нет ККТ', false);
  $('deviceMenu').replaceChildren(...devices.map((name, index) => {
    const el = document.createElement('div');
    el.className = 'combo-item' + (index === deviceActive ? ' active' : '');
    el.textContent = name;
    el.onmousedown = (e) => { e.preventDefault(); pickDevice(index); };
    return el;
  }));
}

function pickDevice(index) {
  $('device').value = devices[index];
  remember();
  closeDeviceMenu();
}

function closeDeviceMenu() {
  $('deviceMenu').hidden = true;
  deviceActive = -1;
}

async function openDeviceMenu() {
  const rect = $('device').getBoundingClientRect();
  Object.assign($('deviceMenu').style, { left: rect.left + 'px', top: rect.bottom + 2 + 'px', width: rect.width + 'px' });
  $('deviceMenu').hidden = false;
  const key = $('address').value + '\n' + $('token').value;
  if (key !== deviceKey || !devices) {
    deviceKey = key;
    deviceMenuNote('Загрузка списка ККТ…', false);
    try {
      const res = await fetch('/?devices=1', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ address: $('address').value, token: $('token').value }),
      });
      ({ devices, error: deviceError } = await res.json());
    } catch (e) {
      [devices, deviceError] = [[], String(e)];
    }
    if (deviceError) deviceKey = '';
    $('device').title = deviceError ? 'Не удалось получить список ККТ: ' + deviceError : 'Нажмите, чтобы получить список ККТ с сервера';
    if (key !== $('address').value + '\n' + $('token').value || $('deviceMenu').hidden) return;
  }
  deviceActive = devices.indexOf($('device').value);
  renderDeviceMenu();
}

function toggleDeviceMenu() {
  if ($('deviceMenu').hidden) openDeviceMenu(); else closeDeviceMenu();
}

function deviceKeys(e) {
  const open = !$('deviceMenu').hidden;
  if (!open) {
    if (e.key === 'ArrowDown') { e.preventDefault(); openDeviceMenu(); }
    return;
  }
  if (e.key === 'Escape') return closeDeviceMenu();
  if (!devices?.length) return;
  if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
    e.preventDefault();
    deviceActive = (deviceActive + (e.key === 'ArrowDown' ? 1 : -1) + devices.length) % devices.length;
    renderDeviceMenu();
  } else if (e.key === 'Enter' && deviceActive >= 0) {
    e.preventDefault();
    pickDevice(deviceActive);
  }
}

// ---------- Ширина панелей ----------
let layout = {};
try { layout = JSON.parse(localStorage.getItem(LAYOUT_KEY) || '{}') || {}; } catch (e) { layout = {}; }

function applyLayout() {
  if (layout.side) document.querySelector('.app').style.setProperty('--side-width', layout.side + 'px');
  if (layout.request) {
    const panes = document.querySelector('.panes');
    panes.style.setProperty('--request', layout.request + 'fr');
    panes.style.setProperty('--response', (1 - layout.request) + 'fr');
  }
}

function dragSplitter(splitter, onMove) {
  splitter.addEventListener('pointerdown', (e) => {
    e.preventDefault();
    document.body.classList.add('resizing');
    closeDeviceMenu();
    const move = (ev) => { onMove(ev.clientX); applyLayout(); };
    const stop = () => {
      window.removeEventListener('pointermove', move);
      window.removeEventListener('pointerup', stop);
      document.body.classList.remove('resizing');
      localStorage.setItem(LAYOUT_KEY, JSON.stringify(layout));
    };
    window.addEventListener('pointermove', move);
    window.addEventListener('pointerup', stop);
  });
}

dragSplitter($('sideSplitter'), (x) => {
  const left = document.querySelector('.side').getBoundingClientRect().left;
  layout.side = Math.round(Math.min(SIDE_MAX, Math.max(SIDE_MIN, x - left - 3)));
});
dragSplitter($('paneSplitter'), (x) => {
  const rect = document.querySelector('.panes').getBoundingClientRect();
  layout.request = Math.min(0.85, Math.max(0.15, (x - rect.left) / rect.width));
});

// ---------- Старт ----------
applyLayout();
buildTree(window.__TREE__ || [], $('tree'));
restore();
$('run').onclick = run;
$('cancel').onclick = () => {
  if (!jobId) return;
  if (selected === running) setStatus('Отменяется…', 'idle');
  fetch('/?cancel=' + encodeURIComponent(jobId), { method: 'POST' });
};
$('copy').onclick = copySource;
$('browse').onclick = () => $('fileInput').click();
$('fileInput').onchange = uploadPicture;
$('device').addEventListener('mousedown', toggleDeviceMenu);
$('device').addEventListener('keydown', deviceKeys);
$('device').addEventListener('blur', closeDeviceMenu);
$('deviceToggle').onmousedown = (e) => { e.preventDefault(); $('device').focus(); toggleDeviceMenu(); };
document.addEventListener('mousedown', (e) => { if (!$('deviceCombo').contains(e.target)) closeDeviceMenu(); });
window.addEventListener('resize', closeDeviceMenu);
document.querySelector('.conn').addEventListener('scroll', closeDeviceMenu);
for (const id of [...fieldIds, ...checkIds]) $(id).addEventListener('change', remember);
