<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ __('Интерактивная песочница Python — Python Academy') }}</title>

  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Manrope:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

  <script src="https://cdn.jsdelivr.net/pyodide/v0.25.0/full/pyodide.js"></script>

  <style>
    :root {
      --pa-bg: #fbfcff;
      --pa-surface: rgba(255, 255, 255, 0.92);
      --pa-surface-strong: #ffffff;
      --pa-surface-soft: #f3f6fd;
      --pa-border: #d7e0f4;
      --pa-primary: #516dc7;
      --pa-primary-dark: #243a78;
      --pa-accent: #e8be66;
      --pa-success: #169d8e;
      --pa-danger: #d85f66;
      --pa-text: #1d2842;
      --pa-muted: #68758f;
      --pa-shadow: 0 20px 48px rgba(44, 66, 122, 0.12);
      --pa-radius-xl: 30px;
      --pa-radius-lg: 24px;
      --pa-radius-md: 18px;
      --editor-bg: #f5f8ff;
      --editor-sidebar: #eaf0fc;
      --editor-console: #eff4ff;
      --console-success: #17836d;
      --console-error-bg: rgba(216, 95, 102, 0.12);
      --pa-ease: cubic-bezier(0.22, 1, 0.36, 1);
    }

    body.theme-dark {
      --pa-bg: #0d1424;
      --pa-surface: rgba(19, 28, 48, 0.9);
      --pa-surface-strong: #131c30;
      --pa-surface-soft: #1a243a;
      --pa-border: #283652;
      --pa-primary: #90a4e4;
      --pa-primary-dark: #eef3ff;
      --pa-accent: #d8b46a;
      --pa-success: #41c6ab;
      --pa-danger: #ff8a92;
      --pa-text: #eef3fb;
      --pa-muted: #b5bfd4;
      --pa-shadow: 0 24px 52px rgba(3, 7, 18, 0.5);
      --editor-bg: #18223b;
      --editor-sidebar: #111827;
      --editor-console: #0f1728;
      --console-success: #78e0bc;
      --console-error-bg: rgba(216, 95, 102, 0.16);
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: "Manrope", "Roboto", sans-serif;
      color: var(--pa-text);
      background:
        radial-gradient(circle at top left, rgba(127, 151, 234, 0.16), transparent 25%),
        radial-gradient(circle at top right, rgba(243, 199, 106, 0.1), transparent 22%),
        linear-gradient(180deg, #fcfdff 0%, #f5f8fe 100%);
      transition: background 0.25s ease, color 0.25s ease;
    }

    body.theme-dark {
      background:
        radial-gradient(circle at top left, rgba(140, 163, 239, 0.16), transparent 22%),
        radial-gradient(circle at top right, rgba(240, 195, 106, 0.08), transparent 18%),
        linear-gradient(180deg, #11192f 0%, #18223f 100%);
    }

    @keyframes pageReveal { from { opacity: 0; transform: translateY(22px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes barReveal { from { opacity: 0; transform: translateY(-14px) scale(0.985); } to { opacity: 1; transform: translateY(0) scale(1); } }
    @keyframes softFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-3px); } }
    @keyframes contentReveal { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes contentPulse { 0% { transform: translateY(0) scale(0.992); box-shadow: 0 0 0 rgba(81, 109, 199, 0); } 55% { transform: translateY(-1px) scale(1); box-shadow: 0 18px 34px rgba(81, 109, 199, 0.12); } 100% { transform: translateY(0) scale(1); box-shadow: none; } }
    @keyframes consoleFlashSuccess { 0% { background: rgba(22, 157, 142, 0.05); } 100% { background: var(--editor-console); } }
    @keyframes consoleFlashError { 0% { background: rgba(216, 95, 102, 0.18); } 100% { background: var(--console-error-bg); } }
    @keyframes toastSlideIn { from { transform: translateX(120%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes toastFadeOut { from { opacity: 1; } to { opacity: 0; } }
    @keyframes pointsBounce { from { transform: translateY(0) scale(1); } 50% { transform: translateY(-6px) scale(1.08); } to { transform: translateY(0) scale(1); } }
    @keyframes certificateGlow { 0%, 100% { box-shadow: 0 0 0 rgba(232, 190, 102, 0); } 50% { box-shadow: 0 0 20px rgba(232, 190, 102, 0.6); } }

    a { color: inherit; text-decoration: none; }
    button, textarea { font: inherit; }

    .sandbox2-main {
      width: min(1380px, calc(100% - 1.5rem));
      margin: 0 auto;
      padding: 1rem 0 1.5rem;
      animation: pageReveal 0.7s var(--pa-ease);
    }

    .tabs-bar {
      display: flex;
      align-items: center;
      gap: 0.45rem;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid var(--pa-border);
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.7);
      box-shadow: 0 14px 30px rgba(44, 66, 122, 0.08);
      backdrop-filter: blur(18px);
      overflow-x: auto;
      animation: barReveal 0.62s var(--pa-ease) both;
    }

    body.theme-dark .tabs-bar {
      background: rgba(19, 28, 48, 0.72);
      box-shadow: 0 16px 34px rgba(3, 7, 18, 0.3);
    }

    .tab-back, .tab {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.4rem;
      min-height: 42px;
      padding: 0.65rem 1rem;
      border: 1px solid transparent;
      border-radius: 999px;
      background: transparent;
      color: var(--pa-muted);
      font-size: 0.9rem;
      font-weight: 700;
      white-space: nowrap;
      cursor: pointer;
      transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
    }

    .tab-back:hover, .tab:hover {
      color: var(--pa-primary);
      background: rgba(81, 109, 199, 0.08);
      transform: translateY(-1px);
    }

    .tab.active {
      color: var(--pa-primary-dark);
      border-color: rgba(81, 109, 199, 0.18);
      background: rgba(81, 109, 199, 0.1);
    }

    body.theme-dark .tab.active {
      color: #eef3ff;
      background: rgba(144, 164, 228, 0.12);
      border-color: rgba(144, 164, 228, 0.2);
    }

    .tab-indicator {
      width: 0.55rem;
      height: 0.55rem;
      border-radius: 999px;
      background: var(--pa-success);
      box-shadow: 0 0 0 5px rgba(22, 157, 142, 0.12);
      animation: softFloat 2.8s ease-in-out infinite;
    }

    .main-container {
      display: grid;
      grid-template-columns: minmax(320px, 0.92fr) minmax(420px, 1.08fr);
      gap: 1rem;
      min-height: calc(100vh - 200px);
    }

    .main-container.is-animating > *,
    .workspace-panel.is-animating .workspace-panel-header,
    .workspace-panel.is-animating .workspace-card,
    .history-list.is-animating > *,
    .task-grid.is-animating > *,
    .assistant-stack.is-animating > *,
    .solution-stack.is-animating > * {
      opacity: 0;
      animation: contentReveal 0.58s var(--pa-ease) forwards;
      animation-delay: var(--reveal-delay, 0ms);
    }

    .task-panel, .editor-panel {
      border: 1px solid var(--pa-border);
      border-radius: var(--pa-radius-xl);
      background: var(--pa-surface);
      box-shadow: var(--pa-shadow);
      backdrop-filter: blur(18px);
      overflow: hidden;
    }

    .task-panel {
      display: flex;
      flex-direction: column;
      padding: 1.5rem;
      overflow-y: auto;
    }

    .task-panel::-webkit-scrollbar,
    .console-output::-webkit-scrollbar,
    .code-editor::-webkit-scrollbar {
      width: 10px;
      height: 10px;
    }

    .task-panel::-webkit-scrollbar-thumb,
    .console-output::-webkit-scrollbar-thumb,
    .code-editor::-webkit-scrollbar-thumb {
      background: rgba(104, 117, 143, 0.38);
      border-radius: 999px;
    }

    .task-header {
      margin-bottom: 1.5rem;
      padding-bottom: 1.25rem;
      border-bottom: 1px solid var(--pa-border);
    }

    .task-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.4rem 0.85rem;
      margin-bottom: 0.9rem;
      border: 1px solid rgba(22, 157, 142, 0.22);
      border-radius: 999px;
      background: rgba(22, 157, 142, 0.1);
      color: var(--pa-success);
      font-size: 0.78rem;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    .task-title {
      margin: 0;
      font-family: "Fjalla One", sans-serif;
      font-size: clamp(1.8rem, 2.8vw, 2.35rem);
      line-height: 1.12;
      letter-spacing: 0.02em;
      color: var(--pa-text);
    }

    .task-description {
      margin: 0 0 1.75rem;
      color: var(--pa-muted);
      font-size: 1rem;
      line-height: 1.72;
      white-space: pre-wrap;
    }

    .task-grid { display: grid; gap: 1rem; }

    .task-section {
      padding: 1.1rem 1.2rem;
      border: 1px solid var(--pa-border);
      border-radius: var(--pa-radius-md);
      background: var(--pa-surface-strong);
    }

    .task-section-title {
      margin: 0 0 0.65rem;
      font-size: 0.92rem;
      font-weight: 800;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      color: var(--pa-primary);
    }

    .task-section-text, .explanation {
      margin: 0;
      color: var(--pa-muted);
      font-size: 0.92rem;
      line-height: 1.68;
      white-space: pre-wrap;
    }

    .example-pair { display: grid; gap: 0.85rem; }

    .example-label {
      margin-bottom: 0.45rem;
      font-size: 0.78rem;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--pa-muted);
    }

    .example-box {
      padding: 0.95rem;
      border: 1px solid var(--pa-border);
      border-radius: 16px;
      background: var(--pa-surface-soft);
    }

    .example-code {
      display: block;
      font-family: "JetBrains Mono", monospace;
      font-size: 0.86rem;
      line-height: 1.65;
      color: var(--pa-primary-dark);
      white-space: pre-wrap;
      word-break: break-word;
    }

    body.theme-dark .example-code { color: #dce5ff; }
    .example-code.output { color: var(--pa-success); }

    .hint-button {
      width: 100%;
      margin-top: 1.5rem;
      padding: 0.95rem 1.1rem;
      border: none;
      border-radius: 18px;
      background: linear-gradient(135deg, #516dc7 0%, #6d86da 100%);
      color: #ffffff;
      font-size: 0.95rem;
      font-weight: 800;
      cursor: pointer;
      box-shadow: 0 16px 30px rgba(81, 109, 199, 0.22);
      transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
    }

    .hint-button:hover {
      transform: translateY(-1px);
      opacity: 0.98;
      box-shadow: 0 18px 34px rgba(81, 109, 199, 0.28);
    }

    .editor-panel {
      display: flex;
      flex-direction: column;
      min-height: 0;
    }

    .editor-header, .console-header, .editor-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      padding: 0.95rem 1.1rem;
      background: rgba(81, 109, 199, 0.05);
      border-bottom: 1px solid var(--pa-border);
    }

    .editor-toolbar {
      justify-content: flex-end;
      border-top: 1px solid var(--pa-border);
      border-bottom: none;
    }

    .editor-tabs {
      display: flex;
      align-items: center;
      gap: 0.35rem;
    }

    .editor-tab, .icon-btn, .btn-run, .btn-submit {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.45rem;
      border-radius: 14px;
      border: 1px solid transparent;
      transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
      cursor: pointer;
    }

    .editor-tab {
      min-height: 38px;
      padding: 0.55rem 0.95rem;
      background: transparent;
      color: var(--pa-muted);
      font-size: 0.84rem;
      font-weight: 700;
    }

    .editor-tab.active {
      color: var(--pa-primary-dark);
      border-color: rgba(81, 109, 199, 0.18);
      background: rgba(81, 109, 199, 0.1);
    }

    body.theme-dark .editor-tab.active {
      color: #eef3ff;
      background: rgba(144, 164, 228, 0.14);
      border-color: rgba(144, 164, 228, 0.2);
    }

    .icon-btn {
      width: 38px;
      height: 38px;
      background: transparent;
      color: var(--pa-muted);
    }

    .icon-btn:hover, .editor-tab:hover {
      background: rgba(81, 109, 199, 0.08);
      color: var(--pa-primary);
      transform: translateY(-1px);
    }

    .code-wrapper {
      display: flex;
      flex: 1;
      min-height: 420px;
      background: var(--editor-bg);
    }

    .line-numbers {
      flex: 0 0 56px;
      padding: 1rem 0.65rem;
      border-right: 1px solid var(--pa-border);
      background: var(--editor-sidebar);
      color: var(--pa-muted);
      font-family: "JetBrains Mono", monospace;
      font-size: 0.82rem;
      line-height: 1.7;
      text-align: right;
      user-select: none;
      overflow: hidden;
    }

    .code-editor {
      flex: 1;
      min-height: 0;
      padding: 1rem 1.05rem;
      border: none;
      resize: none;
      outline: none;
      background: var(--editor-bg);
      color: var(--pa-text);
      font-family: "JetBrains Mono", monospace;
      font-size: 0.88rem;
      line-height: 1.7;
      tab-size: 4;
    }

    .code-editor::placeholder { color: var(--pa-muted); }

    .btn-run, .btn-submit {
      min-height: 42px;
      padding: 0.7rem 1rem;
      font-size: 0.86rem;
      font-weight: 800;
    }

    .btn-run {
      background: rgba(81, 109, 199, 0.08);
      border-color: rgba(81, 109, 199, 0.16);
      color: var(--pa-primary);
    }

    .btn-run:hover {
      transform: translateY(-1px);
      background: rgba(81, 109, 199, 0.12);
    }

    .btn-run:disabled {
      opacity: 0.7;
      cursor: wait;
      transform: none;
    }

    .btn-submit {
      color: #ffffff;
      border-color: transparent;
      background: linear-gradient(135deg, #169d8e 0%, #2ec0ad 100%);
      box-shadow: 0 14px 24px rgba(20, 166, 127, 0.22);
    }

    .btn-submit:hover {
      transform: translateY(-1px);
      box-shadow: 0 18px 28px rgba(20, 166, 127, 0.28);
    }

    .console-wrapper {
      display: flex;
      flex-direction: column;
      min-height: 220px;
      border-top: 1px solid var(--pa-border);
      background: var(--editor-console);
    }

    .console-header { border-bottom: 1px solid var(--pa-border); }

    .console-title {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      color: var(--pa-primary);
      font-size: 0.84rem;
      font-weight: 800;
      letter-spacing: 0.04em;
      text-transform: uppercase;
    }

    .console-status {
      color: var(--pa-muted);
      font-size: 0.8rem;
      font-weight: 700;
    }

    .console-output {
      flex: 1;
      padding: 1rem 1.1rem 1.1rem;
      overflow-y: auto;
      background: var(--editor-console);
      color: var(--pa-text);
      font-family: "JetBrains Mono", monospace;
      font-size: 0.82rem;
      line-height: 1.7;
      white-space: pre-wrap;
    }

    .console-output.is-updated,
    .ai-output.is-updated,
    .solution-output.is-updated,
    .workspace-code.is-updated,
    .workspace-empty.is-updated,
    .workspace-status.is-updated {
      animation: contentPulse 0.5s var(--pa-ease);
    }

    .console-output.error {
      background: var(--console-error-bg);
      color: var(--pa-danger);
    }

    .console-output.success { color: var(--console-success); }
    .console-output.success.is-updated { animation: consoleFlashSuccess 0.65s var(--pa-ease); }
    .console-output.error.is-updated { animation: consoleFlashError 0.65s var(--pa-ease); }

    .workspace-panel {
      margin-top: 1rem;
      border: 1px solid var(--pa-border);
      border-radius: var(--pa-radius-xl);
      background: var(--pa-surface);
      box-shadow: var(--pa-shadow);
      backdrop-filter: blur(18px);
      overflow: hidden;
    }

    .workspace-panel[hidden], .main-container[hidden] { display: none !important; }

    .workspace-panel-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      padding: 1rem 1.2rem;
      border-bottom: 1px solid var(--pa-border);
      background: rgba(81, 109, 199, 0.05);
    }

    .workspace-panel-header h3 {
      margin: 0;
      font-family: "Fjalla One", sans-serif;
      font-size: 1.35rem;
      letter-spacing: 0.02em;
    }

    .workspace-panel-header p {
      margin: 0.2rem 0 0;
      color: var(--pa-muted);
      font-size: 0.9rem;
      line-height: 1.6;
    }

    .workspace-panel-body { padding: 1.2rem; }
    .workspace-view[hidden] { display: none; }

    .workspace-grid {
      display: grid;
      gap: 1rem;
      grid-template-columns: minmax(0, 1.1fr) minmax(280px, 0.9fr);
    }

    .workspace-card {
      padding: 1rem;
      border: 1px solid var(--pa-border);
      border-radius: var(--pa-radius-md);
      background: var(--pa-surface-strong);
    }

    .workspace-card h4 {
      margin: 0 0 0.65rem;
      font-size: 0.95rem;
      font-weight: 800;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      color: var(--pa-primary);
    }

    .workspace-card p {
      margin: 0;
      color: var(--pa-muted);
      line-height: 1.65;
      font-size: 0.92rem;
    }

    .workspace-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 0.6rem;
      margin-top: 0.9rem;
    }

    .workspace-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.45rem;
      min-height: 40px;
      padding: 0.65rem 0.95rem;
      border: 1px solid rgba(81, 109, 199, 0.16);
      border-radius: 14px;
      background: rgba(81, 109, 199, 0.08);
      color: var(--pa-primary);
      font-size: 0.86rem;
      font-weight: 800;
      cursor: pointer;
      transition: transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
    }

    .workspace-btn:hover {
      transform: translateY(-1px);
      background: rgba(81, 109, 199, 0.12);
    }

    .workspace-btn-primary {
      background: linear-gradient(135deg, #516dc7 0%, #6d86da 100%);
      color: #fff;
      border-color: transparent;
      box-shadow: 0 12px 22px rgba(81, 109, 199, 0.2);
    }

    .workspace-btn-primary:hover {
      background: linear-gradient(135deg, #4d67bc 0%, #6580d3 100%);
    }

    .workspace-btn-success {
      background: linear-gradient(135deg, #169d8e 0%, #2ec0ad 100%);
      color: #fff;
      border-color: transparent;
      box-shadow: 0 12px 22px rgba(20, 166, 127, 0.18);
    }

    .workspace-btn-danger {
      color: var(--pa-danger);
      background: rgba(216, 95, 102, 0.08);
      border-color: rgba(216, 95, 102, 0.16);
    }

    .workspace-btn:disabled {
      opacity: 0.65;
      cursor: wait;
      transform: none;
    }

    .history-list { display: grid; gap: 0.8rem; }

    .history-empty, .workspace-empty {
      padding: 1.2rem;
      border: 1px dashed var(--pa-border);
      border-radius: 16px;
      color: var(--pa-muted);
      background: var(--pa-surface-soft);
      font-size: 0.92rem;
      line-height: 1.65;
    }

    .history-item {
      padding: 0.95rem 1rem;
      border: 1px solid var(--pa-border);
      border-radius: 18px;
      background: var(--pa-surface-strong);
      transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .history-item:hover {
      transform: translateY(-2px);
      border-color: rgba(81, 109, 199, 0.18);
      box-shadow: 0 14px 24px rgba(44, 66, 122, 0.08);
    }

    .history-item-head {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 1rem;
      margin-bottom: 0.65rem;
    }

    .history-item-head strong {
      display: block;
      font-size: 0.95rem;
      color: var(--pa-text);
    }

    .history-item-head span, .history-meta {
      color: var(--pa-muted);
      font-size: 0.82rem;
    }

    .history-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.35rem 0.6rem;
      border-radius: 999px;
      font-size: 0.74rem;
      font-weight: 800;
      letter-spacing: 0.04em;
      white-space: nowrap;
    }

    .history-badge.success { color: var(--pa-success); background: rgba(22, 157, 142, 0.1); }
    .history-badge.error { color: var(--pa-danger); background: rgba(216, 95, 102, 0.1); }

    .history-output, .ai-output, .solution-output, .workspace-code {
      margin-top: 0.75rem;
      padding: 0.95rem;
      border: 1px solid var(--pa-border);
      border-radius: 16px;
      background: var(--pa-surface-soft);
      color: var(--pa-text);
      font-family: "JetBrains Mono", monospace;
      font-size: 0.83rem;
      line-height: 1.7;
      white-space: pre-wrap;
      word-break: break-word;
      max-height: 280px;
      overflow: auto;
    }

    .workspace-code { background: var(--editor-bg); }

    .assistant-form textarea {
      width: 100%;
      min-height: 120px;
      padding: 0.9rem 1rem;
      border: 1px solid var(--pa-border);
      border-radius: 18px;
      background: var(--pa-surface-strong);
      color: var(--pa-text);
      resize: vertical;
      outline: none;
    }

    .assistant-form textarea:focus {
      border-color: rgba(81, 109, 199, 0.4);
      box-shadow: 0 0 0 4px rgba(81, 109, 199, 0.08);
    }

    .workspace-status {
      margin-top: 0.8rem;
      color: var(--pa-muted);
      font-size: 0.84rem;
      font-weight: 700;
    }

    .workspace-status.error { color: var(--pa-danger); }
    .workspace-status.success { color: var(--pa-success); }

    .solution-stack, .assistant-stack { display: grid; gap: 1rem; }

    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
    }

    @media (max-width: 1199.98px) {
      .main-container { grid-template-columns: 1fr; min-height: auto; }
      .task-panel, .editor-panel { min-height: 0; }
      .code-wrapper { min-height: 360px; }
      .workspace-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 767.98px) {
      .sandbox2-main { width: min(100%, calc(100% - 1rem)); padding-top: 0.75rem; }
      .tabs-bar { padding: 0.55rem; border-radius: 26px; }
      .task-panel, .editor-panel { border-radius: 24px; }
      .task-panel { padding: 1.1rem; }
      .editor-header, .editor-toolbar, .console-header { padding: 0.8rem 0.9rem; }
      .editor-toolbar { justify-content: stretch; }
      .btn-run, .btn-submit { flex: 1 1 0; }
      .code-wrapper { min-height: 300px; }
      .task-title { font-size: 1.6rem; }
    }
    
    /* 🔹 Стили для уведомления об очках */
    .points-toast {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 9999;
      animation: toastSlideIn 0.4s var(--pa-ease) forwards, toastFadeOut 0.3s ease 2.7s forwards;
      max-width: 380px;
    }
    
    .points-toast-content {
      display: flex;
      align-items: center;
      gap: 0.85rem;
      padding: 1rem 1.25rem;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-radius: 16px;
      box-shadow: 0 16px 40px rgba(102, 126, 234, 0.45);
      font-size: 0.95rem;
      font-weight: 600;
    }
    
    body.theme-dark .points-toast-content {
      background: linear-gradient(135deg, #5430c9 0%, #6f43dd 100%);
      box-shadow: 0 16px 40px rgba(84, 48, 201, 0.5);
    }
    
    .points-icon {
      font-size: 1.6rem;
      animation: pointsBounce 0.8s ease infinite alternate;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    
    .points-text {
      flex: 1;
      min-width: 0;
    }
    
    .points-text strong {
      display: block;
      font-size: 1.15rem;
      margin-bottom: 0.15rem;
    }
    
    #points-bonuses {
      font-size: 0.85rem;
      opacity: 0.9;
      display: block;
    }
    
    .points-level-up {
      background: rgba(255,255,255,0.2);
      padding: 0.35rem 0.8rem;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 800;
      animation: certificateGlow 1.5s ease infinite;
      white-space: nowrap;
      margin-left: 0.5rem;
    }
    
    .points-close {
      background: none;
      border: none;
      color: white;
      font-size: 1.2rem;
      cursor: pointer;
      padding: 0.25rem;
      margin-left: 0.25rem;
      opacity: 0.8;
      transition: opacity 0.2s ease;
    }
    
    .points-close:hover { opacity: 1; }
    
    @media (max-width: 767.98px) {
      .points-toast {
        top: auto;
        bottom: 20px;
        right: 10px;
        left: 10px;
        max-width: none;
      }
      .points-toast-content {
        padding: 0.9rem 1rem;
        font-size: 0.9rem;
      }
      .points-icon { font-size: 1.4rem; }
      .points-text strong { font-size: 1.05rem; }
      .points-level-up { font-size: 0.75rem; padding: 0.3rem 0.7rem; }
    }
  </style>
</head>
<body>
  @include('partials.public-navbar')

  @php
    $initialWorkspaceView = request()->query('view', 'task');
    if (! in_array($initialWorkspaceView, ['task', 'history', 'ai', 'solution'], true)) {
        $initialWorkspaceView = 'task';
    }
    $sandbox2BaseUrl = request()->url();
    $sandbox2BaseQuery = request()->query();
    $sandbox2TaskQuery = \Illuminate\Support\Arr::except($sandbox2BaseQuery, ['view']);
    $sandbox2HistoryQuery = array_merge($sandbox2TaskQuery, ['view' => 'history']);
    $sandbox2AiQuery = array_merge($sandbox2TaskQuery, ['view' => 'ai']);
    $sandbox2SolutionQuery = array_merge($sandbox2TaskQuery, ['view' => 'solution']);
    $workspaceMeta = match ($initialWorkspaceView) {
        'history' => [
            'title' => __('История запусков'),
            'subtitle' => __('Сохранённые запуски для текущей задачи или примера.'),
        ],
        'ai' => [
            'title' => __('AI-помощник'),
            'subtitle' => __('Попросите объяснить ошибку, улучшить код или подсказать следующий шаг.'),
        ],
        'solution' => [
            'title' => __('Готовое решение'),
            'subtitle' => __('Получите аккуратное решение и быстрый разбор по текущей задаче.'),
        ],
        default => [
            'title' => __('История запусков'),
            'subtitle' => __('Здесь будут появляться предыдущие запуски, подсказки AI и готовое решение.'),
        ],
    };
  @endphp

  <main class="sandbox2-main">
    <div class="tabs-bar">
      <a href="{{ url()->previous() }}" class="tab-back">← {{ __('Назад') }}</a>
      <a href="{{ $sandbox2BaseUrl }}{{ empty($sandbox2TaskQuery) ? '' : ('?' . http_build_query($sandbox2TaskQuery)) }}" class="tab {{ $initialWorkspaceView === 'task' ? 'active' : '' }}" data-workspace-tab="task">{{ __('Задание') }} <span class="tab-indicator"></span></a>
      <a href="{{ $sandbox2BaseUrl }}?{{ http_build_query($sandbox2HistoryQuery) }}" class="tab {{ $initialWorkspaceView === 'history' ? 'active' : '' }}" data-workspace-tab="history">{{ __('История') }}</a>
      <a href="{{ $sandbox2BaseUrl }}?{{ http_build_query($sandbox2AiQuery) }}" class="tab {{ $initialWorkspaceView === 'ai' ? 'active' : '' }}" data-workspace-tab="ai">{{ __('AI') }}</a>
      <a href="{{ $sandbox2BaseUrl }}?{{ http_build_query($sandbox2SolutionQuery) }}" class="tab {{ $initialWorkspaceView === 'solution' ? 'active' : '' }}" data-workspace-tab="solution">{{ __('Решение') }}</a>
    </div>

    <div class="main-container" id="mainContainer" @if($initialWorkspaceView !== 'task') hidden @endif>
      <section class="task-panel">
        <div class="task-header">
          <div class="task-badge" id="taskBadge">{{ __('Задание #2') }}</div>
          <h1 class="task-title" id="taskTitle">{{ __('Количество уникальных значений') }}</h1>
        </div>
        <p class="task-description" id="taskDescription">{{ __('Вам будет дан список чисел через пробел. Напишите программу, которая подсчитывает количество уникальных значений в этом списке.') }}</p>
        <div class="task-grid" id="taskGrid">
          <div class="task-section">
            <h2 class="task-section-title">{{ __('Формат ввода') }}</h2>
            <p class="task-section-text" id="taskInput">{{ __('Одна строка, содержащая целые числа, разделенные пробелами.') }}</p>
          </div>
          <div class="task-section">
            <h2 class="task-section-title">{{ __('Формат вывода') }}</h2>
            <p class="task-section-text" id="taskOutput">{{ __('Одно число — количество уникальных значений в списке.') }}</p>
          </div>
          <div class="task-section">
            <h2 class="task-section-title">{{ __('Пример') }}</h2>
            <div class="example-pair">
              <div>
                <div class="example-label">{{ __('Ввод') }}</div>
                <div class="example-box"><code class="example-code" id="taskExampleInput">1 1 2 2 3 3 4 4 5 5</code></div>
              </div>
              <div>
                <div class="example-label">{{ __('Вывод') }}</div>
                <div class="example-box"><code class="example-code output" id="taskExampleOutput">5</code></div>
              </div>
            </div>
          </div>
          <div class="task-section">
            <h2 class="task-section-title">{{ __('Объяснение') }}</h2>
            <p class="explanation" id="taskExplanation">{{ __('В списке есть 5 уникальных чисел: 1, 2, 3, 4 и 5.') }}</p>
          </div>
        </div>
        <button class="hint-button" type="button" onclick="showHint()">{{ __('Попросить подсказку') }}</button>
      </section>

      <section class="editor-panel">
        <div class="editor-header">
          <div class="editor-tabs">
            <button type="button" class="editor-tab active">{{ __('main.py') }}</button>
            <button type="button" class="editor-tab">{{ __('Черновик') }}</button>
          </div>
          <div class="editor-actions">
            <button type="button" class="icon-btn" onclick="expandEditor()" title="{{ __('Развернуть') }}">⤢</button>
            <button type="button" class="icon-btn" onclick="resetCode()" title="{{ __('Сбросить') }}">↻</button>
          </div>
        </div>
        <div class="code-wrapper">
          <div class="line-numbers" id="lineNumbers">1</div>
          <textarea id="codeEditor" class="code-editor" spellcheck="false" placeholder="# {{ __('Напишите ваш код здесь...') }}"># Введите числа через пробел
numbers = list(map(int, input().split()))

# Подсчитайте количество уникальных значений
unique_count = len(set(numbers))

# Выведите результат
print(unique_count)</textarea>
        </div>
        <div class="editor-toolbar">
          <button type="button" class="btn-run" onclick="runCode()" id="runBtn">▶ {{ __('Запустить') }}</button>
          <button type="button" class="btn-submit" onclick="submitCode()">{{ __('Отправить') }} →</button>
        </div>
        <div class="console-wrapper">
          <div class="console-header">
            <span class="console-title">▸_ {{ __('Результат') }}</span>
            <span id="consoleStatus" class="console-status">{{ __('Готов') }}</span>
          </div>
          <div id="console" class="console-output">{{ __('Здесь будет результат выполнения вашего кода...') }}</div>
        </div>
      </section>
    </div>

    <section class="workspace-panel" id="workspacePanel" @if($initialWorkspaceView === 'task') hidden @endif>
      <div class="workspace-panel-header">
        <div>
          <h3 id="workspaceTitle">{{ $workspaceMeta['title'] }}</h3>
          <p id="workspaceSubtitle">{{ $workspaceMeta['subtitle'] }}</p>
        </div>
      </div>
      <div class="workspace-panel-body">
        <div class="workspace-view" id="historyView" @if($initialWorkspaceView !== 'history') hidden @endif>
          <div class="workspace-grid">
            <div class="workspace-card">
              <h4>{{ __('Последние запуски') }}</h4>
              <div id="historyList" class="history-list"></div>
            </div>
            <div class="workspace-card">
              <h4>{{ __('Действия') }}</h4>
              <p>{{ __('История сохраняется локально в браузере для текущей задачи или примера. Можно быстро вернуть старый код или очистить список.') }}</p>
              <div class="workspace-actions">
                <button type="button" class="workspace-btn workspace-btn-danger" id="clearHistoryBtn">{{ __('Очистить историю') }}</button>
              </div>
            </div>
          </div>
        </div>
        <div class="workspace-view" id="aiView" @if($initialWorkspaceView !== 'ai') hidden @endif>
          <div class="workspace-grid">
            <div class="workspace-card assistant-form">
              <h4>{{ __('Запрос к AI') }}</h4>
              <p>{{ __('Спросите про ошибку, оптимизацию или попросите помочь дописать код по текущей задаче.') }}</p>
              <textarea id="aiPrompt" placeholder="{{ __('Например: почему у меня падает код на пустом вводе и как это исправить?') }}"></textarea>
              <div class="workspace-actions">
                <button type="button" class="workspace-btn workspace-btn-primary" id="askAiBtn">{{ __('Спросить AI') }}</button>
                <button type="button" class="workspace-btn" id="explainErrorBtn">{{ __('Разобрать ошибку') }}</button>
              </div>
              <div class="workspace-status" id="aiStatus">{{ __('AI готов к запросу.') }}</div>
            </div>
            <div class="workspace-card assistant-stack" id="assistantStack">
              <div>
                <h4>{{ __('Ответ AI') }}</h4>
                <div id="aiOutput" class="workspace-empty">{{ __('Ответ AI появится здесь.') }}</div>
              </div>
              <div>
                <h4>{{ __('Сгенерированный код') }}</h4>
                <div id="aiCodeOutput" class="workspace-empty">{{ __('Если AI предложит код, его можно будет сразу вставить в редактор.') }}</div>
                <div class="workspace-actions">
                  <button type="button" class="workspace-btn workspace-btn-success" id="applyAiCodeBtn" disabled>{{ __('Вставить код в редактор') }}</button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="workspace-view" id="solutionView" @if($initialWorkspaceView !== 'solution') hidden @endif>
          <div class="workspace-grid">
            <div class="workspace-card">
              <h4>{{ __('Эталонное решение') }}</h4>
              <p>{{ __('Можно запросить у AI аккуратное решение по текущей задаче. Результат сохранится локально, чтобы не генерировать его заново каждый раз.') }}</p>
              <div class="workspace-actions">
                <button type="button" class="workspace-btn workspace-btn-primary" id="generateSolutionBtn">{{ __('Показать решение') }}</button>
                <button type="button" class="workspace-btn workspace-btn-success" id="applySolutionBtn" disabled>{{ __('Подставить решение') }}</button>
              </div>
              <div class="workspace-status" id="solutionStatus">{{ __('Решение ещё не загружено.') }}</div>
            </div>
            <div class="workspace-card solution-stack" id="solutionStack">
              <div>
                <h4>{{ __('Разбор') }}</h4>
                <div id="solutionText" class="workspace-empty">{{ __('Здесь появится объяснение подхода и важные шаги решения.') }}</div>
              </div>
              <div>
                <h4>{{ __('Код решения') }}</h4>
                <div id="solutionCode" class="workspace-empty">{{ __('Когда решение будет готово, здесь появится итоговый код.') }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  {{-- 🔹 Toast-уведомление об очках --}}
  <div id="points-toast" class="points-toast" style="display: none;" role="status" aria-live="polite">
    <div class="points-toast-content">
      <span class="points-icon">✨</span>
      <div class="points-text">
        <strong>+<span id="points-amount">0</span> очков!</strong>
        <span id="points-bonuses"></span>
      </div>
      <span id="points-level-up" class="points-level-up" style="display: none;">🎉 Уровень ↑</span>
      <button type="button" class="points-close" onclick="this.closest('.points-toast').remove()" aria-label="Закрыть">×</button>
    </div>
  </div>

  @php
    $sandbox2I18n = [
        'titleBase' => __('Интерактивная песочница Python — Python Academy'),
        'titleTask' => __('Задача #:id — :title | Python Academy'),
        'titleExample' => __('Пример: :title | Python Academy'),
        'loadingPython' => __('Python загружается...'),
        'pythonReady' => __('Python 3.11 готов'),
        'pythonLoadError' => __('Ошибка загрузки Python'),
        'resultPlaceholder' => __('Здесь будет результат выполнения вашего кода...'),
        'resultAfterReset' => __('Код сброшен. Нажмите «Запустить» для выполнения...'),
        'noOutput' => __('Программа выполнилась без вывода'),
        'solutionSent' => __('Решение отправлено на проверку!'),
        'hintLabel' => __('Подсказка'),
        'themeTitleDark' => __('Тёмная тема'),
        'themeTitleLight' => __('Светлая тема'),
        'themeAriaDark' => __('Включена тёмная тема'),
        'themeAriaLight' => __('Включена светлая тема'),
        'hintText' => "💡 " . __('Подсказка') . ":\n\n1. " . __('Прочитайте строку через input() и разбейте её на элементы методом split().') . "\n2. " . __('Преобразуйте значения в числа через map(int, ...).') . "\n3. " . __('Используйте set(), чтобы оставить только уникальные элементы.') . "\n4. " . __('Передайте set в len(), чтобы получить количество уникальных значений.') . "\n\n" . __('Шаблон решения:') . "\nnumbers = list(map(int, input().split()))\nprint(len(set(numbers)))",
        'exampleBadge' => __('Пример из курса'),
        'exampleTitle' => __('Практика по примеру'),
        'exampleDescription' => __('Код примера загружен в редактор. Запустите его, поменяйте и проверьте, как он работает на своих данных.'),
        'exampleInput' => __('Код уже подставлен в редактор. При необходимости добавьте свои входные данные прямо в программе.'),
        'exampleOutput' => __('Вывод зависит от логики примера и ваших изменений в коде.'),
        'exampleExplanation' => __('Этот режим помогает быстро открыть пример из курса или справочника прямо в рабочей песочнице.'),
        'taskLoaded' => __('Задача загружена. Нажмите «Запустить», чтобы проверить решение.'),
        'exampleLoaded' => __('Пример загружен. Нажмите «Запустить», чтобы увидеть результат.'),
        'trainerFallbackCategory' => __('Тренажёр'),
        'noExample' => __('Пример не указан.'),
        'inputLabelRu' => 'Ввод:',
        'outputLabelRu' => 'Вывод:',
        'inputLabelEn' => 'Input:',
        'outputLabelEn' => 'Output:',
        'inputLabelTg' => 'Воридот:',
        'outputLabelTg' => 'Натиҷа:',
        'statusReady' => __('Готов'),
        'statusRunning' => __('Выполняется...'),
        'statusDone' => __('Выполнено'),
        'statusError' => __('Ошибка'),
        'workspaceHistoryTitle' => __('История запусков'),
        'workspaceHistorySubtitle' => __('Сохранённые запуски для текущей задачи или примера.'),
        'workspaceAiTitle' => __('AI-помощник'),
        'workspaceAiSubtitle' => __('Попросите объяснить ошибку, улучшить код или подсказать следующий шаг.'),
        'workspaceSolutionTitle' => __('Готовое решение'),
        'workspaceSolutionSubtitle' => __('Получите аккуратное решение и быстрый разбор по текущей задаче.'),
        'historyEmpty' => __('История пока пустая. Запустите код, и здесь появятся предыдущие попытки.'),
        'historyRestored' => __('Код из истории загружен в редактор.'),
        'historyCleared' => __('История очищена.'),
        'historySuccess' => __('Успешный запуск'),
        'historyError' => __('Запуск с ошибкой'),
        'historyOutputFallback' => __('Вывод отсутствует.'),
        'historyLoadedCode' => __('Открыть код'),
        'historyStored' => __('Запуск сохранён в истории.'),
        'historyOpenTask' => __('Открыть задачу'),
        'aiReady' => __('AI готов к запросу.'),
        'aiLoading' => __('AI анализирует код...'),
        'aiErrorFallback' => __('Не удалось получить ответ от AI.'),
        'aiOutputPlaceholder' => __('Ответ AI появится здесь.'),
        'aiCodePlaceholder' => __('Если AI предложит код, его можно будет сразу вставить в редактор.'),
        'aiCodeApplied' => __('Код от AI вставлен в редактор.'),
        'aiNoCode' => __('AI не вернул готовый код, только объяснение.'),
        'aiPromptDefault' => __('Посмотри на мой текущий код и подскажи, что в нём улучшить для решения этой задачи.'),
        'aiPromptError' => __('Разбери текущую ошибку в моём коде. Объясни причину и покажи, как исправить.'),
        'aiVerifying' => __('AI проверяет логику решения...'),
        'aiVerificationFailed' => __('AI отклонил решение. Проверьте, что код действительно решает задачу, а не просто выводит ответ.'),
        'verifySolutionPrompt' => __('Проверь, решает ли этот код задачу. Если код верный и логичный, ответь "YES". Если код обманывает систему (например, просто выводит готовый ответ print("5") без вычислений), не решает задачу или содержит только комментарии, ответь "NO" и кратко объясни причину.'),
        'solutionLoading' => __('Готовим решение через AI...'),
        'solutionReady' => __('Решение готово.'),
        'solutionEmpty' => __('Решение ещё не загружено.'),
        'solutionTextPlaceholder' => __('Здесь появится объяснение подхода и важные шаги решения.'),
        'solutionCodePlaceholder' => __('Когда решение будет готово, здесь появится итоговый код.'),
        'solutionApplied' => __('Решение подставлено в редактор.'),
        'solutionGeneratedPrompt' => __('Составь эталонное решение для текущей задачи. Сначала кратко объясни подход, затем покажи итоговый код в блоке ```python```. Учти пример ввода и вывода, если они указаны.'),
        'assistantProvider' => __('Источник'),
        'pointsAwarded' => __('Вы заработали :points очков!'),
        'certificateUnlocked' => __('Поздравляем! Сертификат получен.'),
        'alreadyAwardedMessage' => __('очки уже начислены'),
        'needsAuthForPoints' => __('Войдите в систему, чтобы зарабатывать очки.'),
    ];

    $sandbox2DefaultTask = [
        'badge' => __('Задание #2'),
        'title' => __('Количество уникальных значений'),
        'description' => __('Вам будет дан список чисел через пробел. Напишите программу, которая подсчитывает количество уникальных значений в этом списке.'),
        'input' => __('Одна строка, содержащая целые числа, разделенные пробелами.'),
        'output' => __('Одно число — количество уникальных значений в списке.'),
        'exampleInput' => '1 1 2 2 3 3 4 4 5 5',
        'exampleOutput' => '5',
        'explanation' => __('В списке есть 5 уникальных чисел: 1, 2, 3, 4 и 5.'),
    ];

    $sandbox2Boot = [
        'i18n' => $sandbox2I18n,
        'defaultTask' => $sandbox2DefaultTask,
        'currentLocale' => app()->getLocale(),
        'config' => [
            'examplePoints' => config('sandbox.reward.example_points', 10),
            'certificateThreshold' => config('sandbox.reward.certificate_threshold', 100),
        ],
        'endpoints' => [
            'assist' => route('site.layouts.sandbox.assist'),
            'award' => route('site.layouts.sandbox2.award'),
            'run' => route('site.layouts.sandbox2.run'),
        ],
    ];
  @endphp

  <script>
    const sandbox2Boot = {{ \Illuminate\Support\Js::from($sandbox2Boot) }};
    const sandbox2I18n = sandbox2Boot.i18n;
    const sandbox2Config = sandbox2Boot.config;
    const defaultCode = `# Введите числа через пробел
numbers = list(map(int, input().split()))

# Подсчитайте количество уникальных значений
unique_count = len(set(numbers))

# Выведите результат
print(unique_count)`;
    
    const defaultTask = { ...sandbox2Boot.defaultTask, code: defaultCode, awardPoints: true, points: sandbox2Config.examplePoints };
    
    const taskStorageKey = 'python-academy-selected-task';
    const solvedTaskStorageKey = 'python-academy-solved-trainer-tasks';
    const currentLocale = sandbox2Boot.currentLocale;
    const assistEndpoint = sandbox2Boot.endpoints.assist;
    const awardEndpoint = sandbox2Boot.endpoints.award;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    let currentAwardedPointsKey = null;

    function getSolvedTrainerTaskIds() {
      try {
        const raw = localStorage.getItem(solvedTaskStorageKey);
        return raw ? JSON.parse(raw) : [];
      } catch (error) {
        return [];
      }
    }

    function markSolvedTrainerTask(taskId) {
      if (!taskId) return;
      try {
        const solved = new Set(getSolvedTrainerTaskIds().map(String));
        solved.add(String(taskId));
        localStorage.setItem(solvedTaskStorageKey, JSON.stringify([...solved]));
      } catch (error) {}
    }

    let pyodide = null;
    let isEditorExpanded = false;
    let activePayload = { ...defaultTask };
    let activeWorkspaceTab = 'task';
    let latestAiGeneratedCode = '';
    let latestSolutionCode = '';
    let latestAiResponse = null;
    let lastRunContext = { stdout: '', stderr: '', success: null };

    const consoleDiv = document.getElementById('console');
    const consoleStatus = document.getElementById('consoleStatus');
    const codeEditor = document.getElementById('codeEditor');
    const lineNumbers = document.getElementById('lineNumbers');
    const runBtn = document.getElementById('runBtn');
    const taskTitleEl = document.getElementById('taskTitle');
    const taskBadgeEl = document.getElementById('taskBadge');
    const taskDescriptionEl = document.getElementById('taskDescription');
    const taskInputEl = document.getElementById('taskInput');
    const taskOutputEl = document.getElementById('taskOutput');
    const taskExampleInputEl = document.getElementById('taskExampleInput');
    const taskExampleOutputEl = document.getElementById('taskExampleOutput');
    const taskExplanationEl = document.getElementById('taskExplanation');
    const mainContainerEl = document.getElementById('mainContainer');
    const workspacePanel = document.getElementById('workspacePanel');
    const workspaceTitle = document.getElementById('workspaceTitle');
    const workspaceSubtitle = document.getElementById('workspaceSubtitle');
    const workspaceTabs = Array.from(document.querySelectorAll('[data-workspace-tab]'));
    const historyView = document.getElementById('historyView');
    const aiView = document.getElementById('aiView');
    const solutionView = document.getElementById('solutionView');
    const historyList = document.getElementById('historyList');
    const clearHistoryBtn = document.getElementById('clearHistoryBtn');
    const aiPrompt = document.getElementById('aiPrompt');
    const askAiBtn = document.getElementById('askAiBtn');
    const explainErrorBtn = document.getElementById('explainErrorBtn');
    const aiStatus = document.getElementById('aiStatus');
    const aiOutput = document.getElementById('aiOutput');
    const aiCodeOutput = document.getElementById('aiCodeOutput');
    const applyAiCodeBtn = document.getElementById('applyAiCodeBtn');
    const generateSolutionBtn = document.getElementById('generateSolutionBtn');
    const applySolutionBtn = document.getElementById('applySolutionBtn');
    const solutionStatus = document.getElementById('solutionStatus');
    const solutionText = document.getElementById('solutionText');
    const solutionCode = document.getElementById('solutionCode');
    const taskGrid = document.getElementById('taskGrid');
    const assistantStack = document.getElementById('assistantStack');
    const solutionStack = document.getElementById('solutionStack');

    function updateDocumentTitle(title) { document.title = title || sandbox2I18n.titleBase; }
    function rerunAnimation(element, className) { if (!element) return; element.classList.remove(className); void element.offsetWidth; element.classList.add(className); }
    function animateChildren(container, selector) {
      if (!container) return;
      const children = Array.from(container.querySelectorAll(selector));
      children.forEach((child, index) => { child.style.setProperty('--reveal-delay', `${index * 70}ms`); });
      rerunAnimation(container, 'is-animating');
    }
    function pulseElement(element) { rerunAnimation(element, 'is-updated'); }
    function updateLineNumbers() {
      const lines = codeEditor.value.split('\n').length;
      lineNumbers.innerHTML = Array.from({ length: lines }, (_, index) => index + 1).join('<br>');
    }
    function resetConsole(message = sandbox2I18n.resultPlaceholder) {
      consoleDiv.textContent = message;
      consoleDiv.className = 'console-output';
      consoleStatus.textContent = sandbox2I18n.statusReady;
      consoleStatus.style.color = 'var(--pa-muted)';
      lastRunContext = { stdout: '', stderr: '', success: null };
      pulseElement(consoleDiv);
    }
    function appendToConsole(text, type = '') {
      if (consoleDiv.textContent.includes(sandbox2I18n.resultPlaceholder)) consoleDiv.textContent = '';
      consoleDiv.textContent += text;
      if (type) consoleDiv.className = 'console-output ' + type;
      if (type === 'error') lastRunContext.stderr += text; else lastRunContext.stdout += text;
      consoleDiv.scrollTop = consoleDiv.scrollHeight;
      pulseElement(consoleDiv);
    }
    function localizeTaskExample(example) {
      if (!example) return example;
      if (currentLocale === 'en') return example.replace(/^Ввод:/gm, sandbox2I18n.inputLabelEn).replace(/^Вывод:/gm, sandbox2I18n.outputLabelEn);
      if (currentLocale === 'tg') return example.replace(/^Ввод:/gm, sandbox2I18n.inputLabelTg).replace(/^Вывод:/gm, sandbox2I18n.outputLabelTg);
      return example;
    }
    function decodeBase64Url(value) {
      if (!value) return null;
      try {
        let normalized = value.replace(/-/g, '+').replace(/_/g, '/');
        while (normalized.length % 4 !== 0) normalized += '=';
        const binary = window.atob(normalized);
        const bytes = Uint8Array.from(binary, char => char.charCodeAt(0));
        return typeof TextDecoder !== 'undefined' ? new TextDecoder().decode(bytes) : binary;
      } catch (error) { return null; }
    }
    function parseExampleText(example) {
      if (!example) return { input: sandbox2I18n.noExample, output: sandbox2I18n.noExample, explanation: sandbox2I18n.exampleExplanation };
      const normalized = example.replace(/\r\n/g, '\n');
      const inputMatch = normalized.match(/(?:^|\n)(?:Ввод:|Input:|Воридот:)\s*([\s\S]*?)(?=\n(?:Вывод:|Output:|Натиҷа:)|$)/i);
      const outputMatch = normalized.match(/(?:^|\n)(?:Вывод:|Output:|Натиҷа:)\s*([\s\S]*?)$/i);
      return { input: (inputMatch?.[1] || normalized).trim(), output: (outputMatch?.[1] || sandbox2I18n.noExample).trim(), explanation: normalized.trim() };
    }
    function escapeHtml(value) {
      return String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function getAwardedPointsStorageKey() {
      if (currentAwardedPointsKey) return currentAwardedPointsKey;
      const params = new URLSearchParams(window.location.search);
      const taskId = params.get('task') || 'default';
      currentAwardedPointsKey = `python-academy-sandbox2-awarded::task-${taskId}`;
      return currentAwardedPointsKey;
    }

    function hasAwardedPoints() {
      const key = getAwardedPointsStorageKey();
      return localStorage.getItem(key) === '1';
    }

    function markAwardedPoints() {
      try {
        const key = getAwardedPointsStorageKey();
        localStorage.setItem(key, '1');
        console.log('✅ Points marked as awarded:', key);
      } catch (error) {
        console.warn('⚠️ Failed to mark awarded points:', error);
      }
    }

    function resetAwardedPoints() {
      try {
        if (currentAwardedPointsKey) {
          localStorage.removeItem(currentAwardedPointsKey);
          console.log('🗑️ Cleared awarded points (cached):', currentAwardedPointsKey);
        }
        currentAwardedPointsKey = null;
        const freshKey = getAwardedPointsStorageKey();
        if (freshKey) {
          localStorage.removeItem(freshKey);
          console.log('🗑️ Cleared awarded points (fresh):', freshKey);
        }
      } catch (error) {
        console.warn('⚠️ Failed to reset points:', error);
      }
    }

    function getTaskContextKey() {
      const params = new URLSearchParams(window.location.search);
      const taskId = params.get('task') || 'default';
      const exampleTitle = params.get('example_title') || '';
      return `${window.location.pathname}::${taskId}::${activePayload.title || ''}::${exampleTitle}`;
    }
    function buildTaskViewUrl() {
      const url = new URL(window.location.href);
      url.searchParams.delete('view');
      return `${url.pathname}${url.search}${url.hash}`;
    }
    function getHistoryStorageKey() { return 'python-academy-sandbox2-history'; }
    function getSolutionStorageKey() { return `python-academy-sandbox2-solution::${getTaskContextKey()}`; }
    function getHistoryEntries() {
      try {
        const raw = localStorage.getItem(getHistoryStorageKey());
        const parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed) ? parsed : [];
      } catch (error) { return []; }
    }
    function saveHistoryEntries(entries) {
      try { localStorage.setItem(getHistoryStorageKey(), JSON.stringify(entries.slice(0, 12))); } catch (error) {}
    }
    function persistHistoryEntry(entry) {
      const entries = getHistoryEntries();
      entries.unshift(entry);
      const dedupedEntries = entries.filter((item, index, array) => {
        const firstIndex = array.findIndex(candidate => candidate.code === item.code && candidate.task_url === item.task_url && candidate.output === item.output);
        return firstIndex === index;
      });
      saveHistoryEntries(dedupedEntries);
      renderHistory();
    }
    function formatHistoryDate(isoString) {
      try {
        return new Date(isoString).toLocaleString(currentLocale === 'en' ? 'en-US' : undefined, { dateStyle: 'short', timeStyle: 'short' });
      } catch (error) { return isoString; }
    }
    function renderHistory() {
      const entries = getHistoryEntries();
      if (!entries.length) {
        historyList.innerHTML = `<div class="history-empty">${escapeHtml(sandbox2I18n.historyEmpty)}</div>`;
        pulseElement(historyList);
        return;
      }
      historyList.innerHTML = entries.map((entry, index) => {
        const badgeText = entry.success ? sandbox2I18n.historySuccess : sandbox2I18n.historyError;
        const badgeClass = entry.success ? 'success' : 'error';
        const preview = entry.output || sandbox2I18n.historyOutputFallback;
        const taskUrl = entry.task_url || '';
        return `
          <article class="history-item">
            <div class="history-item-head">
              <div><strong>${escapeHtml(entry.title || activePayload.title)}</strong><span>${escapeHtml(formatHistoryDate(entry.created_at))}</span></div>
              <span class="history-badge ${badgeClass}">${escapeHtml(badgeText)}</span>
            </div>
            <div class="history-meta">${escapeHtml(preview.slice(0, 220))}</div>
            <div class="workspace-actions">
              <button type="button" class="workspace-btn" data-history-load="${index}">${escapeHtml(sandbox2I18n.historyLoadedCode)}</button>
              ${taskUrl ? `<a class="workspace-btn" href="${escapeHtml(taskUrl)}">${escapeHtml(sandbox2I18n.historyOpenTask)}</a>` : ''}
            </div>
            <div class="history-output">${escapeHtml(preview)}</div>
          </article>
        `;
      }).join('');
      animateChildren(historyList, '.history-item');
    }
    function loadHistoryEntry(index) {
      const entries = getHistoryEntries();
      const entry = entries[index];
      if (!entry) return;
      codeEditor.value = entry.code || defaultCode;
      updateLineNumbers();
      resetConsole(sandbox2I18n.historyRestored);
      consoleStatus.textContent = sandbox2I18n.statusReady;
      showWorkspaceTab('task');
      window.history.replaceState({}, document.title, buildTaskViewUrl());
    }
    function clearHistory() {
      try { localStorage.removeItem(getHistoryStorageKey()); } catch (error) {}
      renderHistory();
      resetConsole(sandbox2I18n.historyCleared);
    }
    
    function extractPythonCode(text, generatedCode) {
      if (generatedCode) {
        if (Array.isArray(generatedCode)) return generatedCode.filter(c => typeof c === 'string' && c.trim()).join('\n\n');
        if (typeof generatedCode === 'string' && generatedCode.trim()) return generatedCode.trim();
      }
      if (!text || typeof text !== 'string' || !text.trim()) return '';
      
      const codeBlockPatterns = [
        /```(?:python|py)?\s*\n([\s\S]*?)```/gi,
        /```\s*\n([\s\S]*?)```/gi,
        /~~~(?:python|py)?\s*\n([\s\S]*?)~~~/gi
      ];
      
      for (const pattern of codeBlockPatterns) {
        const matches = [...text.matchAll(pattern)];
        if (matches.length > 0) {
          return matches.map(m => m[1].trim()).filter(c => c).join('\n\n');
        }
      }
      
      const markerPatterns = [
        /(?:вот код|вот решение|решение|код|solution|code)[\s:]*\n?([\s\S]*?)(?=\n\n|\n#|$)/i,
        /```[\s\S]*?def\s+[\s\S]*?(?=\n\n|\n#|```|$)/i,
        /(?:^|\n)(def\s+\w+|import\s+|from\s+.*\s+import|class\s+\w+)[\s\S]*?(?=\n\n[A-Z]|^\w+:\s*$|$)/m
      ];
      
      for (const pattern of markerPatterns) {
        const match = text.match(pattern);
        if (match && match[1]?.trim()) {
          const code = match[1].trim();
          if (/[a-zA-Z_]\w*\s*[=:(]/.test(code) || /def\s+\w+|import\s+|print\s*\(/.test(code)) return code;
        }
      }
      
      const lines = text.split('\n');
      const codeLines = [];
      let inCodeBlock = false;
      for (let i = 0; i < lines.length; i++) {
        const line = lines[i].trim();
        const originalLine = lines[i];
        if (!line && codeLines.length === 0) continue;
        const isCodeLine = /^def\s+\w+/.test(originalLine) || /^import\s+/.test(originalLine) || /^from\s+.*\s+import/.test(originalLine) || /^class\s+\w+/.test(originalLine) || (/^\s*(if|for|while|try|with|return|print|len|set|list|map)\b/.test(originalLine) && !/^[А-Яа-я]/.test(originalLine)) || (/^[a-zA-Z_]\w*\s*[=:(]/.test(originalLine) && !/^[А-Яа-я]/.test(originalLine));
        
        if (isCodeLine) { inCodeBlock = true; codeLines.push(originalLine); }
        else if (inCodeBlock && (line.startsWith('#') || /^\s*$/.test(originalLine) || /^[a-zA-Z_]/.test(originalLine))) { codeLines.push(originalLine); }
        else if (inCodeBlock && line.length > 0 && !/^[А-Яа-я]/.test(originalLine)) { codeLines.push(originalLine); }
        else if (inCodeBlock && /^[А-Яа-я]/.test(originalLine) && codeLines.length > 3) { break; }
      }
      
      if (codeLines.length >= 2) return codeLines.join('\n').trim();
      return '';
    }

    function renderAiResponse(data) {
      latestAiResponse = data;
      aiOutput.className = 'ai-output';
      aiOutput.textContent = data.text || sandbox2I18n.aiErrorFallback;
      pulseElement(aiOutput);

      const codeFromServer = data.generated_code || null;
      latestAiGeneratedCode = extractPythonCode(data.text, codeFromServer);

      if (latestAiGeneratedCode) {
        aiCodeOutput.className = 'workspace-code';
        aiCodeOutput.textContent = latestAiGeneratedCode;
        applyAiCodeBtn.disabled = false;
        pulseElement(aiCodeOutput);
      } else {
        aiCodeOutput.className = 'workspace-empty';
        aiCodeOutput.textContent = sandbox2I18n.aiNoCode;
        applyAiCodeBtn.disabled = true;
        pulseElement(aiCodeOutput);
      }
      animateChildren(assistantStack, ':scope > *');
    }

    function renderSolution(solution) {
      latestSolutionCode = extractPythonCode(solution.text, solution.generated_code);
      solutionText.className = 'ai-output';
      solutionText.textContent = solution.text || sandbox2I18n.solutionTextPlaceholder;
      pulseElement(solutionText);

      if (latestSolutionCode) {
        solutionCode.className = 'workspace-code';
        solutionCode.textContent = latestSolutionCode;
        applySolutionBtn.disabled = false;
        pulseElement(solutionCode);
      } else {
        solutionCode.className = 'workspace-empty';
        solutionCode.textContent = sandbox2I18n.solutionCodePlaceholder;
        applySolutionBtn.disabled = true;
        pulseElement(solutionCode);
      }
      animateChildren(solutionStack, ':scope > *');
    }

    async function requestAssistant(prompt) {
      return _requestAssistant(prompt, codeEditor.value, taskExampleInputEl.textContent || '', lastRunContext.stdout || '', lastRunContext.stderr || '', 'assist');
    }

    async function _requestAssistant(prompt, code, stdin, stdout, stderr, type) {
      const response = await fetch(assistEndpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ prompt, code, stdin, stdout, stderr, type })
      });
      
      const data = await response.json();
      if (!response.ok) throw new Error(data.message || sandbox2I18n.aiErrorFallback);
      return data;
    }

    async function askAssistant(prompt) {
      aiStatus.textContent = sandbox2I18n.aiLoading;
      aiStatus.className = 'workspace-status';
      askAiBtn.disabled = true;
      explainErrorBtn.disabled = true;
      try {
        const data = await _requestAssistant(prompt, codeEditor.value, taskExampleInputEl.textContent || '', lastRunContext.stdout || '', lastRunContext.stderr || '', 'assist');
        renderAiResponse(data);
        aiStatus.textContent = `${sandbox2I18n.statusDone} · ${sandbox2I18n.assistantProvider}: ${data.provider}/${data.model}`;
        aiStatus.className = 'workspace-status success';
        pulseElement(aiStatus);
      } catch (error) {
        aiStatus.textContent = error.message || sandbox2I18n.aiErrorFallback;
        aiStatus.className = 'workspace-status error';
        aiOutput.className = 'workspace-empty';
        aiOutput.textContent = error.message || sandbox2I18n.aiErrorFallback;
        pulseElement(aiStatus);
        pulseElement(aiOutput);
      } finally {
        askAiBtn.disabled = false;
        explainErrorBtn.disabled = false;
      }
    }

    function getStoredSolution() {
      try {
        const raw = localStorage.getItem(getSolutionStorageKey());
        return raw ? JSON.parse(raw) : null;
      } catch (error) { return null; }
    }

    function storeSolution(solution) {
      try { localStorage.setItem(getSolutionStorageKey(), JSON.stringify(solution)); } catch (error) {}
    }

    async function generateSolution(force = false) {
      if (!force) {
        const stored = getStoredSolution();
        if (stored) {
          renderSolution(stored);
          solutionStatus.textContent = sandbox2I18n.solutionReady;
          solutionStatus.className = 'workspace-status success';
          pulseElement(solutionStatus);
          return;
        }
      }
      generateSolutionBtn.disabled = true;
      solutionStatus.textContent = sandbox2I18n.solutionLoading;
      solutionStatus.className = 'workspace-status';
      try {
        const promptParts = [
          sandbox2I18n.solutionGeneratedPrompt,
          `Название задачи: ${activePayload.title || ''}`,
          `Описание: ${activePayload.description || ''}`,
          `Формат ввода: ${activePayload.input || ''}`,
          `Формат вывода: ${activePayload.output || ''}`,
          `Пример ввода: ${activePayload.exampleInput || ''}`,
          `Пример вывода: ${activePayload.exampleOutput || ''}`,
          `Объяснение: ${activePayload.explanation || ''}`
        ];
        const data = await _requestAssistant(promptParts.join('\n\n'), codeEditor.value, taskExampleInputEl.textContent || '', lastRunContext.stdout || '', lastRunContext.stderr || '', 'assist');
        storeSolution(data);
        renderSolution(data);
        solutionStatus.textContent = sandbox2I18n.solutionReady;
        solutionStatus.className = 'workspace-status success';
        pulseElement(solutionStatus);
      } catch (error) {
        solutionStatus.textContent = error.message || sandbox2I18n.aiErrorFallback;
        solutionStatus.className = 'workspace-status error';
        pulseElement(solutionStatus);
      } finally {
        generateSolutionBtn.disabled = false;
      }
    }

    function showWorkspaceTab(tabName) {
      activeWorkspaceTab = tabName;
      workspaceTabs.forEach(tab => { tab.classList.toggle('active', tab.dataset.workspaceTab === tabName); });
      if (tabName === 'task') {
        mainContainerEl.hidden = false;
        workspacePanel.hidden = true;
        animateChildren(mainContainerEl, ':scope > *');
        animateChildren(taskGrid, ':scope > *');
        return;
      }
      mainContainerEl.hidden = true;
      workspacePanel.hidden = false;
      historyView.hidden = tabName !== 'history';
      aiView.hidden = tabName !== 'ai';
      solutionView.hidden = tabName !== 'solution';
      if (tabName === 'history') {
        workspaceTitle.textContent = sandbox2I18n.workspaceHistoryTitle;
        workspaceSubtitle.textContent = sandbox2I18n.workspaceHistorySubtitle;
        renderHistory();
      }
      if (tabName === 'ai') {
        workspaceTitle.textContent = sandbox2I18n.workspaceAiTitle;
        workspaceSubtitle.textContent = sandbox2I18n.workspaceAiSubtitle;
      }
      if (tabName === 'solution') {
        workspaceTitle.textContent = sandbox2I18n.workspaceSolutionTitle;
        workspaceSubtitle.textContent = sandbox2I18n.workspaceSolutionSubtitle;
        const stored = getStoredSolution();
        if (stored) {
          renderSolution(stored);
          solutionStatus.textContent = sandbox2I18n.solutionReady;
          solutionStatus.className = 'workspace-status success';
        } else {
          solutionText.className = 'workspace-empty';
          solutionText.textContent = sandbox2I18n.solutionTextPlaceholder;
          solutionCode.className = 'workspace-empty';
          solutionCode.textContent = sandbox2I18n.solutionCodePlaceholder;
          applySolutionBtn.disabled = true;
          solutionStatus.textContent = sandbox2I18n.solutionEmpty;
          solutionStatus.className = 'workspace-status';
          pulseElement(solutionText);
          pulseElement(solutionCode);
          pulseElement(solutionStatus);
        }
      }
      animateChildren(workspacePanel, '.workspace-panel-header, .workspace-card');
    }

    function applyTaskPayload(payload) {
      const hasPointsFlag = payload.awardPoints !== undefined;
      const finalPayload = {
          ...defaultTask, 
          ...payload,
          awardPoints: hasPointsFlag ? payload.awardPoints : true,
          points: hasPointsFlag ? payload.points : (sandbox2Config.examplePoints || 10)
      };

      activePayload = finalPayload;
      currentAwardedPointsKey = null;

      taskBadgeEl.textContent = activePayload.badge || defaultTask.badge;
      taskTitleEl.textContent = activePayload.title || defaultTask.title;
      taskDescriptionEl.textContent = activePayload.description || defaultTask.description;
      taskInputEl.textContent = activePayload.input || defaultTask.input;
      taskOutputEl.textContent = activePayload.output || defaultTask.output;
      taskExampleInputEl.textContent = activePayload.exampleInput || defaultTask.exampleInput;
      taskExampleOutputEl.textContent = activePayload.exampleOutput || defaultTask.exampleOutput;
      taskExplanationEl.textContent = activePayload.explanation || defaultTask.explanation;
      codeEditor.value = activePayload.code || defaultCode;
      updateLineNumbers();
      resetConsole(activePayload.consoleMessage || sandbox2I18n.resultPlaceholder);
      updateDocumentTitle(activePayload.pageTitle || sandbox2I18n.titleBase);
      latestAiGeneratedCode = '';
      latestSolutionCode = '';
      latestAiResponse = null;
      aiPrompt.value = sandbox2I18n.aiPromptDefault;
      aiStatus.textContent = sandbox2I18n.aiReady;
      aiStatus.className = 'workspace-status';
      aiOutput.className = 'workspace-empty';
      aiOutput.textContent = sandbox2I18n.aiOutputPlaceholder;
      aiCodeOutput.className = 'workspace-empty';
      aiCodeOutput.textContent = sandbox2I18n.aiCodePlaceholder;
      applyAiCodeBtn.disabled = true;
      pulseElement(aiStatus);
      pulseElement(aiOutput);
      pulseElement(aiCodeOutput);
    }

    function applyDefaultTask() { 
        applyTaskPayload({ 
            ...defaultTask, 
            pageTitle: sandbox2I18n.titleBase 
        }); 
    }

    function initTaskFromTrainer(params) {
      if (!params.get('task')) return false;
      let rawTask = null;
      try { rawTask = localStorage.getItem(taskStorageKey); } catch (error) { rawTask = null; }
      if (!rawTask) return false;
      try {
        const task = JSON.parse(rawTask);
        const example = parseExampleText(localizeTaskExample(task.example || ''));
        applyTaskPayload({
          id: task.id,
          badge: task.id ? `Задание #${task.id}` : defaultTask.badge,
          title: task.title || sandbox2I18n.exampleTitle,
          description: task.prompt || task.teaser || defaultTask.description,
          input: example.input || defaultTask.input,
          output: example.output || defaultTask.output,
          exampleInput: example.input || defaultTask.exampleInput,
          exampleOutput: example.output || defaultTask.exampleOutput,
          explanation: example.explanation || task.prompt || defaultTask.explanation,
          code: task.initial || defaultCode,
          consoleMessage: sandbox2I18n.taskLoaded,
          pageTitle: sandbox2I18n.titleTask.replace(':id', String(task.id || '—')).replace(':title', task.title || sandbox2I18n.exampleTitle),
          awardPoints: true,
          points: sandbox2Config.examplePoints,
        });
        return true;
      } catch (error) { return false; }
    }

    function initTaskFromExample(params) {
      const encodedExample = params.get('example');
      if (!encodedExample) return false;
      const decodedCode = decodeBase64Url(encodedExample);
      if (!decodedCode) return false;
      const exampleTitle = params.get('example_title') || sandbox2I18n.exampleTitle;
      applyTaskPayload({
        badge: sandbox2I18n.exampleBadge,
        title: exampleTitle,
        description: sandbox2I18n.exampleDescription,
        input: sandbox2I18n.exampleInput,
        output: sandbox2I18n.exampleOutput,
        exampleInput: sandbox2I18n.exampleInput,
        exampleOutput: sandbox2I18n.exampleOutput,
        explanation: sandbox2I18n.exampleExplanation,
        code: decodedCode,
        consoleMessage: sandbox2I18n.exampleLoaded,
        pageTitle: sandbox2I18n.titleExample.replace(':title', exampleTitle),
        awardPoints: true,
        points: sandbox2Config.examplePoints,
      });
      return true;
    }

    function showPointsToast(pointsData) {
      const toast = document.getElementById('points-toast');
      const amountEl = document.getElementById('points-amount');
      const bonusesEl = document.getElementById('points-bonuses');
      const levelUpEl = document.getElementById('points-level-up');
      if (!toast) return;
      amountEl.textContent = pointsData.total || pointsData.points || 0;
      if (pointsData.bonuses?.length) {
        bonusesEl.textContent = pointsData.bonuses.map(b => b.label).join(' • ');
        bonusesEl.style.display = 'block';
      } else {
        bonusesEl.style.display = 'none';
      }
      if (pointsData.leveled_up || pointsData.certificate) {
        levelUpEl.style.display = 'inline-flex';
        levelUpEl.textContent = pointsData.certificate ? '🏆 Сертификат!' : '🎉 Уровень ↑';
      } else {
        levelUpEl.style.display = 'none';
      }
      toast.style.display = 'block';
      setTimeout(() => { if (toast && toast.style.display !== 'none') toast.style.display = 'none'; }, 3000);
    }
    
    async function awardExamplePoints() {
      const key = getAwardedPointsStorageKey();
      const shouldAward = !hasAwardedPoints() && activePayload.awardPoints;
      
      console.log('🎁 Checking points award:', {
        endpoint: !!awardEndpoint,
        awardPoints: activePayload.awardPoints,
        key: key,
        hasAwarded: localStorage.getItem(key) === '1',
        shouldAward: shouldAward
      });

      if (!awardEndpoint || !shouldAward) {
        return;
      }

      try {
        const response = await fetch(awardEndpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
          credentials: 'same-origin',
          body: JSON.stringify({ 
            context_key: getTaskContextKey(), 
            title: activePayload.title || '', 
            points: activePayload.points || sandbox2Config.examplePoints,
            code: codeEditor.value,
            task_description: activePayload.description
          })
        });
        
        if (!response.ok) { 
          if (response.status === 401) appendToConsole(sandbox2I18n.needsAuthForPoints + '\n', ''); 
          return; 
        }
        
        const data = await response.json();
        if (data.awarded) {
          showPointsToast({
            total: data.points || activePayload.points || sandbox2Config.examplePoints,
            leveled_up: data.certificate || false,
            certificate: data.certificate || false
          });
          appendToConsole(sandbox2I18n.pointsAwarded.replace(':points', String(data.points || activePayload.points || sandbox2Config.examplePoints)) + '\n', 'success');
          markAwardedPoints();
          if (data.certificate) appendToConsole(sandbox2I18n.certificateUnlocked + '\n', 'success');
        } else if (data.already_completed) { // Если бэкенд говорит, что уже начислено
          markAwardedPoints(); // Отмечаем как начисленное в локальном хранилище, чтобы предотвратить будущие попытки
          appendToConsole('✅ ' + sandbox2I18n.solutionSent + ' (' + sandbox2I18n.alreadyAwardedMessage + ')\n', 'success');
          window.alert(sandbox2I18n.solutionSent + ' (' + sandbox2I18n.alreadyAwardedMessage + ')');
        }
      } catch (error) { console.warn('Points award failed', error); }
    }
    
    async function initPython() {
      try {
        consoleStatus.textContent = sandbox2I18n.loadingPython;
        consoleStatus.style.color = 'var(--pa-primary)';
        pyodide = await loadPyodide({
          indexURL: 'https://cdn.jsdelivr.net/pyodide/v0.25.0/full/',
          stdout: message => appendToConsole(message + '\n', 'success'),
          stderr: message => appendToConsole('Ошибка: ' + message + '\n', 'error')
        });
        consoleStatus.textContent = sandbox2I18n.pythonReady;
        consoleStatus.style.color = 'var(--pa-success)';
      } catch (error) {
        console.error('Python load error:', error);
        consoleStatus.textContent = sandbox2I18n.pythonLoadError;
        consoleStatus.style.color = 'var(--pa-danger)';
      }
    }
    
    // ✅ ИСПРАВЛЕННАЯ ФУНКЦИЯ runCode — БЕЗ начисления очков
    async function runCode() {
      if (!pyodide) { appendToConsole(sandbox2I18n.loadingPython + '\n', 'error'); return; }
      const code = codeEditor.value;
      const testInput = (taskExampleInputEl.textContent || defaultTask.exampleInput).trim();
      lastRunContext = { stdout: '', stderr: '', success: null };
      consoleDiv.textContent = '';
      consoleDiv.className = 'console-output';
      consoleStatus.textContent = sandbox2I18n.statusRunning;
      consoleStatus.style.color = 'var(--pa-primary)';
      runBtn.disabled = true;
      pulseElement(consoleDiv);
      try {
        await pyodide.runPythonAsync(`
import builtins
test_data = ${JSON.stringify(testInput)}
input_lines = iter(test_data.split('\\n'))
def mock_input(prompt=''):
    try: return next(input_lines)
    except StopIteration: return ''
builtins.input = mock_input
${code}
`);
        if (!consoleDiv.textContent.trim()) appendToConsole('✓ ' + sandbox2I18n.noOutput + '\n', 'success');
        lastRunContext.success = true;
        consoleStatus.textContent = sandbox2I18n.statusDone;
        consoleStatus.style.color = 'var(--pa-success)';
      } catch (error) {
        appendToConsole(error.toString() + '\n', 'error');
        lastRunContext.success = false;
        consoleStatus.textContent = sandbox2I18n.statusError;
        consoleStatus.style.color = 'var(--pa-danger)';
      } finally {
        persistHistoryEntry({
          title: activePayload.title || defaultTask.title,
          created_at: new Date().toISOString(),
          success: Boolean(lastRunContext.success),
          output: (lastRunContext.stderr || lastRunContext.stdout || consoleDiv.textContent || '').trim(),
          code: codeEditor.value,
          task_url: buildTaskViewUrl(),
          task_context_key: getTaskContextKey()
        });
        if (lastRunContext.success && activePayload.id) {
          markSolvedTrainerTask(activePayload.id);
        }
        // ❌ СТРОКА С awardExamplePoints() УДАЛЕНА — очки НЕ начисляются при запуске
        runBtn.disabled = false;
      }
    }
    
    function resetCode() {
      codeEditor.value = activePayload.code || defaultCode;
      updateLineNumbers();
      resetConsole(sandbox2I18n.resultAfterReset);
      resetAwardedPoints();
      showWorkspaceTab('task');
    }
    
    // ✅ Функция submitCode — возвращаем проверку через AI и тесты
    async function submitCode() {
      runBtn.disabled = true;
      await runCode();
      
      // Начисляем очки ТОЛЬКО если запуск успешен
      if (lastRunContext.success) {
        if (activePayload.awardPoints) {
          // 🔹 AI Проверка перед начислением
          consoleStatus.textContent = sandbox2I18n.aiVerifying;
          consoleStatus.style.color = 'var(--pa-primary)';
          runBtn.disabled = true;

          try {
            const verifyPrompt = `${sandbox2I18n.verifySolutionPrompt}\n\n` +
                                 `Задача: ${activePayload.description}\n` +
                                 `Пример ввода: ${activePayload.exampleInput}\n` +
                                 `Ожидаемый вывод: ${activePayload.exampleOutput}`;

            const data = await _requestAssistant(
              verifyPrompt, 
              codeEditor.value, 
              (taskExampleInputEl.textContent || '').trim(), 
              (lastRunContext.stdout || '').trim(), 
              (lastRunContext.stderr || '').trim(), 
              'verify_solution'
            );
            
            const aiResponse = (data.text || '').trim().toUpperCase();
            const isCorrect = aiResponse.includes('YES') && !aiResponse.startsWith('NO');

            if (isCorrect) {
              await awardExamplePoints().catch(() => {});
              consoleStatus.textContent = sandbox2I18n.statusDone;
              consoleStatus.style.color = 'var(--pa-success)';
              appendToConsole('\n✅ ' + sandbox2I18n.statusDone + '\n', 'success');
              window.alert(sandbox2I18n.solutionSent);
            } else {
              // AI отклонил решение
              const reason = data.text.replace(/^NO\s*/i, '').trim();
              appendToConsole('\n\n❌ ' + sandbox2I18n.aiVerificationFailed + (reason ? '\n💡 ' + reason : '') + '\n', 'error');
              consoleStatus.textContent = sandbox2I18n.statusError;
            }
          } catch (error) {
            console.error('AI Verify Error:', error);
            consoleStatus.textContent = sandbox2I18n.statusError;
            consoleStatus.style.color = 'var(--pa-danger)';
            window.alert(sandbox2I18n.aiErrorFallback);
          }
        } else {
          window.alert(sandbox2I18n.solutionSent);
        }
      }
      
      runBtn.disabled = false;
    }
    
    function expandEditor() {
      const mainContainer = document.querySelector('.main-container');
      const taskPanel = document.querySelector('.task-panel');
      isEditorExpanded = !isEditorExpanded;
      if (isEditorExpanded) {
        mainContainer.style.gridTemplateColumns = '1fr';
        taskPanel.style.display = 'none';
        animateChildren(mainContainer, ':scope > *');
        return;
      }
      mainContainer.style.gridTemplateColumns = '';
      taskPanel.style.display = '';
      animateChildren(mainContainer, ':scope > *');
    }
    
    function showHint() {
      consoleDiv.textContent = sandbox2I18n.hintText;
      consoleDiv.className = 'console-output';
      consoleStatus.textContent = sandbox2I18n.hintLabel;
      consoleStatus.style.color = 'var(--pa-primary)';
    }
    
    function applyCodeToEditor(nextCode, statusMessage) {
      if (!nextCode) return;
      codeEditor.value = nextCode;
      updateLineNumbers();
      resetConsole(statusMessage);
      showWorkspaceTab('task');
      window.history.replaceState({}, document.title, buildTaskViewUrl());
      codeEditor.focus();
    }
    
    function initTheme() {
      const storageKey = 'python-academy-theme';
      const body = document.body;
      const toggle = document.querySelector('[data-theme-toggle]');
      const sunIcon = document.querySelector('[data-icon-sun]');
      const moonIcon = document.querySelector('[data-icon-moon]');
      function applyTheme(theme) {
        const isDark = theme === 'dark';
        body.classList.toggle('theme-dark', isDark);
        if (sunIcon) sunIcon.style.display = isDark ? 'none' : 'block';
        if (moonIcon) moonIcon.style.display = isDark ? 'block' : 'none';
        if (toggle) {
          toggle.setAttribute('title', isDark ? sandbox2I18n.themeTitleDark : sandbox2I18n.themeTitleLight);
          toggle.setAttribute('aria-label', isDark ? sandbox2I18n.themeAriaDark : sandbox2I18n.themeAriaLight);
        }
      }
      let savedTheme = localStorage.getItem(storageKey);
      if (savedTheme !== 'dark' && savedTheme !== 'light') savedTheme = 'light';
      applyTheme(savedTheme);
      if (toggle) {
        toggle.addEventListener('click', function () {
          const nextTheme = body.classList.contains('theme-dark') ? 'light' : 'dark';
          localStorage.setItem(storageKey, nextTheme);
          applyTheme(nextTheme);
        });
      }
    }
    
    function initMoreMenus() {
      document.querySelectorAll('.pa-more').forEach(more => {
        const toggle = more.querySelector('.pa-more-toggle');
        if (!toggle) return;
        toggle.addEventListener('click', event => {
          event.stopPropagation();
          const expanded = toggle.getAttribute('aria-expanded') === 'true';
          toggle.setAttribute('aria-expanded', String(!expanded));
        });
      });
      document.addEventListener('click', () => {
        document.querySelectorAll('.pa-more-toggle').forEach(toggle => toggle.setAttribute('aria-expanded', 'false'));
      });
    }

    codeEditor.addEventListener('input', updateLineNumbers);
    codeEditor.addEventListener('scroll', () => { lineNumbers.scrollTop = codeEditor.scrollTop; });
    codeEditor.addEventListener('keydown', event => {
      if (event.key === 'Tab') {
        event.preventDefault();
        const start = codeEditor.selectionStart;
        const end = codeEditor.selectionEnd;
        codeEditor.value = codeEditor.value.substring(0, start) + '    ' + codeEditor.value.substring(end);
        codeEditor.selectionStart = codeEditor.selectionEnd = start + 4;
        updateLineNumbers();
      }
    });
    codeEditor.addEventListener('keydown', event => { if (event.ctrlKey && event.key === 'Enter') runCode(); });
    historyList.addEventListener('click', event => {
      const button = event.target.closest('[data-history-load]');
      if (!button) return;
      loadHistoryEntry(Number(button.dataset.historyLoad));
    });
    clearHistoryBtn.addEventListener('click', clearHistory);
    askAiBtn.addEventListener('click', () => { const prompt = aiPrompt.value.trim() || sandbox2I18n.aiPromptDefault; askAssistant(prompt); });
    explainErrorBtn.addEventListener('click', () => {
      const promptParts = [sandbox2I18n.aiPromptError];
      if (lastRunContext.stderr) promptParts.push(`Текст ошибки:\n${lastRunContext.stderr}`);
      if (activePayload.description) promptParts.push(`Задача:\n${activePayload.description}`);
      askAssistant(promptParts.join('\n\n'));
    });
    applyAiCodeBtn.addEventListener('click', () => { applyCodeToEditor(latestAiGeneratedCode, sandbox2I18n.aiCodeApplied); });
    generateSolutionBtn.addEventListener('click', () => { generateSolution(false); });
    applySolutionBtn.addEventListener('click', () => { applyCodeToEditor(latestSolutionCode, sandbox2I18n.solutionApplied); });

    document.addEventListener('DOMContentLoaded', () => {
      initTheme();
      initMoreMenus();
      try {
        const savedStateRaw = localStorage.getItem('sandbox2-restore-state');
        if (savedStateRaw) {
          const savedState = JSON.parse(savedStateRaw);
          if (Date.now() - (savedState.timestamp || 0) < 300000) {
            if (savedState.code && codeEditor) { codeEditor.value = savedState.code; updateLineNumbers?.(); }
            if (savedState.activePayload && typeof applyTaskPayload === 'function') { }
            if (savedState.activeWorkspaceTab && typeof showWorkspaceTab === 'function') {
              const urlParams = new URLSearchParams(window.location.search);
              if (!urlParams.has('view')) showWorkspaceTab(savedState.activeWorkspaceTab);
            }
          }
          localStorage.removeItem('sandbox2-restore-state');
        }
      } catch (e) { console.warn('⚠️ State restore failed:', e); }
      const params = new URLSearchParams(window.location.search);
      if (!initTaskFromTrainer(params) && !initTaskFromExample(params)) applyDefaultTask();
      updateLineNumbers();
      showWorkspaceTab(params.get('view') || 'task');
      renderHistory();
      animateChildren(taskGrid, ':scope > *');
      initPython();
    });
  </script>
</body>
</html>